<?php
/**
 * Super Arfooo - Contrôle avant de publier une version (ligne de commande, sur l'ordinateur de publication)
 *
 *   php bin/check-release.php           tous les contrôles
 *   php bin/check-release.php --fast    sans le contrôle de syntaxe des fichiers PHP (le plus long)
 *
 * Vérifie ce qu'aucun essai à la main ne voit d'un coup d'œil :
 *   1. la syntaxe de chaque fichier PHP suivi par git, avec le PHP qui lance ce script ;
 *   2. les textes : mêmes clés en français et en anglais, dans chaque dossier de langue ;
 *   3. les gabarits : chaque texte appelé par {'clé'|lang} existe dans le fichier de langue de sa partie du site ;
 *   4. l'installation neuve : les mises à jour que install/seed.php déclare déjà comprises existent, et les
 *      réglages qu'elles ajoutent sont bien dans les données de départ (sinon un annuaire neuf et un annuaire
 *      mis à jour n'auraient pas les mêmes réglages).
 * Sortie : la liste des écarts, et le code 1 s'il y en a (0 sinon). Ne modifie rien.
 * Jamais accessible depuis un navigateur.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = str_replace('\\', '/', dirname(__DIR__)) . '/';
$fast = in_array('--fast', $argv, true);
$problems = array();
$note = function ($section, $message) use (&$problems) {
    $problems[$section][] = $message;
};

// Fichiers suivis par git (sinon, tous ceux du dossier)
$tracked = array();
exec('git -C ' . escapeshellarg(rtrim($root, '/')) . ' -c core.quotepath=off ls-files', $tracked, $code);
if ($code !== 0 || !$tracked) {
    $tracked = array();
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $tracked[] = substr(str_replace('\\', '/', $f->getPathname()), strlen($root));
    }
}
$tracked = array_values(array_filter($tracked, function ($f) use ($root) {
    return $f !== '' && is_file($root . $f);
}));

// 1. Syntaxe
$phpFiles = array_values(array_filter($tracked, function ($f) {
    return substr($f, -4) === '.php';
}));
if (!$fast) {
    foreach ($phpFiles as $f) {
        $out = array();
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($root . $f) . ' 2>&1', $out, $code);
        if ($code !== 0) {
            $note('Syntaxe PHP', $f . ' : ' . trim(implode(' ', $out)));
        }
    }
}

// 2. Textes : mêmes clés dans les deux langues
$load = function ($path) {
    $language = array();
    include $path;
    return is_array($language) ? $language : array();
};
$dictionaries = array();
foreach (array('languages', 'admin/languages', 'moderation/languages', 'install/languages') as $dir) {
    $fr = is_file($root . $dir . '/fr.php') ? $load($root . $dir . '/fr.php') : null;
    $en = is_file($root . $dir . '/en.php') ? $load($root . $dir . '/en.php') : null;
    if ($fr === null || $en === null) {
        $note('Textes', $dir . ' : fr.php ou en.php absent');
        continue;
    }
    $dictionaries[$dir] = $fr;
    foreach (array_diff(array_keys($fr), array_keys($en)) as $key) {
        // Une clé qui est elle-même la phrase anglaise (héritage d'Arfooo) s'affiche telle quelle en anglais
        if (strpos($key, ' ') === false) {
            $note('Textes', $dir . '/en.php : clé absente « ' . $key . ' »');
        }
    }
    foreach (array_diff(array_keys($en), array_keys($fr)) as $key) {
        $note('Textes', $dir . '/fr.php : clé absente « ' . $key . ' »');
    }
}

// 3. Gabarits : textes appelés
$modules = array('admin/templates/' => 'admin/languages', 'moderation/templates/' => 'moderation/languages', 'templates/' => 'languages');
foreach ($tracked as $f) {
    if (substr($f, -4) !== '.tpl') {
        continue;
    }
    $dir = null;
    foreach ($modules as $prefix => $languageDir) {
        if (strpos($f, $prefix) === 0) {
            $dir = $languageDir;
            break;
        }
    }
    if ($dir === null || !isset($dictionaries[$dir])) {
        continue;
    }
    // Les commentaires {* ... *} des gabarits ne sont pas du texte affiché
    $source = preg_replace('/\{\*.*?\*\}/s', '', (string) file_get_contents($root . $f));
    if (preg_match_all('/([\'"])((?:(?!\1)[^\\\\{}$`])+)\1\|lang\b/', $source, $m)) {
        foreach (array_unique($m[2]) as $key) {
            if (!isset($dictionaries[$dir][$key])) {
                $note('Gabarits', $f . ' : texte « ' . $key . ' » absent de ' . $dir . '/fr.php');
            }
        }
    }
}

// 4. Installation neuve et mises à jour
$seed = is_file($root . 'install/seed.php') ? require $root . 'install/seed.php' : null;
if (!is_array($seed) || empty($seed['migrations']) || empty($seed['rows']['settings'])) {
    $note('Installation', 'install/seed.php illisible');
} else {
    $columns = $seed['rows']['settings']['columns'];
    $keyIndex = array_search('key', $columns, true);
    $seeded = array();
    foreach ($seed['rows']['settings']['rows'] as $row) {
        $seeded[$row[$keyIndex]] = true;
    }
    foreach ($seed['migrations'] as $name) {
        $path = $root . 'database/migrations/' . $name;
        if (!is_file($path)) {
            $note('Installation', 'install/seed.php déclare ' . $name . ', absente de database/migrations/');
            continue;
        }
        if (substr($name, -4) === '.sql'
            && preg_match_all('/INSERT INTO `\{PREFIX\}settings`[^;]*?SELECT\s+\'([A-Za-z0-9_]+)\'/s', (string) file_get_contents($path), $m)) {
            foreach (array_unique($m[1]) as $key) {
                if (!isset($seeded[$key])) {
                    $note('Installation', 'réglage « ' . $key . ' » ajouté par ' . $name . ' mais absent de install/seed.php');
                }
            }
        }
    }
    // Une mise à jour ne doit rien lire dans install/ : ce dossier est supprimé après l'installation et la mise à
    // jour ne le recopie pas (la 058 de la 1.3.2 lisait install/messages.php et arrêtait la mise à jour)
    foreach (glob($root . 'database/migrations/[0-9][0-9][0-9]_*.php') ?: array() as $path) {
        $code = (string) preg_replace('~/\*.*?\*/|//[^\n]*~s', '', (string) file_get_contents($path));
        if (preg_match('~\b(require|include)(_once)?\b[^;]*install/~', $code)) {
            $note('Installation', basename($path) . ' lit un fichier du dossier install/, absent d\'un annuaire installé');
        }
    }
    $available = array_map('basename', glob($root . 'database/migrations/[0-9][0-9][0-9]_*') ?: array());
    $later = array_diff($available, $seed['migrations']);
    if ($later) {
        echo count($later) . " mise(s) à jour plus récente(s) que l'image d'installation (jouées par l'assistant) : " . implode(', ', $later) . "\n";
    }
}

$total = 0;
foreach ($problems as $section => $list) {
    echo "\n== " . $section . " : " . count($list) . " écart(s)\n";
    foreach ($list as $line) {
        echo "  - " . $line . "\n";
    }
    $total += count($list);
}
printf("\n%s : %d fichier(s) PHP%s, %d gabarit(s), %d dossier(s) de langue. %s\n", basename(__FILE__), count($phpFiles),
    $fast ? ' (syntaxe non contrôlée)' : '', count(array_filter($tracked, function ($f) {
        return substr($f, -4) === '.tpl';
    })), count($dictionaries), $total ? $total . ' écart(s) à corriger.' : 'Aucun écart.');
exit($total ? 1 : 0);
