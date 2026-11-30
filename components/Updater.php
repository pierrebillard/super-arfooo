<?php
/**
 * Super Arfooo - Mise à jour en un clic depuis l'administration
 *
 * Étapes, dans l'ordre ; à la moindre erreur avant la copie, rien n'a changé ; pendant la copie, les fichiers
 * d'origine sont remis en place depuis la sauvegarde :
 *   1. fichier de version relu et signature vérifiée (clé publique de config/release-key.php) ;
 *   2. sauvegarde de la base dans save/ (même format que Système > Sauvegarder) ;
 *   3. paquet téléchargé dans cache/update/, taille et empreinte contrôlées ;
 *   4. paquet décompressé à part (cache/update/staging/), version contrôlée ;
 *   5. droits d'écriture vérifiés sur chaque fichier à remplacer, avant de toucher à quoi que ce soit ;
 *   6. sauvegarde des fichiers remplacés (save/fichiers-avant-<version>-<date>.zip) ;
 *   7. copie des nouveaux fichiers (jamais config/db.php, uploads/, save/, cache/, compiled/, install/, .htaccess) ;
 *   8. fichiers disparus de la nouvelle version retirés (ils sont dans la sauvegarde de l'étape 6) ;
 *   9. mise à jour de la base (migrations), caches vidés, dossier de travail supprimé.
 * Si la base ne suit pas à l'étape 9, la mise à jour le dit : les fichiers sont neufs, la base reste à finir
 * dans Système > Mise à jour de la base, qui reprend où elle s'est arrêtée.
 */
class Updater
{
    private $log = array();

    public function log()
    {
        return $this->log;
    }

    private function step($key, $ok, $detail = '')
    {
        $this->log[] = array('key' => $key, 'ok' => (bool) $ok, 'detail' => (string) $detail);
        return $ok;
    }

    public static function publicKey()
    {
        $releasePublicKey = '';
        if (is_file(CODE_ROOT_DIR . 'config/release-key.php')) {
            include CODE_ROOT_DIR . 'config/release-key.php';
        }
        return (string) $releasePublicKey;
    }

    /** Ce serveur peut-il se mettre à jour seul ? Liste des obstacles (vide si tout va bien) */
    public static function obstacles()
    {
        $o = array();
        if (self::publicKey() === '') {
            $o[] = 'nokey';
        }
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            $o[] = 'nosodium';
        }
        if (!class_exists('ZipArchive')) {
            $o[] = 'nozip';
        }
        if (!ReleasePackage::canDownload()) {
            $o[] = 'nodownload';
        }
        if (!is_writable(CODE_ROOT_DIR . 'cache') || !is_writable(CODE_ROOT_DIR . 'save')) {
            $o[] = 'notwritable';
        }
        // Les mises à jour sont servies aux annuaires sous licence (clé gratuite, Système > Clé de licence)
        if (!SuperWebmasterAccount::linked()) {
            $o[] = 'nolicence';
        }
        return $o;
    }

    /**
     * Fichier de version : sa signature vérifiée. Retourne le tableau, ou un code d'erreur.
     */
    public static function verifiedManifest()
    {
        $info = UpdateChecker::versionInfo();
        $m = ReleasePackage::fetchManifest($info['url']);
        if (!is_array($m)) {
            return $m;
        }
        $sig = ReleasePackage::verifySignature($m, self::publicKey());
        return $sig === true ? $m : $sig;
    }

    /** Lance la mise à jour. Retourne true si tout est passé ; le détail est dans log(). */
    public function run(DatabaseModel $database)
    {
        @set_time_limit(600);
        @ignore_user_abort(true);
        $info = UpdateChecker::versionInfo();
        $work = CODE_ROOT_DIR . 'cache/update/';
        ReleasePackage::removeDir($work);
        @mkdir($work, 0755, true);

        // 1. Fichier de version signé
        $m = self::verifiedManifest();
        if (!$this->step('manifest', is_array($m), is_array($m) ? $m['version'] : $m)) {
            return false;
        }
        if (!$this->step('newer', version_compare($m['version'], $info['current'], '>'), $info['current'] . ' -> ' . $m['version'])) {
            return false;
        }
        if (!empty($m['minPhp']) && version_compare(PHP_VERSION, $m['minPhp'], '<')) {
            return $this->step('php', false, PHP_VERSION . ' < ' . $m['minPhp']);
        }

        // 2. Sauvegarde de la base
        try {
            $dbBackup = $database->createBackup('gz', 'store');
        } catch (Throwable $e) {
            $dbBackup = '';
        }
        if (!$this->step('dbbackup', $dbBackup !== '' && $dbBackup !== null, (string) $dbBackup)) {
            return false;
        }

        // 3. Téléchargement contrôlé
        $zipPath = $work . 'package.zip';
        $dl = ReleasePackage::download($m, $zipPath, SuperWebmasterAccount::headersFor($m['zip']));
        if (!$this->step('download', $dl === true, $dl === true ? round($m['size'] / 1048576, 1) . ' Mo' : $dl)) {
            return false;
        }

        // 4. Décompression à part, et contrôle de la version annoncée
        $staging = $work . 'staging/';
        $files = ReleasePackage::extract($zipPath, $staging, true);
        if (!$this->step('extract', is_array($files) && count($files) > 50, is_array($files) ? count($files) . ' fichiers' : $files)) {
            return false;
        }
        $versionFile = (string) @file_get_contents($staging . 'config/version.php');
        if (!$this->step('version', strpos($versionFile, '"' . $m['version'] . '"') !== false, $m['version'])) {
            return false;
        }

        // 5. Droits d'écriture, avant de toucher à quoi que ce soit
        $blocked = array();
        foreach ($files as $f) {
            $target = CODE_ROOT_DIR . $f;
            if (is_file($target) ? !is_writable($target) : !self::dirWritable(dirname($target))) {
                $blocked[] = $f;
            }
        }
        if (!$this->step('writable', !$blocked, $blocked ? implode(', ', array_slice($blocked, 0, 5)) : count($files) . ' fichiers')) {
            return false;
        }

        // Fichiers livrés par la version en place et absents de la nouvelle : ils seront retirés après la copie.
        // La liste vient de config/files.txt, écrit par bin/build-release.php : seuls des fichiers que le script
        // a lui-même livrés sont concernés, jamais ceux de l'annuairiste.
        $removed = self::removedFiles(
            (string) @file_get_contents(CODE_ROOT_DIR . 'config/files.txt'),
            (string) @file_get_contents($staging . 'config/files.txt')
        );

        // 6. Sauvegarde des fichiers qui vont être remplacés
        $filesBackup = CODE_ROOT_DIR . 'save/fichiers-avant-' . preg_replace('/[^0-9a-z.\-]/i', '', $info['current']) . '-' . date('Y-m-d-His') . '.zip';
        $zip = new ZipArchive();
        $okBackup = $zip->open($filesBackup, ZipArchive::CREATE) === true;
        $existing = array();
        if ($okBackup) {
            foreach ($files as $f) {
                if (is_file(CODE_ROOT_DIR . $f)) {
                    $zip->addFile(CODE_ROOT_DIR . $f, $f);
                    $existing[] = $f;
                }
            }
            foreach ($removed as $f) {
                if (is_file(CODE_ROOT_DIR . $f)) {
                    $zip->addFile(CODE_ROOT_DIR . $f, $f);
                }
            }
            $okBackup = $zip->close();
        }
        if (!$this->step('filesbackup', $okBackup, basename($filesBackup))) {
            return false;
        }

        // 7. Copie ; en cas d'échec, retour aux fichiers d'origine
        $copied = array();
        foreach ($files as $f) {
            $target = CODE_ROOT_DIR . $f;
            if (!is_dir(dirname($target))) {
                @mkdir(dirname($target), 0755, true);
            }
            if (!@copy($staging . $f, $target)) {
                $this->rollback($filesBackup, $copied, $existing);
                return $this->step('copy', false, $f);
            }
            $copied[] = $f;
        }
        $this->step('copy', true, count($copied) . ' fichiers');
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }

        // 8. Fichiers disparus de cette version (sauvegardés à l'étape 6)
        $gone = 0;
        foreach ($removed as $f) {
            if (is_file(CODE_ROOT_DIR . $f) && @unlink(CODE_ROOT_DIR . $f)) {
                $gone++;
            }
        }
        if ($removed) {
            $this->step('removed', true, $gone . ' fichiers');
        }

        // 9. Base de données, caches, ménage
        $databaseOk = false;
        try {
            $result = UpdateChecker::migrator()->run();
            $databaseOk = $result['error'] === '';
            $this->step('migrations', $databaseOk, $databaseOk ? count($result['applied']) . ' appliquée(s)' : $result['error']);
        } catch (Throwable $e) {
            $this->step('migrations', false, $e->getMessage());
        }
        // (plan du site compris : une version peut changer les pages qu'il annonce, il ne doit pas attendre une heure)
        // Gabarits compilés : ceux des thèmes publics (compiled/thème/langue/) et ceux de l'administration et de la
        // modération (compiled/admin/thème/langue/), qui gardent sinon les anciennes traductions
        foreach (array_merge(glob(CODE_ROOT_DIR . 'cache/arfooo_cache_*') ?: array(), glob(CODE_ROOT_DIR . 'compiled/*/*/*.php') ?: array(),
                             glob(CODE_ROOT_DIR . 'compiled/*/*/*/*.php') ?: array(),
                             glob(CODE_ROOT_DIR . 'cache/sitemap-*.xml') ?: array(),
                             array(CODE_ROOT_DIR . 'cache/update_info.json', CODE_ROOT_DIR . 'cache/category_vocabulary.php')) as $f) {
            @unlink($f);
        }
        ReleasePackage::removeDir($work);
        if (!$databaseOk) {
            // Fichiers neufs, base ancienne : ne pas annoncer une réussite
            return $this->step('dbpending', false, $m['version']);
        }
        $this->step('done', true, $m['version']);
        // Super Webmaster apprend la nouvelle version tout de suite, sans attendre le passage du lendemain
        SuperWebmasterAccount::contact('maj', $info['current']);
        return true;
    }

    /**
     * Fichiers livrés par l'ancienne version et absents de la nouvelle (listes de config/files.txt, un chemin
     * par ligne). Jamais un fichier protégé (config/db.php, uploads/, save/...), jamais un chemin qui sort du dossier.
     */
    public static function removedFiles($oldList, $newList)
    {
        $parse = function ($text) {
            $out = array();
            foreach (preg_split('/\r?\n/', (string) $text) as $line) {
                $line = trim(str_replace('\\', '/', $line));
                if ($line !== '' && $line[0] !== '/' && strpos($line, '..') === false && !preg_match('/[\x00-\x1f:*?"<>|]/', $line)) {
                    $out[$line] = true;
                }
            }
            return $out;
        };
        $old = $parse($oldList);
        $new = $parse($newList);
        // Sans l'une des deux listes, on ne retire rien
        if (!$old || !$new) {
            return array();
        }
        $removed = array();
        foreach (array_keys($old) as $f) {
            if (!isset($new[$f]) && !ReleasePackage::isProtected($f) && $f !== 'config/files.txt') {
                $removed[] = $f;
            }
        }
        return $removed;
    }

    /** Remet les fichiers d'origine (et retire ceux qui n'existaient pas avant) */
    private function rollback($backupZip, array $copied, array $existing)
    {
        $zip = new ZipArchive();
        if ($zip->open($backupZip) === true) {
            $zip->extractTo(CODE_ROOT_DIR);
            $zip->close();
        }
        foreach (array_diff($copied, $existing) as $f) {
            @unlink(CODE_ROOT_DIR . $f);
        }
        $this->step('rollback', true, count($copied) . ' fichiers remis');
    }

    private static function dirWritable($dir)
    {
        while (!is_dir($dir) && dirname($dir) !== $dir) {
            $dir = dirname($dir);
        }
        return is_writable($dir);
    }
}
