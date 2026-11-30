-- ============================================================
-- Migration 039 : prix de départ des emplacements publicitaires et promotion à compte à rebours
-- Prix dégressifs qui commencent à 4,99 € : ils ne remplacent que les prix de départ de la migration 038,
-- sur un emplacement encore fermé. Un prix déjà réglé par l'annuairiste n'est jamais touché.
-- Promotion : réglages adPromoPercent (pourcentage, 0 = aucune) et adPromoEnd (date et heure de fin),
-- saisis dans Publicité > Emplacements à vendre. Voir SponsoredAds::promo().
-- ============================================================
UPDATE `{PREFIX}adslots` SET `price7` = 14.99, `price30` = 44.99, `price90` = 99.99
WHERE `code` = 'home' AND `active` = 0 AND `price7` = 15.00 AND `price30` = 45.00 AND `price90` = 110.00;

UPDATE `{PREFIX}adslots` SET `price7` = 9.99, `price30` = 29.99, `price90` = 69.99
WHERE `code` IN ('category', 'site') AND `active` = 0 AND `price7` = 10.00 AND `price30` = 30.00 AND `price90` = 75.00;

UPDATE `{PREFIX}adslots` SET `price7` = 4.99, `price30` = 14.99, `price90` = 34.99
WHERE `code` = 'categorySponsor' AND `active` = 0 AND `price7` = 5.00 AND `price30` = 15.00 AND `price90` = 35.00;

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'adPromoPercent', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'adPromoPercent');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'adPromoEnd', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'adPromoEnd');
