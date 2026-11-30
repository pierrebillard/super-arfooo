<?php
/**
 * Super Arfooo - chargement automatique des classes et fonctions communes
 *
 * Réécrit en novembre 2026.
 */

require_once(Config::get("CORE_PATH") . "Loader.php");

spl_autoload_register(array("Loader", "loadClass"));

/**
 * Texte traduit dans la langue en cours (ou $lang)
 * @return string
 */
function _t($phrase, $lang = null)
{
    return Translate::getInstance($lang ? $lang : Config::get("language"))->getPhrase($phrase);
}

/** htmlspecialchars en UTF-8, apostrophes comprises */
function utf8_htmlspecialchars($string)
{
    return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
}

/** Morceau de texte compté en caractères (et non en octets) */
function utf8_substr($string, $start, $length)
{
    return mb_substr((string) $string, (int) $start, (int) $length, 'UTF-8');
}

/** Longueur d'un texte en caractères */
function utf8_strlen($string)
{
    return mb_strlen((string) $string, 'UTF-8');
}

/**
 * Applique $func à chaque valeur d'un tableau, sous-tableaux compris (null devient '').
 * Sert à échapper toutes les variables passées aux gabarits.
 * @return array
 */
function array_map_recursive($func, $arr)
{
    $out = array();
    foreach ($arr as $key => $value) {
        $out[$key] = (is_array($value) || $value instanceof ArrayAccess)
            ? array_map_recursive($func, $value)
            : call_user_func($func, $value ?? '');
    }
    return $out;
}
