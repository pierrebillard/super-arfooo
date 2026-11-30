<?php
// En-tête de l'assistant : bandeau de la marque (logo vers la page de Super Arfooo, forum d'entraide à droite),
// suivi des étapes, ouverture de la carte.
// Variables : $etape (1 à 6, 0 = hors parcours), $titrePage, $lang ; version lue dans config/version.php.
$lang = isset($lang) ? $lang : 'en';
$etape = isset($etape) ? (int) $etape : 0;
?><!DOCTYPE html>
<html lang="<?php echo sa_e($lang); ?>">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="robots" content="noindex, nofollow" />
<meta name="color-scheme" content="light" />
<title><?php echo sa_e((isset($titrePage) ? $titrePage . ' · ' : '') . sa_t('page_title')); ?></title>
<link rel="icon" type="image/svg+xml" href="<?php echo sa_e(sa_icone_onglet()); ?>" />
<link href="stylecss/style.css?v=<?php echo sa_e($currentVersion); ?>" rel="stylesheet" />
</head>
<body>
<header class="sa-bar">
  <div class="sa-bar__in">
    <a class="sa-brand" href="<?php echo sa_e(SA_URL_PAGE); ?>" target="_blank" rel="noopener">
      <?php echo sa_logo('sa-brand__mark'); ?>
      <span class="sa-brand__name"><?php echo sa_e($projectName); ?></span>
      <span class="sa-brand__version"><?php echo sa_e($currentVersion); ?></span>
    </a>
    <p class="sa-bar__help"><span class="sa-bar__ask"><?php echo sa_e(sa_t('help')); ?></span> <a href="<?php echo sa_e(SA_URL_FORUM); ?>" target="_blank" rel="noopener"><?php echo sa_e(sa_t('forum')); ?></a></p>
  </div>
</header>
<main class="sa-main">
<?php if ($etape > 0): ?>
<ol class="sa-steps" aria-label="<?php echo sa_e(sa_t('steps_label')); ?>">
<?php foreach (SA_ETAPES as $i => $code): $n = $i + 1; $classe = $n < $etape ? 'is-done' : ($n === $etape ? 'is-current' : ''); ?>
  <li class="<?php echo $classe; ?>"<?php echo $n === $etape ? ' aria-current="step"' : ''; ?>>
    <span class="sa-steps__n"><?php if ($n < $etape): ?><svg viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M5 10.5l3.2 3.2L15 7" /></svg><?php else: echo $n; endif; ?></span>
    <span class="sa-steps__label"><?php echo sa_e(sa_t('step_' . $code)); ?></span>
  </li>
<?php endforeach; ?>
</ol>
<p class="sa-steps__mobile"><?php echo sa_e(sprintf(sa_t('step_of'), $etape, count(SA_ETAPES)) . ' : ' . sa_t('step_' . SA_ETAPES[$etape - 1])); ?></p>
<?php endif; ?>
<div class="sa-card">
