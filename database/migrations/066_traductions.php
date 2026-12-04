<?php
/**
 * Super Arfooo - Migration 066 : traductions enregistrées dans l'administration (version 1.7.0)
 *
 * - table translations : textes de l'interface traduits dans Annuaire > Traductions (partie site, admin ou
 *   moderation), lus avant les fichiers de langue ;
 * - table content_translations : contenus traduits (catégories, pages et e-mails, réglages, partenaires), le texte
 *   d'origine restant dans sa table ;
 * - guides.language (langue de la page, celle de l'annuaire pour les pages existantes) et guides.translationOf
 *   (page dont celle-ci est la traduction) ;
 * - réglage « languageNames » : langues ajoutées par l'administrateur sans fichier de langue livré (JSON code => nom) ;
 * - langues déjà actives autres que celle par défaut (essai de la 1.7.0) : leurs e-mails de départ
 *   (components/StarterMessages.php), comme quand une langue est activée dans les réglages.
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$run = function ($sql, $what) use ($db) {
    if ($db->sqlQuery($sql) === false) {
        throw new RuntimeException("requête refusée : $what");
    }
};

$run("CREATE TABLE IF NOT EXISTS `{$prefix}translations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lang` char(2) NOT NULL,
  `area` varchar(16) NOT NULL DEFAULT 'site',
  `phraseKey` varchar(191) NOT NULL,
  `text` mediumtext NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lang_area_key` (`lang`,`area`,`phraseKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin", "table translations");

$run("CREATE TABLE IF NOT EXISTS `{$prefix}content_translations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lang` char(2) NOT NULL,
  `objectType` varchar(32) NOT NULL,
  `objectId` varchar(64) NOT NULL,
  `field` varchar(64) NOT NULL,
  `value` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lang_object_field` (`lang`,`objectType`,`objectId`,`field`),
  KEY `type_field_value` (`objectType`,`field`,`lang`,`value`(100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci", "table content_translations");

$settings = $prefix . 'settings';
$language = (string) $db->sqlGet("SELECT `value` FROM `$settings` WHERE `key` = 'language'");
$language = preg_match('/^[a-z]{2}$/', $language) ? $language : 'fr';

$guides = $prefix . 'guides';
if ($db->sqlGetRow("SHOW TABLES LIKE '$guides'")) {
    if (!$db->sqlGetRow("SHOW COLUMNS FROM `$guides` WHERE Field = 'language'")) {
        $run("ALTER TABLE `$guides` ADD COLUMN `language` char(2) DEFAULT NULL AFTER `kind`", "colonne guides.language");
        $run("UPDATE `$guides` SET `language` = '$language' WHERE `language` IS NULL", "langue des guides");
        $run("ALTER TABLE `$guides` ADD KEY `kind_language` (`kind`,`language`,`active`)", "index guides.kind_language");
    }
    if (!$db->sqlGetRow("SHOW COLUMNS FROM `$guides` WHERE Field = 'translationOf'")) {
        $run("ALTER TABLE `$guides` ADD COLUMN `translationOf` int(10) unsigned DEFAULT NULL AFTER `language`,"
            . " ADD KEY `translationOf` (`translationOf`)", "colonne guides.translationOf");
    }
}

if (!$db->sqlGetRow("SELECT `key` FROM `$settings` WHERE `key` = 'languageNames'")) {
    $run("INSERT INTO `$settings` (`key`, `value`) VALUES ('languageNames', '')", "réglage languageNames");
}

// E-mails de départ des langues déjà actives (autres que celle par défaut) : mêmes règles que
// ContentTranslation::seedMessages, appelée quand une langue est activée dans Réglages
require_once dirname(__DIR__, 2) . '/components/StarterMessages.php';
$starter = StarterMessages::all();
$active = (string) $db->sqlGet("SELECT `value` FROM `$settings` WHERE `key` = 'languages'");
$pages = array('directoryDescription', 'aboutPage', 'legalNotice', 'contactPage', 'partnerPage', 'directoryCondition');
$messages = array();
if ($res = $db->sqlQuery("SELECT messageId, description, type FROM `{$prefix}custommessages`")) {
    while ($row = $db->sqlFetchArray($res)) {
        $messages[] = $row;
    }
}
// Texte entre apostrophes pour MySQL (même échappement que mysqli_real_escape_string en utf8mb4)
$quote = function ($value) {
    return "'" . strtr((string) $value, array("\\" => "\\\\", "\0" => "\\0", "\n" => "\\n", "\r" => "\\r",
        "'" => "\\'", '"' => '\\"', "\x1a" => "\\Z")) . "'";
};
foreach (array_unique(explode(',', $active)) as $lang) {
    $lang = trim($lang);
    if (!preg_match('/^[a-z]{2}$/', $lang) || $lang === $language || empty($starter[$lang])) {
        continue;
    }
    foreach ($messages as $row) {
        $id = (string) $row['messageId'];
        if (empty($starter[$lang][$id])) {
            continue;
        }
        if ($row['type'] !== 'email' || in_array($id, $pages, true)) {
            $original = isset($starter[$language][$id]['description']) ? trim((string) $starter[$language][$id]['description']) : null;
            if ($original === null || trim((string) $row['description']) !== $original) {
                continue;
            }
        }
        foreach (array('title', 'description', 'userText') as $field) {
            if (!isset($starter[$lang][$id][$field]) || (string) $starter[$lang][$id][$field] === '') {
                continue;
            }
            $run("INSERT IGNORE INTO `{$prefix}content_translations` (lang, objectType, objectId, field, value) VALUES ("
                . $quote($lang) . ", 'custommessage', " . $quote($id) . ", " . $quote($field) . ", "
                . $quote($starter[$lang][$id][$field]) . ")", "e-mail de départ $id ($lang)");
        }
    }
}
