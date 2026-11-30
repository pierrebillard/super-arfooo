<?php
/**
 * Super Arfooo - IndexNow : prévient les moteurs qui suivent ce protocole (Bing, Yandex, Seznam, Naver...)
 * quand une fiche est publiée ou modifiée. Google ne s'en sert pas.
 *
 * - Coupé par défaut (réglage indexNowEnabled) ; le propriétaire l'active dans Configurations > IndexNow.
 * - Rien n'est jamais envoyé depuis une adresse locale (localhost, 127.0.0.1, .test, .local...).
 * - La tâche automatique envoie, par lots, les fiches validées dont la date de publication, de vérification
 *   ou de modification est postérieure au dernier envoi (réglage indexNowLastPing).
 * - La clé (indexNowKey, 32 caractères) est servie à l'adresse /<clé>.txt, comme le demande le protocole.
 */
class IndexNow
{
    const DEFAULT_ENDPOINT = 'https://api.indexnow.org/indexnow';
    const MAX_URLS = 10000;
    const PAUSE_SECONDS = 21600;
    const PAUSE_FILE = 'cache/indexnow.pause';

    public static function enabled()
    {
        return (string) Config::get('indexNowEnabled', '0') === '1';
    }

    public static function key()
    {
        $key = (string) Config::get('indexNowKey', '');
        return preg_match('/^[a-f0-9]{32}$/', $key) ? $key : '';
    }

    public static function endpoint()
    {
        $url = (string) Config::get('indexNowEndpoint', '');
        return preg_match('#^https?://#i', $url) ? $url : self::DEFAULT_ENDPOINT;
    }

    /** Vrai si l'annuaire est sur une adresse publique (jamais d'envoi depuis un poste de développement) */
    public static function isPublicHost($host = null)
    {
        $host = strtolower((string) ($host !== null ? $host : parse_url((string) Config::get('siteRootUrl'), PHP_URL_HOST)));
        if ($host === '' || $host === 'localhost' || preg_match('/\.(localhost|test|local|lan|internal|example)$/', $host)) {
            return false;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return (bool) filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }
        return strpos($host, '.') !== false;
    }

    /** Adresse du fichier de clé */
    public static function keyLocation()
    {
        return SeoSitemap::root() . self::key() . '.txt';
    }

    /** Fiches à signaler depuis le dernier envoi : array('urls' => [...], 'last' => 'Y-m-d H:i:s') */
    public static function pending($limit = self::MAX_URLS)
    {
        $since = (string) Config::get('indexNowLastPing', '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $since)) {
            return array('urls' => array(), 'last' => '');
        }
        $changed = "GREATEST(creationDate, COALESCE(verifiedDate, creationDate), COALESCE(lastModifiedDate, creationDate))";
        $sites = (array) Database::getInstance()->sqlGetAll("SELECT siteId, siteTitle, categoryId, $changed AS changedAt"
            . " FROM " . Config::get('DB_PREFIX') . "sites WHERE status = 'validated' AND $changed > ?"
            . " ORDER BY changedAt LIMIT " . (int) $limit, "", "", "", array($since));
        Model::factoryInstance('site')->attachParents($sites);
        $urls = array();
        $last = '';
        foreach ($sites as $site) {
            $urls[] = AppRouter::getObjectUrl($site, 'siteDetails', true);
            $last = $site['changedAt'];
        }
        return array('urls' => $urls, 'last' => $last);
    }

    /**
     * Envoie les fiches en attente. Retourne le nombre d'adresses envoyées (0 si rien à faire, coupé ou en pause).
     */
    public static function flush($timeout = 5)
    {
        if (!self::enabled() || self::key() === '' || !self::isPublicHost() || !function_exists('curl_init')) {
            return 0;
        }
        $pause = CODE_ROOT_DIR . self::PAUSE_FILE;
        $pausedAt = @filemtime($pause);
        if ($pausedAt && (time() - $pausedAt) < self::PAUSE_SECONDS) {
            return 0;
        }
        $batch = self::pending();
        if (!$batch['urls']) {
            return 0;
        }
        $payload = json_encode(array(
            'host' => parse_url(SeoSitemap::root(), PHP_URL_HOST),
            'key' => self::key(),
            'keyLocation' => self::keyLocation(),
            'urlList' => $batch['urls'],
        ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $ch = curl_init(self::endpoint());
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(3, $timeout),
            CURLOPT_HTTPHEADER => array('Content-Type: application/json; charset=utf-8'),
            CURLOPT_USERAGENT => 'SuperArfooo-annuaire/1.0 (IndexNow)',
        ));
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($code === 200 || $code === 202) {
            self::setLastPing($batch['last']);
            return count($batch['urls']);
        }
        if ($code === 400 || $code === 403 || $code === 422) {
            // Requête refusée (clé introuvable, adresses d'un autre domaine...) : on n'insiste pas sur ce lot
            self::setLastPing($batch['last']);
            error_log('Super Arfooo IndexNow : envoi refusé (HTTP ' . $code . ')');
            return 0;
        }
        @touch($pause); // service injoignable ou trop sollicité (429) : nouvel essai dans 6 heures
        return 0;
    }

    public static function setLastPing($date)
    {
        if ($date === '') {
            return;
        }
        Model::factoryInstance('setting')->set('indexNowLastPing', $date);
        Config::set('indexNowLastPing', $date);
        Cacher::getInstance()->clean('tag', array('setting'));
    }

    /** À l'activation : on part de maintenant (les fiches déjà en ligne sont trouvées par le plan du site) */
    public static function onEnable()
    {
        self::setLastPing(date('Y-m-d H:i:s'));
        @unlink(CODE_ROOT_DIR . self::PAUSE_FILE);
    }
}
