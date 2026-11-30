<?php
/**
 * Super Arfooo - Assistant d'installation, étape 2 : vérification de l'hébergement
 * Ne modifie rien sur le serveur : les droits des dossiers sont lus (is_writable), jamais forcés en 777.
 */
require __DIR__ . '/includes/commun.php';

if (isset($_POST['selectedLanguage'])) {
    $_SESSION['selectedLanguage'] = (string) $_POST['selectedLanguage'];
    $_SESSION['urlRewriting'] = (isset($_POST['urlRewriting']) && $_POST['urlRewriting'] === '0') ? '0' : '1';
}
if (empty($_SESSION['selectedLanguage'])) {
    header('Location: index.php');
    exit;
}
$lang = sa_charge_langue($_SESSION['selectedLanguage']);
if (sa_deja_installe() && empty($_SESSION['sa_installation'])) {
    sa_page_deja_installe($lang);
}
$_SESSION['siteRootUrl'] = sa_adresse_annuaire();

$gdWebp = function_exists('gd_info') && !empty(gd_info()['WebP Support']);
$indispensable = array(
    array(sprintf(sa_t('check_php'), PHP_VERSION), $phpOk = version_compare(PHP_VERSION, '8.2', '>='), $phpOk ? '' : sa_t('check_php_need')),
    array(sa_t('check_mysqli'), extension_loaded('mysqli'), ''),
    array(sa_t('check_mbstring'), extension_loaded('mbstring'), ''),
    array(sa_t('check_gd'), extension_loaded('gd') && $gdWebp, extension_loaded('gd') && !$gdWebp ? sa_t('check_gd_nowebp') : ''),
    array(sa_t('check_curl'), extension_loaded('curl'), ''),
);
$recommande = array(
    array(sa_t('check_zip'), extension_loaded('zip'), ''),
    array(sa_t('check_sodium'), extension_loaded('sodium'), ''),
);
$uploadsOk = is_writable(SA_ROOT . 'uploads/');
foreach (glob(SA_ROOT . 'uploads/*', GLOB_ONLYDIR) ?: array() as $d) {
    $uploadsOk = $uploadsOk && is_writable($d);
}
$dossiers = array(
    array('config/', is_writable(SA_ROOT . 'config/'), sa_t('folder_config')),
    array('cache/', is_writable(SA_ROOT . 'cache/'), ''),
    array('compiled/', is_writable(SA_ROOT . 'compiled/'), ''),
    array('save/', is_writable(SA_ROOT . 'save/'), ''),
    array('uploads/', $uploadsOk, sa_t('folder_uploads')),
);

$bloque = false;
foreach ($indispensable as $c) {
    $bloque = $bloque || !$c[1];
}
$dossiersOk = true;
foreach ($dossiers as $c) {
    $dossiersOk = $dossiersOk && $c[1];
}
$bloque = $bloque || !$dossiers[0][1]; // l'assistant doit pouvoir écrire config/db.php
$recommandeOk = $recommande[0][1] && $recommande[1][1];

function sa_lignes(array $lignes, $etatAbsent = 'ko')
{
    $html = '';
    foreach ($lignes as $l) {
        $etat = $l[1] ? 'ok' : $etatAbsent;
        $html .= '<li class="is-' . $etat . '">' . sa_icone($etat) . '<span class="sa-checks__label">' . sa_e($l[0])
            . ($l[2] !== '' ? '<small>' . sa_e($l[2]) . '</small>' : '') . '</span>'
            . '<span class="sa-checks__state">' . sa_e($l[1] ? sa_t('state_ok') : sa_t($etatAbsent === 'ko' ? 'state_missing' : 'state_missing_optional')) . '</span></li>';
    }
    return $html;
}

$etape = 2;
$titrePage = sa_t('step_checks');
include __DIR__ . '/includes/header.php';
?>
<h1><?php echo sa_e(sa_t('checks_title')); ?></h1>
<p class="sa-lead"><?php echo sa_e(sa_t('checks_lead')); ?></p>

<h2><?php echo sa_e(sa_t('group_required')); ?></h2>
<ul class="sa-checks"><?php echo sa_lignes($indispensable); ?></ul>

<h2><?php echo sa_e(sa_t('group_folders')); ?></h2>
<ul class="sa-checks"><?php
    foreach ($dossiers as $i => $d) {
        $etat = $d[1] ? 'ok' : ($i === 0 ? 'ko' : 'warn');
        echo '<li class="is-' . $etat . '">' . sa_icone($etat) . '<span class="sa-checks__label"><code>' . sa_e($d[0]) . '</code>'
            . ($d[2] !== '' ? '<small>' . sa_e($d[2]) . '</small>' : '') . '</span><span class="sa-checks__state">'
            . sa_e($d[1] ? sa_t('state_ok') : sa_t('state_not_writable')) . '</span></li>';
    }
?></ul>

<h2><?php echo sa_e(sa_t('group_recommended')); ?></h2>
<ul class="sa-checks"><?php echo sa_lignes($recommande, 'warn'); ?></ul>

<?php if ($bloque): ?>
<p class="sa-msg sa-msg--ko"><?php echo sa_e(sa_t('checks_blocked')); ?></p>
<?php elseif (!$dossiersOk): ?>
<p class="sa-msg sa-msg--warn"><?php echo sa_e(sa_t('checks_folders_help')); ?></p>
<?php endif; ?>
<?php if (!$recommandeOk && !$bloque): ?>
<p class="sa-msg sa-msg--warn"><?php echo sa_e(sa_t('checks_recommended_help')); ?></p>
<?php endif; ?>

<div class="sa-actions">
  <a class="sa-btn sa-btn--ghost" href="index.php"><?php echo sa_e(sa_t('back')); ?></a>
<?php if ($bloque): ?>
  <a class="sa-btn" href="step2.php"><?php echo sa_e(sa_t('recheck')); ?></a>
<?php else: ?>
  <a class="sa-btn" href="step3.php"><?php echo sa_e(sa_t('continue')); ?></a>
<?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
