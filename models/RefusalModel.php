<?php
/**
 * Super Arfooo - nombre de fiches refusées par chaque modérateur
 *
 * Réécrit en novembre 2026.
 */
class RefusalModel extends Model
{
    protected $primaryKey = "moderatorId";

    /** Ajoute $count refus au compteur du modérateur */
    function updateRefusedSitesCount($moderatorId, $count)
    {
        $this->updateByPk(array("_refusedSitesCount" => "refusedSitesCount + " . (int) $count), $moderatorId);
        Cacher::getInstance()->clean("tag", array("refusal"));
    }
}

class RefusalRecord extends ModelRecord
{
}
