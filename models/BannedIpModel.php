<?php
/**
 * Super Arfooo - adresses IP interdites (motifs avec *)
 *
 * Réécrit en novembre 2026.
 * Le motif est protégé (preg_quote avec le séparateur) : un « # » ne casse plus le contrôle.
 */
class BannedIpModel extends Model
{
    protected $primaryKey = "banId";

    /**
     * L'adresse IP correspond-elle à un motif interdit ? « * » dans un motif remplace n'importe quelle suite de caractères.
     * Valeur vide : refusée.
     */
    function isBanned($ip)
    {
        if (empty($ip)) {
            return true;
        }
        foreach ($this->findAll(null, "remoteIp") as $row) {
            $pattern = "#^" . str_replace("\\*", ".*", preg_quote((string) $row['remoteIp'], "#")) . "$#i";
            if (preg_match($pattern, (string) $ip)) {
                return true;
            }
        }
        return false;
    }
}

class BannedIpRecord extends ModelRecord
{
}
