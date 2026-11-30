<?php
/**
 * Super Arfooo - Annonce des nouvelles versions et état de la base
 *
 * Une fois par jour au plus, l'administration lit le fichier de version publié par
 * Super Webmaster (config/version.php : $updateInfoUrl). Seule l'administration l'affiche,
 * jamais le site public. Réglage updateCheckEnabled pour désactiver la vérification.
 *
 * Format attendu du fichier JSON :
 * {"version": "1.1.0", "date": "2027-01-15", "url": "https://super-webmaster.com/...",
 *  "notes_fr": "Nouveautés...", "notes_en": "What's new..."}
 */
class UpdateChecker
{
    const CACHE_SECONDS = 86400;

    public static function versionInfo()
    {
        require CODE_ROOT_DIR . 'config/version.php';
        return array(
            'current' => $currentVersion,
            'project' => $projectName,
            'maintainer' => isset($maintainer) ? $maintainer : '',
            'url' => isset($updateInfoUrl) ? $updateInfoUrl : '',
        );
    }

    /** Dernière relecture forcée (refresh) : vrai si le fichier de version a bien été lu */
    private static $fetchOk = true;

    /**
     * Relit tout de suite le fichier de version, sans attendre la fin du cache de 24 heures
     * (bouton « Vérifier maintenant » de Système). Si Super Webmaster ne répond pas, la dernière réponse connue est
     * gardée. Renvoie array('latest' => comme latest(), 'ok' => le fichier a-t-il été lu).
     */
    public static function refresh()
    {
        $latest = self::latest(true);
        return array('latest' => $latest, 'ok' => self::$fetchOk);
    }

    /**
     * Dernière version publiée, ou null (vérification coupée, fichier absent ou illisible).
     * $force : relit le fichier même si le cache a moins de 24 heures.
     */
    public static function latest($force = false)
    {
        self::$fetchOk = !$force;
        $all = Config::getAll();
        if (isset($all['updateCheckEnabled']) && !$all['updateCheckEnabled']) {
            return null;
        }
        $info = self::versionInfo();
        if ($info['url'] === '' || !ReleasePackage::allowedUrl($info['url'])) {
            return null;
        }
        $cacheFile = CODE_ROOT_DIR . 'cache/update_info.json';
        $data = null;
        if (!$force && is_file($cacheFile) && (time() - filemtime($cacheFile)) < self::CACHE_SECONDS) {
            $data = json_decode((string) file_get_contents($cacheFile), true);
        } else {
            $ctx = stream_context_create(array('http' => array(
                'timeout' => 3,
                'header' => "User-Agent: SuperArfooo/" . $info['current'] . "\r\n",
                'ignore_errors' => true,
            )));
            $raw = @file_get_contents($info['url'], false, $ctx);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            $data = (is_array($decoded) && !empty($decoded['version'])) ? $decoded : array('version' => '');
            // Annuaire sous licence : il se présente à Super Webmaster par la même occasion (clé, adresse, version). La
            // réponse est gardée avec le fichier de version : 401, clé inconnue ou révoquée ; 409, clé d'un autre annuaire.
            $contact = SuperWebmasterAccount::contact('contact');
            $data['licence'] = $contact === null ? 0 : (int) $contact['code'];
            self::$fetchOk = $data['version'] !== '';
            $previous = is_file($cacheFile) ? json_decode((string) file_get_contents($cacheFile), true) : null;
            if ($force && !self::$fetchOk && is_array($previous) && !empty($previous['version'])) {
                // Relecture demandée mais pas de réponse : on garde ce qu'on savait (le cache n'est pas rafraîchi)
                $data = $previous;
            } else {
                @file_put_contents($cacheFile, json_encode($data));
            }
        }
        if (!is_array($data) || empty($data['version']) || !preg_match('/^[0-9][0-9a-z.\-]*$/i', $data['version'])) {
            return null;
        }
        $lang = Config::get('language') === 'en' ? 'en' : 'fr';
        return array(
            'version' => $data['version'],
            'date' => isset($data['date']) ? (string) $data['date'] : '',
            'url' => (isset($data['url']) && preg_match('#^https://#', $data['url'])) ? $data['url'] : '',
            'notes' => isset($data['notes_' . $lang]) ? (string) $data['notes_' . $lang] : '',
            'isNewer' => version_compare($data['version'], $info['current'], '>'),
            // Paquet signé disponible : mise à jour en un clic possible
            'zip' => (!empty($data['zip']) && !empty($data['signature'])) ? (string) $data['zip'] : '',
        );
    }

    /** Dernière réponse de Super Webmaster à la clé de licence (0 : pas de clé ou pas de réponse, 200, 401, 409) */
    public static function licenceState()
    {
        $data = json_decode((string) @file_get_contents(CODE_ROOT_DIR . 'cache/update_info.json'), true);
        return (is_array($data) && isset($data['licence'])) ? (int) $data['licence'] : 0;
    }

    /**
     * Migrations de la base en attente (fichiers de mise à jour envoyés mais base pas encore à jour)
     */
    public static function migrator()
    {
        require_once CODE_ROOT_DIR . 'components/Migrator.php';
        $db = Database::getInstance();
        $cfg = array();
        foreach (array('DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME', 'DB_PREFIX') as $k) {
            $cfg[$k] = Config::get($k);
        }
        return new Migrator($db->getLink(), $cfg['DB_PREFIX'], CODE_ROOT_DIR . 'database/migrations/', $cfg);
    }

    public static function pendingMigrations()
    {
        if (!is_dir(CODE_ROOT_DIR . 'database/migrations')) {
            return array();
        }
        try {
            return self::migrator()->pending();
        } catch (Throwable $e) {
            return array();
        }
    }
}
