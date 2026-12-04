<?php
/**
 * Super Arfooo - Geo Controller
 * 
 * Handles geographic browsing, AJAX API for cascading selects,
 * and geo-filtered site listings.
 */

class GeoController extends AppController
{
    /**
     * Main geo index page — list all countries by continent
     */
    function indexAction()
    {
        if (!Config::get("geoEnabled")) {
            return $this->return404();
        }

        $countriesByContinent = $this->geoCountry->getCountriesByContinent(Lang::current());

        // Count sites per country
        $prefix = Config::get("DB_PREFIX");
        $sql = "SELECT geoCountryId, COUNT(*) as cnt 
                FROM {$prefix}sites 
                WHERE status = 'validated' AND geoCountryId IS NOT NULL AND " . Lang::listSql() . "
                GROUP BY geoCountryId";
        $counts = Database::getInstance()->sqlGetAll($sql);
        $countryCounts = [];
        if ($counts) {
            foreach ($counts as $row) {
                $countryCounts[$row['geoCountryId']] = $row['cnt'];
            }
        }

        $this->set("countriesByContinent", $countriesByContinent);
        $this->set("countryCounts", $countryCounts);
        $this->set("title", _t("geo_index_title"));
        $this->set("metaDescription", _t("geo_index_meta"));
        // Aucune fiche rattachée à un lieu : une liste de pays vides, hors de Google (et du plan du site)
        if (!SeoSitemap::hasGeoPages()) {
            $this->set("metaRobots", "noindex, follow");
        }
    }

    /**
     * Show regions/departments for a country
     */
    function countryAction($countryCode = null, $page = 1)
    {
        if (!Config::get("geoEnabled") || empty($countryCode)) {
            return $this->return404();
        }

        $country = $this->geoCountry->findByCode($countryCode);
        // Pays inconnu, ou que l'annuaire ne couvre pas (Configurations > Pays couverts)
        if (empty($country) || $country->active != '1') {
            return $this->return404();
        }

        $regions = $this->geoRegion->getRegionsByCountry($country->countryId);

        // Départements et nombre de fiches de chaque région : deux requêtes pour tout le pays, pas deux par région
        $regionIds = array();
        foreach ($regions as $region) {
            $regionIds[] = (int) $region->regionId;
        }
        $departments = $this->geoRegion->getSubRegionsOf($regionIds);
        $siteCounts = $this->geoRegion->countSitesInRegions($regionIds);
        $regionsData = [];
        foreach ($regions as $region) {
            $id = (int) $region->regionId;
            $regionsData[] = [
                'region' => $region,
                'departments' => isset($departments[$id]) ? $departments[$id] : array(),
                'siteCount' => isset($siteCounts[$id]) ? $siteCounts[$id] : 0
            ];
        }

        // Get sites directly in this country
        $page = max(1, intval($page));
        $perPage = Config::get("sitesPerPageInCategory") ?: 20;

        $c = new Criteria();
        $c->add("geoCountryId", $country->countryId);
        $c->add("status", "validated");
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        $c->addOrder("creationDate DESC");
        $totalSites = $this->site->getCount($c);
        $totalPages = ceil($totalSites / $perPage);

        $c->setLimit($perPage);
        $c->setOffset(($page - 1) * $perPage);
        $sites = $this->site->selectWithNewFlag($c);

        $this->set("country", $country);
        // Carte cliquable des régions : seulement pour la France
        $this->set("franceMap", strtoupper($country->code) === 'FR' ? FranceMap::regions() : null);
        $this->set("regionsData", $regionsData);
        $this->set("sites", $sites);
        $this->set("totalSites", $totalSites);
        // Titre et description dans la langue de l'annuaire, avec la bonne préposition : avant, « Sites web en
        // Belgium », « en Monaco », « en Canada » (nom anglais de la table et « en » pour tous les pays)
        $language = Lang::current() === "en" ? "en" : "fr";
        $where = GeoCountryModel::inPhrase($country->code, $this->geoCountry->localizedName($country, $language), $language);
        $this->set("title", sprintf(_t("geo_country_title_in"), $where));
        $this->set("metaDescription", sprintf(_t("geo_country_meta_in"), $where));
        // Pays sans aucune fiche (ni directement, ni dans ses régions) : la page reste ouverte, mais hors de Google,
        // comme une région vide ou une catégorie vide. Elle n'est pas non plus dans le plan du site (SeoSitemap).
        if ($totalSites == 0 && array_sum(array_column($regionsData, 'siteCount')) == 0) {
            $this->set("metaRobots", "noindex, follow");
        }
        $this->set("pageNavigation", [
            "baseLink" => "/geo/country/" . strtolower($country->code) . "/",
            "totalPages" => $totalPages,
            "currentPage" => $page,
            "title" => $country->name
        ]);
    }

    /**
     * Show sites in a region/department
     */
    function regionAction($regionId = null, $urlName = null, $page = 1)
    {
        if (!Config::get("geoEnabled") || empty($regionId)) {
            return $this->return404();
        }

        $region = $this->geoRegion->findByPk($regionId);
        if (empty($region)) {
            return $this->return404();
        }

        // Get parent region if this is a department
        $parentRegion = null;
        if ($region->parentRegionId) {
            $parentRegion = $this->geoRegion->findByPk($region->parentRegionId);
        }

        // Get country
        $country = $this->geoCountry->findByPk($region->countryId);
        if (empty($country) || $country->active != '1') {
            return $this->return404();
        }

        // Get sub-regions if this is a region (not a department)
        $subRegions = [];
        if (!$region->parentRegionId) {
            $subRegions = $this->geoRegion->getSubRegions($region->regionId);
        }

        // Get cities in this region
        $cities = $this->geoCity->getCitiesByRegion($region->regionId, 50);

        // Get sites
        $page = max(1, intval($page));
        $perPage = Config::get("sitesPerPageInCategory") ?: 20;

        $prefix = Config::get("DB_PREFIX");
        
        // Include sites from sub-regions
        $regionIds = [$region->regionId];
        if (!empty($subRegions)) {
            foreach ($subRegions as $sub) {
                $regionIds[] = $sub->regionId;
            }
        }

        $c = new Criteria();
        $c->add("geoRegionId", $regionIds, "IN");
        $c->add("status", "validated");
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        $c->addOrder("creationDate DESC");
        $totalSites = $this->site->getCount($c);
        $totalPages = ceil($totalSites / $perPage);

        $c->setLimit($perPage);
        $c->setOffset(($page - 1) * $perPage);
        $sites = $this->site->selectWithNewFlag($c);

        $urlSlug = NameTool::strToAscii($region->name);
        // /geo/region/12/nimporte-quoi affichait la même page : renvoi permanent vers l'adresse au bon nom
        $exactUrl = AppRouter::getRewrittedUrl("/geo/region/" . $region->regionId . "/" . $urlSlug . ($page > 1 ? "/" . $page : ""));
        if ((string) $urlName !== $urlSlug) {
            $this->redirect($exactUrl, 301);
        }
        $this->set("canonicalUrl", $this->siteOrigin() . $exactUrl);

        // Région française : carte cliquable de ses départements
        $isFrenchRegion = !$region->parentRegionId && $country && strtoupper($country->code) === 'FR';
        $this->set("franceMap", $isFrenchRegion ? FranceMap::departments($region->code) : null);
        // Zone sans aucune fiche : la page reste accessible, mais ne va pas dans Google (comme une catégorie vide)
        if ($totalSites == 0) {
            $this->set("metaRobots", "noindex, follow");
        }

        $this->set("country", $country);
        $this->set("region", $region);
        $this->set("parentRegion", $parentRegion);
        $this->set("subRegions", $subRegions);
        $this->set("cities", $cities);
        $this->set("sites", $sites);
        $this->set("totalSites", $totalSites);
        $this->set("title", $region->name . " - " . $country->name);
        $this->set("metaDescription", _t("geo_region_meta") . " " . $region->name . ", " . $country->name);
        $this->set("pageNavigation", [
            "baseLink" => "/geo/region/" . $region->regionId . "/" . $urlSlug . "/",
            "totalPages" => $totalPages,
            "currentPage" => $page,
            "title" => $region->name
        ]);
    }

    /**
     * Show sites in a city
     */
    function cityAction($cityId = null, $urlName = null, $page = 1)
    {
        if (!Config::get("geoEnabled") || empty($cityId)) {
            return $this->return404();
        }

        $city = $this->geoCity->findByPk($cityId);
        if (empty($city)) {
            return $this->return404();
        }

        $region = $this->geoRegion->findByPk($city->regionId);
        $country = $region ? $this->geoCountry->findByPk($region->countryId) : null;
        if (empty($country) || $country->active != '1') {
            return $this->return404();
        }

        // Parent region (if department)
        $parentRegion = null;
        if ($region->parentRegionId) {
            $parentRegion = $this->geoRegion->findByPk($region->parentRegionId);
        }

        // Get sites
        $page = max(1, intval($page));
        $perPage = Config::get("sitesPerPageInCategory") ?: 20;

        $c = new Criteria();
        $c->add("geoCityId", $city->cityId);
        $c->add("status", "validated");
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        $c->addOrder("creationDate DESC");
        $totalSites = $this->site->getCount($c);
        $totalPages = ceil($totalSites / $perPage);

        $c->setLimit($perPage);
        $c->setOffset(($page - 1) * $perPage);
        $sites = $this->site->selectWithNewFlag($c);

        $urlSlug = NameTool::strToAscii($city->name);
        $exactUrl = AppRouter::getRewrittedUrl("/geo/city/" . $city->cityId . "/" . $urlSlug . ($page > 1 ? "/" . $page : ""));
        // /geo/city/1/lyon affichait la ville n° 1 (Bourg-en-Bresse) : renvoi permanent vers le bon nom
        if ((string) $urlName !== $urlSlug) {
            $this->redirect($exactUrl, 301);
        }
        $this->set("canonicalUrl", $this->siteOrigin() . $exactUrl);

        if ($totalSites == 0) {
            $this->set("metaRobots", "noindex, follow");
        }

        $this->set("country", $country);
        $this->set("region", $region);
        $this->set("parentRegion", $parentRegion);
        $this->set("city", $city);
        $this->set("sites", $sites);
        $this->set("totalSites", $totalSites);
        $this->set("title", $city->name . " (" . $city->zipCode . ") - " . $region->name);
        $this->set("metaDescription", _t("geo_city_meta") . " " . $city->name . ", " . $region->name . ", " . $country->name);
        $this->set("pageNavigation", [
            "baseLink" => "/geo/city/" . $city->cityId . "/" . $urlSlug . "/",
            "totalPages" => $totalPages,
            "currentPage" => $page,
            "title" => $city->name
        ]);
    }

    // =============================================
    // AJAX API for cascading geo selects
    // =============================================

    /**
     * AJAX: Get regions for a country (JSON)
     */
    function apiRegionsAction()
    {
        $countryId = intval($_GET['countryId'] ?? 0);
        
        if (empty($countryId)) {
            $this->set("regions", []);
            $this->viewClass = "JsonView";
            return;
        }

        $regions = $this->geoRegion->getAllRegionsForCountry($countryId);
        
        $data = [];
        foreach ($regions as $r) {
            $data[] = [
                'id' => $r->regionId,
                'code' => $r->code,
                'name' => $r->name,
                'type' => $r->type,
                'parentRegionId' => $r->parentRegionId
            ];
        }

        $this->set("regions", $data);
        $this->viewClass = "JsonView";
    }

    /**
     * AJAX: Get cities for a region (JSON)
     */
    function apiCitiesAction()
    {
        $regionId = intval($_GET['regionId'] ?? 0);

        if (empty($regionId)) {
            $this->set("cities", []);
            $this->viewClass = "JsonView";
            return;
        }

        $cities = $this->geoCity->getCitiesByRegion($regionId, 500);

        $data = [];
        foreach ($cities as $c) {
            $data[] = [
                'id' => $c->cityId,
                'name' => $c->name,
                'zipCode' => $c->zipCode
            ];
        }

        $this->set("cities", $data);
        $this->viewClass = "JsonView";
    }

    /**
     * AJAX: Search cities by name (JSON, for autocomplete)
     */
    function apiSearchCitiesAction()
    {
        $query = $_GET['q'] ?? '';
        $countryId = intval($_GET['countryId'] ?? 0);

        if (empty($query) || strlen($query) < 2) {
            $this->set("cities", []);
            $this->viewClass = "JsonView";
            return;
        }

        $cities = $this->geoCity->searchByName($query, $countryId ?: null);

        $data = [];
        if ($cities) {
            foreach ($cities as $c) {
                $data[] = [
                    'id' => $c['cityId'],
                    'name' => $c['name'],
                    'zipCode' => $c['zipCode'],
                    'regionName' => $c['regionName'],
                    'regionCode' => $c['regionCode']
                ];
            }
        }

        $this->set("cities", $data);
        $this->viewClass = "JsonView";
    }
}
