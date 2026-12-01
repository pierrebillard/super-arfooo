<?php
/**
 * Super Arfooo - Migration 063 : mot de passe choisi ou non (version 1.5.1)
 *
 * users.passwordChosen vaut '0' pour un compte créé avec Google ou Facebook : son mot de passe est aléatoire et
 * jamais montré. Le webmaster en choisit un depuis « Mes sites » sans qu'on lui demande le mot de passe actuel,
 * qu'il ne connaît pas. Les comptes existants gardent '1'.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$users = $prefix . 'users';
if (!$db->sqlGetRow("SHOW COLUMNS FROM `$users` WHERE Field = 'passwordChosen'")) {
    if ($db->sqlQuery("ALTER TABLE `$users` ADD COLUMN `passwordChosen` enum('0','1') NOT NULL DEFAULT '1' AFTER `password`") === false) {
        throw new RuntimeException("requête refusée : ajout de la colonne passwordChosen");
    }
}
