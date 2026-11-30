<?php
/**
 * Super Arfooo - Migration 058 : noms des modèles d'e-mails dans la langue de l'annuaire
 *
 * Un annuaire repris d'Arfooo garde les noms d'origine de ses modèles d'e-mails (colonne userText, affichée dans
 * Réglages > Modèles d'e-mails et dans la liste des e-mails de la page Sites en attente) : « When you validate
 * a site », « Emails recived when new comment was posted »... Ils prennent le nom d'un annuaire neuf
 * (install/messages.php), en français ou en anglais selon le réglage language.
 * Un nom n'est remplacé que s'il porte encore exactement le texte d'Arfooo : un nom choisi par l'administrateur
 * n'est jamais touché. Les modèles ajoutés par l'administrateur ne sont pas concernés.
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

// Noms de départ d'Arfooo, et celui de la première version de la demande de correction
$previous = array(
    'validateSite' => 'When you validate a site',
    'refuseSite' => 'For mail received by the webmaster if the site is refused',
    'banSite' => 'For mail received by the webmaster if the site is banned',
    'submitSite' => 'Received by administrator the directory when a site is submitted',
    'webmasterSubmitSite' => 'Email received by the webmaster when he submitt a site',
    'newsletterEmailAdd' => 'Email received by the user who add his email to newsletter',
    'newsletterEmailDel' => 'Email received by the user who delete his email from newsletter',
    'siteEmail' => 'Email received by the user who submit site and confirm email is ON.',
    'userEmail' => 'Email received by the user who register to confirm his email.',
    'newsletterFooter' => 'Newsletter footer',
    'newComment' => 'Emails recived when new comment was posted',
    'newSiteProblem' => 'Emails recived when new site problem was posted',
    'webmasterContact' => 'Webmaster contact',
    'correctionSite' => 'Demande de correction',
);

$settings = $prefix . 'settings';
$lang = (string) $db->sqlGet("SELECT `value` FROM `$settings` WHERE `key` = 'language'") === 'en' ? 'en' : 'fr';

// Lu dans une fonction : install/messages.php pose ses propres variables
$loadMessages = function () {
    return require dirname(__DIR__, 2) . '/install/messages.php';
};
$messages = $loadMessages();

$table = $prefix . 'custommessages';
$renamed = array();
foreach ($previous as $messageId => $old) {
    if (empty($messages[$lang][$messageId]['userText'])) {
        continue;
    }
    $current = $db->sqlGet("SELECT userText FROM `$table` WHERE messageId = " . $quote($messageId));
    if ($current === false || $current === null || trim((string) $current) !== $old) {
        continue;
    }
    $run("UPDATE `$table` SET userText = " . $quote($messages[$lang][$messageId]['userText'])
         . " WHERE messageId = " . $quote($messageId));
    $renamed[] = $messageId;
}
echo $renamed
    ? "Noms des modèles d'e-mails mis à jour (" . $lang . ") : " . implode(', ', $renamed) . "\n"
    : "Noms des modèles d'e-mails : déjà à jour ou choisis par l'administrateur, rien changé\n";
