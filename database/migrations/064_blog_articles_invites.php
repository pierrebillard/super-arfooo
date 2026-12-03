<?php
/**
 * Super Arfooo - Migration 064 : blog et articles invités (version 1.6.0)
 *
 * La table des guides accueille deux autres sortes de pages, choisies par guides.kind :
 * - 'guide' : guides pratiques, /guides.html (les pages existantes, rien ne change pour elles) ;
 * - 'blog' : billets de l'équipe de l'annuaire, /blog/ ;
 * - 'article' : articles invités, écrits par un partenaire (souvent vendus sur une plateforme de netlinking),
 *   /articles/, signés « en partenariat avec » partnerName.
 * partnerUrl : site du partenaire ; internalNote : note jamais affichée (plateforme, numéro de commande, prix).
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$guides = $prefix . 'guides';
$columns = array(
    'kind' => "ADD COLUMN `kind` varchar(10) NOT NULL DEFAULT 'guide' AFTER `guideId`",
    'partnerName' => "ADD COLUMN `partnerName` varchar(100) NOT NULL DEFAULT '' AFTER `authorName`",
    'partnerUrl' => "ADD COLUMN `partnerUrl` varchar(255) NOT NULL DEFAULT '' AFTER `partnerName`",
    'internalNote' => "ADD COLUMN `internalNote` varchar(255) NOT NULL DEFAULT '' AFTER `partnerUrl`",
);
foreach ($columns as $name => $sql) {
    if (!$db->sqlGetRow("SHOW COLUMNS FROM `$guides` WHERE Field = '$name'")) {
        if ($db->sqlQuery("ALTER TABLE `$guides` $sql") === false) {
            throw new RuntimeException("requête refusée : ajout de la colonne $name");
        }
    }
}
// Index des listes publiques : une sorte de page, publiée, dans l'ordre choisi puis par date
if (!$db->sqlGetRow("SHOW INDEX FROM `$guides` WHERE Key_name = 'kind_active'")) {
    if ($db->sqlQuery("ALTER TABLE `$guides` ADD KEY `kind_active` (`kind`,`active`,`position`,`publishDate`)") === false) {
        throw new RuntimeException("requête refusée : index kind_active");
    }
}
