<?php
/**
 * Super Arfooo - Migration 071 : journal des erreurs de paiement (version 1.10.0)
 *
 * Table paymentlogs : chaque erreur rencontrée avant, pendant ou après un paiement (components/PaymentLog.php), sans
 * donnée du client ni clé. La même erreur répétée dans la journée tient sur une ligne, avec son nombre.
 * Réglage paymentLogKey : empreinte de la clé qui ouvre la lecture du journal à un outil de suivi. Vide : lecture fermée.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

if ($db->sqlQuery("CREATE TABLE IF NOT EXISTS `{$prefix}paymentlogs` (
  `logId` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `processorId` varchar(32) NOT NULL,
  `step` varchar(16) NOT NULL,
  `cause` varchar(16) NOT NULL,
  `message` varchar(300) NOT NULL DEFAULT '',
  `occurrences` int(10) unsigned NOT NULL DEFAULT 1,
  `paymentId` int(10) unsigned NOT NULL DEFAULT 0,
  `firstDate` datetime NOT NULL,
  `lastDate` datetime NOT NULL,
  PRIMARY KEY (`logId`),
  KEY `lastDate` (`lastDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci") === false) {
    throw new RuntimeException("requête refusée : création de la table paymentlogs");
}

$settings = $prefix . 'settings';
if (!$db->sqlGetRow("SELECT `key` FROM `$settings` WHERE `key` = 'paymentLogKey'")) {
    if ($db->sqlQuery("INSERT INTO `$settings` (`key`, `value`) VALUES ('paymentLogKey', '')") === false) {
        throw new RuntimeException("requête refusée : réglage paymentLogKey");
    }
}
