-- ============================================================
-- Migration 034 : envoi des e-mails par un serveur SMTP
-- Réglages de la page Réglages > E-mails : mode d'envoi (fonction mail() de l'hébergement ou serveur SMTP),
-- serveur, port, chiffrement, compte, et adresse d'expédition (vide : celle du compte administrateur).
-- Voir components/Mailer.php et components/SmtpClient.php.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'mailTransport', 'mail' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'mailTransport');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'smtpHost', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'smtpHost');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'smtpPort', '587' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'smtpPort');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'smtpEncryption', 'tls' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'smtpEncryption');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'smtpUser', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'smtpUser');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'smtpPassword', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'smtpPassword');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'mailFromAddress', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'mailFromAddress');
