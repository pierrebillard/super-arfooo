-- ============================================================
-- Migration 014 : demande de correction au lieu du refus,
-- refus définitif motivé, validation automatique par offre,
-- frais des moyens de paiement, flux RSS des nouveautés
-- ============================================================

-- 1. Fiche à corriger : elle reste dans l'annuaire (non publiée), le webmaster
--    reçoit la raison et un lien pour modifier ; refus définitif motivé.
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `correctionReason` TEXT NULL DEFAULT NULL,
    ADD COLUMN `correctionRequestedDate` DATETIME NULL DEFAULT NULL,
    ADD COLUMN `resubmittedDate` DATETIME NULL DEFAULT NULL,
    ADD COLUMN `refusalReason` TEXT NULL DEFAULT NULL,
    ADD COLUMN `autoValidateAt` DATETIME NULL DEFAULT NULL,
    ADD COLUMN `autoValidationBlocked` VARCHAR(500) NULL DEFAULT NULL,
    ADD KEY `autoValidateAt` (`autoValidateAt`);

-- 2. Validation automatique : un créneau par offre payante
ALTER TABLE `{PREFIX}packages`
    ADD COLUMN `autoValidationEnabled` ENUM('0','1') NOT NULL DEFAULT '0',
    ADD COLUMN `autoMinHours` SMALLINT UNSIGNED NOT NULL DEFAULT 12,
    ADD COLUMN `autoMaxHours` SMALLINT UNSIGNED NOT NULL DEFAULT 20;

-- ... et pour l'offre gratuite (réglages)
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'freeAutoValidationEnabled', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'freeAutoValidationEnabled');
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'freeAutoMinHours', '24' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'freeAutoMinHours');
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'freeAutoMaxHours', '30' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'freeAutoMaxHours');
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'freeValidationHours', '48' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'freeValidationHours');

-- 3. Frais des moyens de paiement (indicatifs, modifiables dans l'administration)
ALTER TABLE `{PREFIX}paymentprocessors`
    ADD COLUMN `feePercent` DECIMAL(5,2) NOT NULL DEFAULT 0,
    ADD COLUMN `feeFixed` DECIMAL(6,2) NOT NULL DEFAULT 0;
UPDATE `{PREFIX}paymentprocessors` SET `feePercent` = 2.90, `feeFixed` = 0.35 WHERE `processorId` = 'PayPal';
UPDATE `{PREFIX}paymentprocessors` SET `feePercent` = 1.50, `feeFixed` = 0.25 WHERE `processorId` = 'Stripe';

-- 4. E-mails : demande de correction (nouveau) et refus définitif (réécrit, ton posé)
INSERT INTO `{PREFIX}custommessages` (`messageId`, `title`, `description`, `userText`, `userDefined`, `type`)
SELECT 'correctionSite', 'Votre fiche [site name] : une modification et elle est en ligne',
'Bonjour,<br /><br />\r\nMerci d''avoir inscrit [site name] sur <a href="[url of your directory]">[name of directory]</a>. Votre fiche est presque prête, il reste un point à reprendre :<br /><br />\r\n<strong>[reason]</strong><br /><br />\r\nModifiez votre fiche ici (connectez-vous si besoin) : <a href="[edit link]">[edit link]</a><br />\r\nDès que vous l''enregistrez, elle revient chez le modérateur.<br /><br />\r\nÀ bientôt sur [name of directory]',
'Demande de correction', '0', 'email'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}custommessages` WHERE `messageId` = 'correctionSite');

UPDATE `{PREFIX}custommessages`
SET `title` = 'Votre fiche [site name] n''a pas été retenue',
    `description` = 'Bonjour,<br /><br />\r\nMerci d''avoir proposé [site name] à <a href="[url of your directory]">[name of directory]</a>. Après examen, nous ne pouvons pas publier ce site dans l''annuaire, pour la raison suivante :<br /><br />\r\n<strong>[reason]</strong><br /><br />\r\nCette décision est définitive pour ce site.<br /><br />\r\nL''équipe de [name of directory]'
WHERE `messageId` = 'banSite';

-- 4 bis. Les e-mails d'origine contenaient les caractères « \r\n » en toutes lettres
--        (installation d'Arfooo échappée deux fois) : ils apparaissaient dans les messages.
UPDATE `{PREFIX}custommessages`
SET `description` = REPLACE(`description`, '\\r\\n', '\n')
WHERE `type` = 'email';

-- 5. Flux RSS des nouveautés : laissé désactivé pour l'instant
