<?php
/**
 * Super Arfooo - Migration 070 : bouton PayPal encaissé par Stripe (version 1.9.0)
 *
 * paymentprocessors.paypalButton : '1' ajoute un bouton PayPal à côté du bouton Carte bancaire. PayPal doit être
 * activé dans le compte Stripe. '0' par défaut : l'annuaire garde le seul bouton Carte bancaire.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$table = $prefix . 'paymentprocessors';
if (!$db->sqlGetRow("SHOW COLUMNS FROM `$table` WHERE Field = 'paypalButton'")) {
    if ($db->sqlQuery("ALTER TABLE `$table` ADD COLUMN `paypalButton` enum('0','1') NOT NULL DEFAULT '0' AFTER `taxBehavior`") === false) {
        throw new RuntimeException("requête refusée : ajout de la colonne paypalButton");
    }
}
