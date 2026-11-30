<?php
/**
 * Super Arfooo - Migration: Geo-referencing tables
 * 
 * Creates geo_countries, geo_regions, geo_cities tables
 * and adds geoCountryId, geoRegionId, geoCityId to sites table.
 * 
 * Usage (historique) : php database/migrations/001_geo_tables.php
 */

// Load config
$configDir = dirname(dirname(__DIR__));
// Paramètres fournis par install/Migrator.php, sinon ceux de config/db.php
if (!isset($dbConfig) || !is_array($dbConfig)) {
    require $configDir . '/config/db.php';
}

$prefix = $dbConfig['DB_PREFIX'];

$mysqli = new mysqli(
    $dbConfig['DB_HOST'],
    $dbConfig['DB_USER'],
    $dbConfig['DB_PASS'],
    $dbConfig['DB_NAME']
);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error . "\n");
}

$mysqli->set_charset("utf8mb4");

echo "=== Super Arfooo - Geo Tables Migration ===\n\n";

// -------------------------------------------------------
// 1. Create geo_countries table
// -------------------------------------------------------
$sql = "CREATE TABLE IF NOT EXISTS `{$prefix}geo_countries` (
  `countryId` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `code` char(2) NOT NULL COMMENT 'ISO 3166-1 alpha-2',
  `name` varchar(100) NOT NULL,
  `nameLocal` varchar(100) DEFAULT NULL COMMENT 'Name in local language',
  `continent` varchar(50) DEFAULT NULL,
  `position` smallint(5) unsigned NOT NULL DEFAULT 0,
  `active` enum('0','1') NOT NULL DEFAULT '1',
  PRIMARY KEY (`countryId`),
  UNIQUE KEY `code` (`code`),
  KEY `active` (`active`),
  KEY `continent` (`continent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if ($mysqli->query($sql)) {
    echo "[OK] Table {$prefix}geo_countries created.\n";
} else {
    echo "[ERROR] geo_countries: " . $mysqli->error . "\n";
}

// -------------------------------------------------------
// 2. Create geo_regions table
// -------------------------------------------------------
$sql = "CREATE TABLE IF NOT EXISTS `{$prefix}geo_regions` (
  `regionId` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `countryId` mediumint(8) unsigned NOT NULL,
  `code` varchar(10) NOT NULL COMMENT 'Region/department code (e.g. 75, CA-ON)',
  `name` varchar(150) NOT NULL,
  `type` varchar(50) DEFAULT NULL COMMENT 'Type: region, department, state, province, etc.',
  `parentRegionId` mediumint(8) unsigned DEFAULT NULL COMMENT 'For sub-regions (e.g. department in region)',
  `position` smallint(5) unsigned NOT NULL DEFAULT 0,
  `active` enum('0','1') NOT NULL DEFAULT '1',
  PRIMARY KEY (`regionId`),
  KEY `countryId` (`countryId`),
  KEY `parentRegionId` (`parentRegionId`),
  KEY `code` (`code`),
  KEY `active` (`active`),
  CONSTRAINT `fk_region_country` FOREIGN KEY (`countryId`) 
    REFERENCES `{$prefix}geo_countries` (`countryId`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if ($mysqli->query($sql)) {
    echo "[OK] Table {$prefix}geo_regions created.\n";
} else {
    echo "[ERROR] geo_regions: " . $mysqli->error . "\n";
}

// -------------------------------------------------------
// 3. Create geo_cities table
// -------------------------------------------------------
$sql = "CREATE TABLE IF NOT EXISTS `{$prefix}geo_cities` (
  `cityId` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `regionId` mediumint(8) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `zipCode` varchar(20) DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `population` int(11) unsigned DEFAULT NULL,
  `active` enum('0','1') NOT NULL DEFAULT '1',
  PRIMARY KEY (`cityId`),
  KEY `regionId` (`regionId`),
  KEY `zipCode` (`zipCode`),
  KEY `name` (`name`),
  KEY `active` (`active`),
  KEY `population` (`population`),
  CONSTRAINT `fk_city_region` FOREIGN KEY (`regionId`) 
    REFERENCES `{$prefix}geo_regions` (`regionId`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if ($mysqli->query($sql)) {
    echo "[OK] Table {$prefix}geo_cities created.\n";
} else {
    echo "[ERROR] geo_cities: " . $mysqli->error . "\n";
}

// -------------------------------------------------------
// 4. Add geo FK columns to sites table
// -------------------------------------------------------
$sitesTable = "{$prefix}sites";

// Check if columns already exist
$result = $mysqli->query("SHOW COLUMNS FROM `{$sitesTable}` LIKE 'geoCountryId'");
if ($result->num_rows === 0) {
    $sql = "ALTER TABLE `{$sitesTable}` 
        ADD COLUMN `geoCountryId` mediumint(8) unsigned DEFAULT NULL AFTER `country`,
        ADD COLUMN `geoRegionId` mediumint(8) unsigned DEFAULT NULL AFTER `geoCountryId`,
        ADD COLUMN `geoCityId` mediumint(8) unsigned DEFAULT NULL AFTER `geoRegionId`,
        ADD KEY `geoCountryId` (`geoCountryId`),
        ADD KEY `geoRegionId` (`geoRegionId`),
        ADD KEY `geoCityId` (`geoCityId`)";
    
    if ($mysqli->query($sql)) {
        echo "[OK] Added geoCountryId, geoRegionId, geoCityId to {$sitesTable}.\n";
    } else {
        echo "[ERROR] ALTER sites: " . $mysqli->error . "\n";
    }
} else {
    echo "[SKIP] Geo columns already exist in {$sitesTable}.\n";
}

// -------------------------------------------------------
// 5. Seed initial countries data
// -------------------------------------------------------
$result = $mysqli->query("SELECT COUNT(*) as cnt FROM `{$prefix}geo_countries`");
$row = $result->fetch_assoc();

if ((int)$row['cnt'] === 0) {
    $countries = [
        // Europe
        ['FR', 'France', 'France', 'Europe', 1],
        ['BE', 'Belgium', 'Belgique', 'Europe', 2],
        ['CH', 'Switzerland', 'Suisse', 'Europe', 3],
        ['LU', 'Luxembourg', 'Luxembourg', 'Europe', 4],
        ['MC', 'Monaco', 'Monaco', 'Europe', 5],
        ['DE', 'Germany', 'Deutschland', 'Europe', 10],
        ['GB', 'United Kingdom', 'United Kingdom', 'Europe', 11],
        ['ES', 'Spain', 'España', 'Europe', 12],
        ['IT', 'Italy', 'Italia', 'Europe', 13],
        ['PT', 'Portugal', 'Portugal', 'Europe', 14],
        ['NL', 'Netherlands', 'Nederland', 'Europe', 15],
        ['AT', 'Austria', 'Österreich', 'Europe', 16],
        ['IE', 'Ireland', 'Ireland', 'Europe', 17],
        ['SE', 'Sweden', 'Sverige', 'Europe', 18],
        ['NO', 'Norway', 'Norge', 'Europe', 19],
        ['DK', 'Denmark', 'Danmark', 'Europe', 20],
        ['FI', 'Finland', 'Suomi', 'Europe', 21],
        ['PL', 'Poland', 'Polska', 'Europe', 22],
        ['CZ', 'Czech Republic', 'Česko', 'Europe', 23],
        ['RO', 'Romania', 'România', 'Europe', 24],
        ['GR', 'Greece', 'Ελλάδα', 'Europe', 25],
        // Americas
        ['US', 'United States', 'United States', 'America', 30],
        ['CA', 'Canada', 'Canada', 'America', 31],
        ['MX', 'Mexico', 'México', 'America', 32],
        ['BR', 'Brazil', 'Brasil', 'America', 33],
        ['AR', 'Argentina', 'Argentina', 'America', 34],
        ['CO', 'Colombia', 'Colombia', 'America', 35],
        // Africa
        ['MA', 'Morocco', 'المغرب / Maroc', 'Africa', 40],
        ['DZ', 'Algeria', 'الجزائر / Algérie', 'Africa', 41],
        ['TN', 'Tunisia', 'تونس / Tunisie', 'Africa', 42],
        ['SN', 'Senegal', 'Sénégal', 'Africa', 43],
        ['CI', 'Ivory Coast', 'Côte d\'Ivoire', 'Africa', 44],
        ['CM', 'Cameroon', 'Cameroun', 'Africa', 45],
        ['MG', 'Madagascar', 'Madagascar', 'Africa', 46],
        ['ZA', 'South Africa', 'South Africa', 'Africa', 47],
        // Asia & Oceania
        ['JP', 'Japan', '日本', 'Asia', 50],
        ['CN', 'China', '中国', 'Asia', 51],
        ['IN', 'India', 'India', 'Asia', 52],
        ['AU', 'Australia', 'Australia', 'Oceania', 60],
        ['NZ', 'New Zealand', 'New Zealand', 'Oceania', 61],
    ];

    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}geo_countries` 
        (`code`, `name`, `nameLocal`, `continent`, `position`) VALUES (?, ?, ?, ?, ?)");
    
    $count = 0;
    foreach ($countries as $c) {
        $stmt->bind_param("ssssi", $c[0], $c[1], $c[2], $c[3], $c[4]);
        if ($stmt->execute()) {
            $count++;
        }
    }
    $stmt->close();
    echo "[OK] Inserted {$count} countries.\n";
} else {
    echo "[SKIP] Countries already populated.\n";
}

// -------------------------------------------------------
// 6. Seed French regions and departments
// -------------------------------------------------------
$result = $mysqli->query("SELECT countryId FROM `{$prefix}geo_countries` WHERE code = 'FR'");
$fr = $result->fetch_assoc();

if ($fr) {
    $frId = (int)$fr['countryId'];
    
    $result = $mysqli->query("SELECT COUNT(*) as cnt FROM `{$prefix}geo_regions` WHERE countryId = {$frId}");
    $row = $result->fetch_assoc();
    
    if ((int)$row['cnt'] === 0) {
        // French regions (métropole + outre-mer)
        $regions = [
            ['ARA', 'Auvergne-Rhône-Alpes', 'region'],
            ['BFC', 'Bourgogne-Franche-Comté', 'region'],
            ['BRE', 'Bretagne', 'region'],
            ['CVL', 'Centre-Val de Loire', 'region'],
            ['COR', 'Corse', 'region'],
            ['GES', 'Grand Est', 'region'],
            ['HDF', 'Hauts-de-France', 'region'],
            ['IDF', 'Île-de-France', 'region'],
            ['NOR', 'Normandie', 'region'],
            ['NAQ', 'Nouvelle-Aquitaine', 'region'],
            ['OCC', 'Occitanie', 'region'],
            ['PDL', 'Pays de la Loire', 'region'],
            ['PAC', 'Provence-Alpes-Côte d\'Azur', 'region'],
            // DOM-TOM
            ['GUA', 'Guadeloupe', 'region'],
            ['MTQ', 'Martinique', 'region'],
            ['GUF', 'Guyane', 'region'],
            ['REU', 'La Réunion', 'region'],
            ['MAY', 'Mayotte', 'region'],
        ];

        $stmtRegion = $mysqli->prepare("INSERT INTO `{$prefix}geo_regions` 
            (`countryId`, `code`, `name`, `type`, `position`) VALUES (?, ?, ?, ?, ?)");
        
        $regionCount = 0;
        $pos = 1;
        $regionIds = [];
        foreach ($regions as $r) {
            $stmtRegion->bind_param("isssi", $frId, $r[0], $r[1], $r[2], $pos);
            if ($stmtRegion->execute()) {
                $regionIds[$r[0]] = $mysqli->insert_id;
                $regionCount++;
            }
            $pos++;
        }
        $stmtRegion->close();
        echo "[OK] Inserted {$regionCount} French regions.\n";

        // French departments (mapped to regions)
        $departments = [
            // Auvergne-Rhône-Alpes
            ['01', 'Ain', 'department', 'ARA'],
            ['03', 'Allier', 'department', 'ARA'],
            ['07', 'Ardèche', 'department', 'ARA'],
            ['15', 'Cantal', 'department', 'ARA'],
            ['26', 'Drôme', 'department', 'ARA'],
            ['38', 'Isère', 'department', 'ARA'],
            ['42', 'Loire', 'department', 'ARA'],
            ['43', 'Haute-Loire', 'department', 'ARA'],
            ['63', 'Puy-de-Dôme', 'department', 'ARA'],
            ['69', 'Rhône', 'department', 'ARA'],
            ['73', 'Savoie', 'department', 'ARA'],
            ['74', 'Haute-Savoie', 'department', 'ARA'],
            // Bourgogne-Franche-Comté
            ['21', 'Côte-d\'Or', 'department', 'BFC'],
            ['25', 'Doubs', 'department', 'BFC'],
            ['39', 'Jura', 'department', 'BFC'],
            ['58', 'Nièvre', 'department', 'BFC'],
            ['70', 'Haute-Saône', 'department', 'BFC'],
            ['71', 'Saône-et-Loire', 'department', 'BFC'],
            ['89', 'Yonne', 'department', 'BFC'],
            ['90', 'Territoire de Belfort', 'department', 'BFC'],
            // Bretagne
            ['22', 'Côtes-d\'Armor', 'department', 'BRE'],
            ['29', 'Finistère', 'department', 'BRE'],
            ['35', 'Ille-et-Vilaine', 'department', 'BRE'],
            ['56', 'Morbihan', 'department', 'BRE'],
            // Centre-Val de Loire
            ['18', 'Cher', 'department', 'CVL'],
            ['28', 'Eure-et-Loir', 'department', 'CVL'],
            ['36', 'Indre', 'department', 'CVL'],
            ['37', 'Indre-et-Loire', 'department', 'CVL'],
            ['41', 'Loir-et-Cher', 'department', 'CVL'],
            ['45', 'Loiret', 'department', 'CVL'],
            // Corse
            ['2A', 'Corse-du-Sud', 'department', 'COR'],
            ['2B', 'Haute-Corse', 'department', 'COR'],
            // Grand Est
            ['08', 'Ardennes', 'department', 'GES'],
            ['10', 'Aube', 'department', 'GES'],
            ['51', 'Marne', 'department', 'GES'],
            ['52', 'Haute-Marne', 'department', 'GES'],
            ['54', 'Meurthe-et-Moselle', 'department', 'GES'],
            ['55', 'Meuse', 'department', 'GES'],
            ['57', 'Moselle', 'department', 'GES'],
            ['67', 'Bas-Rhin', 'department', 'GES'],
            ['68', 'Haut-Rhin', 'department', 'GES'],
            ['88', 'Vosges', 'department', 'GES'],
            // Hauts-de-France
            ['02', 'Aisne', 'department', 'HDF'],
            ['59', 'Nord', 'department', 'HDF'],
            ['60', 'Oise', 'department', 'HDF'],
            ['62', 'Pas-de-Calais', 'department', 'HDF'],
            ['80', 'Somme', 'department', 'HDF'],
            // Île-de-France
            ['75', 'Paris', 'department', 'IDF'],
            ['77', 'Seine-et-Marne', 'department', 'IDF'],
            ['78', 'Yvelines', 'department', 'IDF'],
            ['91', 'Essonne', 'department', 'IDF'],
            ['92', 'Hauts-de-Seine', 'department', 'IDF'],
            ['93', 'Seine-Saint-Denis', 'department', 'IDF'],
            ['94', 'Val-de-Marne', 'department', 'IDF'],
            ['95', 'Val-d\'Oise', 'department', 'IDF'],
            // Normandie
            ['14', 'Calvados', 'department', 'NOR'],
            ['27', 'Eure', 'department', 'NOR'],
            ['50', 'Manche', 'department', 'NOR'],
            ['61', 'Orne', 'department', 'NOR'],
            ['76', 'Seine-Maritime', 'department', 'NOR'],
            // Nouvelle-Aquitaine
            ['16', 'Charente', 'department', 'NAQ'],
            ['17', 'Charente-Maritime', 'department', 'NAQ'],
            ['19', 'Corrèze', 'department', 'NAQ'],
            ['23', 'Creuse', 'department', 'NAQ'],
            ['24', 'Dordogne', 'department', 'NAQ'],
            ['33', 'Gironde', 'department', 'NAQ'],
            ['40', 'Landes', 'department', 'NAQ'],
            ['47', 'Lot-et-Garonne', 'department', 'NAQ'],
            ['64', 'Pyrénées-Atlantiques', 'department', 'NAQ'],
            ['79', 'Deux-Sèvres', 'department', 'NAQ'],
            ['86', 'Vienne', 'department', 'NAQ'],
            ['87', 'Haute-Vienne', 'department', 'NAQ'],
            // Occitanie
            ['09', 'Ariège', 'department', 'OCC'],
            ['11', 'Aude', 'department', 'OCC'],
            ['12', 'Aveyron', 'department', 'OCC'],
            ['30', 'Gard', 'department', 'OCC'],
            ['31', 'Haute-Garonne', 'department', 'OCC'],
            ['32', 'Gers', 'department', 'OCC'],
            ['34', 'Hérault', 'department', 'OCC'],
            ['46', 'Lot', 'department', 'OCC'],
            ['48', 'Lozère', 'department', 'OCC'],
            ['65', 'Hautes-Pyrénées', 'department', 'OCC'],
            ['66', 'Pyrénées-Orientales', 'department', 'OCC'],
            ['81', 'Tarn', 'department', 'OCC'],
            ['82', 'Tarn-et-Garonne', 'department', 'OCC'],
            // Pays de la Loire
            ['44', 'Loire-Atlantique', 'department', 'PDL'],
            ['49', 'Maine-et-Loire', 'department', 'PDL'],
            ['53', 'Mayenne', 'department', 'PDL'],
            ['72', 'Sarthe', 'department', 'PDL'],
            ['85', 'Vendée', 'department', 'PDL'],
            // Provence-Alpes-Côte d'Azur
            ['04', 'Alpes-de-Haute-Provence', 'department', 'PAC'],
            ['05', 'Hautes-Alpes', 'department', 'PAC'],
            ['06', 'Alpes-Maritimes', 'department', 'PAC'],
            ['13', 'Bouches-du-Rhône', 'department', 'PAC'],
            ['83', 'Var', 'department', 'PAC'],
            ['84', 'Vaucluse', 'department', 'PAC'],
            // DOM-TOM
            ['971', 'Guadeloupe', 'department', 'GUA'],
            ['972', 'Martinique', 'department', 'MTQ'],
            ['973', 'Guyane', 'department', 'GUF'],
            ['974', 'La Réunion', 'department', 'REU'],
            ['976', 'Mayotte', 'department', 'MAY'],
        ];

        $stmtDept = $mysqli->prepare("INSERT INTO `{$prefix}geo_regions` 
            (`countryId`, `code`, `name`, `type`, `parentRegionId`, `position`) VALUES (?, ?, ?, ?, ?, ?)");
        
        $deptCount = 0;
        $pos = 1;
        foreach ($departments as $d) {
            $parentId = isset($regionIds[$d[3]]) ? $regionIds[$d[3]] : null;
            $stmtDept->bind_param("isssii", $frId, $d[0], $d[1], $d[2], $parentId, $pos);
            if ($stmtDept->execute()) {
                $deptCount++;
            }
            $pos++;
        }
        $stmtDept->close();
        echo "[OK] Inserted {$deptCount} French departments.\n";
    } else {
        echo "[SKIP] French regions/departments already populated.\n";
    }
}

// -------------------------------------------------------
// 7. Add geoEnabled setting
// -------------------------------------------------------
$result = $mysqli->query("SELECT COUNT(*) as cnt FROM `{$prefix}settings` WHERE `key` = 'geoEnabled'");
$row = $result->fetch_assoc();

if ((int)$row['cnt'] === 0) {
    $mysqli->query("INSERT INTO `{$prefix}settings` (`key`, `value`) VALUES ('geoEnabled', '1')");
    echo "[OK] Added geoEnabled setting.\n";
} else {
    echo "[SKIP] geoEnabled setting already exists.\n";
}

echo "\n=== Migration completed! ===\n";

$mysqli->close();
