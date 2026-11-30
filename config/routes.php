<?php
/**
 * Super Arfooo - partie de l'annuaire qui traite une adresse, d'après son début (core/Router.php).
 * La première règle qui s'applique l'emporte : la règle générale reste donc la dernière.
 *
 * Réécrit en novembre 2026.
 */
$routes = array(
    "^admin/.*" => array("executeDir" => "admin"),             // administration
    "^moderation/.*" => array("executeDir" => "moderation"),   // modération
    ".*" => array("executeDir" => ""),                         // pages publiques et espace webmaster
);
