<?php
/**
 * Super Arfooo - case « Pas d'adresse ouverte au public » d'une fiche
 *
 * Un site en ligne, ou qui travaille chez ses clients, n'a souvent ni adresse à publier ni téléphone. Quand le
 * webmaster coche la case, la rubrique GEO / Local SEO du score n'est ni affichée ni comptée (QualityScoreCalculator) :
 * la note se calcule sur les autres rubriques.
 * Comme les cases d'ouverture (SiteOpenings), c'est une précision sur l'activité, pas du contenu : elle
 * s'enregistre tout de suite, même quand la modification d'une fiche publiée attend la modération.
 */
class SitePublicAddress
{
    const FIELD = 'noPublicAddress';

    /** Valeur envoyée par le formulaire : '1' si la case est cochée, sinon '0' */
    public static function fromRequest($request)
    {
        $field = self::FIELD;
        return empty($request->$field) ? '0' : '1';
    }

    /** Recopie la case dans l'enregistrement de la fiche */
    public static function apply($site, $request)
    {
        $field = self::FIELD;
        $site->$field = self::fromRequest($request);
    }

    /** Enregistre tout de suite la case d'une fiche publiée, puis sa note */
    public static function saveNow($siteId, $request)
    {
        Model::factoryInstance('site')->updateByPk(array(self::FIELD => self::fromRequest($request)), (int) $siteId);
        (new QualityScoreCalculator())->recalculateOne((int) $siteId);
    }
}
