<?php
/**
 * Super Arfooo - Protection des formulaires contre les robots (remplace le captcha image d'Arfooo)
 *
 * Trois barrières, sur les six formulaires publics (inscription d'un webmaster, proposition d'un site sans compte,
 * contact de l'annuaire, contact d'un webmaster, signalement d'un problème, mot de passe oublié) :
 *   1. un champ piège, caché aux humains, que les robots remplissent ;
 *   2. un jeton signé qui date l'affichage du formulaire : un envoi en moins de 3 secondes, ou plus de 2 heures après,
 *      est refusé ;
 *   3. Cloudflare Turnstile en mode invisible, quand l'administrateur a saisi ses deux clés (Configurations >
 *      Protection anti-spam). Sans clés, les deux premières barrières restent actives.
 * S'y ajoute le refus des adresses e-mail jetables (database/disposable-email-domains.txt, liste publique
 * disposable-email-domains, licence CC0), à l'inscription, à la proposition d'un site et dans les formulaires de contact.
 */
class AntiSpam
{
    const SITEVERIFY = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    const SCRIPT = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    const PRIVACY_ADDENDUM = 'https://www.cloudflare.com/turnstile-privacy-policy/';
    const HONEYPOT = 'hp_check';
    const MIN_SECONDS = 3;
    const MAX_SECONDS = 7200;
    const DISPOSABLE_FILE = 'database/disposable-email-domains.txt';

    const ERROR_CHECK = 'Security check failed. Please refresh the page and try again.';
    const ERROR_PENDING = 'The anti-robot check is still running. Wait a few seconds, then send the form again.';
    const ERROR_DISPOSABLE = 'Disposable email addresses are not accepted. Please use your usual address.';

    private static $disposable = null;

    /** Turnstile est actif : interrupteur allumé et deux clés saisies. */
    public static function turnstileEnabled()
    {
        return (string) Config::get('turnstileEnabled', '0') === '1'
            && self::siteKey() !== '' && trim((string) Config::get('turnstileSecretKey', '')) !== '';
    }

    public static function siteKey()
    {
        return trim((string) Config::get('turnstileSiteKey', ''));
    }

    /** Champs cachés à mettre dans un formulaire : horodatage et sa signature. */
    public static function formFields()
    {
        $time = time();
        return array('time' => $time, 'token' => self::sign($time));
    }

    /**
     * Contrôle d'un envoi. Retourne false si tout va bien, sinon le message d'erreur (en anglais, à passer à _t).
     * $request : l'objet Request du contrôleur.
     */
    public static function check($request)
    {
        if ((string) $request->get(self::HONEYPOT) !== '') {
            return self::ERROR_CHECK;
        }

        $time = (int) $request->get('form_time');
        $token = (string) $request->get('form_token');
        if ($time <= 0 || !hash_equals(self::sign($time), $token)) {
            return self::ERROR_CHECK;
        }
        $age = time() - $time;
        if ($age < self::MIN_SECONDS || $age > self::MAX_SECONDS) {
            return self::ERROR_CHECK;
        }

        if (self::turnstileEnabled()) {
            $response = (string) $request->get('cf-turnstile-response');
            if ($response === '') {
                return self::ERROR_PENDING;
            }
            $result = self::verifyTurnstile($response, (string) Config::get('turnstileSecretKey'), $request->getIp());
            // Cloudflare injoignable : le champ piège et le délai ont déjà été contrôlés, l'envoi passe.
            if ($result['ok'] === false) {
                return self::ERROR_CHECK;
            }
        }

        return false;
    }

    /**
     * Appel à Cloudflare. 'ok' : true (validé), false (refusé), null (Cloudflare injoignable).
     * 'codes' : codes d'erreur renvoyés par Cloudflare.
     */
    public static function verifyTurnstile($response, $secret, $ip = '')
    {
        if (!function_exists('curl_init') || strlen($response) > 2048) {
            return array('ok' => function_exists('curl_init') ? false : null, 'codes' => array());
        }
        $fields = array('secret' => trim((string) $secret), 'response' => $response);
        if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
            $fields['remoteip'] = $ip;
        }
        $ch = curl_init(self::SITEVERIFY);
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($fields),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 8,
        ));
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $json = is_string($body) ? json_decode($body, true) : null;
        // Cloudflare répond 400 avec un JSON d'erreur pour une clé secrète fausse : seul un JSON illisible vaut panne.
        if (!in_array($code, array(200, 400), true) || !is_array($json) || !isset($json['success'])) {
            error_log('Super Arfooo, Turnstile : Cloudflare injoignable (HTTP ' . $code . ')');
            return array('ok' => null, 'codes' => array());
        }
        $codes = isset($json['error-codes']) && is_array($json['error-codes']) ? $json['error-codes'] : array();
        // Panne chez Cloudflare, ou clé secrète fausse (erreur de réglage, pas un robot) : on ne bloque pas les visiteurs,
        // le champ piège et le délai restent en place. L'administration signale une clé fausse (checkSecret).
        if (array_intersect(array('internal-error', 'invalid-input-secret', 'missing-input-secret'), $codes)) {
            error_log('Super Arfooo, Turnstile : ' . implode(', ', $codes));
            return array('ok' => null, 'codes' => $codes);
        }
        return array('ok' => (bool) $json['success'], 'codes' => $codes);
    }

    /**
     * Contrôle de la clé secrète depuis l'administration : Cloudflare répond « invalid-input-secret » à une mauvaise clé,
     * et « invalid-input-response » à une bonne clé accompagnée d'un faux jeton.
     * Retourne 'ok', 'bad_secret' ou 'unreachable'.
     */
    public static function checkSecret($secret)
    {
        $result = self::verifyTurnstile('XXXX.DUMMY.TOKEN.XXXX', $secret);
        if (array_intersect(array('invalid-input-secret', 'missing-input-secret'), $result['codes'])) {
            return 'bad_secret';
        }
        if ($result['ok'] === null) {
            return 'unreachable';
        }
        return 'ok'; // succès (clé de test de Cloudflare) ou jeton factice refusé avec une clé valable
    }

    /** L'adresse vient d'un service d'e-mails jetables (domaine ou sous-domaine de la liste, hors exceptions). */
    public static function isDisposableEmail($email)
    {
        if ((string) Config::get('blockDisposableEmails', '1') !== '1') {
            return false;
        }
        $at = strrpos((string) $email, '@');
        if ($at === false) {
            return false;
        }
        $domain = strtolower(trim(substr((string) $email, $at + 1)));
        $allowed = self::domainList((string) Config::get('disposableEmailExceptions', ''));
        if (isset($allowed[$domain])) {
            return false;
        }
        $list = self::disposableDomains();
        for ($d = $domain; strpos($d, '.') !== false; $d = substr($d, strpos($d, '.') + 1)) {
            if (isset($list[$d])) {
                return true;
            }
        }
        return false;
    }

    /** Nombre de domaines de la liste, pour l'administration. */
    public static function disposableCount()
    {
        return count(self::disposableDomains());
    }

    /** Domaines d'une zone de texte (un par ligne, ou séparés par des virgules ou des espaces), en minuscules. */
    public static function domainList($text)
    {
        $out = array();
        foreach (preg_split('/[\s,;]+/', strtolower((string) $text)) as $d) {
            $d = ltrim(trim($d), '@*.');
            if ($d !== '' && preg_match('/^[a-z0-9.-]+\.[a-z0-9-]+$/', $d)) {
                $out[$d] = true;
            }
        }
        return $out;
    }

    private static function disposableDomains()
    {
        if (self::$disposable === null) {
            $lines = @file(CODE_ROOT_DIR . self::DISPOSABLE_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            self::$disposable = $lines ? array_flip(array_map('strtolower', array_map('trim', $lines))) : array();
        }
        return self::$disposable;
    }

    private static function sign($time)
    {
        return hash_hmac('sha256', 'antispam|' . (int) $time, self::secret());
    }

    /** Clé de signature propre à chaque annuaire, tirée au hasard la première fois (sert aussi à SiteClaim). */
    public static function secret()
    {
        $secret = (string) Config::get('antispamSecret', '');
        if (strlen($secret) >= 32) {
            return $secret;
        }
        $secret = bin2hex(random_bytes(32));
        $table = Config::get('DB_PREFIX') . 'settings';
        $db = Database::getInstance();
        // Deux visiteurs au même instant : le premier enregistré gagne, et tous relisent la même clé.
        $db->sqlQuery("INSERT INTO `$table` (`key`, `value`) VALUES ('antispamSecret', ?)"
            . " ON DUPLICATE KEY UPDATE `value` = IF(LENGTH(`value`) >= 32, `value`, VALUES(`value`))", array($secret));
        Cacher::getInstance()->clean("tag", array("setting"));
        $stored = (string) $db->sqlGet("`value`", "`$table`", "`key` = 'antispamSecret'");
        $secret = strlen($stored) >= 32 ? $stored : $secret;
        Config::set('antispamSecret', $secret);
        return $secret;
    }
}
