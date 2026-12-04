<?php
/**
 * Super Arfooo - Migration 065 : annuaire en plusieurs langues (version 1.7.0)
 *
 * - réglage « languages » : langues actives, séparées par des virgules, dans l'ordre du sélecteur de langue.
 *   Il reprend la langue de l'annuaire (réglage « language », qui reste la langue par défaut) : un annuaire mis
 *   à jour reste dans sa seule langue, sans préfixe d'adresse ni sélecteur, tant que l'administrateur n'en ajoute
 *   pas une autre ;
 * - sites.language : langue de l'inscription d'une fiche (une fiche n'existe que dans sa langue) ;
 * - users.language : langue de la page d'inscription d'un compte (langue de ses e-mails).
 * Les fiches et les comptes existants reçoivent la langue de l'annuaire.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$settings = $prefix . 'settings';
$language = (string) $db->sqlGet("SELECT `value` FROM `$settings` WHERE `key` = 'language'");
$language = preg_match('/^[a-z]{2}$/', $language) ? $language : 'fr';
if (!$db->sqlGetRow("SELECT `key` FROM `$settings` WHERE `key` = 'languages'")) {
    if ($db->sqlQuery("INSERT INTO `$settings` (`key`, `value`) VALUES ('languages', '$language')") === false) {
        throw new RuntimeException("requête refusée : réglage languages");
    }
}

foreach (array('sites' => 'categoryId', 'users' => 'role') as $table => $after) {
    $name = $prefix . $table;
    if (!$db->sqlGetRow("SHOW COLUMNS FROM `$name` WHERE Field = 'language'")) {
        if ($db->sqlQuery("ALTER TABLE `$name` ADD COLUMN `language` char(2) DEFAULT NULL AFTER `$after`") === false) {
            throw new RuntimeException("requête refusée : ajout de la colonne $table.language");
        }
        if ($db->sqlQuery("UPDATE `$name` SET `language` = '$language' WHERE `language` IS NULL") === false) {
            throw new RuntimeException("requête refusée : langue des lignes de $table");
        }
    }
}
// Plan du site d'une langue : les fiches validées de cette langue
$sites = $prefix . 'sites';
if (!$db->sqlGetRow("SHOW INDEX FROM `$sites` WHERE Key_name = 'language_status'")) {
    if ($db->sqlQuery("ALTER TABLE `$sites` ADD KEY `language_status` (`language`,`status`)") === false) {
        throw new RuntimeException("requête refusée : index language_status");
    }
}
