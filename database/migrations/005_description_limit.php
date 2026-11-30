<?php
/**
 * Super Arfooo - Migration: Remove character limit on description
 *
 * Sets siteDescriptionMaxLength to 0 (no hard limit).
 * Quality scoring is now word-based via the SEO bar (200-400 words = optimal).
 *
 * Usage (historique) : php database/migrations/005_description_limit.php
 */

$configDir = dirname(dirname(__DIR__));
// Paramètres fournis par install/Migrator.php, sinon ceux de config/db.php
if (!isset($dbConfig) || !is_array($dbConfig)) {
    require $configDir . '/config/db.php';
}

$prefix = $dbConfig['DB_PREFIX'];

$mysqli = new mysqli(
    $dbConfig['DB_HOST'],
    $dbConfig['DB_USER'],
    $dbConfig['DB_PASS'],
    $dbConfig['DB_NAME']
);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error . "\n");
}

$mysqli->set_charset("utf8mb4");

echo "=== Super Arfooo - Migration: Remove description character limit ===\n\n";

// Table des réglages : `settings` (colonnes key / value). L'ancienne version visait une table `config`
// qui n'existe pas. La limite définitive (800 à 6000 caractères) est posée ensuite par la migration 009.
$sql = "UPDATE `{$prefix}settings` SET `value` = '0' WHERE `key` = 'siteDescriptionMaxLength'";

if ($mysqli->query($sql)) {
    echo "OK - siteDescriptionMaxLength set to 0 (no limit) in {$prefix}config\n";
    echo "     Word-based SEO scoring now drives quality feedback (200-400 words = optimal).\n";
} else {
    echo "ERROR: " . $mysqli->error . "\n";
}

$mysqli->close();
echo "\nMigration complete.\n";
