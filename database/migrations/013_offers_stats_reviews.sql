-- ============================================================
-- Migration 013 : statistiques des fiches, avis vérifiés,
-- mise en avant, offres Privilège / VIP / Pro, PayPal et Stripe
-- ============================================================

-- 1. Statistiques par fiche et par jour : vues de la fiche, clics vers le site,
--    visiteurs envoyés par le site vers l'annuaire.
CREATE TABLE IF NOT EXISTS `{PREFIX}sitestats` (
    `siteId`    MEDIUMINT(8) UNSIGNED NOT NULL,
    `day`       DATE NOT NULL,
    `views`     INT UNSIGNED NOT NULL DEFAULT 0,
    `clicks`    INT UNSIGNED NOT NULL DEFAULT 0,
    `referrals` INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`siteId`, `day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Une vue de fiche n'est comptée qu'une fois par jour et par adresse IP
ALTER TABLE `{PREFIX}visits`
    MODIFY `type` ENUM('ref','vis','tag','det') NOT NULL,
    MODIFY `ip` VARCHAR(45) NOT NULL;

-- 2. Avis vérifiés : liés à un compte, un seul par compte et par site.
--    La date ne doit plus changer quand le modérateur valide l'avis.
ALTER TABLE `{PREFIX}comments`
    ADD COLUMN `userId` MEDIUMINT(8) UNSIGNED NULL DEFAULT NULL AFTER `siteId`,
    MODIFY `date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    MODIFY `remoteIp` VARCHAR(45) NOT NULL,
    ADD UNIQUE KEY `siteUser` (`siteId`, `userId`);

-- 3. Mise en avant « À la une »
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `featuredUntil` DATETIME NULL DEFAULT NULL AFTER `priority`,
    ADD KEY `featuredUntil` (`featuredUntil`);

-- 4. Offres : code stable pour les textes traduits, durée de mise en avant,
--    délai de validation promis, ordre d'affichage
ALTER TABLE `{PREFIX}packages`
    ADD COLUMN `code` VARCHAR(32) NOT NULL DEFAULT '' AFTER `packageId`,
    ADD COLUMN `featuredDays` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN `validationHours` SMALLINT UNSIGNED NOT NULL DEFAULT 24,
    ADD COLUMN `sensitiveThemesAllowed` ENUM('0','1') NOT NULL DEFAULT '0',
    ADD COLUMN `position` TINYINT UNSIGNED NOT NULL DEFAULT 0;

INSERT INTO `{PREFIX}packages`
    (`code`, `name`, `amount`, `priority`, `description`, `siteDescriptionMaxLength`,
     `maxKeywordsCountPerSite`, `backLinkMandatory`, `siteDescriptionHtmlEnabled`,
     `siteDescriptionHtmlAllowedTags`, `siteDescriptionHtmlAllowedCssProperties`,
     `siteDescriptionMinLength`, `featuredDays`, `validationHours`, `sensitiveThemesAllowed`, `position`)
SELECT 'privilege', 'Privilège', 1.00, 1, '', 6000, 5, '0', '0', '', '', 800, 0, 24, '0', 1
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}packages` WHERE `code` = 'privilege');

INSERT INTO `{PREFIX}packages`
    (`code`, `name`, `amount`, `priority`, `description`, `siteDescriptionMaxLength`,
     `maxKeywordsCountPerSite`, `backLinkMandatory`, `siteDescriptionHtmlEnabled`,
     `siteDescriptionHtmlAllowedTags`, `siteDescriptionHtmlAllowedCssProperties`,
     `siteDescriptionMinLength`, `featuredDays`, `validationHours`, `sensitiveThemesAllowed`, `position`)
SELECT 'vip', 'VIP', 1.50, 2, '', 6000, 5, '0', '0', '', '', 800, 30, 24, '0', 2
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}packages` WHERE `code` = 'vip');

INSERT INTO `{PREFIX}packages`
    (`code`, `name`, `amount`, `priority`, `description`, `siteDescriptionMaxLength`,
     `maxKeywordsCountPerSite`, `backLinkMandatory`, `siteDescriptionHtmlEnabled`,
     `siteDescriptionHtmlAllowedTags`, `siteDescriptionHtmlAllowedCssProperties`,
     `siteDescriptionMinLength`, `featuredDays`, `validationHours`, `sensitiveThemesAllowed`, `position`)
SELECT 'pro', 'Pro', 2.00, 2, '', 6000, 5, '0', '0', '', '', 800, 30, 24, '1', 3
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}packages` WHERE `code` = 'pro');

-- 5. Paiement : identifiants des services, référence de la transaction
ALTER TABLE `{PREFIX}paymentprocessors`
    ADD COLUMN `publicKey` VARCHAR(255) NOT NULL DEFAULT '',
    ADD COLUMN `secretKey` VARCHAR(255) NOT NULL DEFAULT '',
    ADD COLUMN `webhookSecret` VARCHAR(255) NOT NULL DEFAULT '';

INSERT INTO `{PREFIX}paymentprocessors` (`processorId`, `displayName`, `active`, `currency`, `testMode`, `email`)
SELECT 'Stripe', 'Carte bancaire (Stripe)', '0', 'EUR', '1', ''
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}paymentprocessors` WHERE `processorId` = 'Stripe');

ALTER TABLE `{PREFIX}payments`
    ADD COLUMN `providerRef` VARCHAR(255) NULL DEFAULT NULL AFTER `processorId`,
    ADD KEY `providerRef` (`providerRef`),
    MODIFY `ip` VARCHAR(45) NOT NULL;

-- 6. Les deux parcours (gratuit et payant) sont proposés
UPDATE `{PREFIX}settings` SET `value` = 'both' WHERE `key` = 'availableSiteTypes';
