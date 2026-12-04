<?php
/**
 * Super Arfooo - textes traduits : fichier de langue du dossier en cours (languages/, admin/languages/...)
 *
 * Réécrit en novembre 2026 ; une instance par dossier et par langue depuis la 1.7.0 (annuaire multilingue).
 * Ordre de lecture d'une clé : couches ajoutées par Translate::addLayer() (traductions enregistrées en base,
 * par exemple), puis le fichier de la langue, puis le fichier anglais, puis la clé elle-même.
 */
class Translate extends CoreObject
{
    /** @var array clé => texte */
    private $phrases = array();

    /** Une instance par dossier de langue et par langue */
    private static $instances = array();

    /** Couches de textes en plus des fichiers : function ($area, $lang) => array(clé => texte) */
    private static $layers = array();

    /**
     * $dir : dossier des fichiers de langue (« languages/ », « admin/languages/ »), celui de la partie du site
     * en cours par défaut
     * @return Translate
     */
    public static function getInstance($lang, $dir = null)
    {
        $dir = $dir === null ? (string) Config::get("LANGUAGES_PATH") : (string) $dir;
        $key = $dir . "|" . $lang;
        return self::$instances[$key] ?? (self::$instances[$key] = new self($lang, $dir));
    }

    /**
     * Ajoute une couche de textes lue avant les fichiers (la dernière ajoutée l'emporte). Les instances déjà
     * créées sont oubliées.
     */
    public static function addLayer(callable $loader)
    {
        self::$layers[] = $loader;
        self::reset();
    }

    /** Oublie les textes chargés (après la modification d'une traduction) */
    public static function reset()
    {
        self::$instances = array();
    }

    /** Partie du site d'un dossier de langue : site, admin ou moderation */
    public static function area($dir)
    {
        $dir = str_replace("\\", "/", (string) $dir);
        if (preg_match('#(^|/)(admin|moderation)/languages/?$#', $dir, $m)) {
            return $m[2];
        }
        return "site";
    }

    /**
     * Charge le fichier anglais, puis celui de la langue par-dessus (une clé absente de la langue garde le texte
     * anglais), puis les couches en plus
     */
    public function __construct($lang, $dir = null)
    {
        $dir = $dir === null ? (string) Config::get("LANGUAGES_PATH") : (string) $dir;
        $lang = basename((string) $lang);
        $files = array();
        if ($lang !== "en") {
            $files[] = $dir . "en.php";
        }
        $files[] = $dir . $lang . ".php";
        foreach ($files as $file) {
            if (is_file($file)) {
                $this->addDictionary($file);
            }
        }
        // Langue ajoutée sans fichier livré (textes anglais en attendant) : le code de la page (<html lang>) reste le sien
        if ($lang !== "en" && preg_match('/^[a-z]{2}$/', $lang) && !is_file($dir . $lang . ".php")) {
            $this->phrases["includesHeader_language"] = $lang;
        }
        foreach (self::$layers as $loader) {
            $more = $loader(self::area($dir), $lang);
            if (is_array($more)) {
                $this->phrases = array_merge($this->phrases, $more);
            }
        }
    }

    /** Charge un fichier de langue ($language = array(clé => texte)) par-dessus les textes déjà chargés */
    public function addDictionary($path)
    {
        $language = array();
        include($path);
        $this->phrases = array_merge($this->phrases, $language);
    }

    /** @return string texte traduit, ou la clé elle-même */
    public function getPhrase($phrase)
    {
        return isset($this->phrases[$phrase]) ? $this->phrases[$phrase] : $phrase;
    }
}
