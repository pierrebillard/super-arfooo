<?php
/**
 * Super Arfooo - Socle commun des étapes de l'assistant d'installation
 *
 * Session, langue, version, protections :
 *  - un annuaire déjà installé (config/db.php présent) ne peut pas être réinstallé par-dessus, sauf pendant
 *    l'installation en cours dans ce navigateur (étapes 5 et 6, drapeau de session sa_installation) ;
 *  - une installation abandonnée avant la création du compte administrateur se reprend à cette étape
 *    (sa_reprend_installation) ;
 *  - les erreurs de la base sont rendues comme des valeurs, sans exception PHP non rattrapée.
 */
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');
mysqli_report(MYSQLI_REPORT_OFF);

define('SA_ROOT', dirname(__DIR__, 2) . '/');
require SA_ROOT . 'config/version.php';

// Un seul parcours, que l'on vienne de l'installateur en un fichier ou du zip complet : l'hébergement est vérifié
// une fois (l'installateur le fait à l'étape 1, sinon install/index.php), puis viennent les réglages, la base, etc.
const SA_ETAPES = array('checks', 'settings', 'database', 'tables', 'admin', 'done');

// Liens de l'en-tête et du pied de page (mêmes adresses dans bin/installer.template.php)
const SA_URL_PAGE = 'https://super-webmaster.com/super-arfooo.php#installer';
const SA_URL_FORUM = 'https://forum.super-webmaster.com/';
const SA_URL_SW = 'https://super-webmaster.com';
const SA_URL_GITHUB = 'https://github.com/pierrebillard/super-arfooo';

function sa_e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Rosace aux cinq pétales, le logo de Super Arfooo, en SVG */
function sa_logo($classe = '')
{
    return '<svg' . ($classe !== '' ? ' class="' . $classe . '"' : '') . ' viewBox="0 0 40 40" aria-hidden="true" focusable="false"><g transform="translate(20 20)">'
        . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/>'
        . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/>'
        . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/><circle r="4.2" fill="#1c1917"/></g></svg>';
}

/** Icône d'onglet : le logo, intégré à la page (aucun fichier à charger) */
function sa_icone_onglet()
{
    return 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg"' . substr(sa_logo(), 4));
}

/** Adresse de la licence Creative Commons BY 4.0, en français pour un assistant en français */
function sa_url_licence($lang)
{
    return 'https://creativecommons.org/licenses/by/4.0/' . ($lang === 'fr' ? 'deed.fr' : '');
}

/**
 * Vérification de l'hébergement (étape 1 du parcours classique). Ne modifie rien sur le serveur : les droits des
 * dossiers sont lus (is_writable), jamais forcés en 777.
 * Retourne array('indispensable', 'dossiers', 'recommande', 'bloque', 'dossiersOk', 'recommandeOk').
 */
function sa_verifications()
{
    $gdWebp = function_exists('gd_info') && !empty(gd_info()['WebP Support']);
    $phpOk = version_compare(PHP_VERSION, '8.2', '>=');
    $indispensable = array(
        array(sprintf(sa_t('check_php'), PHP_VERSION), $phpOk, $phpOk ? '' : sa_t('check_php_need')),
        array(sa_t('check_mysqli'), extension_loaded('mysqli'), ''),
        array(sa_t('check_mbstring'), extension_loaded('mbstring'), ''),
        array(sa_t('check_gd'), extension_loaded('gd') && $gdWebp, extension_loaded('gd') && !$gdWebp ? sa_t('check_gd_nowebp') : ''),
        array(sa_t('check_curl'), extension_loaded('curl'), ''),
    );
    $recommande = array(
        array(sa_t('check_zip'), extension_loaded('zip'), ''),
        array(sa_t('check_sodium'), extension_loaded('sodium'), ''),
    );
    $uploadsOk = is_writable(SA_ROOT . 'uploads/');
    foreach (glob(SA_ROOT . 'uploads/*', GLOB_ONLYDIR) ?: array() as $d) {
        $uploadsOk = $uploadsOk && is_writable($d);
    }
    $dossiers = array(
        array('config/', is_writable(SA_ROOT . 'config/'), sa_t('folder_config')),
        array('cache/', is_writable(SA_ROOT . 'cache/'), ''),
        array('compiled/', is_writable(SA_ROOT . 'compiled/'), ''),
        array('save/', is_writable(SA_ROOT . 'save/'), ''),
        array('uploads/', $uploadsOk, sa_t('folder_uploads')),
    );
    $bloque = !$dossiers[0][1]; // l'assistant doit pouvoir écrire config/db.php
    foreach ($indispensable as $c) {
        $bloque = $bloque || !$c[1];
    }
    $dossiersOk = true;
    foreach ($dossiers as $c) {
        $dossiersOk = $dossiersOk && $c[1];
    }
    return array('indispensable' => $indispensable, 'dossiers' => $dossiers, 'recommande' => $recommande, 'bloque' => $bloque,
                 'dossiersOk' => $dossiersOk, 'recommandeOk' => $recommande[0][1] && $recommande[1][1]);
}

/** Langues disponibles : code => nom lu dans languages/<code>.php */
function sa_langues()
{
    $out = array();
    foreach (glob(SA_ROOT . 'install/languages/*.php') ?: array() as $f) {
        if (preg_match("#languageName = '(.*?)';#", (string) file_get_contents($f, false, null, 0, 2000), $m)) {
            $out[basename($f, '.php')] = $m[1];
        }
    }
    asort($out);
    return $out;
}

/** Langue préférée du navigateur parmi celles disponibles, sinon l'anglais */
function sa_langue_navigateur(array $codes)
{
    $accept = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE']) : '';
    preg_match_all('/([a-z]{2})(?:-[a-z]{2})?(?:;q=([0-9.]+))?/', $accept, $m, PREG_SET_ORDER);
    $best = 'en';
    $bestQ = -1;
    foreach ($m as $x) {
        $q = isset($x[2]) && $x[2] !== '' ? (float) $x[2] : 1.0;
        if (in_array($x[1], $codes, true) && $q > $bestQ) {
            $best = $x[1];
            $bestQ = $q;
        }
    }
    return in_array($best, $codes, true) ? $best : (in_array('en', $codes, true) ? 'en' : (string) reset($codes));
}

/** Charge le dictionnaire de la langue ; retourne le code retenu */
function sa_charge_langue($code)
{
    global $language, $languageName;
    $codes = array_keys(sa_langues());
    if (!in_array($code, $codes, true)) {
        $code = sa_langue_navigateur($codes);
    }
    require SA_ROOT . 'install/languages/' . $code . '.php';
    return $code;
}

function sa_t($key)
{
    global $language;
    return isset($language[$key]) ? $language[$key] : $key;
}

function sa_deja_installe()
{
    return is_file(SA_ROOT . 'config/db.php');
}

/**
 * Installation commencée puis abandonnée : config/db.php est écrit, les tables existent, mais aucun compte
 * administrateur n'a été créé (navigateur fermé ou session perdue entre les étapes 4 et 6). L'annuaire est
 * alors inutilisable, et l'assistant répondait « déjà installé ». La session est rétablie d'après
 * config/db.php pour reprendre à la création du compte. Retourne true si la reprise est possible.
 */
function sa_reprend_installation()
{
    $dbConfig = null;
    @include SA_ROOT . 'config/db.php';
    if (!is_array($dbConfig) || empty($dbConfig['DB_NAME']) || !isset($dbConfig['DB_PREFIX'])
        || !preg_match('/^[A-Za-z][A-Za-z0-9_]{0,19}$/', (string) $dbConfig['DB_PREFIX'])) {
        return false;
    }
    require_once dirname(__DIR__) . '/dbfunctions.php';
    $pass = isset($dbConfig['DB_PASS']) ? (string) $dbConfig['DB_PASS'] : '';
    if (sa_db_connexion((string) $dbConfig['DB_HOST'], (string) $dbConfig['DB_USER'], $pass, (string) $dbConfig['DB_NAME']) !== true) {
        return false;
    }
    $db = $GLOBALS["___mysqli_ston"];
    $prefixe = (string) $dbConfig['DB_PREFIX'];
    try {
        $r = @mysqli_query($db, "SELECT COUNT(*) FROM `" . $prefixe . "users` WHERE `role` = 'administrator'");
        $row = $r ? mysqli_fetch_row($r) : null;
        $l = @mysqli_query($db, "SELECT `value` FROM `" . $prefixe . "settings` WHERE `key` = 'language'");
        $langue = $l ? mysqli_fetch_row($l) : null;
    } catch (Throwable $e) {
        return false;
    }
    // Table absente, ou administrateur déjà créé : ce n'est pas une installation à reprendre
    if (!$row || (int) $row[0] > 0) {
        return false;
    }
    $_SESSION['mysqlServer'] = (string) $dbConfig['DB_HOST'];
    $_SESSION['mysqlUser'] = (string) $dbConfig['DB_USER'];
    $_SESSION['mysqlPassword'] = $pass;
    $_SESSION['mysqlDatabaseName'] = (string) $dbConfig['DB_NAME'];
    $_SESSION['mysqlTablesPrefix'] = $prefixe;
    $_SESSION['sa_installation'] = true;
    $_SESSION['sa_resume'] = array('reussi' => true, 'tables' => 0, 'migrations' => 0,
        'version' => (string) mysqli_get_server_info($db), 'echecs' => array(), 'erreur' => '');
    if (empty($_SESSION['selectedLanguage'])) {
        $_SESSION['selectedLanguage'] = $langue && in_array($langue[0], array_keys(sa_langues()), true) ? $langue[0] : sa_langue_navigateur(array_keys(sa_langues()));
    }
    unset($_SESSION['sa_termine']);
    return true;
}

/**
 * Annuaire déjà présent dans la base ouverte, sous ce préfixe : un Arfooo 2.0.x, un Arfooo Ultimate ou un
 * Super Arfooo dont on réinstalle les fichiers. Reconnu à ses tables (réglages, fiches, catégories, comptes),
 * à son adresse enregistrée et à un compte administrateur au moins. Lecture seule.
 * Retourne array(origine, fiches, categories, administrateurs, adresse), ou null si ce n'est pas un annuaire.
 */
function sa_annuaire_existant($prefixe)
{
    $db = $GLOBALS["___mysqli_ston"];
    $un = function ($sql) use ($db) {
        try {
            $r = @mysqli_query($db, $sql);
        } catch (Throwable $e) {
            return null;
        }
        $row = $r ? mysqli_fetch_row($r) : null;
        return $row ? $row[0] : null;
    };
    $fiches = $un("SELECT COUNT(*) FROM `{$prefixe}sites`");
    $categories = $un("SELECT COUNT(*) FROM `{$prefixe}categories`");
    $administrateurs = $un("SELECT COUNT(*) FROM `{$prefixe}users` WHERE `role` = 'administrator'");
    $adresse = $un("SELECT `value` FROM `{$prefixe}settings` WHERE `key` = 'siteRootUrl'");
    if ($fiches === null || $categories === null || !$administrateurs || !$adresse) {
        return null;
    }
    if ($un("SELECT COUNT(*) FROM `{$prefixe}schema_migrations`") !== null) {
        $origine = 'super';
    } else {
        $origine = $un("SHOW COLUMNS FROM `{$prefixe}sites` WHERE Field = 'sitemeta'") !== null ? 'ultimate' : 'arfooo';
    }
    return array('origine' => $origine, 'fiches' => (int) $fiches, 'categories' => (int) $categories,
                 'administrateurs' => (int) $administrateurs, 'adresse' => (string) $adresse);
}

/** Page « déjà installé » : l'assistant ne peut pas écraser un annuaire en service */
function sa_page_deja_installe($lang)
{
    global $currentVersion, $projectName;
    // Installation restée sans compte administrateur : on la termine au lieu de la déclarer faite
    if (sa_reprend_installation()) {
        sa_flash('admin_notice', '1');
        header('Location: step5.php');
        exit;
    }
    $etape = 0;
    $titrePage = sa_t('already_title');
    include __DIR__ . '/header.php';
    echo '<h1>' . sa_e(sa_t('already_title')) . '</h1>';
    echo '<p class="sa-lead">' . sa_e(sa_t('already_text')) . '</p>';
    echo '<div class="sa-actions"><span></span><a class="sa-btn" href="../admin/">' . sa_e(sa_t('go_admin')) . '</a></div>';
    include __DIR__ . '/footer.php';
    exit;
}

/** Icône d'état dessinée (pas de caractère ni d'émoji) */
function sa_icone($type)
{
    $paths = array(
        'ok' => '<path d="M5 10.5l3.2 3.2L15 7" />',
        'ko' => '<path d="M6.5 6.5l7 7M13.5 6.5l-7 7" />',
        'warn' => '<path d="M10 5.5v5.5M10 14.2v.3" />',
    );
    return '<svg class="sa-ico sa-ico--' . $type . '" viewBox="0 0 20 20" aria-hidden="true" focusable="false">'
        . '<circle cx="10" cy="10" r="9" />' . $paths[$type] . '</svg>';
}

/** Adresse de l'annuaire, déduite de l'adresse de l'assistant (…/install/étape.php) */
function sa_adresse_annuaire()
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    $host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^A-Za-z0-9.:\[\]-]/', '', $_SERVER['HTTP_HOST']) : 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/install/x.php'))), '/');
    return ($https ? 'https' : 'http') . '://' . $host . $dir . '/';
}

/** Clé de licence posée par l'installateur en un fichier (install/licence-key.php), ou '' */
function sa_cle_licence_posee()
{
    $fichier = dirname(__DIR__) . '/licence-key.php';
    $cle = is_file($fichier) ? @include $fichier : '';
    return (is_string($cle) && preg_match('/^[A-Za-z0-9_-]{32,128}$/', $cle)) ? $cle : '';
}

/**
 * L'annuaire en cours d'installation se présente à Super Webmaster avec sa clé de licence : $evenement vaut
 * « installation » ou « reprise_detectee ». Partent la clé, l'adresse de l'annuaire et sa version, rien d'autre.
 * Jamais bloquant : sans réponse en cinq secondes, l'installation continue.
 */
function sa_contact_licence($cle, $site, $evenement)
{
    if (!preg_match('/^[A-Za-z0-9_-]{32,128}$/', (string) $cle) || !function_exists('curl_init')) {
        return;
    }
    require SA_ROOT . 'config/version.php';
    require_once SA_ROOT . 'components/ReleasePackage.php';
    $api = isset($licenceApiUrl) ? (string) $licenceApiUrl : 'https://super-webmaster.com/api/super-arfooo.php';
    if (!ReleasePackage::allowedUrl($api)) {
        return;
    }
    $ch = curl_init($api . '?action=contact');
    curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_TIMEOUT => 5, CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_HTTPHEADER => array('X-Super-Webmaster-Key: ' . $cle),
        CURLOPT_POSTFIELDS => http_build_query(array('site' => rtrim((string) $site, '/'), 'version' => $currentVersion, 'evenement' => $evenement))));
    @curl_exec($ch);
}

/**
 * Familles des catégories de départ (database/taxonomy/categories.json), pour le choix de l'étape 5 :
 * clé => array('nom' => nom dans la langue de l'annuaire, 'n' => nombre de catégories, famille comprise)
 */
function sa_familles_depart($lang)
{
    require_once SA_ROOT . 'components/CategoryTaxonomy.php';
    $data = CategoryTaxonomy::load();
    $out = array();
    foreach ($data ? $data['families'] : array() as $f) {
        $n = 1;
        foreach ((array) (isset($f['children']) ? $f['children'] : array()) as $s) {
            $n += 1 + count(isset($s['children']) ? $s['children'] : array());
        }
        $out[(string) $f['key']] = array('nom' => ($lang === 'fr' || empty($f['en'])) ? (string) $f['fr'] : (string) $f['en'], 'n' => $n);
    }
    return $out;
}

/** Nombre écrit à la façon de la langue : 2 215 en français, 2,215 en anglais */
function sa_nombre($n, $lang)
{
    return number_format((int) $n, 0, '.', $lang === 'fr' ? "\u{202F}" : ',');
}

/** Message rangé en session pour l'écran suivant (affiché une fois) */
function sa_flash($cle, $valeur = null)
{
    if ($valeur !== null) {
        $_SESSION['sa_flash'][$cle] = $valeur;
        return null;
    }
    $v = isset($_SESSION['sa_flash'][$cle]) ? $_SESSION['sa_flash'][$cle] : null;
    unset($_SESSION['sa_flash'][$cle]);
    return $v;
}
