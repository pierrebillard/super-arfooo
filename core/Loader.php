<?php
/**
 * Super Arfooo - chargement automatique des classes d'après leur nom
 *
 * Réécrit en novembre 2026.
 *  - classes du cœur : core/ ;
 *  - XxxController : dossier des contrôleurs ; XxxModel et XxxRecord : models/XxxModel.php ;
 *  - XxxView : views/ ; toute autre classe : components/.
 * Un fichier absent ne provoque plus d'erreur : class_exists() renvoie simplement false.
 */
class Loader
{
    private static $coreClasses = array(
        "Acl", "AutoComponent", "Cacher", "Controller", "CoreObject", "Criteria", "DataAggregator", "Database",
        "DatabaseResult", "DbMapper", "ErrorHandler", "FrontController", "Model", "ModelRecord", "NameTool",
        "Request", "Response", "Router", "Session", "Translate", "View",
    );

    public static function loadModel($className)
    {
        return self::loadFile(Config::get("MODELS_PATH") . self::classNameToFile($className));
    }

    public static function loadView($className)
    {
        return self::loadFile(Config::get("VIEWS_PATH") . self::classNameToFile($className));
    }

    public static function loadComponent($className)
    {
        return self::loadFile(Config::get("COMPONENTS_PATH") . self::classNameToFile($className));
    }

    public static function loadController($className)
    {
        return self::loadFile(Config::get("CONTROLLERS_PATH") . self::classNameToFile($className));
    }

    public static function loadCore($className)
    {
        return self::loadFile(Config::get("CORE_PATH") . self::classNameToFile($className));
    }

    /** @return bool fichier trouvé et chargé */
    public static function loadFile($file)
    {
        if (!is_file($file)) {
            return false;
        }
        require_once($file);
        return true;
    }

    public static function classNameToFile($className)
    {
        return $className . ".php";
    }

    /** Appelée par PHP pour chaque classe inconnue */
    public static function loadClass($className)
    {
        // Noms de classe PHP seulement (jamais de chemin)
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) $className)) {
            return false;
        }
        if ($className === "DatabaseResult") {
            return self::loadCore("Database"); // déclarée dans core/Database.php
        }
        if (in_array($className, self::$coreClasses, true)) {
            return self::loadCore($className);
        }
        if (self::endsWith($className, "Controller")) {
            return self::loadController($className);
        }
        if (self::endsWith($className, "Model")) {
            return self::loadModel($className);
        }
        if (self::endsWith($className, "Record")) {
            return self::loadModel(substr($className, 0, -strlen("Record")) . "Model");
        }
        if (self::endsWith($className, "View")) {
            return self::loadView($className);
        }
        return self::loadComponent($className);
    }

    private static function endsWith($name, $suffix)
    {
        return strlen($name) > strlen($suffix) && strcasecmp(substr($name, -strlen($suffix)), $suffix) === 0;
    }
}
