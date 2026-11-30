-- ============================================================
-- Migration 057 : page « À propos », image de partage, profils officiels, catégories vides indexées (version 1.3.1)
-- - aboutPage : texte vide au départ ; la page /info/about et son lien en pied de page n'apparaissent qu'une fois
--   le texte rédigé (Réglages > À propos).
-- - defaultShareImage : image de partage (og:image) des pages qui n'ont pas la leur ; vide = le logo, comme avant.
-- - directoryProfiles : profils officiels de l'annuaire (réseaux sociaux, fiche Google...), un par ligne, cités
--   dans les données structurées de l'accueil (sameAs).
-- - emptyCategoryIndexMinWords : une catégorie encore vide reste dans Google si son texte fait au moins ce nombre
--   de mots (0 = jamais, comme avant). 150 par défaut : les catégories de départ, au texte court, ne changent pas.
-- Aucune valeur déjà présente n'est touchée.
-- ============================================================
INSERT INTO `{PREFIX}custommessages` (`messageId`, `title`, `description`, `userText`, `userDefined`, `type`)
SELECT 'aboutPage', '', '', '', '0', 'custom' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}custommessages` WHERE `messageId` = 'aboutPage');
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'defaultShareImage', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'defaultShareImage');
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'directoryProfiles', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'directoryProfiles');
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'emptyCategoryIndexMinWords', '150' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'emptyCategoryIndexMinWords');
