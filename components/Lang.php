<?php
/**
 * Super Arfooo - langues de l'annuaire (1.7.0) : langue de la page, langues actives, préfixe des adresses
 *
 * Écrit en décembre 2026.
 * Une installation sert une ou plusieurs langues. Réglages : « languages » (langues actives, séparées par des
 * virgules, dans l'ordre du sélecteur) et « language » (langue par défaut, clé gardée d'avant la 1.7.0).
 * La langue par défaut n'a pas de préfixe ; les autres répondent sous /xx/ (code ISO 639-1). La langue de la page
 * vient uniquement de l'adresse (FrontController::detectLanguage), jamais du navigateur. L'administration et la
 * modération restent dans la langue par défaut.
 * Pendant une page, Config "language" vaut la langue de la page : les gabarits compilés, les textes (_t) et
 * l'ancien code qui lit ce réglage suivent donc la page. La langue par défaut reste dans Config "defaultLanguage".
 */
class Lang
{
    /** Langues dont le fichier de textes publics existe : code => nom ($languageName du fichier) */
    private static $installed = null;
    /** Langues actives, gardées pour la page */
    private static $active = null;
    /** Langues imposées par Lang::using() (e-mails), de la plus ancienne à la plus récente */
    private static $stack = array();
    /** Réglages traduits (titre, description...) dans la langue par défaut, gardés au premier changement de langue */
    private static $settingsOfDefault = null;

    /** Langue par défaut de l'annuaire (réglage « language ») */
    public static function default()
    {
        $lang = (string) Config::get('defaultLanguage', '');
        if ($lang === '') {
            $lang = (string) Config::get('language', '');
        }
        $lang = self::clean($lang);
        return $lang !== '' ? $lang : self::clean((string) Config::get('DEFAULT_LANGUAGE', 'en'));
    }

    /** Langue de la page en cours (celle de l'adresse, ou celle d'un e-mail en cours d'écriture) */
    public static function current()
    {
        $lang = self::clean((string) Config::get('language', ''));
        return $lang !== '' ? $lang : self::default();
    }

    /**
     * Change la langue de la page (gabarits compilés, textes, formats). Le titre et la description de l'annuaire et
     * ses profils officiels (ContentTranslation::SETTINGS) suivent : leur traduction dans cette langue, sinon
     * l'anglais, sinon le texte de la langue par défaut.
     */
    public static function setCurrent($lang)
    {
        $lang = self::clean((string) $lang);
        Config::set('language', $lang !== '' ? $lang : self::default());
        self::applyTranslatedSettings(self::current());
    }

    private static function applyTranslatedSettings($lang)
    {
        if (self::$settingsOfDefault === null) {
            if ($lang === self::default() || !class_exists('ContentTranslation') || !ContentTranslation::ready()) {
                return;
            }
            self::$settingsOfDefault = array();
            foreach (ContentTranslation::SETTINGS as $key) {
                self::$settingsOfDefault[$key] = (string) Config::get($key, '');
            }
        }
        foreach (self::$settingsOfDefault as $key => $value) {
            Config::set($key, ContentTranslation::get('setting', $key, 'value', $lang, $value));
        }
    }

    /**
     * Langues actives, dans l'ordre du sélecteur. La langue par défaut en fait toujours partie ; une langue sans
     * fichier de textes publics (languages/xx.php) est ignorée.
     */
    public static function active()
    {
        if (self::$active !== null) {
            return self::$active;
        }
        $default = self::default();
        $installed = self::installed();
        $list = array();
        foreach (explode(',', (string) Config::get('languages', '')) as $code) {
            $code = self::clean($code);
            if ($code !== '' && isset($installed[$code]) && !in_array($code, $list, true)) {
                $list[] = $code;
            }
        }
        if (!in_array($default, $list, true)) {
            array_unshift($list, $default);
        }
        return self::$active = $list;
    }

    /** Oublie les langues gardées (après l'enregistrement ou le chargement des réglages) */
    public static function reset()
    {
        self::$active = null;
        self::$installed = null;
        self::$settingsOfDefault = null;
    }

    /**
     * La base a-t-elle les colonnes sites.language et users.language ? (mise à jour 065, qui pose aussi le réglage
     * « languages ») Entre l'envoi des fichiers et la mise à jour de la base, rien ne les lit ni ne les écrit.
     */
    public static function hasColumns()
    {
        return Config::get('languages') !== null;
    }

    /** Plus d'une langue active : préfixes, hreflang et sélecteur de langue */
    public static function isMultilingual()
    {
        return count(self::active()) > 1;
    }

    public static function isActive($lang)
    {
        return in_array((string) $lang, self::active(), true);
    }

    public static function isDefault($lang = null)
    {
        return ($lang === null ? self::current() : (string) $lang) === self::default();
    }

    /**
     * Préfixe du chemin des adresses publiques : '' pour la langue par défaut, « /en » pour l'anglais.
     * Placé après le dossier de l'annuaire (et après /index.php sans réécriture d'adresses).
     */
    public static function prefix($lang = null)
    {
        $lang = $lang === null ? self::current() : self::clean((string) $lang);
        if ($lang === '' || $lang === self::default() || !self::isActive($lang)) {
            return '';
        }
        return '/' . $lang;
    }

    /** Adresse complète de l'annuaire (siteRootUrl), avec la barre finale */
    public static function rootUrl()
    {
        return rtrim((string) Config::get('siteRootUrl'), '/') . '/';
    }

    /** Adresse complète de l'accueil dans une langue (« https://exemple.fr/en/ ») */
    public static function homeUrl($lang = null)
    {
        $prefix = self::prefix($lang);
        if ($prefix === '') {
            return self::rootUrl();
        }
        return self::rootUrl() . (Config::get('urlRewriting') ? '' : 'index.php/') . ltrim($prefix, '/') . '/';
    }

    /** « https://exemple.fr » (avec le port s'il y en a un), d'après siteRootUrl */
    public static function origin()
    {
        $root = parse_url((string) Config::get('siteRootUrl'));
        return (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
             . (isset($root['port']) ? ':' . $root['port'] : '');
    }

    /**
     * Adresse complète d'une page interne (/site/news, « main/index » pour l'accueil) dans une langue :
     * sert au sélecteur de langue, aux hreflang et au plan du site.
     */
    public static function urlFor($lang, $internal)
    {
        $internal = trim((string) $internal, '/');
        if ($internal === '' || in_array(strtolower($internal), array('main', 'main/index', 'index.php'), true)) {
            return self::homeUrl($lang);
        }
        return self::origin() . AppRouter::getRewrittedUrl('/' . $internal, true, $lang);
    }

    /**
     * Langues utilisables : celles dont le fichier de textes publics existe (languages/xx.php, nom pris dans
     * $languageName), puis celles ajoutées dans Annuaire > Traductions sans fichier livré (réglage languageNames :
     * leurs textes viennent de l'anglais et des traductions enregistrées). code => nom
     */
    public static function installed()
    {
        if (self::$installed !== null) {
            return self::$installed;
        }
        $list = array();
        foreach (glob(CODE_ROOT_DIR . 'languages/*.php') ?: array() as $file) {
            $code = basename($file, '.php');
            if (self::clean($code) !== $code) {
                continue;
            }
            $head = (string) file_get_contents($file, false, null, 0, 4096);
            $list[$code] = preg_match("#languageName = '(.*?)';#", $head, $m) ? $m[1] : $code;
        }
        foreach (self::declared() as $code => $name) {
            if (!isset($list[$code])) {
                $list[$code] = $name;
            }
        }
        return self::$installed = $list;
    }

    /** Langues ajoutées par l'administrateur (réglage languageNames, JSON code => nom) */
    public static function declared()
    {
        $names = json_decode((string) Config::get('languageNames', ''), true);
        $out = array();
        foreach (is_array($names) ? $names : array() as $code => $name) {
            $code = self::clean((string) $code);
            $name = trim((string) $name);
            if ($code !== '') {
                $out[$code] = $name !== '' ? $name : $code;
            }
        }
        return $out;
    }

    /** Nom d'une langue dans cette langue (« Français », « English ») */
    public static function name($lang)
    {
        $installed = self::installed();
        return isset($installed[$lang]) ? $installed[$lang] : (string) $lang;
    }

    /** Locale Open Graph (og:locale) : fr_FR, en_US, it_IT (components/LanguageCodes.php) */
    public static function locale($lang = null)
    {
        $lang = $lang === null ? self::current() : (string) $lang;
        return class_exists('LanguageCodes') ? LanguageCodes::locale($lang) : $lang . '_' . strtoupper($lang);
    }

    /**
     * Séparateurs des nombres dans la langue de la page : array(décimale, milliers). Français et anglais fixés ;
     * les autres langues d'après l'extension intl de PHP (NumberFormatter), sinon d'après un petit tableau.
     */
    public static function numberSeparators($lang = null)
    {
        static $known = array();
        $lang = $lang === null ? self::current() : (string) $lang;
        if ($lang === 'en') {
            return array('.', ',');
        }
        if ($lang === 'fr') {
            return array(',', "\u{202F}");
        }
        if (isset($known[$lang])) {
            return $known[$lang];
        }
        if (class_exists('NumberFormatter')) {
            $f = new NumberFormatter(self::locale($lang), NumberFormatter::DECIMAL);
            $point = (string) $f->getSymbol(NumberFormatter::DECIMAL_SEPARATOR_SYMBOL);
            $thousands = (string) $f->getSymbol(NumberFormatter::GROUPING_SEPARATOR_SYMBOL);
            if ($point !== '') {
                return $known[$lang] = array($point, $thousands);
            }
        }
        // Virgule décimale et point des milliers ; virgule et espace fine ; sinon point et virgule (anglais)
        if (in_array($lang, array('de', 'es', 'it', 'nl', 'pt', 'da', 'id', 'tr', 'ro', 'el', 'sl', 'hr', 'sr', 'ca', 'is', 'vi'), true)) {
            return $known[$lang] = array(',', '.');
        }
        if (in_array($lang, array('pl', 'cs', 'sk', 'ru', 'uk', 'sv', 'nb', 'nn', 'no', 'fi', 'hu', 'bg', 'lt', 'lv', 'et', 'be', 'kk'), true)) {
            return $known[$lang] = array(',', "\u{00A0}");
        }
        return $known[$lang] = array('.', ',');
    }

    /**
     * Deux-points entre un libellé et sa valeur dans la langue de la page : « Catégories : 12 » en français,
     * « Categories: 12 » en anglais. Texte punct_colon des fichiers de langue (modifiable dans Annuaire >
     * Traductions) ; dans les gabarits : {'punct_colon'|lang}.
     */
    public static function colon($lang = null)
    {
        $lang = $lang === null ? self::current() : (string) $lang;
        $colon = _t('punct_colon', $lang);
        if ($colon === 'punct_colon') {
            $colon = $lang === 'fr' ? ' : ' : ': ';
        }
        return $colon;
    }

    /** Nombre écrit dans la langue de la page (« 12 345 » en français, « 12,345 » en anglais) */
    public static function number($n, $decimals = 0)
    {
        list($point, $thousands) = self::numberSeparators();
        return number_format((float) $n, (int) $decimals, $point, $thousands);
    }

    /**
     * Date affichée dans la langue de la page. Langue par défaut : le format choisi (Configuration, ou $format),
     * comme avant la 1.7.0. Autre langue : en toutes lettres avec guide_months et guide_date_pattern
     * (« December 4, 2026 »), pour éviter qu'un « 04-12-2026 » se lise « 12 avril » selon le pays.
     */
    public static function date($ts, $format = null)
    {
        if (!is_numeric($ts)) {
            $ts = !empty($ts) ? strtotime((string) $ts) : false;
        }
        if (!$ts) {
            return '';
        }
        if (self::isDefault()) {
            $format = $format !== null ? $format : (string) Config::get('dateFormat');
            return date($format !== '' ? $format : 'd/m/Y', $ts);
        }
        $months = explode(',', _t('guide_months'));
        $n = (int) date('n', $ts) - 1;
        $month = isset($months[$n]) && count($months) === 12 ? trim($months[$n]) : date('m', $ts);
        $pattern = _t('guide_date_pattern');
        if ($pattern === 'guide_date_pattern') {
            return date('Y-m-d', $ts);
        }
        return sprintf($pattern, (int) date('j', $ts), $month, (int) date('Y', $ts));
    }

    /**
     * Nom d'une catégorie dans une langue. Langue par défaut : « name » (un annuaire anglais garde ses noms anglais,
     * « nameEn », comme avant la 1.7.0). Autre langue : sa traduction (Annuaire > Traductions ou formulaire de la
     * catégorie ; « nameEn » pour l'anglais), sinon le nom anglais, sinon « name ».
     */
    public static function categoryName($row, $lang = null)
    {
        $lang = $lang === null ? self::current() : (string) $lang;
        $get = function ($field) use ($row) {
            if (is_object($row)) {
                return isset($row->$field) ? (string) $row->$field : '';
            }
            return isset($row[$field]) ? (string) $row[$field] : '';
        };
        // Ligne déjà passée par CategoryModel::localizeCategories : le nom d'origine est dans defaultName
        $name = $get('defaultName') !== '' ? $get('defaultName') : $get('name');
        $nameEn = $get('nameEn');
        $id = $get('categoryId');
        if ($lang === self::default()) {
            return $lang === 'en' && $nameEn !== '' ? $nameEn : $name;
        }
        // Colonnes d'Arfooo : « name » en français, « nameEn » en anglais (catégories livrées à l'installation). Un
        // annuaire anglais affiche nameEn ; ses pages en français reprennent donc « name », et non le nom anglais.
        $frenchInName = $lang === 'fr' && self::default() === 'en' && $nameEn !== '';
        if ($id !== '' && class_exists('ContentTranslation') && ContentTranslation::ready()) {
            $value = ContentTranslation::value('category', $id, 'name', $lang);
            if ($value === '' && $lang !== 'en' && !$frenchInName) {
                $value = $nameEn !== '' ? $nameEn : ContentTranslation::value('category', $id, 'name', 'en');
            }
            return $value !== '' ? $value : $name;
        }
        return $nameEn !== '' && !$frenchInName ? $nameEn : $name;
    }

    /**
     * Identifiant de cache d'une valeur qui dépend de la langue (core/Cacher.php) : inchangé dans la langue par
     * défaut, suivi de « _en » dans une autre langue
     */
    public static function cacheKey($id, $lang = null)
    {
        $lang = $lang === null ? self::current() : (string) $lang;
        return $lang === self::default() ? (string) $id : $id . '_' . $lang;
    }

    /** Langue d'une fiche : celle de son inscription si elle est active, sinon la langue par défaut */
    public static function siteLanguage($site)
    {
        $lang = '';
        if (is_object($site)) {
            $lang = isset($site->language) ? (string) $site->language : '';
        } elseif (is_array($site) && isset($site['language'])) {
            $lang = (string) $site['language'];
        }
        return self::isActive($lang) ? $lang : self::default();
    }

    /**
     * Condition SQL « fiche de cette langue » ($column : colonne language de la table des fiches). Une fiche dont
     * la langue n'est plus active compte pour la langue par défaut. Une seule langue : toujours vraie.
     */
    public static function siteLanguageSql($lang, $column = 'language')
    {
        if (!self::isMultilingual()) {
            return '1';
        }
        $lang = self::clean((string) $lang);
        if ($lang !== self::default()) {
            return $column . " = '" . $lang . "'";
        }
        $others = array();
        foreach (self::active() as $code) {
            if ($code !== $lang) {
                $others[] = "'" . $code . "'";
            }
        }
        return '(' . $column . ' IS NULL OR ' . $column . ' NOT IN (' . implode(', ', $others) . '))';
    }

    /**
     * Les listes publiques (accueil, catégories, classements, lieux, recherche, mots-clés, fiches voisines, flux,
     * compteurs) ne montrent-elles que les fiches de la langue de la page ? Réglage siteListsByLanguage (1.8.2,
     * Réglages > Général). Sans lui, chaque langue liste toutes les fiches, comme en 1.7.0. Google juge la langue
     * d'une page sur son texte visible : une liste en deux langues, identique sous chaque préfixe, ressemble à
     * une page non traduite.
     */
    public static function listsByLanguage()
    {
        return self::isMultilingual() && (string) Config::get('siteListsByLanguage', '0') === '1';
    }

    /**
     * Condition SQL des listes publiques : la langue de la page si listsByLanguage(), sinon toujours vraie.
     * $column : colonne language des fiches, avec le préfixe des tables si la requête joint d'autres tables
     * (Lang::listSql(Config::get('DB_PREFIX') . 'sites.language')).
     */
    public static function listSql($column = 'language')
    {
        return self::listsByLanguage() ? self::siteLanguageSql(self::current(), $column) : '1';
    }

    /**
     * Langue d'un compte d'après son adresse e-mail (users.language), si elle est active ; '' sinon
     */
    public static function ofEmail($email)
    {
        $email = trim((string) $email);
        if ($email === '' || !self::isMultilingual()) {
            return '';
        }
        $lang = (string) Database::getInstance()->sqlGet("`language`", "`" . Config::get('DB_PREFIX') . "users`", "`email` = ?",
            "LIMIT 1", array($email));
        return self::isActive($lang) ? $lang : '';
    }

    /**
     * Exécute $build dans la langue $lang (e-mail écrit dans la langue de son destinataire), puis revient à la
     * langue d'avant. Les textes (_t), les adresses produites et les formats suivent cette langue.
     */
    public static function using($lang, callable $build)
    {
        $lang = self::clean((string) $lang);
        if (!self::isActive($lang)) {
            $lang = self::current();
        }
        $before = Config::get('language');
        self::$stack[] = $lang;
        self::setCurrent($lang);
        try {
            return $build();
        } finally {
            array_pop(self::$stack);
            Config::set('language', $before);
            self::applyTranslatedSettings(self::current());
        }
    }

    /** Une langue est-elle imposée en ce moment par Lang::using() ? */
    public static function isPinned()
    {
        return !empty(self::$stack);
    }

    /** Code de langue propre (deux lettres minuscules) ou '' */
    public static function clean($code)
    {
        $code = strtolower(trim((string) $code));
        return preg_match('/^[a-z]{2}$/', $code) ? $code : '';
    }
}
