<?php
/**
 * Super Arfooo - Clé de licence de l'annuaire (compte Super Webmaster)
 *
 * La clé de licence (réglage swAccountKey) est gratuite et se génère dans un compte Super Webmaster. Elle ouvre ce qui
 * vient de Super Webmaster : les mises à jour, le PageRank des fiches, la liste publique des annuaires Super Arfooo,
 * les thèmes et les plugins. Elle ne verrouille rien dans les fichiers installés : sans clé, ou quand
 * super-webmaster.com ne répond pas, l'annuaire tourne comme avant.
 *
 * Ce que l'annuaire sous licence envoie, et seulement à super-webmaster.com : sa clé, son adresse et sa version, une
 * fois par jour au plus (avec la recherche d'une nouvelle version), puis à l'installation, à une mise à jour et à la
 * reprise d'un ancien Arfooo. Rien sur ses visiteurs ni sur ses fiches.
 */
class SuperWebmasterAccount
{
    const ACCOUNT_URL = 'https://super-webmaster.com/annuaire/super-arfooo.php';
    const API_URL = 'https://super-webmaster.com/api/super-arfooo.php';

    public static function key()
    {
        return trim((string) Config::get('swAccountKey'));
    }

    public static function linked()
    {
        return self::validKey(self::key());
    }

    /** Clé de licence : 32 à 128 caractères, lettres, chiffres, tiret et soulignement */
    public static function validKey($key)
    {
        return (bool) preg_match('/^[A-Za-z0-9_-]{32,128}$/', (string) $key);
    }

    /** Début et fin de la clé, pour la reconnaître sans l'afficher en entier */
    public static function keyHint()
    {
        $k = self::key();
        return self::validKey($k) ? substr($k, 0, 8) . '…' . substr($k, -5) : '';
    }

    public static function accountUrl()
    {
        $site = rtrim((string) Config::get('siteRootUrl'), '/');
        return self::ACCOUNT_URL . ($site !== '' ? '?annuaire=' . rawurlencode($site) : '');
    }

    /** En-tête HTTP qui identifie l'annuaire auprès des services de Super Webmaster */
    public static function authHeader()
    {
        return self::linked() ? 'X-Super-Webmaster-Key: ' . self::key() : '';
    }

    /** Adresse de l'API des licences (config/version.php peut en donner une autre, pour un essai en local) */
    public static function apiUrl()
    {
        require CODE_ROOT_DIR . 'config/version.php';
        return (isset($licenceApiUrl) && ReleasePackage::allowedUrl($licenceApiUrl)) ? (string) $licenceApiUrl : self::API_URL;
    }

    /**
     * En-têtes de licence pour une demande à cette adresse : seulement si elle est chez Super Webmaster (même hôte que
     * l'API). La clé ne part jamais ailleurs, même si un fichier de version annonçait un paquet hébergé autre part.
     */
    public static function headersFor($url)
    {
        if (!self::linked() || strtolower((string) parse_url((string) $url, PHP_URL_HOST)) !== strtolower((string) parse_url(self::apiUrl(), PHP_URL_HOST))) {
            return array();
        }
        $info = UpdateChecker::versionInfo();
        return array('X-Super-Webmaster-Key: ' . self::key(), 'X-Super-Arfooo-Site: ' . rtrim((string) Config::get('siteRootUrl'), '/'),
                     'X-Super-Arfooo-Version: ' . $info['current']);
    }

    /**
     * L'annuaire se présente à Super Webmaster : $event vaut contact (passage quotidien), installation, maj,
     * reprise_detectee ou reprise_terminee ; $from est la version quittée par une mise à jour.
     * Retourne array('code' => code HTTP, 'data' => réponse), ou null (pas de clé, ou serveur injoignable).
     * 401 : clé inconnue ou révoquée ; 409 : clé déjà attachée à un autre annuaire. Jamais d'exception.
     */
    public static function contact($event, $from = '', $key = null)
    {
        $key = $key === null ? self::key() : (string) $key;
        if (!self::validKey($key)) {
            return null;
        }
        $info = UpdateChecker::versionInfo();
        return self::call('POST', 'contact', $key, http_build_query(array('site' => rtrim((string) Config::get('siteRootUrl'), '/'),
            'version' => $info['current'], 'evenement' => (string) $event, 'depuis' => (string) $from)));
    }

    /** Cette clé est-elle connue de Super Webmaster ? true, false, ou null quand le serveur ne répond pas */
    public static function check($key)
    {
        if (!self::validKey($key)) {
            return false;
        }
        $r = self::call('GET', 'verifie', (string) $key, '');
        return $r === null ? null : ($r['code'] === 200 ? true : ($r['code'] === 401 ? false : null));
    }

    private static function call($method, $action, $key, $body)
    {
        $url = self::apiUrl() . '?action=' . $action;
        if (!ReleasePackage::allowedUrl($url)) {
            return null;
        }
        $info = UpdateChecker::versionInfo();
        $headers = array('X-Super-Webmaster-Key: ' . $key, 'User-Agent: SuperArfooo/' . $info['current']);
        $code = 0;
        $raw = false;
        try {
            if (function_exists('curl_init')) {
                $ch = curl_init($url);
                $options = array(CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 5,
                                 CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_HTTPHEADER => $headers);
                if ($method === 'POST') {
                    $options[CURLOPT_POST] = true;
                    $options[CURLOPT_POSTFIELDS] = $body;
                }
                curl_setopt_array($ch, $options);
                $raw = curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            } elseif (ini_get('allow_url_fopen')) {
                $http = array('method' => $method, 'timeout' => 5, 'ignore_errors' => true, 'follow_location' => 0,
                              'header' => implode("\r\n", $headers) . "\r\n" . ($method === 'POST' ? "Content-Type: application/x-www-form-urlencoded\r\n" : ''));
                if ($method === 'POST') {
                    $http['content'] = $body;
                }
                $raw = @file_get_contents($url, false, stream_context_create(array('http' => $http)));
                // En-têtes de la réponse : fonction de PHP 8.4 et suivants ; avant, la variable locale que PHP 8.5
                // déclare dépassée (lue par get_defined_vars pour ne pas la nommer, sinon PHP 8.5 alerte à la lecture du fichier)
                $responseHeaders = function_exists('http_get_last_response_headers') ? http_get_last_response_headers()
                    : (get_defined_vars()['http_response_header'] ?? null);
                if (isset($responseHeaders[0]) && preg_match('#^HTTP/\S+ (\d{3})#', $responseHeaders[0], $m)) {
                    $code = (int) $m[1];
                }
            }
        } catch (Throwable $e) {
            return null;
        }
        if ($raw === false || $code === 0) {
            return null;
        }
        $data = json_decode((string) $raw, true);
        return array('code' => $code, 'data' => is_array($data) ? $data : array());
    }
}
