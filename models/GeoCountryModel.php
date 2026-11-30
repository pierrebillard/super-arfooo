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
}

class GeoCountryRecord extends ModelRecord
{
    function getUrl()
    {
        return '/geo/country/' . strtolower($this->code);
    }
}


