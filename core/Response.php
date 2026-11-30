<?php
/**
 * Super Arfooo - réponse envoyée au navigateur : cookies
 *
 * Réécrit en novembre 2026.
 */
class Response extends CoreObject
{
    private static $instance = null;

    /** @return Response */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    /**
     * Cookie limité au dossier de l'annuaire ($path pour un autre chemin), illisible par JavaScript
     * (HttpOnly), non envoyé par les requêtes qu'un autre site déclenche en arrière-plan (SameSite=Lax),
     * réservé au HTTPS quand le site l'utilise. $expire dans le passé : le cookie est supprimé.
     */
    public function setCookie($name, $value, $expire = 0, $path = null)
    {
        if ($path === null) {
            $path = preg_replace("#^https?://[^/]+#i", "", (string) Config::get("siteRootUrl"));
        }
        setcookie($name, (string) $value, array(
            "expires"  => (int) $expire,
            "path"     => $path !== "" ? $path : "/",
            "secure"   => self::isHttps(),
            "httponly" => true,
            "samesite" => "Lax",
        ));
    }

    /** La page est-elle servie en HTTPS (directement ou derrière un proxy qui le signale) ? */
    public static function isHttps()
    {
        return (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
    }
}
