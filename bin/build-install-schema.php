<?php
/**
 * Super Arfooo - Fabrique l'image de la base d'un annuaire neuf, utilisée par l'assistant d'installation
 *
 *   php bin/build-install-schema.php [--host=localhost] [--user=root] [--pass=]
 *
 * Installe un annuaire dans une base provisoire (tables de départ puis toutes les mises à jour de
 * database/migrations), relit le résultat, et écrit :
 *   install/schema.php : la structure de chaque table, telle que le serveur la décrit ;
 *   install/seed.php   : les lignes de départ et la liste des mises à jour déjà comprises dans l'image.
 * L'assistant crée ainsi la base d'un seul coup, dans son état final, au lieu de rejouer tout l'historique.
 * À relancer après l'ajout d'une mise à jour, pour qu'elle soit comprise dans l'image (sinon l'assistant
 * l'applique simplement après avoir créé les tables). La base provisoire est supprimée à la fin.
 * Jamais accessible depuis un navigateur.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$opt = array('host' => 'localhost', 'user' => 'root', 'pass' => '');
foreach (array_slice($argv, 1) as $arg) {
    if (preg_match('/^--(host|user|pass)=(.*)$/', $arg, $m)) {
        $opt[$m[1]] = $m[2];
    }
}
// Préfixe et valeurs repères : faciles à retrouver dans ce que le serveur renvoie
$prefix = 'zzimage_';
$marks = array(
    'siteRootUrl' => '{SITE_ROOT_URL}',
    'language' => '{LANGUAGE}',
    'languages' => '{LANGUAGE}',          // langues actives (1.7.0) : la seule langue choisie à l'installation
    'siteTitle' => '{SITE_TITLE}',
    'siteDescription' => '{SITE_DESCRIPTION}',
    'directoryOpeningDate' => '{OPENING_DATE}',
    'urlRewriting' => '{URL_REWRITING}',
    'indexNowKey' => '{RANDOM_32}',       // clé propre à chaque annuaire, tirée à l'installation
    'antispamSecret' => '{RANDOM_64}',    // idem
);

mysqli_report(MYSQLI_REPORT_OFF);
require $root . '/install/dbfunctions.php';
require $root . '/install/createdb.php';
require $root . '/components/Migrator.php';

$base = 'sa_image_' . bin2hex(random_bytes(4));
$connexion = sa_db_connexion($opt['host'], $opt['user'], $opt['pass'], $base);
if ($connexion !== true) {
    fwrite(STDERR, "Connexion impossible : " . $connexion[1] . "\n");
    exit(1);
}
$db = $GLOBALS["___mysqli_ston"];
$fail = function ($message) use ($db, $base) {
    mysqli_query($db, "DROP DATABASE IF EXISTS `$base`");
    fwrite(STDERR, $message . "\n");
    exit(1);
};

foreach (createDbTables($prefix, 'https://image.invalid/', 'fr', '1') as $name => $state) {
    if (!$state['created']) {
        $fail("Table $name : " . $state['message']);
    }
}
$migrator = new Migrator($db, $prefix, null, array('DB_HOST' => $opt['host'], 'DB_USER' => $opt['user'],
    'DB_PASS' => $opt['pass'], 'DB_NAME' => $base, 'DB_PREFIX' => $prefix));
$result = $migrator->run();
if ($result['error'] !== '') {
    $fail("Mise à jour en échec : " . $result['error']);
}

$schema = array();
$rows = array();
$references = array();
$tables = array();
$res = mysqli_query($db, "SHOW TABLES");
while ($row = mysqli_fetch_row($res)) {
    $tables[] = $row[0];
}
foreach ($tables as $table) {
    $name = substr($table, strlen($prefix));
    $create = mysqli_fetch_row(mysqli_query($db, "SHOW CREATE TABLE `$table`"));
    $sql = str_replace("CREATE TABLE `" . $table . "`", "CREATE TABLE `{PREFIX}" . $name . "`", $create[1]);
    // Liens entre tables : la table citée prend le préfixe, le nom du lien aussi (il doit être unique dans
    // la base : sans préfixe, un deuxième annuaire dans la même base ne pouvait pas créer ses tables)
    $references[$name] = array();
    if (preg_match_all('/REFERENCES `' . $prefix . '([a-z_]+)`/i', $sql, $found)) {
        $references[$name] = $found[1];
    }
    $sql = str_replace("REFERENCES `" . $prefix, "REFERENCES `{PREFIX}", $sql);
    $sql = str_replace("CONSTRAINT `" . $prefix, "CONSTRAINT `", $sql);
    $sql = str_replace("CONSTRAINT `", "CONSTRAINT `{PREFIX}", $sql);
    if (strpos($sql, $prefix) !== false) {
        $fail("Table $name : le préfixe apparaît à un endroit imprévu");
    }
    // Compteur de numérotation : il se replace tout seul à l'insertion des lignes de départ
    $sql = preg_replace('/ AUTO_INCREMENT=\d+/', '', $sql);
    // Écriture admise par MySQL comme par MariaDB
    $schema[$name] = str_ireplace('current_timestamp()', 'CURRENT_TIMESTAMP', $sql);

    if ($name === 'schema_migrations') {
        continue;
    }
    $data = array();
    $res = mysqli_query($db, "SELECT * FROM `$table`");
    while ($row = mysqli_fetch_assoc($res)) {
        if ($name === 'settings' && isset($marks[$row['key']])) {
            $row['value'] = $marks[$row['key']];
        }
        $data[] = array_values($row);
        $columns = array_keys($row);
    }
    if ($data) {
        $rows[$name] = array('columns' => $columns, 'rows' => $data);
    }
}
$included = $migrator->applied();
sort($included, SORT_STRING);
mysqli_query($db, "DROP DATABASE IF EXISTS `$base`");

// Ordre de création et de remplissage : une table vient après celles qu'elle cite
$ordered = array();
$visiting = array();   // tables en cours de placement, pour ne pas tourner en rond sur un lien circulaire
$place = function ($name) use (&$place, &$ordered, &$visiting, $references) {
    if (isset($ordered[$name]) || isset($visiting[$name])) {
        return;
    }
    $visiting[$name] = true;
    foreach ($references[$name] as $cited) {
        $place($cited);
    }
    $ordered[$name] = true;
};
foreach (array_keys($schema) as $name) {
    $place($name);
}
$sortedSchema = array();
$sortedRows = array();
foreach (array_keys($ordered) as $name) {
    $sortedSchema[$name] = $schema[$name];
    if (isset($rows[$name])) {
        $sortedRows[$name] = $rows[$name];
    }
}
$schema = $sortedSchema;
$rows = $sortedRows;

foreach ($marks as $key => $mark) {
    if (strpos(var_export($rows['settings'], true), $mark) === false) {
        fwrite(STDERR, "Réglage $key absent de l'image\n");
        exit(1);
    }
}

$header = "<?php\n/**\n * Super Arfooo - %s\n *\n * Fichier fabriqué par bin/build-install-schema.php : ne pas le modifier à la main.\n */\nreturn %s;\n";
file_put_contents($root . '/install/schema.php', sprintf($header,
    "structure des tables d'un annuaire neuf ({PREFIX} : préfixe choisi à l'installation)", var_export($schema, true)));
// Lignes de départ : une ligne de la base par ligne du fichier
$line = function (array $values) {
    return 'array(' . implode(', ', array_map(function ($v) {
        return var_export($v, true);
    }, $values)) . ')';
};
$seed = "array(\n    'migrations' => array(\n";
foreach ($included as $name) {
    $seed .= "        " . var_export($name, true) . ",\n";
}
$seed .= "    ),\n    'rows' => array(\n";
foreach ($rows as $name => $table) {
    $seed .= "        " . var_export($name, true) . " => array(\n            'columns' => " . $line($table['columns']) . ",\n            'rows' => array(\n";
    foreach ($table['rows'] as $row) {
        $seed .= "                " . $line($row) . ",\n";
    }
    $seed .= "            ),\n        ),\n";
}
$seed .= "    ),\n)";
file_put_contents($root . '/install/seed.php', sprintf($header,
    "lignes de départ d'un annuaire neuf et mises à jour de la base déjà comprises dans install/schema.php", $seed));

$count = 0;
foreach ($rows as $table) {
    $count += count($table['rows']);
}
echo count($schema) . " tables, $count lignes de départ, " . count($included) . " mises à jour comprises (jusqu'à " . end($included) . ")\n";
