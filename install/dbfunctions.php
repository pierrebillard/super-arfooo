<?php
/**
 * Super Arfooo - Assistant d'installation : connexion à la base de données
 *
 * Réécrit en novembre 2026. La connexion ouverte est gardée dans $GLOBALS["___mysqli_ston"], où la lisent
 * les étapes de l'assistant.
 */

/**
 * Connexion à la base, sans arrêter la page en cas d'erreur.
 * La base est créée si elle n'existe pas et si l'utilisateur en a le droit.
 * @return true|array true, ou array('connect' | 'select', message du serveur)
 */
function sa_db_connexion($server, $user, $pass, $dbName)
{
    try {
        $link = @mysqli_connect($server, $user, $pass);
    } catch (mysqli_sql_exception $e) {
        return array('connect', $e->getMessage());
    }
    if (!$link) {
        return array('connect', (string) mysqli_connect_error());
    }
    $GLOBALS["___mysqli_ston"] = $link;
    try {
        mysqli_set_charset($link, 'utf8mb4');
        @mysqli_query($link, 'CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $dbName) . '`');
    } catch (mysqli_sql_exception $e) {
        // Pas le droit de créer la base : la sélection ci-dessous dira si elle existe
    }
    try {
        $selected = @mysqli_select_db($link, $dbName);
    } catch (mysqli_sql_exception $e) {
        return array('select', $e->getMessage());
    }
    return $selected ? true : array('select', (string) mysqli_error($link));
}

/** Même connexion pour un script en ligne de commande : s'arrête avec le message du serveur si elle échoue */
function dbConnect($server, $user, $pass, $dbName)
{
    $result = sa_db_connexion($server, $user, $pass, $dbName);
    if ($result !== true) {
        die('Database connection failed: ' . htmlspecialchars($result[1]));
    }
}
