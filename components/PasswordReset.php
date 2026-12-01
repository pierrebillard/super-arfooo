<?php
/**
 * Super Arfooo - mot de passe oublié : lien de réinitialisation (novembre 2026)
 *
 * Remplace l'envoi d'un nouveau mot de passe par e-mail. L'ancien procédé changeait le mot de passe dès la
 * demande : n'importe qui pouvait donc changer celui d'un autre en tapant son adresse, et si l'e-mail ne
 * partait pas le compte restait fermé, administrateur compris. Ici rien ne change tant que la personne n'a
 * pas ouvert le lien reçu et choisi elle-même son mot de passe.
 *
 * Le lien porte un jeton tiré au hasard, valable une heure et une seule fois. La base ne garde que son
 * empreinte (table verifications, type passwordReset) : la lire ne permet pas de fabriquer le lien.
 * Une seule demande par compte toutes les deux minutes.
 */
class PasswordReset
{
    const VALID_MINUTES = 60;
    const WAIT_SECONDS = 120;
    const MIN_LENGTH = 10;

    /**
     * Envoie le lien à l'adresse du compte.
     * @return string « sent », « wait » (demande trop rapprochée, rien n'est envoyé) ou « failed » (e-mail refusé)
     */
    public static function request($user)
    {
        $db = Database::getInstance();
        $table = Config::get('DB_PREFIX') . 'verifications';
        $id = (int) $user->userId;
        if ($db->sqlGet("SELECT COUNT(*) FROM $table WHERE type = 'passwordReset' AND itemId = '$id'"
                      . " AND creationDate > NOW() - INTERVAL " . self::WAIT_SECONDS . " SECOND")) {
            return 'wait';
        }
        // Une demande remplace la précédente ; les jetons périmés des autres comptes partent au passage
        $db->sqlQuery("DELETE FROM $table WHERE type = 'passwordReset' AND (itemId = '$id' OR creationDate < NOW() - INTERVAL 1 DAY)");
        $token = bin2hex(random_bytes(24));
        $db->sqlQuery("INSERT INTO $table (code, itemId, type, data) VALUES ('" . self::fingerprint($token) . "', '$id', 'passwordReset', '')");

        $link = Config::get('siteRootUrl') . AppRouter::getRewrittedUrl('/webmaster/resetPassword/' . $token, false);
        if (!Mailer::getInstance()->sendPasswordResetLink($user->email, $link)) {
            $db->sqlQuery("DELETE FROM $table WHERE type = 'passwordReset' AND itemId = '$id'");
            return 'failed';
        }
        return 'sent';
    }

    /** Compte désigné par un jeton encore valable, sinon null */
    public static function userFor($token)
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{48}$/', $token)) {
            return null;
        }
        $row = Database::getInstance()->sqlGetRow("SELECT itemId FROM " . Config::get('DB_PREFIX') . "verifications"
            . " WHERE code = '" . self::fingerprint($token) . "' AND type = 'passwordReset'"
            . " AND creationDate > NOW() - INTERVAL " . self::VALID_MINUTES . " MINUTE");
        $user = $row ? Model::factoryInstance('user')->findByPk((int) $row['itemId']) : null;
        return $user ? $user : null;
    }

    /** Enregistre le mot de passe choisi et retire le jeton : le lien ne sert qu'une fois */
    public static function finish($token, $user, $password)
    {
        Model::factoryInstance('user')->updateByPk(array('password' => PasswordHash::hash((string) $password), 'passwordChosen' => '1'), (int) $user->userId);
        Database::getInstance()->sqlQuery("DELETE FROM " . Config::get('DB_PREFIX') . "verifications"
            . " WHERE type = 'passwordReset' AND itemId = '" . (int) $user->userId . "'");
    }

    /** Empreinte du jeton, à la longueur de la colonne code (32 caractères) */
    private static function fingerprint($token)
    {
        return substr(hash('sha256', (string) $token), 0, 32);
    }
}
