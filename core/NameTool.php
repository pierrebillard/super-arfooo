<?php
/**
 * Super Arfooo - conventions de nommage (contrôleurs, gabarits) et petits outils de texte
 *
 * Réécrit en novembre 2026. strToAscii() rend exactement les mêmes adresses qu'avant : les adresses des
 * fiches et des catégories déjà en ligne ne changent pas.
 */
class NameTool
{
    /** « site_list » devient « SiteList » */
    public static function camelize($underscoredString)
    {
        return str_replace(" ", "", ucwords(str_replace("_", " ", (string) $underscoredString)));
    }

    /**
     * « predefineCategory » devient « predefine_category »
     * (l'ancienne expression ne trouvait jamais les majuscules et rendait seulement le texte en minuscules)
     */
    public static function underscore($camelcasedString)
    {
        return strtolower(preg_replace('/(?<=\w)([A-Z])/', '_$1', (string) $camelcasedString));
    }

    /** « site » donne « SiteController.php » */
    public static function getControllerFileName($controllerName)
    {
        return ucfirst($controllerName) . "Controller.php";
    }

    /** Chemin d'un gabarit sans extension, puis avec */
    public static function getTemplateFileName($path)
    {
        return $path . ".tpl";
    }

    /**
     * Classe du contrôleur : « site » dans admin/ donne « Admin_SiteController »
     */
    public static function getControllerClassName($controllerName, $path = "")
    {
        $prefix = "";
        if ($path) {
            foreach (explode("/", $path) as $dir) {
                $prefix .= ucfirst(strtolower($dir)) . "_";
            }
        }
        return $prefix . self::camelize($controllerName) . "Controller";
    }

    /** 1536 donne « 1.5 KB » */
    public static function formatByteSize($totalSize)
    {
        $units = array("B", "KB", "MB");
        $i = 0;
        while ($totalSize >= 1024 && $i < count($units) - 1) {
            $totalSize /= 1024;
            $i++;
        }
        return round($totalSize, 1) . " " . $units[$i];
    }

    /**
     * Texte en adresse : lettres sans accents, chiffres et tirets, en minuscules, 70 caractères au plus.
     * $allowChars : caractères gardés en plus.
     * Étapes (dans cet ordre, pour garder les adresses existantes) : translittération, entités HTML décodées,
     * espaces et apostrophes en tirets, autres caractères en tirets, minuscules, tirets regroupés,
     * tiret final retiré, coupe à 70.
     */
    public static function strToAscii($title, $allowChars = "")
    {
        if (!function_exists("utf8_to_ascii")) {
            require_once(Config::get('COMPONENTS_PATH') . "phputf8/utils/utf8_to_ascii.php");
        }
        $s = htmlspecialchars_decode(utf8_to_ascii($title));
        $s = str_replace(array(' ', '\''), '-', $s);
        $s = preg_replace("#[^A-Za-z0-9" . preg_quote($allowChars) . "]#", '-', $s);
        $s = strtolower($s);
        $s = preg_replace("#\-+#", '-', $s);
        $s = preg_replace("#\-$#", '', $s);
        return substr($s, 0, 70);
    }
}
