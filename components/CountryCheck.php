<?php
/**
 * Super Arfooo - sites acceptés selon leur pays
 *
 * Réglage restrictCountries (Configurations > Pays couverts, case « N'accepter que les sites des pays cochés ») : avec la
 * navigation par localité ouverte, le pays devient obligatoire dans le formulaire d'inscription et seuls les pays cochés
 * y sont proposés (models/SiteValidatorModel.php refuse les autres). Quelqu'un peut quand même choisir un pays coché sans
 * y être : les indices ci-dessous deviennent des alertes pour le modérateur, qui empêchent aussi la validation
 * automatique (ContentQualityChecker::notes). Ils ne bloquent jamais l'envoi : un indice peut se tromper.
 *  - extension de domaine d'un autre pays (.cm, .sn...) ; .co, .io, .me, .tv... servent à tout le monde et sont ignorées ;
 *  - numéro de téléphone ou WhatsApp écrit avec l'indicatif d'un autre pays (+237...) ; un numéro sans indicatif ne dit rien ;
 *  - nom d'un autre pays dans le titre, ou deux fois dans la description (« Afyani Cameroun »).
 * L'adresse IP n'est pas un indice : elle écarterait les Français de l'étranger et les annuairistes en voyage.
 *
 * Les indices ne dépendent que des codes ISO des pays acceptés : ce fichier ne lit pas la base, sauf acceptedCodes().
 */
class CountryCheck
{
    /** Indicatifs téléphoniques des pays livrés ; outre-mer rattaché à la France */
    const CALLING = array(
        'FR' => array('33', '590', '594', '596', '262', '269', '508', '681', '687', '689'),
        'BE' => array('32'), 'CH' => array('41'), 'LU' => array('352'), 'MC' => array('377'), 'DE' => array('49'),
        'GB' => array('44'), 'ES' => array('34'), 'IT' => array('39'), 'PT' => array('351'), 'NL' => array('31'),
        'AT' => array('43'), 'IE' => array('353'), 'SE' => array('46'), 'NO' => array('47'), 'DK' => array('45'),
        'FI' => array('358'), 'PL' => array('48'), 'CZ' => array('420'), 'RO' => array('40'), 'GR' => array('30'),
        'US' => array('1'), 'CA' => array('1'), 'MX' => array('52'), 'BR' => array('55'), 'AR' => array('54'),
        'CO' => array('57'), 'MA' => array('212'), 'DZ' => array('213'), 'TN' => array('216'), 'SN' => array('221'),
        'CI' => array('225'), 'CM' => array('237'), 'MG' => array('261'), 'ZA' => array('27'), 'JP' => array('81'),
        'CN' => array('86'), 'IN' => array('91'), 'AU' => array('61'), 'NZ' => array('64'),
    );

    /** Extensions de pays rattachées à un autre code (outre-mer français, .uk) */
    const TLD_ALIASES = array(
        'uk' => 'GB', 're' => 'FR', 'gp' => 'FR', 'mq' => 'FR', 'gf' => 'FR', 'yt' => 'FR', 'pm' => 'FR', 'wf' => 'FR',
        'nc' => 'FR', 'pf' => 'FR', 'tf' => 'FR', 'bl' => 'FR', 'mf' => 'FR',
    );

    /** Extensions à deux lettres vendues à tout le monde, sans lien avec leur pays */
    const GENERIC_TLDS = array('co', 'io', 'me', 'tv', 'ai', 'fm', 'ly', 'cc', 'ws', 'to', 'gg', 'sh', 'ac', 'la', 'im',
        'nu', 'ag', 'gl', 'vc', 'sc', 'gd', 'mu', 'ms', 'su', 'eu', 'cx', 'cd', 'bz', 'lc', 'tk', 'xyz');

    /**
     * Noms de pays cherchés dans le titre et la description, en français et en anglais (avec majuscule, mot entier).
     * Aussi des pays que l'annuaire ne livre pas : ils ne sont jamais acceptés. Noms écartés car trop souvent autre chose :
     * Chili, Maurice, Hollande, Jersey, Panama, Georgia, Jordan, Lagos (aussi une ville du Portugal).
     */
    const NAMES = array(
        'FR' => array('France'), 'BE' => array('Belgique', 'Belgium'), 'CH' => array('Suisse', 'Switzerland'),
        'LU' => array('Luxembourg'), 'MC' => array('Monaco'), 'DE' => array('Allemagne', 'Germany'),
        'GB' => array('Royaume-Uni', 'Angleterre', 'United Kingdom', 'England'), 'ES' => array('Espagne', 'Spain'),
        'IT' => array('Italie', 'Italy'), 'PT' => array('Portugal'), 'NL' => array('Pays-Bas', 'Netherlands'),
        'AT' => array('Autriche', 'Austria'), 'IE' => array('Irlande', 'Ireland'), 'SE' => array('Suède', 'Sweden'),
        'NO' => array('Norvège', 'Norway'), 'DK' => array('Danemark', 'Denmark'), 'FI' => array('Finlande', 'Finland'),
        'PL' => array('Pologne', 'Poland'), 'CZ' => array('République tchèque', 'Czech Republic'),
        'RO' => array('Roumanie', 'Romania'), 'GR' => array('Grèce', 'Greece'),
        'US' => array('États-Unis', 'Etats-Unis', 'United States', 'USA'), 'CA' => array('Canada', 'Québec', 'Quebec'),
        'MX' => array('Mexique', 'Mexico'), 'BR' => array('Brésil', 'Brazil'), 'AR' => array('Argentine', 'Argentina'),
        'CO' => array('Colombie', 'Colombia'), 'MA' => array('Maroc', 'Morocco'), 'DZ' => array('Algérie', 'Algeria'),
        'TN' => array('Tunisie', 'Tunisia'), 'SN' => array('Sénégal', 'Senegal'),
        'CI' => array("Côte d'Ivoire", 'Côte d’Ivoire', 'Ivory Coast', 'Abidjan'), 'CM' => array('Cameroun', 'Cameroon', 'Douala', 'Yaoundé'),
        'MG' => array('Madagascar'), 'ZA' => array('Afrique du Sud', 'South Africa'), 'JP' => array('Japon', 'Japan'),
        'CN' => array('Chine', 'China'), 'IN' => array('Inde', 'India'), 'AU' => array('Australie', 'Australia'),
        'NZ' => array('Nouvelle-Zélande', 'New Zealand'),
        'ML' => array('Mali'), 'BJ' => array('Bénin', 'Benin'), 'TG' => array('Togo'), 'BF' => array('Burkina Faso', 'Ouagadougou'),
        'NE' => array('Niger'), 'GA' => array('Gabon', 'Libreville'), 'CG' => array('Congo', 'Brazzaville'), 'CD' => array('Kinshasa', 'RDC'),
        'GN' => array('Guinée', 'Guinea', 'Conakry'), 'TD' => array('Tchad', 'Chad'), 'MR' => array('Mauritanie', 'Mauritania'),
        'HT' => array('Haïti', 'Haiti'), 'NG' => array('Nigeria'), 'GH' => array('Ghana'), 'KE' => array('Kenya'),
        'RW' => array('Rwanda'), 'EG' => array('Égypte', 'Egypt'), 'LB' => array('Liban', 'Lebanon'),
        'RU' => array('Russie', 'Russia'), 'UA' => array('Ukraine'), 'TR' => array('Turquie', 'Türkiye'),
        'PK' => array('Pakistan'), 'BD' => array('Bangladesh'), 'PH' => array('Philippines'), 'VN' => array('Vietnam', 'Viêt Nam'),
        'TH' => array('Thaïlande', 'Thailand'), 'ID' => array('Indonésie', 'Indonesia'), 'AE' => array('Dubaï', 'Dubai', 'Émirats arabes unis'),
    );

    /** Le contrôle est-il en service ? (navigation par localité ouverte et case cochée) */
    public static function enabled()
    {
        return (bool) Config::get('geoEnabled') && (bool) Config::get('restrictCountries');
    }

    /** Codes ISO des pays cochés dans Configurations > Pays couverts */
    public static function acceptedCodes()
    {
        $codes = array();
        foreach (Model::factoryInstance('geoCountry')->getActiveCountries() as $country) {
            $codes[] = strtoupper((string) $country->code);
        }
        return $codes;
    }

    /**
     * Indices d'un autre pays dans une fiche : liste de array('type' => tld|phone|name, 'value' => ...).
     * $fields : url, siteTitle, description, phoneNumber, whatsapp (champs absents ignorés).
     */
    public static function signals(array $fields, array $accepted)
    {
        $accepted = array_map('strtoupper', $accepted);
        if (!$accepted) {
            return array();
        }
        $found = array();

        // Extension de domaine
        $host = strtolower((string) parse_url((string) ($fields['url'] ?? ''), PHP_URL_HOST));
        $tld = (string) substr((string) strrchr('.' . $host, '.'), 1);
        if (strlen($tld) === 2 && !in_array($tld, self::GENERIC_TLDS, true)) {
            $code = isset(self::TLD_ALIASES[$tld]) ? self::TLD_ALIASES[$tld] : strtoupper($tld);
            if (!in_array($code, $accepted, true)) {
                $found[] = array('type' => 'tld', 'value' => $tld);
            }
        }

        // Indicatif téléphonique
        $allowed = array();
        foreach ($accepted as $code) {
            if (isset(self::CALLING[$code])) {
                $allowed = array_merge($allowed, self::CALLING[$code]);
            }
        }
        foreach (array('phoneNumber', 'whatsapp') as $field) {
            $raw = trim((string) ($fields[$field] ?? ''));
            if (!preg_match('/^(\+|00)\s*\(?(\d[\d\s().-]{5,})$/', $raw, $m)) {
                continue;
            }
            $digits = preg_replace('/\D/', '', $m[2]);
            $ok = false;
            foreach ($allowed as $prefix) {
                $ok = $ok || strpos($digits, $prefix) === 0;
            }
            if (!$ok) {
                $found[] = array('type' => 'phone', 'value' => '+' . substr($digits, 0, 3));
                break;
            }
        }

        // Noms de pays : dans le titre, ou au moins deux fois dans la description
        $title = (string) ($fields['siteTitle'] ?? '');
        $text = html_entity_decode(strip_tags((string) ($fields['description'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        foreach (self::NAMES as $code => $names) {
            if (in_array($code, $accepted, true)) {
                continue;
            }
            foreach ($names as $name) {
                $re = '/(?<![\p{L}\p{N}])' . preg_quote($name, '/') . '(?![\p{L}\p{N}])/u';
                if (preg_match($re, $title) || preg_match_all($re, $text) >= 2) {
                    $found[] = array('type' => 'name', 'value' => $name);
                    break 2;
                }
            }
        }
        return $found;
    }

    /** Indices d'une fiche enregistrée ou envoyée, si le contrôle est en service ; sinon liste vide */
    public static function signalsFor($site)
    {
        if (!self::enabled()) {
            return array();
        }
        $fields = array();
        foreach (array('url', 'siteTitle', 'description', 'phoneNumber', 'whatsapp') as $field) {
            $fields[$field] = is_array($site) ? ($site[$field] ?? '') : ($site->$field ?? '');
        }
        return self::signals($fields, self::acceptedCodes());
    }
}
