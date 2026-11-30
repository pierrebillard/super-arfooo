-- ============================================================
-- Migration 050 : page « Partenaires » (Annuaire > Partenaires dans l'administration, /partenaires.html)
-- Les annuaires échangent des liens : l'annuairiste range ici ceux qu'il doit afficher (lien retour demandé par un
-- annuaire où il inscrit le sien, échange avec un site ami). Table vide au départ : sans partenaire visible, ni page
-- publique ni lien dans le pied de page.
-- nofollow : 1 = lien marqué rel="nofollow" ; active : 0 = partenaire masqué sans être supprimé.
-- ============================================================
CREATE TABLE IF NOT EXISTS `{PREFIX}partners` (
  `partnerId` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `description` varchar(300) NOT NULL DEFAULT '',
  `imageSrc` varchar(255) NOT NULL DEFAULT '',
  `nofollow` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `active` tinyint(1) unsigned NOT NULL DEFAULT 1,
  `position` smallint(5) unsigned NOT NULL DEFAULT 0,
  `createDate` datetime NOT NULL,
  PRIMARY KEY (`partnerId`),
  KEY `active` (`active`,`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
