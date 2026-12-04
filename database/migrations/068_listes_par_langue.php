<?php
/**
 * Super Arfooo - Migration 068 : listes publiques par langue (version 1.8.2)
 *
 * Réglage siteListsByLanguage (Réglages > Général) : '1' fait montrer à chaque langue de l'annuaire les seules fiches
 * inscrites dans cette langue (accueil, catégories et leurs compteurs, classements, lieux, recherche, mots-clés,
 * flux, plan du site), voir Lang::listsByLanguage. '0' par défaut : chaque langue liste toutes les fiches, comme
 * depuis la 1.7.0.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$settings = $prefix . 'settings';
if (!$db->sqlGetRow("SELECT `key` FROM `$settings` WHERE `key` = 'siteListsByLanguage'")) {
    if ($db->sqlQuery("INSERT INTO `$settings` (`key`, `value`) VALUES ('siteListsByLanguage', '0')") === false) {
        throw new RuntimeException("requête refusée : réglage siteListsByLanguage");
    }
}
