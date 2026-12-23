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
        // Nom de la première offre tel que l'annuairiste l'a réglé (« Tout Express... »), plus « Privilège » écrit en dur
        $first = self::packageName('privilege');
        if ($code === 'privilege' && $hours <= 0) {
            return _t('offer_privilege_pitch_nodelay');
        }
        if ($code === 'vip' && $days <= 0) {
            return sprintf(_t('offer_vip_pitch_nofeature'), $hours, $days, $first);
        }
        return sprintf(_t($key), $hours, $days, $first);
    }

    /**
     * Ce que l'offre payante apporte de plus qu'une fiche gratuite, pour le récapitulatif avant paiement.
     * Mêmes règles que la page des offres (WebmasterController::chooseSiteTypeAction) ; jamais un lien.
     */
    public static function highlights($package)
    {
        $lines = array(self::validation((int) $package['validationHours']));
        if (in_array($package['code'], array('privilege', 'vip', 'pro'), true)) {
            $lines[] = _t('offer_row_priority');
            $lines[] = _t('offer_row_proofreading');
        }
        if ((int) $package['featuredDays'] > 0) {
            $lines[] = sprintf(_t('offer_row_featured'), (int) $package['featuredDays']);
        }
        if ((string) $package['sensitiveThemesAllowed'] === '1' && (string) Config::get('freeSensitiveThemesAllowed', '0') !== '1') {
            $lines[] = _t('offer_row_sensitive');
        }
        $lines[] = _t('offer_row_lifetime');

        return $lines;
    }

    /**
     * Délai de validation affiché : « Validation sous 48 h », ou en jours quand il fait 3 jours ronds ou plus
     * (« Validation sous 60 jours » plutôt que « 1440 h »)
     */
    public static function validation($hours)
    {
        $hours = (int) $hours;
        if ($hours >= 72 && $hours % 24 === 0) {
            return sprintf(_t('offer_validation_days'), $hours / 24);
        }
        return sprintf(_t('offer_validation'), $hours);
    }

    /** Nom d'une offre payante d'après son code (« Privilège » si elle n'existe plus) */
    public static function packageName($code)
    {
        static $names = null;
        if ($names === null) {
            $names = array();
            foreach (Model::factoryInstance('package')->findAll(new Criteria()) as $p) {
                $names[$p['code']] = $p['name'];
            }
        }
        return isset($names[$code]) && $names[$code] !== '' ? $names[$code] : 'Privilège';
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
        return Lang::current() === 'en' ? number_format($n, 0, '.', ',') : number_format($n, 0, ',', "\u{202F}");
    }
}
