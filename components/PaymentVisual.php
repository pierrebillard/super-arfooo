<?php
/**
 * Super Arfooo - image d'un article sur la page de paiement de Stripe (novembre 2026)
 *
 * Les images sont livrées dans templates/arfooo/images/payment/ : une par emplacement publicitaire
 * (slot-home.png, slot-category.png...) et une pour les offres d'inscription (offer.png).
 * Stripe va chercher l'image lui-même : l'adresse doit être joignable depuis Internet. Sur un annuaire
 * local (localhost, adresse privée), aucune image n'est envoyée plutôt qu'une adresse que Stripe ne peut pas lire.
 */
class PaymentVisual
{
    const DIR = '/templates/arfooo/images/payment/';

    /** Adresse complète de l'image, ou une chaîne vide si elle n'existe pas ou si le site n'est pas public */
    public static function url($file)
    {
        $file = basename((string) $file);
        if ($file === '' || !is_file(CODE_ROOT_DIR . ltrim(self::DIR, '/') . $file)) {
            return '';
        }
        $root = parse_url((string) Config::get('siteRootUrl'));
        $host = isset($root['host']) ? strtolower($root['host']) : '';
        if (!self::isPublicHost($host)) {
            return '';
        }
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . $host
            . (isset($root['port']) ? ':' . $root['port'] : '');

        return $origin . AppRouter::getResourceUrl(self::DIR . $file);
    }

    /** Image d'un emplacement publicitaire (code « home », « category », « site », « categorySponsor ») */
    public static function slot($code)
    {
        return self::url('slot-' . preg_replace('/[^A-Za-z]/', '', (string) $code) . '.png');
    }

    /** Image des offres d'inscription payantes */
    public static function offer()
    {
        return self::url('offer.png');
    }

    private static function isPublicHost($host)
    {
        if ($host === '' || $host === 'localhost' || preg_match('/\.(localhost|local|test|internal)$/', $host)) {
            return false;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return (bool) filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }

        return strpos($host, '.') !== false;
    }
}
