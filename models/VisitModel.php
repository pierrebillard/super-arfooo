<?php
/**
 * Super Arfooo - visites déjà comptées (une par adresse IP, type et élément sur une durée)
 *
 * Réécrit en novembre 2026.
 * Le nombre d'heures est converti en nombre avant d'entrer dans la requête (l'ancien code le faisait après).
 */
class VisitModel extends Model
{
    /**
     * Cette adresse IP a-t-elle déjà été comptée pour ce type ($id : élément précis) depuis $hours heures ?
     * Les visites plus anciennes du même type sont effacées au passage.
     */
    function exists($ip, $type, $id, $hours)
    {
        $hours = (int) $hours;
        $old = new Criteria();
        $old->add("type", $type);
        // La date seule d'un côté de la comparaison : MySQL peut se servir de son index
        $old->add("ts < DATE_SUB(NOW(), INTERVAL $hours HOUR)");
        $this->del($old);

        $seen = (new Criteria())->add("ip", $ip)->add("type", $type);
        $id && $seen->add("id", $id);
        return $this->getCount($seen) > 0;
    }
}

class VisitRecord extends ModelRecord
{
}
