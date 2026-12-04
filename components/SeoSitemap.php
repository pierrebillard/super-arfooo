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
 * Annuaire en plusieurs langues (1.7.0) : un plan par langue (/sitemap.xml, /en/sitemap.xml...), robots.txt les
 * cite tous. Chaque page qui existe dans toutes les langues porte ses autres versions (xhtml:link hreflang) ; une
 * fiche ne figure que dans le plan de sa langue ; les guides, en 1.7.0, dans celui de la langue par défaut.
 */
class SeoSitemap
{
    const SITES_PER_FILE = 40000;
    const CACHE_SECONDS = 3600;
    const GEO_MAX = 45000; // adresses de localités au plus dans sitemap-geo.xml (limite du protocole : 50 000)

    /** Dernière date d'activité d'une fiche : publication, vérification ou modification */
    const LAST_DATE = "GREATEST(s.creationDate, COALESCE(s.verifiedDate, s.creationDate), COALESCE(s.lastModifiedDate, s.creationDate))";

    /** Catégories non vides, par langue des listes ('*' : toutes les langues) */
    private static $nonEmpty = array();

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

    /** Adresse publique d'un chemin interne (/site/news -> https://exemple.fr/nouveautes.html), dans la langue $lang */
    private static function url($internalPath, $lang = null)
    {
        return rtrim((string) Config::get('siteDomainUrl'), '/') . AppRouter::getRewrittedUrl($internalPath, true, $lang);
    }

    /**
     * Ligne du plan d'une page qui existe dans chaque langue : array(adresse, date, array(langue => adresse)).
     * $urlOf : function ($lang) qui donne l'adresse de la page dans une langue.
     */
    private static function entry(callable $urlOf, $lastmod = '')
    {
        $alternates = array();
        if (Lang::isMultilingual()) {
            foreach (Lang::active() as $lang) {
                $alternates[$lang] = $urlOf($lang);
            }
        }
        return array($urlOf(Lang::current()), $lastmod, $alternates);
    }

    /** Ligne du plan d'une page qui n'existe que dans certaines langues ($langs) : ses versions dans ces langues */
    private static function entryIn(array $langs, callable $urlOf, $lastmod = '')
    {
        $alternates = array();
        if (Lang::isMultilingual() && count($langs) > 1) {
            foreach ($langs as $lang) {
                $alternates[$lang] = $urlOf($lang);
            }
        }
        return array($urlOf(Lang::current()), $lastmod, $alternates);
    }

    /** Ligne du plan d'un chemin interne présent dans chaque langue */
    private static function pageEntry($internalPath, $lastmod = '')
    {
        return self::entry(function ($lang) use ($internalPath) {
            return self::url($internalPath, $lang);
        }, $lastmod);
    }

    /** Champs d'une fiche à lire pour son adresse : sa langue en plus quand la base l'a */
    private static function siteFields($fields)
    {
        return Lang::hasColumns() ? $fields . ', language' : $fields;
    }

    /**
     * Langue dont on compte les fiches : celle de la page (ou $lang) si les listes suivent la langue
     * (Lang::listsByLanguage), sinon '*' (toutes)
     */
    private static function listLanguage($lang = null)
    {
        return Lang::listsByLanguage() ? ($lang === null ? Lang::current() : Lang::clean((string) $lang)) : '*';
    }

    /** Condition « fiche de la langue des listes » sur la table des fiches nommée s (vide si toutes les langues) */
    private static function onlyLanguage($key)
    {
        return $key === '*' ? '' : ' AND ' . Lang::siteLanguageSql($key, 's.language');
    }

    /**
     * Identifiants des catégories qui contiennent au moins une fiche validée, directement ou dans une sous-catégorie
     * (fiches de la langue $lang, par défaut celle de la page, si les listes suivent la langue)
     */
    public static function nonEmptyCategoryIds($lang = null)
    {
        $key = self::listLanguage($lang);
        if (isset(self::$nonEmpty[$key])) {
            return self::$nonEmpty[$key];
        }
        $only = self::onlyLanguage($key);
        $sites = self::table('sites');
        $direct = "SELECT s.categoryId AS id FROM $sites s WHERE s.status = 'validated'$only"
            . " UNION SELECT sac.categoryId FROM " . self::table('siteadditionalcategories') . " sac"
            . " JOIN $sites s ON s.siteId = sac.siteId WHERE s.status = 'validated'$only";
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
        return self::$nonEmpty[$key] = array_keys($ids);
    }

    /**
     * Cette catégorie contient-elle au moins une fiche validée, directement ou dans une sous-catégorie ?
     * Même réponse que nonEmptyCategoryIds() pour une catégorie, mais sans relire toutes les fiches de
     * l'annuaire : la page d'une catégorie le demande à chaque affichage, et les index suffisent ici.
     */
    public static function categoryHasSites($categoryId, $lang = null)
    {
        $id = (int) $categoryId;
        $key = self::listLanguage($lang);
        if (isset(self::$nonEmpty[$key])) {
            return in_array($id, self::$nonEmpty[$key], true);
        }
        $only = self::onlyLanguage($key);
        $sites = self::table('sites');
        $branch = "= $id OR %1\$s IN (SELECT cp.childId FROM " . self::table('categoryparents') . " cp WHERE cp.parentId = $id)";
        $sql = "SELECT EXISTS (SELECT 1 FROM $sites s WHERE s.status = 'validated'$only AND (s.categoryId " . sprintf($branch, 's.categoryId') . "))"
             . " OR EXISTS (SELECT 1 FROM " . self::table('siteadditionalcategories') . " sac JOIN $sites s ON s.siteId = sac.siteId"
             . " WHERE s.status = 'validated'$only AND (sac.categoryId " . sprintf($branch, 'sac.categoryId') . "))";
        return (bool) self::db()->sqlGet($sql);
    }

    /**
     * Nombre de mots du texte d'une catégorie (chapeau et texte du bas, balises retirées). Une catégorie encore
     * vide mais qui porte un vrai texte (seuil emptyCategoryIndexMinWords, 150 mots par défaut, 0 = jamais) reste
     * dans Google et dans le plan du site : elle répond à une recherche par son texte, comme une page de guide.
     */
    public static function categoryTextWords($description)
    {
        $text = preg_replace('/^[ \t]*\[suite\][ \t]*$/mi', ' ', (string) $description);
        $text = trim(html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8'));
        return $text === '' ? 0 : count(preg_split('/\s+/u', $text));
    }

    /** Seuil de mots au-delà duquel une catégorie vide reste indexée (0 : jamais) */
    public static function emptyCategoryMinWords()
    {
        return max(0, (int) Config::get('emptyCategoryIndexMinWords', 150));
    }

    /** Catégorie à indexer (dans la langue $lang, par défaut celle de la page) : au moins une fiche, ou un texte assez long */
    public static function categoryIndexable($category, $lang = null)
    {
        $id = (int) (is_array($category) ? $category['categoryId'] : $category->categoryId);
        if (self::categoryHasSites($id, $lang)) {
            return true;
        }
        $min = self::emptyCategoryMinWords();
        $description = is_array($category) ? ($category['description'] ?? '') : $category->description;
        return $min > 0 && self::categoryTextWords($description) >= $min;
    }

    /**
     * /llms.txt (format de llmstxt.org) : présentation de l'annuaire pour les assistants d'IA, en Markdown. Nom,
     * description, puis chaque famille avec ses rubriques indexées (lien et description), les pages utiles et les
     * guides, billets du blog et articles invités publiés (depuis la 1.6.1), puis les dernières fiches. Les catégories hors
     * de Google (vides et sans texte) n'y figurent pas.
     */
    public static function llmsTxt()
    {
        $txt = function ($s) {
            return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $s), ENT_QUOTES, 'UTF-8')));
        };
        $link = function ($name, $url, $desc = '') use ($txt) {
            $name = str_replace(array('[', ']'), array('(', ')'), $txt($name));
            return '- [' . $name . '](' . $url . ')' . ($txt($desc) !== '' ? ': ' . $txt($desc) : '');
        };
        $out = array('# ' . Appearance::brandName(), '');
        $description = $txt(Config::get('siteDescription'));
        if ($description !== '') {
            $out[] = '> ' . $description;
            $out[] = '';
        }
        $intro = Model::factoryInstance('customMessage')->findByPk('directoryDescription');
        $intro = $intro ? $txt(CustomMessageModel::translate('directoryDescription', $intro)->description) : '';
        if ($intro !== '') {
            $out[] = mb_substr($intro, 0, 1200, 'UTF-8');
            $out[] = '';
        }

        // Familles et rubriques, dans l'ordre de l'annuaire
        $c = new Criteria();
        $c->addOrder('position, name');
        $all = Model::factoryInstance('category')->findAll($c, 'categoryId, parentCategoryId, name, nameEn, urlName, description, metaDescription, navigationName');
        CategoryModel::localizeCategories($all, Lang::current());
        $nonEmpty = array_flip(self::nonEmptyCategoryIds());
        $min = self::emptyCategoryMinWords();
        $keep = function ($cat) use ($nonEmpty, $min) {
            return isset($nonEmpty[(int) $cat['categoryId']]) || ($min > 0 && self::categoryTextWords($cat['description']) >= $min);
        };
        $children = array();
        foreach ($all as $cat) {
            $children[(int) $cat['parentCategoryId']][] = $cat;
        }
        foreach ($children[0] ?? array() as $family) {
            if (!$keep($family)) {
                continue;
            }
            $out[] = '## ' . $txt($family['name']);
            $out[] = '';
            $out[] = $link($family['name'], AppRouter::getObjectUrl($family, 'category', true), $family['metaDescription']);
            foreach ($children[(int) $family['categoryId']] ?? array() as $sub) {
                if ($keep($sub)) {
                    $out[] = $link($sub['name'], AppRouter::getObjectUrl($sub, 'category', true), $sub['metaDescription']);
                }
            }
            $out[] = '';
        }

        // Guides, blog et articles invités publiés (depuis la 1.6.1 : ils manquaient jusque-là) : un titre par sorte,
        // le lien de sa liste, puis chaque page avec sa description, dans l'ordre de la liste publique (100 au plus).
        // Depuis la 1.7.0, chaque langue liste ses propres pages.
        foreach (GuideModel::KINDS as $kind) {
            $published = Model::factoryInstance('guide')->getPublished($kind);
            if (!$published) {
                continue;
            }
            $section = GuideModel::SECTIONS[$kind];
            $out[] = '## ' . $txt(_t($section['lang'] . 'Section_h1'));
            $out[] = '';
            $out[] = $link(_t($section['lang'] . 'Section_h1'), self::url($section['list']));
            foreach (array_slice($published, 0, 100) as $g) {
                $desc = $txt($g['metaDescription']) !== '' ? $g['metaDescription'] : $g['intro'];
                $out[] = $link($g['title'], self::url($section['show'] . $g['slug']), mb_substr($txt($desc), 0, 300, 'UTF-8'));
            }
            $out[] = '';
        }

        // Pages utiles
        $pages = array();
        if (Config::get('allCategoriesPageEnabled')) {
            $pages[] = $link(_t('llms_all_categories'), self::url('/category/showAll'));
        }
        if (Config::get('newsEnabled') && self::listPageHasSites('/site/news')) {
            $pages[] = $link(_t('llms_news'), self::url('/site/news'));
        }
        if (Config::get('topRankEnabled') && self::listPageHasSites('/site/topRank')) {
            $pages[] = $link(_t('llms_top_rank'), self::url('/site/topRank'));
        }
        if (Config::get('geoEnabled')) {
            $pages[] = $link(_t('llms_geo'), self::url('/geo/index'));
        }
        $pages[] = $link(_t('llms_submit'), self::url('/webmaster/chooseSiteType'));
        if (PartnerModel::onPage() && Model::factoryInstance('partner')->hasVisible()) {
            $pages[] = $link(_t('llms_partners'), self::url('/partner'));
        }
        $messages = Model::factoryInstance('customMessage');
        if ($messages->hasAboutPage()) {
            $pages[] = $link(_t('llms_about'), self::url('/info/about'));
        }
        if (Config::get('contactPageEnabled')) {
            $pages[] = $link(_t('llms_contact'), self::url('/contact'));
        }
        if ($messages->hasLegalNotice()) {
            $pages[] = $link(_t('llms_legal'), self::url('/info/legalNotice'));
        }
        $out[] = '## ' . _t('llms_pages');
        $out[] = '';
        $out = array_merge($out, $pages, array(''));

        // Dernières fiches publiées (50 au plus), de la langue de la page si les listes la suivent
        $c = new Criteria();
        $c->add('status', 'validated');
        $c->add(Lang::listSql());
        $c->addOrder('creationDate DESC');
        $c->setLimit(50);
        $siteModel = Model::factoryInstance('site');
        $sites = $siteModel->findAll($c, self::siteFields('siteId, siteTitle, shortDescription, categoryId'));
        if ($sites) {
            // Catégories parentes : elles font partie de l'adresse de la fiche (même méthode que siteUrls)
            $siteModel->attachParents($sites);
            $out[] = '## ' . _t('llms_latest');
            $out[] = '';
            foreach ($sites as $site) {
                $out[] = $link($site['siteTitle'], AppRouter::getObjectUrl($site, 'siteDetails', true), $site['shortDescription']);
            }
            $out[] = '';
        }
        $out[] = _t('llms_sitemap') . ' ' . Lang::homeUrl() . 'sitemap.xml';
        return implode("\n", $out) . "\n";
    }

    /** Fiches validées de la langue du plan (toutes avec une seule langue) */
    public static function sitesCount()
    {
        return (int) self::db()->sqlGet("SELECT COUNT(*) FROM " . self::table('sites') . " WHERE status = 'validated' AND "
            . Lang::siteLanguageSql(Lang::current()));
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
        // Un fichier par langue : sitemap-pages.xml dans la langue par défaut, sitemap-en-pages.xml en anglais
        $cache = CODE_ROOT_DIR . 'cache/sitemap-' . (Lang::isDefault() ? '' : Lang::current() . '-') . $part . '.xml';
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
            $out .= ' <sitemap><loc>' . self::e(Lang::homeUrl() . 'sitemap-' . $part . '.xml') . "</loc></sitemap>\n";
        }
        return $out . "</sitemapindex>\n";
    }

    /**
     * Fichier du plan. Une ligne : array(adresse, date) ou array(adresse, date, array(langue => adresse)) pour une
     * page qui existe dans chaque langue (ses versions, plus x-default : la langue par défaut).
     */
    private static function buildUrlset(array $urls)
    {
        $multilingual = Lang::isMultilingual();
        $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
             . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
             . ($multilingual ? ' xmlns:xhtml="http://www.w3.org/1999/xhtml"' : '') . '>' . "\n";
        foreach ($urls as $u) {
            $links = '';
            if ($multilingual && !empty($u[2])) {
                foreach ($u[2] as $lang => $href) {
                    $links .= '<xhtml:link rel="alternate" hreflang="' . self::e($lang) . '" href="' . self::e($href) . '"/>';
                }
                $default = Lang::default();
                if (isset($u[2][$default])) {
                    $links .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . self::e($u[2][$default]) . '"/>';
                }
            }
            $out .= ' <url><loc>' . self::e($u[0]) . '</loc>'
                  . (!empty($u[1]) ? '<lastmod>' . self::e($u[1]) . '</lastmod>' : '') . $links . "</url>\n";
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
        $urls = array(self::entry(function ($lang) {
            return Lang::homeUrl($lang);
        }, self::lastSiteDate()));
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
                $urls[] = self::pageEntry($path);
            }
        }
        $urls[] = self::pageEntry('/webmaster/chooseSiteType');
        // Navigation par localité et page des emplacements publicitaires, quand elles sont ouvertes
        // (la page des pays seulement si au moins une fiche est rattachée à un lieu : sinon elle est hors de Google)
        if (self::hasGeoPages()) {
            $urls[] = self::pageEntry('/geo/index');
        }
        if (SponsoredAds::forSale()) {
            $urls[] = self::pageEntry('/advertise');
        }
        // Pages d'information indexées : à propos et mentions légales (une fois rédigées), contact (s'il est ouvert)
        // (1.7.0 : dans les langues où elles sont rédigées, traduites ou non)
        $messages = Model::factoryInstance('customMessage');
        $written = function ($has) use ($messages) {
            $langs = array();
            foreach (Lang::active() as $lang) {
                if (Lang::using($lang, function () use ($messages, $has) {
                    return $messages->$has();
                })) {
                    $langs[] = $lang;
                }
            }
            return $langs;
        };
        if ($messages->hasAboutPage()) {
            $urls[] = self::entryIn($written('hasAboutPage'), function ($lang) {
                return self::url('/info/about', $lang);
            });
        }
        if (Config::get('contactPageEnabled')) {
            $urls[] = self::pageEntry('/contact');
        }
        if ($messages->hasLegalNotice()) {
            $urls[] = self::entryIn($written('hasLegalNotice'), function ($lang) {
                return self::url('/info/legalNotice', $lang);
            });
        }
        // Conditions d'utilisation : page toujours ouverte et indexée, absente du plan jusqu'à la 1.3.3
        $urls[] = self::pageEntry('/info/useCondition');
        if (PartnerModel::onPage() && Model::factoryInstance('partner')->hasVisible()) {
            $urls[] = self::pageEntry('/partner');
        }
        // Guides, billets du blog et articles invités publiés (1.6.0 pour les deux derniers) : la liste de chaque
        // sorte, puis chaque page avec sa date de dernière modification. Depuis la 1.7.0, le plan d'une langue
        // reprend les pages écrites dans cette langue ; une page et ses traductions se citent (xhtml:link).
        $guideModel = Model::factoryInstance('guide');
        foreach (array('guide', 'blog', 'article') as $kind) {
            $guides = $guideModel->getPublished($kind);
            if (!$guides) {
                continue;
            }
            $section = GuideModel::SECTIONS[$kind];
            $guideUrls = array();
            $last = '';
            foreach ($guides as $g) {
                $day = self::day(!empty($g['updateDate']) ? $g['updateDate'] : $g['publishDate']);
                $last = max($last, $day);
                $alternates = Lang::isMultilingual() ? $guideModel->translationsOf($g + array('kind' => $kind)) : array();
                $guideUrls[] = array(self::url($section['show'] . $g['slug']), $day, count($alternates) > 1 ? $alternates : array());
            }
            // Liste : dans chaque langue qui a des pages de cette sorte
            $langs = $guideModel->languagesWithPublished($kind);
            $urls[] = self::entryIn($langs, function ($lang) use ($section) {
                return self::url($section['list'], $lang);
            }, $last);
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
            . " COALESCE(lastModifiedDate, creationDate))) FROM " . self::table('sites') . " WHERE status = 'validated' AND " . Lang::listSql());
        return $d ? date('Y-m-d', strtotime($d)) : '';
    }

    private static function categoryUrls()
    {
        $ids = self::nonEmptyCategoryIds();
        // Catégories vides mais avec un vrai texte (categoryIndexable) : dans le plan du site aussi
        $min = self::emptyCategoryMinWords();
        if ($min > 0) {
            $known = array_flip($ids);
            foreach (Model::factoryInstance('category')->findAll(new Criteria(), 'categoryId, description') as $category) {
                $id = (int) $category['categoryId'];
                if (!isset($known[$id]) && self::categoryTextWords($category['description']) >= $min) {
                    $ids[] = $id;
                }
            }
        }
        if (!$ids) {
            return array();
        }
        // Date de chaque catégorie : sa fiche la plus récente, sous-catégories comprises
        // (la table categoryparents relie chaque catégorie à elle-même et à ses parentes)
        $dates = array();
        foreach ((array) self::db()->sqlGetAll("SELECT cp.parentId AS id, MAX(" . self::LAST_DATE . ") AS d FROM " . self::table('sites') . " s"
            . " JOIN " . self::table('categoryparents') . " cp ON cp.childId = s.categoryId"
            . " WHERE s.status = 'validated'" . self::onlyLanguage(self::listLanguage()) . " GROUP BY cp.parentId") as $row) {
            $dates[(int) $row['id']] = self::day($row['d']);
        }
        $c = new Criteria();
        $c->add('categoryId', $ids, 'IN');
        $urls = array();
        foreach (Model::factoryInstance('category')->findAll($c, 'categoryId, name, urlName, description') as $category) {
            $id = (int) $category['categoryId'];
            $urlOf = function ($lang) use ($category) {
                return AppRouter::getObjectUrl($category, 'category', true, $lang);
            };
            $date = isset($dates[$id]) ? $dates[$id] : '';
            // Listes par langue : versions annoncées seulement dans les langues où la catégorie est indexée
            $urls[] = Lang::listsByLanguage() ? self::entryIn(self::categoryLanguages($category), $urlOf, $date) : self::entry($urlOf, $date);
        }
        return $urls;
    }

    /**
     * Langues actives où la page d'une catégorie est indexée (fiches de cette langue, ou texte assez long) : ses
     * versions à annoncer entre elles (hreflang), dans le plan du site comme sur la page
     */
    public static function categoryLanguages($category)
    {
        $langs = array();
        foreach (Lang::active() as $lang) {
            if (self::categoryIndexable($category, $lang)) {
                $langs[] = $lang;
            }
        }
        return $langs;
    }

    /** « 2026-11-20 » d'après une date de la base, '' si elle est vide ou nulle */
    private static function day($date)
    {
        $t = $date ? strtotime((string) $date) : false;
        return $t && $t > 0 ? date('Y-m-d', $t) : '';
    }

    /** La navigation par localité est-elle ouverte, avec au moins une fiche rattachée à un lieu ? */
    public static function hasGeoPages()
    {
        return Config::get('geoEnabled') && (int) self::db()->sqlGet("SELECT COUNT(*) FROM " . self::table('sites')
            . " WHERE status = 'validated' AND " . Lang::listSql() . " AND (geoCountryId IS NOT NULL OR geoRegionId IS NOT NULL OR geoCityId IS NOT NULL)") > 0;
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
            . " WHERE s.status = 'validated'" . self::onlyLanguage(self::listLanguage()) . " GROUP BY c.code ORDER BY c.code") as $row) {
            $urls[] = self::pageEntry('/geo/country/' . strtolower((string) $row['code']), self::day($row['d']));
        }
        // Régions et départements : la date d'un département remonte à sa région
        $regions = array();
        $parents = array();
        foreach ((array) self::db()->sqlGetAll("SELECT r.regionId, r.name, r.parentRegionId, MAX(" . self::LAST_DATE . ") AS d FROM $sites s"
            . " JOIN " . self::table('geo_regions') . " r ON r.regionId = s.geoRegionId"
            . " JOIN " . self::table('geo_countries') . " c ON c.countryId = r.countryId AND c.active = '1'"
            . " WHERE s.status = 'validated'" . self::onlyLanguage(self::listLanguage()) . " GROUP BY r.regionId, r.name, r.parentRegionId") as $row) {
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
            $urls[] = self::pageEntry('/geo/region/' . $id . '/' . NameTool::strToAscii($region['name']), self::day($region['d']));
        }
        foreach ((array) self::db()->sqlGetAll("SELECT ci.cityId, ci.name, MAX(" . self::LAST_DATE . ") AS d FROM $sites s"
            . " JOIN " . self::table('geo_cities') . " ci ON ci.cityId = s.geoCityId"
            . " JOIN " . self::table('geo_regions') . " cr ON cr.regionId = ci.regionId"
            . " JOIN " . self::table('geo_countries') . " c ON c.countryId = cr.countryId AND c.active = '1'"
            . " WHERE s.status = 'validated'" . self::onlyLanguage(self::listLanguage()) . " GROUP BY ci.cityId, ci.name ORDER BY ci.cityId LIMIT " . self::GEO_MAX) as $row) {
            $urls[] = self::pageEntry('/geo/city/' . (int) $row['cityId'] . '/' . NameTool::strToAscii($row['name']), self::day($row['d']));
        }
        return array_slice($urls, 0, self::GEO_MAX);
    }

    private static function siteUrls($fileNumber)
    {
        $offset = max(0, $fileNumber - 1) * self::SITES_PER_FILE;
        $c = new Criteria();
        $c->add('status', 'validated');
        // Fiches de la langue du plan seulement : une fiche n'existe que dans sa langue
        if (Lang::isMultilingual()) {
            $c->add(Lang::siteLanguageSql(Lang::current()));
        }
        $c->addOrder('siteId');
        $c->setLimit(self::SITES_PER_FILE);
        $c->setOffset($offset);
        $siteModel = Model::factoryInstance('site');
        $sites = $siteModel->findAll($c, self::siteFields('siteId, siteTitle, categoryId, creationDate, verifiedDate, lastModifiedDate'));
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
        // Un plan par langue active (1.7.0), celui de la langue par défaut d'abord
        $lines[] = 'Sitemap: ' . self::root() . 'sitemap.xml';
        foreach (Lang::active() as $lang) {
            if ($lang !== Lang::default()) {
                $lines[] = 'Sitemap: ' . Lang::homeUrl($lang) . 'sitemap.xml';
            }
        }
        return implode("\n", $lines) . "\n";
    }
}
