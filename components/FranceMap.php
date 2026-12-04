<?php
/**
 * Super Arfooo - carte de France cliquable (novembre 2026)
 *
 * Deux niveaux : les 18 régions (la Corse dans la métropole, les cinq d'outre-mer en encarts), puis les
 * départements d'une région. Chaque zone mène à sa page /geo/region/..., avec son nombre de fiches validées.
 * Le gabarit est templates/arfooo/geo/franceMap.tpl.
 *
 * Tracés : database/geo/france-regions.json et france-departments.json, tirés des contours Admin Express
 * de l'IGN (Licence Ouverte Etalab 2.0). Les zones sont reliées à la table geo_regions par leur code :
 * « ARA », « BRE »... pour les régions, « 01 », « 2A », « 971 »... pour les départements.
 */
class FranceMap
{
    const DATA_DIR = 'database/geo/';

    /** Carte des régions, ou null si la France n'est pas un pays actif de l'annuaire */
    public static function regions()
    {
        $rows = self::rows();
        $data = self::load('france-regions.json');
        if (!$rows || !$data) {
            return null;
        }

        $areas = array();
        foreach ($data['regions'] as $code => $shape) {
            if (!isset($rows['region'][$code])) {
                continue;
            }
            $areas[] = self::area($rows['region'][$code], $shape, $rows['total']);
        }
        if (!$areas) {
            return null;
        }

        // Encarts d'outre-mer : le cadre et la place du nom, sous le dessin
        $insets = array();
        foreach ($data['insets'] as $box) {
            if (!isset($rows['region'][$box['code']])) {
                continue;
            }
            $insets[] = array(
                'x' => $box['x'], 'y' => $box['y'], 'w' => $box['w'], 'h' => $box['h'],
                'labelX' => $box['x'] + $box['w'] / 2,
                'labelY' => $box['y'] + $box['h'] - 6,
                'label' => $rows['region'][$box['code']]['name'],
            );
        }

        return array(
            'level' => 'regions',
            'viewBox' => '0 0 ' . $data['width'] . ' ' . $data['height'],
            'insets' => $insets,
            'areas' => self::sorted($areas),
            'labelSize' => 0,
        );
    }

    /** Carte des départements d'une région (code de geo_regions), ou null s'il y en a moins de deux */
    public static function departments($regionCode)
    {
        $rows = self::rows();
        $regions = self::load('france-regions.json');
        $data = self::load('france-departments.json');
        if (!$rows || !$regions || !$data || !isset($regions['regions'][$regionCode])) {
            return null;
        }

        $areas = array();
        foreach ($data['departments'] as $code => $shape) {
            if ($shape['region'] !== $regionCode || !isset($rows['department'][$code])) {
                continue;
            }
            $area = self::area($rows['department'][$code], $shape, $rows['total']);
            $area['label'] = $code;
            $area['size'] = isset($shape['s']) ? $shape['s'] : 0;
            $areas[] = $area;
        }
        if (count($areas) < 2) {
            return null;
        }

        // Cadre : la boîte de la région, avec une marge
        list($x, $y, $w, $h) = $regions['regions'][$regionCode]['box'];
        $margin = max($w, $h) * 0.04;
        // Le numéro s'écrit dans le département quand il y tient (Paris et sa petite couronne sont trop petits)
        $labelSize = round(max($w, $h) / 26, 2);
        foreach ($areas as $i => $area) {
            $areas[$i]['showLabel'] = $area['size'] >= $labelSize * 2.2;
        }

        return array(
            'level' => 'departments',
            'viewBox' => round($x - $margin, 1) . ' ' . round($y - $margin, 1) . ' '
                . round($w + 2 * $margin, 1) . ' ' . round($h + 2 * $margin, 1),
            'insets' => array(),
            'areas' => self::sorted($areas),
            'labelSize' => $labelSize,
        );
    }

    /** Une zone de la carte, prête pour le gabarit */
    private static function area($row, $shape, $totals)
    {
        $id = intval($row['regionId']);
        $count = isset($totals[$id]) ? $totals[$id] : 0;

        return array(
            'code' => $row['code'],
            'name' => $row['name'],
            'path' => '/geo/region/' . $id . '/' . NameTool::strToAscii($row['name']),
            'count' => $count,
            'countText' => self::countText($count),
            'd' => $shape['d'],
            'cx' => $shape['cx'],
            'cy' => $shape['cy'],
            'label' => '',
            'showLabel' => false,
        );
    }

    private static function countText($count)
    {
        if ($count < 1) {
            return _t('franceMap_count_none');
        }

        return $count == 1 ? _t('franceMap_count_one') : sprintf(_t('franceMap_count_many'), $count);
    }

    /** Ordre alphabétique : c'est aussi l'ordre de la liste affichée à côté de la carte */
    private static function sorted($areas)
    {
        usort($areas, function ($a, $b) {
            return strcmp(NameTool::strToAscii($a['name']), NameTool::strToAscii($b['name']));
        });

        return $areas;
    }

    /**
     * Régions et départements français de l'annuaire, par code, et nombre de fiches validées par zone
     * (une région compte aussi les fiches de ses départements).
     */
    private static function rows()
    {
        static $rows = null;
        if ($rows !== null) {
            return $rows;
        }
        $rows = array();

        $db = Database::getInstance();
        $prefix = Config::get("DB_PREFIX");
        $list = $db->sqlGetAll(
            "SELECT r.regionId, r.code, r.name, r.parentRegionId
             FROM {$prefix}geo_regions r
             JOIN {$prefix}geo_countries c ON c.countryId = r.countryId
             WHERE c.code = 'FR' AND c.active = '1' AND r.active = '1'"
        );
        if (!$list) {
            return $rows;
        }

        $rows = array('region' => array(), 'department' => array(), 'total' => array());
        $parentOf = array();
        foreach ($list as $row) {
            $rows[empty($row['parentRegionId']) ? 'region' : 'department'][$row['code']] = $row;
            $parentOf[intval($row['regionId'])] = intval($row['parentRegionId']);
        }

        $counts = $db->sqlGetAll(
            "SELECT geoRegionId, COUNT(*) AS cnt
             FROM {$prefix}sites
             WHERE status = 'validated' AND geoRegionId IS NOT NULL AND " . Lang::listSql() . "
             GROUP BY geoRegionId"
        );
        foreach ($counts ? $counts : array() as $row) {
            $id = intval($row['geoRegionId']);
            if (!isset($parentOf[$id])) {
                continue;
            }
            $rows['total'][$id] = (isset($rows['total'][$id]) ? $rows['total'][$id] : 0) + intval($row['cnt']);
            if ($parentOf[$id]) {
                $parent = $parentOf[$id];
                $rows['total'][$parent] = (isset($rows['total'][$parent]) ? $rows['total'][$parent] : 0) + intval($row['cnt']);
            }
        }

        return $rows;
    }

    private static function load($file)
    {
        static $loaded = array();
        if (!array_key_exists($file, $loaded)) {
            $path = CODE_ROOT_DIR . self::DATA_DIR . $file;
            $json = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
            $loaded[$file] = is_array($json) ? $json : null;
        }

        return $loaded[$file];
    }
}
