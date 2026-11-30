<?php
/**
 * Super Arfooo - adresses e-mail interdites (motifs avec *)
 *
 * Réécrit en novembre 2026.
 * Le motif est protégé (preg_quote avec le séparateur) : un « # » ne casse plus le contrôle.
 */
class BannedEmailModel extends Model
{
    protected $primaryKey = "banId";

    /**
     * L'adresse e-mail correspond-elle à un motif interdit ? « * » dans un motif remplace n'importe quelle suite de caractères.
     * Valeur vide : refusée.
     */
    function isBanned($email)
    {
        if (empty($email)) {
            return true;
        }
        foreach ($this->findAll(null, "email") as $row) {
            $pattern = "#^" . str_replace("\\*", ".*", preg_quote((string) $row['email'], "#")) . "$#i";
            if (preg_match($pattern, (string) $email)) {
                return true;
            }
        }
        return false;
    }
}

class BannedEmailRecord extends ModelRecord
{
}
