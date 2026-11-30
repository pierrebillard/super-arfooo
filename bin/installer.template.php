<?php
/**
 * Super Arfooo - Installateur en un seul fichier
 *
 * Déposez ce fichier à la racine de votre site (ou dans le dossier de l'annuaire), puis ouvrez-le dans votre navigateur.
 * Il vérifie l'hébergement, télécharge la dernière version de Super Arfooo, contrôle sa signature, met les fichiers en place,
 * puis ouvre l'assistant d'installation habituel. Il s'efface ensuite de lui-même.
 *
 * Écrit pour rester lisible par un vieux PHP : il doit pouvoir dire « votre PHP est trop ancien ».
 * Fabriqué par bin/build-release.php à partir de bin/installer.template.php (les marqueurs __...__ sont remplacés).
 */
define('SA_CHANNEL', '__CHANNEL__');
define('SA_PUBLIC_KEY', '__PUBLIC_KEY__');
// Adresse de l'API des licences, et clé de licence du compte qui a téléchargé ce fichier : Super Webmaster l'écrit ici au
// moment du téléchargement. Dans l'installateur d'origine l'emplacement est vide, et la clé est demandée.
define('SA_API', '__API__');
define('SA_LICENCE_KEY', '__LICENCE_KEY__');
define('SA_DIR', str_replace('\\', '/', __DIR__) . '/');
define('SA_CODE_FILE', SA_DIR . 'installer-code.php');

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
$T = $en ? array(
    'title' => 'Install Super Arfooo',
    'already' => 'A directory is already installed in this folder (config/db.php exists). Delete installer.php from your hosting.',
    'code_intro' => 'First, prove that this website is yours. A 6-digit code has just been written in the file installer-code.php, next to installer.php. Open that file with your hosting file manager (or your FTP software), then type the code here.',
    'code_label' => 'Code', 'code_button' => 'Continue', 'code_wrong' => 'Wrong code. Check the file installer-code.php again.',
    'code_reset' => 'Too many tries: a new code has been written in installer-code.php.',
    'checks' => 'Checking your hosting', 'php' => 'PHP version', 'ext' => 'PHP extension', 'download' => 'Downloads allowed',
    'writable' => 'Folder writable', 'nonempty' => 'This folder already contains files. Super Arfooo files with the same name will be replaced; your other files are left alone.',
    'ok' => 'OK', 'missing' => 'missing', 'blocked' => 'Something blocks the quick install. Your host can usually fix it; otherwise use the classic method: download the full zip from super-webmaster.com and send it by FTP.',
    'channel' => 'The download server cannot be reached right now. Try again in a few minutes, or use the classic method (full zip sent by FTP).',
    'badsig' => 'The package signature is not valid: installation stopped for safety. Download installer.php again from super-webmaster.com.',
    'ready' => 'Ready to install Super Arfooo %s in this folder:', 'install' => 'Install Super Arfooo',
    'working' => 'Downloading and unpacking, please wait (up to a minute)...',
    'failed' => 'The installation stopped:', 'retry' => 'Try again',
    'key_title' => 'Your licence key',
    'key_intro' => 'Super Arfooo is downloaded with a licence key. It is free, and it brings the updates, the PageRank of the listings and a place in the list of Super Arfooo directories. Create it in your Super Webmaster account, then paste it here.',
    'key_link' => 'Create my free licence key', 'key_label' => 'Licence key', 'key_button' => 'Continue',
    'key_unknown' => 'Super Webmaster does not know this key, or it has been revoked. Check it in your account.',
    'key_offline' => 'Super Webmaster could not check this key right now. Try again in a few minutes.',
    'licence' => 'Super Webmaster refused the licence key. Check it in your account, then download installer.php again.',
    'done' => 'Files in place. Opening the installation wizard...', 'continue' => 'Continue to the installation wizard',
    'htaccess' => 'Your .htaccess file was kept: the Super Arfooo rules were added after yours. A copy of your file is in %s.',
) : array(
    'title' => 'Installer Super Arfooo',
    'already' => 'Un annuaire est déjà installé dans ce dossier (config/db.php existe). Supprimez installer.php de votre hébergement.',
    'code_intro' => 'D\'abord, prouvez que ce site est le vôtre. Un code à 6 chiffres vient d\'être écrit dans le fichier installer-code.php, à côté d\'installer.php. Ouvrez ce fichier avec le gestionnaire de fichiers de votre hébergeur (ou votre logiciel FTP), puis tapez le code ici.',
    'code_label' => 'Code', 'code_button' => 'Continuer', 'code_wrong' => 'Code incorrect. Regardez à nouveau le fichier installer-code.php.',
    'code_reset' => 'Trop d\'essais : un nouveau code a été écrit dans installer-code.php.',
    'checks' => 'Vérification de votre hébergement', 'php' => 'Version de PHP', 'ext' => 'Extension PHP', 'download' => 'Téléchargements autorisés',
    'writable' => 'Dossier accessible en écriture', 'nonempty' => 'Ce dossier contient déjà des fichiers. Ceux de Super Arfooo qui portent le même nom seront remplacés ; vos autres fichiers ne sont pas touchés.',
    'ok' => 'OK', 'missing' => 'manquant', 'blocked' => 'Un point bloque l\'installation rapide. Votre hébergeur peut en général le régler ; sinon, prenez la méthode classique : le zip complet sur super-webmaster.com, envoyé par FTP.',
    'channel' => 'Le serveur de téléchargement ne répond pas pour l\'instant. Réessayez dans quelques minutes, ou prenez la méthode classique (zip complet envoyé par FTP).',
    'badsig' => 'La signature du paquet n\'est pas valide : installation arrêtée par sécurité. Téléchargez à nouveau installer.php sur super-webmaster.com.',
    'ready' => 'Prêt à installer Super Arfooo %s dans ce dossier :', 'install' => 'Installer Super Arfooo',
    'working' => 'Téléchargement et décompression, patientez (jusqu\'à une minute)...',
    'failed' => 'L\'installation s\'est arrêtée :', 'retry' => 'Réessayer',
    'key_title' => 'Votre clé de licence',
    'key_intro' => 'Super Arfooo se télécharge avec une clé de licence. Elle est gratuite, et elle apporte les mises à jour, le PageRank des fiches et une place dans la liste des annuaires Super Arfooo. Créez-la dans votre compte Super Webmaster, puis collez-la ici.',
    'key_link' => 'Créer ma clé de licence gratuite', 'key_label' => 'Clé de licence', 'key_button' => 'Continuer',
    'key_unknown' => 'Super Webmaster ne connaît pas cette clé, ou elle a été révoquée. Vérifiez-la dans votre compte.',
    'key_offline' => 'Super Webmaster n\'a pas pu vérifier cette clé pour l\'instant. Réessayez dans quelques minutes.',
    'licence' => 'Super Webmaster a refusé la clé de licence. Vérifiez-la dans votre compte, puis téléchargez à nouveau installer.php.',
    'done' => 'Fichiers en place. Ouverture de l\'assistant d\'installation...', 'continue' => 'Continuer vers l\'assistant d\'installation',
    'htaccess' => 'Votre fichier .htaccess a été gardé : les règles de Super Arfooo ont été ajoutées à la suite des vôtres. Une copie de votre fichier est dans %s.',
);
function sa_h($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function sa_page($T, $body) {
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">'
        . '<title>' . sa_h($T['title']) . '</title><style>'
        . ':root{--ink:#1c1917;--ink2:#57534e;--paper:#fff;--paper2:#f7f5f2;--line:#e7e2db;--accent:#cf3e1c;--ok:#16803c;--ko:#b42318}'
        . '@media (prefers-color-scheme:dark){:root{--ink:#f2eee9;--ink2:#cfc8bf;--paper:#171513;--paper2:#1f1c19;--line:#322d28;--accent:#e2552f}}'
        . 'body{margin:0;background:var(--paper2);color:var(--ink);font:16px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}'
        . 'main{max-width:640px;margin:40px auto;padding:28px;background:var(--paper);border:1px solid var(--line);border-radius:14px}'
        . '@media (max-width:700px){main{margin:16px;padding:20px}}h1{font-size:1.5rem;margin:0 0 18px}p{color:var(--ink2)}'
        . 'ul{list-style:none;padding:0}li{display:flex;justify-content:space-between;gap:12px;padding:7px 0;border-bottom:1px solid var(--line)}'
        . '.ok{color:var(--ok);font-weight:600}.ko{color:var(--ko);font-weight:600}.msg{padding:12px 14px;border-radius:10px;background:var(--paper2);border:1px solid var(--line)}'
        . 'input[type=text]{font:inherit;font-size:1.4rem;letter-spacing:.3em;width:9em;padding:8px 12px;border:1px solid var(--line);border-radius:10px;background:var(--paper);color:var(--ink)}'
        . 'button,.btn{font:inherit;font-weight:600;cursor:pointer;display:inline-block;padding:11px 20px;border:0;border-radius:10px;background:var(--accent);color:#fff;text-decoration:none}'
        . 'code{word-break:break-all}'
        . '.bar{background:#1c1917;color:#f2eee9}.bar div{max-width:640px;margin:0 auto;padding:0 16px;height:60px;display:flex;align-items:center;gap:10px;font-weight:800}.bar svg{width:30px;height:30px}'
        . '@media (max-width:700px){main{margin-top:16px}}</style></head><body>'
        // Même bandeau que l'assistant install/ et l'administration (rosace aux cinq pétales)
        . '<header class="bar"><div><svg viewBox="0 0 40 40" aria-hidden="true"><g transform="translate(20 20)"><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/><circle r="4.2" fill="#1c1917"/></g></svg>Super Arfooo</div></header>'
        . '<main><h1>' . sa_h($T['title']) . '</h1>' . $body . '</main></body></html>';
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
    sa_page($T, '<p class="msg">' . sa_h($T['already']) . '</p>');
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
            header('Location: ' . basename(__FILE__));
            exit;
        }
        $_SESSION['sa_tries'] = (isset($_SESSION['sa_tries']) ? $_SESSION['sa_tries'] : 0) + 1;
        $error = $T['code_wrong'];
        if ($_SESSION['sa_tries'] >= 5) {
            sa_new_code();
            $error = $T['code_reset'];
        }
    }
    sa_page($T, '<p>' . sa_h($T['code_intro']) . '</p>' . ($error ? '<p class="msg ko">' . sa_h($error) . '</p>' : '')
        . '<form method="post"><p><label>' . sa_h($T['code_label']) . '<br><input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus></label></p>'
        . '<button type="submit">' . sa_h($T['code_button']) . '</button></form>');
}

// 2. Vérifications
$checks = array();
$checks[] = array($T['php'] . ' ' . PHP_VERSION . ' (8.2+)', version_compare(PHP_VERSION, '8.2', '>='));
foreach (array('mysqli', 'mbstring', 'curl', 'zip', 'sodium', 'json') as $ext) {
    $checks[] = array($T['ext'] . ' ' . $ext, extension_loaded($ext));
}
$checks[] = array($T['download'], ReleasePackage::canDownload());
$checks[] = array($T['writable'], is_writable(SA_DIR));
$allOk = true;
$list = '';
foreach ($checks as $c) {
    $allOk = $allOk && $c[1];
    $list .= '<li><span>' . sa_h($c[0]) . '</span><span class="' . ($c[1] ? 'ok">' . sa_h($T['ok']) : 'ko">' . sa_h($T['missing'])) . '</span></li>';
}
$body = '<h2>' . sa_h($T['checks']) . '</h2><ul>' . $list . '</ul>';
if (!$allOk) {
    sa_page($T, $body . '<p class="msg">' . sa_h($T['blocked']) . '</p>');
}
$m = ReleasePackage::fetchManifest(SA_CHANNEL);
if (!is_array($m)) {
    sa_page($T, $body . '<p class="msg">' . sa_h($T['channel']) . '</p>');
}
if (ReleasePackage::verifySignature($m, SA_PUBLIC_KEY) !== true) {
    sa_page($T, $body . '<p class="msg ko">' . sa_h($T['badsig']) . '</p>');
}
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
        sa_page($T, '<p class="msg ko">' . sa_h($T['licence']) . '</p><p><a class="btn" href="' . sa_h(basename(__FILE__)) . '">' . sa_h($T['retry']) . '</a></p>');
    }
    if ($dl !== true) {
        sa_page($T, '<p class="msg ko">' . sa_h($T['failed']) . ' ' . sa_h($dl) . '</p><p><a class="btn" href="' . sa_h(basename(__FILE__)) . '">' . sa_h($T['retry']) . '</a></p>');
    }
    // Un .htaccess déjà présent porte souvent des réglages à garder (redirections, version de PHP de l'hébergeur) :
    // il n'est pas écrasé, les règles de Super Arfooo viennent à la suite, et une copie de l'ancien est gardée
    $oldHtaccess = is_file(SA_DIR . '.htaccess') ? (string) @file_get_contents(SA_DIR . '.htaccess') : '';
    $files = ReleasePackage::extract($zipPath, SA_DIR, false);
    @unlink($zipPath);
    if (!is_array($files)) {
        sa_page($T, '<p class="msg ko">' . sa_h($T['failed']) . ' ' . sa_h($files) . '</p><p><a class="btn" href="' . sa_h(basename(__FILE__)) . '">' . sa_h($T['retry']) . '</a></p>');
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
    sa_page($T, '<p class="msg ok">' . sa_h($T['done']) . '</p>'
        . ($kept !== '' ? '<p class="msg">' . sa_h(sprintf($T['htaccess'], $kept)) . '</p>' : '')
        . '<p><a class="btn" href="install/">' . sa_h($T['continue']) . '</a></p>'
        // Avec la note sur le .htaccess, pas de passage automatique : le temps de la lire
        . ($kept !== '' ? '' : '<script>setTimeout(function(){location.href="install/"},1500)</script>'));
}

$others = array_diff(scandir(SA_DIR), array('.', '..', basename(__FILE__), basename(SA_CODE_FILE), '.htaccess', 'index.html', 'cgi-bin', '.well-known'));
sa_page($T, $body . '<p>' . sa_h(sprintf($T['ready'], $m['version'])) . '<br><code>' . sa_h(SA_DIR) . '</code></p>'
    . ($others ? '<p class="msg">' . sa_h($T['nonempty']) . '</p>' : '')
    . '<form method="post" onsubmit="this.querySelector(\'button\').disabled=true;this.querySelector(\'button\').textContent=' . sa_h(json_encode($T['working'])) . '">'
    . '<input type="hidden" name="install" value="1"><button type="submit">' . sa_h($T['install']) . '</button></form>');
