<?php
/**
 * Super Arfooo - Migration 067 : TVA calculée par Stripe Tax (version 1.8.0)
 *
 * paymentprocessors.automaticTax : '1' demande à Stripe de calculer la taxe à chaque paiement (Stripe Tax doit être
 * activé dans le compte Stripe, avec les inscriptions fiscales de l'éditeur). '0' par défaut : rien ne change.
 * paymentprocessors.managedPayments : '1' fait de Stripe le vendeur (Managed Payments) : il calcule, collecte, déclare
 * et reverse la taxe, sans inscription fiscale de l'éditeur. L'emporte sur automaticTax. '0' par défaut.
 * paymentprocessors.taxBehavior : 'inclusive', le prix affiché comprend la taxe ; 'exclusive', la taxe s'y ajoute.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$table = $prefix . 'paymentprocessors';
$columns = array(
    'automaticTax' => "ALTER TABLE `$table` ADD COLUMN `automaticTax` enum('0','1') NOT NULL DEFAULT '0' AFTER `feeFixed`",
    'managedPayments' => "ALTER TABLE `$table` ADD COLUMN `managedPayments` enum('0','1') NOT NULL DEFAULT '0' AFTER `automaticTax`",
    'taxBehavior' => "ALTER TABLE `$table` ADD COLUMN `taxBehavior` enum('inclusive','exclusive') NOT NULL DEFAULT 'inclusive' AFTER `managedPayments`",
);
foreach ($columns as $name => $sql) {
    if (!$db->sqlGetRow("SHOW COLUMNS FROM `$table` WHERE Field = '$name'")) {
        if ($db->sqlQuery($sql) === false) {
            throw new RuntimeException("requête refusée : ajout de la colonne $name");
        }
    }
}
