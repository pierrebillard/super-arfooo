<?php
/**
 * Super Arfooo - revendication d'une fiche ajoutée par l'annuaire
 *
 * Écrit en décembre 2026. Une fiche « non revendiquée » (colonne sites.unclaimed = '1') a été ajoutée par
 * l'annuairiste, sans webmaster. Son lien sortant est en nofollow et la fiche porte un bouton « C'est votre site ?
 * Revendiquez cette fiche ». Le propriétaire, connecté à son compte webmaster, prouve qu'il tient le site par l'un
 * de ces trois moyens :
 *  - une balise <meta name="super-arfooo-verification" content="CODE"> dans la page d'accueil ;
 *  - un fichier super-arfooo-CODE.txt à la racine du site, qui contient CODE ;
 *  - un lien reçu à une adresse e-mail du domaine du site (contact@domaine.fr...), valable 48 heures.
 * Le code dépend de la fiche et du compte : il ne sert à personne d'autre. Rien n'est stocké avant la réussite.
 * Une fois prouvée, la fiche passe sur le compte du webmaster, son lien redevient suivi et l'annuairiste est prévenu.
 */
class SiteClaim
{
    const META_NAME = 'super-arfooo-verification';
    const EMAIL_HOURS = 48;

    /** La fiche peut-elle être revendiquée ? (ajoutée par l'annuaire, publiée, sans webmaster) */
    public static function isClaimable($site)
    {
        $get = function ($k) use ($site) {
            return is_array($site) ? ($site[$k] ?? null) : ($site->$k ?? null);
        };
        return (string) $get('unclaimed') === '1' && (string) $get('status') === 'validated' && (int) $get('webmasterId') === 0;
    }

    /** Code de vérification de cette fiche pour ce compte (20 caractères hexadécimaux) */
    public static function code($siteId, $userId)
    {
        return substr(hash_hmac('sha256', 'claim|' . (int) $siteId . '|' . (int) $userId, AntiSpam::secret()), 0, 20);
    }

    /** Domaine du site, sans « www. », en minuscules ; chaîne vide si l'adresse est illisible */
    public static function domain($url)
    {
        $host = strtolower((string) parse_url((string) $url, PHP_URL_HOST));
        return preg_replace('/^www\./', '', $host);
    }

    /** Racine du site (schéma + hôte), pour lire l'accueil et le fichier */
    private static function root($url)
    {
        $p = parse_url((string) $url);
        if (empty($p['host'])) {
            return '';
        }
        return (isset($p['scheme']) && $p['scheme'] === 'http' ? 'http' : 'https') . '://' . $p['host'];
    }

    /**
     * La balise est-elle dans la page d'accueil, ou le fichier à la racine ? $method : « meta » ou « file ».
     * Retourne true si la preuve est trouvée.
     */
    public static function check($site, $userId, $method)
    {
        $root = self::root($site->url);
        if ($root === '' || !HttpClient::isPublicUrl($root)) {
            return false;
        }
        $code = self::code($site->siteId, $userId);
        $client = new HttpClient();
        if ($method === 'file') {
            $r = $client->read($root . '/super-arfooo-' . $code . '.txt', array('max' => 4096));
            return $r['code'] === 200 && is_string($r['body']) && strpos($r['body'], $code) !== false;
        }
        // La page d'accueil indiquée sur la fiche, puis la racine du domaine si elle est différente
        foreach (array_unique(array((string) $site->url, $root . '/')) as $page) {
            $r = $client->read($page, array('max' => 600000));
            if ($r['code'] === 200 && is_string($r['body']) && self::hasMeta($r['body'], $code)) {
                return true;
            }
        }
        return false;
    }

    /** Balise de vérification présente, avec le bon code, dans un document HTML */
    public static function hasMeta($html, $code)
    {
        if (!preg_match_all('#<meta\b[^>]*>#i', (string) $html, $tags)) {
            return false;
        }
        foreach ($tags[0] as $tag) {
            if (preg_match('#\bname\s*=\s*["\']?' . preg_quote(self::META_NAME, '#') . '["\'\s/>]#i', $tag)
                && preg_match('#\bcontent\s*=\s*["\']?\s*' . preg_quote($code, '#') . '\s*["\'\s/>]#i', $tag)) {
                return true;
            }
        }
        return false;
    }

    /** Adresse e-mail acceptable pour ce site : au domaine du site (ou à l'un de ses sous-domaines) */
    public static function emailMatchesSite($email, $site)
    {
        $email = trim((string) $email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n,;<>]/', $email)) {
            return false;
        }
        $domain = self::domain($site->url);
        $emailDomain = strtolower(substr(strrchr($email, '@'), 1));
        return $domain !== '' && ($emailDomain === $domain || substr($emailDomain, -strlen('.' . $domain)) === '.' . $domain);
    }

    /** Jeton du lien envoyé par e-mail : fiche, compte, adresse et échéance, signés */
    public static function emailToken($siteId, $userId, $email, $expires = null)
    {
        $expires = $expires === null ? time() + self::EMAIL_HOURS * 3600 : (int) $expires;
        $payload = (int) $siteId . '.' . (int) $userId . '.' . $expires;
        $sig = substr(hash_hmac('sha256', 'claim-mail|' . $payload . '|' . strtolower(trim($email)), AntiSpam::secret()), 0, 32);
        return $payload . '.' . $sig . '.' . rtrim(strtr(base64_encode(strtolower(trim($email))), '+/', '-_'), '=');
    }

    /**
     * Jeton reçu par e-mail : array(siteId, userId, email) s'il est intact et pas expiré, sinon null.
     */
    public static function readEmailToken($token)
    {
        $parts = explode('.', (string) $token);
        if (count($parts) !== 5) {
            return null;
        }
        list($siteId, $userId, $expires, $sig, $mail) = $parts;
        $email = base64_decode(strtr($mail, '-_', '+/'), true);
        if (!ctype_digit($siteId) || !ctype_digit($userId) || !ctype_digit($expires) || $email === false || (int) $expires < time()) {
            return null;
        }
        $expected = self::emailToken($siteId, $userId, $email, $expires);
        return hash_equals($expected, (string) $token) ? array((int) $siteId, (int) $userId, $email) : null;
    }

    /**
     * La fiche passe sur le compte du webmaster : lien suivi, adresse du compte, annuairiste prévenu.
     * $how : « meta », « file » ou « email ».
     */
    public static function assign($site, $user, $how)
    {
        $site->webmasterId = (int) $user->userId;
        $site->unclaimed = '0';
        $site->webmasterEmail = (string) $user->email;
        $site->save();
        try {
            $link = Config::get('siteRootUrl');
            // E-mail à l'administrateur : dans la langue par défaut de l'annuaire, quelle que soit la page
            Lang::using(Lang::default(), function () use ($site, $user, $how, $link) {
                Mailer::getInstance()->sendEmailToAdmin(
                    sprintf(_t('claim_admin_subject'), $site->siteTitle),
                    '<p>' . sprintf(_t('claim_admin_body'), htmlspecialchars((string) $site->siteTitle, ENT_QUOTES, 'UTF-8'),
                        htmlspecialchars((string) $site->url, ENT_QUOTES, 'UTF-8'), htmlspecialchars((string) $user->email, ENT_QUOTES, 'UTF-8'),
                        _t('claim_method_' . $how)) . '</p>'
                    . '<p><a href="' . htmlspecialchars(rtrim((string) $link, '/') . '/admin', ENT_QUOTES, 'UTF-8') . '">' . _t('claim_admin_link') . '</a></p>');
            });
        } catch (Throwable $e) {
            // La revendication est faite ; un e-mail qui ne part pas ne doit pas l'annuler
        }
    }
}
