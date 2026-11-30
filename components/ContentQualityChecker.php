<?php
/**
 * Super Arfooo - Contrôle de la description pour le modérateur
 *
 * Rien n'est bloqué : le résultat s'affiche en alerte dans l'administration.
 *  1. Copie : part des suites de 5 mots de la description que l'on retrouve
 *     sur la page d'accueil du site soumis, ou dans une autre fiche.
 *  2. Rédaction : signes visibles d'un texte bâclé (modèle non rempli, phrase
 *     d'assistant IA, mise en forme Markdown, formules creuses, aucun fait précis).
 *
 * Pas de détecteur d'IA : les études montrent trop de faux positifs, surtout en
 * français et sur des textes commerciaux. On signale des défauts vérifiables.
 */
class ContentQualityChecker
{
    const SHINGLE = 5;               // mots par suite
    const COPY_ALERT = 0.30;         // 30 % de suites retrouvées = alerte
    const FETCH_TIMEOUT = 6;
    const MAX_OTHER_SITES = 2000;    // fiches comparées au maximum

    /** Formules creuses fréquentes dans les textes générés ou bâclés */
    private static $cliches = array(
        "dans un monde en constante évolution", "à l'ère du numérique", "n'hésitez pas à",
        "que vous soyez", "il est important de noter", "il convient de", "en somme",
        "en conclusion", "en définitive", "au cœur de", "véritable levier", "incontournable",
        "de qualité supérieure", "savoir-faire unique", "solutions innovantes", "innovant",
        "révolutionnaire", "sublimer", "plongez", "laissez-vous", "alliant", "sur mesure et adaptées",
        "expérience inoubliable", "à la pointe", "n°1", "leader", "le meilleur", "la meilleure",
        "pilier", "holistique", "optimal", "robuste",
    );

    /** Phrases typiques d'un assistant IA copiées telles quelles */
    private static $assistantPhrases = array(
        "en tant qu'ia", "en tant qu'intelligence artificielle", "voici une description",
        "voici un texte", "bien sûr !", "bien sûr, voici", "je ne peux pas", "as an ai",
        "here is a description", "certainly!",
    );

    /**
     * Analyse complète. Retourne un tableau sérialisable en JSON :
     * copyHomepage (0-1 ou null), copySite (0-1), copySiteId, signals (liste de clés),
     * clicheCount, checkedAt.
     */
    public static function analyse($description, $url, $siteId)
    {
        $text = self::plainText($description);
        $result = array(
            'copyHomepage' => null,
            'copySite' => 0,
            'copySiteId' => null,
            'signals' => array(),
            'clicheCount' => 0,
            'checkedAt' => date('Y-m-d H:i:s'),
        );
        $shingles = self::shingles($text);
        if (!$shingles) {
            return $result;
        }

        // 1a. Page d'accueil du site soumis (et l'adresse exacte soumise si différente)
        if (!empty($url)) {
            $best = null;
            foreach (array_unique(array(self::homepage($url), $url)) as $page) {
                $pageText = self::fetchText($page);
                if ($pageText !== null) {
                    $ratio = self::containment($shingles, self::shingles($pageText));
                    $best = $best === null ? $ratio : max($best, $ratio);
                }
            }
            $result['copyHomepage'] = $best;
        }

        // 1b. Autres fiches de l'annuaire
        $db = Database::getInstance();
        $prefix = Config::get('DB_PREFIX');
        $rows = $db->sqlGetAll('siteId, description', $prefix . 'sites',
            'siteId <> ' . (int) $siteId . " AND status IN ('validated','waiting') ORDER BY siteId DESC LIMIT " . self::MAX_OTHER_SITES);
        foreach ((array) $rows as $row) {
            $ratio = self::containment($shingles, self::shingles(self::plainText($row['description'])));
            if ($ratio > $result['copySite']) {
                $result['copySite'] = $ratio;
                $result['copySiteId'] = (int) $row['siteId'];
            }
        }

        // 2. Rédaction
        $lower = mb_strtolower($text, 'UTF-8');
        if (preg_match('/\[[^\]]{2,40}\]|\{[^}]{2,40}\}|xxx/u', $text)) {
            $result['signals'][] = 'placeholder';
        }
        foreach (self::$assistantPhrases as $phrase) {
            if (mb_strpos($lower, $phrase) !== false) {
                $result['signals'][] = 'assistant';
                break;
            }
        }
        if (preg_match('/\*\*|^#{1,6}\s|^\s*[-*]\s/mu', (string) $description)) {
            $result['signals'][] = 'markdown';
        }
        if (preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $text)) {
            $result['signals'][] = 'emoji';
        }
        $count = 0;
        foreach (self::$cliches as $cliche) {
            $count += mb_substr_count($lower, $cliche);
        }
        $result['clicheCount'] = $count;
        $words = max(1, preg_match_all('/\S+/u', $text));
        if ($count >= 3 && $count / $words * 1000 >= 8) {
            $result['signals'][] = 'cliches';
        }
        // Aucun chiffre ni année : souvent le signe d'un texte creux
        if (!preg_match('/\d/u', $text)) {
            $result['signals'][] = 'no_facts';
        }
        // Vocabulaire très répétitif
        $tokens = preg_split('/[^\p{L}\p{N}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY);
        if (count($tokens) >= 150 && count(array_unique($tokens)) / count($tokens) < 0.35) {
            $result['signals'][] = 'repetitive';
        }

        return $result;
    }

    /** Vrai si le résultat mérite une alerte pour le modérateur */
    public static function needsAttention($result)
    {
        if (!is_array($result)) {
            return false;
        }
        return ($result['copyHomepage'] !== null && $result['copyHomepage'] >= self::COPY_ALERT)
            || $result['copySite'] >= self::COPY_ALERT
            || !empty($result['signals'])
            || !empty($result['country']);
    }

    /**
     * Messages lisibles pour le modérateur à partir du JSON enregistré.
     */
    public static function notes($json)
    {
        $r = is_array($json) ? $json : json_decode((string) $json, true);
        if (!is_array($r)) {
            return array();
        }
        $notes = array();
        if (isset($r['copyHomepage']) && $r['copyHomepage'] !== null && $r['copyHomepage'] >= self::COPY_ALERT) {
            $notes[] = sprintf(_t('quality_note_copy_homepage'), round($r['copyHomepage'] * 100));
        }
        if (!empty($r['copySite']) && $r['copySite'] >= self::COPY_ALERT) {
            $notes[] = sprintf(_t('quality_note_copy_site'), round($r['copySite'] * 100), (int) $r['copySiteId']);
        }
        foreach ((array) (isset($r['signals']) ? $r['signals'] : array()) as $signal) {
            $notes[] = sprintf(_t('quality_note_' . $signal), isset($r['clicheCount']) ? (int) $r['clicheCount'] : 0);
        }
        // Indices d'un pays que l'annuaire n'accepte pas (components/CountryCheck.php)
        foreach ((array) (isset($r['country']) ? $r['country'] : array()) as $hint) {
            if (is_array($hint) && isset($hint['type'], $hint['value']) && in_array($hint['type'], array('tld', 'phone', 'name'), true)) {
                $notes[] = sprintf(_t('quality_note_country_' . $hint['type']), htmlspecialchars((string) $hint['value'], ENT_QUOTES, 'UTF-8'));
            }
        }
        return $notes;
    }

    public static function plainText($html)
    {
        $html = preg_replace('#<(script|style|noscript|svg|nav|footer|header)\b[^>]*>.*?</\1>#is', ' ', (string) $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    /** Suites de mots normalisées (minuscules, sans accents ni ponctuation) */
    public static function shingles($text)
    {
        $text = mb_strtolower($text, 'UTF-8');
        if (function_exists('transliterator_transliterate')) {
            $text = transliterator_transliterate('Any-Latin; Latin-ASCII', $text);
        }
        $words = preg_split('/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $set = array();
        for ($i = 0, $n = count($words) - self::SHINGLE; $i <= $n; $i++) {
            $set[implode(' ', array_slice($words, $i, self::SHINGLE))] = true;
        }
        return $set;
    }

    /** Part des suites de $a présentes dans $b (0 à 1) */
    public static function containment(array $a, array $b)
    {
        if (!$a || !$b) {
            return 0;
        }
        return round(count(array_intersect_key($a, $b)) / count($a), 3);
    }

    private static function homepage($url)
    {
        $p = parse_url($url);
        if (empty($p['scheme']) || empty($p['host'])) {
            return $url;
        }
        return $p['scheme'] . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '') . '/';
    }

    private static function fetchText($url)
    {
        if (!preg_match('#^https?://#i', (string) $url)) {
            return null;
        }
        $context = stream_context_create(array(
            'http' => array(
                'timeout' => self::FETCH_TIMEOUT,
                'follow_location' => 1,
                'max_redirects' => 3,
                'header' => "User-Agent: Mozilla/5.0 (compatible; SuperArfooo-annuaire/1.0)\r\nAccept-Language: fr,en;q=0.8\r\n",
                'ignore_errors' => true,
            ),
            'ssl' => array('verify_peer' => true, 'verify_peer_name' => true),
        ));
        $html = @file_get_contents($url, false, $context, 0, 2000000);
        if ($html === false || $html === '') {
            return null;
        }
        return self::plainText($html);
    }
}
