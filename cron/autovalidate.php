<?php
/**
 * Super Arfooo - Validation automatique des fiches (tâche planifiée du serveur)
 *
 * À lancer toutes les 10 minutes, par exemple :
 *   * /10 * * * * php /var/www/super-arfooo/cron/autovalidate.php   (sans l'espace après l'étoile)
 * Ce fichier ne doit jamais être servi par le web (cron/.htaccess, et règle équivalente sous nginx).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('CODE_ROOT_DIR', realpath(dirname(__FILE__) . '/..') . '/');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
require_once(CODE_ROOT_DIR . 'core.php');

// Charge les réglages de l'annuaire (comme une visite), sans afficher de page
$front = FrontController::getInstance();
// Routes de l'annuaire : adresses exactes dans les e-mails (lien de la fiche, lien pour modifier)
$front->setRouter(new AppRouter());

// Passage noté dès le début : pendant qu'il tourne, les visites ne lancent pas le secours
@touch(CODE_ROOT_DIR . 'cache/autovalidate.last');
// Passage de la tâche planifiée noté à part : tant qu'elle tourne, les captures d'écran lui reviennent
SiteThumbQueue::markCron();
$stats = AutoValidator::run();
// PageRank Super Webmaster : jusqu'à 20 fiches par passage
$pageRanks = SwPageRank::refreshDue(20, 5);
// IndexNow (si activé) : fiches publiées ou modifiées depuis le dernier envoi
$indexNow = IndexNow::flush(10);
// Emplacements publicitaires : publicités dont la durée achetée est écoulée
$adsExpired = SponsoredAds::expire();
// Captures d'écran des fiches publiées qui n'ont pas encore leur vignette : quelques-unes par passage
$thumbs = SiteThumbQueue::run();
// Code HTTP des fiches publiées jamais mesurées (score « Page accessible ») : 10 par passage
$httpCodes = SiteHttpCodeQueue::run(10);
echo date('Y-m-d H:i:s') . ' programmées=' . $stats['scheduled'] . ' validées=' . $stats['validated']
    . ' bloquées=' . $stats['blocked'] . ' pagerank=' . $pageRanks . ' indexnow=' . $indexNow . ' publicites_terminees=' . $adsExpired
    . ' captures=' . $thumbs . ' codes_http=' . $httpCodes . "\n";
