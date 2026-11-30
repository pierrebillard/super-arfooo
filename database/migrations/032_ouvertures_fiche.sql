-- ============================================================
-- Migration 032 : cases d'ouverture de la fiche
-- « Ouvert aux partenariats » (colonne searchPartnership d'Arfooo, gardée), « Ouvert aux articles
-- invités » et « Site internet bientôt à vendre ». Affichées sur la fiche avec un bouton « Contacter le
-- webmaster » quand le réglage partnershipSearchingEnabled est actif. Voir components/SiteOpenings.php.
-- ============================================================
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `openToGuestPosts` ENUM('0','1') NOT NULL DEFAULT '0',
    ADD COLUMN `forSaleSoon` ENUM('0','1') NOT NULL DEFAULT '0';
