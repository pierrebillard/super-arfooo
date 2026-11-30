-- ============================================================
-- Migration 008 : Champs fondateur/dirigeant
-- À exécuter via phpMyAdmin ou mysql CLI
-- NB : La migration 006 couvre shortDescription, openingHours,
--      whatsapp, yearFounded, social*, reviewsUrl, legalUrl, privacyUrl.
--      Cette migration ajoute uniquement les 2 colonnes fondateur.
-- ============================================================

ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `founderName` VARCHAR(100) NULL DEFAULT NULL
        COMMENT 'Nom du fondateur ou dirigeant principal (E-E-A-T)'
    AFTER `privacyUrl`,
    ADD COLUMN `founderRole` VARCHAR(50) NULL DEFAULT NULL
        COMMENT 'Rôle/fonction du fondateur (founder, ceo, cto…)'
    AFTER `founderName`;
