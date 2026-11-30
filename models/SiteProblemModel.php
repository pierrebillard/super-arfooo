<?php
/**
 * Super Arfooo - signalements de problème sur une fiche (spam, mauvaise catégorie...)
 *
 * Réécrit en novembre 2026.
 */
class SiteProblemModel extends Model
{
    protected $primaryKey = "problemId";

    /** Aucun contrôle supplémentaire : message d'erreur vide */
    function validate()
    {
        return '';
    }
}

class SiteProblemRecord extends ModelRecord
{
}
