<?php
/**
 * Super Arfooo - limite des tentatives de connexion (administration, modération, espace webmaster)
 *
 * Écrit en novembre 2026 : rien ne freinait un robot qui essayait des mots de passe à la chaîne.
 * Deux compteurs, gardés une heure au plus dans cache/ (aucune table à créer, dossier fermé au web) :
 *  - par compte ET par adresse IP : 5 essais libres, puis une attente qui double à chaque échec
 *    (1, 2, 4, 8 minutes, 15 au plus). Lié à l'adresse IP, pour qu'un inconnu ne puisse pas bloquer
 *    le vrai propriétaire du compte en se trompant exprès à sa place ;
 *  - par adresse IP : 20 échecs en 15 minutes, tous comptes confondus, puis 15 minutes d'attente.
 * Pendant l'attente, aucun mot de passe n'est examiné, même le bon. Une connexion réussie remet le compteur
 * du compte à zéro.
 */
class LoginThrottle
{
    const WINDOW = 900;      // secondes : un échec plus ancien ne compte plus
    const FREE_TRIES = 5;    // essais libres par compte et par adresse IP
    const IP_MAX = 20;       // échecs par adresse IP sur la fenêtre

    /** Secondes d'attente avant un nouvel essai (0 : essai permis) */
    public static function lockedFor($role, $login, $ip)
    {
        $now = time();
        $wait = 0;
        $account = self::read(self::accountKey($role, $login, $ip), $now);
        if ($account['n'] >= self::FREE_TRIES) {
            $delay = min(self::WINDOW, 60 * pow(2, min(10, $account['n'] - self::FREE_TRIES)));
            $wait = max($wait, $account['t'] + $delay - $now);
        }
        $address = self::read(self::ipKey($ip), $now);
        if ($address['n'] >= self::IP_MAX) {
            $wait = max($wait, $address['t'] + self::WINDOW - $now);
        }
        return max(0, (int) $wait);
    }

    /** Note un échec de connexion */
    public static function fail($role, $login, $ip)
    {
        $now = time();
        foreach (array(self::accountKey($role, $login, $ip), self::ipKey($ip)) as $key) {
            $state = self::read($key, $now);
            @file_put_contents(self::file($key), json_encode(array('n' => $state['n'] + 1, 't' => $now)), LOCK_EX);
        }
        if (random_int(1, 50) === 1) {
            self::purge($now);
        }
    }

    /** Connexion réussie : le compteur du compte repart de zéro (celui de l'adresse IP suit sa fenêtre) */
    public static function clear($role, $login, $ip)
    {
        @unlink(self::file(self::accountKey($role, $login, $ip)));
    }

    private static function accountKey($role, $login, $ip)
    {
        return 'compte|' . $role . '|' . strtolower(trim((string) $login)) . '|' . $ip;
    }

    private static function ipKey($ip)
    {
        return 'ip|' . $ip;
    }

    private static function file($key)
    {
        return CODE_ROOT_DIR . 'cache/login_' . hash('sha256', $key) . '.json';
    }

    /** État d'un compteur : n échecs, t heure du dernier ; remis à zéro quand le dernier échec est trop ancien */
    private static function read($key, $now)
    {
        $file = self::file($key);
        $state = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
        if (!is_array($state) || !isset($state['n'], $state['t']) || $now - (int) $state['t'] > self::WINDOW) {
            return array('n' => 0, 't' => 0);
        }
        return array('n' => (int) $state['n'], 't' => (int) $state['t']);
    }

    /** Efface les compteurs de plus d'une heure */
    private static function purge($now)
    {
        foreach (glob(CODE_ROOT_DIR . 'cache/login_*.json') ?: array() as $file) {
            if ($now - (int) @filemtime($file) > 3600) {
                @unlink($file);
            }
        }
    }
}
