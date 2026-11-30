<?php
/**
 * Super Arfooo - clics vers les sites inscrits
 *
 * Réécrit en novembre 2026.
 */
class HitModel extends Model
{
    protected $primaryKey = "hitId";

    /** Efface tous les clics et remet les compteurs des fiches à zéro */
    function removeAll()
    {
        $all = new Criteria();
        $this->del($all);
        $this->site->update(array("visitsCount" => 0), $all);
    }

    /** Note un clic, ajoute 1 au compteur de la fiche et recalcule sa note de qualité */
    function insertHit($remoteIp, $siteId)
    {
        $hit = new HitRecord();
        $hit->fromArray(array("remoteIp" => $remoteIp, "siteId" => $siteId));
        $hit->save();
        $this->site->updateByPk(array('_visitsCount' => 'visitsCount + 1'), $siteId);
        $calculator = new QualityScoreCalculator();
        $calculator->recalculateOne((int) $siteId);
    }
}

class HitRecord extends ModelRecord
{
}
