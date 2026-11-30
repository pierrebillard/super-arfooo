<?php
/**
 * Super Arfooo - Migration 036 : tags du nuage sans espaces en trop
 *
 * Une recherche tapée avec des signes (« +mot* ») créait un tag « mot » entouré d'espaces, distinct du tag
 * « mot ». L'ajout d'un tag est corrigé (models/SearchTagModel.php) ; ici les tags déjà enregistrés sont
 * remis au propre : espaces du bord retirés, un seul espace entre deux mots. Quand le tag propre existe
 * déjà, ses recherches et celles du doublon s'additionnent et le doublon disparaît. Un tag vide est retiré.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$quote = function ($value) {
    return "'" . str_replace(array("\\", "'"), array("\\\\", "\\'"), (string) $value) . "'";
};
$table = $prefix . 'searchtags';
$res = $db->sqlQuery("SELECT tagId, tag, searchTimes FROM `$table` ORDER BY tagId");
$tags = array();
while ($res && ($row = $db->sqlFetchArray($res))) {
    $tags[] = $row;
}

// Premier tag de chaque texte propre : c'est lui qui reste
$kept = array();
foreach ($tags as $row) {
    $clean = trim(preg_replace('/\s+/u', ' ', (string) $row['tag']));
    if ($clean !== '' && $clean === (string) $row['tag'] && !isset($kept[mb_strtolower($clean, 'UTF-8')])) {
        $kept[mb_strtolower($clean, 'UTF-8')] = (int) $row['tagId'];
    }
}

$fixed = 0;
$merged = 0;
foreach ($tags as $row) {
    $id = (int) $row['tagId'];
    $clean = trim(preg_replace('/\s+/u', ' ', (string) $row['tag']));
    if ($clean === (string) $row['tag']) {
        continue;
    }
    $key = mb_strtolower($clean, 'UTF-8');
    if ($clean !== '' && !isset($kept[$key])) {
        $db->sqlQuery("UPDATE `$table` SET tag = " . $quote($clean) . " WHERE tagId = $id");
        $kept[$key] = $id;
        $fixed++;
        continue;
    }
    if ($clean !== '') {
        $db->sqlQuery("UPDATE `$table` SET searchTimes = searchTimes + " . (int) $row['searchTimes'] . " WHERE tagId = " . $kept[$key]);
    }
    $db->sqlQuery("DELETE FROM `$table` WHERE tagId = $id");
    $db->sqlQuery("DELETE FROM `{$prefix}visits` WHERE type = 'tag' AND id = $id");
    $merged++;
}
echo "tags remis au propre : $fixed ; doublons réunis ou tags vides retirés : $merged\n";
