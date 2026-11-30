-- ============================================================
-- Migration 041 : icône du site (favicon) réglable dans Configurations > Apparence
-- appearanceFavicon : fichier PNG carré de uploads/appearance/ (vide = la rosette du thème)
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceFavicon', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceFavicon');
