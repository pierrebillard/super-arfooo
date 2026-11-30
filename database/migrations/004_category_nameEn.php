<?php
/**
 * Super Arfooo - Migration: Add nameEn column to categories
 *
 * Adds an English name field to categories for multilingual support.
 * The original `name` field remains the French (default) name.
 *
 * Usage (historique) : php database/migrations/004_category_nameEn.php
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

echo "=== Super Arfooo - Migration: nameEn for categories ===\n\n";

// Check if column already exists
$result = $mysqli->query("SHOW COLUMNS FROM `{$prefix}categories` LIKE 'nameEn'");
if ($result && $result->num_rows > 0) {
    echo "Column nameEn already exists. Nothing to do.\n";
    $mysqli->close();
    return; // fichier inclus par le Migrator : ne pas arrêter le script appelant
}

$sql = "ALTER TABLE `{$prefix}categories` ADD COLUMN `nameEn` VARCHAR(255) NOT NULL DEFAULT '' AFTER `name`";

if ($mysqli->query($sql)) {
    echo "OK - Column nameEn added to {$prefix}categories\n";
} else {
    echo "ERROR: " . $mysqli->error . "\n";
}

$mysqli->close();
echo "\nMigration complete.\n";
