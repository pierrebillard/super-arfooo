<?php
/**
 * Super Arfooo - Migration 043 : reprise d'un annuaire Arfooo 2.0.x ou Arfooo Ultimate
 *
 * Les mises à jour 001 à 042 amènent la base d'un vieil annuaire à la structure de Super Arfooo. Celle-ci
 * règle ce qu'elles laissaient de travers, d'après un essai sur les tables d'Arfooo 2.0.2 et
 * d'Arfooo Ultimate (1.0 et dépôt public) :
 *  - categories.position n'avait pas de valeur par défaut (Arfooo 2.0.2, Ultimate 1.0) ;
 *  - Arfooo Ultimate range la description pour les moteurs de recherche dans sites.sitemeta : elle est
 *    recopiée dans shortDescription (300 caractères) quand ce champ est vide. Les colonnes sitemeta et
 *    siteTitleseo restent en place avec leur contenu : rien n'est effacé ;
 *  - le thème enregistré (arfooo_ultimate, ou un thème d'époque) n'est pas un thème de Super Arfooo, et ses
 *    gabarits ne conviennent plus : retour au thème de base ;
 *  - les pages d'Arfooo Ultimate finissaient par « / » au lieu de « .html » : le réglage legacyUrlStyle
 *    fait renvoyer ces anciennes adresses vers les nouvelles (core/FrontController.php).
 * Sur un annuaire né avec Super Arfooo, elle ne fait qu'ajouter le réglage legacyUrlStyle, vide.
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
$column = function ($table, $name) use ($db, $prefix) {
    return $db->sqlGetRow("SHOW COLUMNS FROM `{$prefix}{$table}` WHERE Field = '$name'");
};

// 1. Rang d'une catégorie : 0 quand il n'est pas donné
$position = $column('categories', 'position');
if ($position && $position['Default'] === null) {
    $run("ALTER TABLE `{$prefix}categories` MODIFY `position` smallint(5) unsigned NOT NULL DEFAULT 0");
    echo "categories.position : valeur par défaut posée\n";
}

// 2. Arfooo Ultimate : sa description pour les moteurs devient le résumé de la fiche, s'il est vide
$ultimate = (bool) $column('sites', 'sitemeta');
if ($ultimate) {
    $sites = $prefix . 'sites';
    $empty = "(shortDescription IS NULL OR shortDescription = '') AND sitemeta IS NOT NULL AND TRIM(sitemeta) <> ''";
    $copied = (int) $db->sqlGet("SELECT COUNT(*) FROM `$sites` WHERE $empty");
    // Avec des balises : une fiche à la fois, balises retirées
    $res = $db->sqlQuery("SELECT siteId, sitemeta FROM `$sites` WHERE $empty AND sitemeta LIKE '%<%'");
    $tagged = array();
    while ($res && ($row = $db->sqlFetchArray($res))) {
        $tagged[(int) $row['siteId']] = (string) $row['sitemeta'];
    }
    foreach ($tagged as $siteId => $meta) {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($meta), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($text === '') {
            $copied--;
            continue;
        }
        $run("UPDATE `$sites` SET shortDescription = " . $quote(mb_substr($text, 0, 300, 'UTF-8')) . " WHERE siteId = $siteId");
    }
    // Sans balise : toutes d'un coup (retours à la ligne et tabulations changés en espaces)
    $run("UPDATE `$sites` SET shortDescription = LEFT(TRIM(REPLACE(REPLACE(REPLACE(sitemeta, CHAR(13), ' '), CHAR(10), ' '), CHAR(9), ' ')), 300)
          WHERE $empty AND sitemeta NOT LIKE '%<%'");
    echo "Arfooo Ultimate reconnu : $copied description(s) pour les moteurs recopiée(s) dans le résumé des fiches\n";
}

// 3. Thème : seul le thème de base ou un thème enfant de Super Arfooo (theme.json) peut rester
$settings = $prefix . 'settings';
$theme = (string) $db->sqlGet("SELECT `value` FROM `$settings` WHERE `key` = 'templateName'");
$themes = dirname(__DIR__, 2) . '/templates/';
$known = $theme === 'arfooo'
      || (preg_match('/^[A-Za-z0-9_-]+$/', $theme) && is_file($themes . $theme . '/theme.json'));
if (!$known && is_dir($themes . 'arfooo')) {
    $run("UPDATE `$settings` SET `value` = 'arfooo' WHERE `key` = 'templateName'");
    echo "thème « $theme » inconnu de Super Arfooo : retour au thème de base\n";
}

// 4. Anciennes adresses d'Arfooo Ultimate (« / » au lieu de « .html ») à renvoyer vers les nouvelles
if ((int) $db->sqlGet("SELECT COUNT(*) FROM `$settings` WHERE `key` = 'legacyUrlStyle'") === 0) {
    $run("INSERT INTO `$settings` (`key`, `value`) VALUES ('legacyUrlStyle', " . $quote($ultimate ? 'ultimate' : '') . ")");
}
