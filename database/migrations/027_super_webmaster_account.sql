-- ============================================================
-- Migration 027 : liaison facultative à un compte Super Webmaster
-- swAccountKey : clé de liaison (vide = annuaire non relié). Elle débloque les services hébergés par
-- Super Webmaster (PageRank des fiches, liste publique des annuaires, thèmes et plugins).
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'swAccountKey', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'swAccountKey');
