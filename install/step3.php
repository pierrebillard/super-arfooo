<?php
/**
 * Super Arfooo - Assistant d'installation, étape 3 : accès à la base de données
 * Les champs sont contrôlés à l'étape 4 ; en cas d'erreur, on revient ici avec le message et les valeurs saisies
 * (sauf le mot de passe).
 */
require __DIR__ . '/includes/commun.php';

// Choix de l'étape 2 : langue de l'annuaire et forme des adresses
if (isset($_POST['selectedLanguage'])) {
    $_SESSION['selectedLanguage'] = (string) $_POST['selectedLanguage'];
    $_SESSION['urlRewriting'] = (isset($_POST['urlRewriting']) && $_POST['urlRewriting'] === '0') ? '0' : '1';
    $_SESSION['siteRootUrl'] = sa_adresse_annuaire();
}
if (empty($_SESSION['selectedLanguage'])) {
    header('Location: index.php');
    exit;
}
$lang = sa_charge_langue($_SESSION['selectedLanguage']);
if (sa_deja_installe() && empty($_SESSION['sa_installation'])) {
    sa_page_deja_installe($lang);
}
$erreur = sa_flash('db_error');
$v = array(
    'mysqlServer' => isset($_SESSION['mysqlServer']) ? $_SESSION['mysqlServer'] : 'localhost',
    'mysqlUser' => isset($_SESSION['mysqlUser']) ? $_SESSION['mysqlUser'] : '',
    'mysqlDatabaseName' => isset($_SESSION['mysqlDatabaseName']) ? $_SESSION['mysqlDatabaseName'] : '',
    'mysqlTablesPrefix' => isset($_SESSION['mysqlTablesPrefix']) ? $_SESSION['mysqlTablesPrefix'] : 'arfooo_',
);

$etape = 3;
$titrePage = sa_t('step_database');
include __DIR__ . '/includes/header.php';
?>
<h1><?php echo sa_e(sa_t('db_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sa_t('db_lead')); ?><br><?php echo sa_e(sa_t('db_lead2')); ?></p>

<details class="sa-details sa-hosts">
  <summary><?php echo sa_e(sa_t('hosts_title')); ?></summary>
  <ul>
<?php foreach (array('ovh' => 'OVHcloud', 'o2switch' => 'o2switch', 'hostinger' => 'Hostinger', 'ionos' => 'IONOS', 'planethoster' => 'PlanetHoster') as $code => $nom): ?>
    <li><strong><?php echo sa_e($nom); ?></strong> <?php echo sa_e(sa_t('host_' . $code)); ?></li>
<?php endforeach; ?>
  </ul>
  <p><?php echo sa_e(sa_t('host_other')); ?></p>
</details>

<?php if ($erreur): ?>
<p class="sa-msg sa-msg--ko" role="alert"><?php echo sa_e($erreur); ?></p>
<?php endif; ?>

<form action="step4.php" method="post" class="sa-form" id="formBase">
  <div class="sa-field">
    <label for="mysqlServer"><?php echo sa_e(sa_t('db_host')); ?></label>
    <input type="text" id="mysqlServer" name="mysqlServer" value="<?php echo sa_e($v['mysqlServer']); ?>" required autocomplete="off" spellcheck="false" />
    <p class="sa-hint"><?php echo sa_e(sa_t('db_host_help')); ?></p>
  </div>
  <div class="sa-grid">
    <div class="sa-field">
      <label for="mysqlUser"><?php echo sa_e(sa_t('db_user')); ?></label>
      <input type="text" id="mysqlUser" name="mysqlUser" value="<?php echo sa_e($v['mysqlUser']); ?>" required autocomplete="off" spellcheck="false" />
    </div>
    <div class="sa-field">
      <label for="mysqlPassword"><?php echo sa_e(sa_t('db_pass')); ?></label>
      <div class="sa-password">
        <input type="password" id="mysqlPassword" name="mysqlPassword" value="" autocomplete="new-password" spellcheck="false" />
        <button type="button" class="sa-password__toggle" data-show="<?php echo sa_e(sa_t('show')); ?>" data-hide="<?php echo sa_e(sa_t('hide')); ?>" aria-controls="mysqlPassword"><?php echo sa_e(sa_t('show')); ?></button>
      </div>
    </div>
  </div>
  <div class="sa-grid">
    <div class="sa-field">
      <label for="mysqlDatabaseName"><?php echo sa_e(sa_t('db_name')); ?></label>
      <input type="text" id="mysqlDatabaseName" name="mysqlDatabaseName" value="<?php echo sa_e($v['mysqlDatabaseName']); ?>" required autocomplete="off" spellcheck="false" />
    </div>
    <div class="sa-field">
      <label for="mysqlTablesPrefix"><?php echo sa_e(sa_t('db_prefix')); ?></label>
      <input type="text" id="mysqlTablesPrefix" name="mysqlTablesPrefix" value="<?php echo sa_e($v['mysqlTablesPrefix']); ?>" required pattern="[A-Za-z][A-Za-z0-9_]{0,19}" autocomplete="off" spellcheck="false" />
      <p class="sa-hint"><?php echo sa_e(sa_t('db_prefix_help')); ?></p>
    </div>
  </div>

  <div class="sa-actions">
    <a class="sa-btn sa-btn--ghost" href="step2.php"><?php echo sa_e(sa_t('back')); ?></a>
    <button type="submit" class="sa-btn" data-working="<?php echo sa_e(sa_t('db_working')); ?>"><?php echo sa_e(sa_t('db_continue')); ?></button>
  </div>
</form>
<script src="sa-assistant.js?v=<?php echo sa_e($currentVersion); ?>"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
