<?php
/**
 * Super Arfooo - textes traduits : fichier de langue du dossier en cours (languages/, admin/languages/...)
 *
 * Réécrit en novembre 2026. Une clé absente du fichier est renvoyée telle quelle.
 */
class Translate extends CoreObject
{
    /** @var array clé => texte */
    private $phrases = array();

    /** Une instance par langue */
    private static $instances = array();

    /** @return Translate */
    public static function getInstance($lang)
    {
        return self::$instances[$lang] ?? (self::$instances[$lang] = new self($lang));
    }

    /**
     * Charge le fichier de la langue, ou celui de la langue par défaut s'il n'existe pas
     */
    public function __construct($lang)
    {
        $dir = Config::get("LANGUAGES_PATH");
        $file = $dir . basename((string) $lang) . ".php";
        if (!is_file($file)) {
            $file = $dir . Config::get("DEFAULT_LANGUAGE") . ".php";
        }
        if (is_file($file)) {
            $this->addDictionary($file);
        }
    }

    /** Charge un fichier de langue ($language = array(clé => texte)) */
    public function addDictionary($path)
    {
        $language = array();
        include($path);
        $this->phrases = $language;
    }

    /** @return string texte traduit, ou la clé elle-même */
    public function getPhrase($phrase)
    {
        return isset($this->phrases[$phrase]) ? $this->phrases[$phrase] : $phrase;
    }
}
