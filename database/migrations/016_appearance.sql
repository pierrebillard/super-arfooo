-- ============================================================
-- Migration 016 : Apparence réglée dans l'administration
-- (couleurs, police, arrondis, logo, nom affiché, illustrations, styles personnalisés)
-- Valeurs vides = apparence du thème, sans changement
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT k, '' FROM (
    SELECT 'appearanceAccent' AS k UNION ALL SELECT 'appearanceAccentDark' UNION ALL SELECT 'appearanceFont'
    UNION ALL SELECT 'appearanceRadius' UNION ALL SELECT 'appearanceBrandA' UNION ALL SELECT 'appearanceBrandB'
    UNION ALL SELECT 'appearanceLogo' UNION ALL SELECT 'appearanceHeroImage' UNION ALL SELECT 'appearanceEmptyImage'
    UNION ALL SELECT 'appearance404Image' UNION ALL SELECT 'appearanceCustomCss'
) AS t
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` s WHERE s.`key` = t.k);
