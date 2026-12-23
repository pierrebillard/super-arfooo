<?php
/**
 * Super Arfooo - Paiement PayPal (API Orders v2)
 *
 * Remplace l'ancien formulaire PayPal + IPN d'Arfooo. Le webmaster valide le
 * paiement chez PayPal, puis l'annuaire « capture » la commande à son retour :
 * l'argent n'est encaissé et la fiche payante débloquée que si la capture réussit.
 */
class PayPalCheckout
{
    private $clientId;
    private $secret;
    private $sandbox;

    public function __construct($processor)
    {
        $this->clientId = trim((string) $processor->publicKey);
        $this->secret = trim((string) $processor->secretKey);
        $this->sandbox = (string) $processor->testMode === '1';
    }

    public function isConfigured()
    {
        return $this->clientId !== '' && $this->secret !== '';
    }

    private function base()
    {
        return $this->sandbox ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
    }

    /**
     * Crée la commande. Retourne array('id' => ..., 'url' => adresse où envoyer le webmaster)
     */
    public function createOrder($payment, $returnUrl, $cancelUrl, $brandName)
    {
        $order = $this->request('POST', '/v2/checkout/orders', array(
            'intent' => 'CAPTURE',
            'purchase_units' => array(array(
                'reference_id' => 'payment-' . $payment->paymentId,
                'custom_id' => (string) $payment->paymentId,
                'description' => utf8_substr($payment->description, 0, 127),
                'amount' => array(
                    'currency_code' => strtoupper($payment->currency),
                    'value' => number_format((float) $payment->amount, 2, '.', ''),
                ),
            )),
            'payment_source' => array('paypal' => array('experience_context' => array(
                'brand_name' => utf8_substr($brandName, 0, 127),
                'locale' => Lang::current() === 'en' ? 'en-GB' : 'fr-FR',
                'shipping_preference' => 'NO_SHIPPING',
                'user_action' => 'PAY_NOW',
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
            ))),
        ));

        $url = '';
        foreach ((array) ($order['links'] ?? array()) as $link) {
            if (in_array($link['rel'] ?? '', array('payer-action', 'approve'), true)) {
                $url = $link['href'];
            }
        }
        if (empty($order['id']) || $url === '') {
            throw new RuntimeException('PayPal : réponse inattendue à la création du paiement');
        }
        return array('id' => $order['id'], 'url' => $url);
    }

    /**
     * Encaisse la commande validée par le webmaster et vérifie montant et référence
     */
    public function captureOrder($orderId, $payment)
    {
        if (!preg_match('#^[A-Z0-9]{10,40}$#', (string) $orderId)) {
            return false;
        }
        try {
            $result = $this->request('POST', '/v2/checkout/orders/' . $orderId . '/capture', new stdClass()); // corps « {} »
        } catch (RuntimeException $e) {
            // Déjà encaissée (retour rechargé) : relire la commande
            if (strpos($e->getMessage(), 'ORDER_ALREADY_CAPTURED') === false) {
                throw $e;
            }
            $result = $this->request('GET', '/v2/checkout/orders/' . $orderId, null);
        }
        return self::orderMatches($result, $payment);
    }

    /**
     * Rembourse intégralement l'encaissement d'une commande. Retourne true si PayPal l'accepte.
     */
    public function refundOrder($orderId)
    {
        if (!preg_match('#^[A-Z0-9]{10,40}$#', (string) $orderId)) {
            return false;
        }
        $order = $this->request('GET', '/v2/checkout/orders/' . $orderId, null);
        $captureId = $order['purchase_units'][0]['payments']['captures'][0]['id'] ?? '';
        if ($captureId === '') {
            return false;
        }
        $refund = $this->request('POST', '/v2/payments/captures/' . $captureId . '/refund', new stdClass()); // remboursement total
        return in_array($refund['status'] ?? '', array('COMPLETED', 'PENDING'), true);
    }

    public static function orderMatches($order, $payment)
    {
        if (!is_array($order) || ($order['status'] ?? '') !== 'COMPLETED') {
            return false;
        }
        $unit = $order['purchase_units'][0] ?? array();
        $capture = $unit['payments']['captures'][0] ?? array();
        $amount = $capture['amount'] ?? ($unit['amount'] ?? array());
        $customId = $capture['custom_id'] ?? ($unit['custom_id'] ?? '');
        return ($capture['status'] ?? 'COMPLETED') === 'COMPLETED'
            && (string) $customId === (string) $payment->paymentId
            && strtoupper((string) ($amount['currency_code'] ?? '')) === strtoupper($payment->currency)
            && abs((float) ($amount['value'] ?? -1) - (float) $payment->amount) < 0.005;
    }

    private function accessToken()
    {
        $ch = curl_init($this->base() . '/v1/oauth2/token');
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_USERPWD => $this->clientId . ':' . $this->secret,
            CURLOPT_HTTPHEADER => array('Accept: application/json'),
        ));
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        if ($body === false) {
            throw new RuntimeException('PayPal injoignable : ' . $error);
        }
        $data = json_decode($body, true);
        if ($code >= 400 || empty($data['access_token'])) {
            throw new RuntimeException('PayPal a refusé les identifiants (HTTP ' . $code . ')', $code >= 500 ? $code : 401);
        }
        return $data['access_token'];
    }

    private function request($method, $path, $json)
    {
        $ch = curl_init($this->base() . $path);
        $headers = array(
            'Authorization: Bearer ' . $this->accessToken(),
            'Content-Type: application/json',
            'Prefer: return=representation',
        );
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ));
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json === null ? '' : json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        if ($body === false) {
            throw new RuntimeException('PayPal injoignable : ' . $error);
        }
        $data = json_decode($body, true);
        if ($code >= 400 || !is_array($data)) {
            $issue = is_array($data) ? ($data['details'][0]['issue'] ?? ($data['name'] ?? '')) : '';
            throw new RuntimeException('PayPal a refusé la demande : HTTP ' . $code . ' ' . $issue, $code);
        }
        return $data;
    }
}
