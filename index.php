<?php
/**
 * Super Arfooo - point d'entrée de toutes les pages : démarrage (core.php), puis la page demandée
 *
 * Réécrit en novembre 2026.
 */

define('CODE_ROOT_DIR', realpath(__DIR__) . '/');
// Numéro de version de PHP (« X-Powered-By: PHP/8.x ») retiré des réponses : il indiquait quelle version viser.
// Retiré ici, pour tous les hébergeurs, sans toucher au réglage expose_php du serveur.
if (function_exists('header_remove')) {
    header_remove('X-Powered-By');
}
require_once(CODE_ROOT_DIR . 'core.php');

// Validation automatique des fiches : secours quand le serveur n'a pas de tâche planifiée
// (au plus une fois toutes les 10 minutes, après la page, même si elle se termine par exit)
register_shutdown_function(function () {
    $all = Config::getAll();
    if (empty($all['siteRootUrl']) || empty($all['DB_INSTALLED'])) {
        return;
    }
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
    AutoValidator::maybeRun();
});

$front = FrontController::getInstance();
$front->setRouter(new AppRouter());
$front->dispatch();
