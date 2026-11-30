<?php
/**
 * Super Arfooo - Assistant d'installation, étape 1 : langue et forme des adresses
 * Basé sur Arfooo 2.0.3 de Guillaume Hocine et Adrian Galewski (Creative Commons BY 2.0 France).
 */
require __DIR__ . '/includes/commun.php';

$choix = isset($_GET['lang']) ? (string) $_GET['lang'] : (isset($_SESSION['selectedLanguage']) ? $_SESSION['selectedLanguage'] : '');
$lang = sa_charge_langue($choix);
if (sa_deja_installe() && empty($_SESSION['sa_installation'])) {
    sa_page_deja_installe($lang);
}
$_SESSION['selectedLanguage'] = $lang;
$reecriture = isset($_SESSION['urlRewriting']) ? (string) $_SESSION['urlRewriting'] : '1';

$etape = 1;
$titrePage = sa_t('step_welcome');
include __DIR__ . '/includes/header.php';
?>
<h1><?php echo sa_e(sa_t('welcome_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sa_t('welcome_lead')); ?></p>

<form action="step2.php" method="post" class="sa-form">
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
      <span class="sa-choice__text"><strong><?php echo sa_e(sa_t('url_off')); ?></strong><code><?php echo sa_e(sa_t('url_off_example')); ?></code></span>
    </label>
    <p class="sa-test" id="testReecriture" role="status" data-ok="<?php echo sa_e(sa_t('url_test_ok')); ?>" data-ko="<?php echo sa_e(sa_t('url_test_ko')); ?>"><?php echo sa_e(sa_t('url_test_running')); ?></p>
  </fieldset>

  <div class="sa-actions">
    <span></span>
    <button type="submit" class="sa-btn"><?php echo sa_e(sa_t('continue')); ?></button>
  </div>
</form>

<script>
// Changer de langue recharge l'écran dans cette langue.
document.querySelector('[data-reload]').addEventListener('change', function () {
    location.href = 'index.php?lang=' + encodeURIComponent(this.value);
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
    }).catch(function () { box.textContent = ''; });
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
