-- ============================================================
-- Migration 038 : emplacements publicitaires vendus à durée fixe (1 semaine, 1 mois, 3 mois)
-- Quatre emplacements : accueil, haut des catégories, fiche d'un site, sponsor d'une catégorie.
-- Un annonceur commande, paie par Stripe ou PayPal, l'annuairiste relit, la durée démarre à la validation.
-- Voir components/SponsoredAds.php. Les emplacements sont livrés fermés : l'annuairiste fixe ses prix
-- et les ouvre dans Publicité > Emplacements à vendre.
-- ============================================================
CREATE TABLE IF NOT EXISTS `{PREFIX}adslots` (
  `slotId` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(32) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `price7` decimal(8,2) NOT NULL DEFAULT 0.00,
  `price30` decimal(8,2) NOT NULL DEFAULT 0.00,
  `price90` decimal(8,2) NOT NULL DEFAULT 0.00,
  `position` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`slotId`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `{PREFIX}adslots` (`code`, `active`, `price7`, `price30`, `price90`, `position`)
SELECT 'home', 0, 15.00, 45.00, 110.00, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}adslots` WHERE `code` = 'home');

INSERT INTO `{PREFIX}adslots` (`code`, `active`, `price7`, `price30`, `price90`, `position`)
SELECT 'category', 0, 10.00, 30.00, 75.00, 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}adslots` WHERE `code` = 'category');

INSERT INTO `{PREFIX}adslots` (`code`, `active`, `price7`, `price30`, `price90`, `position`)
SELECT 'site', 0, 10.00, 30.00, 75.00, 3 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}adslots` WHERE `code` = 'site');

INSERT INTO `{PREFIX}adslots` (`code`, `active`, `price7`, `price30`, `price90`, `position`)
SELECT 'categorySponsor', 0, 5.00, 15.00, 35.00, 4 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}adslots` WHERE `code` = 'categorySponsor');

-- status : unpaid (commande non payée), pending (payée, à relire), live (en ligne), refused, expired, cancelled
CREATE TABLE IF NOT EXISTS `{PREFIX}adbookings` (
  `bookingId` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `slotCode` varchar(32) NOT NULL,
  `categoryId` int(10) unsigned NOT NULL DEFAULT 0,
  `userId` int(10) unsigned NOT NULL,
  `format` varchar(8) NOT NULL DEFAULT 'text',
  `title` varchar(80) NOT NULL DEFAULT '',
  `text` varchar(160) NOT NULL DEFAULT '',
  `url` varchar(255) NOT NULL,
  `imageSrc` varchar(255) NOT NULL DEFAULT '',
  `days` smallint(5) unsigned NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'EUR',
  `paymentId` int(10) unsigned NOT NULL DEFAULT 0,
  `status` varchar(16) NOT NULL DEFAULT 'unpaid',
  `refusalReason` varchar(255) NOT NULL DEFAULT '',
  `createDate` datetime NOT NULL,
  `startDate` datetime DEFAULT NULL,
  `endDate` datetime DEFAULT NULL,
  PRIMARY KEY (`bookingId`),
  KEY `slot` (`slotCode`, `categoryId`, `status`),
  KEY `status` (`status`, `endDate`),
  KEY `userId` (`userId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Un paiement de publicité porte le numéro de sa commande : il ne sert jamais de crédit pour une fiche payante
ALTER TABLE `{PREFIX}payments` ADD COLUMN `adBookingId` int(10) unsigned NOT NULL DEFAULT 0;

-- Témoin : le code n'interroge les tables de publicité qu'une fois cette migration passée
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'adSalesInstalled', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'adSalesInstalled');
