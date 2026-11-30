<?php
/**
 * Super Arfooo - Fabrication d'une version (ligne de commande, sur l'ordinateur de publication)
 *
 *   php bin/build-release.php --genkey=chemin/cle-secrete.txt
 *        crée une paire de clés Ed25519 : la clé secrète dans ce fichier (à garder hors du dépôt, sauvegardée),
 *        la clé publique affichée, à copier dans config/release-key.php
 *
 *   php bin/build-release.php --key=chemin/cle-secrete.txt --out=dossier [--base-url=https://super-webmaster.com/super-arfooo/]
 *        [--channel=https://super-webmaster.com/super-arfooo/version.json] [--version=1.0.1] [--notes-fr=...] [--notes-en=...]
 *        [--api=https://super-webmaster.com/api/super-arfooo.php]   adresse de l'API des licences (une autre pour un essai en local)
 *        [--zip-url=https://super-webmaster.com/api/super-arfooo.php?action=paquet&v=1.0.1]   paquet réservé aux annuaires
 *                                      sous licence : le zip se dépose alors hors du dossier public, dans super-arfooo/paquets/
 *        fabrique dans le dossier de sortie :
 *          super-arfooo-<version>.zip  les fichiers suivis par git, dans un dossier « super-arfooo/ »,
 *                                      avec la clé publique et l'adresse du fichier de version ;
 *          version.json                le fichier de version signé, lu par les annuaires et par l'installateur ;
 *          install-super-arfooo.php    l'installateur en un seul fichier (avant la version 1.2.0 : installer.php ;
 *                                      c'est aussi le nom à proposer au téléchargement).
 *        Ces trois fichiers se publient tels quels à l'adresse --base-url.
 *
 * Jamais accessible depuis un navigateur.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = str_replace('\\', '/', dirname(__DIR__)) . '/';
require $root . 'components/ReleasePackage.php';

$opt = array();
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([a-z-]+)(?:=(.*))?$/s', $a, $m)) {
        $opt[$m[1]] = isset($m[2]) ? $m[2] : '1';
    }
}
function fail($msg)
{
    fwrite(STDERR, $msg . "\n");
    exit(1);
}

if (isset($opt['genkey'])) {
    if (is_file($opt['genkey'])) {
        fail("Ce fichier existe déjà, il n'est pas écrasé : " . $opt['genkey']);
    }
    $pair = sodium_crypto_sign_keypair();
    file_put_contents($opt['genkey'], base64_encode(sodium_crypto_sign_secretkey($pair)) . "\n");
    echo "Clé secrète écrite dans " . $opt['genkey'] . " (à garder secrète et sauvegardée).\n";
    echo "Clé publique, à mettre dans config/release-key.php :\n" . base64_encode(sodium_crypto_sign_publickey($pair)) . "\n";
    exit(0);
}

if (empty($opt['key']) || empty($opt['out'])) {
    fail("Usage : php bin/build-release.php --key=cle-secrete.txt --out=dossier [--base-url=...] [--channel=...] [--version=...]");
}
$secret = base64_decode(trim((string) @file_get_contents($opt['key'])), true);
if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
    fail("Clé secrète illisible : " . $opt['key']);
}
$publicKey = base64_encode(sodium_crypto_sign_publickey_from_secretkey($secret));

require $root . 'config/version.php';
$version = isset($opt['version']) ? $opt['version'] : $currentVersion;
if (!preg_match('/^[0-9][0-9a-z.\-]*$/i', $version)) {
    fail("Numéro de version invalide : $version");
}
$baseUrl = rtrim(isset($opt['base-url']) ? $opt['base-url'] : 'https://super-webmaster.com/super-arfooo/', '/') . '/';
$channel = isset($opt['channel']) ? $opt['channel'] : $baseUrl . 'version.json';
$api = isset($opt['api']) ? $opt['api'] : 'https://super-webmaster.com/api/super-arfooo.php';
foreach (array($baseUrl, $channel, $api) as $u) {
    if (!ReleasePackage::allowedUrl($u)) {
        fail("Adresse refusée (https obligatoire, sauf localhost) : $u");
    }
}
$out = rtrim(str_replace('\\', '/', $opt['out']), '/') . '/';
if (!is_dir($out) && !mkdir($out, 0755, true)) {
    fail("Dossier de sortie impossible à créer : $out");
}

// Fichiers suivis par git, lus dans le dossier de travail
$files = array();
exec('git -C ' . escapeshellarg(rtrim($root, '/')) . ' -c core.quotepath=off ls-files -z', $lines, $code);
if ($code !== 0) {
    fail("git ls-files a échoué");
}
foreach (explode("\0", implode("\n", $lines)) as $f) {
    $f = trim($f, "\n");
    if ($f !== '' && is_file($root . $f)) {
        $files[] = $f;
    }
}
// Fichiers du dépôt GitHub, inutiles à l'annuaire installé et lisibles en ligne : jamais dans le paquet.
// Une mise à jour retire aussi ceux qu'une version précédente avait installés (Updater::removedFiles).
$files = array_values(array_diff($files, array('README.md', 'CHANGELOG.md', '.gitignore', '.gitattributes')));

$zipName = 'super-arfooo-' . $version . '.zip';
$zipPath = $out . $zipName;
@unlink($zipPath);
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
    fail("Zip impossible à créer : $zipPath");
}
$zip->addEmptyDir('super-arfooo');
foreach ($files as $f) {
    $content = file_get_contents($root . $f);
    if ($f === 'config/release-key.php') {
        $content = preg_replace('/\$releasePublicKey = \'[^\']*\';/', "\$releasePublicKey = '" . $publicKey . "';", $content);
    } elseif ($f === 'config/version.php') {
        $content = preg_replace('/\$currentVersion = "[^"]*";/', '$currentVersion = "' . $version . '";', $content);
        $content = preg_replace('/\$updateInfoUrl = "[^"]*";/', '$updateInfoUrl = "' . $channel . '";', $content);
        $content = preg_replace('/\$licenceApiUrl = "[^"]*";/', '$licenceApiUrl = "' . $api . '";', $content);
        $content = preg_replace('/\$releaseDate = "[^"]*";/', '$releaseDate = "' . date('Y-m-d') . '";', $content);
    }
    $zip->addFromString('super-arfooo/' . $f, $content);
}
// Liste des fichiers de cette version : la mise à jour en un clic la compare à celle de la version en place
// pour retirer les fichiers disparus (Updater::removedFiles)
$zip->addFromString('super-arfooo/config/files.txt', implode("\n", $files) . "\n");
// Dossiers de travail vides attendus par l'annuaire (cache, compiled, save, uploads) : leur .htaccess est suivi par git
$zip->close();

$manifest = array(
    'version' => $version,
    'date' => date('Y-m-d'),
    // --zip-url : le paquet est servi par l'API des licences (clé demandée) au lieu d'être un fichier public
    'zip' => (isset($opt['zip-url']) && ReleasePackage::allowedUrl($opt['zip-url'])) ? $opt['zip-url'] : $baseUrl . $zipName,
    'size' => filesize($zipPath),
    'sha256' => hash_file('sha256', $zipPath),
    'minPhp' => '8.2',
    'url' => isset($opt['url']) ? $opt['url'] : 'https://super-webmaster.com/super-arfooo/',
    'notes_fr' => isset($opt['notes-fr']) ? $opt['notes-fr'] : '',
    'notes_en' => isset($opt['notes-en']) ? $opt['notes-en'] : '',
);
$manifest['signature'] = base64_encode(sodium_crypto_sign_detached(ReleasePackage::signedMessage($manifest), $secret));
file_put_contents($out . 'version.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");

// Installateur : modèle + copie de ReleasePackage + adresse du fichier de version + clé publique
$tpl = file_get_contents($root . 'bin/installer.template.php');
$class = preg_replace('/^<\?php\s*/', '', file_get_contents($root . 'components/ReleasePackage.php'));
// L'emplacement '__LICENCE_KEY__' reste tel quel : Super Webmaster y écrit la clé du compte qui télécharge l'installateur
$installer = str_replace(array("'__CHANNEL__'", "'__PUBLIC_KEY__'", "'__API__'", '/*__RELEASE_PACKAGE__*/'),
                         array(var_export($channel, true), var_export($publicKey, true), var_export($api, true), $class), $tpl);
file_put_contents($out . 'install-super-arfooo.php', $installer);

printf("Version %s : %d fichiers, %s (%.1f Mo)\n", $version, count($files), $zipPath, filesize($zipPath) / 1048576);
echo "Fichier de version : {$out}version.json\nInstallateur : {$out}install-super-arfooo.php\nÀ publier dans : $baseUrl\n";
