<?php
/**
 * Super Arfooo - textes de l'interface traduits dans l'administration (1.7.0)
 *
 * Écrit en décembre 2026. Table translations (mise à jour 066) : une ligne par langue, partie du site (site, admin,
 * moderation) et clé. Ces textes passent avant ceux des fichiers de langue (core/Translate.php, couche ajoutée par
 * register()). Ils sont gardés en cache (étiquette « translation »).
 * Les textes sont recopiés dans les gabarits au moment de leur compilation : enregistrer une traduction efface les
 * gabarits compilés de cette langue (compiled/<thème>/<langue>/, compiled/admin/<thème>/<langue>/...).
 */
class PhraseTranslation
{
    /** Parties du site : dossier de leurs fichiers de langue */
    const AREAS = array('site' => 'languages/', 'admin' => 'admin/languages/', 'moderation' => 'moderation/languages/');

    private static $registered = false;

    /** Branche les traductions enregistrées sur core/Translate.php (une fois) */
    public static function register()
    {
        if (!self::$registered) {
            self::$registered = true;
            Translate::addLayer(array(__CLASS__, 'layer'));
        }
    }

    /** Couche de Translate : traductions enregistrées d'une partie dans une langue, depuis le cache */
    public static function layer($area, $lang)
    {
        $lang = Lang::clean($lang);
        if ($lang === '' || !isset(self::AREAS[$area]) || !ContentTranslation::ready()) {
            return array();
        }
        $cache = Cacher::getInstance();
        $id = 'translations_' . $area . '_' . $lang;
        $phrases = $cache->load($id);
        if (!is_array($phrases)) {
            $phrases = self::stored($area, $lang);
            $cache->save($phrases, $id, true, array('translation'));
        }
        return $phrases;
    }

    /** Traductions enregistrées d'une partie dans une langue (sans cache) : clé => texte */
    public static function stored($area, $lang)
    {
        $out = array();
        try {
            foreach (Database::getInstance()->sqlGetAll("SELECT phraseKey, text FROM `" . Config::get('DB_PREFIX') . "translations`"
                . " WHERE lang = ? AND area = ?", "", "", "", array($lang, $area)) as $row) {
                $out[$row['phraseKey']] = (string) $row['text'];
            }
        } catch (Throwable $e) {
            $out = array();
        }
        return $out;
    }

    /** Textes d'un fichier de langue, sans repli (tableau vide si la langue n'a pas de fichier) */
    public static function fileTexts($area, $lang)
    {
        $file = CODE_ROOT_DIR . self::AREAS[$area] . basename((string) $lang) . '.php';
        if (Lang::clean($lang) === '' || !is_file($file)) {
            return array();
        }
        $language = array();
        include $file;
        return is_array($language) ? $language : array();
    }

    /**
     * Enregistre des traductions : clé => texte. Un texte vide, ou identique à celui du fichier de la langue, efface
     * la traduction enregistrée (le fichier reprend la main). Retourne le nombre de lignes changées.
     */
    public static function save($area, $lang, array $texts)
    {
        $lang = Lang::clean($lang);
        if ($lang === '' || !isset(self::AREAS[$area]) || !ContentTranslation::ready()) {
            return 0;
        }
        $file = self::fileTexts($area, $lang);
        $table = "`" . Config::get('DB_PREFIX') . "translations`";
        $db = Database::getInstance();
        $count = 0;
        foreach ($texts as $key => $text) {
            $key = (string) $key;
            $text = (string) $text;
            if ($key === '' || strlen($key) > 191) {
                continue;
            }
            if ($text === '' || (isset($file[$key]) && $file[$key] === $text)) {
                $db->sqlQuery("DELETE FROM $table WHERE lang = ? AND area = ? AND phraseKey = ?", array($lang, $area, $key));
            } else {
                $db->sqlQuery("INSERT INTO $table (lang, area, phraseKey, text, updatedAt) VALUES (?, ?, ?, ?, NOW())"
                    . " ON DUPLICATE KEY UPDATE text = VALUES(text), updatedAt = NOW()", array($lang, $area, $key, $text));
            }
            $count++;
        }
        if ($count) {
            self::refresh($lang);
        }
        return $count;
    }

    /**
     * Après un changement des textes d'une langue : gabarits compilés de cette langue effacés (refaits à la page
     * suivante avec les nouveaux textes), cache vidé (morceaux de page déjà rendus), textes relus
     */
    public static function refresh($lang)
    {
        $lang = basename((string) $lang);
        if ($lang === '' || $lang === '.' || $lang === '..') {
            return;
        }
        foreach (array_merge(glob(CODE_ROOT_DIR . 'compiled/*/' . $lang . '/*.php') ?: array(),
                             glob(CODE_ROOT_DIR . 'compiled/*/*/' . $lang . '/*.php') ?: array()) as $file) {
            @unlink($file);
        }
        Cacher::getInstance()->clean('all');
        Translate::reset();
    }
}
