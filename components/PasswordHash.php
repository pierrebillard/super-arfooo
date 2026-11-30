<?php
/**
 * Super Arfooo - Mots de passe
 *
 * Arfooo stockait des MD5 sans sel. Les nouveaux mots de passe sont hachés avec
 * password_hash() ; les anciens MD5 restent acceptés une fois, puis sont convertis
 * automatiquement à la connexion suivante (needsRehash).
 */
class PasswordHash
{
    public static function hash($plain)
    {
        return password_hash((string) $plain, PASSWORD_DEFAULT);
    }

    /**
     * Vérifie un mot de passe en clair contre la valeur stockée (moderne ou MD5 historique).
     */
    public static function verify($plain, $stored)
    {
        $stored = (string) $stored;
        if ($stored === '') {
            return false;
        }
        if (self::isLegacy($stored)) {
            return hash_equals(strtolower($stored), md5((string) $plain));
        }
        return password_verify((string) $plain, $stored);
    }

    public static function isLegacy($stored)
    {
        return (bool) preg_match('/^[a-f0-9]{32}$/i', (string) $stored);
    }

    public static function needsRehash($stored)
    {
        return self::isLegacy($stored) || password_needs_rehash((string) $stored, PASSWORD_DEFAULT);
    }

    /**
     * Clé secrète propre à l'installation, dérivée de la configuration de la base
     * (jamais affichée ni envoyée) : sert à signer le cookie « se souvenir de moi ».
     */
    public static function secret()
    {
        return hash('sha256', 'arfooo-remember|' . Config::get('DB_NAME') . '|' . Config::get('DB_PASS') . '|' . Config::get('DB_PREFIX'));
    }

    /**
     * Jeton « se souvenir de moi » : identifiant + signature liée au mot de passe actuel.
     * Changer de mot de passe invalide tous les jetons existants.
     */
    public static function rememberToken($userId, $storedHash)
    {
        $userId = (int) $userId;
        return $userId . '.' . hash_hmac('sha256', $userId . '|' . $storedHash, self::secret());
    }

    public static function checkRememberToken($token, $storedHash, $userId)
    {
        return is_string($token) && hash_equals(self::rememberToken($userId, $storedHash), $token);
    }
}
