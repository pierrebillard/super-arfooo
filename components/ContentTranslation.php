<?php
/**
 * Super Arfooo - contenus traduits de l'annuaire (1.7.0) : catégories, pages et e-mails, réglages, partenaires
 *
 * Écrit en décembre 2026. Table content_translations (mise à jour 066) : une ligne par langue, objet et champ.
 * Le texte d'origine reste dans sa table (langue par défaut). Lecture : ContentTranslation::get(), qui retombe sur
 * l'anglais puis sur le texte d'origine quand une langue n'a pas sa traduction. Chaque (objet, langue) est lu une
 * fois par page, d'une seule requête.
 * Exception : le nom anglais d'une catégorie reste dans la colonne categories.nameEn (formulaire de catégorie et
 * annuaires d'avant la 1.7.0) ; il est lu et écrit ici comme les autres traductions.
 */
class ContentTranslation
{
    /** Champs traduisibles de chaque sorte d'objet */
    const FIELDS = array(
        'category' => array('name', 'urlName', 'title', 'description', 'metaDescription', 'headerDescription', 'navigationName'),
        'custommessage' => array('title', 'description', 'userText'),
        'setting' => array('value'),
        'partner' => array('description'),
    );

    /**
     * Réglages traduits : titre et description de l'annuaire, profils officiels (title et meta de chaque page),
     * image de partage (og:image des pages qui n'ont pas la leur : une image dont le texte est dans la langue)
     */
    const SETTINGS = array('siteTitle', 'siteDescription', 'directoryProfiles', 'defaultShareImage');

    /** Messages qui sont des pages publiques (les autres sont des e-mails) */
    const MESSAGE_PAGES = array('directoryDescription', 'aboutPage', 'legalNotice', 'contactPage', 'partnerPage', 'directoryCondition');

    /** Traductions lues pendant la page : « sorte|langue » => objectId => champ => texte */
    private static $loaded = array();

    /** La mise à jour 066 est-elle passée ? (elle pose le réglage languageNames) */
    public static function ready()
    {
        return Config::get('languageNames') !== null;
    }

    private static function table()
    {
        return '`' . Config::get('DB_PREFIX') . 'content_translations`';
    }

    /** Oublie les traductions lues (après une modification) */
    public static function forget()
    {
        self::$loaded = array();
    }

    /** Toutes les traductions d'une sorte d'objet dans une langue : objectId => champ => texte (jamais vide) */
    public static function forLanguage($type, $lang)
    {
        $lang = Lang::clean($lang);
        $key = $type . '|' . $lang;
        if (isset(self::$loaded[$key])) {
            return self::$loaded[$key];
        }
        $out = array();
        if ($lang !== '' && self::ready() && isset(self::FIELDS[$type])) {
            try {
                $db = Database::getInstance();
                foreach ($db->sqlGetAll("SELECT objectId, field, value FROM " . self::table() . " WHERE lang = ? AND objectType = ?",
                    "", "", "", array($lang, $type)) as $row) {
                    if ((string) $row['value'] !== '') {
                        $out[(string) $row['objectId']][$row['field']] = (string) $row['value'];
                    }
                }
                if ($type === 'category' && $lang === 'en') {
                    foreach ($db->sqlGetAll("SELECT categoryId, nameEn FROM `" . Config::get('DB_PREFIX') . "categories` WHERE nameEn <> ''") as $row) {
                        $out[(string) $row['categoryId']]['name'] = (string) $row['nameEn'];
                    }
                }
            } catch (Throwable $e) {
                $out = array();
            }
        }
        return self::$loaded[$key] = $out;
    }

    /** Traduction enregistrée, sans repli ; '' si absente */
    public static function value($type, $id, $field, $lang)
    {
        $all = self::forLanguage($type, $lang);
        return isset($all[(string) $id][$field]) ? $all[(string) $id][$field] : '';
    }

    /**
     * Texte d'un champ dans une langue (celle de la page par défaut) : sa traduction, sinon la traduction anglaise
     * ($viaEnglish), sinon $original (le texte de la langue par défaut). Dans la langue par défaut : $original.
     */
    public static function get($type, $id, $field, $lang = null, $original = '', $viaEnglish = true)
    {
        $lang = $lang === null ? Lang::current() : Lang::clean($lang);
        if ($lang === '' || $lang === Lang::default() || !self::ready()) {
            return (string) $original;
        }
        $value = self::value($type, $id, $field, $lang);
        if ($value === '' && $viaEnglish && $lang !== 'en' && Lang::default() !== 'en') {
            $value = self::value($type, $id, $field, 'en');
        }
        return $value !== '' ? $value : (string) $original;
    }

    /**
     * Champs traduits d'une ligne (tableau ou objet) : chaque champ de $fields présent dans la ligne reçoit sa
     * traduction dans $lang (repli : anglais, puis texte d'origine). $id : identifiant de l'objet.
     */
    public static function apply($type, $id, $row, array $fields, $lang = null)
    {
        $lang = $lang === null ? Lang::current() : $lang;
        if ($lang === Lang::default() || !self::ready()) {
            return $row;
        }
        foreach ($fields as $field) {
            if (is_array($row) && array_key_exists($field, $row)) {
                $row[$field] = self::get($type, $id, $field, $lang, (string) $row[$field]);
            } elseif (is_object($row) && isset($row->$field)) {
                $row->$field = self::get($type, $id, $field, $lang, (string) $row->$field);
            }
        }
        return $row;
    }

    /**
     * Enregistre une traduction ('' l'efface). Le nom anglais d'une catégorie va dans categories.nameEn.
     * Les caches des pages concernées sont vidés par clearCaches(), à appeler après une série d'enregistrements.
     */
    public static function set($type, $id, $field, $lang, $value)
    {
        $lang = Lang::clean($lang);
        if ($lang === '' || !isset(self::FIELDS[$type]) || !in_array($field, self::FIELDS[$type], true) || !self::ready()) {
            return false;
        }
        $value = (string) $value;
        $db = Database::getInstance();
        if ($type === 'category' && $field === 'name' && $lang === 'en') {
            $db->sqlQuery("UPDATE `" . Config::get('DB_PREFIX') . "categories` SET nameEn = ? WHERE categoryId = ?",
                array(mb_substr($value, 0, 255), (int) $id));
        } elseif ($value === '') {
            $db->sqlQuery("DELETE FROM " . self::table() . " WHERE lang = ? AND objectType = ? AND objectId = ? AND field = ?",
                array($lang, $type, (string) $id, $field));
        } else {
            $db->sqlQuery("INSERT INTO " . self::table() . " (lang, objectType, objectId, field, value) VALUES (?, ?, ?, ?, ?)"
                . " ON DUPLICATE KEY UPDATE value = VALUES(value)", array($lang, $type, (string) $id, $field, $value));
        }
        unset(self::$loaded[$type . '|' . $lang]);
        return true;
    }

    /** Vide les caches qui gardent des contenus de cette sorte (menus des catégories, pages, plan du site...) */
    public static function clearCaches($type)
    {
        $cache = Cacher::getInstance();
        switch ($type) {
            case 'category':
                $cache->clean('tag', array('category', 'site'));
                break;
            case 'custommessage':
                $cache->clean('tag', array('custommessage'));
                foreach (self::MESSAGE_PAGES as $id) {
                    foreach (Lang::active() as $lang) {
                        $cache->delete(Lang::cacheKey($id, $lang));
                    }
                }
                break;
            case 'partner':
                foreach (array_keys(Lang::installed()) as $lang) {
                    $cache->delete(Lang::cacheKey('partners', $lang));
                }
                break;
            default:
                $cache->clean('tag', array('setting'));
        }
        // Pourcentages de la page Traductions (Admin_TranslationController::counts)
        $cache->clean('tag', array('translation'));
        if (class_exists('SeoSitemap')) {
            SeoSitemap::clearCache();
        }
        self::forget();
    }

    /**
     * Catégorie désignée par une adresse libre traduite dans une langue (/en/ai-agencies/) ; null si aucune
     */
    public static function categoryIdByUrlName($urlName, $lang)
    {
        $lang = Lang::clean($lang);
        if ($lang === '' || $lang === Lang::default() || !self::ready() || (string) $urlName === '') {
            return null;
        }
        foreach (self::forLanguage('category', $lang) as $id => $fields) {
            if (isset($fields['urlName']) && $fields['urlName'] === (string) $urlName) {
                return (int) $id;
            }
        }
        return null;
    }

    /**
     * Adresse libre d'une catégorie dans une langue : sa traduction, sinon celle de la langue par défaut (jamais celle
     * de l'anglais : une adresse ne change pas selon les traductions d'une autre langue)
     */
    public static function categoryUrlName($categoryId, $defaultUrlName, $lang = null)
    {
        return self::get('category', (int) $categoryId, 'urlName', $lang, (string) $defaultUrlName, false);
    }

    /**
     * Adresse libre traduite prête à enregistrer : même forme que celles de la langue par défaut
     * (CategoryModel::getFreeUrlName), sans reprendre l'adresse d'une autre catégorie dans cette langue
     * (traduite ou non). '' si $value est vide.
     */
    public static function freeCategoryUrlName($categoryId, $value, $lang)
    {
        $base = NameTool::strToAscii((string) $value, "_\\");
        if ($base === '') {
            return '';
        }
        $taken = array();
        $translated = self::forLanguage('category', $lang);
        foreach (Database::getInstance()->sqlGetAll("SELECT categoryId, urlName FROM `" . Config::get('DB_PREFIX') . "categories`") as $row) {
            if ((int) $row['categoryId'] === (int) $categoryId) {
                continue;
            }
            $id = (string) $row['categoryId'];
            $taken[isset($translated[$id]['urlName']) ? $translated[$id]['urlName'] : (string) $row['urlName']] = true;
            $taken[(string) $row['urlName']] = true;
        }
        for ($n = 1; ; $n++) {
            $urlName = $base . ($n > 1 ? $n : '');
            if (!isset($taken[$urlName]) && !in_array($urlName, array('admin', 'moderation', 'webmaster'), true)) {
                return $urlName;
            }
        }
    }

    /**
     * Messages de départ d'une langue qui vient d'être activée (components/StarterMessages.php) : e-mails, et pages
     * encore au texte de l'installation. Un message déjà traduit dans cette langue n'est pas touché ; une page que
     * l'administrateur a réécrite dans la langue par défaut n'est pas remplacée par le texte de départ (elle reste
     * à traduire). Retourne le nombre de champs posés.
     */
    public static function seedMessages($lang)
    {
        $lang = Lang::clean($lang);
        if ($lang === '' || $lang === Lang::default() || !self::ready() || !class_exists('StarterMessages')) {
            return 0;
        }
        $starter = StarterMessages::all();
        if (empty($starter[$lang])) {
            return 0;
        }
        $defaultSet = isset($starter[Lang::default()]) ? $starter[Lang::default()] : array();
        $existing = self::forLanguage('custommessage', $lang);
        $count = 0;
        foreach (Model::factoryInstance('customMessage')->findAll(new Criteria(), 'messageId, title, description, userText, type') as $row) {
            $id = (string) $row['messageId'];
            if (empty($starter[$lang][$id]) || !empty($existing[$id])) {
                continue;
            }
            if ($row['type'] !== 'email' || in_array($id, self::MESSAGE_PAGES, true)) {
                // Page : seulement si elle est encore au texte de l'installation dans la langue par défaut
                $untouched = isset($defaultSet[$id]['description'])
                    && trim((string) $row['description']) === trim((string) $defaultSet[$id]['description']);
                if (!$untouched) {
                    continue;
                }
            }
            foreach (array('title', 'description', 'userText') as $field) {
                if (isset($starter[$lang][$id][$field]) && (string) $starter[$lang][$id][$field] !== '') {
                    self::set('custommessage', $id, $field, $lang, $starter[$lang][$id][$field]);
                    $count++;
                }
            }
        }
        if ($count) {
            self::clearCaches('custommessage');
        }
        return $count;
    }
}
