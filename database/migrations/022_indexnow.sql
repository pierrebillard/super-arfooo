-- ============================================================
-- Migration 022 : IndexNow (Bing, Yandex, Seznam, Naver...), coupé par défaut
-- Clé propre à chaque annuaire, servie à l'adresse /<clé>.txt une fois IndexNow activé.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'indexNowEnabled', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'indexNowEnabled');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'indexNowKey', MD5(CONCAT(RAND(), UUID(), NOW())) FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'indexNowKey');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'indexNowLastPing', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'indexNowLastPing');
