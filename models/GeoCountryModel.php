<?php
/**
 * Super Arfooo - Geo Models
 * 
 * Models for geographic referencing: countries, regions, cities
 */

class GeoCountryModel extends Model
{
    protected $primaryKey = "countryId";
    protected $dbTable = "geo_countries";

    /**
     * Get all active countries, ordered by position then name
     */
    function getActiveCountries()
    {
        $c = new Criteria();
        $c->add("active", "1");
        $c->addOrder("position ASC, name ASC");
        return $this->findAll($c, "*", true);
    }

    /**
     * Static country name translations by language code.
     * Fallback used when PHP intl extension is unavailable.
     */
    private static $countryNames = [
        'fr' => [
            'FR' => 'France',        'BE' => 'Belgique',        'CH' => 'Suisse',
            'LU' => 'Luxembourg',    'MC' => 'Monaco',          'DE' => 'Allemagne',
            'GB' => 'Royaume-Uni',   'ES' => 'Espagne',         'IT' => 'Italie',
            'PT' => 'Portugal',      'NL' => 'Pays-Bas',        'AT' => 'Autriche',
            'IE' => 'Irlande',       'SE' => 'Suède',           'NO' => 'Norvège',
            'DK' => 'Danemark',      'FI' => 'Finlande',        'PL' => 'Pologne',
            'CZ' => 'République tchèque', 'RO' => 'Roumanie',   'GR' => 'Grèce',
            'US' => 'États-Unis',    'CA' => 'Canada',          'MX' => 'Mexique',
            'BR' => 'Brésil',        'AR' => 'Argentine',       'CO' => 'Colombie',
            'MA' => 'Maroc',         'DZ' => 'Algérie',         'TN' => 'Tunisie',
            'SN' => 'Sénégal',       'CI' => "Côte d'Ivoire",   'CM' => 'Cameroun',
            'MG' => 'Madagascar',    'ZA' => 'Afrique du Sud',  'JP' => 'Japon',
            'CN' => 'Chine',         'IN' => 'Inde',            'AU' => 'Australie',
            'NZ' => 'Nouvelle-Zélande',
        ],
    ];

    /**
     * Get active countries with names translated to the given language.
     * Uses a static map first, then falls back to PHP intl if available.
     */
    function getActiveCountriesLocalized($language = 'en')
    {
        return $this->localized($this->getActiveCountries(), $language);
    }

    /** Tous les pays livrés, couverts ou non (écran Configurations > Pays couverts), noms traduits */
    function getAllCountriesLocalized($language = 'en')
    {
        $c = new Criteria();
        $c->addOrder("position ASC, name ASC");
        return $this->localized($this->findAll($c, "*", true), $language);
    }

    private function localized($countries, $language)
    {
        if ($language === 'en') {
            return $countries;
        }

        $map = self::$countryNames[$language] ?? null;

        foreach ($countries as $country) {
            $code = strtoupper($country->code);
            if ($map && isset($map[$code])) {
                $country->name = $map[$code];
            } elseif (extension_loaded('intl')) {
                $translated = \Locale::getDisplayRegion('en_' . $code, $language);
                if ($translated && $translated !== $code) {
                    $country->name = $translated;
                }
            }
        }

        usort($countries, function($a, $b) {
            return strcmp($a->name, $b->name);
        });

        return $countries;
    }

    /**
     * Get countries grouped by continent, with localized names
     */
    function getCountriesByContinent($language = 'en')
    {
        $countries = $this->getActiveCountriesLocalized($language);
        // Ordre de la page : le continent du pays principal d'abord (le plus petit « position », la France pour un
        // annuaire français), puis les pays dans l'ordre de leur position. Avant, l'ordre alphabétique des continents
        // mettait l'Afrique avant l'Europe.
        usort($countries, function ($a, $b) {
            return ((int) $a->position - (int) $b->position) ?: strcmp($a->name, $b->name);
        });
        $grouped = [];
        $first = [];
        foreach ($countries as $country) {
            $continent = $country->continent ?: 'Other';
            $grouped[$continent][] = $country;
            if (!isset($first[$continent])) {
                $first[$continent] = (int) $country->position;
            }
        }
        uksort($grouped, function ($a, $b) use ($first) {
            return ($first[$a] - $first[$b]) ?: strcmp($a, $b);
        });
        return $grouped;
    }

    /**
     * Find country by ISO code
     */
    function findByCode($code)
    {
        $c = new Criteria();
        $c->add("code", strtoupper($code));
        return $this->find($c);
    }

    /** Nom d'un pays dans la langue de l'annuaire (la table garde le nom anglais : « Belgium ») */
    function localizedName($country, $language)
    {
        $copy = clone $country;
        $list = $this->localized(array($copy), $language);
        return (string) $list[0]->name;
    }

    /** Pays qui se disent « au », « aux » ou « à » en français (codes ISO) ; tous les autres : « en » */
    private static $frenchPrepositions = array(
        'au' => 'BD BF BI BJ BR BT BW CA CD CG CL CM CR CV DK GA GB GH GT HN JP KE KG KH KW KZ LA LB LI LK LS LU MA ML MM MN MW MX MZ NE NG NI NP PA PE PK PT PY QA RW SD SN SS SV SZ TD TG TJ TM VA VE VN YE ZW',
        'aux' => 'AE BS FJ KM MH MV NL PH SB SC US',
        'à' => 'AG BH CU CY DJ GD HK HT KN LC MC MG MO MT MU OM PR SG SM ST TT TW VC',
    );

    /** Pays qui prennent « the » en anglais */
    private static $englishThe = 'AE BS CD CF CZ DO GB MH MV NL PH SB SC US';

    /**
     * « en Belgique », « au Canada », « aux États-Unis », « à Monaco » ; en anglais « in Belgium », « in the
     * United States ». Sert au titre et à la description des pages de pays (avant : « Sites web en Monaco »).
     */
    static function inPhrase($code, $name, $language)
    {
        $code = strtoupper((string) $code);
        if ($language === 'fr') {
            foreach (self::$frenchPrepositions as $word => $codes) {
                if (in_array($code, explode(' ', $codes), true)) {
                    return $word . ' ' . $name;
                }
            }
            return 'en ' . $name;
        }
        return 'in ' . (in_array($code, explode(' ', self::$englishThe), true) ? 'the ' : '') . $name;
    }
}

class GeoCountryRecord extends ModelRecord
{
    function getUrl()
    {
        return '/geo/country/' . strtolower($this->code);
    }
}


