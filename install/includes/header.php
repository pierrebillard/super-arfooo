<?php
// En-tête de l'assistant : bandeau de la marque, suivi des étapes, ouverture de la carte.
// Variables : $etape (1 à 6, 0 = hors parcours), $titrePage, $lang ; version lue dans config/version.php.
$lang = isset($lang) ? $lang : 'en';
$etape = isset($etape) ? (int) $etape : 0;
?><!DOCTYPE html>
<html lang="<?php echo sa_e($lang); ?>">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="robots" content="noindex, nofollow" />
<title><?php echo sa_e((isset($titrePage) ? $titrePage . ' · ' : '') . sa_t('page_title')); ?></title>
<link href="stylecss/style.css?v=<?php echo sa_e($currentVersion); ?>" rel="stylesheet" />
</head>
<body>
<header class="sa-bar">
  <div class="sa-bar__in">
    <span class="sa-brand">
      <svg class="sa-brand__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><g transform="translate(20 20)"><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/><circle r="4.2" fill="#1c1917"/></g></svg>
      <span class="sa-brand__name"><?php echo sa_e($projectName); ?></span>
      <span class="sa-brand__version"><?php echo sa_e($currentVersion); ?></span>
    </span>
    <a class="sa-bar__help" href="https://super-webmaster.com/contacter-super-webmaster.php" target="_blank" rel="noopener"><?php echo sa_e(sa_t('help')); ?></a>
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
<p class="sa-steps__mobile"><?php echo sa_e(sprintf(sa_t('step_of'), $etape, count(SA_ETAPES))); ?></p>
<?php endif; ?>
<div class="sa-card">
