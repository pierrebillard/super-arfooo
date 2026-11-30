<?php
/**
 * Super Arfooo - cases d'ouverture d'une fiche : ouvert aux partenariats, aux articles invités,
 * site bientôt à vendre (novembre 2026)
 *
 * Préférences de contact du webmaster, pas du contenu : elles s'enregistrent tout de suite, même quand la
 * modification d'une fiche publiée attend la modération. Actives seulement si le réglage
 * partnershipSearchingEnabled l'est (Configurations) ; sinon les valeurs enregistrées ne changent pas.
 * Une fiche qui en coche au moins une affiche un bouton « Contacter le webmaster » ; le formulaire de
 * contact refuse les autres fiches.
 */
class SiteOpenings
{
    /** Colonne de la table sites => clé du texte affiché sur la fiche */
    const FIELDS = array(
        'searchPartnership' => 'siteDetails_open_partnership',
        'openToGuestPosts'  => 'siteDetails_open_guest_posts',
        'forSaleSoon'       => 'siteDetails_for_sale',
    );

    public static function enabled()
    {
        return (bool) Config::get('partnershipSearchingEnabled');
    }

    /** Valeurs des cases envoyées par le formulaire : colonne => '0' ou '1' */
    public static function fromRequest($request)
    {
        $values = array();
        foreach (array_keys(self::FIELDS) as $field) {
            $values[$field] = empty($request->$field) ? '0' : '1';
        }
        return $values;
    }

    /** Recopie les cases du formulaire dans l'enregistrement de la fiche (rien si le réglage est inactif) */
    public static function apply($site, $request)
    {
        if (!self::enabled()) {
            return;
        }
        foreach (self::fromRequest($request) as $field => $value) {
            $site->$field = $value;
        }
    }

    /** Enregistre tout de suite les cases d'une fiche (modification d'une fiche publiée) */
    public static function saveNow($siteId, $request)
    {
        if (self::enabled()) {
            Model::factoryInstance('site')->updateByPk(self::fromRequest($request), (int) $siteId);
        }
    }

    /** La fiche accepte-t-elle d'être contactée (au moins une case cochée, réglage actif) ? */
    public static function contactable($site)
    {
        if (!self::enabled() || empty($site)) {
            return false;
        }
        foreach (array_keys(self::FIELDS) as $field) {
            if (!empty($site->$field) && $site->$field != '0') {
                return true;
            }
        }
        return false;
    }
}
