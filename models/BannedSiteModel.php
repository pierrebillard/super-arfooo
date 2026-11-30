<?php
/**
 * Super Arfooo - adresses de sites interdites (motifs avec *)
 *
 * Réécrit en novembre 2026.
 * Le motif est protégé (preg_quote avec le séparateur) : un « # » ne casse plus le contrôle.
 */
class BannedSiteModel extends Model
{
    protected $primaryKey = "banId";

    /**
     * L'adresse du site correspond-elle à un motif interdit ? « * » dans un motif remplace n'importe quelle suite de caractères.
     * Valeur vide : refusée.
     */
    function isBanned($site)
    {
        if (empty($site)) {
            return true;
        }
        foreach ($this->findAll(null, "site") as $row) {
            $pattern = "#^" . str_replace("\\*", ".*", preg_quote((string) $row['site'], "#")) . "$#i";
            if (preg_match($pattern, (string) $site)) {
                return true;
            }
        }
        return false;
    }
}

class BannedSiteRecord extends ModelRecord
{
}
