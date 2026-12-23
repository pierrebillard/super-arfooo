<?php
/**
 * Super Arfooo - page « Publicité » : emplacements à vendre, commande d'un annonceur, suivi de ses publicités
 * (novembre 2026)
 *
 * Parcours : /advertise (prix et disponibilité, ouvert à tous), /advertise/order/<emplacement> (formulaire, compte
 * obligatoire), paiement chez Stripe ou PayPal, retour par /payment/return qui confirme le paiement, puis
 * /advertise/mine. La publicité s'affiche après la relecture de l'annuairiste (administration, Publicité).
 * Si une retouche est demandée, l'annonceur corrige sa publicité par /advertise/edit/<commande>, sans repayer.
 * Règles et affichage : components/SponsoredAds.php.
 */
class AdvertiseController extends AppController
{
    private static $errors = array(
        "choice", "busy", "title", "text", "url", "category", "consent", "gateway", "cancelled", "price",
        "image_missing", "image_big", "image_upload", "image_format", "image_small",
    );

    /** La page des prix est publique ; commander demande un compte */
    function init()
    {
        foreach (array('webmaster', 'administrator') as $role) {
            $this->acl->allow($role, $this->name, "*");
        }
        $this->acl->allow('guest', $this->name, "index");
        // Tables de la publicité absentes (base pas encore mise à jour) : la page n'existe pas
        if (!SponsoredAds::installed()) {
            $this->return404();
            exit;
        }
        if (!$this->acl->isAllowed($this->session->get("role"), $this->name, $this->action)) {
            // L'annonceur reviendra sur sa commande une fois connecté (WebmasterController::loginAction)
            if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && in_array($this->action, array("order", "mine", "edit"), true)) {
                $this->session->set("afterLogin", (string) ($_SERVER['REQUEST_URI'] ?? ''));
            }
            $this->redirect(AppRouter::getRewrittedUrl("/webmaster/login"));
        }
    }

    /** Emplacements à vendre, prix et disponibilité */
    public function indexAction()
    {
        $slots = SponsoredAds::forSale();
        if (!$slots) {
            return $this->return404();
        }

        $cards = array();
        foreach ($slots as $code => $slot) {
            $occupant = $code === 'categorySponsor' ? null : SponsoredAds::occupant($code);
            $state = '';
            if ($occupant) {
                $state = ($occupant['status'] === 'live' && !empty($occupant['endDate']))
                    ? sprintf(_t('advertise_free_on'), Lang::date($occupant['endDate'], 'd/m/Y'))
                    : _t('advertise_busy');
            }
            $cards[] = array(
                'code' => $code,
                'name' => _t('adSlot_' . $code),
                'desc' => _t('adSlot_' . $code . '_desc'),
                'options' => $this->durations($slot),
                'busy' => (bool) $occupant,
                'state' => $state,
                'path' => '/advertise/order/' . $code,
            );
        }
        $this->set("cards", $cards);
        $this->set("struckNote", $this->struckNote(array_merge(...array_column($cards, 'options'))));
        $this->setPricing();
    }

    /** Formulaire de commande d'un emplacement */
    public function orderAction($code = "")
    {
        $slots = SponsoredAds::forSale();
        if (!isset($slots[$code])) {
            return $this->return404();
        }

        // Ce que l'annonceur avait saisi avant une erreur
        $draft = $this->session->get("adOrderDraft");
        $this->session->del("adOrderDraft");
        if (!is_array($draft) || !isset($draft['code']) || $draft['code'] !== $code) {
            $draft = array();
        }
        $draft += array('days' => 0, 'format' => 'text', 'title' => '', 'text' => '', 'url' => '', 'categoryId' => 0);

        $durations = $this->durations($slots[$code], (int) $draft['days']);

        // Sponsor d'une catégorie : les catégories principales, plus celle d'où vient l'annonceur
        $categories = array();
        $wanted = (int) $this->query('category') ?: (int) $draft['categoryId'];
        if ($code === 'categorySponsor') {
            $c = new Criteria();
            $c->add("parentCategoryId", 0);
            $c->addOrder("name");
            foreach ($this->category->findAll($c, "categoryId, name") as $row) {
                $categories[(int) $row['categoryId']] = $row['name'];
            }
            if ($wanted && !isset($categories[$wanted])) {
                $row = $this->category->findByPk($wanted, "categoryId, name");
                if (!empty($row)) {
                    $categories = array($wanted => $row->name) + $categories;
                }
            }
            if (!isset($categories[$wanted])) {
                $wanted = 0;
            }
        }
        $categoryList = array();
        foreach ($categories as $id => $name) {
            $taken = (bool) SponsoredAds::occupant('categorySponsor', $id);
            $categoryList[] = array('id' => $id, 'name' => $name, 'selected' => $id === $wanted, 'taken' => $taken);
        }

        $processors = SponsoredAds::usableProcessors();
        $first = true;
        foreach ($processors as &$pr) {
            $pr['checked'] = $first;
            $first = false;
            $pr['label'] = $pr['processorId'] === 'Stripe' ? _t('payment_method_card') : 'PayPal';
            $pr['desc'] = $pr['processorId'] === 'Stripe' ? _t('payment_method_card_desc') : _t('payment_method_paypal_desc');
        }
        unset($pr);

        $error = in_array($this->query('error'), self::$errors, true) ? $this->query('error') : "";

        $this->set("code", $code);
        $this->set("slotName", _t('adSlot_' . $code));
        $this->set("slotDesc", _t('adSlot_' . $code . '_desc'));
        $this->set("busy", $code !== 'categorySponsor' && (bool) SponsoredAds::occupant($code));
        $this->set("durations", $durations);
        $this->set("isSponsor", $code === 'categorySponsor');
        $this->set("categoryList", $categoryList);
        $this->set("processors", $processors);
        $this->set("payButtons", PaymentMethods::buttons($processors));
        $this->set("draft", $draft);
        $this->set("error", $error);
        $this->set("errorText", $error ? _t('advertise_error_' . $error) : "");
        $this->setPricing();
        $this->set("struckNote", $this->struckNote($durations));
        $this->set("titleMax", SponsoredAds::TITLE_MAX);
        $this->set("textMax", SponsoredAds::TEXT_MAX);
    }

    /** Enregistre la commande, crée le paiement et envoie l'annonceur chez Stripe ou PayPal */
    public function startAction()
    {
        $r = $this->request;
        $code = (string) $r->code;
        $slots = SponsoredAds::forSale();
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($slots[$code])) {
            $this->redirect(AppRouter::getRewrittedUrl("/advertise"));
        }

        $days = (int) $r->days;
        $format = $r->format === 'image' ? 'image' : 'text';
        $title = trim(preg_replace('/\s+/u', ' ', (string) $r->title));
        $text = $format === 'text' ? trim(preg_replace('/\s+/u', ' ', (string) $r->text)) : '';
        $url = trim((string) $r->url);
        $categoryId = $code === 'categorySponsor' ? (int) $r->categoryId : 0;

        $this->session->set("adOrderDraft", array('code' => $code, 'days' => $days, 'format' => $format, 'title' => $title,
            'text' => $text, 'url' => $url, 'categoryId' => $categoryId));

        $prices = SponsoredAds::prices($slots[$code]);
        $processors = SponsoredAds::usableProcessors();
        list($processorId, $method) = PaymentMethods::chosen($r, $processors);
        if (!isset($prices[$days]) || !isset($processors[$processorId])) {
            $this->fail($code, "choice", $categoryId);
        }
        // Une promotion a commencé ou fini depuis l'affichage du formulaire : on remontre les prix avant de payer
        if ((string) $r->quote !== SponsoredAds::quote()) {
            $this->fail($code, "price", $categoryId);
        }
        if ($code === 'categorySponsor' && (!$categoryId || empty($this->category->findByPk($categoryId, "categoryId")))) {
            $this->fail($code, "category", $categoryId);
        }
        if (SponsoredAds::occupant($code, $categoryId)) {
            $this->fail($code, "busy", $categoryId);
        }
        $contentError = SponsoredAds::contentError($title, $text, $url);
        if ($contentError !== '') {
            $this->fail($code, $contentError, $categoryId);
        }
        if (empty($r->bookingConsent)) {
            $this->fail($code, "consent", $categoryId);
        }

        // Bannière : contrôlée en dernier, enregistrée seulement quand tout le reste est bon
        $imageSrc = '';
        if ($format === 'image') {
            try {
                $upload = SponsoredAds::validateImage();
                if ($upload === null) {
                    $this->fail($code, "image_missing", $categoryId);
                }
                $imageSrc = SponsoredAds::storeImage($upload);
            } catch (Exception $e) {
                $this->fail($code, str_replace('advertise_error_', '', $e->getMessage()), $categoryId);
            }
        }

        $processor = $processors[$processorId];
        $currency = $processor['currency'] ? $processor['currency'] : 'EUR';

        $booking = new AdBookingRecord();
        $booking->slotCode = $code;
        $booking->categoryId = $categoryId;
        $booking->userId = (int) $this->userId;
        $booking->format = $format;
        $booking->title = $title;
        $booking->text = $text;
        $booking->url = $url;
        $booking->imageSrc = $imageSrc;
        $booking->days = $days;
        $booking->amount = $prices[$days];
        $booking->currency = $currency;
        $booking->status = 'unpaid';
        $booking->createDate = date('Y-m-d H:i:s');
        $booking->save();

        $brand = Appearance::brandName();
        $payment = new PaymentRecord();
        $payment->processorId = $processorId;
        $payment->packageId = 0;
        $payment->adBookingId = $booking->bookingId;
        // Jamais un crédit de fiche payante (voir aussi PaymentModel::getUnusedPaidOne)
        $payment->used = 1;
        $payment->amount = $prices[$days];
        $payment->currency = $currency;
        $payment->description = $brand . Lang::colon() . sprintf(_t('advertise_payment_item'), _t('adSlot_' . $code), _t('advertise_days_' . $days));
        $payment->ip = $this->request->getIp();
        $payment->userId = $this->userId;
        $payment->status = 'unpaid';
        // Accord donné sur le formulaire : diffusion dès la validation, plus de rétractation une fois en ligne
        $payment->noRefundAcceptedDate = date('Y-m-d H:i:s');
        $payment->save();
        $this->adBooking->updateByPk(array("paymentId" => $payment->paymentId), $booking->bookingId);

        $returnUrl = $this->absoluteUrl("/payment/return/" . $processorId) . "?pid=" . $payment->paymentId;
        $cancelUrl = $this->absoluteUrl("/payment/cancel") . "?pid=" . $payment->paymentId;
        try {
            $record = $this->paymentProcessor->findByPk($processorId);
            if ($processorId === 'Stripe') {
                $checkout = (new StripeCheckout($record))->createSession($payment, null,
                    $returnUrl . "&session_id={CHECKOUT_SESSION_ID}", $cancelUrl, $this->session->get("email"), array(
                        'name' => sprintf(_t('advertise_payment_name'), _t('adSlot_' . $code), _t('advertise_days_' . $days)),
                        'description' => _t('advertise_payment_desc'),
                        'image' => PaymentVisual::slot($code),
                        'expiresInMinutes' => SponsoredAds::CHECKOUT_MINUTES,
                        'method' => $method,
                        'metadata' => array('kind' => 'ad', 'slot' => $code, 'days' => $days, 'format' => $format,
                            'bookingId' => $booking->bookingId, 'categoryId' => $categoryId ?: '',
                            'promo' => SponsoredAds::promo() ? SponsoredAds::promo()['percent'] : ''),
                    ));
            } else {
                $checkout = (new PayPalCheckout($record))->createOrder($payment, $returnUrl, $cancelUrl, $brand);
            }
        } catch (RuntimeException $e) {
            error_log("Arfooo publicité, paiement " . $processorId . " n°" . $payment->paymentId . " : " . $e->getMessage());
            $this->payment->updateByPk(array("status" => "denied"), $payment->paymentId);
            $this->adBooking->updateByPk(array("status" => "cancelled"), $booking->bookingId);
            SponsoredAds::deleteImage($imageSrc);
            $this->fail($code, "gateway", $categoryId);
        }

        $this->session->del("adOrderDraft");
        $this->payment->updateByPk(array("providerRef" => $checkout['id']), $payment->paymentId);
        $this->redirect($checkout['url']);
    }

    /** Correction demandée à la relecture : le formulaire de la publicité, sans durée ni paiement */
    public function editAction($bookingId = 0)
    {
        $booking = $this->ownCorrection((int) $bookingId);
        if (!$booking) {
            $this->redirect(AppRouter::getRewrittedUrl("/advertise/mine"));
        }

        // Ce que l'annonceur avait saisi avant une erreur, sinon la publicité telle qu'elle est enregistrée
        $draft = $this->session->get("adFixDraft");
        $this->session->del("adFixDraft");
        if (!is_array($draft) || !isset($draft['id']) || (int) $draft['id'] !== (int) $booking->bookingId) {
            $draft = array('format' => $booking->format, 'title' => $booking->title, 'text' => $booking->text,
                'url' => $booking->url);
        }
        $error = in_array($this->query('error'), self::$errors, true) ? $this->query('error') : "";

        $this->set("bookingId", (int) $booking->bookingId);
        $this->set("slotName", _t('adSlot_' . $booking->slotCode));
        $this->set("asked", $booking->refusalReason);
        $this->set("draft", $draft);
        $this->set("currentImage", $booking->imageSrc !== '' ? SponsoredAds::imageUrl($booking->imageSrc) : '');
        $this->set("error", $error);
        $this->set("errorText", $error ? _t('advertise_error_' . $error) : "");
        $this->set("titleMax", SponsoredAds::TITLE_MAX);
        $this->set("textMax", SponsoredAds::TEXT_MAX);
    }

    /** Enregistre la correction : la publicité repart en relecture, l'emplacement et le paiement ne bougent pas */
    public function updateAction()
    {
        $r = $this->request;
        $booking = $this->ownCorrection((int) $r->bookingId);
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !$booking) {
            $this->redirect(AppRouter::getRewrittedUrl("/advertise/mine"));
        }

        $format = $r->format === 'image' ? 'image' : 'text';
        $title = trim(preg_replace('/\s+/u', ' ', (string) $r->title));
        $text = $format === 'text' ? trim(preg_replace('/\s+/u', ' ', (string) $r->text)) : '';
        $url = trim((string) $r->url);
        $this->session->set("adFixDraft", array('id' => (int) $booking->bookingId, 'format' => $format, 'title' => $title,
            'text' => $text, 'url' => $url));

        $back = AppRouter::getRewrittedUrl("/advertise/edit/" . (int) $booking->bookingId) . "?error=";
        $contentError = SponsoredAds::contentError($title, $text, $url);
        if ($contentError !== '') {
            $this->redirect($back . $contentError);
        }

        // Bannière : une nouvelle remplace l'ancienne ; sans nouvel envoi, l'ancienne est gardée
        $imageSrc = '';
        if ($format === 'image') {
            try {
                $upload = SponsoredAds::validateImage();
                if ($upload !== null) {
                    $imageSrc = SponsoredAds::storeImage($upload);
                } elseif ($booking->format === 'image' && $booking->imageSrc !== '') {
                    $imageSrc = $booking->imageSrc;
                } else {
                    $this->redirect($back . "image_missing");
                }
            } catch (Exception $e) {
                $this->redirect($back . str_replace('advertise_error_', '', $e->getMessage()));
            }
        }

        SponsoredAds::resubmit($booking, array('format' => $format, 'title' => $title, 'text' => $text, 'url' => $url,
            'imageSrc' => $imageSrc));
        $this->session->del("adFixDraft");
        $this->redirect(AppRouter::getRewrittedUrl("/advertise/mine") . "?fixed=1");
    }

    /** La commande de l'annonceur connecté, seulement si une correction lui est demandée */
    private function ownCorrection($bookingId)
    {
        $booking = $bookingId ? $this->adBooking->findByPk($bookingId) : null;
        if (empty($booking) || (int) $booking->userId !== (int) $this->userId || $booking->status !== 'correction') {
            return null;
        }

        return $booking;
    }

    /** Les publicités de l'annonceur connecté */
    public function mineAction()
    {
        $c = new Criteria();
        $c->add("userId", (int) $this->userId);
        $c->add("status", "cancelled", "<>");
        $c->addOrder("bookingId DESC");
        $rows = array();
        foreach ($this->adBooking->findAll($c) as $b) {
            $rows[] = array(
                'name' => _t('adSlot_' . $b['slotCode']),
                'title' => $b['title'],
                'url' => $b['url'],
                'duration' => _t('advertise_days_' . (int) $b['days']),
                'price' => SponsoredAds::priceLabel($b['amount']),
                'status' => $b['status'],
                'statusText' => _t('advertise_status_' . $b['status']),
                'until' => ($b['status'] === 'live' && !empty($b['endDate'])) ? Lang::date($b['endDate'], 'd/m/Y') : '',
                'reason' => in_array($b['status'], array('refused', 'correction'), true) ? $b['refusalReason'] : '',
                'editPath' => $b['status'] === 'correction' ? '/advertise/edit/' . (int) $b['bookingId'] : '',
            );
        }
        $this->set("rows", $rows);
        $this->set("paid", $this->query('paid') === '1');
        $this->set("fixed", $this->query('fixed') === '1');
        $this->set("unconfirmed", $this->query('error') === 'unconfirmed');
        $this->set("canOrder", (bool) SponsoredAds::forSale());
    }

    /** Durées vendues d'un emplacement, prêtes pour le gabarit */
    private function durations($slot, $selected = 0)
    {
        $list = array();
        foreach (SponsoredAds::priceTable($slot) as $days => $row) {
            $list[] = array('days' => $days, 'label' => _t('advertise_days_' . $days),
                'price' => SponsoredAds::priceLabel($row['price']), 'checked' => $days === $selected,
                'struck' => $row['struck'] > 0 ? SponsoredAds::priceLabel($row['struck']) : '',
                'saving' => $row['saving'], 'kind' => $row['kind']);
        }
        if ($list && !array_filter(array_column($list, 'checked'))) {
            // Sans choix précédent : la durée du milieu, celle d'un mois quand elle est vendue
            $list[min(1, count($list) - 1)]['checked'] = true;
        }

        return $list;
    }

    /**
     * Promotion en cours, pour le bandeau et son compte à rebours : pourcentage, secondes restantes, date de fin.
     * Donne aussi la légende des prix barrés (promotion, ou tarif à la semaine) et l'empreinte des prix.
     */
    private function setPricing()
    {
        $promo = SponsoredAds::promo();
        $this->set("promo", $promo ? array(
            'percent' => $promo['percent'],
            'remaining' => $promo['remaining'],
            'endText' => date(Lang::current() === 'en' ? 'd/m/Y H:i' : 'd/m/Y \à H\hi', $promo['end']),
        ) : null);
        $this->set("quote", SponsoredAds::quote());
    }

    /** Légende à écrire sous les prix : « promo », « rate » (tarif à la semaine) ou rien si aucun prix n'est barré */
    private function struckNote(array $options)
    {
        foreach ($options as $option) {
            if ($option['kind'] !== '') {
                return $option['kind'];
            }
        }

        return '';
    }

    /** Retour au formulaire avec l'erreur ; la saisie est gardée en session */
    private function fail($code, $error, $categoryId = 0)
    {
        $this->redirect(AppRouter::getRewrittedUrl("/advertise/order/" . $code) . "?error=" . $error
            . ($categoryId ? "&category=" . (int) $categoryId : ""));
    }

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
