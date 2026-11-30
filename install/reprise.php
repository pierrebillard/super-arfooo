<?php
/**
 * Super Arfooo - Assistant d'installation : reprise d'un annuaire déjà présent dans la base
 *
 * On arrive ici depuis l'étape 4 quand la base indiquée contient déjà un annuaire sous le préfixe donné :
 * un Arfooo 2.0.x, un Arfooo Ultimate, ou un Super Arfooo dont on réinstalle les fichiers.
 * L'assistant n'y crée rien et n'y adapte rien. Il écrit config/db.php, et, si l'annuairiste le demande, la
 * nouvelle adresse de l'annuaire. Les tables sont ensuite mises à jour depuis l'administration (Système >
 * Mise à jour de la base), qui exige une connexion d'administrateur et enregistre d'abord une sauvegarde.
 */
require __DIR__ . '/includes/commun.php';

if (empty($_SESSION['selectedLanguage'])) {
    header('Location: index.php');
    exit;
}
$lang = sa_charge_langue($_SESSION['selectedLanguage']);
if (sa_deja_installe()) {
    sa_page_deja_installe($lang);
}
if (empty($_SESSION['sa_reprise']) || !is_array($_SESSION['sa_reprise'])) {
    header('Location: step3.php');
    exit;
}
$r = $_SESSION['sa_reprise'];
$adresseIci = sa_adresse_annuaire();
$adresseChange = rtrim($r['adresse'], '/') !== rtrim($adresseIci, '/');
$erreur = '';
$fait = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_once __DIR__ . '/dbfunctions.php';
    if (empty($_POST['sauvegarde'])) {
        $erreur = sa_t('resume_backup_required');
    } elseif (sa_db_connexion($r['serveur'], $r['utilisateur'], $r['motDePasse'], $r['base']) !== true
              || !sa_annuaire_existant($r['prefixe'])) {
        $erreur = sa_t('resume_gone');
    } else {
        $config = array('DB_HOST' => $r['serveur'], 'DB_USER' => $r['utilisateur'], 'DB_PASS' => $r['motDePasse'],
            'DB_NAME' => $r['base'], 'DB_PREFIX' => $r['prefixe'], 'DB_INSTALLED' => true);
        if (@file_put_contents(SA_ROOT . 'config/db.php', "<?php\n \$dbConfig = " . var_export($config, true) . ";\n ?>") === false) {
            $erreur = ucfirst(sa_t('config_not_written'));
        } else {
            if ($adresseChange && !empty($_POST['adresse'])) {
                $db = $GLOBALS["___mysqli_ston"];
                @mysqli_query($db, "UPDATE `" . $r['prefixe'] . "settings` SET `value` = '" . mysqli_real_escape_string($db, $adresseIci)
                    . "' WHERE `key` = 'siteRootUrl'");
            }
            // Réglages et gabarits gardés en cache par un ancien script dans ce même dossier : ils ne valent plus
            foreach (array_merge(glob(SA_ROOT . 'cache/arfooo_cache_*') ?: array(), glob(SA_ROOT . 'compiled/*/*/*.php') ?: array()) as $f) {
                @unlink($f);
            }
            // Clé de licence posée par l'installateur : la base de l'ancien annuaire n'a pas encore son réglage, elle attend
            // donc dans cache/reprise.json que la mise à jour de la base soit passée (Système > Mise à jour de la base
            // l'enregistre alors et annonce la fin de la reprise). Super Webmaster apprend ici qu'une reprise commence.
            $cleLicence = sa_cle_licence_posee();
            if ($cleLicence !== '') {
                @file_put_contents(SA_ROOT . 'cache/reprise.json', json_encode(array('key' => $cleLicence)));
                sa_contact_licence($cleLicence, $adresseIci, 'reprise_detectee');
            }
            unset($_SESSION['sa_reprise']);
            $fait = true;
        }
    }
}

$origines = array('arfooo' => 'Arfooo', 'ultimate' => 'Arfooo Ultimate', 'super' => 'Super Arfooo');
$etape = 4;
$titrePage = sa_t('resume_title');
include __DIR__ . '/includes/header.php';
?>
<?php if ($fait): ?>
<h1><?php echo sa_e(sa_t('resume_done_title')); ?></h1>
<p class="sa-msg sa-msg--ok"><?php echo sa_icone('ok'); ?><span><?php echo sa_e(sa_t('resume_done_text')); ?></span></p>
<ol class="sa-todo sa-todo--plain">
  <li><p><?php echo sa_e(sa_t('resume_done_uploads')); ?></p></li>
  <li><p><?php echo sa_e(sa_t('resume_done_update')); ?></p></li>
  <li><p><?php echo sa_e(sa_t('resume_done_install')); ?></p></li>
</ol>
<p class="sa-hint"><?php echo sa_e(sa_t('resume_done_theme')); ?></p>
<div class="sa-actions">
  <span></span>
  <a class="sa-btn" href="../admin/"><?php echo sa_e(sa_t('go_admin')); ?></a>
</div>
<?php else: ?>
<h1><?php echo sa_e(sa_t('resume_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sprintf(sa_t('resume_found'), $origines[$r['origine']], $r['fiches'], $r['categories'], $r['administrateurs']) . ' ' . sa_t('resume_lead')); ?></p>

<?php if ($erreur): ?>
<p class="sa-msg sa-msg--ko" role="alert"><?php echo sa_e($erreur); ?></p>
<?php endif; ?>

<h2><?php echo sa_e(sa_t('resume_steps_title')); ?></h2>
<ol class="sa-todo sa-todo--plain">
  <li><p><?php echo sa_e(sa_t('resume_step1')); ?></p></li>
  <li><p><?php echo sa_e(sa_t('resume_step2')); ?></p></li>
  <li><p><?php echo sa_e(sa_t('resume_step3')); ?></p></li>
</ol>
<p class="sa-msg sa-msg--warn"><?php echo sa_icone('warn'); ?><span><?php echo sa_e(sa_t('resume_warning')); ?></span></p>

<form action="reprise.php" method="post" class="sa-form">
<?php if ($adresseChange): ?>
  <label class="sa-option">
    <input type="checkbox" name="adresse" value="1" checked />
    <span><strong><?php echo sa_e(sa_t('resume_address_update')); ?></strong><small><?php echo sa_e(sprintf(sa_t('resume_address'), $r['adresse'], $adresseIci)); ?> <?php echo sa_e(sa_t('resume_address_help')); ?></small></span>
  </label>
<?php endif; ?>
  <label class="sa-option">
    <input type="checkbox" name="sauvegarde" value="1" required />
    <span><strong><?php echo sa_e(sa_t('resume_backup')); ?></strong><small><?php echo sa_e(sa_t('resume_backup_help')); ?></small></span>
  </label>
  <div class="sa-actions">
    <a class="sa-btn sa-btn--ghost" href="step3.php"><?php echo sa_e(sa_t('back')); ?></a>
    <button type="submit" class="sa-btn"><?php echo sa_e(sa_t('resume_button')); ?></button>
  </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
