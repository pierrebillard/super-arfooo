<?php
/**
 * Super Arfooo - mots de recherche interdits dans le nuage de tags (motifs avec *)
 *
 * Réécrit en novembre 2026.
 * Le motif est protégé (preg_quote avec le séparateur) : un « # » ne casse plus le contrôle.
 */
class BannedTagModel extends Model
{
    protected $primaryKey = "banId";

    /**
     * Le mot correspond-il à un motif interdit ? « * » dans un motif remplace n'importe quelle suite de caractères.
     * Valeur vide : refusée.
     */
    function isBanned($tag)
    {
        if (empty($tag)) {
            return true;
        }
        foreach ($this->findAll(null, "tag") as $row) {
            $pattern = "#^" . str_replace("\\*", ".*", preg_quote((string) $row['tag'], "#")) . "$#i";
            if (preg_match($pattern, (string) $tag)) {
                return true;
            }
        }
        return false;
    }
}

class BannedTagRecord extends ModelRecord
{
}
