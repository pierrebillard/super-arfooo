-- ============================================================
-- Migration 052 : guides (articles de l'annuaire : Annuaire > Guides dans l'administration, /guides.html)
-- L'annuairiste y publie des articles utiles à ses visiteurs (choisir un prestataire, préparer une démarche...).
-- Table vide au départ : sans guide publié, ni page /guides.html, ni lien dans le pied de page, ni adresse dans
-- le plan du site.
-- slug : fin de l'adresse /guides/<slug>.html ; intro : chapô affiché sous le titre et dans la liste ;
-- content : texte en HTML, nettoyé à l'enregistrement (components/HtmlFilter.php) ;
-- active : 0 = brouillon (par défaut), 1 = publié ; publishDate : posée à la première publication.
-- ============================================================
CREATE TABLE IF NOT EXISTS `{PREFIX}guides` (
  `guideId` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(160) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `metaDescription` varchar(300) NOT NULL DEFAULT '',
  `intro` varchar(600) NOT NULL DEFAULT '',
  `content` longtext NOT NULL,
  `imageSrc` varchar(255) NOT NULL DEFAULT '',
  `authorName` varchar(100) NOT NULL DEFAULT '',
  `active` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `publishDate` datetime NULL DEFAULT NULL,
  `updateDate` datetime NOT NULL,
  `createDate` datetime NOT NULL,
  `position` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`guideId`),
  UNIQUE KEY `slug` (`slug`),
  KEY `active` (`active`,`position`,`publishDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
