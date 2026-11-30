<?php
/**
 * Super Arfooo - variables utilisables dans les e-mails (remplacées à l'envoi par components/Mailer.php),
 * proposées en boutons au-dessus des zones de texte de l'administration et de la modération
 *
 * Écrit en novembre 2026 (ces boutons étaient recopiés dans quatre gabarits).
 */
class EmailCodes
{
    /**
     * Variables réparties sur deux lignes de boutons
     * @param bool $withSiteType ajoute « site type » (gratuit ou payant), absent des messages de décision
     * @return array
     */
    public static function rows($withSiteType = true)
    {
        $first = array("url site", "site name", "url site details", "description of the site");
        if ($withSiteType) {
            $first[] = "site type";
        }
        return array($first, array("name of the category", "name of directory", "url of your directory"));
    }
}
