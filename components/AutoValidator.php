<?php
/**
 * Super Arfooo - Validation automatique des fiches, offre par offre.
 *
 * Chaque fiche en attente reçoit une heure tirée dans le créneau de son offre
 * (réglage de l'administration). À cette heure, elle est publiée seulement si
 * tous les contrôles automatiques passent ; sinon elle reste pour le modérateur,
 * avec la raison du blocage.
 *
 * Lancement : tâche planifiée du serveur (cron/autovalidate.php, toutes les 10 minutes)
 * et, en secours, au plus une fois toutes les 10 minutes pendant les visites (maybeRun()).
 */
class AutoValidator
{
    const THROTTLE_SECONDS = 600;
    const BATCH = 50;

    /**
     * Secours sans tâche planifiée : passage au plus toutes les 10 minutes
     */
    public static function maybeRun()
    {
        $flag = CODE_ROOT_DIR . 'cache/autovalidate.last';
        $last = @filemtime($flag);
        if ($last && (time() - $last) < self::THROTTLE_SECONDS) {
            return;
        }
        if (@file_put_contents($flag, date('c')) === false) {
            return;
        }
        try {
            self::run();
        } catch (Throwable $e) {
            error_log('Arfooo validation automatique : ' . $e->getMessage());
        }
        // PageRank Super Webmaster : peu de fiches et délai court, la visite qui déclenche ne doit pas attendre
        try {
            SwPageRank::refreshDue(3, 3);
        } catch (Throwable $e) {
            error_log('Super Arfooo PageRank : ' . $e->getMessage());
        }
        try {
            IndexNow::flush(3);
        } catch (Throwable $e) {
            error_log('Super Arfooo IndexNow : ' . $e->getMessage());
        }
    }

    /**
     * Programme les fiches qui n'ont pas encore d'heure, puis valide celles dont l'heure est passée.
     * Retourne array('scheduled' => n, 'validated' => n, 'blocked' => n)
     */
    public static function run()
    {
        $stats = array('scheduled' => 0, 'validated' => 0, 'blocked' => 0);
        // Un seul passage à la fois : la tâche planifiée et le secours déclenché par une visite pouvaient se
        // croiser et valider deux fois la même fiche (deux e-mails au webmaster)
        $lock = @fopen(CODE_ROOT_DIR . 'cache/autovalidate.lock', 'c');
        if ($lock && !flock($lock, LOCK_EX | LOCK_NB)) {
            fclose($lock);
            return $stats + array('busy' => true);
        }
        try {
            return self::runLocked($stats);
        } finally {
            if ($lock) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }

    /** Recomptage complet des catégories : au plus une fois par jour */
    const RECOUNT_SECONDS = 86400;

    /**
     * Filet de sécurité : les compteurs des catégories sont tenus à jour fiche par fiche (seules les catégories
     * touchées sont recomptées). Une fois par jour, ils sont tous refaits, pour rattraper un écart venu
     * d'ailleurs (base modifiée à la main, reprise d'un ancien annuaire).
     */
    private static function dailyRecount()
    {
        $flag = CODE_ROOT_DIR . 'cache/recount.last';
        $last = @filemtime($flag);
        if ($last && (time() - $last) < self::RECOUNT_SECONDS) {
            return;
        }
        if (@file_put_contents($flag, date('c')) === false) {
            return;
        }
        Model::factoryInstance('site')->updateStats(null);
    }

    private static function runLocked(array $stats)
    {
        try {
            self::dailyRecount();
        } catch (Throwable $e) {
            error_log('Super Arfooo recomptage des catégories : ' . $e->getMessage());
        }
        $db = Database::getInstance();
        $sites = Config::get("DB_PREFIX") . "sites";

        // 1. Fiches en attente sans heure : programmées si leur offre a la validation automatique
        $rows = $db->sqlGetAll("SELECT siteId FROM $sites WHERE status = 'waiting' AND correctionReason IS NULL"
            . " AND autoValidateAt IS NULL AND autoValidationBlocked IS NULL LIMIT " . self::BATCH);
        foreach ((array) $rows as $r) {
            if (SiteModeration::scheduleAutoValidation($r['siteId']) !== null) {
                $stats['scheduled']++;
            }
        }

        // 2. Fiches dont l'heure est passée
        $rows = $db->sqlGetAll("SELECT siteId FROM $sites WHERE status = 'waiting' AND correctionReason IS NULL"
            . " AND autoValidateAt IS NOT NULL AND autoValidateAt <= NOW() ORDER BY autoValidateAt LIMIT " . self::BATCH);
        foreach ((array) $rows as $r) {
            $blocked = self::blockingReason((int) $r['siteId']);
            if ($blocked === null) {
                SiteModeration::validate(array((int) $r['siteId']), -1);
                $stats['validated']++;
            } else {
                $db->sqlQuery("UPDATE $sites SET autoValidateAt = NULL, autoValidationBlocked = ? WHERE siteId = " . (int) $r['siteId'],
                              array(utf8_substr($blocked, 0, 480)));
                $stats['blocked']++;
            }
        }
        return $stats;
    }

    /**
     * Contrôles automatiques. null = la fiche peut être publiée ; sinon la raison, pour le modérateur.
     */
    public static function blockingReason($siteId)
    {
        $site = Model::factoryInstance('site')->findByPk((int) $siteId);
        if (empty($site) || $site->status !== 'waiting') {
            return _t('autoval_block_status');
        }
        list($enabled) = SiteModeration::offerAutoSettings($site->siteType, $site->packageId);
        if (!$enabled) {
            return _t('autoval_block_disabled');
        }
        if ($site->siteType === 'premium' && $site->paymentStatus !== 'paid') {
            return _t('autoval_block_unpaid');
        }
        if (!empty($site->url) && Model::factoryInstance('bannedSite')->isBanned($site->url)) {
            return _t('autoval_block_banned');
        }
        if ((int) $site->httpCode >= 400) {
            return sprintf(_t('autoval_block_http'), (int) $site->httpCode);
        }
        if (!empty($site->pendingChanges)) {
            return _t('autoval_block_pending');
        }
        $notes = ContentQualityChecker::notes(isset($site->qualityFlags) ? $site->qualityFlags : null);
        if ($notes) {
            return _t('autoval_block_quality') . ' ' . implode(' ; ', $notes);
        }
        return null;
    }
}
