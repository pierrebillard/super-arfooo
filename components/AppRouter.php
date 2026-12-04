<?php
/**
 * Super Arfooo - adresses propres à l'annuaire : fiches, catégories, mots-clés, tags, images par défaut,
 * paramètres de campagne, et adresses libres des catégories
 *
 * Réécrit en novembre 2026. Les noms des méthodes ne changent pas, les adresses produites non plus.
 */
class AppRouter extends Router
{
    /** Images servies par le thème quand la fiche ou la catégorie n'a pas la sienne : adresse demandée => fichier du thème */
    private static $themeDefaults = array(
        "/uploads/images_categories/" => "images/defaultCategoryImage.svg",
        "/uploads/images_categories/defaultCategoryImage.gif" => "images/defaultCategoryImage.svg",
        "/uploads/images_categories/defaultCategoryImage.svg" => "images/defaultCategoryImage.svg",
        "/uploads/images_thumbs/default.jpg" => "images/default.jpg",
    );

    public function __construct()
    {
        parent::__construct();
        self::loadPluginRoutes();
        if (Config::get("urlRewriting")) {
            self::addRewrites(CODE_ROOT_DIR . "config/rewrite.php");
        }
    }

    /**
     * Une règle par dossier de plugins/. Ces règles s'ajoutent après la règle générale de config/routes.php
     * (« .* »), qui l'emporte toujours : les adresses /plugins/... répondent « introuvable », comme dans le
     * code d'origine. Comportement gardé tel quel en attendant une décision sur les plugins.
     */
    public static function loadPluginRoutes()
    {
        foreach (new DirectoryIterator(CODE_ROOT_DIR . "plugins/") as $entry) {
            if (!$entry->isDot()) {
                $dir = 'plugins/' . $entry->getFilename();
                self::$routes['^' . $dir . '*'] = array("executeDir" => $dir);
            }
        }
    }

    /**
     * Adresse lisible en adresse interne. Les paramètres de campagne reconnus (Configurations > Campagnes :
     * utm_source=*, gclid=*...) sont d'abord retirés, pour que la page s'affiche comme sans eux.
     */
    public function getControllerActionUrl($url)
    {
        $parts = @parse_url($url);
        if (is_array($parts) && !empty($parts['query']) && !empty($parts['path'])) {
            $patterns = array();
            foreach (Model::factoryInstance('setting')->getCampaignFilters() as $filter) {
                $patterns[] = str_replace('\\*', '.*', preg_quote($filter));
            }
            if (preg_match('#^(?:' . implode('|', $patterns) . ')$#', $parts['query'])) {
                $url = $parts['path'];
            }
        }
        return parent::getControllerActionUrl($url);
    }

    public static function getResourceUrl($url, $absolute = true)
    {
        if (isset(self::$themeDefaults[$url])) {
            $file = self::$themeDefaults[$url];
            $url = "/templates/" . self::assetTheme($file) . "/" . $file;
        }
        return parent::getResourceUrl($url, $absolute);
    }

    /**
     * Thème qui fournit un fichier commun : le thème actif s'il l'a, sinon son thème parent
     */
    public static function assetTheme($relativeFile)
    {
        $name = basename((string) Config::get("templateName"));
        if (is_file(CODE_ROOT_DIR . "templates/" . $name . "/" . $relativeFile)) {
            return $name;
        }
        $info = Theme::info($name);
        return !empty($info['parent']) ? basename($info['parent']) : $name;
    }

    /**
     * Adresse lisible d'un tag, d'un mot-clé, d'une catégorie ou d'une fiche (« siteDetails »).
     * $absolute : précédée du domaine de l'annuaire (e-mails, flux).
     * Langue de l'adresse : celle de la page, ou $lang ; une fiche n'existe que dans sa propre langue
     * (Lang::siteLanguage), quelle que soit la page qui la cite.
     */
    public static function getObjectUrl($object, $type, $absolute = false, $lang = null)
    {
        $page = isset($object['page']) ? $object['page'] : 1;
        $advanced = Config::get("advancedUrlRewritingEnabled");
        $urlParts = null;

        switch ($type) {
            case "tag":
                $urlParts = array("/site/tag/%d/%s/%d", $object['tagId'], NameTool::strToAscii($object['tag']), $page);
                break;

            case "keyword":
                $urlParts = array("/site/keyword/%d/%s/%d", $object['keywordId'], NameTool::strToAscii($object['keyword']), $page);
                break;

            case "category":
                // Adresse libre traduite dans la langue de l'adresse (1.7.0), sinon celle de la langue par défaut ;
                // sans adresse libre, le nom d'origine (CategoryModel::localizeCategories le garde dans defaultName)
                if ($advanced) {
                    $name = isset($object['categoryId']) && class_exists('ContentTranslation')
                        ? ContentTranslation::categoryUrlName($object['categoryId'], $object['urlName'], $lang)
                        : $object['urlName'];
                } else {
                    $name = NameTool::strToAscii(isset($object['defaultName']) ? $object['defaultName'] : $object['name']);
                }
                $urlParts = array("/site/category/%d/%s/%d", $object['categoryId'], $name, $page);
                break;

            case "siteDetails":
                $title = NameTool::strToAscii($object['siteTitle']);
                $lang = Lang::siteLanguage($object);
                if ($advanced) {
                    // Catégories parentes de la fiche, séparées par « \ » (rendu « / » dans l'adresse), nommées dans la
                    // langue de la fiche (1.7.0 : une fiche anglaise a un chemin anglais quand les noms sont traduits)
                    $names = array();
                    foreach (isset($object['categoryParents']) ? (array) $object['categoryParents'] : array() as $parent) {
                        $names[] = NameTool::strToAscii(Lang::isDefault($lang)
                            ? (isset($parent['defaultName']) ? $parent['defaultName'] : $parent['name'])
                            : Lang::categoryName($parent, $lang));
                    }
                    $urlParts = array("/site/details/%d/%s/%s", $object['siteId'], implode("\\", $names), $title);
                } else {
                    $urlParts = array("/site/details/%d/%s", $object['siteId'], $title);
                }
                break;
        }

        $url = self::getRewrittedUrl($urlParts, true, $lang);
        return $absolute ? Config::get("siteDomainUrl") . $url : $url;
    }

    public static function getHostNameFromUrl($url)
    {
        // « https://exemple.fr » ; '' si l'adresse n'a pas d'hôte ou n'est pas en http(s)
        // (l'ancienne condition, sans parenthèses, acceptait une adresse https sans hôte)
        $urlParts = @parse_url((string) $url);
        if (is_array($urlParts) && !empty($urlParts['host'])
            && isset($urlParts['scheme']) && in_array(strtolower($urlParts['scheme']), array("http", "https"), true)
        ) {
            return $urlParts['scheme'] . "://" . $urlParts['host'];
        } else {
            return '';
        }
    }

    /**
     * Adresse qu'aucune règle ne reconnaît : une photo dont le nom commence par le titre de la fiche
     * (uploads/images_thumbs/ab/mon-titre-abc123.webp), sinon l'adresse libre d'une catégorie
     * (« informatique/logiciels » ou « informatique/logiciels-p2 »).
     */
    public function defaultHandler($url)
    {
        if (preg_match('#^uploads/images_thumbs/([a-z0-9]+)/.*-([a-z0-9.]+)$#', $url, $m)) {
            $file = CODE_ROOT_DIR . 'uploads/images_thumbs/' . basename($m[1]) . '/' . basename($m[2]);
            if (is_file($file)) {
                header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($file)) . ' GMT');
                header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 30 * 86400) . ' GMT');
                header('Content-Length: ' . filesize($file));
                header('Content-Type: image/' . pathinfo($file, PATHINFO_EXTENSION));
                readfile($file);
                exit;
            }
        }

        $page = "";
        if (preg_match('#^(.*)-p(\d+)$#', $url, $m)) {
            $url = $m[1];
            $page = '/' . $m[2];
        }
        FrontController::getInstance()->dispatch('/site/category//' . str_replace("/", "\\", $url) . $page);
        return true;
    }
}
