<?php
/**
 * Super Arfooo - Décisions de modération, communes à l'administration,
 * aux modérateurs et à la validation automatique.
 *
 *  - validate()            : publication de la fiche ;
 *  - requestCorrection()   : la fiche n'est pas publiée, le webmaster reçoit la raison
 *                            précise et un lien pour modifier ; elle revient ensuite dans la file ;
 *  - refuseDefinitively()  : refus motivé et définitif, le domaine ne peut plus être proposé ;
 *  - scheduleAutoValidation() : heure de validation automatique tirée dans le créneau de l'offre.
 */
class SiteModeration
{
    private static function db()
    {
        return Database::getInstance();
    }

    private static function table($name)
    {
        return Config::get("DB_PREFIX") . $name;
    }

    private static function ids($siteIds)
    {
        return array_values(array_filter(array_map('intval', (array) $siteIds)));
    }

    /**
     * Publie les fiches. $moderatorId : 0 = administrateur, -1 = validation automatique.
     */
    public static function validate($siteIds, $moderatorId = 0, $sendEmail = true)
    {
        $ids = self::ids($siteIds);
        if (!$ids) {
            return 0;
        }
        $in = implode(',', $ids);
        $sites = self::table('sites');
        $db = self::db();

        // Première validation seulement : date de publication de la fiche
        $db->sqlQuery("UPDATE $sites SET creationDate = NOW() WHERE siteId IN ($in) AND verifiedDate IS NULL");
        $db->sqlQuery("UPDATE $sites SET status = 'validated', moderatorId = " . (int) $moderatorId . ","
            . " verifiedDate = NOW(), proposalForKeywords = '', proposalForCategory = '',"
            . " correctionReason = NULL, correctionRequestedDate = NULL, autoValidateAt = NULL, autoValidationBlocked = NULL,"
            // Validation par une personne = fiche relue ; validation automatique = à relire ensuite
            . " humanReviewedDate = " . ((int) $moderatorId === -1 ? "NULL" : "NOW()")
            . " WHERE siteId IN ($in)");

        $siteModel = Model::factoryInstance('site');
        // VIP et Pro : début de la mise en avant à la première validation
        $siteModel->startFeaturedPeriod($ids);

        if ($sendEmail && Config::get("informWebmastersForAdminValidateDecision")) {
            $c = new Criteria();
            $c->add("siteId", $ids, "IN");
            foreach ($siteModel->findAll($c, "*", true) as $site) {
                if (!empty($site['webmasterEmail'])) {
                    Mailer::getInstance()->sendSiteStateUpdate($site['webmasterEmail'], $site);
                }
            }
        }

        $siteModel->updateStatsForSites($ids);
        return count($ids);
    }

    /**
     * Demande de correction : raison précise et lien pour modifier, sans ton menaçant.
     */
    public static function requestCorrection($siteId, $reason)
    {
        $reason = trim(strip_tags((string) $reason));
        $siteModel = Model::factoryInstance('site');
        $site = $siteModel->findByPk((int) $siteId);
        if (empty($site) || $reason === '') {
            return false;
        }
        $db = self::db();
        $db->sqlQuery("UPDATE " . self::table('sites') . " SET status = 'waiting', correctionReason = ?,"
            . " correctionRequestedDate = NOW(), autoValidateAt = NULL, autoValidationBlocked = NULL"
            . " WHERE siteId = " . (int) $site->siteId, array($reason));

        if (!empty($site->webmasterEmail)) {
            Mailer::getInstance()->sendSiteDecision($site->webmasterEmail, $site, 'correctionSite', $reason,
                self::absoluteUrl(AppRouter::getRewrittedUrl("/webmaster/editSite/" . (int) $site->siteId)));
        }
        Cacher::getInstance()->clean("tag", array("site" . (int) $site->siteId));
        return true;
    }

    /**
     * Refus définitif : la fiche ne sera jamais publiée et le domaine ne peut plus être proposé.
     */
    public static function refuseDefinitively($siteId, $reason)
    {
        $reason = trim(strip_tags((string) $reason));
        $siteModel = Model::factoryInstance('site');
        $site = $siteModel->findByPk((int) $siteId);
        if (empty($site) || $reason === '') {
            return false;
        }
        $db = self::db();
        $db->sqlQuery("UPDATE " . self::table('sites') . " SET status = 'banned', refusalReason = ?,"
            . " correctionReason = NULL, correctionRequestedDate = NULL, autoValidateAt = NULL, autoValidationBlocked = NULL"
            . " WHERE siteId = " . (int) $site->siteId, array($reason));

        // Le domaine, avec ou sans www, en http ou https, ne peut plus être soumis
        $host = strtolower(preg_replace('#^www\.#i', '', (string) parse_url((string) $site->url, PHP_URL_HOST)));
        if ($host !== '' && preg_match('#^[a-z0-9.-]+$#', $host)) {
            $banned = Model::factoryInstance('bannedSite');
            foreach (array('*://' . $host . '*', '*://www.' . $host . '*') as $pattern) {
                $c = new Criteria();
                $c->add("site", $pattern);
                if (!$banned->getCount($c)) {
                    $record = new BannedSiteRecord();
                    $record->site = $pattern;
                    $record->save();
                }
            }
        }

        // Fiche payante : remboursée seulement si l'annuaire a choisi de rembourser (Offres et validation)
        $refundSentence = '';
        if ($site->siteType === 'premium' && self::refundOnFinalRefusal()) {
            $refunded = self::refundSitePayment((int) $site->siteId);
            if ($refunded !== null) {
                $refundSentence = $refunded ? '<br /><br />' . sprintf(_t('refund_email_done'), $refunded) : '';
            }
        }

        if (!empty($site->webmasterEmail) && Config::get("informWebmastersForAdminBanDecision")) {
            Mailer::getInstance()->sendSiteDecision($site->webmasterEmail, $site, 'banSite', $reason, '',
                array("[refund]" => $refundSentence));
        }
        $siteModel->updateStatsForSites(array((int) $site->siteId));
        return true;
    }

    /**
     * Réglage de validation automatique de l'offre d'une fiche : array(actif, min, max) en heures
     */
    public static function offerAutoSettings($siteType, $packageId)
    {
        if ($siteType === 'premium' && $packageId) {
            $package = Model::factoryInstance('package')->findByPk((int) $packageId);
            if (empty($package)) {
                return array(false, 0, 0);
            }
            return array((string) $package->autoValidationEnabled === '1', (int) $package->autoMinHours, (int) $package->autoMaxHours);
        }
        $all = Config::getAll();
        return array(
            !empty($all['freeAutoValidationEnabled']),
            isset($all['freeAutoMinHours']) ? (int) $all['freeAutoMinHours'] : 24,
            isset($all['freeAutoMaxHours']) ? (int) $all['freeAutoMaxHours'] : 30,
        );
    }

    /**
     * Tire l'heure de validation automatique dans le créneau de l'offre, à partir de la soumission
     * (ou du renvoi après correction). Rien n'est programmé si l'offre n'a pas la validation automatique.
     */
    public static function scheduleAutoValidation($siteId)
    {
        $site = Model::factoryInstance('site')->findByPk((int) $siteId,
            "siteId, status, siteType, packageId, creationDate, resubmittedDate, correctionReason, returnBond");
        if (empty($site) || $site->status !== 'waiting' || !empty($site->correctionReason)) {
            return null;
        }
        list($enabled, $min, $max) = self::offerAutoSettings($site->siteType, $site->packageId);
        $table = self::table('sites');
        if (!$enabled) {
            self::db()->sqlQuery("UPDATE $table SET autoValidateAt = NULL WHERE siteId = " . (int) $site->siteId);
            return null;
        }
        $min = max(0, $min);
        $max = max($min, $max);
        // Fiche gratuite dont le site porte le badge de l'annuaire (lien retour) : créneau deux fois plus court (1.4.3)
        if ($site->siteType !== 'premium' && trim((string) $site->returnBond) !== '') {
            $min = intdiv($min, 2);
            $max = max($min, intdiv($max, 2));
        }
        $start = strtotime(!empty($site->resubmittedDate) ? $site->resubmittedDate : $site->creationDate);
        if (!$start) {
            $start = time();
        }
        $at = $start + random_int($min * 3600, $max * 3600);
        self::db()->sqlQuery("UPDATE $table SET autoValidateAt = '" . date('Y-m-d H:i:s', $at) . "',"
            . " autoValidationBlocked = NULL WHERE siteId = " . (int) $site->siteId);
        return $at;
    }

    /**
     * « J'ai vérifié le badge » (1.8.4) : le site refusait le robot de l'annuaire (pare-feu de WordPress.com,
     * Cloudflare...) et le modérateur a vu lui-même le badge sur son accueil. La fiche gratuite en attente reçoit le
     * même avantage qu'un badge trouvé par l'annuaire : lien retour noté, place devant les autres fiches gratuites
     * (SiteListModel::getWaitingSites) et validation automatique plus tôt (scheduleAutoValidation). Elle reste en
     * attente : le modérateur la valide ensuite, ou la validation automatique s'en charge.
     */
    public static function confirmBadge($siteId)
    {
        $siteModel = Model::factoryInstance('site');
        $site = $siteModel->findByPk((int) $siteId, "siteId, status, siteType, url, returnBond, backlinkCheckBlocked");
        if (empty($site) || $site->status !== 'waiting' || $site->siteType === 'premium') {
            return false;
        }
        $home = trim((string) $site->backlinkCheckBlocked);
        if ($home === '') {
            $p = parse_url(trim((string) $site->url));
            if (empty($p['host']) || empty($p['scheme'])) {
                return false;
            }
            $home = strtolower($p['scheme']) . '://' . $p['host'] . (!empty($p['port']) ? ':' . (int) $p['port'] : '') . '/';
        }
        $siteModel->updateByPk(array(
            'returnBond' => trim((string) $site->returnBond) !== '' ? (string) $site->returnBond : $home,
            'backlinkExists' => '1',
            'backlinkCheckBlocked' => null,
        ), (int) $site->siteId);
        self::scheduleAutoValidation((int) $site->siteId);
        return true;
    }

    /**
     * Décision prise depuis la liste des fiches en attente (administration ou modération).
     * status : validated | correction | banned | badge. La raison est obligatoire pour correction et banned.
     * badge : « J'ai vérifié le badge » (1.8.4), voir confirmBadge.
     * Retourne le nombre de fiches ignorées faute de raison.
     */
    public static function applyWaitingDecision($request, $moderatorId)
    {
        $status = (string) $request->status;
        $siteIds = self::ids($request->siteIds);
        if (!$siteIds || !in_array($status, array('validated', 'correction', 'banned', 'badge'), true)) {
            return 0;
        }
        if ($status === 'badge') {
            foreach ($siteIds as $siteId) {
                self::confirmBadge($siteId);
            }
            return 0;
        }

        $siteModel = Model::factoryInstance('site');
        $c = new Criteria();
        $c->add("status", "waiting");
        $c->add("siteId", $siteIds, "IN");
        $sites = $siteModel->findAll($c, "*", true);
        $reasons = (array) $request->reason;
        $emailTypes = (array) $request->emailType;
        $subjects = (array) $request->subject;
        $descriptions = (array) $request->description;
        $missing = 0;

        if ($status === 'validated') {
            $ids = array();
            foreach ($sites as $site) {
                $ids[] = (int) $site['siteId'];
            }
            self::validate($ids, $moderatorId, false);
            if (Config::get("informWebmastersForAdminValidateDecision")) {
                foreach ($sites as $site) {
                    $id = (int) $site['siteId'];
                    $site['status'] = 'validated';
                    $custom = isset($emailTypes[$id]) && $emailTypes[$id] === 'custom';
                    if (!empty($site['webmasterEmail'])) {
                        Mailer::getInstance()->sendSiteStateUpdate($site['webmasterEmail'], $site,
                            $custom ? $subjects[$id] : false, $custom ? $descriptions[$id] : false);
                    }
                }
            }
            return 0;
        }

        foreach ($sites as $site) {
            $id = (int) $site['siteId'];
            $reason = isset($reasons[$id]) ? trim((string) $reasons[$id]) : '';
            if ($reason === '') {
                $missing++;
                continue;
            }
            if ($status === 'correction') {
                self::requestCorrection($id, $reason);
            } else {
                self::refuseDefinitively($id, $reason);
            }
        }
        return $missing;
    }

    /**
     * L'annuaire rembourse-t-il une fiche payante refusée définitivement ? (désactivé par défaut)
     */
    public static function refundOnFinalRefusal()
    {
        $all = Config::getAll();
        return !empty($all['refundOnFinalRefusal']);
    }

    /**
     * Rembourse le paiement d'une fiche auprès de PayPal ou de Stripe.
     * Retourne le montant remboursé (texte), false si le service a refusé, null s'il n'y a rien à rembourser.
     */
    public static function refundSitePayment($siteId)
    {
        $c = new Criteria();
        $c->add("siteId", (int) $siteId);
        $c->add("status", "paid");
        $payment = Model::factoryInstance('payment')->find($c);
        if (empty($payment) || empty($payment->providerRef)) {
            return null;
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
        Model::factoryInstance('payment')->updateByPk(array("status" => $ok ? "refunded" : "refund_failed"), $payment->paymentId);
        if (!$ok) {
            return false;
        }
        return Money::label($payment->amount, $payment->currency);
    }

    public static function absoluteUrl($path)
    {
        $root = parse_url((string) Config::get('siteRootUrl'));
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
                . (isset($root['port']) ? ':' . $root['port'] : '');
        return $origin . $path;
    }
}
