<?php
/**
 * Super Arfooo - Geo City Model
 */

class GeoCityModel extends Model
{
    protected $primaryKey = "cityId";
    protected $dbTable = "geo_cities";

    /**
     * Get cities in a region
     */
    function getCitiesByRegion($regionId, $limit = null)
    {
        $c = new Criteria();
        $c->add("regionId", $regionId);
        $c->add("active", "1");
        $c->addOrder("name ASC");
        if ($limit) {
            $c->setLimit($limit);
        }
        return $this->findAll($c, "*", true);
    }

    /**
     * Search cities by name (autocomplete)
     */
    function searchByName($query, $countryId = null, $limit = 20)
    {
        $prefix = Config::get("DB_PREFIX");
        // Requête préparée (l'ancien code appelait escapeString(), qui n'existait pas : erreur à chaque appel).
        // % et _ tapés par le visiteur sont pris au pied de la lettre.
        $like = addcslashes((string) $query, "%_\\") . "%";

        $sql = "SELECT c.*, r.name as regionName, r.code as regionCode
                FROM {$prefix}geo_cities c
                INNER JOIN {$prefix}geo_regions r ON r.regionId = c.regionId
                WHERE c.active = '1' AND c.name LIKE ?";
        
        if ($countryId) {
            $sql .= " AND r.countryId = " . intval($countryId);
        }
        
        $sql .= " ORDER BY c.population DESC, c.name ASC LIMIT " . intval($limit);

        return $this->db->sqlGetAll($sql, "", "", "", array($like));
    }

    /**
     * Find city by name and zip code
     */
    function findByNameAndZip($name, $zipCode)
    {
        $c = new Criteria();
        $c->add("name", $name);
        $c->add("zipCode", $zipCode);
        return $this->find($c);
    }

    /**
     * Count validated sites in a city
     */
    function countSitesInCity($cityId)
    {
        $prefix = Config::get("DB_PREFIX");
        $sql = "SELECT COUNT(*) FROM {$prefix}sites 
                WHERE status = 'validated' AND " . Lang::listSql() . " AND geoCityId = " . intval($cityId);
        return $this->db->sqlGet($sql);
    }
}

class GeoCityRecord extends ModelRecord
{
}
