<?php
/**
 * Super Arfooo - offres payantes Privilège, VIP et Pro : paiement par PayPal ou par carte (Stripe)
 *
 * Réécrit en novembre 2026.
 * Parcours : choix de l'offre et du moyen de paiement, page de paiement du service, retour sur
 * l'annuaire (le paiement y est vérifié auprès du service), puis formulaire de la fiche payante
 * (/webmaster/submitWebsite/premium).
 * Le paiement achète la rapidité et la visibilité, jamais un lien.
 */
class PaymentController extends AppController
{
    /** Réservé aux comptes connectés ; la notification de Stripe arrive sans session */
    function init()
    {
        foreach (array('webmaster', 'administrator') as $role) {
            $this->acl->allow($role, $this->name, "*");
        }
        $this->acl->allow('guest', $this->name, "stripeWebhook");
        // Lu par un outil de suivi, avec une clé
        $this->acl->allow('guest', $this->name, "journal");
        // Le retour de Stripe ou de PayPal est une demande venue d'un autre site : l'Acl y traite un
        // administrateur en visiteur. Ces deux actions restent sûres ouvertes : le paiement est vérifié chez
        // le prestataire et doit appartenir au compte de la session (ownPayment).
        $this->acl->allow('guest', $this->name, "return");
        $this->acl->allow('guest', $this->name, "cancel");
        // Accélérer la validation d'un site déjà proposé : lien signé de l'accusé de réception, sans connexion
        $this->acl->allow('guest', $this->name, "speedUp");
        $this->acl->allow('guest', $this->name, "speedUpStart");
        if (!$this->acl->isAllowed($this->session->get("role"), $this->name, $this->action)) {
            // Offre payante choisie avant d'avoir un compte : le webmaster revient au paiement une fois connecté
            // ou inscrit (WebmasterController::afterLoginTarget, 1.4.3)
            if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && $this->action === "selectPaymentOptions") {
                $this->session->set("afterLogin", (string) ($_SERVER['REQUEST_URI'] ?? ''));
            }
            $this->redirect(AppRouter::getRewrittedUrl("/webmaster/login"));
        }
    }

    /**
     * Choix de l'offre et du moyen de paiement
     */
    public function selectPaymentOptionsAction()
    {
        $packages = $this->paidPackages();
        $processors = $this->usableProcessors();

        $selected = (int) $this->query('packageId');
        if (!$selected && $packages) {
            $selected = (int) $packages[0]['packageId'];
        }

        // Textes préparés ici : le modificateur |lang des gabarits ne lit que des clés fixes
        foreach ($packages as &$p) {
            $p['pitch'] = OfferText::pitch($p['code'], $p);
            // Dans la devise encaissée (Money), plus en euros écrits en dur
            $p['priceLabel'] = Money::label($p['amount']);
            $p['checked'] = (int) $p['packageId'] === $selected;
            $p['highlights'] = OfferText::highlights($p);
        }
        unset($p);
        $first = true;
        foreach ($processors as &$pr) {
            $pr['checked'] = $first;
            $first = false;
            $pr['label'] = $pr['processorId'] === 'Stripe' ? _t('payment_method_card') : 'PayPal';
            $pr['desc'] = $pr['processorId'] === 'Stripe' ? _t('payment_method_card_desc') : _t('payment_method_paypal_desc');
        }
        unset($pr);

        $error = in_array($this->query('error'), array("gateway", "cancelled", "unconfirmed", "choice", "consent"), true)
            ? $this->query('error') : "";

        $this->set("packages", $packages);
        $this->set("processors", $processors);
        $this->set("payButtons", PaymentMethods::buttons($processors));
        $this->set("unusedPayment", $this->payment->getUnusedPaidOneByUserId($this->userId));
        $this->set("error", $error);
        $this->set("errorText", $error ? _t('payment_error_' . $error) : "");
        $this->set("refundOnFinalRefusal", SiteModeration::refundOnFinalRefusal());
    }

    /**
     * Accélérer la validation d'un site gratuit en attente (lien signé, components/SpeedUp.php) :
     * l'offre proposée, les moyens de paiement, puis départ vers le prestataire (speedUpStart).
     */
    public function speedUpAction($token = "")
    {
        $site = SpeedUp::siteFromToken((string) $token);
        $offer = SpeedUp::offer();
        $processors = SpeedUp::processors();
        // État de la page : offre à payer, site déjà accéléré (après paiement), ou lien plus utilisable
        $state = 'unavailable';
        if (!empty($site) && (string) $site->siteType === 'premium' && in_array((string) $site->status, array('waiting', 'validated'), true)) {
            $state = 'done';
        } elseif (SpeedUp::eligible($site) && $offer && $processors) {
            $state = 'offer';
        }
        $first = true;
        foreach ($processors as &$pr) {
            $pr['checked'] = $first;
            $first = false;
            $pr['label'] = $pr['processorId'] === 'Stripe' ? _t('payment_method_card') : 'PayPal';
            $pr['desc'] = $pr['processorId'] === 'Stripe' ? _t('payment_method_card_desc') : _t('payment_method_paypal_desc');
        }
        unset($pr);
        $error = in_array($this->query('error'), array("gateway", "cancelled", "unconfirmed", "choice", "consent"), true)
            ? $this->query('error') : "";
        $doneHours = 0;
        if ($state === 'done' && !empty($site->packageId)) {
            $paidPackage = $this->package->findByPk((int) $site->packageId);
            $doneHours = $paidPackage ? (int) $paidPackage->validationHours : 0;
        }

        $this->set("state", $state);
        $this->set("token", (string) $token);
        $this->set("siteTitle", $site ? (string) $site->siteTitle : "");
        $this->set("siteUrl", $site ? (string) $site->url : "");
        $this->set("siteValidated", $site && (string) $site->status === 'validated');
        $this->set("offerName", $offer ? (string) $offer->name : "");
        $this->set("offerPrice", $offer ? Money::label($offer->amount) : "");
        $this->set("speedUpTitle", sprintf(_t('speedUp_h1'), $offer ? (int) $offer->validationHours : 0));
        $this->set("doneText", sprintf(_t('speedUp_done'), $doneHours));
        $this->set("processors", $state === 'offer' ? $processors : array());
        $this->set("payButtons", $state === 'offer' ? PaymentMethods::buttons($processors) : array());
        $this->set("error", $error);
        $this->set("errorText", $error ? _t('payment_error_' . $error) : "");
        $this->set("refundOnFinalRefusal", SiteModeration::refundOnFinalRefusal());
    }

    /** Crée le paiement d'une accélération et envoie vers la page de paiement du service */
    public function speedUpStartAction()
    {
        $token = (string) $this->request->token;
        $back = AppRouter::getRewrittedUrl("/payment/speedUp/" . $token);
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect($back);
        }
        $site = SpeedUp::siteFromToken($token);
        $package = SpeedUp::offer();
        $processors = SpeedUp::processors();
        list($processorId, $method) = PaymentMethods::chosen($this->request, $processors);
        if (!SpeedUp::eligible($site) || empty($package) || !isset($processors[$processorId])) {
            $this->redirect($back . "?error=choice");
        }
        $noRefund = !SiteModeration::refundOnFinalRefusal();
        if ($noRefund && empty($this->request->noRefundAccepted)) {
            $this->redirect($back . "?error=consent");
        }

        // Paiement rattaché tout de suite à la fiche (used = 1) : il ne servira jamais de crédit pour une
        // nouvelle fiche, et markPaid() reconnaît une accélération à son siteId.
        $payment = new PaymentRecord();
        $payment->processorId = $processorId;
        $payment->packageId = $package->packageId;
        $payment->amount = $package->amount;
        $payment->currency = $processors[$processorId]['currency'] ? $processors[$processorId]['currency'] : 'EUR';
        $payment->description = Appearance::brandName() . Lang::colon()
                              . sprintf(_t('payment_item_name'), $package->name);
        $payment->ip = $this->request->getIp();
        $payment->userId = (int) $site->webmasterId;
        $payment->siteId = (int) $site->siteId;
        $payment->used = 1;
        $payment->status = 'unpaid';
        if ($noRefund) {
            $payment->noRefundAcceptedDate = date('Y-m-d H:i:s');
        }
        $payment->save();
        // Retour du prestataire sans être connecté : le paiement est reconnu par la session
        $this->session->set("speedUpPaymentId", (int) $payment->paymentId);
        $this->session->set("speedUpToken", $token);

        $returnUrl = $this->absoluteUrl("/payment/return/" . $processorId) . "?pid=" . $payment->paymentId;
        $cancelUrl = $this->absoluteUrl("/payment/cancel") . "?pid=" . $payment->paymentId;
        try {
            $record = $this->paymentProcessor->findByPk($processorId);
            if ($processorId === 'Stripe') {
                $gateway = new StripeCheckout($record);
                $checkout = $gateway->createSession($payment, $package, $returnUrl . "&session_id={CHECKOUT_SESSION_ID}",
                    $cancelUrl, (string) $site->webmasterEmail, array(
                        'name' => sprintf(_t('payment_item_title'), $package->name),
                        'description' => OfferText::pitch((string) $package->code, $package),
                        'image' => PaymentVisual::offer(),
                        'method' => $method,
                        'metadata' => array('kind' => 'speedup', 'offer' => $package->code, 'packageId' => $package->packageId,
                                            'siteId' => $site->siteId),
                    ));
            } else {
                $gateway = new PayPalCheckout($record);
                $checkout = $gateway->createOrder($payment, $returnUrl, $cancelUrl,
                    Appearance::brandName());
            }
        } catch (RuntimeException $e) {
            PaymentLog::failure('start', $processorId, $e, $payment->paymentId);
            $payment->status = 'denied';
            $payment->save();
            $this->redirect($back . "?error=gateway");
        }

        $this->payment->updateByPk(array("providerRef" => $checkout['id']), $payment->paymentId);
        $this->redirect($checkout['url']);
    }

    /**
     * Crée le paiement et envoie le webmaster sur la page de paiement du service
     */
    public function startAction()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect($this->moduleLink("selectPaymentOptions"));
        }

        $package = $this->package->findByPk((int) $this->request->packageId);
        $processors = $this->usableProcessors();
        list($processorId, $method) = PaymentMethods::chosen($this->request, $processors);

        if (empty($package) || $package->code === '' || !isset($processors[$processorId])) {
            $this->redirect($this->moduleLink("selectPaymentOptions") . "?error=choice");
        }
        $processor = $processors[$processorId];

        // Sans remboursement : accord exprès du webmaster, conservé avec le paiement
        // (examen demandé tout de suite, renonciation à la rétractation une fois l'examen fait)
        $noRefund = !SiteModeration::refundOnFinalRefusal();
        if ($noRefund && empty($this->request->noRefundAccepted)) {
            $this->redirect($this->moduleLink("selectPaymentOptions") . "?packageId=" . (int) $package->packageId . "&error=consent");
        }

        $payment = new PaymentRecord();
        $payment->processorId = $processorId;
        $payment->packageId = $package->packageId;
        $payment->amount = $package->amount;
        $payment->currency = $processor['currency'] ? $processor['currency'] : 'EUR';
        $payment->description = Appearance::brandName() . Lang::colon()
                              . sprintf(_t('payment_item_name'), $package->name);
        $payment->ip = $this->request->getIp();
        $payment->userId = $this->userId;
        $payment->status = 'unpaid';
        if ($noRefund) {
            $payment->noRefundAcceptedDate = date('Y-m-d H:i:s');
        }
        $payment->save();

        $returnUrl = $this->absoluteUrl("/payment/return/" . $processorId) . "?pid=" . $payment->paymentId;
        $cancelUrl = $this->absoluteUrl("/payment/cancel") . "?pid=" . $payment->paymentId . "&packageId=" . $package->packageId;

        try {
            $record = $this->paymentProcessor->findByPk($processorId);
            if ($processorId === 'Stripe') {
                $gateway = new StripeCheckout($record);
                $checkout = $gateway->createSession($payment, $package, $returnUrl . "&session_id={CHECKOUT_SESSION_ID}",
                    $cancelUrl, $this->session->get("email"), array(
                        'name' => sprintf(_t('payment_item_title'), $package->name),
                        // Phrase de présentation de l'offre, quand elle existe (offres livrées avec le script)
                        'description' => OfferText::pitch((string) $package->code, $package),
                        'image' => PaymentVisual::offer(),
                        'method' => $method,
                        'metadata' => array('kind' => 'listing', 'offer' => $package->code, 'packageId' => $package->packageId),
                    ));
            } else {
                $gateway = new PayPalCheckout($record);
                $checkout = $gateway->createOrder($payment, $returnUrl, $cancelUrl,
                    Appearance::brandName());
            }
        } catch (RuntimeException $e) {
            PaymentLog::failure('start', $processorId, $e, $payment->paymentId);
            $payment->status = 'denied';
            $payment->save();
            $this->redirect($this->moduleLink("selectPaymentOptions") . "?packageId=" . $package->packageId . "&error=gateway");
        }

        $this->payment->updateByPk(array("providerRef" => $checkout['id']), $payment->paymentId);
        $this->redirect($checkout['url']);
    }

    /**
     * Retour depuis le service de paiement : le paiement est vérifié chez le service,
     * jamais d'après l'adresse de retour seule.
     */
    public function returnAction($processorId = "")
    {
        $payment = $this->ownPayment((int) $this->query('pid'));
        if (empty($payment) || $payment->processorId !== $processorId) {
            return $this->return404();
        }

        if ($payment->status !== 'paid') {
            $paid = false;
            $failed = false;
            try {
                $record = $this->paymentProcessor->findByPk($processorId);
                if ($processorId === 'Stripe') {
                    $gateway = new StripeCheckout($record);
                    $sessionId = $this->query('session_id');
                    $paid = $sessionId === (string) $payment->providerRef && $gateway->isSessionPaid($sessionId, $payment);
                } elseif ($processorId === 'PayPal') {
                    $gateway = new PayPalCheckout($record);
                    $orderId = $this->query('token');
                    $paid = $orderId === (string) $payment->providerRef && $gateway->captureOrder($orderId, $payment);
                }
            } catch (RuntimeException $e) {
                $failed = true;
                PaymentLog::failure('return', $processorId, $e, $payment->paymentId);
            }

            if (!$paid) {
                if (!$failed) {
                    PaymentLog::add('return', $processorId, 'unconfirmed', '', $payment->paymentId);
                }
                if ($this->isSpeedUp($payment)) {
                    $this->leave($this->speedUpPage() . "?error=unconfirmed");
                }
                if (!empty($payment->adBookingId)) {
                    $this->leave(AppRouter::getRewrittedUrl("/advertise/mine") . "?error=unconfirmed");
                }
                $this->leave($this->moduleLink("selectPaymentOptions") . "?packageId=" . $payment->packageId . "&error=unconfirmed");
            }
            $this->markPaid($payment);
        }

        // Accélération d'un site déjà proposé : retour sur sa page, qui confirme le passage en offre payante
        if ($this->isSpeedUp($payment)) {
            $this->leave($this->speedUpPage());
        }
        // Paiement d'un emplacement publicitaire : retour sur « Mes publicités »
        if (!empty($payment->adBookingId)) {
            $this->leave(AppRouter::getRewrittedUrl("/advertise/mine") . "?paid=1");
        }
        if ($payment->used) {
            $this->leave(AppRouter::getRewrittedUrl("/webmaster/manage"));
        }
        $this->leave(AppRouter::getRewrittedUrl("/webmaster/submitWebsite/premium"));
    }

    /**
     * Le webmaster a renoncé sur la page de paiement
     */
    public function cancelAction()
    {
        $payment = $this->ownPayment((int) $this->query('pid'));
        if (!empty($payment) && $payment->status === 'unpaid') {
            $payment->status = 'denied';
            $payment->save();
        }
        if (!empty($payment) && $this->isSpeedUp($payment)) {
            $this->leave($this->speedUpPage() . "?error=cancelled");
        }
        // Publicité : la commande est abandonnée et l'emplacement se libère tout de suite
        if (!empty($payment) && !empty($payment->adBookingId)) {
            $booking = $this->adBooking->findByPk((int) $payment->adBookingId);
            if (!empty($booking) && $booking->status === 'unpaid') {
                $this->adBooking->updateByPk(array("status" => "cancelled"), $booking->bookingId);
                $this->leave(AppRouter::getRewrittedUrl("/advertise/order/" . $booking->slotCode) . "?error=cancelled");
            }
            $this->leave(AppRouter::getRewrittedUrl("/advertise/mine"));
        }
        $this->leave($this->moduleLink("selectPaymentOptions") . "?packageId=" . (int) $this->query('packageId') . "&error=cancelled");
    }

    /**
     * Notification de Stripe (si le webmaster ferme la page avant de revenir).
     * À déclarer chez Stripe : événement checkout.session.completed vers /payment/stripeWebhook
     */
    public function stripeWebhookAction()
    {
        $this->autoRender = false;
        $payload = file_get_contents('php://input');
        $record = $this->paymentProcessor->findByPk('Stripe');
        $gateway = new StripeCheckout($record);
        $event = $gateway->parseWebhook($payload, $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '');

        if ($event === null) {
            // Une vraie notification de Stripe porte toujours cette signature ; le reste vient de robots
            if (preg_match('/^t=\d+,.*v1=[0-9a-f]{64}/', (string) ($_SERVER['HTTP_STRIPE_SIGNATURE'] ?? ''))) {
                PaymentLog::add('webhook', 'Stripe', 'signature');
            }
            http_response_code(400);
            return;
        }

        if (in_array($event['type'] ?? '', array('checkout.session.completed', 'checkout.session.async_payment_succeeded'), true)) {
            $session = $event['data']['object'] ?? array();
            $payment = $this->payment->findByPk((int) ($session['client_reference_id'] ?? 0));
            if (!empty($payment) && $payment->processorId === 'Stripe'
                && (string) $payment->providerRef === (string) ($session['id'] ?? '')
                && $payment->status !== 'paid') {
                if (StripeCheckout::sessionMatches($session, $payment)) {
                    $this->markPaid($payment);
                } elseif (($session['payment_status'] ?? '') === 'paid') {
                    // Encaissé par Stripe, mais pas au montant ou dans la devise de la commande
                    PaymentLog::add('webhook', 'Stripe', 'mismatch', '', $payment->paymentId);
                }
            }
        }
        http_response_code(200);
    }

    /**
     * Journal des erreurs de paiement pour un outil de suivi (components/PaymentLog.php), en JSON. La clé, créée dans
     * Réglages > Moyens de paiement, arrive dans l'en-tête X-Arfooo-Key, jamais dans l'adresse.
     */
    public function journalAction()
    {
        if (!PaymentLog::keyMatches($_SERVER['HTTP_X_ARFOOO_KEY'] ?? '')) {
            return $this->return404();
        }
        $this->autoRender = false;
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex, nofollow');
        $errors = array();
        foreach (PaymentLog::recent(30) as $log) {
            $errors[] = array('id' => (int) $log['logId'], 'step' => $log['step'], 'processor' => $log['processorId'],
                'cause' => $log['cause'], 'message' => $log['message'], 'count' => (int) $log['occurrences'],
                'payment' => (int) $log['paymentId'], 'first' => strtotime($log['firstDate']), 'last' => strtotime($log['lastDate']));
        }
        echo json_encode(array('errors' => $errors), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Fin du retour de paiement. Un webmaster est redirigé. Un administrateur passe par une page relais :
     * la suite est alors demandée par l'annuaire lui-même, et l'Acl le reconnaît de nouveau.
     */
    private function leave($url)
    {
        if ($this->session->get("role") === "webmaster") {
            $this->redirect($url);
        }
        $safe = htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');
        $label = htmlspecialchars(_t('payment_continue'), ENT_QUOTES, 'UTF-8');
        header('Content-Type: text/html; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow');
        echo '<!doctype html><html><head><meta charset="utf-8"><meta http-equiv="refresh" content="0;url=' . $safe . '">'
            . '<title>' . $label . '</title></head><body><p><a href="' . $safe . '">' . $label . '</a></p></body></html>';
        exit();
    }

    private function markPaid($payment)
    {
        $payment->status = 'paid';
        $payment->save();
        // Paiement d'un emplacement publicitaire : la commande passe à la relecture
        if (!empty($payment->adBookingId)) {
            SponsoredAds::onPaid($payment);
        } elseif (!empty($payment->siteId)) {
            // Accélération d'un site déjà proposé (seul cas où un paiement non payé porte déjà un numéro de fiche)
            SpeedUp::apply($payment);
        }
    }

    /** Paiement d'accélération créé dans cette session (speedUpStart) */
    private function isSpeedUp($payment)
    {
        return !empty($payment) && empty($payment->adBookingId) && !empty($payment->siteId)
            && (int) $this->session->get("speedUpPaymentId") === (int) $payment->paymentId;
    }

    private function speedUpPage()
    {
        return AppRouter::getRewrittedUrl("/payment/speedUp/" . (string) $this->session->get("speedUpToken"));
    }

    private function ownPayment($paymentId)
    {
        $payment = $paymentId ? $this->payment->findByPk($paymentId) : null;
        if (empty($payment)) {
            return null;
        }
        // Accélération payée sans être connecté : reconnue par la session qui l'a lancée
        if ((int) $this->session->get("speedUpPaymentId") === (int) $payment->paymentId) {
            return $payment;
        }
        if ((int) $payment->userId !== (int) $this->userId) {
            return null;
        }
        return $payment;
    }

    /**
     * Offres payantes, dans l'ordre d'affichage
     */
    private function paidPackages()
    {
        $c = new Criteria();
        $c->add("code", "", "<>");
        $c->addOrder("position");
        return $this->package->findAll($c);
    }

    /**
     * Moyens de paiement activés dans l'administration ET dont les clés sont saisies
     */
    private function usableProcessors()
    {
        $c = new Criteria();
        $c->add("active", "1");
        $c->add("processorId", array("PayPal", "Stripe"), "IN");
        $usable = array();
        foreach ($this->paymentProcessor->findAll($c) as $p) {
            $record = $this->paymentProcessor->findByPk($p['processorId']);
            $gateway = $p['processorId'] === 'Stripe' ? new StripeCheckout($record) : new PayPalCheckout($record);
            if ($gateway->isConfigured()) {
                $usable[$p['processorId']] = $p;
            }
        }
        return $usable;
    }

    /**
     * Paramètre d'adresse (?cle=valeur) : la requête d'Arfooo ne contient que les données POST
     */
    private function query($key)
    {
        return isset($_GET[$key]) && is_string($_GET[$key]) ? $_GET[$key] : '';
    }

    private function absoluteUrl($path)
    {
        $root = parse_url((string) Config::get('siteRootUrl'));
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
                . (isset($root['port']) ? ':' . $root['port'] : '');
        return $origin . AppRouter::getRewrittedUrl($path);
    }
}
