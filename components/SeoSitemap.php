<?php
/**
 * Super Arfooo - Plan du site (sitemap.xml) et robots.txt, construits à la demande depuis la base
 *
 * - /sitemap.xml : index qui renvoie vers sitemap-pages.xml, sitemap-categories.xml, sitemap-geo.xml et
 *   sitemap-sites-N.xml (40 000 fiches au plus par fichier, sous la limite de 50 000 adresses du protocole) ;
 * - seules les catégories qui contiennent au moins une fiche validée (elles-mêmes ou leurs sous-catégories) y
 *   figurent, avec la date de leur dernière fiche publiée, modifiée ou vérifiée ;
 * - de même pour les pages de pays, de région et de ville (navigation par localité) : celles qui ont des fiches ;
 * - chaque fiche porte sa dernière date de modification ou de vérification ;
 * - les guides publiés (Annuaire > Guides) et leur liste vont dans sitemap-pages.xml ;
 * - les fichiers sont gardés une heure dans cache/ : aucun bouton à presser après une validation.
 */
class SeoSitemap
{
    const SITES_PER_FILE = 40000;
    const CACHE_SECONDS = 3600;
    const GEO_MAX = 45000; // adresses de localités au plus dans sitemap-geo.xml (limite du protocole : 50 000)

    /** Dernière date d'activité d'une fiche : publication, vérification ou modification */
    const LAST_DATE = "GREATEST(s.creationDate, COALESCE(s.verifiedDate, s.creationDate), COALESCE(s.lastModifiedDate, s.creationDate))";

    private static $nonEmpty = null;

    private static function db()
    {
        return Database::getInstance();
    }

    private static function table($name)
    {
        return Config::get('DB_PREFIX') . $name;
    }

    /** Adresse de l'annuaire, avec la barre finale */
    public static function root()
    {
        return rtrim((string) Config::get('siteRootUrl'), '/') . '/';
    }

    /** Chemin de l'annuaire sur le domaine (« / » ou « /annuaire/ ») */
    public static function basePath()
    {
        $path = (string) parse_url(self::root(), PHP_URL_PATH);
        return $path === '' ? '/' : rtrim($path, '/') . '/';
    }

    /** Adresse publique d'un chemin interne (/site/news -> https://exemple.fr/nouveautes.html) */
    private static function url($internalPath)
    {
        return rtrim((string) Config::get('siteDomainUrl'), '/') . AppRouter::getRewrittedUrl($internalPath);
    }

    /** Identifiants des catégories qui contiennent au moins une fiche validée, directement ou dans une sous-catégorie */
    public static function nonEmptyCategoryIds()
    {
        if (self::$nonEmpty !== null) {
            return self::$nonEmpty;
        }
        $sites = self::table('sites');
        $direct = "SELECT categoryId AS id FROM $sites WHERE status = 'validated'"
            . " UNION SELECT sac.categoryId FROM " . self::table('siteadditionalcategories') . " sac"
            . " JOIN $sites s ON s.siteId = sac.siteId WHERE s.status = 'validated'";
        $ids = array();
        foreach ((array) self::db()->sqlGetAll($direct) as $row) {
            $ids[(int) $row['id']] = true;
        }
        if ($ids) {
            $in = implode(',', array_keys($ids));
            foreach ((array) self::db()->sqlGetAll("SELECT DISTINCT parentId FROM " . self::table('categoryparents')
                . " WHERE childId IN ($in) AND parentId > 0") as $row) {
                $ids[(int) $row['parentId']] = true;
            }
        }
        return self::$nonEmpty = array_keys($ids);
    }

    /**
     * Cette catégorie contient-elle au moins une fiche validée, directement ou dans une sous-catégorie ?
     * Même réponse que nonEmptyCategoryIds() pour une catégorie, mais sans relire toutes les fiches de
     * l'annuaire : la page d'une catégorie le demande à chaque affichage, et les index suffisent ici.
     */
    public static function categoryHasSites($categoryId)
    {
        $id = (int) $categoryId;
        if (self::$nonEmpty !== null) {
            return in_array($id, self::$nonEmpty, true);
        }
        $sites = self::table('sites');
        $branch = "= $id OR %1\$s IN (SELECT cp.childId FROM " . self::table('categoryparents') . " cp WHERE cp.parentId = $id)";
        $sql = "SELECT EXISTS (SELECT 1 FROM $sites s WHERE s.status = 'validated' AND (s.categoryId " . sprintf($branch, 's.categoryId') . "))"
             . " OR EXISTS (SELECT 1 FROM " . self::table('siteadditionalcategories') . " sac JOIN $sites s ON s.siteId = sac.siteId"
             . " WHERE s.status = 'validated' AND (sac.categoryId " . sprintf($branch, 'sac.categoryId') . "))";
        return (bool) self::db()->sqlGet($sql);
    }

    public static function sitesCount()
    {
        return (int) self::db()->sqlGet("SELECT COUNT(*) FROM " . self::table('sites') . " WHERE status = 'validated'");
    }

    /** Liste des fichiers du plan : array('pages', 'categories', 'sites-1', ...) */
    public static function parts()
    {
        $parts = array('pages');
        if (self::nonEmptyCategoryIds()) {
            $parts[] = 'categories';
        }
        if (self::hasGeoPages()) {
            $parts[] = 'geo';
        }
        $files = (int) ceil(self::sitesCount() / self::SITES_PER_FILE);
        for ($i = 1; $i <= $files; $i++) {
            $parts[] = 'sites-' . $i;
        }
        return $parts;
    }

    /** XML d'un fichier du plan ('index' pour l'index), ou null s'il n'existe pas */
    public static function xml($part)
    {
        if ($part !== 'index' && !in_array($part, self::parts(), true)) {
            return null;
        }
        $cache = CODE_ROOT_DIR . 'cache/sitemap-' . $part . '.xml';
        if (is_file($cache) && (time() - filemtime($cache)) < self::CACHE_SECONDS) {
            return file_get_contents($cache);
        }
        if ($part === 'index') {
            $xml = self::buildIndex();
        } elseif ($part === 'pages') {
            $xml = self::buildUrlset(self::pageUrls());
        } elseif ($part === 'categories') {
            $xml = self::buildUrlset(self::categoryUrls());
        } elseif ($part === 'geo') {
            $xml = self::buildUrlset(self::geoUrls());
        } else {
            $xml = self::buildUrlset(self::siteUrls((int) substr($part, 6)));
        }
        @file_put_contents($cache, $xml);
        return $xml;
    }

    /** Vide le cache du plan (appelé après un changement de réglage) */
    public static function clearCache()
    {
        foreach (glob(CODE_ROOT_DIR . 'cache/sitemap-*.xml') ?: array() as $f) {
            @unlink($f);
        }
    }

    private static function buildIndex()
    {
        $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
             . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (self::parts() as $part) {
            $out .= ' <sitemap><loc>' . self::e(self::root() . 'sitemap-' . $part . '.xml') . "</loc></sitemap>\n";
        }
        return $out . "</sitemapindex>\n";
    }

    private static function buildUrlset(array $urls)
    {
        $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
             . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $out .= ' <url><loc>' . self::e($u[0]) . '</loc>'
                  . (!empty($u[1]) ? '<lastmod>' . self::e($u[1]) . '</lastmod>' : '') . "</url>\n";
        }
        return $out . "</urlset>\n";
    }

    private static function e($s)
    {
        return htmlspecialchars((string) $s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /** Pages générales : accueil et pages de liste activées dans les réglages */
    private static function pageUrls()
    {
        $urls = array(array(self::root(), self::lastSiteDate()));
        $pages = array(
            'newsEnabled' => '/site/news',
            'allCategoriesPageEnabled' => '/category/showAll',
            'topRankEnabled' => '/site/topRank',
            'notationsEnabled' => '/site/topNotes',
            'hitsEnabled' => '/site/topHits',
            'topReferrersEnabled' => '/site/topReferrers',
        );
        foreach ($pages as $setting => $path) {
            if (Config::get($setting) && self::listPageHasSites($path)) {
                $urls[] = array(self::url($path), '');
            }
        }
        $urls[] = array(self::url('/webmaster/chooseSiteType'), '');
        // Navigation par localité et page des emplacements publicitaires, quand elles sont ouvertes
        if (Config::get('geoEnabled')) {
            $urls[] = array(self::url('/geo/index'), '');
        }
        if (SponsoredAds::forSale()) {
            $urls[] = array(self::url('/advertise'), '');
        }
        // Guides publiés : la liste, puis chaque guide avec sa date de dernière modification
        $guides = Model::factoryInstance('guide')->getPublished();
        if ($guides) {
            $guideUrls = array();
            $last = '';
            foreach ($guides as $g) {
                $day = self::day(!empty($g['updateDate']) ? $g['updateDate'] : $g['publishDate']);
                $last = max($last, $day);
                $guideUrls[] = array(self::url('/guide/show/' . $g['slug']), $day);
            }
            $urls[] = array(self::url('/guide'), $last);
            $urls = array_merge($urls, $guideUrls);
        }
        return $urls;
    }

    /**
     * Page de liste qui affiche au moins un site. Vide (aucune visite, aucune note...), elle n'est pas indexée
     * (SiteController::setListState) : elle ne va pas non plus dans le plan du site. Mêmes listes que les pages.
     */
    public static function listPageHasSites($path)
    {
        $lists = array(
            '/site/news' => 'getNewValidatedSites',
            '/site/topRank' => 'getValidatedTopRankSites',
            '/site/topNotes' => 'getValidatedTopElectedSites',
            '/site/topHits' => 'getValidatedTopVisitedSites',
            '/site/topReferrers' => 'getValidatedTopReferrersSites',
        );
        if (!isset($lists[$path])) {
            return true;
        }
        $sites = Model::factoryInstance('siteList')->{$lists[$path]}();
        return !empty($sites);
    }

    private static function lastSiteDate()
    {
        $d = self::db()->sqlGet("SELECT MAX(GREATEST(creationDate, COALESCE(verifiedDate, creationDate),"
            . " COALESCE(lastModifiedDate, creationDate))) FROM " . self::table('sites') . " WHERE status = 'validated'");
        return $d ? date('Y-m-d', strtotime($d)) : '';
    }

    private static function categoryUrls()
    {
        $ids = self::nonEmptyCategoryIds();
        if (!$ids) {
            return array();
        }
        // Date de chaque catégorie : sa fiche la plus récente, sous-catégories comprises
        // (la table categoryparents relie chaque catégorie à elle-même et à ses parentes)
        $dates = array();
        foreach ((array) self::db()->sqlGetAll("SELECT cp.parentId AS id, MAX(" . self::LAST_DATE . ") AS d FROM " . self::table('sites') . " s"
            . " JOIN " . self::table('categoryparents') . " cp ON cp.childId = s.categoryId"
            . " WHERE s.status = 'validated' GROUP BY cp.parentId") as $row) {
            $dates[(int) $row['id']] = self::day($row['d']);
        }
        $c = new Criteria();
        $c->add('categoryId', $ids, 'IN');
        $urls = array();
        foreach (Model::factoryInstance('category')->findAll($c, 'categoryId, name, urlName') as $category) {
            $id = (int) $category['categoryId'];
            $urls[] = array(AppRouter::getObjectUrl($category, 'category', true), isset($dates[$id]) ? $dates[$id] : '');
        }
        return $urls;
    }

    /** « 2026-11-20 » d'après une date de la base, '' si elle est vide ou nulle */
    private static function day($date)
    {
        $t = $date ? strtotime((string) $date) : false;
        return $t && $t > 0 ? date('Y-m-d', $t) : '';
    }

    /** La navigation par localité est-elle ouverte, avec au moins une fiche rattachée à un lieu ? */
    private static function hasGeoPages()
    {
        return Config::get('geoEnabled') && (int) self::db()->sqlGet("SELECT COUNT(*) FROM " . self::table('sites')
            . " WHERE status = 'validated' AND (geoCountryId IS NOT NULL OR geoRegionId IS NOT NULL OR geoCityId IS NOT NULL)") > 0;
    }

    /**
     * Pages de pays, de région et de ville qui ont au moins une fiche validée (une zone vide demande aux moteurs
     * de ne pas l'indexer : elle n'a rien à faire dans le plan). Une région compte les fiches de ses départements.
     */
    private static function geoUrls()
    {
        $sites = self::table('sites');
        $urls = array();
        foreach ((array) self::db()->sqlGetAll("SELECT c.code, MAX(" . self::LAST_DATE . ") AS d FROM $sites s"
            . " JOIN " . self::table('geo_countries') . " c ON c.countryId = s.geoCountryId AND c.active = '1'"
            . " WHERE s.status = 'validated' GROUP BY c.code ORDER BY c.code") as $row) {
            $urls[] = array(self::url('/geo/country/' . strtolower((string) $row['code'])), self::day($row['d']));
        }
        // Régions et départements : la date d'un département remonte à sa région
        $regions = array();
        $parents = array();
        foreach ((array) self::db()->sqlGetAll("SELECT r.regionId, r.name, r.parentRegionId, MAX(" . self::LAST_DATE . ") AS d FROM $sites s"
            . " JOIN " . self::table('geo_regions') . " r ON r.regionId = s.geoRegionId"
            . " JOIN " . self::table('geo_countries') . " c ON c.countryId = r.countryId AND c.active = '1'"
            . " WHERE s.status = 'validated' GROUP BY r.regionId, r.name, r.parentRegionId") as $row) {
            $regions[(int) $row['regionId']] = array('name' => $row['name'], 'd' => (string) $row['d']);
            $parentId = (int) $row['parentRegionId'];
            if ($parentId > 0) {
                $parents[$parentId] = isset($parents[$parentId]) ? max($parents[$parentId], (string) $row['d']) : (string) $row['d'];
            }
        }
        if (!empty($parents)) {
            foreach ((array) self::db()->sqlGetAll("SELECT regionId, name FROM " . self::table('geo_regions')
                . " WHERE regionId IN (" . implode(',', array_map('intval', array_keys($parents))) . ")") as $row) {
                $id = (int) $row['regionId'];
                $d = isset($regions[$id]) ? max($regions[$id]['d'], $parents[$id]) : $parents[$id];
                $regions[$id] = array('name' => $row['name'], 'd' => $d);
            }
        }
        ksort($regions);
        foreach ($regions as $id => $region) {
            $urls[] = array(self::url('/geo/region/' . $id . '/' . NameTool::strToAscii($region['name'])), self::day($region['d']));
        }
        foreach ((array) self::db()->sqlGetAll("SELECT ci.cityId, ci.name, MAX(" . self::LAST_DATE . ") AS d FROM $sites s"
            . " JOIN " . self::table('geo_cities') . " ci ON ci.cityId = s.geoCityId"
            . " JOIN " . self::table('geo_regions') . " cr ON cr.regionId = ci.regionId"
            . " JOIN " . self::table('geo_countries') . " c ON c.countryId = cr.countryId AND c.active = '1'"
            . " WHERE s.status = 'validated' GROUP BY ci.cityId, ci.name ORDER BY ci.cityId LIMIT " . self::GEO_MAX) as $row) {
            $urls[] = array(self::url('/geo/city/' . (int) $row['cityId'] . '/' . NameTool::strToAscii($row['name'])), self::day($row['d']));
        }
        return array_slice($urls, 0, self::GEO_MAX);
    }

    private static function siteUrls($fileNumber)
    {
        $offset = max(0, $fileNumber - 1) * self::SITES_PER_FILE;
        $c = new Criteria();
        $c->add('status', 'validated');
        $c->addOrder('siteId');
        $c->setLimit(self::SITES_PER_FILE);
        $c->setOffset($offset);
        $siteModel = Model::factoryInstance('site');
        $sites = $siteModel->findAll($c, 'siteId, siteTitle, categoryId, creationDate, verifiedDate, lastModifiedDate');
        $siteModel->attachParents($sites);
        $urls = array();
        foreach ($sites as $site) {
            $dates = array_filter(array($site['creationDate'], $site['verifiedDate'], $site['lastModifiedDate']));
            $last = $dates ? max(array_map('strtotime', $dates)) : 0;
            $urls[] = array(AppRouter::getObjectUrl($site, 'siteDetails', true), $last ? date('Y-m-d', $last) : '');
        }
        return $urls;
    }

    /**
     * Contenu de robots.txt : dossiers techniques interdits, adresse du plan du site.
     * La recherche n'y est plus interdite : ses pages portent « noindex », qu'un moteur ne peut lire que s'il a
     * le droit de les visiter. Interdite ici, une page de résultats liée depuis un autre site pouvait rester
     * dans l'index, sans titre ni description.
     */
    public static function robotsTxt()
    {
        $base = self::basePath();
        $lines = array('User-agent: *');
        foreach (array('admin/', 'moderation/', 'cache/', 'compiled/', 'config/', 'save/', 'install/') as $path) {
            $lines[] = 'Disallow: ' . $base . $path;
        }
        $lines[] = '';
        $lines[] = 'Sitemap: ' . self::root() . 'sitemap.xml';
        return implode("\n", $lines) . "\n";
    }
}
