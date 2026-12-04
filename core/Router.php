<?php
/**
 * Super Arfooo - adresses : quel dossier (public, admin, moderation) traite une adresse, et réécriture des
 * adresses lisibles (config/rewrite.php) dans les deux sens
 *
 * Réécrit en novembre 2026. Les règles de réécriture et leur ordre ne changent pas : les adresses déjà en
 * ligne restent les mêmes.
 */
class Router
{
    /** motif => array('executeDir' => dossier) (config/routes.php) */
    protected static $routes = array();
    /** motif de l'adresse lisible => adresse interne */
    private static $rewrites = array();
    /** motif de l'adresse interne => adresse lisible */
    private static $reverseRewrites = array();
    /** dossier de l'annuaire sur le serveur (« /arfooo »), vide à la racine */
    private static $websiteDir = "";

    public function __construct()
    {
        $this->loadDefaultRoutes();
    }

    public function setWebsiteDir($dir)
    {
        self::$websiteDir = (string) $dir;
    }

    public function loadDefaultRoutes()
    {
        $routes = array();
        require(CODE_ROOT_DIR . "config/routes.php");
        self::$routes = $routes;
    }

    /** Ajoute les règles d'un fichier qui définit $rewrites et $reverseRewrites */
    public function addRewrites($file)
    {
        $rewrites = array();
        $reverseRewrites = array();
        require($file);
        self::$rewrites += $rewrites;
        self::$reverseRewrites += $reverseRewrites;
    }

    /** Adresse lisible en adresse interne (/controleur/action/...) : première règle qui s'applique */
    public function getControllerActionUrl($url)
    {
        if ($url == "/") {
            return $url;
        }
        return self::firstRewrite(self::$rewrites, $url);
    }

    /**
     * Adresse interne en adresse lisible, avec le dossier de l'annuaire si $absolute.
     * $urlParts peut être un tableau pour sprintf (les « / » des valeurs deviennent des espaces).
     * L'adresse porte le préfixe de la langue de la page (« /en »), ou celui de $lang (1.7.0).
     */
    public static function getRewrittedUrl($urlParts, $absolute = true, $lang = null)
    {
        if (is_array($urlParts)) {
            $format = array_shift($urlParts);
            $values = array();
            foreach ($urlParts as $value) {
                $values[] = str_replace("/", " ", (string) $value);
            }
            $url = vsprintf($format, $values);
        } else {
            $url = $urlParts;
        }

        if (self::$reverseRewrites) {
            $url = str_replace("\\", "/", self::firstRewrite(self::$reverseRewrites, $url));
        }
        // Administration et modération : jamais de préfixe de langue (elles restent dans la langue par défaut)
        if (!preg_match('#^/(admin|moderation)(/|$)#', $url)) {
            $url = Lang::prefix($lang) . $url;
        }
        if (!Config::get("urlRewriting")) {
            $url = "/index.php" . $url;
        }
        return $absolute ? self::$websiteDir . $url : ltrim($url, '/');
    }

    /** Adresse d'un fichier de l'annuaire (image, script...) */
    public static function getResourceUrl($url, $absolute = true)
    {
        return $absolute ? self::$websiteDir . $url : ltrim($url, '/');
    }

    public function addRoute($routePattern, $routeOptions)
    {
        self::$routes[$routePattern] = $routeOptions;
    }

    /**
     * Dossier qui traite l'adresse : array('executeDir' => 'admin' | 'moderation' | '')
     * @return array
     */
    public function getRoute($url)
    {
        foreach (self::$routes as $pattern => $options) {
            if (preg_match('#' . $pattern . '#', $url . '/')) {
                return $options;
            }
        }
        return array("executeDir" => "");
    }

    /** Adresse inconnue : une sous-classe peut la traiter et renvoyer true */
    public function defaultHandler($url)
    {
        return false;
    }

    /** Applique la première règle de $rules qui change l'adresse */
    private static function firstRewrite(array $rules, $url)
    {
        foreach ($rules as $pattern => $replacement) {
            $count = 0;
            $result = preg_replace($pattern, $replacement, $url, -1, $count);
            if ($count) {
                return $result;
            }
        }
        return $url;
    }
}
