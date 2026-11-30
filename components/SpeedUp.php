<?php
/**
 * Super Arfooo - accélérer la validation d'un site gratuit déjà proposé (novembre 2026)
 *
 * Jusqu'ici, on payait une offre AVANT de proposer son site. Un webmaster dont le site gratuit attend la
 * modération peut maintenant payer l'offre la moins chère qui raccourcit le délai (sur la démo : Privilège,
 * 24 h) pour CE site, depuis un lien de l'accusé de réception. Le lien est signé (site, adresse du webmaster,
 * date de fin) et sert sans être connecté, comme les liens de confirmation.
 *
 * Paiement : PaymentController (speedUp, speedUpStart, puis le retour et la notification habituels). Une fois le
 * paiement confirmé, apply() passe la fiche en offre payante (priorité, délai, file de modération) sans toucher
 * à son contenu ; le délai de l'offre court à partir du paiement.
 */
class SpeedUp
{
    /** Durée de validité du lien envoyé par e-mail */
    const DAYS = 30;

    /**
     * Offre proposée : la moins chère des offres payantes dont le délai de validation est plus court que celui
     * des sites gratuits. null s'il n'y en a pas.
     */
    public static function offer()
    {
        $all = Config::getAll();
        $freeHours = isset($all['freeValidationHours']) ? (int) $all['freeValidationHours'] : 48;
        $c = new Criteria();
        $c->add("code", "", "<>");
        $best = null;
        foreach (Model::factoryInstance('package')->findAll($c) as $p) {
            $hours = (int) $p['validationHours'];
            if ($hours <= 0 || ($freeHours > 0 && $hours >= $freeHours) || (float) $p['amount'] <= 0) {
                continue;
            }
            if ($best === null || (float) $p['amount'] < (float) $best['amount']
                || ((float) $p['amount'] === (float) $best['amount'] && $hours < (int) $best['validationHours'])) {
                $best = $p;
            }
        }
        return $best ? Model::factoryInstance('package')->findByPk((int) $best['packageId']) : null;
    }

    /** Moyens de paiement activés ET dont les clés sont saisies (même règle que PaymentController) */
    public static function processors()
    {
        $model = Model::factoryInstance('paymentProcessor');
        $c = new Criteria();
        $c->add("active", "1");
        $c->add("processorId", array("PayPal", "Stripe"), "IN");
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

    /** La fiche peut-elle être accélérée ? Site gratuit, en attente, sans correction demandée, avec une adresse. */
    public static function eligible($site)
    {
        return !empty($site)
            && (string) $site->status === 'waiting'
            && (string) $site->siteType === 'basic'
            && empty($site->correctionReason)
            && trim((string) $site->webmasterEmail) !== '';
    }

    /** Lien signé vers la page de paiement, '' si la fiche, l'offre ou les moyens de paiement ne le permettent pas */
    public static function link($site)
    {
        if (!self::eligible($site) || !self::offer() || !self::processors()) {
            return '';
        }
        $root = parse_url((string) Config::get('siteRootUrl'));
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
                . (isset($root['port']) ? ':' . $root['port'] : '');
        return $origin . AppRouter::getRewrittedUrl("/payment/speedUp/" . self::token($site));
    }

    /** Délai de l'offre proposée, en heures (0 sans offre) */
    public static function hours()
    {
        $offer = self::offer();
        return $offer ? (int) $offer->validationHours : 0;
    }

    /** Jeton : numéro de fiche, date de fin, signature liée à l'adresse du webmaster */
    public static function token($site, $expires = null)
    {
        $siteId = (int) $site->siteId;
        $expires = $expires === null ? time() + self::DAYS * 86400 : (int) $expires;
        return $siteId . '-' . $expires . '-' . self::sign($siteId, $expires, (string) $site->webmasterEmail);
    }

    /** Fiche désignée par un jeton valable (signature juste, date non dépassée), null sinon */
    public static function siteFromToken($token)
    {
        if (!is_string($token) || !preg_match('/^(\d{1,9})-(\d{9,11})-([a-f0-9]{40})$/', $token, $m)) {
            return null;
        }
        if ((int) $m[2] < time()) {
            return null;
        }
        $site = Model::factoryInstance('site')->findByPk((int) $m[1]);
        if (empty($site) || !hash_equals(self::sign((int) $m[1], (int) $m[2], (string) $site->webmasterEmail), $m[3])) {
            return null;
        }
        return $site;
    }

    /**
     * Paiement confirmé d'une accélération : la fiche prend l'offre payée. Contenu inchangé ; le délai de l'offre
     * part du paiement (resubmittedDate), et la validation automatique de l'offre est reprogrammée.
     * Une fiche refusée entre-temps ne change pas (le remboursement suit la règle habituelle des refus).
     */
    public static function apply($payment)
    {
        $sites = Model::factoryInstance('site');
        $site = $sites->findByPk((int) $payment->siteId);
        $package = Model::factoryInstance('package')->findByPk((int) $payment->packageId);
        if (empty($site) || empty($package) || (string) $site->siteType !== 'basic'
            || !in_array((string) $site->status, array('waiting', 'validated'), true)) {
            return false;
        }
        $processor = Model::factoryInstance('paymentProcessor')->findByPk($payment->processorId);
        $fields = array(
            "siteType" => "premium",
            "priority" => (int) $package->priority,
            "packageId" => (int) $package->packageId,
            "paymentProcessorName" => $processor ? $processor->displayName : $payment->processorId,
        );
        if ((string) $site->status === 'waiting') {
            $fields["_resubmittedDate"] = "NOW()";
        }
        $sites->updateByPk($fields, $site->siteId);
        if ((string) $site->status === 'waiting') {
            SiteModeration::scheduleAutoValidation($site->siteId);
        }
        return true;
    }

    private static function sign($siteId, $expires, $email)
    {
        $secret = hash('sha256', 'arfooo-speedup|' . Config::get('DB_NAME') . '|' . Config::get('DB_PASS') . '|'
            . Config::get('DB_PREFIX'));
        return substr(hash_hmac('sha256', $siteId . '|' . $expires . '|' . strtolower(trim($email)), $secret), 0, 40);
    }
}
