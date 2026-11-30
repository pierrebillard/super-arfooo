-- ============================================================
-- Migration 009 : Liens profonds et nouvelles limites de description
-- À exécuter via phpMyAdmin ou mysql CLI
--
-- Paliers (calculés sur le texte de la description, sans balises) :
--   moins de 1300 caractères  : aucun lien profond
--   1300 caractères           : 1 lien profond
--   1600 caractères           : 2 liens profonds
--   2000 caractères et plus   : 3 liens profonds
-- Description : 800 caractères minimum, 6000 maximum.
-- ============================================================

ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `deepLink1Url` VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Lien profond 1 : page interne du site'
    AFTER `founderRole`,
    ADD COLUMN `deepLink1Anchor` VARCHAR(80) NULL DEFAULT NULL
        COMMENT 'Texte du lien profond 1'
    AFTER `deepLink1Url`,
    ADD COLUMN `deepLink2Url` VARCHAR(255) NULL DEFAULT NULL
    AFTER `deepLink1Anchor`,
    ADD COLUMN `deepLink2Anchor` VARCHAR(80) NULL DEFAULT NULL
    AFTER `deepLink2Url`,
    ADD COLUMN `deepLink3Url` VARCHAR(255) NULL DEFAULT NULL
    AFTER `deepLink2Anchor`,
    ADD COLUMN `deepLink3Anchor` VARCHAR(80) NULL DEFAULT NULL
    AFTER `deepLink3Url`;

UPDATE `{PREFIX}settings` SET `value` = '800'  WHERE `key` = 'minSiteDescriptionLength';
UPDATE `{PREFIX}settings` SET `value` = '6000' WHERE `key` = 'siteDescriptionMaxLength';
-- Le minimum en mots (300) contredisait le minimum de 800 caractères : on garde les caractères.
UPDATE `{PREFIX}settings` SET `value` = '0'    WHERE `key` = 'minDescriptionWordCount';
