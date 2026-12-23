<?php
/**
 * Super Arfooo - emplacements publicitaires vendus à durée fixe (novembre 2026)
 *
 * Quatre emplacements : « home » (accueil), « category » (haut de toutes les catégories), « site » (fiche d'un
 * site) et « categorySponsor » (une catégorie précise, un annonceur par catégorie). Un seul annonceur à la fois
 * par emplacement.
 *
 * Vie d'une commande (table adbookings) :
 *   unpaid   commande créée, paiement en cours (l'emplacement est retenu 30 minutes) ;
 *   pending     payée, en attente de relecture par l'annuairiste ;
 *   correction  l'annuairiste demande une retouche : l'annonceur modifie sa publicité, l'emplacement lui
 *               reste, rien n'est remboursé, et la commande repart en relecture ;
 *   live        validée : la durée achetée court de startDate à endDate ;
 *   refused     refusée pour de bon (cas rare : contenu illégal, par exemple), le paiement est remboursé ;
 *   expired  durée écoulée ;  cancelled  abandonnée avant paiement, ou retirée par l'annuairiste.
 *
 * Affichage : {sponsored slot="home"} dans les gabarits. Le lien d'une publicité porte toujours
 * rel="sponsored nofollow" : un lien payé ne doit pas transmettre de popularité (règles de Google).
 */
class SponsoredAds
{
    const CODES = array('home', 'category', 'site', 'categorySponsor');
    const DAYS = array(7, 30, 90);
    // Réservation d'un emplacement pendant le paiement ; la page de paiement Stripe expire avant elle (CHECKOUT_MINUTES,
    // Stripe exige au moins 30 minutes), pour qu'un paiement ne puisse pas arriver une fois l'emplacement rendu
    const HOLD_MINUTES = 40;
    const CHECKOUT_MINUTES = 32;
    const TITLE_MAX = 60;
    const TEXT_MAX = 140;

    const IMAGE_FIELD = 'bookingImage';
    const IMAGE_MAX_BYTES = 1048576;   // 1 Mo
    const IMAGE_MAX_WIDTH = 970;
    const IMAGE_MAX_HEIGHT = 250;
    const IMAGE_MIN_WIDTH = 200;
    const IMAGE_MIN_HEIGHT = 50;

    private static $imageTypes = array('image/png' => 'png', 'image/jpeg' => 'jpeg', 'image/webp' => 'webp');
    private static $slots = null;
    private static $forSale = null;
    private static $occupied = null;

    /** Les tables existent-elles ? (migration 038 passée) */
    public static function installed()
    {
        $all = Config::getAll();

        return !empty($all['adSalesInstalled']);
    }

    /** Tous les emplacements, par code */
    public static function slots()
    {
        if (self::$slots === null) {
            self::$slots = array();
            if (self::installed()) {
                // Gardés en cache : la liste est lue sur chaque page publique (pied de page, emplacements)
                $cache = Cacher::getInstance();
                $rows = $cache->load('adSlots');
                if (!is_array($rows)) {
                    $c = new Criteria();
                    $c->addOrder("position");
                    $rows = Model::factoryInstance('adSlot')->findAll($c);
                    $cache->save($rows, 'adSlots', true, array("adslot"));
                }
                foreach ($rows as $slot) {
                    if (in_array($slot['code'], self::CODES, true)) {
                        self::$slots[$slot['code']] = $slot;
                    }
                }
            }
        }

        return self::$slots;
    }

    /** Après un changement de prix ou d'ouverture dans l'administration */
    public static function clearCache()
    {
        Cacher::getInstance()->clean("tag", array("adslot"));
        self::reset();
    }

    /** Lien « Annoncer sur ce site » du pied de page, quand un emplacement est à vendre */
    public static function footerLink()
    {
        if (!self::forSale()) {
            return '';
        }

        return '<li><a href="' . self::e(AppRouter::getRewrittedUrl('/advertise')) . '">'
            . self::e(_t('sponsored_footer_link')) . '</a></li>';
    }

    /** Durées vendues d'un emplacement, au prix normal : nombre de jours => prix */
    public static function basePrices($slot)
    {
        $prices = array();
        foreach (self::DAYS as $days) {
            $price = (float) $slot['price' . $days];
            if ($price > 0) {
                $prices[$days] = $price;
            }
        }

        return $prices;
    }

    /**
     * Promotion en cours sur tous les emplacements, ou null : réglages adPromoPercent (1 à 90) et adPromoEnd
     * (date et heure de fin), saisis dans Publicité > Emplacements à vendre.
     * Elle s'arrête seule à l'heure dite : le compte à rebours affiché est celui de cette fin, pas un décor.
     */
    public static function promo()
    {
        $all = Config::getAll();
        $percent = isset($all['adPromoPercent']) ? (int) $all['adPromoPercent'] : 0;
        $end = empty($all['adPromoEnd']) ? 0 : (int) strtotime((string) $all['adPromoEnd']);
        if ($percent < 1 || $percent > 90 || $end <= time()) {
            return null;
        }

        return array('percent' => $percent, 'end' => $end, 'remaining' => $end - time());
    }

    /** Prix réellement payé aujourd'hui (promotion comprise) : nombre de jours => prix */
    public static function prices($slot)
    {
        $prices = self::basePrices($slot);
        $promo = self::promo();
        if ($promo) {
            foreach ($prices as $days => $price) {
                $prices[$days] = max(0.5, round($price * (100 - $promo['percent']) / 100, 2));
            }
        }

        return $prices;
    }

    /**
     * Tableau des prix d'un emplacement, avec le prix barré et l'économie de chaque durée.
     * Le prix barré est toujours un prix pratiqué par l'annuaire :
     *  - promotion en cours : le prix normal de cette durée (kind « promo ») ;
     *  - sinon, pour 1 mois et 3 mois : ce que coûterait la même durée au tarif d'une semaine (kind « rate »).
     */
    public static function priceTable($slot)
    {
        $base = self::basePrices($slot);
        $paid = self::prices($slot);
        $promo = self::promo();
        $table = array();
        foreach ($paid as $days => $price) {
            $struck = 0;
            $kind = '';
            if ($promo) {
                $struck = $base[$days];
                $kind = 'promo';
            } elseif ($days > 7 && isset($base[7])) {
                $struck = round($base[7] * $days / 7, 2);
                $kind = 'rate';
            }
            if ($struck <= $price) {
                $struck = 0;
                $kind = '';
            }
            $table[$days] = array(
                'days' => $days,
                'price' => $price,
                'struck' => $struck,
                'saving' => $struck > 0 ? (int) round((1 - $price / $struck) * 100) : 0,
                'kind' => $kind,
            );
        }

        return $table;
    }

    /** Empreinte des prix en cours : elle change quand une promotion commence ou finit */
    public static function quote()
    {
        $promo = self::promo();

        return $promo ? $promo['percent'] . '-' . $promo['end'] : 'normal';
    }

    /** Emplacements ouverts à la vente : actifs, avec un prix, et un moyen de paiement utilisable */
    public static function forSale()
    {
        if (self::$forSale === null) {
            self::$forSale = array();
            foreach (self::slots() as $code => $slot) {
                if (!empty($slot['active']) && self::basePrices($slot)) {
                    self::$forSale[$code] = $slot;
                }
            }
            if (self::$forSale && !self::usableProcessors()) {
                self::$forSale = array();
            }
        }

        return self::$forSale;
    }

    /** Moyens de paiement activés dans l'administration et dont les clés sont saisies */
    public static function usableProcessors()
    {
        $c = new Criteria();
        $c->add("active", "1");
        $c->add("processorId", array("PayPal", "Stripe"), "IN");
        $model = Model::factoryInstance('paymentProcessor');
        $usable = array();
        foreach ($model->findAll($c) as $p) {
            $record = $model->findByPk($p['processorId']);
            $gateway = $p['processorId'] === 'Stripe' ? new StripeCheckout($record) : new PayPalCheckout($record);
            if ($gateway->isConfigured()) {
                $usable[$p['processorId']] = $p;
            }
        }

        return $usable;
    }

    /** Prix affiché : « 15,00 € » en français, « €15.00 » en anglais */
    public static function priceLabel($amount)
    {
        // Dans la devise encaissée, plus en euros écrits en dur
        return Money::label($amount);
    }

    /**
     * Commandes qui occupent un emplacement : en ligne, à relire, à corriger, ou en cours de paiement depuis
     * moins de HOLD_MINUTES minutes. Clé « code:catégorie » (catégorie 0 hors sponsor de catégorie).
     */
    public static function occupied()
    {
        if (self::$occupied === null) {
            self::$occupied = array();
            if (self::installed()) {
                $prefix = Config::get("DB_PREFIX");
                $rows = Database::getInstance()->sqlGetAll(
                    "SELECT * FROM {$prefix}adbookings
                     WHERE (status = 'live' AND endDate > NOW())
                        OR status IN ('pending', 'correction')
                        OR (status = 'unpaid' AND createDate > DATE_SUB(NOW(), INTERVAL " . self::HOLD_MINUTES . " MINUTE))
                     ORDER BY bookingId"
                );
                foreach ($rows ? $rows : array() as $row) {
                    $key = $row['slotCode'] . ':' . (int) $row['categoryId'];
                    // Une publicité en ligne passe devant une commande en attente sur le même emplacement
                    if (!isset(self::$occupied[$key]) || $row['status'] === 'live') {
                        self::$occupied[$key] = $row;
                    }
                }
            }
        }

        return self::$occupied;
    }

    /** La commande qui occupe l'emplacement, ou null s'il est libre */
    public static function occupant($code, $categoryId = 0)
    {
        $occupied = self::occupied();
        $key = $code . ':' . ($code === 'categorySponsor' ? (int) $categoryId : 0);

        return isset($occupied[$key]) ? $occupied[$key] : null;
    }

    /** Oublie ce qui a été lu (après une écriture dans la même requête) */
    public static function reset()
    {
        self::$slots = self::$forSale = self::$occupied = null;
    }

    // ---------------------------------------------------------------- Affichage

    /** Code HTML de l'emplacement : la publicité en ligne, sinon l'invitation « Votre publicité ici », sinon rien */
    public static function render($code, $categoryId = 0)
    {
        if (!in_array($code, self::CODES, true) || !self::installed()) {
            return '';
        }
        $booking = self::occupant($code, $categoryId);
        if ($booking && $booking['status'] === 'live') {
            return self::card($booking);
        }
        $forSale = self::forSale();
        if ($booking || !isset($forSale[$code])) {
            return '';
        }

        $prices = self::prices($forSale[$code]);
        $link = AppRouter::getRewrittedUrl('/advertise/order/' . $code)
            . ($code === 'categorySponsor' && $categoryId ? '?category=' . (int) $categoryId : '');

        // Sponsor de catégorie : une simple ligne, pour ne pas empiler deux cadres vides en haut d'une catégorie
        $class = 'spot spot--free' . ($code === 'categorySponsor' ? ' spot--slim' : '');

        return '<aside class="' . $class . '"><a href="' . self::e($link) . '" rel="nofollow">'
            . '<strong>' . self::e(_t($code === 'categorySponsor' ? 'sponsored_free_category' : 'sponsored_free')) . '</strong> '
            . '<span>' . self::e(sprintf(_t('sponsored_free_from'), self::priceLabel(min($prices)))) . '</span>'
            . '</a></aside>';
    }

    /** Encart d'une publicité : texte ou bannière, toujours marqué « Sponsorisé » */
    public static function card($booking)
    {
        $url = self::e($booking['url']);
        $title = self::e($booking['title']);
        $open = '<a class="spot-link" href="' . $url . '" rel="sponsored nofollow noopener" target="_blank">';

        if ($booking['format'] === 'image' && $booking['imageSrc'] !== '') {
            $body = $open . '<img src="' . self::e(self::imageUrl($booking['imageSrc'])) . '" alt="' . $title
                . '" loading="lazy" /></a>';
            $class = 'spot--image';
        } else {
            $host = preg_replace('/^www\./', '', (string) parse_url($booking['url'], PHP_URL_HOST));
            $body = $open . '<strong class="spot-title">' . $title . '</strong>'
                . ($booking['text'] !== '' ? '<span class="spot-text">' . self::e($booking['text']) . '</span>' : '')
                . '<span class="spot-host">' . self::e($host) . '</span></a>';
            $class = 'spot--text';
        }

        return '<aside class="spot ' . $class . '" aria-label="' . self::e(_t('sponsored_label')) . '">'
            . '<span class="spot-tag">' . self::e(_t('sponsored_tag')) . '</span>' . $body . '</aside>';
    }

    private static function e($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }

    // ---------------------------------------------------------------- Bannière envoyée par l'annonceur

    public static function imageDir()
    {
        return CODE_ROOT_DIR . 'uploads/images_spots/';
    }

    public static function imageUrl($fileName)
    {
        return AppRouter::getResourceUrl('/uploads/images_spots/' . $fileName);
    }

    /**
     * Vérifie la bannière envoyée, sans rien enregistrer. Retourne null sans fichier.
     * Lève une Exception dont le message est une clé de langue.
     */
    public static function validateImage()
    {
        if (empty($_FILES[self::IMAGE_FIELD]) || $_FILES[self::IMAGE_FIELD]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[self::IMAGE_FIELD];
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
            || $file['size'] > self::IMAGE_MAX_BYTES) {
            throw new Exception('advertise_error_image_big');
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new Exception('advertise_error_image_upload');
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $mime = (string) finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']);
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset(self::$imageTypes[$info['mime']]) || ($mime !== '' && $mime !== $info['mime'])) {
            throw new Exception('advertise_error_image_format');
        }
        if ($info[0] < self::IMAGE_MIN_WIDTH || $info[1] < self::IMAGE_MIN_HEIGHT) {
            throw new Exception('advertise_error_image_small');
        }

        return array('tmp' => $file['tmp_name'], 'type' => self::$imageTypes[$info['mime']]);
    }

    /** Réduit la bannière si besoin (970 x 250 au plus), l'enregistre en WebP et retourne le nom du fichier */
    public static function storeImage(array $upload)
    {
        $loader = 'imagecreatefrom' . $upload['type'];
        $src = @$loader($upload['tmp']);
        if (!$src) {
            throw new Exception('advertise_error_image_format');
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $ratio = min(1, self::IMAGE_MAX_WIDTH / $w, self::IMAGE_MAX_HEIGHT / $h);
        $nw = max(1, (int) round($w * $ratio));
        $nh = max(1, (int) round($h * $ratio));

        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $dir = self::imageDir();
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $fileName = bin2hex(random_bytes(10)) . '.webp';
        if (!imagewebp($dst, $dir . $fileName, 88)) {
            throw new Exception('advertise_error_image_upload');
        }

        return $fileName;
    }

    public static function deleteImage($fileName)
    {
        $fileName = basename((string) $fileName);
        if ($fileName !== '' && is_file(self::imageDir() . $fileName)) {
            @unlink(self::imageDir() . $fileName);
        }
    }

    // ---------------------------------------------------------------- Vie d'une commande

    /** Le paiement vient d'être confirmé : la commande attend la relecture, l'annuairiste est prévenu */
    public static function onPaid($payment)
    {
        $bookings = Model::factoryInstance('adBooking');
        $booking = empty($payment->adBookingId) ? null : $bookings->findByPk((int) $payment->adBookingId);
        // Commande en attente de paiement, ou abandonnée (annulée sans avoir jamais été en ligne) : le paiement est
        // arrivé tard (PayPal), il n'est pas perdu. Avant, il était ignoré sans alerte.
        if (empty($booking) || !($booking->status === 'unpaid' || ($booking->status === 'cancelled' && empty($booking->startDate)))) {
            return;
        }
        // L'emplacement a-t-il été pris entre-temps par une autre commande ?
        self::reset();
        $other = self::occupant($booking->slotCode, (int) $booking->categoryId);
        $conflict = $other && (int) $other['bookingId'] !== (int) $booking->bookingId;

        $bookings->updateByPk(array("status" => "pending"), $booking->bookingId);
        self::reset();

        $title = $booking->title !== '' ? $booking->title : $booking->url;
        // E-mail à l'administrateur : dans la langue par défaut de l'annuaire
        Lang::using(Lang::default(), function () use ($conflict, $title) {
            Mailer::getInstance()->sendEmailToAdmin(
                _t('advertise_mail_admin_subject'),
                $conflict ? sprintf(_t('advertise_mail_admin_conflict'), $title, self::link('/admin/adSale'))
                          : sprintf(_t('advertise_mail_admin_body'), $title, self::link('/admin/adSale'))
            );
        });
    }

    /** Une autre publicité est-elle déjà en ligne sur l'emplacement de cette commande ? */
    public static function slotTakenByOther($booking)
    {
        $prefix = Config::get("DB_PREFIX");
        return Database::getInstance()->sqlCount("{$prefix}adbookings",
            "slotCode = ? AND categoryId = ? AND bookingId <> ? AND status = 'live' AND endDate > NOW()",
            array((string) $booking->slotCode, (int) $booking->categoryId, (int) $booking->bookingId)) > 0;
    }

    /** Relecture acceptée : la publicité passe en ligne et la durée achetée démarre maintenant */
    public static function activate($bookingId)
    {
        $bookings = Model::factoryInstance('adBooking');
        $booking = $bookings->findByPk((int) $bookingId);
        if (empty($booking) || $booking->status !== 'pending') {
            return false;
        }
        // Jamais deux publicités en ligne sur le même emplacement : l'annuairiste est prévenu (?done=busy)
        if (self::slotTakenByOther($booking)) {
            return 'busy';
        }
        $start = time();
        $end = $start + (int) $booking->days * 86400;
        $bookings->updateByPk(array(
            "status" => "live",
            "startDate" => date('Y-m-d H:i:s', $start),
            "endDate" => date('Y-m-d H:i:s', $end),
        ), $booking->bookingId);
        self::reset();

        self::mailAdvertiser($booking, _t('adSale_mail_live_subject'),
            sprintf(_t('adSale_mail_live_body'), date('d/m/Y', $end)));

        return true;
    }

    /**
     * Relecture : une retouche est demandée. Rien n'est remboursé, l'emplacement reste à l'annonceur, qui
     * reçoit ce qu'il faut corriger et modifie sa publicité depuis « Mes publicités ».
     */
    public static function askCorrection($bookingId, $reason)
    {
        $bookings = Model::factoryInstance('adBooking');
        $booking = $bookings->findByPk((int) $bookingId);
        $reason = trim(mb_substr((string) $reason, 0, 250));
        if (empty($booking) || $booking->status !== 'pending' || $reason === '') {
            return false;
        }
        $bookings->updateByPk(array("status" => "correction", "refusalReason" => $reason), $booking->bookingId);
        self::reset();

        self::mailAdvertiser($booking, _t('adSale_mail_correction_subject'),
            sprintf(_t('adSale_mail_correction_body'), $reason, self::link('/advertise/mine')));

        return true;
    }

    /**
     * Contrôle le contenu d'une publicité (commande ou correction).
     * Retourne le code de l'erreur (« title », « text », « url ») ou une chaîne vide.
     */
    public static function contentError($title, $text, $url)
    {
        if ($title === '' || mb_strlen($title) > self::TITLE_MAX) {
            return 'title';
        }
        if (mb_strlen($text) > self::TEXT_MAX) {
            return 'text';
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL) || !in_array($scheme, array('http', 'https'), true)) {
            return 'url';
        }

        return '';
    }

    /**
     * L'annonceur a corrigé sa publicité : elle repart en relecture et l'annuairiste est prévenu.
     * $content : format, title, text, url, imageSrc (déjà contrôlés).
     */
    public static function resubmit($booking, array $content)
    {
        if (empty($booking) || $booking->status !== 'correction') {
            return false;
        }
        $oldImage = (string) $booking->imageSrc;
        Model::factoryInstance('adBooking')->updateByPk(array(
            "format" => $content['format'],
            "title" => $content['title'],
            "text" => $content['text'],
            "url" => $content['url'],
            "imageSrc" => $content['imageSrc'],
            "status" => "pending",
            "refusalReason" => "",
        ), $booking->bookingId);
        if ($oldImage !== '' && $oldImage !== $content['imageSrc']) {
            self::deleteImage($oldImage);
        }
        self::reset();

        Lang::using(Lang::default(), function () use ($content) {
            Mailer::getInstance()->sendEmailToAdmin(
                _t('advertise_mail_admin_fixed_subject'),
                sprintf(_t('advertise_mail_admin_fixed_body'), $content['title'], self::link('/admin/adSale'))
            );
        });

        return true;
    }

    /**
     * Refus définitif, à la relecture ou pendant une correction qui n'aboutit pas : le paiement est remboursé,
     * l'annonceur reçoit la raison. Cas rare : pour une retouche, voir askCorrection.
     * Retourne 'refunded', 'refund_failed' (à rembourser à la main) ou false si la commande n'est pas à relire.
     */
    public static function refuse($bookingId, $reason)
    {
        $bookings = Model::factoryInstance('adBooking');
        $booking = $bookings->findByPk((int) $bookingId);
        if (empty($booking) || !in_array($booking->status, array('pending', 'correction'), true)) {
            return false;
        }
        $reason = trim(mb_substr((string) $reason, 0, 250));
        $refund = self::refundPayment((int) $booking->paymentId) ? 'refunded' : 'refund_failed';
        $bookings->updateByPk(array("status" => "refused", "refusalReason" => $reason), $booking->bookingId);
        self::reset();

        self::mailAdvertiser($booking, _t('adSale_mail_refused_subject'),
            sprintf(_t($refund === 'refunded' ? 'adSale_mail_refused_body' : 'adSale_mail_refused_body_later'), $reason));

        return $refund;
    }

    /** L'annuairiste retire une publicité en ligne avant la fin (aucun remboursement automatique) */
    public static function stop($bookingId)
    {
        $bookings = Model::factoryInstance('adBooking');
        $booking = $bookings->findByPk((int) $bookingId);
        if (empty($booking) || $booking->status !== 'live') {
            return false;
        }
        $bookings->updateByPk(array("status" => "cancelled", "endDate" => date('Y-m-d H:i:s')), $booking->bookingId);
        self::reset();

        return true;
    }

    /** Tâche planifiée : publicités arrivées au bout de leur durée, commandes jamais payées */
    public static function expire()
    {
        if (!self::installed()) {
            return 0;
        }
        $db = Database::getInstance();
        $prefix = Config::get("DB_PREFIX");
        $db->sqlQuery("UPDATE {$prefix}adbookings SET status = 'expired' WHERE status = 'live' AND endDate <= NOW()");
        $expired = (int) $db->affectedRows();
        $db->sqlQuery("UPDATE {$prefix}adbookings SET status = 'cancelled'
                       WHERE status = 'unpaid' AND createDate < DATE_SUB(NOW(), INTERVAL 1 DAY)");

        return $expired;
    }

    /** Rembourse le paiement d'une commande auprès de Stripe ou de PayPal */
    private static function refundPayment($paymentId)
    {
        $payments = Model::factoryInstance('payment');
        $payment = $paymentId ? $payments->findByPk($paymentId) : null;
        if (empty($payment) || $payment->status !== 'paid') {
            return false;
        }
        if (empty($payment->providerRef)) {
            // Rien à demander au service de paiement : le remboursement reste à faire à la main
            $payments->updateByPk(array("status" => "refund_failed"), $payment->paymentId);

            return false;
        }
        $processor = Model::factoryInstance('paymentProcessor')->findByPk($payment->processorId);
        $ok = false;
        $failed = false;
        try {
            if ($payment->processorId === 'Stripe') {
                $ok = (new StripeCheckout($processor))->refundSession($payment->providerRef);
            } elseif ($payment->processorId === 'PayPal') {
                $ok = (new PayPalCheckout($processor))->refundOrder($payment->providerRef);
            }
        } catch (RuntimeException $e) {
            $failed = true;
            PaymentLog::failure('refund', $payment->processorId, $e, $payment->paymentId);
        }
        if (!$ok && !$failed) {
            PaymentLog::add('refund', $payment->processorId, 'refund', '', $payment->paymentId);
        }
        $payments->updateByPk(array("status" => $ok ? "refunded" : "refund_failed"), $payment->paymentId);

        return (bool) $ok;
    }

    /** Adresse complète d'une page de l'annuaire, pour un e-mail (dossier du site et réécriture compris) */
    private static function link($path)
    {
        return SiteModeration::absoluteUrl(AppRouter::getRewrittedUrl($path));
    }

    private static function mailAdvertiser($booking, $subject, $text)
    {
        $user = Model::factoryInstance('user')->findByPk((int) $booking->userId);
        if (!empty($user) && !empty($user->email)) {
            Mailer::getInstance()->sendEmail($user->email, $subject, $text);
        }
    }
}
