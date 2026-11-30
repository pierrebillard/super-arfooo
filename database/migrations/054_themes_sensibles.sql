-- ============================================================
-- Migration 054 : thèmes rencontre, tchat et voyance, offre par offre (version 1.2.0)
-- La page publique des offres écrivait « Thèmes rencontre, tchat et voyance acceptés » pour la seule offre Pro, en
-- dur ; la colonne packages.sensitiveThemesAllowed n'était lue nulle part. Elle est maintenant réglée dans
-- Réglages > Offres, et ce réglage fait la même chose pour l'offre gratuite. 0 par défaut : l'affichage d'un annuaire
-- déjà installé ne change pas tant que son propriétaire ne coche rien.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'freeSensitiveThemesAllowed', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'freeSensitiveThemesAllowed');
