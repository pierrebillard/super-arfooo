-- ============================================================
-- Migration 042 : index plein texte commun au titre et à la description des fiches
-- La recherche demande MATCH (siteTitle, description) ; sans index sur ces deux colonnes ensemble, MySQL lisait
-- toutes les fiches à chaque recherche (table MyISAM), ou refusait la requête (table InnoDB, erreur 1191).
-- Les deux index séparés restent : ils servent quand la recherche est réglée sur un seul des deux champs.
-- ============================================================
ALTER TABLE `{PREFIX}sites` ADD FULLTEXT KEY `siteTitle_description` (`siteTitle`, `description`);
