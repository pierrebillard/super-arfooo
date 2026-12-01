-- ============================================================
-- Migration 061 : nombre de derniers sites validés sur l'accueil (version 1.4.4)
-- Réglage homeLatestCount (Réglages généraux), de 1 à 30. Il vaut 6, le nombre affiché jusqu'ici : l'accueil
-- ne change pas tant que l'administrateur ne le modifie pas. Aucune valeur déjà présente n'est touchée.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'homeLatestCount', '6' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'homeLatestCount');
