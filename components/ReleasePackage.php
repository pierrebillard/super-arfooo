<?php
/**
 * Super Arfooo - Paquets de version : lecture du fichier de version, contrôle de la signature, téléchargement, décompression.
 *
 * Servi à deux endroits :
 *  - la mise à jour en un clic de l'administration (components/Updater.php) ;
 *  - l'installateur en un seul fichier (installer.php), qui en embarque une copie au moment de la construction
 *    (bin/build-release.php). Ce fichier reste donc lisible par un vieux PHP (7.0), pour que l'installateur puisse
 *    au moins dire « votre PHP est trop ancien ».
 *
 * Fichier de version publié par Super Webmaster (version.json) :
 *   {"version": "1.0.1", "date": "2027-01-15", "zip": "https://.../super-arfooo-1.0.1.zip", "size": 5123456,
 *    "sha256": "...", "signature": "...", "minPhp": "8.2", "url": "...", "notes_fr": "...", "notes_en": "..."}
 * La signature (Ed25519, base64) porte sur « super-arfooo|version|sha256|size » : un paquet modifié, ou un fichier
 * de version modifié sur le serveur, est refusé tant que la clé privée reste secrète.
 */
class ReleasePackage
{
    /** Fichiers et dossiers jamais remplacés par une mise à jour : réglages, contenus, sauvegardes, caches, installateur */
    public static $protected = array('config/db.php', 'uploads/', 'save/', 'cache/', 'compiled/',
                                     'install/', 'installer.php', 'installer-code.php', '.htaccess');

    public static function signedMessage(array $m)
    {
        return 'super-arfooo|' . $m['version'] . '|' . strtolower($m['sha256']) . '|' . (int) $m['size'];
    }

    /** Adresse autorisée : https, ou http sur la machine même (essais en local) */
    public static function allowedUrl($url)
    {
        $p = parse_url((string) $url);
        if (!$p || empty($p['scheme']) || empty($p['host'])) {
            return false;
        }
        $scheme = strtolower($p['scheme']);
        $host = strtolower($p['host']);
        return $scheme === 'https' || ($scheme === 'http' && in_array($host, array('localhost', '127.0.0.1'), true));
    }

    /**
     * Requête GET : corps de la réponse, ou false. $headers : en-têtes en plus (la clé de licence de l'annuaire).
     * Avec des en-têtes, aucune redirection n'est suivie : la clé ne part jamais vers une autre adresse.
     */
    public static function httpGet($url, $timeout = 15, array $headers = array())
    {
        if (!self::allowedUrl($url)) {
            return false;
        }
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => !$headers, CURLOPT_MAXREDIRS => 3,
                CURLOPT_TIMEOUT => $timeout, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_USERAGENT => 'SuperArfooo-mise-a-jour/1.0', CURLOPT_HTTPHEADER => $headers));
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            return ($body !== false && $code === 200) ? $body : false;
        }
        if (ini_get('allow_url_fopen')) {
            $ctx = stream_context_create(array('http' => array('timeout' => $timeout, 'follow_location' => $headers ? 0 : 1,
                'header' => "User-Agent: SuperArfooo-mise-a-jour/1.0\r\n" . ($headers ? implode("\r\n", $headers) . "\r\n" : ''))));
            $body = @file_get_contents($url, false, $ctx);
            return $body === false ? false : $body;
        }
        return false;
    }

    /** Peut-on télécharger depuis ce serveur ? */
    public static function canDownload()
    {
        return function_exists('curl_init') || (bool) ini_get('allow_url_fopen');
    }

    /** Fichier de version : tableau, ou message d'erreur (chaîne) */
    public static function fetchManifest($url)
    {
        $raw = self::httpGet($url, 10);
        if ($raw === false) {
            return 'unreachable';
        }
        $m = json_decode($raw, true);
        if (!is_array($m) || empty($m['version']) || empty($m['zip']) || empty($m['sha256']) || empty($m['size']) || empty($m['signature'])) {
            return 'invalid';
        }
        if (!preg_match('/^[0-9][0-9a-z.\-]*$/i', $m['version']) || !preg_match('/^[a-f0-9]{64}$/i', $m['sha256'])
            || !self::allowedUrl($m['zip'])) {
            return 'invalid';
        }
        return $m;
    }

    /** Signature du fichier de version, avec la clé publique (base64) : true, ou un code d'erreur */
    public static function verifySignature(array $m, $publicKeyB64)
    {
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            return 'nosodium';
        }
        $pk = base64_decode((string) $publicKeyB64, true);
        $sig = base64_decode((string) $m['signature'], true);
        if ($pk === false || strlen($pk) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
            return 'nokey';
        }
        if ($sig === false || strlen($sig) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return 'badsignature';
        }
        return sodium_crypto_sign_verify_detached($sig, self::signedMessage($m), $pk) ? true : 'badsignature';
    }

    /**
     * Télécharge le paquet dans $dest et contrôle taille et empreinte : true, ou un code d'erreur.
     * $headers : la clé de licence, quand le paquet est servi par Super Webmaster aux annuaires sous licence
     * (« licence » : clé absente, inconnue ou révoquée ; « licenceused » : clé déjà attachée à un autre annuaire).
     */
    public static function download(array $m, $dest, array $headers = array())
    {
        $max = (int) $m['size'];
        if ($max <= 0 || $max > 200 * 1024 * 1024) {
            return 'invalid';
        }
        $ok = false;
        if (function_exists('curl_init')) {
            $fp = @fopen($dest, 'wb');
            if (!$fp) {
                return 'notwritable';
            }
            $ch = curl_init($m['zip']);
            curl_setopt_array($ch, array(CURLOPT_FILE => $fp, CURLOPT_FOLLOWLOCATION => !$headers, CURLOPT_MAXREDIRS => 3,
                CURLOPT_TIMEOUT => 300, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_USERAGENT => 'SuperArfooo-mise-a-jour/1.0', CURLOPT_HTTPHEADER => $headers));
            $done = curl_exec($ch);
            $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $ok = $done && $http === 200;
            unset($ch); // la connexion est rendue avant de fermer le fichier qu'elle écrivait
            fclose($fp);
            if ($http === 401 || $http === 409) {
                @unlink($dest);
                return $http === 401 ? 'licence' : 'licenceused';
            }
        } else {
            $body = self::httpGet($m['zip'], 300, $headers);
            $ok = $body !== false && @file_put_contents($dest, $body) !== false;
        }
        if (!$ok || !is_file($dest)) {
            @unlink($dest);
            return 'download';
        }
        clearstatcache(true, $dest);
        if (filesize($dest) !== $max || !hash_equals(strtolower($m['sha256']), hash_file('sha256', $dest))) {
            @unlink($dest);
            return 'checksum';
        }
        return true;
    }

    /** Chemin d'une entrée de zip, sûr (pas de « .. », pas de chemin absolu), sans le dossier racine commun ; null sinon */
    private static function cleanEntry($name, $root)
    {
        $name = str_replace('\\', '/', $name);
        if ($root !== '' && strpos($name, $root) === 0) {
            $name = substr($name, strlen($root));
        }
        if ($name === '' || $name[0] === '/' || preg_match('#(^|/)\.\.(/|$)#', $name) || preg_match('#^[a-z]:#i', $name)) {
            return null;
        }
        return $name;
    }

    public static function isProtected($path)
    {
        foreach (self::$protected as $p) {
            if ($path === $p || (substr($p, -1) === '/' && strpos($path, $p) === 0)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Décompresse le paquet dans $destDir. $skipProtected : ne pas toucher aux fichiers protégés (mise à jour).
     * Retourne la liste des fichiers écrits, ou un code d'erreur (chaîne).
     */
    public static function extract($zipPath, $destDir, $skipProtected = false)
    {
        if (!class_exists('ZipArchive')) {
            return 'nozip';
        }
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return 'badzip';
        }
        // Dossier racine commun (« super-arfooo/ ») retiré, s'il y en a un
        $root = '';
        $first = $zip->getNameIndex(0);
        if ($first !== false && preg_match('#^([^/]+/)#', str_replace('\\', '/', $first), $mm)) {
            $root = $mm[1];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                if (strpos(str_replace('\\', '/', $zip->getNameIndex($i)), $root) !== 0) {
                    $root = '';
                    break;
                }
            }
        }
        $destDir = rtrim(str_replace('\\', '/', $destDir), '/') . '/';
        $written = array();
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = self::cleanEntry($zip->getNameIndex($i), $root);
            if ($name === null) {
                continue;
            }
            if ($skipProtected && self::isProtected($name)) {
                continue;
            }
            $target = $destDir . $name;
            if (substr($name, -1) === '/') {
                if (!is_dir($target) && !@mkdir($target, 0755, true)) {
                    $zip->close();
                    return 'notwritable:' . $name;
                }
                continue;
            }
            $dir = dirname($target);
            if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
                $zip->close();
                return 'notwritable:' . $name;
            }
            $data = $zip->getFromIndex($i);
            if ($data === false || @file_put_contents($target, $data) === false) {
                $zip->close();
                return 'notwritable:' . $name;
            }
            $written[] = $name;
        }
        $zip->close();
        return $written;
    }

    /** Liste des fichiers d'un paquet (chemins nettoyés), sans les dossiers */
    public static function listFiles($zipPath)
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return array();
        }
        $files = array();
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $n = str_replace('\\', '/', $zip->getNameIndex($i));
            if (substr($n, -1) !== '/' && strpos($n, '..') === false) {
                $files[] = $n;
            }
        }
        $zip->close();
        return $files;
    }

    /** Suppression récursive d'un dossier de travail */
    public static function removeDir($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $f) {
            $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
        }
        @rmdir($dir);
    }
}
