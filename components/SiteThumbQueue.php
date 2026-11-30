<?php
/**
 * Super Arfooo - file des captures d'écran : les vignettes manquantes sont faites par la tâche planifiée
 *
 * Avant, la capture d'une fiche sans vignette partait pendant la visite : le navigateur du visiteur demandait
 * l'image, et le serveur lançait Chrome (jusqu'à 25 secondes) avant de répondre. Avec la tâche planifiée en
 * service, ce travail lui revient : à chaque passage elle fait quelques captures, les fiches les plus récentes
 * d'abord, puis le reste de l'annuaire par tranches. Le visiteur reçoit l'illustration par défaut en attendant.
 * Sans tâche planifiée (aucun passage depuis 30 minutes), rien ne change : la capture part à la visite, comme
 * la validation automatique (components/AutoValidator.php).
 */
class SiteThumbQueue
{
    /** Passage de la tâche planifiée (cron/autovalidate.php), noté à part du secours déclenché par une visite */
    const CRON_FLAG = 'cache/cron.last';
    const CRON_ALIVE_SECONDS = 1800;
    /** Où le parcours de l'annuaire s'est arrêté au dernier passage (identifiant de fiche, 0 = reprendre au début) */
    const CURSOR_FILE = 'cache/thumbqueue.cursor';
    const NEWEST = 50;
    const SCAN = 300;

    public static function markCron()
    {
        @touch(CODE_ROOT_DIR . self::CRON_FLAG);
    }

    /** La tâche planifiée est-elle passée depuis moins de 30 minutes ? */
    public static function cronIsAlive()
    {
        $last = @filemtime(CODE_ROOT_DIR . self::CRON_FLAG);
        return $last && (time() - $last) < self::CRON_ALIVE_SECONDS;
    }

    /**
     * Fait au plus $max captures en $seconds secondes au plus. Retourne le nombre de vignettes obtenues.
     * $capturer : pour les essais, ce qui fait la capture d'une fiche à la place de downloadAndCacheThumb().
     */
    public static function run($max = 6, $seconds = 90, $capturer = null)
    {
        if (Config::get('cacheSiteImagesEnabled') != 1
            || (!$capturer && !Config::get('thumbsGeneratorUrl') && !SiteScreenshot::isAvailable())) {
            return 0;
        }
        $capturer = $capturer ?: function ($site) {
            $site->downloadAndCacheThumb();
        };
        $db = Database::getInstance();
        $sites = Config::get('DB_PREFIX') . 'sites';
        // Fiches publiées dont l'image vient de la capture : ni logo, ni image propre, ni photo de galerie à sa place
        $where = "status = 'validated' AND url <> '' AND (imageSrc IS NULL OR imageSrc = '') AND (logoSrc IS NULL OR logoSrc = '')";
        if (Config::get('firstGalleryImageForThumbEnabled')) {
            $where .= " AND (firstGalleryImageSrc IS NULL OR firstGalleryImageSrc = '')";
        }
        $ids = function ($sql) use ($db) {
            return array_map('intval', array_column((array) $db->sqlGetAll($sql), 'siteId'));
        };
        $deadline = time() + (int) $seconds;
        $done = 0;
        $tried = 0;
        $seen = array();
        // $id : true = vignette obtenue, false = rien à faire ou échec, null = plus de place dans ce passage
        $capture = function ($id) use (&$done, &$tried, &$seen, $max, $deadline, $capturer) {
            if (isset($seen[$id]) || !self::isMissing($id)) {
                return false;
            }
            if ($tried >= $max || time() >= $deadline) {
                return null;
            }
            $seen[$id] = true;
            $tried++;
            $site = Model::factoryInstance('site')->findByPk($id, "siteId, url, imageSrc, status");
            if (!$site) {
                return false;
            }
            try {
                $capturer($site);
            } catch (Exception $e) {
                return false;
            }
            if (!self::isMissing($id, false)) {
                $done++;
                return true;
            }
            return false;
        };

        // 1. Les fiches les plus récentes : une fiche qui vient d'être publiée n'attend pas le tour de l'annuaire
        foreach ($ids("SELECT siteId FROM $sites WHERE $where ORDER BY siteId DESC LIMIT " . self::NEWEST) as $id) {
            if ($capture($id) === null) {
                return $done;
            }
        }
        // 2. Le reste de l'annuaire, par tranches, en reprenant où le passage précédent s'est arrêté
        $cursorFile = CODE_ROOT_DIR . self::CURSOR_FILE;
        $cursor = (int) @file_get_contents($cursorFile);
        $rows = $ids("SELECT siteId FROM $sites WHERE $where" . ($cursor > 0 ? " AND siteId < $cursor" : "")
            . " ORDER BY siteId DESC LIMIT " . self::SCAN);
        $finished = true;
        foreach ($rows as $id) {
            if ($capture($id) === null) {
                $finished = false;
                break;
            }
            $cursor = $id;
        }
        // Tranche incomplète et entièrement vue : le tour de l'annuaire est fini, le prochain repart du début
        @file_put_contents($cursorFile, ($finished && count($rows) < self::SCAN) ? '0' : (string) $cursor);
        return $done;
    }

    /** Vignette absente du dossier des captures (et, avec $failCounts, pas d'échec de moins de 24 heures) */
    private static function isMissing($siteId, $failCounts = true)
    {
        $dir = Config::get("SITES_THUMBS_PATH");
        clearstatcache(true, $dir . (int) $siteId . ".jpg");
        if (is_file($dir . (int) $siteId . ".jpg")) {
            return false;
        }
        $fail = $dir . (int) $siteId . ".fail";
        return !($failCounts && is_file($fail) && filemtime($fail) > time() - 86400);
    }
}
