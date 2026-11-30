<?php
/**
 * Super Arfooo - phrases publiques des offres, fidèles aux réglages (novembre 2026)
 *
 * Avant, elles étaient figées dans les fichiers de langue : « validée sous 24 h » quel que soit le délai réglé,
 * « 30 jours à la une » même à 0 jour, « relue par un humain » même avec la validation automatique, « 800 à 6 000
 * caractères » quelles que soient les longueurs réglées. Utilisé par la page des offres, le choix du paiement et la
 * page de paiement Stripe.
 */
class OfferText
{
    /** Phrase de présentation d'une offre ($package : ligne de la table packages, null pour l'offre gratuite) */
    public static function pitch($code, $package = null)
    {
        if ($code === 'free') {
            return _t(self::humanReview() ? 'offer_free_pitch' : 'offer_free_pitch_checked');
        }
        $key = 'offer_' . $code . '_pitch';
        if (_t($key) === $key) {
            return '';   // offre créée par l'annuairiste : pas de phrase toute faite
        }
        $hours = $package ? (int) $package['validationHours'] : 0;
        $days = $package ? (int) $package['featuredDays'] : 0;
        if ($code === 'privilege' && $hours <= 0) {
            return _t('offer_privilege_pitch_nodelay');
        }
        if ($code === 'vip' && $days <= 0) {
            return _t('offer_vip_pitch_nofeature');
        }
        return sprintf(_t($key), $hours, $days);
    }

    /** Une fiche gratuite est-elle relue par un humain avant publication ? */
    public static function humanReview()
    {
        $all = Config::getAll();
        return (string) (isset($all['automaticSiteValidation']) ? $all['automaticSiteValidation'] : '0') !== '1'
            && (string) (isset($all['freeAutoValidationEnabled']) ? $all['freeAutoValidationEnabled'] : '0') !== '1';
    }

    /** Ligne « Description de 800 à 6 000 caractères », avec les longueurs réglées */
    public static function descriptionRow()
    {
        $min = (int) Config::get('minSiteDescriptionLength');
        $max = (int) Config::get('siteDescriptionMaxLength');
        return $min > 0 ? sprintf(_t('offer_row_description'), self::chars($min), self::chars($max))
                        : sprintf(_t('offer_row_description_max'), self::chars($max));
    }

    /** Nombre de caractères lisible : « 6 000 » (espace fine) ou « 6,000 » */
    public static function chars($n)
    {
        return Config::get('language') === 'en' ? number_format($n, 0, '.', ',') : number_format($n, 0, ',', "\u{202F}");
    }
}
