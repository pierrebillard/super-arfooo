<?php
/**
 * Super Arfooo - Geo Region Model
 */

class GeoRegionModel extends Model
{
    protected $primaryKey = "regionId";
    protected $dbTable = "geo_regions";

    /**
     * Get regions for a country (top-level only: parentRegionId IS NULL)
     */
    function getRegionsByCountry($countryId)
    {
        $c = new Criteria();
        $c->add("countryId", $countryId);
        $c->add("parentRegionId IS NULL");
        $c->add("active", "1");
        $c->addOrder("position ASC, name ASC");
        return $this->findAll($c, "*", true);
    }

    /**
     * Get departments/sub-regions for a parent region
     */
    function getSubRegions($parentRegionId)
    {
        $c = new Criteria();
        $c->add("parentRegionId", $parentRegionId);
        $c->add("active", "1");
        $c->addOrder("code ASC, name ASC");
        return $this->findAll($c, "*", true);
    }

    /**
     * Get all regions + departments for a country (flat list for forms)
     */
    function getAllRegionsForCountry($countryId)
    {
        $c = new Criteria();
        $c->add("countryId", $countryId);
        $c->add("active", "1");
        $c->addOrder("type ASC, position ASC, name ASC");
        return $this->findAll($c, "*", true);
    }

    /**
     * Get departments only for a country
     */
    function getDepartmentsByCountry($countryId)
    {
        $c = new Criteria();
        $c->add("countryId", $countryId);
        $c->add("type", "department");
        $c->add("active", "1");
        $c->addOrder("code ASC, name ASC");
        return $this->findAll($c, "*", true);
    }

    /**
     * Find region by code within a country
     */
    function findByCode($code, $countryId = null)
    {
        $c = new Criteria();
        $c->add("code", $code);
        if ($countryId) {
            $c->add("countryId", $countryId);
        }
        return $this->find($c);
    }

    /**
     * Count validated sites in a region (including sub-regions/departments)
     */
    function countSitesInRegion($regionId)
    {
        $prefix = Config::get("DB_PREFIX");
        $sql = "SELECT COUNT(*) FROM {$prefix}sites s 
                WHERE s.status = 'validated' AND " . Lang::listSql('s.language') . "
                AND (s.geoRegionId = " . intval($regionId) . " 
                     OR s.geoRegionId IN (
                        SELECT r.regionId FROM {$prefix}geo_regions r 
                        WHERE r.parentRegionId = " . intval($regionId) . "
                     ))";
        return $this->db->sqlGet($sql);
    }

    /**
     * Sous-régions actives de plusieurs régions, rangées par région parente : une requête pour toute la page
     * d'un pays, au lieu d'une par région (la France en a 18)
     * @return array regionId de la région parente => liste de sous-régions
     */
    function getSubRegionsOf(array $parentRegionIds)
    {
        $ids = array_values(array_filter(array_map('intval', $parentRegionIds)));
        if (!$ids) {
            return array();
        }
        $c = new Criteria();
        $c->addRaw("parentRegionId IN (" . implode(", ", $ids) . ")");
        $c->add("active", "1");
        $c->addOrder("code ASC, name ASC");
        $out = array();
        foreach ($this->findAll($c, "*", true) as $region) {
            $out[(int) $region->parentRegionId][] = $region;
        }
        return $out;
    }

    /**
     * Nombre de fiches publiées de plusieurs régions, sous-régions comprises, en une requête
     * (même compte que countSitesInRegion pour chacune)
     * @return array regionId => nombre
     */
    function countSitesInRegions(array $regionIds)
    {
        $ids = array_values(array_filter(array_map('intval', $regionIds)));
        if (!$ids) {
            return array();
        }
        $prefix = Config::get("DB_PREFIX");
        $list = implode(", ", $ids);
        $sql = "SELECT IF(s.geoRegionId IN ($list), s.geoRegionId, r.parentRegionId) AS topRegionId, COUNT(*) AS sitesCount
                FROM {$prefix}sites s
                LEFT JOIN {$prefix}geo_regions r ON r.regionId = s.geoRegionId
                WHERE s.status = 'validated' AND " . Lang::listSql('s.language') . " AND (s.geoRegionId IN ($list) OR r.parentRegionId IN ($list))
                GROUP BY topRegionId";
        $out = array_fill_keys($ids, 0);
        foreach ($this->db->sqlGetAll($sql) as $row) {
            $out[(int) $row['topRegionId']] = (int) $row['sitesCount'];
        }
        return $out;
    }
}

class GeoRegionRecord extends ModelRecord
{
}
