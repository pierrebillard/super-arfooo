<?php
/**
 * Super Arfooo - point d'entrée de toutes les pages : démarrage (core.php), puis la page demandée
 *
 * Réécrit en novembre 2026.
 */

define('CODE_ROOT_DIR', realpath(__DIR__) . '/');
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
