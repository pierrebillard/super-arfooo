-- ============================================================
-- Migration 024 : bloc Statistiques, seuils d'affichage des sites refusés et bannis
-- La ligne n'apparaît aux visiteurs qu'à partir de ce nombre (0 n'est jamais affiché).
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'refusedSitesCountMin', '5' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'refusedSitesCountMin');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'bannedSitesCountMin', '5' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'bannedSitesCountMin');
