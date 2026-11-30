<?php
/**
 * Migration 002 - Add regions/states/provinces for world countries
 * Belgium, Switzerland, Luxembourg, Germany, Spain, Italy, Netherlands,
 * Portugal, UK, Canada, USA, Morocco, Tunisia, Australia, Brazil, Mexico,
 * Argentina, Japan
 */

// Fournis par install/Migrator.php ; sinon, application Arfooo déjà chargée
if (!isset($db) || !isset($prefix)) {
    $prefix = Config::get('DB_PREFIX');
    $db = Database::getInstance();
}

// Helper: insert regions for a country identified by code
function insertRegions($db, $prefix, $countryCode, $regions, $type = 'region') {
    $row = $db->sqlGetRow("SELECT countryId FROM {$prefix}geo_countries WHERE code = '$countryCode'");
    if (empty($row)) {
        echo "Country $countryCode not found, skipping.\n";
        return 0;
    }
    $countryId = (int)$row['countryId'];
    $pos = 1;
    $inserted = 0;
    foreach ($regions as $code => $name) {
        // check not already present
        $exists = $db->sqlGet("SELECT COUNT(*) FROM {$prefix}geo_regions WHERE countryId = $countryId AND code = '" . addslashes($code) . "'");
        if ($exists > 0) { $pos++; continue; }
        $nameSafe = addslashes($name);
        $codeSafe = addslashes($code);
        $db->sqlQuery("INSERT INTO {$prefix}geo_regions (countryId, code, name, type, position, active) VALUES ($countryId, '$codeSafe', '$nameSafe', '$type', $pos, 1)");
        $pos++;
        $inserted++;
    }
    echo "  $countryCode: $inserted regions inserted\n";
    return $inserted;
}

echo "=== Migration 002: World Regions ===\n\n";

// =====================
// BELGIUM
// =====================
echo "Belgium (BE) - 3 régions...\n";
insertRegions($db, $prefix, 'BE', [
    'BRU' => 'Région de Bruxelles-Capitale',
    'WAL' => 'Région wallonne',
    'VLG' => 'Région flamande',
], 'region');

echo "Belgium (BE) - 10 provinces...\n";
$row = $db->sqlGetRow("SELECT regionId FROM {$prefix}geo_regions WHERE code = 'WAL' AND countryId = (SELECT countryId FROM {$prefix}geo_countries WHERE code = 'BE')");
$walId = $row ? (int)$row['regionId'] : null;
$row2 = $db->sqlGetRow("SELECT regionId FROM {$prefix}geo_regions WHERE code = 'VLG' AND countryId = (SELECT countryId FROM {$prefix}geo_countries WHERE code = 'BE')");
$vlgId = $row2 ? (int)$row2['regionId'] : null;
$row3 = $db->sqlGetRow("SELECT countryId FROM {$prefix}geo_countries WHERE code = 'BE'");
$beId = $row3 ? (int)$row3['countryId'] : null;
if ($beId) {
    $provinces = [
        ['code'=>'HAI','name'=>'Hainaut','parent'=>$walId],
        ['code'=>'LGE','name'=>'Liège','parent'=>$walId],
        ['code'=>'LUX','name'=>'Luxembourg (province)','parent'=>$walId],
        ['code'=>'NAM','name'=>'Namur','parent'=>$walId],
        ['code'=>'BRB','name'=>'Brabant wallon','parent'=>$walId],
        ['code'=>'ANT','name'=>'Anvers','parent'=>$vlgId],
        ['code'=>'EFV','name'=>'Flandre-Orientale','parent'=>$vlgId],
        ['code'=>'WFV','name'=>'Flandre-Occidentale','parent'=>$vlgId],
        ['code'=>'FBR','name'=>'Brabant flamand','parent'=>$vlgId],
        ['code'=>'LIM','name'=>'Limbourg','parent'=>$vlgId],
    ];
    foreach ($provinces as $i => $p) {
        $exists = $db->sqlGet("SELECT COUNT(*) FROM {$prefix}geo_regions WHERE countryId = $beId AND code = '" . addslashes($p['code']) . "'");
        if ($exists > 0) continue;
        $n = addslashes($p['name']); $c = addslashes($p['code']);
        $pid = $p['parent'] ? $p['parent'] : 'NULL';
        $db->sqlQuery("INSERT INTO {$prefix}geo_regions (countryId, code, name, type, parentRegionId, position, active) VALUES ($beId, '$c', '$n', 'department', $pid, " . ($i+1) . ", 1)");
    }
    echo "  BE provinces: inserted\n";
}

// =====================
// LUXEMBOURG
// =====================
echo "Luxembourg (LU)...\n";
insertRegions($db, $prefix, 'LU', [
    'D' => 'District de Diekirch',
    'G' => 'District de Grevenmacher',
    'L' => 'District de Luxembourg',
], 'region');

// =====================
// SWITZERLAND
// =====================
echo "Switzerland (CH) - 26 cantons...\n";
insertRegions($db, $prefix, 'CH', [
    'AG' => 'Argovie',
    'AI' => 'Appenzell Rhodes-Intérieures',
    'AR' => 'Appenzell Rhodes-Extérieures',
    'BE' => 'Berne',
    'BL' => 'Bâle-Campagne',
    'BS' => 'Bâle-Ville',
    'FR' => 'Fribourg',
    'GE' => 'Genève',
    'GL' => 'Glaris',
    'GR' => 'Grisons',
    'JU' => 'Jura',
    'LU' => 'Lucerne',
    'NE' => 'Neuchâtel',
    'NW' => 'Nidwald',
    'OW' => 'Obwald',
    'SG' => 'Saint-Gall',
    'SH' => 'Schaffhouse',
    'SO' => 'Soleure',
    'SZ' => 'Schwytz',
    'TG' => 'Thurgovie',
    'TI' => 'Tessin',
    'UR' => 'Uri',
    'VD' => 'Vaud',
    'VS' => 'Valais',
    'ZG' => 'Zoug',
    'ZH' => 'Zurich',
], 'region');

// =====================
// GERMANY
// =====================
echo "Germany (DE) - 16 Länder...\n";
insertRegions($db, $prefix, 'DE', [
    'BB' => 'Brandebourg',
    'BE' => 'Berlin',
    'BW' => 'Bade-Wurtemberg',
    'BY' => 'Bavière',
    'HB' => 'Brême',
    'HE' => 'Hesse',
    'HH' => 'Hambourg',
    'MV' => 'Mecklembourg-Poméranie-Occidentale',
    'NI' => 'Basse-Saxe',
    'NW' => 'Rhénanie-du-Nord-Westphalie',
    'RP' => 'Rhénanie-Palatinat',
    'SH' => 'Schleswig-Holstein',
    'SL' => 'Sarre',
    'SN' => 'Saxe',
    'ST' => 'Saxe-Anhalt',
    'TH' => 'Thuringe',
], 'region');

// =====================
// SPAIN
// =====================
echo "Spain (ES) - 17 communautés autonomes...\n";
insertRegions($db, $prefix, 'ES', [
    'AN' => 'Andalousie',
    'AR' => 'Aragon',
    'AS' => 'Asturies',
    'IB' => 'Îles Baléares',
    'CN' => 'Îles Canaries',
    'CB' => 'Cantabrie',
    'CL' => 'Castille-et-León',
    'CM' => 'Castille-La Manche',
    'CT' => 'Catalogne',
    'EX' => 'Estrémadure',
    'GA' => 'Galice',
    'LO' => 'La Rioja',
    'MD' => 'Communauté de Madrid',
    'MU' => 'Murcie',
    'NC' => 'Navarre',
    'PV' => 'Pays basque',
    'VC' => 'Communauté valencienne',
], 'region');

// =====================
// ITALY
// =====================
echo "Italy (IT) - 20 régions...\n";
insertRegions($db, $prefix, 'IT', [
    'ABR' => 'Abruzzes',
    'BAS' => 'Basilicate',
    'CAL' => 'Calabre',
    'CAM' => 'Campanie',
    'EMR' => 'Émilie-Romagne',
    'FVG' => 'Frioul-Vénétie Julienne',
    'LAZ' => 'Latium',
    'LIG' => 'Ligurie',
    'LOM' => 'Lombardie',
    'MAR' => 'Marches',
    'MOL' => 'Molise',
    'PIE' => 'Piémont',
    'PUG' => 'Pouilles',
    'SAR' => 'Sardaigne',
    'SIC' => 'Sicile',
    'TOS' => 'Toscane',
    'TAA' => 'Trentin-Haut-Adige',
    'UMB' => 'Ombrie',
    'VDA' => 'Vallée d\'Aoste',
    'VEN' => 'Vénétie',
], 'region');

// =====================
// NETHERLANDS
// =====================
echo "Netherlands (NL) - 12 provinces...\n";
insertRegions($db, $prefix, 'NL', [
    'DR' => 'Drenthe',
    'FL' => 'Flevoland',
    'FR' => 'Frise',
    'GD' => 'Gueldre',
    'GR' => 'Groningue',
    'LB' => 'Limbourg',
    'NB' => 'Brabant-Septentrional',
    'NH' => 'Hollande-Septentrionale',
    'OV' => 'Overijssel',
    'UT' => 'Utrecht',
    'ZH' => 'Hollande-Méridionale',
    'ZL' => 'Zélande',
], 'region');

// =====================
// PORTUGAL
// =====================
echo "Portugal (PT) - régions...\n";
insertRegions($db, $prefix, 'PT', [
    'AML' => 'Aire métropolitaine de Lisbonne',
    'ALG' => 'Algarve',
    'ALE' => 'Alentejo',
    'CEN' => 'Centre',
    'NOE' => 'Nord',
    'AZO' => 'Açores',
    'MAD' => 'Madère',
], 'region');

// =====================
// UNITED KINGDOM
// =====================
echo "United Kingdom (GB) - 4 nations...\n";
insertRegions($db, $prefix, 'GB', [
    'ENG' => 'Angleterre',
    'SCT' => 'Écosse',
    'WLS' => 'Pays de Galles',
    'NIR' => 'Irlande du Nord',
], 'region');

// =====================
// CANADA
// =====================
echo "Canada (CA) - 13 provinces/territoires...\n";
insertRegions($db, $prefix, 'CA', [
    'AB' => 'Alberta',
    'BC' => 'Colombie-Britannique',
    'MB' => 'Manitoba',
    'NB' => 'Nouveau-Brunswick',
    'NL' => 'Terre-Neuve-et-Labrador',
    'NS' => 'Nouvelle-Écosse',
    'NT' => 'Territoires du Nord-Ouest',
    'NU' => 'Nunavut',
    'ON' => 'Ontario',
    'PE' => 'Île-du-Prince-Édouard',
    'QC' => 'Québec',
    'SK' => 'Saskatchewan',
    'YT' => 'Yukon',
], 'region');

// =====================
// UNITED STATES
// =====================
echo "United States (US) - 50 états...\n";
insertRegions($db, $prefix, 'US', [
    'AL' => 'Alabama',
    'AK' => 'Alaska',
    'AZ' => 'Arizona',
    'AR' => 'Arkansas',
    'CA' => 'Californie',
    'CO' => 'Colorado',
    'CT' => 'Connecticut',
    'DE' => 'Delaware',
    'FL' => 'Floride',
    'GA' => 'Géorgie',
    'HI' => 'Hawaï',
    'ID' => 'Idaho',
    'IL' => 'Illinois',
    'IN' => 'Indiana',
    'IA' => 'Iowa',
    'KS' => 'Kansas',
    'KY' => 'Kentucky',
    'LA' => 'Louisiane',
    'ME' => 'Maine',
    'MD' => 'Maryland',
    'MA' => 'Massachusetts',
    'MI' => 'Michigan',
    'MN' => 'Minnesota',
    'MS' => 'Mississippi',
    'MO' => 'Missouri',
    'MT' => 'Montana',
    'NE' => 'Nebraska',
    'NV' => 'Nevada',
    'NH' => 'New Hampshire',
    'NJ' => 'New Jersey',
    'NM' => 'Nouveau-Mexique',
    'NY' => 'New York',
    'NC' => 'Caroline du Nord',
    'ND' => 'Dakota du Nord',
    'OH' => 'Ohio',
    'OK' => 'Oklahoma',
    'OR' => 'Oregon',
    'PA' => 'Pennsylvanie',
    'RI' => 'Rhode Island',
    'SC' => 'Caroline du Sud',
    'SD' => 'Dakota du Sud',
    'TN' => 'Tennessee',
    'TX' => 'Texas',
    'UT' => 'Utah',
    'VT' => 'Vermont',
    'VA' => 'Virginie',
    'WA' => 'Washington',
    'WV' => 'Virginie-Occidentale',
    'WI' => 'Wisconsin',
    'WY' => 'Wyoming',
    'DC' => 'District de Columbia',
], 'region');

// =====================
// MEXICO
// =====================
echo "Mexico (MX) - 32 états...\n";
insertRegions($db, $prefix, 'MX', [
    'AGU' => 'Aguascalientes',
    'BCN' => 'Basse-Californie',
    'BCS' => 'Basse-Californie du Sud',
    'CAM' => 'Campeche',
    'CHP' => 'Chiapas',
    'CHH' => 'Chihuahua',
    'COA' => 'Coahuila',
    'COL' => 'Colima',
    'CMX' => 'Mexico (ville)',
    'DUR' => 'Durango',
    'GUA' => 'Guanajuato',
    'GRO' => 'Guerrero',
    'HID' => 'Hidalgo',
    'JAL' => 'Jalisco',
    'MEX' => 'État de Mexico',
    'MIC' => 'Michoacán',
    'MOR' => 'Morelos',
    'NAY' => 'Nayarit',
    'NLE' => 'Nuevo León',
    'OAX' => 'Oaxaca',
    'PUE' => 'Puebla',
    'QUE' => 'Querétaro',
    'ROO' => 'Quintana Roo',
    'SLP' => 'San Luis Potosí',
    'SIN' => 'Sinaloa',
    'SON' => 'Sonora',
    'TAB' => 'Tabasco',
    'TAM' => 'Tamaulipas',
    'TLA' => 'Tlaxcala',
    'VER' => 'Veracruz',
    'YUC' => 'Yucatán',
    'ZAC' => 'Zacatecas',
], 'region');

// =====================
// BRAZIL
// =====================
echo "Brazil (BR) - 27 états...\n";
insertRegions($db, $prefix, 'BR', [
    'AC' => 'Acre',
    'AL' => 'Alagoas',
    'AP' => 'Amapá',
    'AM' => 'Amazonas',
    'BA' => 'Bahia',
    'CE' => 'Ceará',
    'DF' => 'District Fédéral',
    'ES' => 'Espírito Santo',
    'GO' => 'Goiás',
    'MA' => 'Maranhão',
    'MT' => 'Mato Grosso',
    'MS' => 'Mato Grosso do Sul',
    'MG' => 'Minas Gerais',
    'PA' => 'Pará',
    'PB' => 'Paraíba',
    'PR' => 'Paraná',
    'PE' => 'Pernambuco',
    'PI' => 'Piauí',
    'RJ' => 'Rio de Janeiro',
    'RN' => 'Rio Grande do Norte',
    'RS' => 'Rio Grande do Sul',
    'RO' => 'Rondônia',
    'RR' => 'Roraima',
    'SC' => 'Santa Catarina',
    'SP' => 'São Paulo',
    'SE' => 'Sergipe',
    'TO' => 'Tocantins',
], 'region');

// =====================
// ARGENTINA
// =====================
echo "Argentina (AR) - 24 provinces...\n";
insertRegions($db, $prefix, 'AR', [
    'BA'  => 'Buenos Aires',
    'CAB' => 'Buenos Aires (ville)',
    'CAT' => 'Catamarca',
    'CHA' => 'Chaco',
    'CHU' => 'Chubut',
    'COR' => 'Córdoba',
    'CRR' => 'Corrientes',
    'ENT' => 'Entre Ríos',
    'FOR' => 'Formosa',
    'JUJ' => 'Jujuy',
    'LPA' => 'La Pampa',
    'LRI' => 'La Rioja',
    'MEN' => 'Mendoza',
    'MIS' => 'Misiones',
    'NEU' => 'Neuquén',
    'RNE' => 'Río Negro',
    'SAL' => 'Salta',
    'SJU' => 'San Juan',
    'SLU' => 'San Luis',
    'SCR' => 'Santa Cruz',
    'SFE' => 'Santa Fe',
    'SEI' => 'Santiago del Estero',
    'TDF' => 'Terre de Feu',
    'TUC' => 'Tucumán',
], 'region');

// =====================
// AUSTRALIA
// =====================
echo "Australia (AU) - 8 états/territoires...\n";
insertRegions($db, $prefix, 'AU', [
    'ACT' => 'Territoire de la capitale australienne',
    'NSW' => 'Nouvelle-Galles du Sud',
    'NT'  => 'Territoire du Nord',
    'QLD' => 'Queensland',
    'SA'  => 'Australie-Méridionale',
    'TAS' => 'Tasmanie',
    'VIC' => 'Victoria',
    'WA'  => 'Australie-Occidentale',
], 'region');

// =====================
// MOROCCO
// =====================
echo "Morocco (MA) - 12 régions...\n";
insertRegions($db, $prefix, 'MA', [
    'TAN' => 'Tanger-Tétouan-Al Hoceïma',
    'ORI' => 'Oriental',
    'FES' => 'Fès-Meknès',
    'RBK' => 'Rabat-Salé-Kénitra',
    'BEK' => 'Béni Mellal-Khénifra',
    'CAS' => 'Casablanca-Settat',
    'MAR' => 'Marrakech-Safi',
    'DOU' => 'Drâa-Tafilalet',
    'SOU' => 'Souss-Massa',
    'GUI' => 'Guelmim-Oued Noun',
    'LAA' => 'Laâyoune-Sakia El Hamra',
    'DAK' => 'Dakhla-Oued Ed-Dahab',
], 'region');

// =====================
// TUNISIA
// =====================
echo "Tunisia (TN) - 24 gouvernorats...\n";
insertRegions($db, $prefix, 'TN', [
    'TUN' => 'Tunis',
    'ARI' => 'Ariana',
    'BEN' => 'Ben Arous',
    'MAN' => 'La Manouba',
    'NAB' => 'Nabeul',
    'ZAG' => 'Zaghouan',
    'BIZ' => 'Bizerte',
    'BEJ' => 'Béja',
    'JEN' => 'Jendouba',
    'KEF' => 'Le Kef',
    'SIL' => 'Siliana',
    'KAI' => 'Kairouan',
    'KAS' => 'Kasserine',
    'SID' => 'Sidi Bouzid',
    'SOU' => 'Sousse',
    'MON' => 'Monastir',
    'MAH' => 'Mahdia',
    'SFA' => 'Sfax',
    'GAF' => 'Gafsa',
    'TOZ' => 'Tozeur',
    'KEB' => 'Kébili',
    'GAB' => 'Gabès',
    'MEA' => 'Médenine',
    'TAT' => 'Tataouine',
], 'region');

// =====================
// ALGERIA
// =====================
echo "Algeria (DZ) - grandes wilayas...\n";
insertRegions($db, $prefix, 'DZ', [
    'ALG' => 'Alger',
    'ORA' => 'Oran',
    'ANN' => 'Annaba',
    'CON' => 'Constantine',
    'BLI' => 'Blida',
    'SET' => 'Sétif',
    'BJA' => 'Béjaïa',
    'TLM' => 'Tlemcen',
    'SBA' => 'Sidi Bel Abbès',
    'MSI' => 'Mostaganem',
    'TIA' => 'Tiaret',
    'MED' => 'Médéa',
    'TEB' => 'Tébessa',
    'BSK' => 'Biskra',
    'OUT' => 'Ouargla',
    'ADR' => 'Adrar',
    'TIM' => 'Tamanrasset',
], 'region');

// =====================
// SENEGAL
// =====================
echo "Senegal (SN) - 14 régions...\n";
insertRegions($db, $prefix, 'SN', [
    'DA'  => 'Dakar',
    'DI'  => 'Diourbel',
    'FAT' => 'Fatick',
    'KAF' => 'Kaffrine',
    'KAO' => 'Kaolack',
    'KED' => 'Kédougou',
    'KOL' => 'Kolda',
    'LOG' => 'Louga',
    'MAT' => 'Matam',
    'SAI' => 'Saint-Louis',
    'SEA' => 'Sédhiou',
    'TAM' => 'Tambacounda',
    'THI' => 'Thiès',
    'ZIG' => 'Ziguinchor',
], 'region');

// =====================
// IVORY COAST
// =====================
echo "Ivory Coast (CI) - 14 districts...\n";
insertRegions($db, $prefix, 'CI', [
    'ABJ' => 'Abidjan',
    'BAP' => 'Bas-Sassandra',
    'CME' => 'Comoé',
    'DNG' => 'Denguélé',
    'GBK' => 'Gôh-Djiboua',
    'LCD' => 'Lacs',
    'LAG' => 'Lagunes',
    'MNC' => 'Montagnes',
    'MAG' => 'Marahoué',
    'SAS' => 'Sassandra-Marahoué',
    'SAV' => 'Savanes',
    'VBM' => 'Vallée du Bandama',
    'WOR' => 'Woroba',
    'YAM' => 'Yamoussoukro District',
], 'region');

// =====================
// JAPAN
// =====================
echo "Japan (JP) - 8 régions...\n";
insertRegions($db, $prefix, 'JP', [
    'HOK' => 'Hokkaido',
    'TOH' => 'Tohoku',
    'KAN' => 'Kanto',
    'CHB' => 'Chubu',
    'KIN' => 'Kinki (Kansai)',
    'CHG' => 'Chugoku',
    'SHI' => 'Shikoku',
    'KYU' => 'Kyushu',
], 'region');

// =====================
// CHINA
// =====================
echo "China (CN) - provinces principales...\n";
insertRegions($db, $prefix, 'CN', [
    'BEI' => 'Pékin',
    'SHA' => 'Shanghai',
    'GUA' => 'Guangdong',
    'ZHE' => 'Zhejiang',
    'JIA' => 'Jiangsu',
    'SHD' => 'Shandong',
    'HEB' => 'Hebei',
    'HEN' => 'Henan',
    'HUB' => 'Hubei',
    'HUN' => 'Hunan',
    'SIC' => 'Sichuan',
    'CHO' => 'Chongqing',
    'SHX' => 'Shaanxi',
    'FUJ' => 'Fujian',
    'ANH' => 'Anhui',
    'LIA' => 'Liaoning',
    'YUN' => 'Yunnan',
    'GUX' => 'Guangxi',
    'XIZ' => 'Tibet',
    'XIN' => 'Xinjiang',
    'TIA' => 'Tianjin',
], 'region');

// =====================
// SOUTH AFRICA
// =====================
echo "South Africa (ZA) - 9 provinces...\n";
insertRegions($db, $prefix, 'ZA', [
    'EC'  => 'Cap-Oriental',
    'FS'  => 'État Libre',
    'GP'  => 'Gauteng',
    'KZN' => 'KwaZulu-Natal',
    'LP'  => 'Limpopo',
    'MP'  => 'Mpumalanga',
    'NC'  => 'Cap-du-Nord',
    'NW'  => 'Nord-Ouest',
    'WC'  => 'Cap-Occidental',
], 'region');

// =====================
// INDIA
// =====================
echo "India (IN) - 28 états + UT...\n";
insertRegions($db, $prefix, 'IN', [
    'AP'  => 'Andhra Pradesh',
    'AR'  => 'Arunachal Pradesh',
    'AS'  => 'Assam',
    'BR'  => 'Bihar',
    'CG'  => 'Chhattisgarh',
    'GA'  => 'Goa',
    'GJ'  => 'Gujarat',
    'HR'  => 'Haryana',
    'HP'  => 'Himachal Pradesh',
    'JH'  => 'Jharkhand',
    'KA'  => 'Karnataka',
    'KL'  => 'Kerala',
    'MP'  => 'Madhya Pradesh',
    'MH'  => 'Maharashtra',
    'MN'  => 'Manipur',
    'ML'  => 'Meghalaya',
    'MZ'  => 'Mizoram',
    'NL'  => 'Nagaland',
    'OD'  => 'Odisha',
    'PB'  => 'Pendjab',
    'RJ'  => 'Rajasthan',
    'SK'  => 'Sikkim',
    'TN'  => 'Tamil Nadu',
    'TS'  => 'Telangana',
    'TR'  => 'Tripura',
    'UP'  => 'Uttar Pradesh',
    'UK'  => 'Uttarakhand',
    'WB'  => 'Bengale-Occidental',
    'DL'  => 'Delhi',
], 'region');

// =====================
// EGYPT  
// =====================
echo "Egypt (EG) - 27 gouvernorats...\n";
insertRegions($db, $prefix, 'EG', [
    'CAI' => 'Le Caire',
    'ALX' => 'Alexandrie',
    'GIZ' => 'Gizeh',
    'QAL' => 'Qalyubiyya',
    'MNF' => 'Menoufiya',
    'GHR' => 'Gharbiya',
    'KFR' => 'Kafr el-Cheikh',
    'DKH' => 'Dakahlia',
    'DAQ' => 'Damiette',
    'POR' => 'Port-Saïd',
    'ISM' => 'Ismaïlia',
    'SUE' => 'Suez',
    'SHR' => 'Charqiya',
    'BHR' => 'Beheira',
    'ALM' => 'Alexandria désert',
    'MAT' => 'Matruh',
    'ALW' => 'Nouvelle Vallée',
    'ASY' => 'Assiout',
    'MNY' => 'Minya',
    'FAY' => 'Fayoum',
    'BNS' => 'Beni Suef',
    'SOH' => 'Sohag',
    'QNA' => 'Qéna',
    'LXR' => 'Louxor',
    'ASW' => 'Assouan',
    'RSH' => 'Mer Rouge',
    'NKH' => 'Sinaï du Nord',
], 'region');

echo "\n=== Migration 002 terminée ===\n";
