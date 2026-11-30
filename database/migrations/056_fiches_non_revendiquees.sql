-- ============================================================
-- Migration 056 : fiches non revendiquées (version 1.3.0)
-- Une fiche ajoutée par l'annuairiste, sans webmaster, porte unclaimed = '1' : son lien sortant est en nofollow et
-- la fiche affiche « C'est votre site ? Revendiquez cette fiche ». Le propriétaire prouve qu'il tient le site
-- (balise, fichier ou e-mail du domaine, components/SiteClaim.php) et la fiche passe sur son compte, lien suivi.
-- '0' par défaut : les fiches existantes ne changent pas.
-- ============================================================
ALTER TABLE `{PREFIX}sites` ADD COLUMN `unclaimed` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Fiche ajoutée par l''annuaire, pas encore revendiquée' AFTER `webmasterId`;
