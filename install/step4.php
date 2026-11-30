<?php
/**
 * Super Arfooo - Assistant d'installation, étape 4 : connexion à la base et création des tables
 *
 * Une base qui contient déjà un annuaire sous ce préfixe n'est jamais modifiée ici : l'assistant propose de le
 * reprendre (reprise.php), ce qui sert à passer d'Arfooo ou d'Arfooo Ultimate à Super Arfooo.
 * Ordre : contrôle des champs, connexion, base vide pour ce préfixe, tables et données de départ dans leur
 * état final (createdb.php), mises à jour plus récentes que cette image s'il y en a (database/migrations),
 * puis seulement à la fin l'écriture de config/db.php. Une erreur renvoie à l'étape 3
 * avec un message lisible ; un rechargement de la page après succès réaffiche le résumé sans tout refaire.
 * Si la création échoue en route, les tables posées par cet essai sont retirées : sans cela, le nouvel essai
 * répondait « cette base contient déjà un annuaire ».
 */
require __DIR__ . '/includes/commun.php';

if (empty($_SESSION['selectedLanguage'])) {
    header('Location: index.php');
    exit;
}
$lang = sa_charge_langue($_SESSION['selectedLanguage']);
require_once __DIR__ . '/dbfunctions.php';
require_once __DIR__ . '/createdb.php';
require_once SA_ROOT . 'components/Migrator.php';

$dejaFait = !empty($_SESSION['sa_installation']) && !empty($_SESSION['sa_resume']);
if (sa_deja_installe() && !$dejaFait) {
    sa_page_deja_installe($lang);
}

if (!$dejaFait) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Location: step3.php');
        exit;
    }
    $serveur = trim((string) ($_POST['mysqlServer'] ?? ''));
    $utilisateur = trim((string) ($_POST['mysqlUser'] ?? ''));
    $motDePasse = (string) ($_POST['mysqlPassword'] ?? '');
    $base = trim((string) ($_POST['mysqlDatabaseName'] ?? ''));
    $prefixe = trim((string) ($_POST['mysqlTablesPrefix'] ?? ''));
    $_SESSION['mysqlServer'] = $serveur;
    $_SESSION['mysqlUser'] = $utilisateur;
    $_SESSION['mysqlDatabaseName'] = $base;
    $_SESSION['mysqlTablesPrefix'] = $prefixe;

    $retour = function ($message) {
        sa_flash('db_error', $message);
        header('Location: step3.php');
        exit;
    };
    if ($serveur === '' || $utilisateur === '' || $base === '') {
        $retour(sa_t('db_error_required'));
    }
    // Majuscules admises ici : l'installateur d'Arfooo proposait « Arfooo_ », et un annuaire existant peut être repris
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{0,19}$/', $prefixe)) {
        $retour(sa_t('db_error_prefix'));
    }
    if (!preg_match('/^[A-Za-z0-9_$-]{1,64}$/', $base)) {
        $retour(sa_t('db_error_name'));
    }
    $connexion = sa_db_connexion($serveur, $utilisateur, $motDePasse, $base);
    if ($connexion !== true) {
        $retour(sprintf(sa_t($connexion[0] === 'connect' ? 'db_error_connect' : 'db_error_select'), $base) . ' ' . $connexion[1]);
    }
    $existe = mysqli_query($GLOBALS["___mysqli_ston"], "SHOW TABLES LIKE '" . mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $prefixe) . "settings'");
    if ($existe && mysqli_num_rows($existe) > 0) {
        // Un annuaire est déjà là (Arfooo, Arfooo Ultimate, Super Arfooo) : on propose de le reprendre, sans rien y écrire ici
        $trouve = sa_annuaire_existant($prefixe);
        if ($trouve) {
            $_SESSION['sa_reprise'] = array('serveur' => $serveur, 'utilisateur' => $utilisateur, 'motDePasse' => $motDePasse,
                'base' => $base, 'prefixe' => $prefixe) + $trouve;
            header('Location: reprise.php');
            exit;
        }
        $retour(sa_t('db_error_tables'));
    }
    if (!preg_match('/^[a-z][a-z0-9_]{0,19}$/', $prefixe)) {
        $retour(sa_t('db_error_prefix'));
    }

    // Tables déjà là avant cet essai, avec ce préfixe : elles ne seront jamais retirées
    $tablesDuPrefixe = function () use ($prefixe) {
        $out = array();
        $r = @mysqli_query($GLOBALS["___mysqli_ston"], "SHOW TABLES");
        while ($r && ($row = mysqli_fetch_row($r))) {
            if (stripos($row[0], $prefixe) === 0) {
                $out[] = $row[0];
            }
        }
        return $out;
    };
    $dejaLa = $tablesDuPrefixe();

    $tables = createDbTables($prefixe, $_SESSION['siteRootUrl'] ?? sa_adresse_annuaire(), $lang, $_SESSION['urlRewriting'] ?? '1');
    $enEchec = array();
    foreach ($tables as $nom => $t) {
        if (!$t['created']) {
            $enEchec[$nom] = $t['message'];
        }
    }
    $migrations = array('applied' => array(), 'error' => '');
    if (!$enEchec) {
        $migrator = new Migrator($GLOBALS["___mysqli_ston"], $prefixe, null, array(
            'DB_HOST' => $serveur, 'DB_USER' => $utilisateur, 'DB_PASS' => $motDePasse, 'DB_NAME' => $base, 'DB_PREFIX' => $prefixe));
        $migrations = $migrator->run();
    }
    $reussi = !$enEchec && $migrations['error'] === '';
    if ($reussi) {
        $config = array('DB_HOST' => $serveur, 'DB_USER' => $utilisateur, 'DB_PASS' => $motDePasse, 'DB_NAME' => $base,
            'DB_PREFIX' => $prefixe, 'DB_INSTALLED' => true);
        if (@file_put_contents(SA_ROOT . 'config/db.php', "<?php\n \$dbConfig = " . var_export($config, true) . ";\n ?>") === false) {
            $reussi = false;
            $migrations['error'] = sa_t('config_not_written');
        }
    }
    if (!$reussi) {
        // Essai manqué : on retire ce qu'il a créé (et rien d'autre), pour que le suivant reparte d'une base propre
        $attendues = array_map('strtolower', array_merge(array_keys($tables), array('schema_migrations')));
        @mysqli_query($GLOBALS["___mysqli_ston"], "SET FOREIGN_KEY_CHECKS = 0");
        foreach (array_diff($tablesDuPrefixe(), $dejaLa) as $table) {
            if (in_array(strtolower(substr($table, strlen($prefixe))), $attendues, true)) {
                @mysqli_query($GLOBALS["___mysqli_ston"], "DROP TABLE IF EXISTS `" . str_replace('`', '', $table) . "`");
            }
        }
        @mysqli_query($GLOBALS["___mysqli_ston"], "SET FOREIGN_KEY_CHECKS = 1");
    }
    $_SESSION['sa_resume'] = array(
        'reussi' => $reussi,
        'tables' => count($tables) - count($enEchec),
        'migrations' => count($migrations['applied']),
        'version' => (string) mysqli_get_server_info($GLOBALS["___mysqli_ston"]),
        'echecs' => $enEchec,
        'erreur' => $migrations['error'],
    );
    if ($reussi) {
        $_SESSION['sa_installation'] = true;
        $_SESSION['mysqlPassword'] = $motDePasse; // pour créer le compte administrateur à l'étape 6
    }
}

$r = $_SESSION['sa_resume'];
if (!$r['reussi']) {
    unset($_SESSION['sa_resume']); // un nouvel essai repart de zéro
}
$etape = 4;
$titrePage = sa_t('step_tables');
include __DIR__ . '/includes/header.php';
?>
<?php if ($r['reussi']): ?>
<h1><?php echo sa_e(sa_t('tables_title_ok')); ?></h1>
<p class="sa-msg sa-msg--ok"><?php echo sa_icone('ok'); ?><span><?php echo sa_e($r['migrations'] ? sprintf(sa_t('tables_ok'), $r['tables'], $r['migrations'], $r['version']) : sprintf(sa_t('tables_ok_simple'), $r['tables'], $r['version'])); ?></span></p>
<p class="sa-lead"><?php echo sa_e(sa_t('tables_next')); ?></p>
<div class="sa-actions">
  <span></span>
  <a class="sa-btn" href="step5.php"><?php echo sa_e(sa_t('continue')); ?></a>
</div>
<?php else: ?>
<h1><?php echo sa_e(sa_t('tables_title_ko')); ?></h1>
<p class="sa-msg sa-msg--ko"><?php echo sa_e($r['echecs'] ? sprintf(sa_t('tables_errors'), count($r['echecs'])) : sa_t('migration_error') . ' ' . $r['erreur']); ?></p>
<?php if ($r['echecs']): ?>
<details class="sa-details">
  <summary><?php echo sa_e(sa_t('tables_details')); ?></summary>
  <ul><?php foreach ($r['echecs'] as $nom => $msg): ?><li><code><?php echo sa_e($nom); ?></code> <?php echo sa_e($msg); ?></li><?php endforeach; ?></ul>
</details>
<?php endif; ?>
<div class="sa-actions">
  <a class="sa-btn sa-btn--ghost" href="step3.php"><?php echo sa_e(sa_t('back')); ?></a>
  <span></span>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
