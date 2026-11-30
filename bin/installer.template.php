<?php
/**
 * Super Arfooo - Installateur en un seul fichier (install-super-arfooo.php)
 *
 * Déposez ce fichier à la racine de votre site (ou dans le dossier de l'annuaire), puis ouvrez-le dans votre navigateur.
 * Il vérifie l'hébergement, télécharge la dernière version de Super Arfooo, contrôle sa signature, met les fichiers en place,
 * puis ouvre l'assistant d'installation habituel, à l'étape 2 : la vérification de l'hébergement n'est pas refaite.
 * Il s'efface ensuite de lui-même. Il marche sous n'importe quel nom (install-super-arfooo.php, ou installer.php
 * pour les fichiers téléchargés avant la version 1.2.0) : les messages citent le nom réel du fichier.
 *
 * Écrit pour rester lisible par un vieux PHP : il doit pouvoir dire « votre PHP est trop ancien ».
 * Fabriqué par bin/build-release.php à partir de bin/installer.template.php (les marqueurs __...__ sont remplacés).
 * Présentation : la même que l'assistant install/ (install/stylecss/style.css, install/includes/header.php).
 */
define('SA_CHANNEL', '__CHANNEL__');
define('SA_PUBLIC_KEY', '__PUBLIC_KEY__');
// Adresse de l'API des licences, et clé de licence du compte qui a téléchargé ce fichier : Super Webmaster l'écrit ici au
// moment du téléchargement. Dans l'installateur d'origine l'emplacement est vide, et la clé est demandée.
define('SA_API', '__API__');
define('SA_LICENCE_KEY', '__LICENCE_KEY__');
define('SA_DIR', str_replace('\\', '/', __DIR__) . '/');
define('SA_CODE_FILE', SA_DIR . 'installer-code.php');
define('SA_FILE_NAME', 'install-super-arfooo.php'); // nom du fichier proposé au téléchargement
define('SA_URL_PAGE', 'https://super-webmaster.com/super-arfooo.php#installer');
define('SA_URL_FORUM', 'https://forum.super-webmaster.com/');
define('SA_URL_SW', 'https://super-webmaster.com');
define('SA_URL_GITHUB', 'https://github.com/pierrebillard/super-arfooo');

// Modèle non fabriqué (dossier bin/ du dépôt) : ne fait rien
if (strpos(SA_CHANNEL, '__') === 0) {
    http_response_code(404);
    exit;
}

/*__RELEASE_PACKAGE__*/

session_start();
@set_time_limit(300);
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex');

$en = !preg_match('/^fr/i', isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : 'fr');
$self = basename(__FILE__);
$T = $en ? array(
    'lang' => 'en',
    'title' => 'Install Super Arfooo',
    'welcome' => 'It takes about 5 minutes. Keep your database access details at hand (its name, the user and the password): your host gives them in its customer area.',
    'help' => 'Need help?', 'forum' => 'Directory owners forum',
    'steps_label' => 'Installation steps', 'step_of' => 'Step %d of %d',
    'steps' => array('Checks', 'Settings', 'Database', 'Setup', 'Administrator', 'Done'),
    'footer_by' => '%s by Pierre Billard', 'footer_free' => 'free and open source, licensed under',
    'already' => 'A directory is already installed in this folder (config/db.php exists). Delete %s from your hosting.',
    'code_title' => 'First, prove that this website is yours',
    'code_intro' => 'A 6-digit code has just been written in the file installer-code.php, next to %s. Open that file with your hosting file manager (or your FTP software), then type the code here.',
    'code_label' => 'Code', 'code_button' => 'Continue', 'code_wrong' => 'Wrong code. Check the file installer-code.php again.',
    'code_reset' => 'Too many tries: a new code has been written in installer-code.php.',
    'checks' => 'Checking your hosting', 'php' => 'PHP version', 'ext' => 'PHP extension', 'gd' => 'PHP extension gd with WebP',
    'download' => 'Downloads allowed', 'writable' => 'Folder writable',
    'nonempty' => 'This folder already contains files. Super Arfooo files with the same name will be replaced; your other files are left alone.',
    'ok' => 'OK', 'missing' => 'missing',
    'blocked' => 'Something blocks the quick install. Your host can usually fix it; otherwise use the classic method: download the full zip from super-webmaster.com and send it by FTP.',
    'channel' => 'The download server cannot be reached right now. Try again in a few minutes, or use the classic method (full zip sent by FTP).',
    'badsig' => 'The package signature is not valid: installation stopped for safety. Download %s again from super-webmaster.com.',
    'ready' => 'Ready to install Super Arfooo %s in this folder:', 'install' => 'Install Super Arfooo',
    'working' => 'Downloading and unpacking, please wait (up to a minute)...',
    'failed' => 'The installation stopped:', 'retry' => 'Try again',
    'key_title' => 'Your licence key',
    'key_intro' => 'Super Arfooo is downloaded with a licence key. It is free, and it brings the updates, the PageRank of the listings and a place in the list of Super Arfooo directories. Create it in your Super Webmaster account, then paste it here.',
    'key_link' => 'Create my free licence key', 'key_label' => 'Licence key', 'key_button' => 'Continue',
    'key_unknown' => 'Super Webmaster does not know this key, or it has been revoked. Check it in your account.',
    'key_offline' => 'Super Webmaster could not check this key right now. Try again in a few minutes.',
    'licence' => 'Super Webmaster refused the licence key. Check it in your account, then download %s again.',
    'done' => 'Files in place. Opening the installation wizard...', 'continue' => 'Continue to the installation wizard',
    'htaccess' => 'Your .htaccess file was kept: the Super Arfooo rules were added after yours. A copy of your file is in %s.',
) : array(
    'lang' => 'fr',
    'title' => 'Installer Super Arfooo',
    'welcome' => 'Il y en a pour 5 minutes environ. Gardez sous la main les accès à votre base de données (son nom, l\'utilisateur et le mot de passe) : votre hébergeur les donne dans son espace client.',
    'help' => 'Besoin d\'aide ?', 'forum' => 'Forum des annuairistes',
    'steps_label' => 'Étapes de l\'installation', 'step_of' => 'Étape %d sur %d',
    'steps' => array('Vérification', 'Réglages', 'Base de données', 'Création', 'Administrateur', 'Terminé'),
    'footer_by' => '%s par Pierre Billard', 'footer_free' => 'gratuit et open source, sous licence',
    'already' => 'Un annuaire est déjà installé dans ce dossier (config/db.php existe). Supprimez %s de votre hébergement.',
    'code_title' => 'D\'abord, prouvez que ce site est le vôtre',
    'code_intro' => 'Un code à 6 chiffres vient d\'être écrit dans le fichier installer-code.php, à côté de %s. Ouvrez ce fichier avec le gestionnaire de fichiers de votre hébergeur (ou votre logiciel FTP), puis tapez le code ici.',
    'code_label' => 'Code', 'code_button' => 'Continuer', 'code_wrong' => 'Code incorrect. Regardez à nouveau le fichier installer-code.php.',
    'code_reset' => 'Trop d\'essais : un nouveau code a été écrit dans installer-code.php.',
    'checks' => 'Vérification de votre hébergement', 'php' => 'Version de PHP', 'ext' => 'Extension PHP', 'gd' => 'Extension PHP gd avec le format WebP',
    'download' => 'Téléchargements autorisés', 'writable' => 'Dossier accessible en écriture',
    'nonempty' => 'Ce dossier contient déjà des fichiers. Ceux de Super Arfooo qui portent le même nom seront remplacés ; vos autres fichiers ne sont pas touchés.',
    'ok' => 'OK', 'missing' => 'manquant',
    'blocked' => 'Un point bloque l\'installation rapide. Votre hébergeur peut en général le régler ; sinon, prenez la méthode classique : le zip complet sur super-webmaster.com, envoyé par FTP.',
    'channel' => 'Le serveur de téléchargement ne répond pas pour l\'instant. Réessayez dans quelques minutes, ou prenez la méthode classique (zip complet envoyé par FTP).',
    'badsig' => 'La signature du paquet n\'est pas valide : installation arrêtée par sécurité. Téléchargez à nouveau %s sur super-webmaster.com.',
    'ready' => 'Prêt à installer Super Arfooo %s dans ce dossier :', 'install' => 'Installer Super Arfooo',
    'working' => 'Téléchargement et décompression, patientez (jusqu\'à une minute)...',
    'failed' => 'L\'installation s\'est arrêtée :', 'retry' => 'Réessayer',
    'key_title' => 'Votre clé de licence',
    'key_intro' => 'Super Arfooo se télécharge avec une clé de licence. Elle est gratuite, et elle apporte les mises à jour, le PageRank des fiches et une place dans la liste des annuaires Super Arfooo. Créez-la dans votre compte Super Webmaster, puis collez-la ici.',
    'key_link' => 'Créer ma clé de licence gratuite', 'key_label' => 'Clé de licence', 'key_button' => 'Continuer',
    'key_unknown' => 'Super Webmaster ne connaît pas cette clé, ou elle a été révoquée. Vérifiez-la dans votre compte.',
    'key_offline' => 'Super Webmaster n\'a pas pu vérifier cette clé pour l\'instant. Réessayez dans quelques minutes.',
    'licence' => 'Super Webmaster a refusé la clé de licence. Vérifiez-la dans votre compte, puis téléchargez à nouveau %s.',
    'done' => 'Fichiers en place. Ouverture de l\'assistant d\'installation...', 'continue' => 'Continuer vers l\'assistant d\'installation',
    'htaccess' => 'Votre fichier .htaccess a été gardé : les règles de Super Arfooo ont été ajoutées à la suite des vôtres. Une copie de votre fichier est dans %s.',
);
$saVersion = ''; // connue une fois le fichier de version lu
function sa_h($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
/** Rosace aux cinq pétales, le logo de Super Arfooo (même dessin que install/includes/commun.php) */
function sa_logo($attrs) {
    return '<svg ' . $attrs . ' viewBox="0 0 40 40"><g transform="translate(20 20)"><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/>'
        . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/>'
        . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/>'
        . '<circle r="4.2" fill="#1c1917"/></g></svg>';
}
/** Icône d'état dessinée : ok, ko */
function sa_ico($ok) {
    return '<svg class="ico ' . ($ok ? 'ico-ok' : 'ico-ko') . '" viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="9"/>'
        . ($ok ? '<path d="M5 10.5l3.2 3.2L15 7"/>' : '<path d="M6.5 6.5l7 7M13.5 6.5l-7 7"/>') . '</svg>';
}
function sa_page($T, $body) {
    global $saVersion;
    $name = 'Super Arfooo' . ($saVersion !== '' ? ' ' . $saVersion : '');
    $steps = '';
    foreach ($T['steps'] as $i => $label) {
        $steps .= '<li' . ($i === 0 ? ' class="cur" aria-current="step"' : '') . '><span class="n">' . ($i + 1) . '</span><span class="l">' . sa_h($label) . '</span></li>';
    }
    echo '<!doctype html><html lang="' . $T['lang'] . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><meta name="color-scheme" content="light">'
        . '<title>' . sa_h($T['title']) . '</title>'
        . '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,' . sa_h(rawurlencode(sa_logo('xmlns="http://www.w3.org/2000/svg"'))) . '">'
        // Toujours en clair, aux couleurs des pétales : mêmes valeurs que install/stylecss/style.css
        . '<style>'
        . ':root{--red:#e23b2e;--orange:#f28c28;--green:#3aa655;--blue:#2f6fdf;--violet:#8e44c9;--ink:#1c1917;--ink2:#44403c;--ink3:#6b645c;--paper:#fff;--paper2:#f6f5f2;--line:#e4e1db;--line2:#d3cec6;'
        . '--accent:#2f6fdf;--accent2:#2458bd;--soft:#e9f0fc;--ok:#22783a;--oksoft:#e9f6ed;--okline:#bfe3c9;--ko:#b8281d;--kosoft:#fdecea;--koline:#f4c2bd;color-scheme:light}'
        . '*,*::before,*::after{box-sizing:border-box}'
        . 'body{margin:0;background:var(--paper2);color:var(--ink);font:16px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}'
        . 'a{color:var(--accent2);text-underline-offset:3px}:focus-visible{outline:3px solid var(--accent);outline-offset:2px;border-radius:4px}'
        . '.bar{background:var(--paper);position:relative}.bar::after{content:"";position:absolute;left:0;right:0;bottom:0;height:4px;background:linear-gradient(90deg,var(--red) 0 20%,var(--orange) 20% 40%,var(--green) 40% 60%,var(--blue) 60% 80%,var(--violet) 80% 100%)}'
        . '.bar>div{max-width:820px;margin:0 auto;padding:0 16px 4px;height:66px;display:flex;align-items:center;justify-content:space-between;gap:16px}'
        . '.brand{display:inline-flex;align-items:center;gap:10px;color:var(--ink);text-decoration:none;font-weight:800;font-size:1.08rem;white-space:nowrap}.brand:hover span{text-decoration:underline}.brand svg{width:32px;height:32px;flex:none}'
        . '.ver{font-size:.75rem;font-weight:600;color:var(--ink3);border:1px solid var(--line2);border-radius:999px;padding:1px 9px}'
        . '.help{margin:0;font-size:.9rem;color:var(--ink3);white-space:nowrap}.help a{font-weight:650;text-decoration:none}.help a:hover{text-decoration:underline}'
        . 'main{max-width:820px;margin:0 auto;padding:28px 16px 40px}'
        . '.steps{list-style:none;margin:0 0 18px;padding:0;display:grid;grid-template-columns:repeat(6,minmax(0,1fr))}'
        . '.steps li{position:relative;display:flex;flex-direction:column;align-items:center;gap:6px;text-align:center;min-width:0}'
        . '.steps li+li::before{content:"";position:absolute;top:14px;right:50%;width:100%;height:2px;background:var(--line2)}'
        . '.steps .n{position:relative;z-index:1;width:30px;height:30px;display:grid;place-items:center;border-radius:50%;border:1px solid var(--line2);background:var(--paper);color:var(--ink3);font-size:.85rem;font-weight:700}'
        . '.steps .cur .n{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:0 0 0 4px var(--soft)}'
        . '.steps .l{font-size:.78rem;color:var(--ink3);line-height:1.3;overflow-wrap:anywhere}.steps .cur .l{color:var(--ink);font-weight:700}.mstep{display:none;margin:0 0 10px;font-size:.85rem;color:var(--ink3);text-align:center}'
        . '.card{background:var(--paper);border:1px solid var(--line);border-radius:14px;padding:34px 36px 30px}'
        . 'h1{margin:0 0 10px;font-size:1.85rem;line-height:1.2;font-weight:800;letter-spacing:-.02em}h2{margin:30px 0 10px;font-size:1.1rem;font-weight:750}'
        . '.lead{margin:0 0 8px;color:var(--ink2);max-width:64ch}p{color:var(--ink2)}'
        . '.checks{list-style:none;margin:0;padding:0;border:1px solid var(--line);border-radius:10px}.checks li{display:flex;align-items:center;gap:12px;padding:10px 14px}.checks li+li{border-top:1px solid var(--line)}'
        . '.checks .lab{flex:1;min-width:0}.checks .st{font-size:.85rem;font-weight:650;white-space:nowrap}.checks .is-ok .st{color:var(--ok)}.checks .is-ko .st{color:var(--ko)}'
        . '.ico{width:20px;height:20px;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.ico path{stroke-width:2.2}.ico-ok{color:var(--green)}.ico-ko{color:var(--red)}'
        . '.msg{margin:18px 0 0;padding:12px 15px;border:1px solid var(--line);border-radius:10px;background:var(--paper2);color:var(--ink)}.msg.ok{background:var(--oksoft);border-color:var(--okline)}.msg.ko{background:var(--kosoft);border-color:var(--koline)}'
        . 'label{font-weight:650;font-size:.95rem}input[type=text]{font:inherit;font-weight:400;margin-top:7px;height:46px;padding:0 13px;border:1px solid var(--line2);border-radius:10px;background:var(--paper);color:var(--ink)}'
        . 'input[type=text]:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--soft)}input.code{font-size:1.4rem;letter-spacing:.3em;width:9em}'
        . 'button,.btn{font:inherit;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;min-height:46px;padding:0 22px;border:1px solid var(--accent);border-radius:10px;background:var(--accent);color:#fff;text-decoration:none}'
        . 'button:hover,.btn:hover{background:var(--accent2);border-color:var(--accent2);color:#fff}button:disabled{opacity:.75;cursor:progress}'
        . 'code{font-family:ui-monospace,Consolas,monospace;font-size:.9em;word-break:break-all}'
        . 'footer{margin:22px 4px 0;font-size:.8rem;color:var(--ink3);text-align:center;line-height:1.7}footer p{margin:0;color:var(--ink3)}footer a{color:var(--ink2);white-space:nowrap}'
        . '@media (max-width:640px){main{padding-top:18px}.card{padding:24px 18px 22px;border-radius:10px}h1{font-size:1.5rem}.steps .l,.ver,.ask{display:none}.mstep{display:block}button,.btn{width:100%;justify-content:center}}'
        . '</style></head><body>'
        . '<header class="bar"><div><a class="brand" href="' . SA_URL_PAGE . '" target="_blank" rel="noopener">' . sa_logo('aria-hidden="true" focusable="false"') . '<span>Super Arfooo</span>'
        . ($saVersion !== '' ? '<span class="ver">' . sa_h($saVersion) . '</span>' : '') . '</a>'
        . '<p class="help"><span class="ask">' . sa_h($T['help']) . '</span> <a href="' . SA_URL_FORUM . '" target="_blank" rel="noopener">' . sa_h($T['forum']) . '</a></p></div></header>'
        . '<main><ol class="steps" aria-label="' . sa_h($T['steps_label']) . '">' . $steps . '</ol>'
        . '<p class="mstep">' . sa_h(sprintf($T['step_of'], 1, count($T['steps'])) . ' : ' . $T['steps'][0]) . '</p>'
        . '<div class="card"><h1>' . sa_h($T['title']) . '</h1>' . $body . '</div>'
        . '<footer><p>' . sa_h(sprintf($T['footer_by'], $name)) . ' · <a href="' . SA_URL_SW . '" target="_blank" rel="noopener">Super Webmaster</a> · '
        . sa_h($T['footer_free']) . ' <a href="https://creativecommons.org/licenses/by/4.0/' . ($T['lang'] === 'fr' ? 'deed.fr' : '') . '" target="_blank" rel="noopener license">Creative Commons BY 4.0</a>'
        . ' · <a href="' . SA_URL_FORUM . '" target="_blank" rel="noopener">' . sa_h($T['forum']) . '</a> · <a href="' . SA_URL_GITHUB . '" target="_blank" rel="noopener">GitHub</a></p></footer>'
        . '</main></body></html>';
    exit;
}
function sa_new_code() {
    $code = (string) random_int(100000, 999999);
    @file_put_contents(SA_CODE_FILE, "<?php exit; ?>\nCode : " . $code . "\n");
    $_SESSION['sa_tries'] = 0;
    return $code;
}
function sa_read_code() {
    $c = @file_get_contents(SA_CODE_FILE);
    return ($c !== false && preg_match('/Code : (\d{6})/', $c, $m)) ? $m[1] : '';
}

// Déjà installé : on s'arrête
if (is_file(SA_DIR . 'config/db.php')) {
    sa_page($T, '<p class="msg">' . sa_h(sprintf($T['already'], $self)) . '</p>');
}

// 1. Code de propriété
if (empty($_SESSION['sa_owner'])) {
    $code = sa_read_code();
    if ($code === '') {
        $code = sa_new_code();
    }
    $error = '';
    if (isset($_POST['code'])) {
        if (hash_equals($code, preg_replace('/\D/', '', (string) $_POST['code']))) {
            $_SESSION['sa_owner'] = 1;
            header('Location: ' . $self);
            exit;
        }
        $_SESSION['sa_tries'] = (isset($_SESSION['sa_tries']) ? $_SESSION['sa_tries'] : 0) + 1;
        $error = $T['code_wrong'];
        if ($_SESSION['sa_tries'] >= 5) {
            sa_new_code();
            $error = $T['code_reset'];
        }
    }
    sa_page($T, '<p class="lead">' . sa_h($T['welcome']) . '</p>'
        . '<h2>' . sa_h($T['code_title']) . '</h2><p>' . sa_h(sprintf($T['code_intro'], $self)) . '</p>' . ($error ? '<p class="msg ko">' . sa_h($error) . '</p>' : '')
        . '<form method="post"><p><label>' . sa_h($T['code_label']) . '<br><input class="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus></label></p>'
        . '<button type="submit">' . sa_h($T['code_button']) . '</button></form>');
}

// 2. Vérifications : tout ce que l'assistant demande, pour qu'il n'ait pas à les refaire (il passe directement à l'étape 2)
$checks = array();
$checks[] = array($T['php'] . ' ' . PHP_VERSION . ' (8.2+)', version_compare(PHP_VERSION, '8.2', '>='));
foreach (array('mysqli', 'mbstring', 'curl', 'zip', 'sodium', 'json') as $ext) {
    $checks[] = array($T['ext'] . ' ' . $ext, extension_loaded($ext));
}
$gdInfo = function_exists('gd_info') ? gd_info() : array();
$checks[] = array($T['gd'], extension_loaded('gd') && !empty($gdInfo['WebP Support']));
$checks[] = array($T['download'], ReleasePackage::canDownload());
$checks[] = array($T['writable'], is_writable(SA_DIR));
$allOk = true;
$list = '';
foreach ($checks as $c) {
    $allOk = $allOk && $c[1];
    $list .= '<li class="' . ($c[1] ? 'is-ok' : 'is-ko') . '">' . sa_ico($c[1]) . '<span class="lab">' . sa_h($c[0]) . '</span><span class="st">'
        . sa_h($c[1] ? $T['ok'] : $T['missing']) . '</span></li>';
}
$body = '<h2>' . sa_h($T['checks']) . '</h2><ul class="checks">' . $list . '</ul>';
if (!$allOk) {
    sa_page($T, $body . '<p class="msg">' . sa_h($T['blocked']) . '</p>');
}
$m = ReleasePackage::fetchManifest(SA_CHANNEL);
if (!is_array($m)) {
    sa_page($T, $body . '<p class="msg">' . sa_h($T['channel']) . '</p>');
}
if (ReleasePackage::verifySignature($m, SA_PUBLIC_KEY) !== true) {
    sa_page($T, $body . '<p class="msg ko">' . sa_h(sprintf($T['badsig'], SA_FILE_NAME)) . '</p>');
}
$saVersion = (string) $m['version'];
if (!empty($m['minPhp']) && version_compare(PHP_VERSION, $m['minPhp'], '<')) {
    sa_page($T, $body . '<p class="msg">' . sa_h($T['blocked']) . '</p>');
}

// 2 bis. Clé de licence : celle du compte, écrite dans ce fichier, sinon celle que la personne colle ici
function sa_key_ok($k) {
    return (bool) preg_match('/^[A-Za-z0-9_-]{32,128}$/', (string) $k);
}
/** La clé est-elle connue de Super Webmaster ? true, false, ou null quand il ne répond pas */
function sa_key_known($key) {
    $ch = curl_init(SA_API . '?action=verifie');
    curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_HTTPHEADER => array('X-Super-Webmaster-Key: ' . $key), CURLOPT_USERAGENT => 'SuperArfooo-installateur/1.0'));
    $r = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    return $r === false ? null : ($code === 200 ? true : ($code === 401 ? false : null));
}
if (empty($_SESSION['sa_key'])) {
    $key = sa_key_ok(SA_LICENCE_KEY) ? SA_LICENCE_KEY : '';
    $keyError = '';
    if (isset($_POST['licence'])) {
        $key = trim((string) $_POST['licence']);
        if (strncasecmp($key, 'SA-', 3) === 0) {
            $key = strtoupper($key);
        }
        if (!sa_key_ok($key)) {
            $keyError = $T['key_unknown'];
            $key = '';
        }
    }
    if ($key !== '') {
        $known = sa_key_known($key);
        if ($known === true) {
            $_SESSION['sa_key'] = $key;
        } else {
            $keyError = $known === false ? $T['key_unknown'] : $T['key_offline'];
        }
    }
    if (empty($_SESSION['sa_key'])) {
        sa_page($T, $body . '<h2>' . sa_h($T['key_title']) . '</h2><p>' . sa_h($T['key_intro']) . ' <a href="https://super-webmaster.com/annuaire/super-arfooo.php" target="_blank" rel="noopener">' . sa_h($T['key_link']) . '</a></p>'
            . ($keyError ? '<p class="msg ko">' . sa_h($keyError) . '</p>' : '')
            . '<form method="post"><p><label>' . sa_h($T['key_label']) . '<br><input type="text" name="licence" maxlength="128" autocomplete="off" spellcheck="false" style="width:100%"></label></p>'
            . '<button type="submit">' . sa_h($T['key_button']) . '</button></form>');
    }
}
$licenceKey = (string) $_SESSION['sa_key'];

// 3. Installation
if (isset($_POST['install'])) {
    $zipPath = SA_DIR . 'super-arfooo-telechargement.zip';
    // La clé part avec la demande du paquet, seulement si le paquet est chez Super Webmaster (même hôte que l'API)
    $sameHost = strtolower((string) parse_url($m['zip'], PHP_URL_HOST)) === strtolower((string) parse_url(SA_API, PHP_URL_HOST));
    $dl = ReleasePackage::download($m, $zipPath, $sameHost ? array('X-Super-Webmaster-Key: ' . $licenceKey) : array());
    if ($dl === 'licence' || $dl === 'licenceused') {
        unset($_SESSION['sa_key']);
        sa_page($T, '<p class="msg ko">' . sa_h(sprintf($T['licence'], SA_FILE_NAME)) . '</p><p><a class="btn" href="' . sa_h($self) . '">' . sa_h($T['retry']) . '</a></p>');
    }
    if ($dl !== true) {
        sa_page($T, '<p class="msg ko">' . sa_h($T['failed']) . ' ' . sa_h($dl) . '</p><p><a class="btn" href="' . sa_h($self) . '">' . sa_h($T['retry']) . '</a></p>');
    }
    // Un .htaccess déjà présent porte souvent des réglages à garder (redirections, version de PHP de l'hébergeur) :
    // il n'est pas écrasé, les règles de Super Arfooo viennent à la suite, et une copie de l'ancien est gardée
    $oldHtaccess = is_file(SA_DIR . '.htaccess') ? (string) @file_get_contents(SA_DIR . '.htaccess') : '';
    $files = ReleasePackage::extract($zipPath, SA_DIR, false);
    @unlink($zipPath);
    if (!is_array($files)) {
        sa_page($T, '<p class="msg ko">' . sa_h($T['failed']) . ' ' . sa_h($files) . '</p><p><a class="btn" href="' . sa_h($self) . '">' . sa_h($T['retry']) . '</a></p>');
    }
    $kept = '';
    $newHtaccess = (string) @file_get_contents(SA_DIR . '.htaccess');
    if (trim($oldHtaccess) !== '' && $newHtaccess !== '' && trim($oldHtaccess) !== trim($newHtaccess)) {
        $kept = '.htaccess.avant-super-arfooo';
        if (is_file(SA_DIR . $kept)) {
            $kept .= '-' . date('Ymd-His');
        }
        if (@file_put_contents(SA_DIR . $kept, $oldHtaccess) !== false) {
            @file_put_contents(SA_DIR . '.htaccess', rtrim($oldHtaccess) . "\n\n# ----- Super Arfooo -----\n" . $newHtaccess);
        } else {
            // Copie impossible : l'ancien fichier est remis tel quel, plutôt que perdu
            @file_put_contents(SA_DIR . '.htaccess', $oldHtaccess);
            $kept = '';
        }
    }
    // La clé de licence attend l'assistant, qui la pré-remplit (install/licence-key.php, supprimé avec le dossier install/)
    @file_put_contents(SA_DIR . 'install/licence-key.php', '<?php return ' . var_export($licenceKey, true) . ';' . "\n");
    // Ménage : le code et l'installateur lui-même
    @unlink(SA_CODE_FILE);
    unset($_SESSION['sa_owner'], $_SESSION['sa_key']);
    @unlink(__FILE__);
    // L'assistant reprend à l'étape 2 (langue et adresses) : l'hébergement vient d'être vérifié ici
    $next = 'install/index.php?depuis=installeur&lang=' . $T['lang'];
    sa_page($T, '<p class="msg ok">' . sa_h($T['done']) . '</p>'
        . ($kept !== '' ? '<p class="msg">' . sa_h(sprintf($T['htaccess'], $kept)) . '</p>' : '')
        . '<p><a class="btn" href="' . sa_h($next) . '">' . sa_h($T['continue']) . '</a></p>'
        // Avec la note sur le .htaccess, pas de passage automatique : le temps de la lire
        . ($kept !== '' ? '' : '<script>setTimeout(function(){location.href=' . json_encode($next) . '},1500)</script>'));
}

$others = array_diff(scandir(SA_DIR), array('.', '..', $self, basename(SA_CODE_FILE), '.htaccess', 'index.html', 'cgi-bin', '.well-known'));
sa_page($T, $body . '<p>' . sa_h(sprintf($T['ready'], $m['version'])) . '<br><code>' . sa_h(SA_DIR) . '</code></p>'
    . ($others ? '<p class="msg">' . sa_h($T['nonempty']) . '</p>' : '')
    . '<form method="post" onsubmit="this.querySelector(\'button\').disabled=true;this.querySelector(\'button\').textContent=' . sa_h(json_encode($T['working'])) . '">'
    . '<input type="hidden" name="install" value="1"><button type="submit">' . sa_h($T['install']) . '</button></form>');
