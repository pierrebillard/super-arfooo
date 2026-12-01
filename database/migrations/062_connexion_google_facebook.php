<?php
/**
 * Super Arfooo - Migration 062 : connexion avec un compte Google ou Facebook (version 1.5.0)
 *
 * - users.googleId et users.facebookId : identifiant du compte Google ou Facebook relié au compte du webmaster
 *   (vides par défaut ; un même identifiant ne peut servir qu'à un seul compte).
 * - Réglages googleClientId, googleClientSecret, facebookAppId, facebookAppSecret, vides : les boutons
 *   « Continuer avec Google » et « Continuer avec Facebook » n'apparaissent qu'une fois l'application réglée dans
 *   Réglages > Connexion avec Google et Facebook (components/SocialLogin.php).
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$users = $prefix . 'users';
foreach (array('googleId' => 'email', 'facebookId' => 'googleId') as $column => $afterColumn) {
    if (!$db->sqlGetRow("SHOW COLUMNS FROM `$users` WHERE Field = '$column'")) {
        $after = $db->sqlGetRow("SHOW COLUMNS FROM `$users` WHERE Field = '$afterColumn'") ? " AFTER `$afterColumn`" : "";
        if ($db->sqlQuery("ALTER TABLE `$users` ADD COLUMN `$column` varchar(64) NULL DEFAULT NULL$after") === false) {
            throw new RuntimeException("requête refusée : ajout de la colonne $column");
        }
    }
    if (!$db->sqlGetRow("SHOW INDEX FROM `$users` WHERE Key_name = '$column'")) {
        if ($db->sqlQuery("ALTER TABLE `$users` ADD UNIQUE KEY `$column` (`$column`)") === false) {
            throw new RuntimeException("requête refusée : index de la colonne $column");
        }
    }
}

$settings = $prefix . 'settings';
foreach (array('googleClientId', 'googleClientSecret', 'facebookAppId', 'facebookAppSecret') as $key) {
    if ($db->sqlQuery("INSERT INTO `$settings` (`key`, `value`) SELECT '$key', '' FROM DUAL"
        . " WHERE NOT EXISTS (SELECT 1 FROM `$settings` WHERE `key` = '$key')") === false) {
        throw new RuntimeException("requête refusée : réglage $key");
    }
}
