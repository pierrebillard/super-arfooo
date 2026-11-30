-- ============================================================
-- Migration 023 : thèmes prêts à l'emploi de la page Apparence
-- appearanceTheme : identifiant du thème appliqué (vide = Classique)
-- appearanceHeader : style d'en-tête (light, ink, accent ; vide = celui du thème)
-- appearanceMode : mode par défaut des visiteurs (light, dark, auto ; vide = clair)
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceTheme', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceTheme');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceHeader', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceHeader');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMode', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMode');
