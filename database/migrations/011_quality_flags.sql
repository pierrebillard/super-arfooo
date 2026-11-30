-- ============================================================
-- Migration 011 : résultat du contrôle de la description (copie, rédaction)
-- Affiché au modérateur, jamais bloquant.
-- ============================================================

ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `qualityFlags` TEXT NULL DEFAULT NULL
        COMMENT 'JSON : copyHomepage, copySite, copySiteId, signals, clicheCount, checkedAt'
    AFTER `verifiedDate`;
