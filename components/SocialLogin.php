<?php
/**
 * Super Arfooo - connexion avec un compte Google ou Facebook (1.5.0)
 *
 * Échange OAuth 2.0 côté serveur (code d'autorisation), sans bibliothèque : l'annuaire envoie le visiteur chez Google
 * ou Facebook, qui le renvoie avec un code ; l'annuaire échange ce code contre un jeton, de serveur à serveur, puis
 * lit l'identifiant, le nom et l'adresse e-mail du compte. Aucun mot de passe Google ou Facebook ne passe par
 * l'annuaire, et rien n'est publié sur ces comptes.
 *
 * Chaque annuaire crée ses propres applications (Réglages > Connexion avec Google et Facebook) : l'adresse de
 * retour de l'annuaire doit être déclarée chez Google et chez Facebook.
 */
class SocialLogin
{
    const PROVIDERS = array('google', 'facebook');

    const GOOGLE_AUTHORIZE = 'https://accounts.google.com/o/oauth2/v2/auth';
    const GOOGLE_TOKEN = 'https://oauth2.googleapis.com/token';
    const GOOGLE_USERINFO = 'https://openidconnect.googleapis.com/v1/userinfo';

    /** Version de l'API Graph de Meta (v27.0, sortie le 4 novembre 2026) */
    const FACEBOOK_VERSION = 'v27.0';

    /** Durée de vie d'une demande de connexion (secondes) : au-delà, le visiteur recommence */
    const STATE_TTL = 900;

    /** Colonne de la table des comptes qui garde l'identifiant du fournisseur */
    public static function column($provider)
    {
        return $provider === 'google' ? 'googleId' : 'facebookId';
    }

    public static function known($provider)
    {
        return in_array($provider, self::PROVIDERS, true);
    }

    /** Identifiant et clé secrète de l'application du fournisseur, réglés dans l'administration */
    public static function credentials($provider)
    {
        if ($provider === 'google') {
            return array(trim((string) Config::get('googleClientId', '')), trim((string) Config::get('googleClientSecret', '')));
        }
        return array(trim((string) Config::get('facebookAppId', '')), trim((string) Config::get('facebookAppSecret', '')));
    }

    /** Le bouton du fournisseur s'affiche : application réglée et comptes webmasters ouverts */
    public static function enabled($provider)
    {
        if (!self::known($provider) || !Config::get('registrationOfWebmastersEnabled') || !function_exists('curl_init')) {
            return false;
        }
        list($id, $secret) = self::credentials($provider);
        return $id !== '' && $secret !== '';
    }

    /** Fournisseurs actifs, dans l'ordre d'affichage */
    public static function enabledProviders()
    {
        return array_values(array_filter(self::PROVIDERS, array('SocialLogin', 'enabled')));
    }

    /** Adresse de retour à déclarer chez le fournisseur (adresse complète de l'annuaire) */
    public static function redirectUri($provider)
    {
        // Adresse relative à la racine de l'annuaire (sans son dossier) : siteRootUrl le contient déjà. Toujours dans la
        // langue par défaut (sans préfixe) : le fournisseur n'accepte que l'adresse déclarée chez lui
        return rtrim((string) Config::get('siteRootUrl'), '/') . '/'
            . AppRouter::getRewrittedUrl('/webmaster/socialLogin/' . $provider, false, Lang::default());
    }

    /**
     * Adresse de la page du fournisseur où le visiteur choisit son compte et accepte de partager son nom et son
     * adresse e-mail. $state protège le retour (CSRF) ; $verifier sert au PKCE de Google.
     */
    public static function authorizeUrl($provider, $state, $verifier)
    {
        list($id) = self::credentials($provider);
        if ($provider === 'google') {
            return self::GOOGLE_AUTHORIZE . '?' . http_build_query(array(
                'client_id' => $id,
                'redirect_uri' => self::redirectUri($provider),
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'code_challenge' => self::base64url(hash('sha256', $verifier, true)),
                'code_challenge_method' => 'S256',
                'prompt' => 'select_account',
            ), '', '&', PHP_QUERY_RFC3986);
        }
        return 'https://www.facebook.com/' . self::FACEBOOK_VERSION . '/dialog/oauth?' . http_build_query(array(
            'client_id' => $id,
            'redirect_uri' => self::redirectUri($provider),
            'response_type' => 'code',
            'scope' => 'public_profile,email',
            'state' => $state,
        ), '', '&', PHP_QUERY_RFC3986);
    }

    /** Valeurs aléatoires d'une demande de connexion */
    public static function newState()
    {
        return array('state' => bin2hex(random_bytes(16)), 'verifier' => self::base64url(random_bytes(48)), 'time' => time());
    }

    /**
     * Échange le code de retour contre l'identité du compte.
     * @return array|string array('id', 'email', 'emailVerified', 'name') ou code d'erreur
     *         (« unreachable », « refused », « no_email », « email_unverified »)
     */
    public static function identity($provider, $code, $verifier)
    {
        if (!is_string($code) || $code === '' || strlen($code) > 2048) {
            return 'refused';
        }
        return $provider === 'google' ? self::googleIdentity($code, $verifier) : self::facebookIdentity($code);
    }

    private static function googleIdentity($code, $verifier)
    {
        list($id, $secret) = self::credentials('google');
        $token = self::request('POST', self::GOOGLE_TOKEN, array(
            'code' => $code,
            'client_id' => $id,
            'client_secret' => $secret,
            'redirect_uri' => self::redirectUri('google'),
            'grant_type' => 'authorization_code',
            'code_verifier' => (string) $verifier,
        ));
        if (!is_array($token)) {
            return $token;
        }
        if (empty($token['access_token']) || !is_string($token['access_token'])) {
            return 'refused';
        }
        $user = self::request('GET', self::GOOGLE_USERINFO, array(), array('Authorization: Bearer ' . $token['access_token']));
        if (!is_array($user)) {
            return $user;
        }
        if (empty($user['sub']) || !is_scalar($user['sub'])) {
            return 'refused';
        }
        $email = isset($user['email']) && is_string($user['email']) ? strtolower(trim($user['email'])) : '';
        if ($email === '') {
            return 'no_email';
        }
        if (empty($user['email_verified'])) {
            return 'email_unverified';
        }
        return array('id' => (string) $user['sub'], 'email' => $email, 'emailVerified' => true,
                     'name' => isset($user['name']) && is_string($user['name']) ? $user['name'] : '');
    }

    private static function facebookIdentity($code)
    {
        list($id, $secret) = self::credentials('facebook');
        $graph = 'https://graph.facebook.com/' . self::FACEBOOK_VERSION;
        $token = self::request('GET', $graph . '/oauth/access_token?' . http_build_query(array(
            'client_id' => $id,
            'redirect_uri' => self::redirectUri('facebook'),
            'client_secret' => $secret,
            'code' => $code,
        )));
        if (!is_array($token)) {
            return $token;
        }
        if (empty($token['access_token']) || !is_string($token['access_token'])) {
            return 'refused';
        }
        // appsecret_proof : un jeton intercepté ne sert à rien sans la clé secrète de l'application
        $user = self::request('GET', $graph . '/me?' . http_build_query(array(
            'fields' => 'id,name,email',
            'access_token' => $token['access_token'],
            'appsecret_proof' => hash_hmac('sha256', $token['access_token'], $secret),
        )));
        if (!is_array($user)) {
            return $user;
        }
        if (empty($user['id']) || !is_scalar($user['id'])) {
            return 'refused';
        }
        // Pas d'adresse pour un compte ouvert avec un numéro de téléphone, ou quand la personne refuse de la partager.
        // Meta ne garantit pas que l'adresse soit confirmée : elle ne suffit pas à reprendre un compte existant.
        $email = isset($user['email']) && is_string($user['email']) ? strtolower(trim($user['email'])) : '';
        if ($email === '') {
            return 'no_email';
        }
        return array('id' => (string) $user['id'], 'email' => $email, 'emailVerified' => false,
                     'name' => isset($user['name']) && is_string($user['name']) ? $user['name'] : '');
    }

    /**
     * Appel HTTPS au fournisseur, réponse JSON.
     * @return array|string tableau décodé, ou « unreachable » (pas de réponse lisible) / « refused » (erreur du fournisseur)
     */
    private static function request($method, $url, array $fields = array(), array $headers = array())
    {
        $ch = curl_init($url);
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_HTTPHEADER => array_merge(array('Accept: application/json'), $headers),
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        );
        if ($method === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = http_build_query($fields);
        }
        curl_setopt_array($ch, $options);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $json = is_string($body) ? json_decode($body, true) : null;
        if (!is_array($json)) {
            error_log('Super Arfooo, connexion sociale : réponse illisible de ' . parse_url($url, PHP_URL_HOST) . ' (HTTP ' . $code . ')');
            return 'unreachable';
        }
        if ($code !== 200 || isset($json['error'])) {
            // Message du fournisseur pour l'administrateur (jamais affiché au visiteur ; aucune clé dedans)
            $error = isset($json['error']['message']) ? $json['error']['message']
                : (isset($json['error_description']) ? $json['error_description'] : (isset($json['error']) && is_string($json['error']) ? $json['error'] : ''));
            error_log('Super Arfooo, connexion sociale : ' . parse_url($url, PHP_URL_HOST) . ' refuse (HTTP ' . $code . ') ' . substr((string) $error, 0, 300));
            return 'refused';
        }
        return $json;
    }

    private static function base64url($bytes)
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }
}
