<?php
/**
 * Super Arfooo - Migration 069 : vérification du badge quand le site refuse le robot de l'annuaire (version 1.8.4)
 *
 * Réglage pageReaderUrl (Réglages > Général > Inscription des sites) : adresse d'un service qui lit une page dans un
 * vrai navigateur et renvoie son code HTML, « [url] » remplacé par l'adresse de la page. L'annuaire s'en sert quand
 * un site refuse son robot (pare-feu de WordPress.com, Cloudflare...) pour y chercher le badge ou le lien retour, et
 * pour savoir si le site répond. Vide par défaut : rien ne change.
 * sites.backlinkCheckBlocked : accueil du site dont le badge n'a pas pu être cherché, le site refusant le robot. La
 * file des fiches en attente le dit au modérateur, qui peut confirmer le badge lui-même (SiteModeration::confirmBadge).
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$settings = $prefix . 'settings';
if (!$db->sqlGetRow("SELECT `key` FROM `$settings` WHERE `key` = 'pageReaderUrl'")) {
    if ($db->sqlQuery("INSERT INTO `$settings` (`key`, `value`) VALUES ('pageReaderUrl', '')") === false) {
        throw new RuntimeException("requête refusée : réglage pageReaderUrl");
    }
}

$sites = $prefix . 'sites';
if (!$db->sqlGetRow("SHOW COLUMNS FROM `$sites` WHERE Field = 'backlinkCheckBlocked'")) {
    if ($db->sqlQuery("ALTER TABLE `$sites` ADD COLUMN `backlinkCheckBlocked` varchar(255) DEFAULT NULL AFTER `autoValidationBlocked`") === false) {
        throw new RuntimeException("requête refusée : ajout de la colonne backlinkCheckBlocked");
    }
}
