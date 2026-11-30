-- ============================================================
-- Migration 006 : Champs E-E-A-T / enrichissement fiche site
-- À exécuter via phpMyAdmin ou mysql CLI :
--   mysql -u user -p db_name < 006_eeat_fields.sql
-- ============================================================

-- Description courte / résumé (SEO snippet, max 300 chars)
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `shortDescription` VARCHAR(300) NULL DEFAULT NULL
        COMMENT 'Résumé court du site (150 chars max, utilisé en snippet SEO)'
    AFTER `description`;

-- Année de fondation / création
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `yearFounded` SMALLINT UNSIGNED NULL DEFAULT NULL
        COMMENT 'Année de création ou fondation'
    AFTER `country`;

-- Réseaux sociaux
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `socialLinkedIn`  VARCHAR(255) NULL DEFAULT NULL AFTER `yearFounded`,
    ADD COLUMN `socialFacebook`  VARCHAR(255) NULL DEFAULT NULL AFTER `socialLinkedIn`,
    ADD COLUMN `socialInstagram` VARCHAR(255) NULL DEFAULT NULL AFTER `socialFacebook`,
    ADD COLUMN `socialTwitter`   VARCHAR(255) NULL DEFAULT NULL AFTER `socialInstagram`;

-- WhatsApp (remplace fax)
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `whatsapp` VARCHAR(50) NULL DEFAULT NULL
        COMMENT 'Numéro WhatsApp (avec indicatif, ex: +33612345678)'
    AFTER `phoneNumber`;

-- Horaires d'ouverture
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `openingHours` VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Ex: Lun-Ven 9h-18h, Sam 9h-12h'
    AFTER `whatsapp`;

-- URLs de confiance / transparence légale
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `reviewsUrl`  VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Lien vers avis clients (Google, Trustpilot…)'
    AFTER `openingHours`,
    ADD COLUMN `legalUrl`    VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Mentions légales'
    AFTER `reviewsUrl`,
    ADD COLUMN `privacyUrl`  VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Politique de confidentialité'
    AFTER `legalUrl`;
