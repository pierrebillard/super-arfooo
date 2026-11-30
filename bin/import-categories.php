<?php
/**
 * Super Arfooo - Import des catégories de départ (ligne de commande)
 *
 *   php bin/import-categories.php                     ajoute les catégories qui manquent, relie celles de même nom
 *   php bin/import-categories.php --no-name-match     ne relie pas par le nom (tout ce qui n'est pas déjà relié est créé)
 *   php bin/import-categories.php --map=fichier.json  relie à la main : {"cle-de-la-taxonomie": idCategorie, ...} ;
 *                                                     une catégorie reliée est déplacée sous son nouveau parent si besoin
 *
 * Rien n'est supprimé ni renommé. Même travail que la page « Catégories de départ » de l'administration.
 * Utilise config/db.php. Jamais accessible depuis un navigateur.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require $root . '/config/db.php';
require $root . '/components/CategoryTaxonomy.php';

$args = array_slice($argv, 1);
$map = array();
foreach ($args as $arg) {
    if (strpos($arg, '--map=') === 0) {
        $map = json_decode((string) @file_get_contents(substr($arg, 6)), true);
        if (!is_array($map)) {
            fwrite(STDERR, "Fichier de correspondance illisible : " . substr($arg, 6) . "\n");
            exit(1);
        }
    }
}

$cfg = $dbConfig;
$mysqli = new mysqli($cfg['DB_HOST'], $cfg['DB_USER'], $cfg['DB_PASS'], $cfg['DB_NAME']);
if ($mysqli->connect_error) {
    fwrite(STDERR, "Connexion impossible : " . $mysqli->connect_error . "\n");
    exit(1);
}

try {
    $importer = new CategoryTaxonomy($mysqli, $cfg['DB_PREFIX']);
    $r = $importer->import($map, !in_array('--no-name-match', $args, true));
} catch (Exception $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}

// Caches : listes de catégories et vocabulaire de détection
foreach (glob($root . '/cache/arfooo_cache_*') ?: array() as $f) {
    @unlink($f);
}
@unlink($root . '/cache/category_vocabulary.php');

echo "Créées : {$r['created']} | reliées : {$r['linked']} | déplacées : {$r['moved']} | complétées : {$r['completed']}\n";
