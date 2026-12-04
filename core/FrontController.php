<?php
/**
 * Super Arfooo - point d'entrée de chaque page : réglages, langue, puis contrôleur et action d'après l'adresse
 *
 * Réécrit en novembre 2026.
 * Adresse /controleur/action/param1/param2 (après réécriture des adresses lisibles) ; préfixe admin/ ou
 * moderation/ pour ces parties du site. Contrôleur, action ou paramètre obligatoire manquant : page
 * « introuvable » (l'ancien code tombait en erreur quand un paramètre manquait, par exemple
 * /admin/category/edit sans numéro).
 */
#[AllowDynamicProperties]
class FrontController extends Controller
{
    private static $instance = null;
    /** @var Router */
    private $router;
    private $executeDir = "";
    /** Dossier de l'annuaire sur le serveur (« /arfooo »), vide à la racine */
    private $websiteDir = "";
    /** Préfixe de langue de l'adresse demandée (« /en »), vide pour la langue par défaut */
    private $languagePrefix = "";
    /** Adresse demandée sans son préfixe de langue (null : celle de la requête) */
    private $requestUri = null;
    private $lastUrl;
    /** Contrôleurs déjà créés pendant la page */
    private $controllers = array();

    /** @return FrontController */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    public function __construct()
    {
        parent::__construct();
        $this->localDir = "";
        $this->loadSettings();
        $path = (string) parse_url((string) Config::get("siteRootUrl"), PHP_URL_PATH);
        $path = rtrim($path, "/");
        $this->websiteDir = $path !== "" ? "/" . ltrim($path, "/") : "";
        $this->detectLanguage();
        // Accueil dans la langue de la page (liens « accueil » des gabarits)
        Config::set("siteHomeUrl", Lang::homeUrl());
    }

    public function setRouter($router)
    {
        $router->setWebsiteDir($this->websiteDir);
        $this->router = $router;
    }

    /**
     * Réglages de l'annuaire (table settings, gardés en cache) dans Config, gestion des erreurs, langue
     */
    public function loadSettings()
    {
        $cache = Cacher::getInstance();
        $settings = $cache->load("settings");
        if (!is_array($settings)) {
            $settings = array();
            foreach ($this->setting->findAll(new Criteria(), "`key`, `value`") as $row) {
                $settings[$row['key']] = $row['value'];
            }
            $cache->save($settings, "settings", true, array("setting"));
        }
        foreach ($settings as $key => $value) {
            Config::set($key, $value);
        }

        $root = parse_url((string) Config::get("siteRootUrl"));
        Config::set("siteDomainUrl", (isset($root['scheme']) ? $root['scheme'] : "http") . "://" . (isset($root['host']) ? $root['host'] : ""));

        $errorHandler = ErrorHandler::getInstance();
        if (!Config::get('errorHandlerSaveToFileEnabled')) {
            $errorHandler->setOption('saveToFile', false);
        }
        $errorHandler->setOption('displayError', (bool) Config::get('errorHandlerDisplayErrorEnabled'));

        // Langue par défaut (réglage « language ») gardée à part : Config "language" devient la langue de la page
        Config::set("defaultLanguage", Lang::clean((string) Config::get("language")) ?: Lang::clean((string) Config::get("DEFAULT_LANGUAGE")));
        // Textes traduits dans Annuaire > Traductions : lus avant les fichiers de langue (1.7.0)
        PhraseTranslation::register();
        Lang::reset();
        Lang::setCurrent(Lang::default());

        $this->applyLanguage();
    }

    /**
     * Le choix qu'un visiteur avait fait avec le sélecteur d'Arfooo (session, témoin) est oublié : la langue
     * de la page vient de son adresse (detectLanguage).
     */
    private function applyLanguage()
    {
        // Plus de session ouverte ici pour tout le monde : voir core/Session.php
        if (session_status() === PHP_SESSION_ACTIVE) {
            unset($_SESSION['arfooo_lang']);
        }
        if (isset($_COOKIE['arfooo_lang'])) {
            setcookie('arfooo_lang', '', array('expires' => time() - 3600, 'path' => '/',
                                               'secure' => Response::isHttps(), 'samesite' => 'Lax'));
        }
    }

    /**
     * Langue de la page, d'après le début de son adresse (1.7.0) : la langue par défaut n'a pas de préfixe, une
     * autre langue active répond sous /xx/ (/en/, /en/nouveautes.html ; sans réécriture d'adresses :
     * /index.php/en/...). « /en » sans barre finale renvoie pour de bon vers « /en/ ». Un préfixe d'une langue
     * qui n'est pas active n'est pas reconnu : l'adresse suit son chemin habituel (catégorie, sinon 404).
     * Une ancienne adresse en ?setlang=xx renvoie pour de bon vers la même page dans cette langue si elle est
     * active, sinon vers la même page sans ce paramètre.
     */
    private function detectLanguage()
    {
        if (PHP_SAPI === 'cli' || !isset($_SERVER['REQUEST_URI'])) {
            return;
        }
        $uri = (string) $_SERVER['REQUEST_URI'];
        $mark = strpos($uri, '?');
        $query = $mark === false ? '' : substr($uri, $mark);
        $path = (string) strtok($uri, '?');
        $dir = ($this->websiteDir !== '' && strncmp($path, $this->websiteDir, strlen($this->websiteDir)) === 0) ? $this->websiteDir : '';
        $rest = substr($path, strlen($dir));
        $indexPhp = '';
        $inner = $rest;
        if (Lang::isMultilingual() && preg_match('#^(/index\.php)?/([a-z]{2})(/.*)?$#', $rest, $m)
            && $m[2] !== Lang::default() && Lang::isActive($m[2])) {
            if (!isset($m[3]) || $m[3] === '') {
                $this->redirect($dir . $m[1] . '/' . $m[2] . '/' . $query, 301);
            }
            Lang::setCurrent($m[2]);
            $this->languagePrefix = '/' . $m[2];
            $indexPhp = $m[1];
            $inner = $m[1] . $m[3];
            $this->requestUri = $dir . $inner . $query;
        }

        if (isset($_GET['setlang'])) {
            $wanted = Lang::clean((string) $_GET['setlang']);
            $target = Lang::isActive($wanted) ? $wanted : Lang::current();
            $params = $_GET;
            unset($params['setlang']);
            $qs = http_build_query($params);
            // Une seule barre en tête : « //autre-site » serait lu par le navigateur comme une adresse externe
            $page = '/' . ltrim(preg_replace('#^/index\.php#', '', $inner), '/\\');
            $withIndex = $indexPhp !== '' || strncmp($inner, '/index.php', 10) === 0 ? '/index.php' : '';
            $this->redirect('/' . ltrim($dir . $withIndex . Lang::prefix($target) . $page, '/\\') . ($qs !== '' ? '?' . $qs : ''), 301);
        }
    }

    /** Adresse demandée, sans le préfixe de langue */
    public function getRequestUri()
    {
        return $this->requestUri !== null ? $this->requestUri : (string) $_SERVER["REQUEST_URI"];
    }

    /** Préfixe de langue de l'adresse demandée (« /en »), vide pour la langue par défaut */
    public function getLanguagePrefix()
    {
        return $this->languagePrefix;
    }

    /** Partie de l'adresse qui désigne le contrôleur et l'action (sans dossier ni paramètres GET) */
    private function getUrlParams()
    {
        $url = $this->getRequestUri();
        if ($this->websiteDir !== "" && strncmp($url, $this->websiteDir, strlen($this->websiteDir)) === 0) {
            $url = substr($url, strlen($this->websiteDir));
        }
        $url = (string) strtok($url, '?');

        $this->redirectToCanonicalHost();

        // L'accueil n'a qu'une adresse : /index.php et /index.html y renvoient pour de bon
        if ($url == "/index.php" || $url == "/index.html") {
            $this->redirect(Lang::homeUrl(), 301);
        }
        $this->redirectLegacyAddress($url);
        $url = preg_replace("#^/index\.php#", "", $url);
        return $this->router->getControllerActionUrl($url);
    }

    /**
     * Une seule adresse pour tout l'annuaire, celle de l'installation (siteRootUrl) : la version avec ou sans
     * « www », et la version en http quand l'annuaire est en https, renvoient pour de bon (301) vers la même page
     * à la bonne adresse. Sans cela, Google voit plusieurs copies du site et la force des liens reçus se partage.
     * Seules les variantes www / sans www du même nom sont renvoyées : un autre nom pointé vers l'hébergement
     * (adresse technique, essai) n'est pas touché. Pages lues seulement (GET, HEAD), jamais un formulaire envoyé.
     */
    private function redirectToCanonicalHost()
    {
        if (PHP_SAPI === 'cli' || !in_array(isset($_SERVER["REQUEST_METHOD"]) ? $_SERVER["REQUEST_METHOD"] : "GET", array("GET", "HEAD"), true)) {
            return;
        }
        $root = parse_url((string) Config::get("siteRootUrl"));
        if (empty($root['host']) || empty($_SERVER['HTTP_HOST'])) {
            return;
        }
        $wanted = strtolower($root['host']);
        $asked = strtolower((string) preg_replace('/:\d+$/', '', (string) $_SERVER['HTTP_HOST']));
        $bare = function ($host) { return preg_replace('/^www\./', '', $host); };
        $otherHost = $asked !== $wanted && $bare($asked) === $bare($wanted);
        $wantsHttps = isset($root['scheme']) && strtolower($root['scheme']) === 'https';
        $toHttps = $wantsHttps && !Response::isHttps() && $asked === $wanted;
        if (!$otherHost && !$toHttps) {
            return;
        }
        $port = isset($root['port']) ? ':' . (int) $root['port'] : '';
        $path = '/' . ltrim((string) $_SERVER['REQUEST_URI'], '/');
        $this->redirect(($wantsHttps ? 'https' : 'http') . '://' . $wanted . $port . $path, 301);
    }

    /**
     * Annuaire repris d'Arfooo Ultimate (réglage legacyUrlStyle, posé par la mise à jour 043) : ses pages
     * finissaient par « / » là où celles de Super Arfooo finissent par « .html » (/mon-site-s12/ pour
     * /mon-site-s12.html, /nouveautes/ pour /nouveautes.html). L'ancienne adresse renvoie pour de bon vers
     * la nouvelle : les liens reçus et les pages connues des moteurs de recherche continuent d'arriver.
     * Seule une adresse dont la forme en « .html » est connue du routeur est renvoyée : /ma-categorie/
     * reste l'adresse d'une catégorie.
     */
    private function redirectLegacyAddress($url)
    {
        if (Config::get("legacyUrlStyle") !== "ultimate" || !preg_match('#^/[^/]+/$#', $url)
            || !in_array(isset($_SERVER["REQUEST_METHOD"]) ? $_SERVER["REQUEST_METHOD"] : "GET", array("GET", "HEAD"), true)) {
            return;
        }
        if ($url === "/index/") {
            $this->redirect(Lang::homeUrl(), 301);
        }
        $target = substr($url, 0, -1) . ".html";
        if ($this->router->getControllerActionUrl($target) === $target) {
            return;
        }
        $mark = strpos((string) $_SERVER["REQUEST_URI"], "?");
        $this->redirect($this->websiteDir . $this->languagePrefix . $target . ($mark === false ? "" : substr((string) $_SERVER["REQUEST_URI"], $mark)), 301);
    }

    public function setExecuteDir($dir)
    {
        $this->executeDir = $dir;
    }

    /** Partie du site en cours : '' (pages publiques), « admin » ou « moderation » */
    public function getExecuteDir()
    {
        return $this->executeDir;
    }

    /** Adresse interne de la page en cours (contrôleur/action/paramètres), telle que le routeur l'a comprise */
    public function getLastUrl()
    {
        return (string) $this->lastUrl;
    }

    /** Contrôleur ou action introuvable : adresse spéciale du routeur, sinon page « introuvable » */
    protected function throwError($msg)
    {
        $this->setLastError($msg);
        if (!$this->router->defaultHandler($this->lastUrl)) {
            $this->return404();
        }
        return false;
    }

    /**
     * Lance le contrôleur et l'action de l'adresse, et affiche la page
     * ($return ou action qui renvoie une valeur : la page est renvoyée au lieu d'être affichée)
     */
    public function dispatch($url = false, $return = false)
    {
        empty($this->router) && $this->setRouter(new Router());
        // Sans adresse donnée : celle de la requête en cours
        $requested = !$url;
        $url = trim($url ?: $this->getUrlParams(), "/");
        $route = $this->router->getRoute($url);
        $dir = isset($route['executeDir']) ? $route['executeDir'] : "";
        // Administration, modération, extensions : jamais sous un préfixe de langue, /en/admin/ renvoie vers /admin/
        if ($requested && $dir !== "" && $this->languagePrefix !== "") {
            $this->redirect($this->getRequestUri(), 301);
        }
        if ($dir !== "") {
            $url = preg_replace("#^" . preg_quote($dir, "#") . "/?#", "", $url);
        }
        $this->lastUrl = $url;
        $this->setExecuteDir($dir);
        $path = $dir !== "" ? $dir . "/" : "";
        Config::set("LANGUAGES_PATH", $path . "languages/");

        $params = explode("/", $url);
        $controllerName = empty($params[0]) ? "" : basename($params[0]);
        $actionName = empty($params[1]) ? "" : basename($params[1]);
        if ($controllerName === "" && $actionName !== "") {
            $this->return404();
        }
        if ($controllerName === "") {
            $controllerName = "Main";
        }
        if ($actionName === "") {
            $actionName = "index";
        }
        if (!preg_match('/^[A-Za-z0-9_]+$/', $controllerName) || !preg_match('/^[A-Za-z0-9_]+$/', $actionName)) {
            return $this->throwError("Adresse invalide");
        }

        $className = NameTool::getControllerClassName($controllerName, $dir);
        if (!isset($this->controllers[$className])) {
            $file = CODE_ROOT_DIR . $path . "controllers/" . NameTool::getControllerFileName($controllerName);
            if (!is_file($file)) {
                return $this->throwError("Contrôleur introuvable : $file");
            }
            require_once($file);
            if (!class_exists($className, false)) {
                return $this->throwError("Classe introuvable : $className");
            }
            $this->controllers[$className] = new $className($this);
        }
        $controller = $this->controllers[$className];
        $controller->action = $actionName;
        $controller->localDir = $path;

        $method = $actionName . "Action";
        if (!is_callable(array($controller, $method))) {
            return $this->throwError("Action introuvable : $method");
        }
        $args = array_slice($params, 2);
        $reflection = new ReflectionMethod($controller, $method);
        if (count($args) < $reflection->getNumberOfRequiredParameters()) {
            return $this->throwError("Paramètre manquant pour $method");
        }

        if (is_callable(array($controller, "init"))) {
            $controller->init();
        }
        $result = call_user_func_array(array($controller, $method), $args);

        if ($return || $result !== null) {
            return $result !== null ? $result : $controller->render();
        }
        $page = $controller->render();
        // Page publique : adresses e-mail cachées aux robots, et données structurées de base si elle n'en a pas
        // (la page des offres et l'inscription, dans l'espace webmaster, reçoivent les données mais gardent les adresses)
        if (self::isPublicHtmlPage($dir, $controllerName)) {
            $page = PageJsonLd::complete(EmailShield::protect($page));
        } elseif (self::isPublicHtmlPage($dir, $controllerName, true)) {
            $page = PageJsonLd::complete($page);
        }
        echo $page;
    }

    /**
     * Page publique en HTML : ses adresses e-mail sont cachées aux robots (EmailShield). Pas l'administration ni la
     * modération, pas l'espace du webmaster connecté (il y voit sa propre adresse), pas le XML ni le JSON.
     * $withWebmaster : compte aussi l'espace webmaster (données structurées, pas EmailShield).
     */
    private static function isPublicHtmlPage($dir, $controllerName, $withWebmaster = false)
    {
        if ($dir !== "" || (!$withWebmaster && strtolower($controllerName) === "webmaster") || !class_exists("EmailShield")) {
            return false;
        }
        foreach (headers_list() as $header) {
            if (stripos($header, "content-type:") === 0 && stripos($header, "text/html") === false) {
                return false;
            }
        }
        return true;
    }
}
