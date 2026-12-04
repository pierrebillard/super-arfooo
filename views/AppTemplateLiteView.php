<?php
/**
 * Super Arfooo - gabarits de l'annuaire : textes traduits, adresses, apparence, publicités
 *
 * Réécrit en novembre 2026.
 * Modificateurs propres aux gabarits : |url, |resurl, |objurl, |action, |realImgSrc, |highlight, |domain,
 * |strtoascii ; fonctions {displayAd}, {display_time}, {saveReferrer}.
 * {'clé'|lang} est remplacé par le texte traduit au moment de la compilation du gabarit (prefilter
 * cacheLangs) : les textes peuvent donc contenir du HTML.
 */
#[AllowDynamicProperties]
class AppTemplateLiteView extends TemplateLiteView
{
    /** Publicités de la page, chargées une fois */
    private static $adsLoaded = false;
    private static $adsOnPage;
    private static $adCriterias;
    private static $predefinitions;
    private static $pageIsPredefinied;
    private static $predefinitionTypeName;
    /** @var Translate */
    private static $translate;
    private static $gzipHandlerStarted = false;

    public function __construct()
    {
        parent::__construct();
        $tpl = $this->templateLite;
        $tpl->register_prefilter('cacheLangs');
        $tpl->compile_check = (bool) Config::get("templateCompileCheckEnabled");
        if (Config::get("templateWhiteSpaceFilterEnabled")) {
            $tpl->load_filter("output", "trimwhitespace");
        }

        foreach (array("action" => "modifierAction", "url" => "modifierUrl", "resurl" => "modifierResUrl",
                       "objurl" => "modifierObjUrl", "realImgSrc" => "realImgSrc", "highlight" => "highlight",
                       "domain" => "domain", "strtoascii" => "modifierStrToAscii",
                       "adminmenu" => "modifierAdminMenu", "topmenu" => "modifierTopMenu",
                       "t" => "modifierTranslate", "words" => "modifierWords",
                       "thumbSrcset" => "thumbSrcset", "pagetitle" => "modifierPageTitle",
                       "langdate" => "modifierLangDate") as $name => $method) {
            $tpl->register_modifier($name, array($this, $method));
        }
        foreach (array("displayAd" => "displayAd", "display_time" => "displayTime", "saveReferrer" => "saveReferrer",
                       "sponsored" => "sponsored", "submitSiteUrl" => "submitSiteUrl",
                       "hreflangTags" => "hreflangTags", "languageSwitcher" => "languageSwitcher") as $tag => $method) {
            $tpl->register_function($tag, array($this, $method));
        }
        $tpl->assign("session", new TemplateSession());
        $tpl->assign("currentLang", Lang::current());
        $tpl->assign("ogLocale", Lang::locale());
        // Accueil dans la langue de la page (liens « accueil » des gabarits ; siteRootUrl reste l'adresse de l'annuaire)
        Config::set("siteHomeUrl", Lang::homeUrl());

        // Adresse canonique par défaut : l'adresse lisible de la page comprise par le routeur, sans paramètres.
        // Elle ne recopie plus l'adresse tapée : /nouveautes.html, /index.php/nouveautes.html et /site/news
        // désignent la même page et annoncent la même adresse.
        // (un contrôleur peut la remplacer par $this->set('canonicalUrl', ...))
        $origin = Lang::origin();
        $home = (string) parse_url(Lang::homeUrl(), PHP_URL_PATH);
        $tpl->assign("canonicalUrl", $origin . self::canonicalPath($home !== '' ? $home : '/'));
        $tpl->assign("siteOrigin", $origin);
        // Page qui existe dans chaque langue active (hreflang et sélecteur vers la même page)
        $tpl->assign("pageInAllLanguages", self::pageInAllLanguages());

        $appearance = self::appearance();
        $tpl->assign("appearance", $appearance);
        $tpl->assign("appearanceCss", Appearance::css());
        // Logo d'Apparence en adresse complète : image de partage (og:image) des pages qui n'ont pas la leur
        // (Réglages : une image de partage au format 1200 × 630 remplace le logo quand elle est donnée)
        $share = trim((string) Config::get('defaultShareImage'));
        $logo = $share !== '' && preg_match('#^(https?://|/[^/])#i', $share) ? $share : $appearance['appearanceLogo'];
        $tpl->assign("ogLogo", ($logo !== '' && $logo[0] === '/' && substr($logo, 0, 2) !== '//') ? $origin . $logo : $logo);
        $tpl->assign("brandName", htmlspecialchars(Appearance::brandName(), ENT_QUOTES, 'UTF-8'));
        $tpl->assign("paperColors", Appearance::paperColors());
        $tpl->assign("footerPitch", self::footerPitch());
        $tpl->assign("socialProfiles", self::socialProfiles());
        $tpl->assign("copyrightYears", self::copyrightYears());
        // Nom et version du script (config/version.php), dans l'en-tête de l'administration
        $tpl->assign("scriptInfo", array_map(function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        }, UpdateChecker::versionInfo()));

        // Aperçu d'un thème par l'administrateur
        $this->templateName = self::currentTemplateName();
        if (Config::get("httpGzipCompressionEnabled") && !self::$gzipHandlerStarted) {
            @ob_start("ob_gzhandler");
            self::$gzipHandlerStarted = true;
        }
    }

    /**
     * Thème affiché : celui de l'aperçu pour l'administrateur (cookie posé par la page Thèmes), sinon celui de
     * l'annuaire. Sert aussi aux clés des morceaux de page mis en cache : sans lui, l'aperçu reprenait la liste
     * des catégories et la sélection de l'accueil gardées en cache pour le thème actif.
     */
    public static function currentTemplateName()
    {
        if (!empty($_COOKIE['previewTemplateName']) && Session::getInstance()->get("role") == "administrator") {
            return basename($_COOKIE['previewTemplateName']);
        }
        return (string) Config::get("templateName");
    }

    /** Chemin canonique de la page en cours ($home : chemin de l'accueil, d'après siteRootUrl) */
    private static function canonicalPath($home)
    {
        $requested = (string) strtok(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', '?');
        $front = FrontController::getInstance();
        // Compte rendu d'une mise à jour en un clic lancée par une version plus ancienne : ses classes sont déjà en
        // mémoire, ce fichier vient d'être remplacé. Le contrôleur frontal de la 1.0.0-beta n'a pas ces méthodes.
        if (!method_exists($front, 'getExecuteDir') || !method_exists($front, 'getLastUrl')) {
            return $requested;
        }
        // Administration et modération : pages jamais indexées, l'adresse demandée suffit.
        // Page introuvable : elle n'a pas d'adresse à annoncer, on garde celle qui a été demandée.
        if ($front->getExecuteDir() !== '' || http_response_code() === 404) {
            return $requested;
        }
        $internal = trim($front->getLastUrl(), '/');
        if ($internal === '' || in_array(strtolower($internal), array('main', 'main/index'), true)) {
            return $home;
        }
        return AppRouter::getRewrittedUrl('/' . $internal);
    }

    /**
     * Pages publiques qui existent dans chaque langue active (1.7.0) : contrôleur => actions ('*' : toutes).
     * Une fiche et un guide n'existent que dans leur langue. Une catégorie (adresse libre traduite), une liste de
     * guides (langues qui en ont) et les pages À propos et Mentions légales (langues où elles sont rédigées)
     * donnent leurs adresses elles-mêmes (languageAlternates).
     */
    const PAGES_IN_ALL_LANGUAGES = array(
        'main' => array('index'),
        'site' => array('category', 'news', 'topRank', 'topHits', 'topNotes', 'topReferrers'),
        'category' => array('showAll'),
        'geo' => array('index', 'country', 'region', 'city'),
        'partner' => array('index'),
        'contact' => array('index'),
        'info' => array('about', 'legalNotice', 'useCondition'),
        'webmaster' => array('chooseSiteType', 'submitWebsite'),
        'advertise' => array('index'),
        'guide' => array('index', 'blog', 'articles'),
    );

    /** La page en cours existe-t-elle dans chaque langue active ? (jamais pour une page introuvable) */
    private static function pageInAllLanguages()
    {
        $front = FrontController::getInstance();
        if (!Lang::isMultilingual() || !method_exists($front, 'getExecuteDir') || $front->getExecuteDir() !== ''
            || http_response_code() === 404) {
            return false;
        }
        $parts = explode('/', trim($front->getLastUrl(), '/'));
        $controller = $parts[0] !== '' ? $parts[0] : 'main';
        $action = isset($parts[1]) && $parts[1] !== '' ? $parts[1] : 'index';
        return isset(self::PAGES_IN_ALL_LANGUAGES[$controller]) && in_array($action, self::PAGES_IN_ALL_LANGUAGES[$controller], true);
    }

    /**
     * Adresse d'une page de l'annuaire dans une autre langue : son préfixe de langue est remplacé (chemins identiques
     * dans toutes les langues, sauf ceux que le contrôleur donne lui-même : voir alternates()). '' si l'adresse n'est
     * pas une page de l'annuaire.
     */
    public static function urlInLanguage($url, $lang)
    {
        $root = Lang::rootUrl();
        $url = (string) $url;
        if (strncmp($url, $root, strlen($root)) !== 0) {
            return '';
        }
        $rest = substr($url, strlen($root));
        $index = '';
        if (strncmp($rest, 'index.php/', 10) === 0) {
            $index = 'index.php/';
            $rest = substr($rest, 10);
        }
        $current = ltrim(Lang::prefix(), '/');
        if ($current !== '' && ($rest === $current || strncmp($rest, $current . '/', strlen($current) + 1) === 0)) {
            $rest = (string) substr($rest, strlen($current) + 1);
        }
        $target = ltrim(Lang::prefix($lang), '/');
        if ($target === '') {
            return $root . ($rest !== '' ? $index . $rest : '');
        }
        return $root . (Config::get('urlRewriting') ? '' : 'index.php/') . $target . '/' . $rest;
    }

    /**
     * Adresses de la page dans chaque langue active : code => adresse (vide si la page n'existe que dans sa langue).
     * Un contrôleur peut les donner lui-même ($this->set('languageAlternates', array(code => adresse complète))) :
     * catégorie dont l'adresse libre est traduite, guide et ses traductions, liste qui n'existe que dans certaines
     * langues. Sinon, pour une page qui existe dans chaque langue, le préfixe de langue de l'adresse canonique change.
     */
    private static function alternates($tpl)
    {
        if (isset($tpl->_vars['languageAlternates']) && is_array($tpl->_vars['languageAlternates'])) {
            if (!Lang::isMultilingual() || http_response_code() === 404) {
                return array();
            }
            $list = array();
            foreach ($tpl->_vars['languageAlternates'] as $lang => $url) {
                if (Lang::isActive((string) $lang) && (string) $url !== '') {
                    $list[(string) $lang] = html_entity_decode((string) $url, ENT_QUOTES, 'UTF-8');
                }
            }
            return count($list) > 1 ? $list : array();
        }
        if (empty($tpl->_vars['pageInAllLanguages']) || empty($tpl->_vars['canonicalUrl'])) {
            return array();
        }
        $canonical = html_entity_decode((string) $tpl->_vars['canonicalUrl'], ENT_QUOTES, 'UTF-8');
        $list = array();
        foreach (Lang::active() as $lang) {
            $url = self::urlInLanguage($canonical, $lang);
            if ($url === '') {
                return array();
            }
            $list[$lang] = $url;
        }
        return $list;
    }

    /**
     * {hreflangTags robots=$robots} : balises <link rel="alternate" hreflang> de la page, avec x-default (langue
     * par défaut) ; avec og=1, les balises og:locale:alternate des autres langues. Rien avec une seule langue, sur
     * une page qui n'existe que dans sa langue, ni sur une page exclue de l'index (noindex). Chaque balise finit
     * par un retour à la ligne : l'appel se place en tête de ligne dans le gabarit.
     */
    public static function hreflangTags($params, &$tpl)
    {
        if (stripos(isset($params['robots']) ? (string) $params['robots'] : '', 'noindex') !== false) {
            return '';
        }
        $list = self::alternates($tpl);
        if (!$list) {
            return '';
        }
        $out = '';
        if (!empty($params['og'])) {
            foreach (array_keys($list) as $lang) {
                if ($lang !== Lang::current()) {
                    $out .= '<meta property="og:locale:alternate" content="' . Lang::locale($lang) . '" />' . "\n";
                }
            }
            return $out;
        }
        foreach ($list as $lang => $url) {
            $out .= '<link rel="alternate" hreflang="' . $lang . '" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
        }
        // x-default : la page dans la langue par défaut, quand elle existe (un guide peut n'exister que dans deux autres langues)
        if (isset($list[Lang::default()])) {
            $out .= '<link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($list[Lang::default()], ENT_QUOTES, 'UTF-8') . '" />' . "\n";
        }
        return $out;
    }

    /**
     * {languageSwitcher} : liens vers la même page dans les autres langues actives (vers leur accueil quand la
     * page n'existe que dans sa langue). Rien avec une seule langue.
     */
    public static function languageSwitcher($params, &$tpl)
    {
        if (!Lang::isMultilingual()) {
            return '';
        }
        $list = self::alternates($tpl);
        $e = function ($s) {
            return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
        };
        $links = '';
        foreach (Lang::active() as $lang) {
            $name = $e(Lang::name($lang));
            if ($lang === Lang::current()) {
                $links .= '<li><span class="lang-current" lang="' . $lang . '" aria-current="true">' . $name . '</span></li>';
                continue;
            }
            $url = isset($list[$lang]) ? $list[$lang] : Lang::homeUrl($lang);
            $links .= '<li><a href="' . $e($url) . '" hreflang="' . $lang . '" lang="' . $lang . '"'
                    . (isset($list[$lang]) ? ' rel="alternate"' : '') . '>' . $name . '</a></li>';
        }
        $label = $e(Translate::getInstance(Lang::current())->getPhrase('includesHeader_languages'));
        return '<nav class="lang-switch" aria-label="' . $label . '"><ul>' . $links . '</ul></nav>' . "\n";
    }

    /**
     * Phrase sous le nom de l'annuaire, en pied de page : la description du site réglée par l'administrateur,
     * sinon une phrase neutre (la phrase livrée disait « généraliste » sur tous les annuaires, même spécialisés)
     */
    private static function footerPitch()
    {
        $text = trim(html_entity_decode(strip_tags((string) Config::get("siteDescription")), ENT_QUOTES, 'UTF-8'));
        if ($text === '') {
            $text = Translate::getInstance(Lang::current())->getPhrase("includesFooter_pitch");
        }
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Années du « © » en pied de page : depuis l'ouverture de l'annuaire (réglage directoryOpeningDate, posé à
     * l'installation) jusqu'à l'année en cours, ou l'année en cours seule. Calculé à chaque page : le texte de la
     * langue (« 2007 - 2026 », date d'Arfooo) était figé dans le gabarit compilé.
     */
    private static function copyrightYears()
    {
        $now = (int) date('Y');
        $opened = (string) Config::get("directoryOpeningDate");
        $from = preg_match('/^(\d{4})-\d{2}-\d{2}/', $opened, $m) ? (int) $m[1] : 0;
        return ($from >= 1995 && $from < $now) ? $from . ' - ' . $now : (string) $now;
    }

    /** Apparence réglée dans l'administration (couleurs, logo, illustrations, mode clair ou sombre) */
    private static function appearance()
    {
        $a = Appearance::settings();
        $themeHero = Appearance::themeHero($a);
        foreach (array('appearanceBrandA', 'appearanceBrandB') as $k) {
            $a[$k] = htmlspecialchars($a[$k], ENT_QUOTES, 'UTF-8');
        }
        // Taille réelle du logo : attributs width et height de la balise, pour que la page ne saute pas pendant le
        // chargement (la feuille de style fixe la taille affichée, ces attributs donnent la proportion)
        $a['appearanceLogoSize'] = '';
        $logoFile = CODE_ROOT_DIR . 'uploads/appearance/' . basename((string) $a['appearanceLogo']);
        if ($a['appearanceLogo'] !== '' && is_file($logoFile)) {
            $size = @getimagesize($logoFile);
            if ($size && $size[0] > 0 && $size[1] > 0) {
                $a['appearanceLogoSize'] = ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
            }
        }
        foreach (Appearance::IMAGE_KEYS as $k) {
            $a[$k] = preg_match('#^[a-z0-9_-]+\.(png|jpe?g|webp|gif)$#i', $a[$k])
                ? AppRouter::getResourceUrl('/uploads/appearance/' . $a[$k]) : '';
        }
        // Illustration d'accueil fournie par le thème quand aucune n'a été envoyée
        if ($a['appearanceHeroImage'] === '' && $themeHero !== '') {
            $a['appearanceHeroImage'] = AppRouter::getResourceUrl($themeHero);
        }
        // Vide : le mode du thème, choisi dans le gabarit (theme.json), clair à défaut
        $a['appearanceMode'] = in_array($a['appearanceMode'], Appearance::MODES, true) ? $a['appearanceMode'] : '';
        // Bannière du haut de page (null s'il n'y en a pas)
        $a['masthead'] = Appearance::masthead();
        return $a;
    }

    /**
     * {submitSiteUrl} : adresse des boutons « Proposer un site ». Un visiteur qui n'est pas connecté est envoyé
     * directement à la page de connexion ou d'inscription : le formulaire l'y renvoyait par une redirection, et
     * Google relevait un lien qui redirige sur toutes les pages. Connecté (ou inscription sans compte), le
     * formulaire lui-même.
     */
    public static function submitSiteUrl($params, &$tpl)
    {
        $role = Session::getInstance()->get('role');
        $open = !Config::get('registrationOfWebmastersEnabled')
            || in_array($role, array('webmaster', 'administrator', 'moderator'), true);
        return AppRouter::getRewrittedUrl($open ? '/webmaster/submitWebsite' : '/webmaster/login');
    }

    /**
     * {$title|pagetitle} : balise title d'une page. Un titre très court (moins de 30 caractères, comme « Contact »
     * ou le nom d'un site) dit trop peu dans les résultats de Google : le nom de l'annuaire s'y ajoute, s'il tient
     * (60 caractères au plus en tout) et s'il n'y est pas déjà. Les autres titres restent tels quels.
     */
    public static function modifierPageTitle($title)
    {
        $title = (string) $title;
        $plain = trim(html_entity_decode(strip_tags($title), ENT_QUOTES, 'UTF-8'));
        $brand = trim(Appearance::brandName());
        if ($plain === '' || $brand === '' || mb_strlen($plain, 'UTF-8') >= 30
            || mb_stripos($plain, $brand, 0, 'UTF-8') !== false
            || mb_strlen($plain . ' | ' . $brand, 'UTF-8') > 60) {
            return $title;
        }
        return $title . ' | ' . htmlspecialchars($brand, ENT_QUOTES, 'UTF-8');
    }

    /** Icônes des réseaux (SVG 24 × 24, couleur du texte), repérés d'après le nom de domaine du profil */
    const SOCIAL_ICONS = array(
        'facebook' => array('Facebook', '<path fill="currentColor" d="M13.5 21v-7.5h2.6l.4-3.1h-3V8.5c0-.9.3-1.5 1.6-1.5h1.6V4.2c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.3H7.9v3.1h2.6V21h3z"/>'),
        'instagram' => array('Instagram', '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/>'),
        'x' => array('X', '<path fill="currentColor" d="M17.7 3.5h3l-6.6 7.5 7.8 9.5h-6.1l-4.8-5.8-5.5 5.8H2.5l7-7.9L2 3.5h6.2l4.3 5.3 5.2-5.3zm-1 15.2h1.7L7.4 5.2H5.6l11.1 13.5z"/>'),
        'linkedin' => array('LinkedIn', '<path fill="currentColor" d="M4.5 3.5a2 2 0 110 4 2 2 0 010-4zM3 9h3v11.5H3V9zm6 0h2.9v1.6c.4-.8 1.4-1.8 3.2-1.8 3 0 3.6 2 3.6 4.6v6.1h-3v-5.4c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8v5.5H9V9z"/>'),
        'youtube' => array('YouTube', '<path fill="currentColor" d="M21.6 7.2a2.6 2.6 0 00-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.6 2.6 0 00-1.8 1.8C2 8.8 2 12 2 12s0 3.2.4 4.8a2.6 2.6 0 001.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 001.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z"/>'),
        'tiktok' => array('TikTok', '<path fill="currentColor" d="M16.6 3c.3 2.2 1.6 3.6 3.9 3.8v2.6c-1.4.1-2.7-.3-3.9-1.1v5.6c0 3.4-2.5 5.6-5.6 5.6a5.6 5.6 0 01-.9-11.1v2.8a2.8 2.8 0 102.1 2.7V3h2.4z"/>'),
        'pinterest' => array('Pinterest', '<path fill="currentColor" d="M12 2a10 10 0 00-3.6 19.3c-.1-.8-.2-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.4 1.8-2.4.9 0 1.3.6 1.3 1.4 0 .9-.5 2.1-.8 3.3-.2 1 .5 1.8 1.5 1.8 1.8 0 3.1-1.9 3.1-4.6 0-2.4-1.7-4.1-4.2-4.1-2.9 0-4.5 2.1-4.5 4.4 0 .9.3 1.8.8 2.3l.1.4-.3 1.1c0 .2-.2.2-.4.1-1.3-.6-2.1-2.5-2.1-4 0-3.3 2.4-6.3 6.9-6.3 3.6 0 6.4 2.6 6.4 6 0 3.6-2.3 6.5-5.4 6.5-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.9 2.1-1.3 2.8A10 10 0 1012 2z"/>'),
        'threads' => array('Threads', '<path fill="none" stroke="currentColor" stroke-width="2" d="M16.5 11.2c-.4-2.6-2.1-3.7-4.4-3.7-2.6 0-4.1 1.7-4.1 1.7m8.8 2.3c-3.6-.9-7.6-.3-7.6 2.4 0 1.5 1.4 2.4 3.1 2.3 2.4-.1 3.8-1.9 3.8-5.2 0-4.6-2.6-7.5-6.6-7.5S4.5 6.3 4.5 12s2.8 8.5 7.4 8.5c3.4 0 6-1.7 6.9-4.4"/>'),
    );

    /**
     * Profils officiels de l'annuaire (Réglages généraux > Profils officiels, une adresse par ligne), affichés en icônes
     * dans le pied de page (1.4.2). Avant, ils n'étaient cités que dans les données structurées de l'accueil (sameAs),
     * invisibles pour les visiteurs. Une adresse d'un réseau inconnu reçoit une icône de lien.
     */
    private static function socialProfiles()
    {
        $list = array();
        foreach (preg_split('/[\r\n]+/', (string) Config::get('directoryProfiles')) as $line) {
            $url = trim($line);
            if (!preg_match('#^https?://#i', $url) || count($list) >= 10) {
                continue;
            }
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            $host = preg_replace('/^(www|m|fr)\./', '', $host);
            $key = '';
            foreach (array('facebook.com' => 'facebook', 'fb.com' => 'facebook', 'instagram.com' => 'instagram', 'x.com' => 'x',
                           'twitter.com' => 'x', 'linkedin.com' => 'linkedin', 'youtube.com' => 'youtube', 'youtu.be' => 'youtube',
                           'tiktok.com' => 'tiktok', 'pinterest.com' => 'pinterest', 'pinterest.fr' => 'pinterest',
                           'threads.net' => 'threads', 'threads.com' => 'threads') as $domain => $network) {
                if ($host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain) {
                    $key = $network;
                    break;
                }
            }
            $name = $key ? self::SOCIAL_ICONS[$key][0] : $host;
            $icon = $key ? self::SOCIAL_ICONS[$key][1]
                : '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10 14a4.5 4.5 0 006.4 0l3-3a4.5 4.5 0 00-6.4-6.4l-1 1M14 10a4.5 4.5 0 00-6.4 0l-3 3a4.5 4.5 0 006.4 6.4l1-1"/>';
            $list[] = array('url' => htmlspecialchars($url, ENT_QUOTES, 'UTF-8'), 'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
                            'icon' => '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">' . $icon . '</svg>');
        }
        return $list;
    }

    /** {session get="clé"} */
    public static function session($params, &$tpl)
    {
        return Session::getInstance()->get($params['get']);
    }

    /**
     * {$cle|t} : texte traduit d'une clé reçue en paramètre par un gabarit inclus. {'clé'|lang} est remplacé à la
     * compilation et ne convient pas là : passé entre guillemets, un texte contenant un guillemet casse l'inclusion.
     */
    /** {$site.creationDate|langdate} : date dans la langue de la page (voir Lang::date) */
    public static function modifierLangDate($date)
    {
        return Lang::date($date);
    }

    public static function modifierTranslate($key)
    {
        return _t((string) $key);
    }

    /** {foreach from="a.js b.js"|words value=x} : liste des éléments d'un texte séparés par des espaces ou des virgules */
    public static function modifierWords($text)
    {
        return preg_split('/[\s,]+/', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY);
    }

    /** {assign var="menuSections" value='settings'|adminmenu} : sections d'un menu de gauche (components/AdminMenu.php) */
    public static function modifierAdminMenu($menu)
    {
        return AdminMenu::sections((string) $menu);
    }

    /** {assign var="topItems" value='admin'|topmenu:$page} : menu du haut, entrée courante marquée */
    public static function modifierTopMenu($area, $current = '')
    {
        return AdminMenu::top((string) $area, (string) $current);
    }

    /** {"/controleur/action/%d"|url:$id} : adresse lisible */
    public static function modifierUrl()
    {
        return AppRouter::getRewrittedUrl(func_get_args());
    }

    public static function modifierObjUrl($object, $type, $absolute = false)
    {
        return AppRouter::getObjectUrl($object, $type, $absolute);
    }

    public static function modifierResUrl($string, $absolute = true)
    {
        $url = AppRouter::getResourceUrl($string, $absolute);
        // Feuille de style ou script : l'adresse porte la date du fichier. Après une mise à jour de l'annuaire,
        // le navigateur du visiteur va chercher le nouveau fichier au lieu de garder l'ancien en mémoire.
        if (preg_match('/\.(css|js)$/i', (string) $string)) {
            $file = CODE_ROOT_DIR . ltrim((string) $string, '/');
            if (is_file($file)) {
                $url .= '?v=' . base_convert((string) filemtime($file), 10, 36);
            }
        }

        return $url;
    }

    /** {"/menu/categories"|action} : contenu d'une autre action, inséré dans la page */
    public static function modifierAction($string)
    {
        return FrontController::getInstance()->dispatch($string, true);
    }

    /**
     * Adresse d'une photo (petite s, moyenne m, minuscule n, normale), avec le titre en tête du nom de
     * fichier pour les moteurs d'images ; photo par défaut si aucune
     */
    public static function realImgSrc($imgSrc, $type = "main", $size = "normal", $title = '')
    {
        // Dossier de la photo, ou image par défaut du thème quand la fiche n'en a pas
        $folder = $imgSrc ? "/uploads/images_thumbs/" . UploadedFile::fileNameToPath($imgSrc) : "/templates/arfooo/images/";
        $file = $imgSrc ?: "DefaultMainPhoto.jpg";
        $sizeLetters = array("small" => "s", "medium" => "m", "nano" => "n");
        $letter = isset($sizeLetters[$size]) ? $sizeLetters[$size] : "";
        $named = $title ? NameTool::strToAscii($title) . '-' : "";
        return AppRouter::getResourceUrl($folder . $named . $letter . $file);
    }

    /**
     * |thumbSrcset, sur l'adresse de la vignette d'une ligne de liste : quand cette vignette est la capture du
     * site (uploads/images_thumbs/12.jpg), ajoute les attributs srcset et sizes qui proposent au navigateur
     * sa petite version (components/SiteScreenshot.php). Il prend la petite sur un écran courant et garde la
     * grande pour un écran très dense. Rien n'est ajouté pour un logo, une photo ou l'illustration par défaut.
     * Les petites versions manquantes sont faites au passage, quatre par page au plus.
     * sizes reprend la largeur de la vignette dans .site-row : 168 px, et 96 px sous 640 px de large.
     */
    public static function thumbSrcset($src)
    {
        static $made = 0;
        if (!preg_match('#/uploads/images_thumbs/([0-9]+)\.jpg(?:\?[^"\'<>\s]*)?$#', (string) $src, $m)) {
            return '';
        }
        $jpg = Config::get("SITES_THUMBS_PATH") . $m[1] . ".jpg";
        $small = SiteScreenshot::smallPath($jpg);
        $size = is_file($jpg) ? @getimagesize($jpg) : false;
        if (!$size || $size[0] <= SiteScreenshot::SMALL_WIDTH) {
            return '';
        }
        if (!is_file($small) || filemtime($small) < filemtime($jpg)) {
            if ($made >= 4) {
                return '';
            }
            $made++;
            if (!SiteScreenshot::makeSmall($jpg)) {
                return '';
            }
        }
        $smallUrl = AppRouter::getResourceUrl("/uploads/images_thumbs/" . $m[1] . "-s.jpg");
        return ' srcset="' . htmlspecialchars($smallUrl, ENT_QUOTES, 'UTF-8') . ' ' . SiteScreenshot::SMALL_WIDTH . 'w, '
             . htmlspecialchars((string) $src, ENT_QUOTES, 'UTF-8') . ' ' . (int) $size[0] . 'w" sizes="(max-width: 640px) 96px, 168px"';
    }

    /**
     * Met en gras les mots recherchés (« * » : suite de lettres)
     * (sans mot, le texte est rendu tel quel : l'ancien code insérait <b></b> entre chaque caractère)
     */
    public static function highlight($string, $keywords)
    {
        $parts = array();
        foreach ((array) $keywords as $keyword) {
            if ((string) $keyword !== '') {
                $parts[] = str_replace('\*', '\w*', preg_quote((string) $keyword, '#'));
            }
        }
        if (!$parts) {
            return $string;
        }
        return preg_replace('#(' . implode('|', $parts) . ')#iu', '<b>\1</b>', $string);
    }

    /** Nom de domaine d'une adresse */
    public static function domain($string)
    {
        $host = parse_url((string) $string, PHP_URL_HOST);
        return $host ? $host : $string;
    }

    public static function modifierStrToAscii($string)
    {
        return NameTool::strToAscii($string);
    }

    /** {saveReferrer} : note la page d'origine du visiteur */
    public static function saveReferrer($params, &$tpl)
    {
        FrontController::getInstance()->dispatch("/main/saveReferrer");
    }

    /**
     * {displayAd place="..."} : publicité de cet emplacement sur la page en cours (Display adPage).
     * Réglage propre à la page s'il existe, sinon réglage prédéfini du type de page (fiche, catégorie...).
     */
    public static function displayAd($params, &$tpl)
    {
        $place = isset($params['place']) ? $params['place'] : '';
        $page = Display::get("adPage");
        if (empty($page)) {
            return "";
        }
        if (!self::$adsLoaded) {
            self::loadAds($page);
        }

        $adCriterionId = null;
        if (!empty(self::$adsOnPage['general']) && !empty(self::$adsOnPage[$place])) {
            $adCriterionId = self::$adsOnPage[$place];
        } elseif (self::$pageIsPredefinied
            && (!isset(self::$adsOnPage['general']) || self::$adsOnPage['general'] == 1)
            && !empty(self::$predefinitions[self::$predefinitionTypeName][$place])) {
            $adCriterionId = self::$predefinitions[self::$predefinitionTypeName][$place];
        }
        return ($adCriterionId && !empty(self::$adCriterias[$adCriterionId])) ? self::$adCriterias[$adCriterionId] : "";
    }

    /**
     * {sponsored slot="home"} : emplacement publicitaire vendu à durée fixe (components/SponsoredAds.php).
     * {sponsored slot="categorySponsor" category=$id} pour le sponsor d'une catégorie ;
     * {sponsored slot="footerLink"} écrit le lien « Annoncer sur ce site » du pied de page.
     */
    public static function sponsored($params, &$tpl)
    {
        $slot = isset($params['slot']) ? (string) $params['slot'] : '';
        if ($slot === 'footerLink') {
            return SponsoredAds::footerLink();
        }

        return SponsoredAds::render($slot, isset($params['category']) ? (int) $params['category'] : 0);
    }

    /** Publicités de la page, réglages prédéfinis et code des publicités (gardés en cache) */
    private static function loadAds($page)
    {
        $cache = Cacher::getInstance();
        $cached = function ($id, $tags, $build) use ($cache) {
            $data = $cache->load($id);
            if ($data === null) {
                $data = $build();
                $cache->save($data, $id, true, $tags);
            }
            return $data;
        };
        if (preg_match('#^(site|category|keyword|tag)([0-9]+)$#', (string) $page, $m)) {
            // Pages numérotées (fiche, catégorie, mot-clé, tag) : 256 fichiers de cache par genre, partagés,
            // au lieu d'un fichier par page. Un annuaire de 100 000 fiches en posait 200 000 dans cache/,
            // sans limite, tous relus à chaque vidage du cache.
            $bucketId = "adsOnPages_" . $m[1] . "_" . ((int) $m[2] % 256);
            $bucket = $cache->load($bucketId);
            $bucket = is_array($bucket) ? $bucket : array();
            if (!array_key_exists($page, $bucket)) {
                $bucket[$page] = Model::factoryInstance("ad")->getAdsOnPage($page);
                $cache->save($bucket, $bucketId, true, array("adCriteria", "ad"));
            }
            self::$adsOnPage = $bucket[$page];
        } else {
            self::$adsOnPage = $cached("adsOnPage" . $page, array("adCriteria", "ad"), function () use ($page) {
                return Model::factoryInstance("ad")->getAdsOnPage($page);
            });
        }
        self::$predefinitions = $cached("adsPredefinitions", array("adCriteria", "ad"), function () {
            return Model::factoryInstance("ad")->getAllPredefinitions();
        });
        self::$adCriterias = $cached("adsAllCriterias", array("adCriteria"), function () {
            return Model::factoryInstance("adCriteria")->getArray(null, "htmlContent");
        });
        if (preg_match("#^(site|keyword|category|letter|tag)#", $page, $m)) {
            self::$predefinitionTypeName = $m[1];
        }
        self::$pageIsPredefinied = !empty(self::$adsOnPage['predefine']);
        self::$adsLoaded = true;
    }

    /**
     * {display_time} : durée de la page et nombre de requêtes, en pied de page (« Page générée en 0,036 s,
     * 7 requêtes SQL »). Seulement pour l'administrateur connecté : ce détail technique n'a rien à faire
     * sous les yeux des visiteurs.
     */
    public static function displayTime($params, &$tpl)
    {
        if (Session::getInstance()->get("role") !== "administrator") {
            return "";
        }
        $translate = self::$translate ? self::$translate : Translate::getInstance(Lang::current());
        $seconds = microtime(true) - $GLOBALS['scriptStartTime'];
        list($point) = Lang::numberSeparators();
        // « Requêtes SQL » devient « requêtes SQL » ; « SQL queries » garde son sigle
        $queries = (string) $translate->getPhrase("includesFooter_queries");
        if (preg_match('/^\p{Lu}\p{Ll}/u', $queries)) {
            $queries = mb_strtolower(mb_substr($queries, 0, 1)) . mb_substr($queries, 1);
        }
        return "&nbsp; &nbsp; " . $translate->getPhrase("includesFooter_generatedIn") . " "
             . number_format($seconds, 3, $point, "") . " s, "
             . (int) Display::get("queriesCount", 0) . " " . $queries;
    }

    public static function preFilterLangMatchCallback($matches)
    {
        return self::$translate->getPhrase($matches[1]);
    }

    /** Compilation d'un gabarit : {'clé'|lang} remplacé par le texte traduit */
    public static function preFilterLang($templateContent)
    {
        self::$translate = Translate::getInstance(Lang::current());
        $templateContent = str_replace('|objurl', '|@objurl', $templateContent);
        return preg_replace_callback('#\{\'([^\']+)\'\|lang\}#', array("AppTemplateLiteView", "preFilterLangMatchCallback"), $templateContent);
    }
}

/** $session.clé dans un gabarit : valeur de la session (false si absente), en lecture seule */
class TemplateSession implements ArrayAccess
{
    public function offsetGet(mixed $offset): mixed
    {
        return Session::getInstance()->get($offset);
    }

    public function offsetExists(mixed $offset): bool
    {
        return Session::getInstance()->get($offset) !== false;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
    }

    public function offsetUnset(mixed $offset): void
    {
    }
}
