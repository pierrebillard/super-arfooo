<?php
/**
 * Super Arfooo - Assistant d'installation, étape 6 : création du compte administrateur et fin
 *
 * Contrôle côté serveur des champs de l'étape 5 (retour à l'étape 5 avec un message en cas d'erreur), compte créé
 * une seule fois même si la page est rechargée, options (catégories de départ, clé Super Webmaster, avis
 * d'installation), puis liste de fin : supprimer install/ (bouton qui le fait), tâche planifiée, liens.
 */
require __DIR__ . '/includes/commun.php';

if (empty($_SESSION['selectedLanguage']) || empty($_SESSION['sa_installation'])) {
    header('Location: index.php');
    exit;
}
$lang = sa_charge_langue($_SESSION['selectedLanguage']);
require_once __DIR__ . '/dbfunctions.php';
$prefixe = (string) $_SESSION['mysqlTablesPrefix'];

// Suppression du dossier install/, demandée depuis l'écran de fin
if (isset($_POST['deleteInstall']) && !empty($_SESSION['sa_termine']) && sa_deja_installe()) {
    $supprime = function ($dir) use (&$supprime) {
        foreach (array_diff(scandir($dir) ?: array(), array('.', '..')) as $f) {
            $p = $dir . '/' . $f;
            is_dir($p) && !is_link($p) ? $supprime($p) : @unlink($p);
        }
        return @rmdir($dir);
    };
    // Sous Windows, le dossier vidé peut rester tant que le serveur l'utilise : vide, il ne contient plus rien d'utile.
    if ($supprime(__DIR__) || !file_exists(__DIR__ . '/index.php')) {
        $_SESSION = array();
        header('Location: ../admin/');
        exit;
    }
    sa_flash('delete_failed', '1');
    header('Location: step6.php');
    exit;
}

if (empty($_SESSION['sa_termine'])) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Location: step5.php');
        exit;
    }
    $login = trim((string) ($_POST['login'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');
    $pass2 = (string) ($_POST['repeatPassword'] ?? '');
    $swKey = trim((string) ($_POST['swAccountKey'] ?? ''));
    if (strncasecmp($swKey, 'SA-', 3) === 0) {
        $swKey = strtoupper($swKey); // clé de licence recopiée en minuscules
    }
    $_SESSION['sa_admin'] = array('login' => $login, 'email' => $email, 'swAccountKey' => $swKey,
        'starterCategories' => !empty($_POST['starterCategories']) ? '1' : '', 'notifySuperWebmaster' => !empty($_POST['notifySuperWebmaster']) ? '1' : '',
        'geoPreset' => (string) ($_POST['geoPreset'] ?? ''), 'restrictCountries' => !empty($_POST['restrictCountries']) ? '1' : '');
    $erreur = '';
    if (mb_strlen($login) < 3 || mb_strlen($login) > 40) {
        $erreur = sa_t('err_login');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = sa_t('err_email');
    } elseif (mb_strlen($pass) < 10) {
        $erreur = sa_t('err_pass');
    } elseif (!hash_equals($pass, $pass2)) {
        $erreur = sa_t('err_pass2');
    } elseif ($swKey !== '' && !preg_match('/^[A-Za-z0-9_-]{32,128}$/', $swKey)) {
        $erreur = sa_t('err_swkey');
    }
    if ($erreur !== '') {
        sa_flash('admin_error', $erreur);
        header('Location: step5.php');
        exit;
    }

    $connexion = sa_db_connexion($_SESSION['mysqlServer'], $_SESSION['mysqlUser'], $_SESSION['mysqlPassword'], $_SESSION['mysqlDatabaseName']);
    if ($connexion !== true) {
        sa_flash('admin_error', sprintf(sa_t('db_error_connect'), '') . ' ' . $connexion[1]);
        header('Location: step5.php');
        exit;
    }
    $db = $GLOBALS["___mysqli_ston"];
    $ok = mysqli_query($db, "INSERT INTO `" . $prefixe . "users` (`login`, `password`, `email`, `role`) VALUES ('"
        . mysqli_real_escape_string($db, $login) . "', '" . mysqli_real_escape_string($db, password_hash($pass, PASSWORD_DEFAULT)) . "', '"
        . mysqli_real_escape_string($db, $email) . "', 'administrator')");
    if (!$ok) {
        sa_flash('admin_error', sa_t('err_admin_insert') . ' ' . mysqli_error($db));
        header('Location: step5.php');
        exit;
    }
    // Clé de licence (mises à jour, PageRank des fiches, liste publique des annuaires) : enregistrée, et l'installation est
    // annoncée à Super Webmaster. Sans clé, l'annuaire s'installe quand même ; l'écran de fin le rappelle.
    if ($swKey !== '') {
        mysqli_query($db, "UPDATE `" . $prefixe . "settings` SET `value` = '" . mysqli_real_escape_string($db, $swKey) . "' WHERE `key` = 'swAccountKey'");
        sa_contact_licence($swKey, (string) $_SESSION['siteRootUrl'], 'installation');
    }

    // Pays couverts par la navigation par localité (modifiables ensuite dans Configurations > Pays couverts)
    require_once SA_ROOT . 'components/GeoPresets.php';
    $paysChoisis = (string) ($_POST['geoPreset'] ?? '');
    GeoPresets::apply($db, $prefixe, GeoPresets::exists($paysChoisis) ? $paysChoisis : GeoPresets::forLanguage($lang));
    // Sites acceptés selon leur pays (components/CountryCheck.php), case de l'assistant
    mysqli_query($db, "UPDATE `" . $prefixe . "settings` SET `value` = '" . (!empty($_POST['restrictCountries']) ? '1' : '0')
        . "' WHERE `key` = 'restrictCountries'");

    // Catégories de départ (familles, sous-catégories et activités, avec leurs mots de détection)
    $erreurCategories = '';
    if (!empty($_POST['starterCategories'])) {
        require_once SA_ROOT . 'components/CategoryTaxonomy.php';
        try {
            (new CategoryTaxonomy($db, $prefixe))->import(array(), false);
        } catch (Throwable $e) {
            $erreurCategories = $e->getMessage();
        }
    }

    // Avis d'installation à Super Webmaster : adresse de l'annuaire, version et date seulement. Avec une clé de licence,
    // l'annonce ci-dessus l'a déjà dit.
    if (!empty($_POST['notifySuperWebmaster']) && $swKey === '') {
        @mail('contact@super-webmaster.com', 'Nouvelle installation de Super Arfooo ' . $currentVersion,
            "Annuaire : " . filter_var((string) $_SESSION['siteRootUrl'], FILTER_SANITIZE_URL) . "\nVersion : " . $currentVersion
            . "\nDate : " . date('Y-m-d H:i') . "\n", "Content-Type: text/plain; charset=UTF-8");
    }

    $_SESSION['sa_termine'] = array('categories' => $erreurCategories, 'sansCle' => $swKey === '');
    unset($_SESSION['mysqlPassword'], $_SESSION['sa_admin']);
}

$fin = $_SESSION['sa_termine'];
$echecSuppression = sa_flash('delete_failed');
$cron = '*/10 * * * * php ' . SA_ROOT . 'cron/autovalidate.php';

$etape = 6;
$titrePage = sa_t('step_done');
include __DIR__ . '/includes/header.php';
?>
<h1><?php echo sa_e(sa_t('done_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sa_t('done_lead')); ?></p>

<?php if ($fin['categories'] !== ''): ?>
<p class="sa-msg sa-msg--warn"><?php echo sa_e(sa_t('starter_error') . ' ' . $fin['categories']); ?></p>
<?php endif; ?>
<?php if (!empty($fin['sansCle'])): ?>
<p class="sa-msg sa-msg--warn"><?php echo sa_e(sa_t('no_key_warning')); ?> <a href="https://super-webmaster.com/annuaire/super-arfooo.php" target="_blank" rel="noopener"><?php echo sa_e(sa_t('sw_link')); ?></a></p>
<?php endif; ?>

<ol class="sa-todo">
  <li>
    <h2><?php echo sa_e(sa_t('todo_install')); ?></h2>
    <p><?php echo sa_e(sa_t('todo_install_help')); ?></p>
<?php if ($echecSuppression): ?>
    <p class="sa-msg sa-msg--ko"><?php echo sa_e(sa_t('delete_failed')); ?></p>
<?php endif; ?>
    <form method="post" action="step6.php"><button type="submit" name="deleteInstall" value="1" class="sa-btn"><?php echo sa_e(sa_t('delete_button')); ?></button></form>
  </li>
  <li>
    <h2><?php echo sa_e(sa_t('todo_cron')); ?></h2>
    <p><?php echo sa_e(sa_t('todo_cron_help')); ?></p>
    <div class="sa-code"><code id="ligneCron"><?php echo sa_e($cron); ?></code><button type="button" class="sa-code__copy" data-copy="ligneCron" data-done="<?php echo sa_e(sa_t('copied')); ?>"><?php echo sa_e(sa_t('copy')); ?></button></div>
    <p class="sa-hint"><?php echo sa_e(sa_t('todo_cron_without')); ?></p>
  </li>
</ol>

<div class="sa-actions">
  <a class="sa-btn sa-btn--ghost" href="../" target="_blank" rel="noopener"><?php echo sa_e(sa_t('go_site')); ?></a>
  <a class="sa-btn sa-btn--ghost" href="../admin/"><?php echo sa_e(sa_t('go_admin')); ?></a>
</div>
<script src="sa-assistant.js?v=<?php echo sa_e($currentVersion); ?>"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
