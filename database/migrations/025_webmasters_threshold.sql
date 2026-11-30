-- ============================================================
-- Migration 025 : bloc Statistiques, seuil d'affichage du nombre de webmasters
-- (les sites en attente sont simplement masqués à zéro, sans réglage)
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'webmastersCountMin', '5' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'webmastersCountMin');
