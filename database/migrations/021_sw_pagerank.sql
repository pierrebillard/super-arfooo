-- ============================================================
-- Migration 021 : PageRank calculé par Super Webmaster (note sur 10, graphe de Common Crawl)
-- La note est demandée au plus une fois par mois et par fiche ; seul le nom de domaine est envoyé.
-- swPageRankEnabled = 0 pour ne rien demander ni afficher.
-- ============================================================
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `swPageRank` DECIMAL(3,1) NULL DEFAULT NULL,
    ADD COLUMN `swPageRankCheckedAt` DATETIME NULL DEFAULT NULL;

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'swPageRankEnabled', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'swPageRankEnabled');
