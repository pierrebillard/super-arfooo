<?php
/**
 * Super Arfooo : catégories de départ (database/taxonomy/categories.json).
 *
 * Arborescence sur trois niveaux : familles, sous-catégories, activités. Chaque catégorie a un nom français et anglais,
 * des mots-clés de détection et des codes NAF 2025. Elle est bâtie à partir de l'IAB Content Taxonomy 3.1 (CC BY 3.0),
 * de la NAF 2025 de l'INSEE et du ROME 4.0 de France Travail (Licence Ouverte), avec les types d'activités
 * des fiches d'établissements comme repère.
 *
 * L'import ne supprime ni ne renomme rien :
 *  - une catégorie déjà reliée (même taxonomyKey) reçoit seulement les mots-clés, codes NAF et nom anglais qui lui manquent ;
 *  - une catégorie existante de même nom, au même niveau, est reliée au lieu d'être créée une deuxième fois ;
 *  - $map (taxonomyKey => categoryId) relie à la main des catégories existantes, et peut les déplacer sous leur nouveau parent ;
 *  - tout le reste est créé, avec son adresse (urlName) tirée de l'identifiant.
 * Fonctionne avec un simple lien mysqli : l'installateur s'en sert avant que l'application ne soit chargée.
 */
class CategoryTaxonomy
{
    const DATA_FILE = 'database/taxonomy/categories.json';
    const RESERVED_URLS = array('admin', 'moderation', 'webmaster', 'install', 'uploads', 'javascript', 'templates', 'cache', 'geo');

    private $db;
    private $prefix;
    private $urlNames = array();
    private $report = array('created' => 0, 'linked' => 0, 'moved' => 0, 'completed' => 0);

    public function __construct(mysqli $db, $prefix)
    {
        $this->db = $db;
        $this->prefix = (string) $prefix;
        // Les noms sont en UTF-8 : une connexion restée en latin1 les abîmerait
        if (stripos((string) $db->character_set_name(), 'utf8') !== 0) {
            $db->set_charset('utf8mb4');
        }
    }

    public static function dataFile()
    {
        return dirname(__DIR__) . '/' . self::DATA_FILE;
    }

    /** Arborescence du fichier de données : liste de familles, chacune avec « children » */
    public static function load()
    {
        $data = json_decode((string) @file_get_contents(self::dataFile()), true);
        return (is_array($data) && isset($data['families'])) ? $data : null;
    }

    /** Nombre de catégories par niveau dans le fichier : array(1 => n, 2 => n, 3 => n) */
    public static function counts()
    {
        $data = self::load();
        $counts = array(1 => 0, 2 => 0, 3 => 0);
        if ($data) {
            foreach ($data['families'] as $f) {
                $counts[1]++;
                foreach ((array) (isset($f['children']) ? $f['children'] : array()) as $s) {
                    $counts[2]++;
                    $counts[3] += count(isset($s['children']) ? $s['children'] : array());
                }
            }
        }
        return $counts;
    }

    private function table($name)
    {
        return '`' . $this->prefix . $name . '`';
    }

    private function esc($v)
    {
        return $this->db->real_escape_string((string) $v);
    }

    private function query($sql)
    {
        $res = $this->db->query($sql);
        if ($res === false) {
            throw new RuntimeException('CategoryTaxonomy : ' . $this->db->error);
        }
        return $res;
    }

    /**
     * Importe l'arborescence. $map : taxonomyKey => categoryId existant à relier (et à déplacer si son parent diffère).
     * $matchByName : relier aussi les catégories existantes de même nom au même niveau.
     * $families : clés des familles à importer (avec tout ce qu'elles contiennent) ; null : toutes. L'assistant
     * d'installation s'en sert pour un annuaire thématique, qui n'a pas besoin des 30 familles.
     * Retourne le compte rendu : created, linked, moved, completed.
     */
    public function import(array $map = array(), $matchByName = true, ?array $families = null)
    {
        $data = self::load();
        if (!$data) {
            throw new RuntimeException('CategoryTaxonomy : fichier de données illisible (' . self::DATA_FILE . ')');
        }

        $existing = array();
        $byKey = array();
        $res = $this->query('SELECT categoryId, parentCategoryId, name, nameEn, urlName, keywords, nafCodes, taxonomyKey FROM ' . $this->table('categories'));
        while ($row = $res->fetch_assoc()) {
            $existing[(int) $row['categoryId']] = $row;
            $this->urlNames[strtolower($row['urlName'])] = true;
            if ($row['taxonomyKey'] !== '') {
                $byKey[$row['taxonomyKey']] = (int) $row['categoryId'];
            }
        }
        foreach ($map as $key => $id) {
            if (isset($existing[(int) $id])) {
                $byKey[$key] = (int) $id;
            }
        }

        $moved = false;
        $position = 0;
        foreach ($data['families'] as $family) {
            if ($families !== null && !in_array((string) $family['key'], $families, true)) {
                continue;
            }
            $this->importNode($family, 0, '', $existing, $byKey, $matchByName, $moved, ++$position);
        }

        if ($moved) {
            $this->rebuildParents();
        }
        $this->updateCounts();
        return $this->report;
    }

    private function importNode(array $node, $parentId, $parentName, array &$existing, array &$byKey, $matchByName, &$moved, $position)
    {
        $key = (string) $node['key'];
        $name = $this->cut((string) $node['fr'], 64);
        $keywords = trim((string) (isset($node['kw']) ? $node['kw'] : ''));
        $naf = implode(' ', (array) (isset($node['naf']) ? $node['naf'] : array()));
        $id = isset($byKey[$key]) ? $byKey[$key] : 0;

        if (!$id && $matchByName) {
            $norm = self::normalizeName($name);
            foreach ($existing as $cid => $row) {
                if ($row['taxonomyKey'] === '' && (int) $row['parentCategoryId'] === (int) $parentId && self::normalizeName($row['name']) === $norm) {
                    $id = $cid;
                    break;
                }
            }
        }

        if ($id) {
            $row = $existing[$id];
            $set = array();
            if ($row['taxonomyKey'] !== $key) {
                $set[] = "taxonomyKey = '" . $this->esc($key) . "'";
                $this->report['linked']++;
            }
            if (trim((string) $row['keywords']) === '' && $keywords !== '') {
                $set[] = "keywords = '" . $this->esc($keywords) . "'";
            }
            if (trim((string) $row['nafCodes']) === '' && $naf !== '') {
                $set[] = "nafCodes = '" . $this->esc($naf) . "'";
            }
            if (trim((string) $row['nameEn']) === '' && !empty($node['en'])) {
                $set[] = "nameEn = '" . $this->esc($node['en']) . "'";
            }
            if ((int) $row['parentCategoryId'] !== (int) $parentId) {
                $set[] = 'parentCategoryId = ' . (int) $parentId;
                $moved = true;
                $this->report['moved']++;
            }
            if ($set) {
                $this->query('UPDATE ' . $this->table('categories') . ' SET ' . implode(', ', $set) . ' WHERE categoryId = ' . (int) $id);
                if ($row['taxonomyKey'] === $key) {
                    $this->report['completed']++;
                }
            }
            $existing[$id]['taxonomyKey'] = $key;
            $existing[$id]['parentCategoryId'] = $parentId;
            $displayName = $row['name'];
        } else {
            $urlName = $this->freeUrlName($key);
            // Titre, H1 et description laissés vides : la page de la catégorie les tire des modèles de la langue
            // (« [name] : annuaire de référencement SEO »), propres à chaque catégorie et traduits
            $this->query('INSERT INTO ' . $this->table('categories')
                . ' (parentCategoryId, name, nameEn, title, description, imageSrc, possibleTender, urlName, navigationName,'
                . ' headerDescription, metaDescription, position, keywords, nafCodes, taxonomyKey) VALUES ('
                . (int) $parentId . ", '" . $this->esc($name) . "', '" . $this->esc(isset($node['en']) ? $node['en'] : '') . "', '"
                . "', '', 'defaultCategoryImage.svg', '1', '" . $this->esc($urlName) . "', '"
                . $this->esc($name) . "', '', '', " . (int) $position . ", '" . $this->esc($keywords) . "', '"
                . $this->esc($naf) . "', '" . $this->esc($key) . "')");
            $id = (int) $this->db->insert_id;
            $this->addParents($id, $parentId);
            $existing[$id] = array('categoryId' => $id, 'parentCategoryId' => $parentId, 'name' => $name, 'nameEn' => '',
                                   'urlName' => $urlName, 'keywords' => $keywords, 'nafCodes' => $naf, 'taxonomyKey' => $key);
            $byKey[$key] = $id;
            $this->report['created']++;
            $displayName = $name;
        }

        $childPosition = 0;
        foreach ((array) (isset($node['children']) ? $node['children'] : array()) as $child) {
            $this->importNode($child, $id, $displayName, $existing, $byKey, $matchByName, $moved, ++$childPosition);
        }
    }

    /** Lignes de la table de fermeture (categoryparents) pour une nouvelle catégorie, comme ParentModel::addNode */
    private function addParents($id, $parentId)
    {
        $rows = array('(' . (int) $id . ', ' . (int) $id . ', 0)');
        if (!$parentId) {
            $rows[] = '(0, ' . (int) $id . ', 1)';
        } else {
            $res = $this->query('SELECT parentId, depth FROM ' . $this->table('categoryparents') . ' WHERE childId = ' . (int) $parentId);
            while ($p = $res->fetch_assoc()) {
                $rows[] = '(' . (int) $p['parentId'] . ', ' . (int) $id . ', ' . ((int) $p['depth'] + 1) . ')';
            }
        }
        $this->query('INSERT INTO ' . $this->table('categoryparents') . ' (parentId, childId, depth) VALUES ' . implode(', ', $rows));
    }

    /** Reconstruit toute la table de fermeture d'après parentCategoryId (après un déplacement) */
    public function rebuildParents()
    {
        $parent = array();
        $res = $this->query('SELECT categoryId, parentCategoryId FROM ' . $this->table('categories'));
        while ($r = $res->fetch_assoc()) {
            $parent[(int) $r['categoryId']] = (int) $r['parentCategoryId'];
        }
        $rows = array();
        foreach ($parent as $id => $p) {
            $rows[] = "($id, $id, 0)";
            $depth = 1;
            $guard = 0;
            while ($p && isset($parent[$p]) && $guard++ < 20) {
                $rows[] = "($p, $id, $depth)";
                $depth++;
                $p = $parent[$p];
            }
            $rows[] = "(0, $id, $depth)";
        }
        $this->query('DELETE FROM ' . $this->table('categoryparents'));
        foreach (array_chunk($rows, 500) as $chunk) {
            $this->query('INSERT INTO ' . $this->table('categoryparents') . ' (parentId, childId, depth) VALUES ' . implode(', ', $chunk));
        }
    }

    /** Compteurs de fiches validées par catégorie, sous-catégories comprises */
    private function updateCounts()
    {
        // Même calcul que CategoryModel::updateValidatedSitesCount (catégories supplémentaires comprises)
        $this->query('UPDATE ' . $this->table('categories') . ' c SET validatedSitesCount = (SELECT COUNT(*) FROM '
            . $this->table('sites') . ' s, ' . $this->table('categoryparents') . " cp WHERE s.status = 'validated'"
            . ' AND cp.parentId = c.categoryId AND (cp.childId = s.categoryId OR EXISTS (SELECT * FROM '
            . $this->table('siteadditionalcategories') . ' ac WHERE ac.categoryId = cp.childId AND ac.siteId = s.siteId)))');
    }

    private function freeUrlName($base)
    {
        $base = strtolower(preg_replace('/[^a-z0-9_-]+/i', '-', $base));
        $base = trim(preg_replace('/-+/', '-', $base), '-');
        $base = $base !== '' ? substr($base, 0, 120) : 'categorie';
        $url = $base;
        $n = 1;
        while (isset($this->urlNames[$url]) || in_array($url, self::RESERVED_URLS, true)) {
            $url = $base . (++$n);
        }
        $this->urlNames[$url] = true;
        return $url;
    }

    private function cut($s, $len)
    {
        return function_exists('mb_substr') ? mb_substr($s, 0, $len, 'UTF-8') : substr($s, 0, $len);
    }

    public static function normalizeName($name)
    {
        $name = mb_strtolower(html_entity_decode((string) $name, ENT_QUOTES, 'UTF-8'), 'UTF-8');
        if (function_exists('transliterator_transliterate')) {
            $name = (string) transliterator_transliterate('NFD; [:Nonspacing Mark:] Remove; NFC', $name);
        }
        return trim(preg_replace('/[^a-z0-9]+/', ' ', str_replace('&', ' et ', $name)));
    }
}
