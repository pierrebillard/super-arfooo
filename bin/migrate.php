<?php
/**
 * Super Arfooo - Mise à jour de la base de données (ligne de commande)
 *
 *   php bin/migrate.php                  applique les migrations en attente
 *   php bin/migrate.php --status         liste les migrations appliquées et en attente
 *   php bin/migrate.php --mark-applied=017
 *        note comme appliquées, sans les exécuter, toutes les migrations jusqu'à 017 incluse
 *        (pour une base déjà mise à jour à la main avant l'arrivée de cet outil)
 *
 * Utilise config/db.php. Jamais accessible depuis un navigateur.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require $root . '/config/db.php';
require $root . '/components/Migrator.php';

$cfg = $dbConfig;
$mysqli = new mysqli($cfg['DB_HOST'], $cfg['DB_USER'], $cfg['DB_PASS'], $cfg['DB_NAME']);
if ($mysqli->connect_error) {
    fwrite(STDERR, "Connexion impossible : " . $mysqli->connect_error . "\n");
    exit(1);
}
$migrator = new Migrator($mysqli, $cfg['DB_PREFIX'], null, $cfg);
$args = array_slice($argv, 1);

if (in_array('--status', $args, true)) {
    $applied = $migrator->applied();
    foreach ($migrator->available() as $name) {
        echo (in_array($name, $applied, true) ? '[appliquée] ' : '[en attente] ') . $name . "\n";
    }
    exit(0);
}

foreach ($args as $arg) {
    if (preg_match('/^--mark-applied=(\d{3})$/', $arg, $m)) {
        $names = array_values(array_filter($migrator->available(), function ($n) use ($m) {
            return substr($n, 0, 3) <= $m[1];
        }));
        $migrator->markApplied($names);
        echo count($names) . " migration(s) notée(s) comme appliquée(s), jusqu'à " . $m[1] . ".\n";
        exit(0);
    }
}

$pending = $migrator->pending();
if (!$pending) {
    echo "La base est à jour.\n";
    exit(0);
}
echo count($pending) . " migration(s) en attente : " . implode(', ', $pending) . "\n";
$result = $migrator->run();
foreach ($result['applied'] as $name) {
    echo "  appliquée : $name\n";
}
if ($result['error'] !== '') {
    fwrite(STDERR, "ERREUR : " . $result['error'] . "\n");
    exit(1);
}
// Les réglages sont mis en cache par l'annuaire : vider le cache après une mise à jour
foreach (glob($root . '/cache/arfooo_cache_*') ?: array() as $f) {
    @unlink($f);
}
echo "Base à jour.\n";
