<?php
/**
 * Super Arfooo - Migration 045 : nouveaux textes des e-mails de décision (site validé, refusé, correction demandée)
 *
 * Les e-mails validateSite, banSite et correctionSite prennent le texte de components/DecisionEmails.php : objet
 * au nom de l'annuaire, adresse du site, puis deux encarts (inscription sur l'annuaire de Super Webmaster,
 * script Super Arfooo pour devenir annuairiste) que l'administrateur garde, modifie ou retire dans Réglages > E-mails.
 * Un e-mail n'est remplacé que s'il porte encore exactement l'ancien texte de départ, en français ou en anglais
 * (retours à la ligne mis à part) : un texte modifié par l'administrateur n'est jamais touché.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

if (!class_exists('DecisionEmails')) {
    require dirname(__DIR__, 2) . '/components/DecisionEmails.php';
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
$table = $prefix . 'custommessages';

$replaced = array();
foreach (array('validateSite', 'banSite', 'correctionSite') as $messageId) {
    $row = $db->sqlGetRow("SELECT title, description FROM `$table` WHERE messageId = " . $quote($messageId));
    if (!$row) {
        continue;
    }
    foreach (array('fr', 'en') as $lang) {
        $old = DecisionEmails::previous($lang);
        if ($flat($row['title']) !== $flat($old[$messageId]['title'])
            || $flat($row['description']) !== $flat($old[$messageId]['description'])) {
            continue;
        }
        $new = DecisionEmails::texts($lang);
        $run("UPDATE `$table` SET title = " . $quote($new[$messageId]['title']) . ", description = "
             . $quote($new[$messageId]['description']) . " WHERE messageId = " . $quote($messageId));
        $replaced[] = $messageId;
        break;
    }
}
echo $replaced
    ? "E-mails de décision mis à jour : " . implode(', ', $replaced) . "\n"
    : "E-mails de décision : textes personnalisés, rien changé\n";
