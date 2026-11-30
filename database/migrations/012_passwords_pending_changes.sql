-- ============================================================
-- Migration 012 : mots de passe modernes et modifications en attente
-- ============================================================

-- password_hash() produit plus de 32 caractères (bcrypt : 60, argon2 : ~100)
ALTER TABLE `{PREFIX}users`
    MODIFY `password` VARCHAR(255) NOT NULL;

-- Modification d'une fiche déjà publiée : la version en ligne reste visible,
-- les changements attendent la modération dans ces colonnes.
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `pendingChanges` MEDIUMTEXT NULL DEFAULT NULL
        COMMENT 'JSON des champs modifiés par le webmaster, en attente de modération'
    AFTER `qualityFlags`,
    ADD COLUMN `pendingSince` DATETIME NULL DEFAULT NULL
    AFTER `pendingChanges`;
