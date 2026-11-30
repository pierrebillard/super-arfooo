<?php
/**
 * Super Arfooo - Migration 051 : case « Pas d'adresse ouverte au public »
 *
 * Nouvelle colonne sites.noPublicAddress (0 par défaut, donc rien ne change pour les fiches déjà inscrites).
 * Cochée dans le formulaire de la fiche, elle retire la rubrique GEO / Local SEO du score (components/SitePublicAddress.php,
 * components/QualityScoreCalculator.php). Aucune note ne change tant que la case n'est pas cochée.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$sites = $prefix . 'sites';
if (!$db->sqlGetRow("SHOW COLUMNS FROM `$sites` WHERE Field = 'noPublicAddress'")) {
    $after = $db->sqlGetRow("SHOW COLUMNS FROM `$sites` WHERE Field = 'areaServed'") ? " AFTER `areaServed`" : "";
    if ($db->sqlQuery("ALTER TABLE `$sites` ADD COLUMN `noPublicAddress` tinyint(1) unsigned NOT NULL DEFAULT 0$after") === false) {
        throw new RuntimeException("requête refusée : ajout de la colonne noPublicAddress");
    }
}
