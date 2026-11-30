-- ============================================================
-- Migration 018 : réglages par défaut de Super Arfooo
-- (l'installateur d'origine les laissait sur les valeurs de 2010)
-- ============================================================

-- Comptes webmasters : nécessaires aux offres payantes, aux statistiques, au badge et aux avis vérifiés
UPDATE `{PREFIX}settings` SET `value` = '1' WHERE `key` = 'registrationOfWebmastersEnabled';

-- Avis vérifiés sur les fiches
UPDATE `{PREFIX}settings` SET `value` = '1' WHERE `key` = 'commentsEnabled';

-- Informations d'entreprise (SIRET, coordonnées) sur les fiches
UPDATE `{PREFIX}settings` SET `value` = '1' WHERE `key` = 'companyInfoEnabled';

-- Captures d'écran automatiques des sites (si un navigateur Chrome ou Chromium est présent sur le serveur)
UPDATE `{PREFIX}settings` SET `value` = '1' WHERE `key` = 'ascreenEnabled';

-- Adresses en https acceptées (presque tous les sites aujourd'hui)
UPDATE `{PREFIX}settings` SET `value` = 'http|https' WHERE `key` = 'supportedUrlSchemes' AND `value` = 'http';
