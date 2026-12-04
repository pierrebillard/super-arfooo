<?php
/**
 * Super Arfooo - pack de langue (1.7.0) : export et import des traductions d'une langue, d'un annuaire à l'autre
 *
 * Écrit en décembre 2026 pour Annuaire > Traductions (admin/controllers/TranslationController.php).
 * Fichier JSON :
 *   format « super-arfooo-language-pack », version 1, code (ISO 639-1), name, generator (version du script),
 *   phrases : { site | admin | moderation : { clé : texte } } (traductions enregistrées par-dessus le fichier de la langue),
 *   content : { category | custommessage | setting | partner : { identifiant : { champ : texte } } }.
 * Une catégorie porte aussi « _urlName », son adresse libre dans la langue par défaut : à l'import, la catégorie est
 * retrouvée par cette adresse (deux annuaires partis des mêmes catégories de départ n'ont pas forcément les mêmes
 * numéros), sinon par son numéro. Un partenaire porte « _url », pour mémoire.
 * L'import n'écrase jamais une traduction déjà faite, sauf si l'administrateur le demande.
 */
class LanguagePack
{
    const FORMAT = 'super-arfooo-language-pack';
    const VERSION = 1;
    /** Taille maximale d'un pack envoyé */
    const MAX_BYTES = 20971520;

    /** Pack d'une langue, prêt à écrire en JSON */
    public static function build($lang)
    {
        $version = UpdateChecker::versionInfo();
        $pack = array(
            'format' => self::FORMAT,
            'version' => self::VERSION,
            'code' => $lang,
            'name' => Lang::name($lang),
            'generator' => trim($version['project'] . ' ' . $version['current']),
            'exportedAt' => gmdate('c'),
            'phrases' => array(),
            'content' => array(),
        );
        foreach (array_keys(PhraseTranslation::AREAS) as $area) {
            $texts = PhraseTranslation::stored($area, $lang) + PhraseTranslation::fileTexts($area, $lang);
            ksort($texts);
            $pack['phrases'][$area] = $texts ? $texts : new stdClass();
        }
        $db = Database::getInstance();
        $p = Config::get('DB_PREFIX');
        foreach (array_keys(ContentTranslation::FIELDS) as $type) {
            $items = ContentTranslation::forLanguage($type, $lang);
            if ($type === 'category' && $items) {
                foreach ($db->sqlGetAll("SELECT categoryId, urlName FROM `{$p}categories`") as $row) {
                    if (isset($items[(string) $row['categoryId']])) {
                        $items[(string) $row['categoryId']] = array('_urlName' => (string) $row['urlName']) + $items[(string) $row['categoryId']];
                    }
                }
            }
            if ($type === 'partner' && $items) {
                foreach ($db->sqlGetAll("SELECT partnerId, url FROM `{$p}partners`") as $row) {
                    if (isset($items[(string) $row['partnerId']])) {
                        $items[(string) $row['partnerId']] = array('_url' => (string) $row['url']) + $items[(string) $row['partnerId']];
                    }
                }
            }
            ksort($items, SORT_NATURAL);
            $pack['content'][$type] = $items ? $items : new stdClass();
        }
        return $pack;
    }

    /**
     * Lit et vérifie un pack (texte JSON). Retourne le pack nettoyé (tableau), ou une chaîne : clé de l'erreur
     * (translation_pack_error_...)
     * @return array|string
     */
    public static function parse($json)
    {
        if (strlen((string) $json) > self::MAX_BYTES) {
            return 'size';
        }
        $data = json_decode((string) $json, true, 8);
        if (!is_array($data)) {
            return 'json';
        }
        if (($data['format'] ?? null) !== self::FORMAT) {
            return 'format';
        }
        if (($data['version'] ?? null) !== self::VERSION) {
            return 'version';
        }
        $code = is_string($data['code'] ?? null) ? $data['code'] : '';
        if (Lang::clean($code) !== $code || !LanguageCodes::isValid($code)) {
            return 'code';
        }
        $name = is_string($data['name'] ?? null) ? trim(preg_replace('/\s+/u', ' ', $data['name'])) : '';
        $pack = array('code' => $code, 'name' => mb_substr($name, 0, 50), 'phrases' => array(), 'content' => array());

        $phrases = $data['phrases'] ?? array();
        if (!is_array($phrases)) {
            return 'structure';
        }
        foreach ($phrases as $area => $texts) {
            if (!isset(PhraseTranslation::AREAS[$area]) || !is_array($texts)) {
                return 'structure';
            }
            foreach ($texts as $key => $text) {
                if (!is_string($text) || strlen((string) $key) === 0 || strlen((string) $key) > 191 || strlen($text) > 65535) {
                    return 'structure';
                }
                $pack['phrases'][$area][(string) $key] = $text;
            }
        }

        $content = $data['content'] ?? array();
        if (!is_array($content)) {
            return 'structure';
        }
        foreach ($content as $type => $items) {
            if (!isset(ContentTranslation::FIELDS[$type]) || !is_array($items)) {
                return 'structure';
            }
            $extra = $type === 'category' ? array('_urlName') : ($type === 'partner' ? array('_url') : array());
            foreach ($items as $id => $fields) {
                if (!is_array($fields) || strlen((string) $id) === 0 || strlen((string) $id) > 64) {
                    return 'structure';
                }
                foreach ($fields as $field => $value) {
                    if (!is_string($value) || (!in_array($field, ContentTranslation::FIELDS[$type], true) && !in_array($field, $extra, true))) {
                        return 'structure';
                    }
                    $pack['content'][$type][(string) $id][$field] = $value;
                }
            }
        }
        if (!$pack['phrases'] && !$pack['content']) {
            return 'empty';
        }
        return $pack;
    }

    /**
     * Ce que l'import ferait (ou fait, avec $apply) : par partie, array(entries, new, same, conflicts, unknown, written).
     * new : traduction absente, écrite ; same : déjà identique ; conflicts : une autre traduction existe (remplacée
     * seulement avec $overwrite) ; unknown : catégorie, message ou partenaire absent de cet annuaire.
     */
    public static function import(array $pack, $overwrite, $apply)
    {
        $lang = $pack['code'];
        $report = array();
        $blank = array('entries' => 0, 'new' => 0, 'same' => 0, 'conflicts' => 0, 'unknown' => 0, 'written' => 0);
        if ($apply && !isset(Lang::installed()[$lang])) {
            // Langue inconnue de cet annuaire : déclarée (pas activée), avec le nom donné par le pack
            $names = Lang::declared();
            $names[$lang] = $pack['name'] !== '' ? $pack['name'] : LanguageCodes::name($lang);
            Model::factoryInstance('setting')->set('languageNames', json_encode($names, JSON_UNESCAPED_UNICODE));
            Config::set('languageNames', json_encode($names, JSON_UNESCAPED_UNICODE));
            Cacher::getInstance()->clean('tag', array('setting'));
            Lang::reset();
        }

        foreach ($pack['phrases'] as $area => $texts) {
            $r = $blank;
            $current = PhraseTranslation::stored($area, $lang) + PhraseTranslation::fileTexts($area, $lang);
            $write = array();
            foreach ($texts as $key => $text) {
                $r['entries']++;
                $existing = isset($current[$key]) && $current[$key] !== $key ? (string) $current[$key] : '';
                if ($text === '' || $existing === $text) {
                    $r['same']++;
                } elseif ($existing === '') {
                    $r['new']++;
                    $write[$key] = $text;
                } else {
                    $r['conflicts']++;
                    if ($overwrite) {
                        $write[$key] = $text;
                    }
                }
            }
            if ($apply && $write) {
                PhraseTranslation::save($area, $lang, $write);
            }
            $r['written'] = count($write);
            $report[$area] = $r;
        }

        $db = Database::getInstance();
        $p = Config::get('DB_PREFIX');
        foreach ($pack['content'] as $type => $items) {
            $r = $blank;
            $known = array();
            $byUrlName = array();
            if ($type === 'category') {
                foreach ($db->sqlGetAll("SELECT categoryId, urlName FROM `{$p}categories`") as $row) {
                    $known[(string) $row['categoryId']] = true;
                    $byUrlName[(string) $row['urlName']] = (string) $row['categoryId'];
                }
            } elseif ($type === 'custommessage') {
                foreach ($db->sqlGetAll("SELECT messageId FROM `{$p}custommessages`") as $row) {
                    $known[(string) $row['messageId']] = true;
                }
            } elseif ($type === 'partner') {
                foreach ($db->sqlGetAll("SELECT partnerId FROM `{$p}partners`") as $row) {
                    $known[(string) $row['partnerId']] = true;
                }
            } else {
                $known = array_fill_keys(ContentTranslation::SETTINGS, true);
            }
            foreach ($items as $id => $fields) {
                $target = (string) $id;
                if ($type === 'category' && isset($fields['_urlName'])) {
                    $target = isset($byUrlName[$fields['_urlName']]) ? $byUrlName[$fields['_urlName']] : '';
                }
                unset($fields['_urlName'], $fields['_url']);
                foreach ($fields as $field => $value) {
                    $r['entries']++;
                    if ($target === '' || !isset($known[$target]) || $lang === Lang::default()) {
                        $r['unknown']++;
                        continue;
                    }
                    $existing = ContentTranslation::value($type, $target, $field, $lang);
                    if ($value === '' || $existing === $value) {
                        $r['same']++;
                        continue;
                    }
                    if ($existing !== '') {
                        $r['conflicts']++;
                        if (!$overwrite) {
                            continue;
                        }
                    } else {
                        $r['new']++;
                    }
                    if ($apply) {
                        if ($type === 'category' && $field === 'urlName') {
                            $value = ContentTranslation::freeCategoryUrlName($target, $value, $lang);
                        }
                        ContentTranslation::set($type, $target, $field, $lang, $value);
                    }
                    $r['written']++;
                }
            }
            if ($apply && $r['written']) {
                ContentTranslation::clearCaches($type);
            }
            $report[$type] = $r;
        }
        return $report;
    }
}
