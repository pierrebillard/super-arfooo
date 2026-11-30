<?php
/**
 * Super Arfooo - Migration 058 : noms des modèles d'e-mails dans la langue de l'annuaire
 *
 * Un annuaire repris d'Arfooo garde les noms d'origine de ses modèles d'e-mails (colonne userText, affichée dans
 * Réglages > Modèles d'e-mails et dans la liste des e-mails de la page Sites en attente) : « When you validate
 * a site », « Emails recived when new comment was posted »... Ils prennent le nom d'un annuaire neuf, en français
 * ou en anglais selon le réglage language.
 * Un nom n'est remplacé que s'il porte encore exactement le texte d'Arfooo : un nom choisi par l'administrateur
 * n'est jamais touché. Les modèles ajoutés par l'administrateur ne sont pas concernés.
 *
 * Les nouveaux noms sont écrits ici, et non lus dans install/messages.php : le dossier install/ est supprimé
 * après l'installation et la mise à jour ne le recopie pas (en 1.3.2, la lecture de ce fichier arrêtait la mise
 * à jour). Ce sont les mêmes textes que les « userText » de install/messages.php.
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

// Noms d'un annuaire neuf (userText de install/messages.php)
$names = array(
    'fr' => array(
        'validateSite' => 'Envoyé au webmaster quand son site est validé',
        'refuseSite' => 'Envoyé au webmaster quand son site est refusé',
        'banSite' => 'Envoyé au webmaster quand son site est refusé pour de bon, avec la raison',
        'submitSite' => 'Envoyé à l\'administrateur à chaque site proposé',
        'webmasterSubmitSite' => 'Envoyé au webmaster quand il propose un site',
        'newsletterEmailAdd' => 'Envoyé à la personne qui s\'abonne à la newsletter',
        'newsletterEmailDel' => 'Envoyé à la personne qui se désabonne de la newsletter',
        'siteEmail' => 'Envoyé au webmaster sans compte, quand la confirmation par e-mail est en service',
        'userEmail' => 'Envoyé au webmaster qui crée un compte, pour confirmer son adresse',
        'newsletterFooter' => 'Pied de la newsletter',
        'newComment' => 'Envoyé à l\'administrateur à chaque nouvel avis',
        'newSiteProblem' => 'Envoyé à l\'administrateur à chaque problème signalé',
        'webmasterContact' => 'Message d\'un visiteur au webmaster d\'une fiche',
        'correctionSite' => 'Envoyé au webmaster quand un modérateur demande une correction',
    ),
    'en' => array(
        'validateSite' => 'Sent to the webmaster when the site is approved',
        'refuseSite' => 'Sent to the webmaster when the site is rejected',
        'banSite' => 'Sent to the webmaster when the site is refused for good, with the reason',
        'submitSite' => 'Sent to the administrator for each submitted site',
        'webmasterSubmitSite' => 'Sent to the webmaster who submits a site',
        'newsletterEmailAdd' => 'Sent to the person who subscribes to the newsletter',
        'newsletterEmailDel' => 'Sent to the person who unsubscribes from the newsletter',
        'siteEmail' => 'Sent to a webmaster without an account, when email confirmation is on',
        'userEmail' => 'Sent to the webmaster who creates an account, to confirm the address',
        'newsletterFooter' => 'Newsletter footer',
        'newComment' => 'Sent to the administrator for each new review',
        'newSiteProblem' => 'Sent to the administrator for each reported problem',
        'webmasterContact' => 'Message from a visitor to the webmaster of a listing',
        'correctionSite' => 'Sent to the webmaster when a moderator asks for a correction',
    ),
);

$settings = $prefix . 'settings';
$lang = (string) $db->sqlGet("SELECT `value` FROM `$settings` WHERE `key` = 'language'") === 'en' ? 'en' : 'fr';

$table = $prefix . 'custommessages';
$renamed = array();
foreach ($previous as $messageId => $old) {
    $new = $names[$lang][$messageId];
    $current = $db->sqlGet("SELECT userText FROM `$table` WHERE messageId = " . $quote($messageId));
    if ($current === false || $current === null || trim((string) $current) !== $old || $new === $old) {
        continue;
    }
    $run("UPDATE `$table` SET userText = " . $quote($new) . " WHERE messageId = " . $quote($messageId));
    $renamed[] = $messageId;
}
echo $renamed
    ? "Noms des modèles d'e-mails mis à jour (" . $lang . ") : " . implode(', ', $renamed) . "\n"
    : "Noms des modèles d'e-mails : déjà à jour ou choisis par l'administrateur, rien changé\n";
