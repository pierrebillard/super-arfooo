<?php
/**
 * Super Arfooo - pays couverts par la navigation par localité
 *
 * Écrit en novembre 2026. L'annuaire est livré avec 40 pays ; tous s'affichaient sur la page « par localité »,
 * quelle que soit la langue de l'annuaire. Un annuaire français n'a rien à montrer en Inde ou en Argentine.
 * Les pays couverts se choisissent à l'installation (un choix prêt à l'emploi, proposé d'après la langue) et
 * dans l'administration (Configurations > Pays couverts), pays par pays.
 * Un pays non couvert disparaît de la page par localité, du formulaire d'inscription et du plan du site ; ses
 * fiches restent dans l'annuaire, dans leurs catégories.
 *
 * Ne dépend pas du reste de l'application : l'assistant d'installation s'en sert aussi.
 */
class GeoPresets
{
    /** Choix prêts à l'emploi : codes ISO des pays couverts (« all » : les 40) */
    const LISTS = array(
        'france' => array('FR'),
        // France et ses voisins francophones d'Europe
        'europe_fr' => array('FR', 'BE', 'CH', 'LU', 'MC'),
        'francophone' => array('FR', 'BE', 'CH', 'LU', 'MC', 'CA', 'MA', 'DZ', 'TN', 'SN', 'CI', 'CM', 'MG'),
        'anglophone' => array('US', 'GB', 'IE', 'CA', 'AU', 'NZ', 'ZA', 'IN'),
        'all' => array(),
    );

    /** Choix proposé d'après la langue de l'annuaire */
    public static function forLanguage($language)
    {
        return $language === 'en' ? 'anglophone' : 'francophone';
    }

    public static function exists($preset)
    {
        return is_string($preset) && isset(self::LISTS[$preset]);
    }

    /**
     * Applique un choix prêt à l'emploi à la table des pays. Retourne le nombre de pays couverts, ou -1 si le
     * choix est inconnu ou si la requête échoue.
     */
    public static function apply(mysqli $db, $prefix, $preset)
    {
        if (!self::exists($preset)) {
            return -1;
        }
        $table = "`" . str_replace('`', '', $prefix) . "geo_countries`";
        $codes = self::LISTS[$preset];
        try {
            if (!$codes) {
                $ok = mysqli_query($db, "UPDATE $table SET `active` = '1'");
            } else {
                $in = "'" . implode("','", array_map(function ($c) use ($db) {
                    return mysqli_real_escape_string($db, $c);
                }, $codes)) . "'";
                $ok = mysqli_query($db, "UPDATE $table SET `active` = IF(`code` IN ($in), '1', '0')");
            }
            $r = $ok ? mysqli_query($db, "SELECT COUNT(*) FROM $table WHERE `active` = '1'") : false;
            $row = $r ? mysqli_fetch_row($r) : null;
        } catch (Throwable $e) {
            return -1;
        }
        return $row ? (int) $row[0] : -1;
    }
}
