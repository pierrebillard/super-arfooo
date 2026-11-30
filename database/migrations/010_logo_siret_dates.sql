-- ============================================================
-- Migration 010 : logo, SIRET, zone d'intervention, tarifs, dates
-- À exécuter via phpMyAdmin ou mysql CLI
-- ============================================================

ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `logoSrc` VARCHAR(100) NULL DEFAULT NULL
        COMMENT 'Logo envoyé par l''entreprise (uploads/logos/, converti en WebP)'
    AFTER `imageSrc`,
    ADD COLUMN `siret` CHAR(14) NULL DEFAULT NULL
        COMMENT 'SIRET facultatif (14 chiffres)'
    AFTER `deepLink3Anchor`,
    ADD COLUMN `siretVerified` ENUM('0','1') NOT NULL DEFAULT '0'
        COMMENT '1 si le SIRET existe et que l''établissement est actif (API Recherche d''entreprises)'
    AFTER `siret`,
    ADD COLUMN `siretCheckedDate` DATETIME NULL DEFAULT NULL
    AFTER `siretVerified`,
    ADD COLUMN `areaServed` VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Zone d''intervention (texte libre : villes, départements, France entière...)'
    AFTER `siretCheckedDate`,
    ADD COLUMN `priceRange` VARCHAR(150) NULL DEFAULT NULL
        COMMENT 'Tarifs indicatifs (texte libre, ex : à partir de 29 euros)'
    AFTER `areaServed`,
    ADD COLUMN `lastModifiedDate` DATETIME NULL DEFAULT NULL
        COMMENT 'Dernière modification du contenu par l''entreprise'
    AFTER `priceRange`,
    ADD COLUMN `verifiedDate` DATETIME NULL DEFAULT NULL
        COMMENT 'Dernière vérification par un modérateur'
    AFTER `lastModifiedDate`;

-- Fiches déjà validées : la date de validation existante sert de date de vérification
UPDATE `{PREFIX}sites`
   SET `verifiedDate` = `creationDate`, `lastModifiedDate` = `creationDate`
 WHERE `status` = 'validated' AND `verifiedDate` IS NULL;
