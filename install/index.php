<?php
/**
 * Super Arfooo - Assistant d'installation, étape 1 : accueil et vérification de l'hébergement
 * (parcours unique en six étapes)
 *
 * L'installateur en un fichier (install-super-arfooo.php) a déjà vérifié l'hébergement : il arrive ici avec
 * « depuis=installeur », et l'écran passe tout seul à l'étape 2 quand tout est bon. Sinon (zip complet envoyé
 * par FTP), c'est la seule vérification du parcours.
 * Basé sur Arfooo 2.0.3 de Guillaume Hocine et Adrian Galewski (Creative Commons BY 2.0 France).
 */
require __DIR__ . '/includes/commun.php';

$choix = isset($_GET['lang']) ? (string) $_GET['lang'] : (isset($_SESSION['selectedLanguage']) ? $_SESSION['selectedLanguage'] : '');
$lang = sa_charge_langue($choix);
if (sa_deja_installe() && empty($_SESSION['sa_installation'])) {
    sa_page_deja_installe($lang);
}
$_SESSION['selectedLanguage'] = $lang;
$_SESSION['siteRootUrl'] = sa_adresse_annuaire();

$v = sa_verifications();
if (isset($_GET['depuis']) && $_GET['depuis'] === 'installeur' && !$v['bloque'] && $v['dossiersOk']) {
    header('Location: step2.php');
    exit;
}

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

$etape = 1;
$titrePage = sa_t('step_checks');
include __DIR__ . '/includes/header.php';
?>
<div class="sa-head">
  <h1><?php echo sa_e(sa_t('welcome_title')); ?></h1>
  <p class="sa-langs"><?php foreach (sa_langues() as $code => $nom): if ($code !== $lang): ?><a href="index.php?lang=<?php echo sa_e($code); ?>" hreflang="<?php echo sa_e($code); ?>" lang="<?php echo sa_e($code); ?>"><?php echo sa_e($nom); ?></a> <?php endif; endforeach; ?></p>
</div>
<p class="sa-lead"><?php echo sa_e(sa_t('welcome_lead')); ?></p>

<h2><?php echo sa_e(sa_t('checks_title')); ?></h2>
<p class="sa-hint sa-hint--para"><?php echo sa_e(sa_t('checks_lead')); ?></p>

<h3><?php echo sa_e(sa_t('group_required')); ?></h3>
<ul class="sa-checks"><?php echo sa_lignes($v['indispensable']); ?></ul>

<h3><?php echo sa_e(sa_t('group_folders')); ?></h3>
<ul class="sa-checks"><?php
    foreach ($v['dossiers'] as $i => $d) {
        $etat = $d[1] ? 'ok' : ($i === 0 ? 'ko' : 'warn');
        echo '<li class="is-' . $etat . '">' . sa_icone($etat) . '<span class="sa-checks__label"><code>' . sa_e($d[0]) . '</code>'
            . ($d[2] !== '' ? '<small>' . sa_e($d[2]) . '</small>' : '') . '</span><span class="sa-checks__state">'
            . sa_e($d[1] ? sa_t('state_ok') : sa_t('state_not_writable')) . '</span></li>';
    }
?></ul>

<h3><?php echo sa_e(sa_t('group_recommended')); ?></h3>
<ul class="sa-checks"><?php echo sa_lignes($v['recommande'], 'warn'); ?></ul>

<?php if ($v['bloque']): ?>
<p class="sa-msg sa-msg--ko"><?php echo sa_e(sa_t('checks_blocked')); ?></p>
<?php elseif (!$v['dossiersOk']): ?>
<p class="sa-msg sa-msg--warn"><?php echo sa_e(sa_t('checks_folders_help')); ?></p>
<?php endif; ?>
<?php if (!$v['recommandeOk'] && !$v['bloque']): ?>
<p class="sa-msg sa-msg--warn"><?php echo sa_e(sa_t('checks_recommended_help')); ?></p>
<?php endif; ?>

<div class="sa-actions">
  <span></span>
<?php if ($v['bloque']): ?>
  <a class="sa-btn" href="index.php"><?php echo sa_e(sa_t('recheck')); ?></a>
<?php else: ?>
  <a class="sa-btn" href="step2.php"><?php echo sa_e(sa_t('continue')); ?></a>
<?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
