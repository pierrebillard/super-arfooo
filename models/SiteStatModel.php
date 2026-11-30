<?php
/**
 * Super Arfooo - Statistiques des fiches, jour par jour
 *
 * Trois compteurs par fiche et par jour :
 *  - views     : vues de la fiche dans l'annuaire (une par IP et par jour) ;
 *  - clicks    : clics vers le site depuis l'annuaire (déjà dédoublonnés par SiteController::visitAction) ;
 *  - referrals : visiteurs arrivés sur l'annuaire depuis le site (lien, badge).
 * Les robots ne sont pas comptés.
 */
class SiteStatModel extends Model
{
    protected $dbTable = "sitestats";

    const FIELDS = array('views', 'clicks', 'referrals');

    /**
     * Robots d'indexation, outils SEO, aperçus de liens : jamais comptés
     */
    public static function isBot()
    {
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if ($ua === '') {
            return true;
        }
        return (bool) preg_match('#bot|crawl|spider|slurp|bingpreview|facebookexternalhit|embedly|quora link|'
            . 'whatsapp|telegram|discord|preview|headless|lighthouse|pagespeed|curl|wget|python|java/|'
            . 'go-http|okhttp|axios|node-fetch|libwww|httpclient|scrapy|semrush|ahrefs|mj12|dotbot|'
            . 'petalbot|bytespider|gptbot|claude|perplexity|ccbot|applebot|yandex|baidu|seznam|qwant#i', $ua);
    }

    /**
     * Ajoute 1 au compteur du jour
     */
    public function increment($siteId, $field)
    {
        $siteId = (int) $siteId;
        if ($siteId <= 0 || !in_array($field, self::FIELDS, true)) {
            return;
        }
        $table = Config::get("DB_PREFIX") . $this->dbTable;
        $day = date('Y-m-d');
        $this->db->sqlQuery("INSERT INTO $table (siteId, day, $field) VALUES ($siteId, ?, 1)"
            . " ON DUPLICATE KEY UPDATE $field = $field + 1", array($day));
    }

    /**
     * Vue de la fiche : une seule par adresse IP et par jour
     */
    public function recordView($siteId, $ip)
    {
        if (self::isBot()) {
            return;
        }
        $visitModel = Model::factoryInstance('visit');
        if ($visitModel->exists($ip, 'det', (int) $siteId, 24)) {
            return;
        }
        $visit = new VisitRecord();
        $visit->ip = $ip;
        $visit->type = 'det';
        $visit->id = (int) $siteId;
        $visit->save();

        $this->increment($siteId, 'views');
    }

    /**
     * Totaux sur les $days derniers jours (aujourd'hui compris)
     */
    public function getTotals($siteId, $days = 30)
    {
        $siteId = (int) $siteId;
        $days = max(1, (int) $days);
        $table = Config::get("DB_PREFIX") . $this->dbTable;
        $row = $this->db->sqlGetRow("SELECT COALESCE(SUM(views),0) AS views, COALESCE(SUM(clicks),0) AS clicks,"
            . " COALESCE(SUM(referrals),0) AS referrals FROM $table"
            . " WHERE siteId = $siteId AND day > DATE_SUB(CURDATE(), INTERVAL $days DAY)");
        return array(
            'views'     => (int) ($row['views'] ?? 0),
            'clicks'    => (int) ($row['clicks'] ?? 0),
            'referrals' => (int) ($row['referrals'] ?? 0),
        );
    }

    /**
     * Totaux depuis l'inscription
     */
    public function getAllTimeTotals($siteId)
    {
        $siteId = (int) $siteId;
        $table = Config::get("DB_PREFIX") . $this->dbTable;
        $row = $this->db->sqlGetRow("SELECT COALESCE(SUM(views),0) AS views, COALESCE(SUM(clicks),0) AS clicks,"
            . " COALESCE(SUM(referrals),0) AS referrals FROM $table WHERE siteId = $siteId");
        return array(
            'views'     => (int) ($row['views'] ?? 0),
            'clicks'    => (int) ($row['clicks'] ?? 0),
            'referrals' => (int) ($row['referrals'] ?? 0),
        );
    }

    /**
     * Les $months derniers mois, du plus ancien au plus récent, mois vides compris
     */
    public function getMonthly($siteId, $months = 12)
    {
        $siteId = (int) $siteId;
        $months = max(1, (int) $months);
        $table = Config::get("DB_PREFIX") . $this->dbTable;
        $first = date('Y-m-01', strtotime('first day of -' . ($months - 1) . ' month'));
        $rows = $this->db->sqlGetAll("SELECT DATE_FORMAT(day, '%Y-%m') AS ym, SUM(views) AS views,"
            . " SUM(clicks) AS clicks, SUM(referrals) AS referrals FROM $table"
            . " WHERE siteId = $siteId AND day >= ? GROUP BY ym", "", "", "", array($first));

        $byMonth = array();
        foreach ((array) $rows as $r) {
            $byMonth[$r['ym']] = $r;
        }

        $result = array();
        for ($i = $months - 1; $i >= 0; $i--) {
            $ts = strtotime('first day of -' . $i . ' month');
            $ym = date('Y-m', $ts);
            $result[] = array(
                'ym'        => $ym,
                'ts'        => $ts,
                'views'     => isset($byMonth[$ym]) ? (int) $byMonth[$ym]['views'] : 0,
                'clicks'    => isset($byMonth[$ym]) ? (int) $byMonth[$ym]['clicks'] : 0,
                'referrals' => isset($byMonth[$ym]) ? (int) $byMonth[$ym]['referrals'] : 0,
            );
        }
        return $result;
    }

    /**
     * Fiches dont le site correspond au domaine donné, avec ou sans www, en http ou https
     */
    public function findSiteIdsByHost($host)
    {
        $host = strtolower(preg_replace('#^www\.#i', '', (string) $host));
        if ($host === '' || !preg_match('#^[a-z0-9.-]+$#', $host)) {
            return array();
        }
        $table = Config::get("DB_PREFIX") . "sites";
        $h = $host; // déjà limité à [a-z0-9.-] ci-dessus
        $rows = $this->db->sqlGetAll("SELECT siteId FROM $table WHERE status = 'validated' AND ("
            . " url LIKE 'http://$h' OR url LIKE 'http://$h/%' OR url LIKE 'https://$h' OR url LIKE 'https://$h/%'"
            . " OR url LIKE 'http://www.$h' OR url LIKE 'http://www.$h/%' OR url LIKE 'https://www.$h' OR url LIKE 'https://www.$h/%')");
        $ids = array();
        foreach ((array) $rows as $r) {
            $ids[] = (int) $r['siteId'];
        }
        return $ids;
    }
}

class SiteStatRecord extends ModelRecord
{

}
