<?php
/**
 * Super Arfooo - Migration 047 : e-mail « Nouveau site proposé » utile, adresse IP des fiches en IPv6
 *
 * 1. sites.ip passe de 15 à 45 caractères : une adresse IPv6 (jusqu'à 39 caractères, 45 avec une IPv4 incluse) ne tenait
 *    pas, et une base en mode strict refusait alors l'inscription du site.
 * 2. L'e-mail envoyé à l'administrateur pour chaque site proposé ne reprend plus la description (coupée en plein mot, et
 *    trop longue entière) mais l'offre, la date, l'e-mail et l'adresse IP de l'expéditeur et un lien vers les sites en
 *    attente (components/AdminEmails.php). Le texte n'est remplacé que s'il porte encore
 *    exactement un ancien texte de départ, en français ou en anglais, retours à la ligne mis à part : un texte modifié par
 *    l'administrateur n'est jamais touché.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

if (!class_exists('AdminEmails')) {
    require dirname(__DIR__, 2) . '/components/AdminEmails.php';
}

$run = function ($sql) use ($db) {
    if ($db->sqlQuery($sql) === false) {
        throw new RuntimeException("requête refusée : " . substr($sql, 0, 120));
    }
};
$quote = function ($value) {
    return "'" . str_replace(array("\\", "'"), array("\\\\", "\\'"), (string) $value) . "'";
};
$flat = function ($text) {
    return str_replace(array("\r", "\n"), '', (string) $text);
};

$run("ALTER TABLE `{$prefix}sites` MODIFY `ip` VARCHAR(45) DEFAULT NULL");
echo "Adresse IP des fiches : 45 caractères (IPv6)\n";

$table = $prefix . 'custommessages';
$row = $db->sqlGetRow("SELECT title, description FROM `$table` WHERE messageId = 'submitSite'");
$replaced = false;
if ($row) {
    foreach (array('fr', 'en') as $lang) {
        foreach (AdminEmails::previous($lang) as $old) {
            if ($flat($row['title']) === $flat($old['title']) && $flat($row['description']) === $flat($old['description'])) {
                $new = AdminEmails::texts($lang);
                $run("UPDATE `$table` SET title = " . $quote($new['submitSite']['title']) . ", description = "
                     . $quote($new['submitSite']['description']) . " WHERE messageId = 'submitSite'");
                $replaced = true;
                break 2;
            }
        }
    }
}
echo $replaced
    ? "E-mail « Nouveau site proposé » : nouveau texte\n"
    : "E-mail « Nouveau site proposé » : texte personnalisé ou absent, rien changé\n";
