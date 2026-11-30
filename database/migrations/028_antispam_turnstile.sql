-- ============================================================
-- Migration 028 : protection anti-spam des formulaires publics (remplace le captcha image d'Arfooo)
-- Champ piège et délai minimal toujours actifs ; Cloudflare Turnstile en mode invisible quand l'administrateur
-- a saisi ses clés (Configurations > Protection anti-spam) ; refus des adresses e-mail jetables
-- (database/disposable-email-domains.txt). Voir components/AntiSpam.php.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'turnstileEnabled', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'turnstileEnabled');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'turnstileSiteKey', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'turnstileSiteKey');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'turnstileSecretKey', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'turnstileSecretKey');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'blockDisposableEmails', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'blockDisposableEmails');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'disposableEmailExceptions', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'disposableEmailExceptions');

-- Clé de signature du délai minimal, propre à chaque annuaire (l'ancienne se calculait à partir de l'adresse du site)
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'antispamSecret', SHA2(CONCAT(UUID(), RAND(), NOW(6)), 256) FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'antispamSecret');

-- Ancien captcha : réglages et table des codes
DELETE FROM `{PREFIX}settings`
WHERE `key` IN ('captchaEnabledOnWebmasterRegistration', 'captchaEnabledOnSiteInscription', 'captchaEnabledOnContactForm');

DROP TABLE IF EXISTS `{PREFIX}captchacodes`;
