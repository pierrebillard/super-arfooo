-- ============================================================
-- Migration 017 : deux réglages modifiés à la main autrefois, repris
-- pour qu'une installation neuve soit identique à une base mise à jour
-- ============================================================

-- Horaires d'ouverture (JSON des 7 jours) : plus de 255 caractères possibles
ALTER TABLE `{PREFIX}sites`
    MODIFY `openingHours` TEXT NULL DEFAULT NULL;

-- Nombre minimal de mots de la description (0 = pas de minimum en mots ;
-- le minimum en caractères reste minSiteDescriptionLength)
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'minDescriptionWordCount', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'minDescriptionWordCount');
