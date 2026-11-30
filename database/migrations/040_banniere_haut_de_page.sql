-- ============================================================
-- Migration 040 : bannière du haut de page (Configurations > Apparence)
-- appearanceMastheadImage : image de la bannière (fichier de uploads/appearance/, vide = pas de bannière)
-- appearanceMastheadSmall : version pour téléphone, facultative
-- appearanceMastheadFit : présentation (cover = bande sur toute la largeur, whole = image entière ; vide = cover)
-- appearanceMastheadFocus : partie gardée quand l'image est recadrée (center, left, right, top, bottom)
-- appearanceMastheadPlace : emplacement (top = au-dessus de l'en-tête, under = au-dessous ; vide = top)
-- appearanceMastheadScope : pages concernées (all = toutes, home = l'accueil seulement ; vide = all)
-- Voir Appearance::masthead().
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMastheadImage', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMastheadImage');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMastheadSmall', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMastheadSmall');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMastheadFit', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMastheadFit');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMastheadFocus', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMastheadFocus');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMastheadPlace', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMastheadPlace');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'appearanceMastheadScope', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'appearanceMastheadScope');
