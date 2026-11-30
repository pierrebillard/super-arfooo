<?php
/**
 * Super Arfooo - Migration 059 : gabarits compilés de l'administration et de la modération effacés une fois
 *
 * Jusqu'à la version 1.3.1, la mise à jour n'effaçait que les gabarits compilés des thèmes publics
 * (compiled/thème/langue/). Ceux de l'administration et de la modération (compiled/admin/thème/langue/,
 * compiled/moderation/thème/langue/) gardaient les traductions de leur première compilation : un texte corrigé
 * dans admin/languages/ n'apparaissait pas. components/Updater.php les efface désormais ; cette migration fait le
 * ménage une fois, parce que la mise à jour vers cette version tourne encore avec l'ancien Updater.
 * Aucune donnée n'est touchée : les gabarits sont recompilés à la première visite.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$removed = 0;
foreach (array('admin', 'moderation') as $space) {
    foreach (glob(dirname(__DIR__, 2) . '/compiled/' . $space . '/*/*/*.php') ?: array() as $file) {
        if (@unlink($file)) {
            $removed++;
        }
    }
}
echo "Gabarits compilés de l'administration et de la modération effacés : " . $removed . "\n";
