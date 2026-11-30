<?php
/**
 * Super Arfooo - Migration 046 : e-mails aux webmasters et aux visiteurs au nouveau format
 *
 * Objet court au nom de l'annuaire (« Annuaire [directory short name] : votre site vient d'être validé »), sans le
 * nom ni l'adresse du site ; pas de titre qui répète l'objet, une à trois phrases, un bouton pour l'action du
 * message (dans l'accusé de réception : l'accélération payante, components/SpeedUp.php), et dans les e-mails de
 * décision les deux encarts en version courte (components/WebmasterEmails.php).
 * Un e-mail n'est remplacé que s'il porte encore exactement un ancien texte de départ (versions 044 et 045, ou plus
 * ancienne pour les e-mails de décision), en français ou en anglais, retours à la ligne mis à part : un texte modifié
 * par l'administrateur n'est jamais touché. Le nouveau texte est pris dans la langue de l'ancien.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

foreach (array('DecisionEmails', 'WebmasterEmails') as $class) {
    if (!class_exists($class)) {
        require dirname(__DIR__, 2) . '/components/' . $class . '.php';
    }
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
foreach (WebmasterEmails::IDS as $messageId) {
    $row = $db->sqlGetRow("SELECT title, description FROM `$table` WHERE messageId = " . $quote($messageId));
    if (!$row) {
        continue;
    }
    foreach (array('fr', 'en') as $lang) {
        $known = false;
        foreach (WebmasterEmails::previous($lang, $messageId) as $old) {
            if ($flat($row['title']) === $flat($old['title']) && $flat($row['description']) === $flat($old['description'])) {
                $known = true;
                break;
            }
        }
        if (!$known) {
            continue;
        }
        $new = WebmasterEmails::texts($lang);
        $run("UPDATE `$table` SET title = " . $quote($new[$messageId]['title']) . ", description = "
             . $quote($new[$messageId]['description']) . " WHERE messageId = " . $quote($messageId));
        $replaced[] = $messageId;
        break;
    }
}
echo $replaced
    ? "E-mails mis au nouveau format : " . implode(', ', $replaced) . "\n"
    : "E-mails : textes personnalisés, rien changé\n";
