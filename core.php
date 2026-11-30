<?php
/**
 * Super Arfooo - démarrage commun (index.php et tâches planifiées) : réglages PHP, configuration,
 * chargement automatique des classes, gestion des erreurs
 *
 * Réécrit en novembre 2026. CODE_ROOT_DIR est défini par le fichier qui inclut celui-ci.
 */

$scriptStartTime = microtime(true);

// Détail des erreurs masqué par défaut ; l'administrateur peut l'afficher pour un dépannage (core/FrontController.php)
ini_set("display_errors", "0");
ini_set("url_rewriter.tags", "");
error_reporting(E_ALL);

// Cookie de session : illisible par JavaScript, non envoyé par les requêtes qu'un autre site déclenche en
// arrière-plan, réservé au HTTPS quand le site l'utilise ; identifiant inventé par un tiers refusé
ini_set("session.cookie_httponly", "1");
ini_set("session.cookie_samesite", "Lax");
ini_set("session.use_strict_mode", "1");
if ((!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')) {
    ini_set("session.cookie_secure", "1");
}

require_once(CODE_ROOT_DIR . "config/main.php");

// Heure de l'annuaire : public français. MySQL reçoit le même décalage à chaque connexion
// (core/Database.php), pour que NOW() et date() donnent la même heure.
date_default_timezone_set('Europe/Paris');

require_once(CODE_ROOT_DIR . "core/Core.php");

ErrorHandler::getInstance();
