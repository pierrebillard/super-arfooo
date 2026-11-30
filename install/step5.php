<?php
/**
 * Super Arfooo - Assistant d'installation, étape 5 : compte administrateur et options
 * Contrôles dans le navigateur (formats, mot de passe répété) et de nouveau à l'étape 6, côté serveur.
 */
require __DIR__ . '/includes/commun.php';

if (empty($_SESSION['selectedLanguage']) || empty($_SESSION['sa_installation'])) {
    header('Location: index.php');
    exit;
}
$lang = sa_charge_langue($_SESSION['selectedLanguage']);
$erreur = sa_flash('admin_error');
$reprise = sa_flash('admin_notice');
$v = isset($_SESSION['sa_admin']) ? $_SESSION['sa_admin'] : array('login' => '', 'email' => '', 'swAccountKey' => sa_cle_licence_posee(), 'starterCategories' => '1', 'notifySuperWebmaster' => '1');
// Pays couverts par la navigation par localité : choix proposé d'après la langue de l'annuaire
require_once SA_ROOT . 'components/GeoPresets.php';
$pays = isset($v['geoPreset']) && GeoPresets::exists($v['geoPreset']) ? $v['geoPreset'] : GeoPresets::forLanguage($lang);

$etape = 5;
$titrePage = sa_t('step_admin');
include __DIR__ . '/includes/header.php';
?>
<h1><?php echo sa_e(sa_t('admin_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sa_t('admin_lead')); ?></p>

<?php if ($reprise): ?>
<p class="sa-msg sa-msg--ok"><?php echo sa_icone('ok'); ?><span><?php echo sa_e(sa_t('resume_notice')); ?></span></p>
<?php endif; ?>
<?php if ($erreur): ?>
<p class="sa-msg sa-msg--ko" role="alert"><?php echo sa_e($erreur); ?></p>
<?php endif; ?>

<form action="step6.php" method="post" class="sa-form" id="formAdmin">
  <div class="sa-grid">
    <div class="sa-field">
      <label for="login"><?php echo sa_e(sa_t('admin_login')); ?></label>
      <input type="text" id="login" name="login" value="<?php echo sa_e($v['login']); ?>" required minlength="3" maxlength="40" autocomplete="username" spellcheck="false" />
    </div>
    <div class="sa-field">
      <label for="email"><?php echo sa_e(sa_t('admin_email')); ?></label>
      <input type="email" id="email" name="email" value="<?php echo sa_e($v['email']); ?>" required autocomplete="email" spellcheck="false" />
    </div>
  </div>
  <p class="sa-hint sa-hint--block"><?php echo sa_e(sa_t('admin_email_help')); ?></p>
  <div class="sa-grid">
    <div class="sa-field">
      <label for="password"><?php echo sa_e(sa_t('admin_pass')); ?></label>
      <div class="sa-password">
        <input type="password" id="password" name="password" value="" required minlength="10" autocomplete="new-password" />
        <button type="button" class="sa-password__toggle" data-show="<?php echo sa_e(sa_t('show')); ?>" data-hide="<?php echo sa_e(sa_t('hide')); ?>" aria-controls="password"><?php echo sa_e(sa_t('show')); ?></button>
      </div>
      <p class="sa-hint"><?php echo sa_e(sa_t('admin_pass_help')); ?></p>
    </div>
    <div class="sa-field">
      <label for="repeatPassword"><?php echo sa_e(sa_t('admin_pass2')); ?></label>
      <input type="password" id="repeatPassword" name="repeatPassword" value="" required minlength="10" autocomplete="new-password" data-same="password" data-message="<?php echo sa_e(sa_t('err_pass2')); ?>" />
    </div>
  </div>

  <h2><?php echo sa_e(sa_t('options_title')); ?></h2>
  <label class="sa-option">
    <input type="checkbox" name="starterCategories" value="1"<?php echo !empty($v['starterCategories']) ? ' checked' : ''; ?> />
    <span><strong><?php echo sa_e(sa_t('starter_categories')); ?></strong><small><?php echo sa_e(sa_t('starter_help')); ?></small></span>
  </label>
  <div class="sa-field">
    <label for="geoPreset"><?php echo sa_e(sa_t('geo_preset')); ?></label>
    <select name="geoPreset" id="geoPreset">
<?php foreach (array('france', 'europe_fr', 'francophone', 'anglophone', 'all') as $choix): ?>
      <option value="<?php echo $choix; ?>"<?php echo $choix === $pays ? ' selected' : ''; ?>><?php echo sa_e(sa_t('geo_preset_' . $choix)); ?></option>
<?php endforeach; ?>
    </select>
    <p class="sa-hint"><?php echo sa_e(sa_t('geo_preset_help')); ?></p>
  </div>
  <label class="sa-option">
    <input type="checkbox" name="restrictCountries" value="1"<?php echo !empty($v['restrictCountries']) ? ' checked' : ''; ?> />
    <span><strong><?php echo sa_e(sa_t('geo_restrict')); ?></strong><small><?php echo sa_e(sa_t('geo_restrict_help')); ?></small></span>
  </label>
  <label class="sa-option">
    <input type="checkbox" name="notifySuperWebmaster" value="1"<?php echo !empty($v['notifySuperWebmaster']) ? ' checked' : ''; ?> />
    <span><strong><?php echo sa_e(sa_t('notify')); ?></strong><small><?php echo sa_e(sa_t('notify_help')); ?></small></span>
  </label>
  <div class="sa-field">
    <label for="swAccountKey"><?php echo sa_e(sa_t('sw_key')); ?></label>
    <input type="text" id="swAccountKey" name="swAccountKey" value="<?php echo sa_e($v['swAccountKey']); ?>" autocomplete="off" spellcheck="false" pattern="[A-Za-z0-9_-]{32,128}" />
    <p class="sa-hint"><?php echo sa_e(sa_t('sw_help')); ?> <a href="https://super-webmaster.com/annuaire/super-arfooo.php" target="_blank" rel="noopener"><?php echo sa_e(sa_t('sw_link')); ?></a></p>
  </div>

  <div class="sa-actions">
    <span></span>
    <button type="submit" class="sa-btn" data-working="<?php echo sa_e(sa_t('admin_working')); ?>"><?php echo sa_e(sa_t('admin_continue')); ?></button>
  </div>
</form>
<script src="sa-assistant.js?v=<?php echo sa_e($currentVersion); ?>"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
