<?php
/**
 * Super Arfooo - PageRank calculé par Super Webmaster (note sur 10, graphe des liens de Common Crawl)
 *
 * Fonctionnement :
 * - la tâche automatique (cron/autovalidate.php, ou les visites à défaut) demande la note de quelques
 *   fiches validées à chaque passage, jamais plus d'une fois par mois et par fiche ;
 * - la note est gardée dans la fiche (swPageRank, swPageRankCheckedAt) et affichée sur sa page ;
 * - seul le nom de domaine du site inscrit est envoyé, rien sur les visiteurs ;
 * - désactivable dans Configurations > PageRank Super Webmaster (réglage swPageRankEnabled).
 *
 * Interface attendue côté super-webmaster.com :
 *   GET https://super-webmaster.com/api/pagerank.php?d=exemple.fr
 *   200, application/json : {"domain": "exemple.fr", "pagerank": 3.0}
 *   "pagerank": null quand le domaine n'est pas dans le graphe.
 */
class SwPageRank
{
    const DEFAULT_API_URL = 'https://super-webmaster.com/api/pagerank.php';
    const PAGE_URL = 'https://super-webmaster.com/pagerank.php?site=';
    const MAX_AGE_DAYS = 30;        // le graphe de Common Crawl change environ une fois par mois
    const RETRY_DAYS = 1;           // réponse illisible pour un domaine : nouvel essai le lendemain
    const PAUSE_SECONDS = 21600;    // service injoignable : pause de 6 heures pour tout l'annuaire
    const PAUSE_FILE = 'cache/swpagerank.pause';

    public static function enabled()
    {
        $all = Config::getAll();
        // Service réservé aux annuaires reliés à un compte Super Webmaster (clé de liaison, Système > Compte Super Webmaster)
        return (!isset($all['swPageRankEnabled']) || (string) $all['swPageRankEnabled'] === '1') && SuperWebmasterAccount::linked();
    }

    public static function apiUrl()
    {
        $url = (string) Config::get('swPageRankApiUrl', '');
        return preg_match('#^https?://#i', $url) ? $url : self::DEFAULT_API_URL;
    }

    /** Nom de domaine d'une adresse, sans « www. » */
    public static function domain($url)
    {
        $host = strtolower((string) parse_url((string) $url, PHP_URL_HOST));
        $host = preg_replace('/^www\./', '', $host);
        return preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/', $host) ? $host : '';
    }

    /**
     * Note d'un domaine : array('ok' => true, 'value' => float|null), ou array('ok' => false) si le service ne répond pas
     */
    public static function fetch($domain, $timeout = 5)
    {
        if (!function_exists('curl_init')) {
            return array('ok' => false);
        }
        $ch = curl_init(self::apiUrl() . '?d=' . rawurlencode($domain));
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(3, $timeout),
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_USERAGENT => 'SuperArfooo-annuaire/1.0 (PageRank des fiches)',
            CURLOPT_HTTPHEADER => array('Accept: application/json', SuperWebmasterAccount::authHeader()),
        ));
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // 202 : premier calcul lancé chez Super Webmaster, la note arrive dans quelques minutes
        if ($code === 202) {
            return array('ok' => false, 'pending' => true);
        }
        if ($body === false || $code !== 200) {
            return array('ok' => false);
        }
        $data = json_decode((string) $body, true);
        if (!is_array($data) || !array_key_exists('pagerank', $data)) {
            return array('ok' => false);
        }
        $value = $data['pagerank'];
        if ($value === null) {
            return array('ok' => true, 'value' => null);
        }
        if (!is_numeric($value) || $value < 0 || $value > 10) {
            return array('ok' => false);
        }
        return array('ok' => true, 'value' => round((float) $value, 1));
    }

    /**
     * Met à jour les fiches validées dont la note a plus d'un mois (ou n'a jamais été demandée).
     * Retourne le nombre de fiches mises à jour.
     */
    public static function refreshDue($limit = 20, $timeout = 5)
    {
        if (!self::enabled()) {
            return 0;
        }
        $pause = CODE_ROOT_DIR . self::PAUSE_FILE;
        $pausedAt = @filemtime($pause);
        if ($pausedAt && (time() - $pausedAt) < self::PAUSE_SECONDS) {
            return 0;
        }

        $db = Database::getInstance();
        $sites = Config::get('DB_PREFIX') . 'sites';
        $rows = $db->sqlGetAll("SELECT siteId, url FROM $sites WHERE status = 'validated'"
            . " AND (swPageRankCheckedAt IS NULL OR swPageRankCheckedAt < NOW() - INTERVAL " . self::MAX_AGE_DAYS . " DAY)"
            . " ORDER BY swPageRankCheckedAt IS NOT NULL, swPageRankCheckedAt LIMIT " . (int) $limit);

        $done = 0;
        $known = array();
        foreach ((array) $rows as $row) {
            $domain = self::domain($row['url']);
            $id = (int) $row['siteId'];
            if ($domain === '') {
                $db->sqlQuery("UPDATE $sites SET swPageRank = NULL, swPageRankCheckedAt = NOW() WHERE siteId = $id");
                continue;
            }
            if (!isset($known[$domain])) {
                $known[$domain] = self::fetch($domain, $timeout);
            }
            $result = $known[$domain];
            if (!empty($result['pending'])) {
                // Note en cours de calcul : cette fiche est redemandée dans deux heures, les autres continuent
                $db->sqlQuery("UPDATE $sites SET swPageRankCheckedAt = NOW() - INTERVAL " . self::MAX_AGE_DAYS
                    . " DAY + INTERVAL 2 HOUR WHERE siteId = $id");
                continue;
            }
            if (!$result['ok']) {
                // Service injoignable ou réponse illisible : pause générale, nouvel essai de cette fiche demain
                @touch($pause);
                $db->sqlQuery("UPDATE $sites SET swPageRankCheckedAt = NOW() - INTERVAL "
                    . (self::MAX_AGE_DAYS - self::RETRY_DAYS) . " DAY WHERE siteId = $id");
                break;
            }
            $value = $result['value'] === null ? 'NULL' : "'" . number_format($result['value'], 1, '.', '') . "'";
            $db->sqlQuery("UPDATE $sites SET swPageRank = $value, swPageRankCheckedAt = NOW() WHERE siteId = $id");
            $done++;
        }
        return $done;
    }

    /**
     * Données d'affichage pour la page d'une fiche, ou null (désactivé, pas encore de note, domaine hors du graphe)
     */
    public static function forSite($siteId, $url)
    {
        if (!self::enabled()) {
            return null;
        }
        $row = Database::getInstance()->sqlGetRow("SELECT swPageRank FROM " . Config::get('DB_PREFIX')
            . "sites WHERE siteId = " . (int) $siteId);
        if (!$row || $row['swPageRank'] === null) {
            return null;
        }
        $decimal = Config::get('language') === 'fr' ? ',' : '.';
        return array(
            'value' => number_format((float) $row['swPageRank'], 1, $decimal, ''),
            'url' => self::PAGE_URL . rawurlencode(self::domain($url)),
        );
    }
}
