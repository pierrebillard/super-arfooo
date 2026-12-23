<?php
/**
 * Super Arfooo - Paiement par carte avec Stripe Checkout
 *
 * Le webmaster est envoyé sur la page de paiement hébergée par Stripe ;
 * aucun numéro de carte ne passe par l'annuaire. Le paiement est vérifié
 * auprès de Stripe au retour, et par le webhook « checkout.session.completed »
 * si le webmaster ferme la page avant de revenir.
 */
class StripeCheckout
{
    const API = 'https://api.stripe.com/v1/';
    // Version de l'API demandée pour le bouton PayPal : allowed_payment_method_types y remplace payment_method_types,
    // que Stripe refuse désormais. Donnée à chaque demande, elle ne dépend pas de la version par défaut du compte.
    const API_VERSION_PAYPAL = '2026-09-30.endive';

    private $secretKey;
    private $webhookSecret;
    private $testMode;
    private $automaticTax;
    private $managedPayments;
    private $taxBehavior;
    private $paypalButton;

    public function __construct($processor)
    {
        $this->secretKey = trim((string) $processor->secretKey);
        $this->webhookSecret = trim((string) $processor->webhookSecret);
        $this->testMode = (string) $processor->testMode === '1';
        // TVA calculée par Stripe Tax (1.8.0) : colonnes absentes tant que la migration 067 n'est pas passée
        $this->automaticTax = (string) ($processor->automaticTax ?? '0') === '1';
        // Managed Payments : Stripe vend à la place de l'éditeur et s'occupe de la taxe de bout en bout.
        // Il l'emporte sur Stripe Tax : Stripe refuse automatic_tax et tax_id_collection avec Managed Payments.
        $this->managedPayments = (string) ($processor->managedPayments ?? '0') === '1';
        $this->taxBehavior = (string) ($processor->taxBehavior ?? '') === 'exclusive' ? 'exclusive' : 'inclusive';
        // Bouton PayPal (1.9.0) : colonne absente tant que la migration 070 n'est pas passée
        $this->paypalButton = (string) ($processor->paypalButton ?? '0') === '1';
    }

    /**
     * Garde-fou : en mode test, seule une clé de test (sk_test_ ou rk_test_) est acceptée,
     * et une clé réelle seulement quand le mode test est coupé dans l'administration.
     */
    public function isConfigured()
    {
        if ($this->secretKey === '') {
            return false;
        }
        $isTestKey = (bool) preg_match('#^(sk|rk)_test_#', $this->secretKey);
        $isLiveKey = (bool) preg_match('#^(sk|rk)_live_#', $this->secretKey);
        return $this->testMode ? $isTestKey : $isLiveKey;
    }

    /**
     * Crée la page de paiement. Retourne array('id' => ..., 'url' => ...)
     */
    /**
     * $details (facultatif) habille la page de paiement et le tableau de bord de Stripe :
     *   name         nom de l'article affiché (sinon la description du paiement) ;
     *   description  une ou deux phrases sous le nom ;
     *   image        adresse publique d'une image (PaymentVisual::url) ;
     *   method       'paypal' : le client a cliqué sur le bouton PayPal, la page de Stripe ne propose que PayPal ;
     *   metadata     repères pour retrouver la vente dans Stripe (type d'achat, emplacement, durée...).
     */
    public function createSession($payment, $package, $successUrl, $cancelUrl, $customerEmail = '', array $details = array())
    {
        $params = array(
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'client_reference_id' => (string) $payment->paymentId,
            'metadata[paymentId]' => (string) $payment->paymentId,
            'payment_intent_data[metadata][paymentId]' => (string) $payment->paymentId,
            'line_items[0][quantity]' => 1,
            'line_items[0][price_data][currency]' => strtolower($payment->currency),
            'line_items[0][price_data][unit_amount]' => self::toCents($payment->amount),
            'line_items[0][price_data][product_data][name]' => !empty($details['name']) ? $details['name'] : $payment->description,
            'payment_intent_data[description]' => $payment->description,
            // Prix affiché et payé dans la devise de l'annuaire : sans cela, Stripe propose d'abord la devise du
            // pays du visiteur, avec des frais de conversion à sa charge
            'adaptive_pricing[enabled]' => 'false',
            'locale' => Lang::current() === 'en' ? 'en' : 'fr',
        );
        // Page de paiement à durée limitée (publicité : elle expire avant la fin de la réservation de l'emplacement)
        if (!empty($details['expiresInMinutes'])) {
            $params['expires_at'] = time() + max(30, min(1440, (int) $details['expiresInMinutes'])) * 60;
        }
        if (!empty($details['description'])) {
            $params['line_items[0][price_data][product_data][description]'] = mb_substr((string) $details['description'], 0, 400);
        }
        if (!empty($details['image'])) {
            $params['line_items[0][price_data][product_data][images][0]'] = $details['image'];
        }
        // Mêmes repères sur la session et sur le paiement : ils se retrouvent dans les exports de Stripe
        foreach (isset($details['metadata']) ? (array) $details['metadata'] : array() as $key => $value) {
            $key = preg_replace('/[^A-Za-z0-9_]/', '', (string) $key);
            if ($key === '' || $key === 'paymentId' || $value === '' || $value === null) {
                continue;
            }
            $params['metadata[' . $key . ']'] = mb_substr((string) $value, 0, 200);
            $params['payment_intent_data[metadata][' . $key . ']'] = mb_substr((string) $value, 0, 200);
        }
        if ($customerEmail && filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
            $params['customer_email'] = $customerEmail;
        }
        // Taxe calculée par Stripe Tax selon le pays de l'acheteur. Prix affiché taxe comprise (inclusive) ou taxe en
        // plus (exclusive). Un acheteur professionnel donne son numéro de TVA : Stripe applique l'autoliquidation.
        if ($this->managedPayments) {
            // Stripe est le vendeur (« Vendu via Link ») : il calcule, collecte, déclare et reverse la taxe.
            // Il exige la conversion dans la devise du client (adaptive_pricing) ; la session garde quand même le
            // montant et la devise de l'annuaire, que contrôle sessionMatches.
            unset($params['adaptive_pricing[enabled]']);
            $params['managed_payments[enabled]'] = 'true';
            $params['line_items[0][price_data][tax_behavior]'] = $this->taxBehavior;
            $params['line_items[0][price_data][product_data][tax_code]'] = 'txcd_10000000';
        } elseif ($this->automaticTax) {
            $params['automatic_tax[enabled]'] = 'true';
            $params['line_items[0][price_data][tax_behavior]'] = $this->taxBehavior;
            // Catégorie fiscale de Stripe : service fourni par voie électronique (inscription dans l'annuaire, publicité)
            $params['line_items[0][price_data][product_data][tax_code]'] = 'txcd_10000000';
            $params['billing_address_collection'] = 'required';
            $params['tax_id_collection[enabled]'] = 'true';
        }

        $payPalOnly = ($details['method'] ?? '') === 'paypal' && $this->paypalButton && !$this->managedPayments;
        try {
            $session = $this->request('POST', 'checkout/sessions',
                $payPalOnly ? $params + array('allowed_payment_method_types[0]' => 'paypal') : $params,
                $payPalOnly ? self::API_VERSION_PAYPAL : '');
        } catch (RuntimeException $e) {
            // PayPal désactivé dans le compte Stripe, ou devise que PayPal n'accepte pas : le client garde la page de
            // Stripe avec les autres moyens de paiement, et le refus reste dans le journal des erreurs de paiement
            if (!$payPalOnly || $e->getCode() !== 400) {
                throw $e;
            }
            PaymentLog::add('button', 'Stripe', 'paypal', $e->getMessage(), $payment->paymentId);
            $session = $this->request('POST', 'checkout/sessions', $params);
        }
        if (empty($session['id']) || empty($session['url'])) {
            throw new RuntimeException('Stripe : réponse inattendue à la création du paiement');
        }
        return array('id' => $session['id'], 'url' => $session['url']);
    }

    /**
     * Relit la session chez Stripe : payée, et pour le bon montant ?
     */
    public function isSessionPaid($sessionId, $payment)
    {
        if (!preg_match('#^cs_(test|live)_[A-Za-z0-9]+$#', (string) $sessionId)) {
            return false;
        }
        $session = $this->request('GET', 'checkout/sessions/' . $sessionId);
        return self::sessionMatches($session, $payment);
    }

    public static function sessionMatches($session, $payment)
    {
        return is_array($session)
            && isset($session['payment_status']) && $session['payment_status'] === 'paid'
            && (string) ($session['client_reference_id'] ?? '') === (string) $payment->paymentId
            // Avec Stripe Tax et une taxe ajoutée au prix, le total dépasse le prix de l'offre : on contrôle alors
            // le montant avant taxe
            && ((int) ($session['amount_total'] ?? -1) === self::toCents($payment->amount)
                || (!empty($session['automatic_tax']['enabled'])
                    && (int) ($session['amount_subtotal'] ?? -1) === self::toCents($payment->amount)))
            && strtolower((string) ($session['currency'] ?? '')) === strtolower($payment->currency);
    }

    /**
     * Vérifie la signature d'un webhook Stripe et retourne l'événement décodé, ou null.
     * Signature : HMAC-SHA256 de "horodatage.corps" avec le secret du webhook, 5 minutes de tolérance.
     */
    public function parseWebhook($payload, $signatureHeader)
    {
        if ($this->webhookSecret === '' || !is_string($signatureHeader)) {
            return null;
        }
        $timestamp = null;
        $signatures = array();
        foreach (explode(',', $signatureHeader) as $part) {
            $kv = explode('=', trim($part), 2);
            if (count($kv) !== 2) {
                continue;
            }
            if ($kv[0] === 't') {
                $timestamp = (int) $kv[1];
            } elseif ($kv[0] === 'v1') {
                $signatures[] = $kv[1];
            }
        }
        if (!$timestamp || !$signatures || abs(time() - $timestamp) > 300) {
            return null;
        }
        $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $this->webhookSecret);
        foreach ($signatures as $sig) {
            if (hash_equals($expected, $sig)) {
                $event = json_decode($payload, true);
                return is_array($event) ? $event : null;
            }
        }
        return null;
    }

    /**
     * Rembourse intégralement le paiement d'une session Checkout. Retourne true si Stripe l'accepte.
     */
    public function refundSession($sessionId)
    {
        if (!preg_match('#^cs_(test|live)_[A-Za-z0-9]+$#', (string) $sessionId)) {
            return false;
        }
        $session = $this->request('GET', 'checkout/sessions/' . $sessionId);
        if (empty($session['payment_intent'])) {
            return false;
        }
        $refund = $this->request('POST', 'refunds', array('payment_intent' => $session['payment_intent']));
        return !empty($refund['id']) && in_array($refund['status'] ?? '', array('succeeded', 'pending'), true);
    }

    public static function toCents($amount)
    {
        return (int) round(((float) $amount) * 100);
    }

    private function request($method, $path, $params = array(), $version = '')
    {
        // Managed Payments demande une version d'API 2025-03-31.basil ou plus récente
        if ($version === '' && $this->managedPayments) {
            $version = '2025-03-31.basil';
        }
        $headers = array('Authorization: Bearer ' . $this->secretKey);
        if ($version !== '') {
            $headers[] = 'Stripe-Version: ' . $version;
        }
        $ch = curl_init(self::API . $path . ($method === 'GET' && $params ? '?' . http_build_query($params) : ''));
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => $headers,
        ));
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        }
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($body === false) {
            throw new RuntimeException('Stripe injoignable : ' . $error);
        }
        $data = json_decode($body, true);
        if ($code >= 400 || !is_array($data)) {
            $msg = is_array($data) && isset($data['error']['message']) ? $data['error']['message'] : 'HTTP ' . $code;
            throw new RuntimeException('Stripe a refusé la demande : ' . $msg, $code);
        }
        return $data;
    }
}
