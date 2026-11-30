-- ============================================================
-- Migration 015 : relecture des fiches validées automatiquement,
-- remboursement au choix de l'annuaire, accord de non-remboursement
-- ============================================================

-- 1. Fiches validées automatiquement : relues ensuite par le modérateur
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `humanReviewedDate` DATETIME NULL DEFAULT NULL AFTER `verifiedDate`;

-- 2. Remboursement en cas de refus définitif d'une fiche payante : désactivé par défaut,
--    chaque annuaire choisit dans Offres et validation
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'refundOnFinalRefusal', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'refundOnFinalRefusal');

ALTER TABLE `{PREFIX}payments`
    MODIFY `status` ENUM('unpaid','pending','paid','denied','refunded','refund_failed') NOT NULL DEFAULT 'unpaid',
    ADD COLUMN `noRefundAcceptedDate` DATETIME NULL DEFAULT NULL
        COMMENT 'Date à laquelle le webmaster a accepté le non-remboursement et renoncé à la rétractation';

-- 3. E-mail de refus définitif : phrase sur le remboursement quand l'annuaire rembourse
UPDATE `{PREFIX}custommessages`
SET `description` = REPLACE(`description`, 'Cette décision est définitive pour ce site.', 'Cette décision est définitive pour ce site.[refund]')
WHERE `messageId` = 'banSite' AND `description` NOT LIKE '%[refund]%';
