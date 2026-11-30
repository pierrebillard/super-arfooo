<?php
/**
 * Super Arfooo : trouve la catégorie d'un site d'après ce qu'il dit de lui et d'après son code d'activité (NAF).
 *
 * Même méthode que l'annuaire de Super Webmaster :
 *  - chaque catégorie a un vocabulaire : son nom, son nom anglais et ses mots-clés (poids 1),
 *    plus les noms des catégories qui la contiennent (poids 0,5) ;
 *  - un mot rare (présent dans peu de catégories) compte plus qu'un mot répandu ;
 *  - le titre compte 4, la description 3, chaque mot de la page d'accueil 0,5 (trois fois au plus) ;
 *  - rien n'est proposé si aucune catégorie ne ressort franchement.
 * Le code NAF (donné par le SIRET) passe devant le texte quand il désigne une catégorie précise.
 */
class CategoryDetector
{
    /** Score minimal de la meilleure catégorie pour proposer quelque chose */
    const MIN_SCORE = 2.0;
    /** Une autre catégorie n'est proposée que si son score atteint cette part du meilleur */
    const ALTERNATIVE_RATIO = 0.5;
    /** Longueur du texte de la page d'accueil prise en compte */
    const TEXT_LENGTH = 12000;

    const STOPWORDS = array('le', 'la', 'les', 'de', 'des', 'du', 'un', 'une', 'et', 'en', 'au', 'aux', 'pour', 'par', 'sur', 'dans',
        'avec', 'vos', 'votre', 'vous', 'nous', 'notre', 'nos', 'ce', 'cette', 'ces', 'qui', 'que', 'est', 'sont', 'plus', 'ou', 'mais',
        'tout', 'tous', 'toute', 'toutes', 'son', 'sa', 'ses', 'il', 'elle', 'on', 'se', 'ne', 'pas', 'leur', 'aussi', 'chez', 'vers',
        'entre', 'comme', 'fait', 'faire', 'bien', 'tre', 'propo', 'site', 'internet', 'web', 'page', 'ligne', 'service', 'france',
        'contact', 'accueil', 'mention', 'legale', 'general', 'nouveau', 'decouvrir', 'bienvenue', 'cookie', 'politique',
        'confidentialite', 'droit', 'reserve', 'copyright', 'plan', 'the', 'and', 'of', 'to', 'for', 'in', 'on', 'with', 'your',
        'our', 'you', 'we', 'is', 'are', 'by', 'at', 'from', 'home', 'about', 'more', 'all', 'new', 'www', 'http', 'https', 'com');

    private static $vocabulary = null;
    private static $nafMap = null;

    /** Mots comparables d'un texte : minuscules, sans accents, sans pluriel simple, sans mots vides */
    public static function words($text)
    {
        $text = mb_strtolower((string) $text, 'UTF-8');
        $text = strtr($text, array('œ' => 'oe', 'æ' => 'ae', '’' => "'"));
        if (function_exists('transliterator_transliterate')) {
            $text = (string) transliterator_transliterate('NFD; [:Nonspacing Mark:] Remove; NFC', $text);
        } else {
            $text = strtr($text, array('à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ç' => 'c', 'é' => 'e', 'è' => 'e', 'ê' => 'e',
                'ë' => 'e', 'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
                'ú' => 'u', 'ÿ' => 'y', 'ñ' => 'n'));
        }
        static $stop = null;
        if ($stop === null) {
            $stop = array_fill_keys(self::STOPWORDS, true);
        }
        $words = array();
        foreach (preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: array() as $w) {
            if (strlen($w) > 4 && ($w[strlen($w) - 1] === 's' || $w[strlen($w) - 1] === 'x')) {
                $w = substr($w, 0, -1);
            }
            if (strlen($w) >= 2 && !isset($stop[$w]) && !ctype_digit($w)) {
                $words[] = $w;
            }
        }
        return $words;
    }

    /**
     * Catégories proposées, la plus probable d'abord.
     * Chaque élément : id, path (identifiants de la racine à la catégorie), label (« Famille › Sous-catégorie › Activité »), source (naf|text).
     */
    public static function suggest($title, $description, $text = '', $naf = '', $max = 4)
    {
        $voc = self::vocabulary();
        if (!$voc['words']) {
            return array();
        }

        $weights = array();
        foreach (array(array($title, 4.0), array($description, 3.0)) as $part) {
            foreach (array_unique(self::words($part[0])) as $w) {
                $weights[$w] = (isset($weights[$w]) ? $weights[$w] : 0) + $part[1];
            }
        }
        $text = mb_substr((string) $text, 0, self::TEXT_LENGTH, 'UTF-8');
        foreach (array_count_values(self::words($text)) as $w => $n) {
            $weights[$w] = (isset($weights[$w]) ? $weights[$w] : 0) + min(3, $n) * 0.5;
        }

        $scores = array();
        if ($weights) {
            foreach ($voc['words'] as $id => $words) {
                $s = 0.0;
                foreach ($words as $w => $p) {
                    if (isset($weights[$w])) {
                        $s += $p * $voc['rarity'][$w] * $weights[$w];
                    }
                }
                if ($s > 0) {
                    $scores[$id] = $s / log(3 + count($words));
                }
            }
        }
        arsort($scores);
        $best = $scores ? reset($scores) : 0.0;
        $textIds = array();
        if ($best >= self::MIN_SCORE) {
            foreach ($scores as $id => $s) {
                if ($s < $best * self::ALTERNATIVE_RATIO) {
                    break;
                }
                $textIds[] = (int) $id;
            }
        }

        $ids = $textIds;
        $nafId = self::categoryForNaf($naf);
        if ($nafId) {
            // Le code NAF corrige la famille ; dans la bonne famille, le texte dit mieux la spécialité.
            // 1) une catégorie du texte sous la catégorie du code (ou elle-même) : la plus précise passe en tête ;
            // 2) sinon, la meilleure catégorie du texte, si elle est dans la même famille que le code ;
            // 3) sinon, la catégorie du code.
            $first = null;
            foreach ($textIds as $id) {
                if ($id === $nafId || in_array($nafId, self::path($id), true)) {
                    $first = $id;
                    break;
                }
            }
            if ($first === null && $textIds) {
                $nafPath = self::path($nafId);
                $textPath = self::path($textIds[0]);
                if ($nafPath && $textPath && $nafPath[0] === $textPath[0]) {
                    $first = $textIds[0];
                    $textIds[] = $nafId;
                }
            }
            if ($first === null) {
                $first = $nafId;
            }
            $ids = array_merge(array($first), array_values(array_diff($textIds, array($first))));
        }

        $out = array();
        foreach (array_slice($ids, 0, $max) as $id) {
            $out[] = array('id' => $id, 'path' => self::path($id), 'label' => self::label($id),
                           'source' => ($nafId && ($id === $nafId || in_array($nafId, self::path($id), true))) ? 'naf' : 'text');
        }
        return $out;
    }

    /** Catégorie désignée par un code NAF (rév. 2 ou 2025) : la correspondance la plus précise, puis la plus profonde */
    public static function categoryForNaf($naf)
    {
        $codes = self::toNaf2025($naf);
        if (!$codes) {
            return 0;
        }
        // Un ancien code peut correspondre à plusieurs codes 2025 : dans l'ordre de la table de l'INSEE, mais les activités
        // d'intermédiation (agents commerciaux, places de marché, plateformes de mise en relation) en dernier
        $intermediation = '/^(46\.1|47\.9[12]|95\.40|52\.3|56\.40|43\.60|77\.5|82\.40|85\.61|86\.97|96\.40)/';
        if (count($codes) > 1) {
            $main = array_values(array_filter($codes, function ($c) use ($intermediation) { return !preg_match($intermediation, $c); }));
            $codes = array_merge($main, array_values(array_diff($codes, $main)));
        }
        foreach ($codes as $code) {
            $id = self::categoryForNaf2025($code);
            if ($id) {
                return $id;
            }
        }
        return 0;
    }

    /** Catégorie pour un seul code NAF 2025 */
    private static function categoryForNaf2025($code)
    {
        $voc = self::vocabulary();
        // Correspondance la plus longue (« 43.22G » avant « 43.22 », avant « 43 ») ; toutes les catégories à égalité sont gardées
        $bestLen = 0;
        $best = array();
        foreach ($voc['naf'] as $id => $prefixes) {
            foreach ($prefixes as $prefix) {
                if (strpos($code, $prefix) === 0) {
                    $len = strlen(rtrim($prefix, 'Y'));
                    if ($len > $bestLen) {
                        $bestLen = $len;
                        $best = array();
                    }
                    if ($len === $bestLen) {
                        $best[] = (int) $id;
                    }
                }
            }
        }
        // Une division seule (« 47 ») est trop vague pour décider à la place du texte
        if ($bestLen < 4 || !$best) {
            return 0;
        }
        if (count($best) === 1) {
            return $best[0];
        }
        // Plusieurs catégories portent ce code : on descend dans l'arbre tant qu'une branche en réunit au moins 60 %
        $paths = array();
        foreach (array_unique($best) as $id) {
            $paths[] = self::path($id);
        }
        $total = count($paths);
        $chosen = 0;
        for ($level = 0; $level < 10; $level++) {
            $count = array();
            foreach ($paths as $path) {
                if (isset($path[$level]) && ($level === 0 || (isset($path[$level - 1]) && $path[$level - 1] === $chosen))) {
                    $count[$path[$level]] = (isset($count[$path[$level]]) ? $count[$path[$level]] : 0) + 1;
                }
            }
            if (!$count) {
                break;
            }
            arsort($count);
            $top = (int) key($count);
            if (reset($count) < 0.6 * $total) {
                break;
            }
            $chosen = $top;
        }
        return $chosen;
    }

    /** Codes NAF 2025 correspondant à un code donné (« 4322A », « 43.22A » en NAF rév. 2, ou déjà en NAF 2025) */
    public static function toNaf2025($naf)
    {
        $naf = strtoupper(preg_replace('/\s+/', '', (string) $naf));
        if (preg_match('/^(\d{2})\.?(\d{2})([A-Z])$/', $naf, $m)) {
            $naf = $m[1] . '.' . $m[2] . $m[3];
        } elseif (!preg_match('/^\d{2}(\.\d{1,2})?$/', $naf)) {
            return array();
        }
        if (self::$nafMap === null) {
            $file = CODE_ROOT_DIR . 'database/taxonomy/naf-rev2-vers-2025.json';
            $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
            self::$nafMap = isset($data['map']) && is_array($data['map']) ? $data['map'] : array();
        }
        return isset(self::$nafMap[$naf]) ? self::$nafMap[$naf] : array($naf);
    }

    /** Identifiants de la racine jusqu'à la catégorie */
    public static function path($id)
    {
        $voc = self::vocabulary();
        $path = array();
        $guard = 0;
        while ($id && isset($voc['parent'][$id]) && $guard++ < 10) {
            array_unshift($path, (int) $id);
            $id = $voc['parent'][$id];
        }
        return $path;
    }

    /** Chemin lisible de la racine jusqu'à la catégorie : « Marketing › E-mail » */
    public static function label($id)
    {
        $voc = self::vocabulary();
        $en = Config::get('language') === 'en';
        $names = array();
        foreach (self::path($id) as $cid) {
            $names[] = ($en && $voc['nameEn'][$cid] !== '') ? $voc['nameEn'][$cid] : $voc['name'][$cid];
        }
        return implode(' › ', $names);
    }

    /**
     * Vocabulaire des catégories, recalculé quand elles changent (signature des colonnes utiles), gardé en cache sur disque.
     * Les catégories interdites ou fermées aux inscriptions ne sont jamais proposées, mais leurs noms restent dans le chemin.
     */
    public static function vocabulary()
    {
        if (self::$vocabulary !== null) {
            return self::$vocabulary;
        }
        $db = Database::getInstance();
        $table = Config::get('DB_PREFIX') . 'categories';
        $sig = $db->sqlGetRow("SELECT COUNT(*) AS n, MAX(categoryId) AS m, SUM(CRC32(CONCAT_WS('|', name, nameEn, IFNULL(keywords, ''), "
            . "nafCodes, parentCategoryId, possibleTender, forbidden))) AS h FROM `$table`");
        $sig = is_array($sig) ? implode('-', $sig) : '';
        $cacheFile = CODE_ROOT_DIR . 'cache/category_vocabulary.php';
        if (is_file($cacheFile)) {
            $cached = @unserialize((string) file_get_contents($cacheFile));
            if (is_array($cached) && isset($cached['sig']) && $cached['sig'] === $sig) {
                return self::$vocabulary = $cached;
            }
        }

        $rows = (array) $db->sqlGetAll("SELECT categoryId, parentCategoryId, name, nameEn, keywords, nafCodes, possibleTender, forbidden FROM `$table`");
        $voc = array('sig' => $sig, 'words' => array(), 'rarity' => array(), 'naf' => array(), 'parent' => array(), 'name' => array(), 'nameEn' => array());
        $own = array();
        foreach ($rows as $r) {
            $id = (int) $r['categoryId'];
            $voc['parent'][$id] = (int) $r['parentCategoryId'];
            $voc['name'][$id] = (string) $r['name'];
            $voc['nameEn'][$id] = (string) $r['nameEn'];
            $own[$id] = self::words($r['name'] . ' ' . $r['nameEn'] . ' ' . $r['keywords']);
        }
        foreach ($rows as $r) {
            $id = (int) $r['categoryId'];
            if ($r['forbidden'] === '1' || $r['possibleTender'] === '0') {
                continue;
            }
            $words = array_fill_keys($own[$id], 1.0);
            $p = $voc['parent'][$id];
            $guard = 0;
            while ($p && isset($voc['name'][$p]) && $guard++ < 10) {
                foreach (self::words($voc['name'][$p] . ' ' . $voc['nameEn'][$p]) as $w) {
                    if (!isset($words[$w])) {
                        $words[$w] = 0.5;
                    }
                }
                $p = $voc['parent'][$p];
            }
            if ($words) {
                $voc['words'][$id] = $words;
            }
            $codes = preg_split('/[\s,;]+/', strtoupper((string) $r['nafCodes']), -1, PREG_SPLIT_NO_EMPTY);
            if ($codes) {
                $voc['naf'][$id] = $codes;
            }
        }
        $df = array();
        foreach ($voc['words'] as $words) {
            foreach ($words as $w => $p) {
                $df[$w] = (isset($df[$w]) ? $df[$w] : 0) + 1;
            }
        }
        $n = count($voc['words']);
        foreach ($df as $w => $d) {
            $voc['rarity'][$w] = log(1 + $n / $d);
        }
        @file_put_contents($cacheFile, serialize($voc), LOCK_EX);
        return self::$vocabulary = $voc;
    }

    /** Texte lisible d'une page HTML (sans scripts, styles ni balises), pour la détection */
    public static function htmlToText($html)
    {
        $html = preg_replace('#<(script|style|noscript|svg|template)\b[^>]*>.*?</\1>#si', ' ', (string) $html);
        $html = preg_replace('#<!--.*?-->#s', ' ', $html);
        $text = html_entity_decode(strip_tags(preg_replace('#<(br|p|div|li|h[1-6]|td|section|article)\b#i', ' <$1', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
