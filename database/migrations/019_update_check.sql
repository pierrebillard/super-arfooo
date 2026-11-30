-- ============================================================
-- Migration 019 : vérification des nouvelles versions de Super Arfooo
-- (lecture une fois par jour du fichier de version publié par Super Webmaster ;
-- affichage dans l'administration seulement). 0 pour la désactiver.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'updateCheckEnabled', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'updateCheckEnabled');
