<?php
/**
 * Super Arfooo - Migration 044 : titre pour les moteurs de recherche, fiche par fiche
 *
 * Nouvelle colonne sites.seoTitle : quand elle est remplie, la page de la fiche l'emploie dans sa balise
 * <title> à la place du titre de la fiche (qui reste le titre affiché). Elle se remplit dans le formulaire
 * de la fiche, côté administration et modération.
 * Annuaire repris d'Arfooo Ultimate : les titres saisis dans sa colonne siteTitleseo y sont recopiés
 * (150 caractères, sans balises). La colonne d'origine reste en place avec son contenu.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$run = function ($sql) use ($db) {
    if ($db->sqlQuery($sql) === false) {
        throw new RuntimeException("requête refusée : " . substr($sql, 0, 120));
    }
};
$quote = function ($value) {
    return "'" . str_replace(array("\\", "'"), array("\\\\", "\\'"), (string) $value) . "'";
};
$sites = $prefix . 'sites';
$column = function ($name) use ($db, $sites) {
    return (bool) $db->sqlGetRow("SHOW COLUMNS FROM `$sites` WHERE Field = '$name'");
};

if (!$column('seoTitle')) {
    $run("ALTER TABLE `$sites` ADD COLUMN `seoTitle` varchar(150) DEFAULT NULL AFTER `siteTitle`");
}

if ($column('siteTitleseo')) {
    $empty = "(seoTitle IS NULL OR seoTitle = '') AND siteTitleseo IS NOT NULL AND TRIM(siteTitleseo) <> ''";
    $copied = (int) $db->sqlGet("SELECT COUNT(*) FROM `$sites` WHERE $empty");
    // Avec des balises : une fiche à la fois, balises retirées
    $res = $db->sqlQuery("SELECT siteId, siteTitleseo FROM `$sites` WHERE $empty AND siteTitleseo LIKE '%<%'");
    $tagged = array();
    while ($res && ($row = $db->sqlFetchArray($res))) {
        $tagged[(int) $row['siteId']] = (string) $row['siteTitleseo'];
    }
    foreach ($tagged as $siteId => $title) {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($title)));
        if ($text === '') {
            $copied--;
            continue;
        }
        $run("UPDATE `$sites` SET seoTitle = " . $quote(mb_substr($text, 0, 150, 'UTF-8')) . " WHERE siteId = $siteId");
    }
    // Sans balise : toutes d'un coup (retours à la ligne et tabulations changés en espaces)
    $run("UPDATE `$sites` SET seoTitle = LEFT(TRIM(REPLACE(REPLACE(REPLACE(siteTitleseo, CHAR(13), ' '), CHAR(10), ' '), CHAR(9), ' ')), 150)
          WHERE $empty AND siteTitleseo NOT LIKE '%<%'");
    echo "Arfooo Ultimate : $copied titre(s) pour les moteurs repris\n";
}
