<?php
/**
 * Super Arfooo - Assistant d'installation, étape 2 : langue de l'annuaire et forme des adresses
 * (ces choix étaient autrefois à l'étape 1 et la vérification à l'étape 2)
 * Les choix sont enregistrés à l'étape 3, qui reçoit ce formulaire.
 */
require __DIR__ . '/includes/commun.php';

$choix = isset($_GET['lang']) ? (string) $_GET['lang'] : (isset($_SESSION['selectedLanguage']) ? $_SESSION['selectedLanguage'] : '');
$lang = sa_charge_langue($choix);
if (sa_deja_installe() && empty($_SESSION['sa_installation'])) {
    sa_page_deja_installe($lang);
}
$_SESSION['selectedLanguage'] = $lang;
$_SESSION['siteRootUrl'] = sa_adresse_annuaire();
$reecriture = isset($_SESSION['urlRewriting']) ? (string) $_SESSION['urlRewriting'] : '1';

$etape = 2;
$titrePage = sa_t('step_settings');
include __DIR__ . '/includes/header.php';
?>
<h1><?php echo sa_e(sa_t('settings_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sa_t('settings_lead')); ?></p>

<form action="step3.php" method="post" class="sa-form">
  <div class="sa-field">
    <label for="selectLanguage"><?php echo sa_e(sa_t('language')); ?></label>
    <select name="selectedLanguage" id="selectLanguage" data-reload>
<?php foreach (sa_langues() as $code => $nom): ?>
      <option value="<?php echo sa_e($code); ?>"<?php echo $code === $lang ? ' selected' : ''; ?>><?php echo sa_e($nom); ?></option>
<?php endforeach; ?>
    </select>
    <p class="sa-hint"><?php echo sa_e(sa_t('language_help')); ?></p>
  </div>

  <fieldset class="sa-field">
    <legend><?php echo sa_e(sa_t('url_title')); ?></legend>
    <label class="sa-choice">
      <input type="radio" name="urlRewriting" value="1"<?php echo $reecriture === '1' ? ' checked' : ''; ?> />
      <span class="sa-choice__text"><strong><?php echo sa_e(sa_t('url_on')); ?></strong><code><?php echo sa_e(sa_t('url_on_example')); ?></code></span>
    </label>
    <label class="sa-choice">
      <input type="radio" name="urlRewriting" value="0"<?php echo $reecriture === '0' ? ' checked' : ''; ?> />
      <span class="sa-choice__text"><strong><?php echo sa_e(sa_t('url_off')); ?></strong><small><?php echo sa_e(sa_t('url_off_help')); ?></small><code><?php echo sa_e(sa_t('url_off_example')); ?></code></span>
    </label>
    <p class="sa-test" id="testReecriture" role="status" data-ok="<?php echo sa_e(sa_t('url_test_ok')); ?>" data-ko="<?php echo sa_e(sa_t('url_test_ko')); ?>"><?php echo sa_e(sa_t('url_test_running')); ?></p>
  </fieldset>

  <div class="sa-actions">
    <a class="sa-btn sa-btn--ghost" href="index.php"><?php echo sa_e(sa_t('back')); ?></a>
    <button type="submit" class="sa-btn"><?php echo sa_e(sa_t('continue')); ?></button>
  </div>
</form>

<script>
// Changer de langue recharge l'écran dans cette langue.
document.querySelector('[data-reload]').addEventListener('change', function () {
    location.href = 'step2.php?lang=' + encodeURIComponent(this.value);
});
// Test réel de la réécriture : une adresse inventée doit arriver à index.php (qui renvoie vers l'assistant),
// et non sur une page 404 du serveur. Le résultat coche la bonne option.
(function () {
    var box = document.getElementById('testReecriture');
    var url = new URL('../sa-test-reecriture-' + Date.now(), location.href);
    fetch(url, { redirect: 'manual', credentials: 'same-origin', cache: 'no-store' }).then(function (r) {
        var ok = r.type === 'opaqueredirect' || (r.status !== 404 && r.status < 500);
        box.className = 'sa-test ' + (ok ? 'is-ok' : 'is-ko');
        box.textContent = box.getAttribute(ok ? 'data-ok' : 'data-ko');
        if (!ok) { document.querySelector('input[name=urlRewriting][value="0"]').checked = true; }
    }).catch(function () { box.textContent = ''; box.className = 'sa-test is-empty'; });
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
