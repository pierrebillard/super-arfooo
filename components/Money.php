<?php
/**
 * Super Arfooo - prix affichés dans la devise réellement encaissée (novembre 2026)
 *
 * Le paiement part dans la devise réglée pour le moyen de paiement (Réglages > Moyens de paiement). Avant, les prix
 * étaient affichés en euros, écrits en dur : réglé en dollars, l'annuaire montrait « 10 € » et encaissait 10 dollars.
 * La devise de l'annuaire est celle du premier moyen de paiement activé (PayPal ou Stripe), sinon l'euro.
 */
class Money
{
    /** Symboles connus ; une autre devise s'affiche par son code (« 10,00 SEK ») */
    const SYMBOLS = array('EUR' => '€', 'USD' => '$', 'GBP' => '£', 'CHF' => 'CHF', 'CAD' => '$ CA', 'XOF' => 'FCFA',
                          'XAF' => 'FCFA', 'MAD' => 'MAD', 'TND' => 'TND', 'DZD' => 'DZD', 'BEF' => '€');

    private static $currency = null;

    // Attention : la colonne active est une liste de valeurs ('0', '1'). Écrite sans guillemets, « active = 1 »
    // désigne le premier élément de la liste, '0' : les moyens de paiement désactivés.

    /** Devise de l'annuaire : celle du premier moyen de paiement activé, EUR sinon */
    public static function currency()
    {
        if (self::$currency === null) {
            self::$currency = 'EUR';
            try {
                $rows = Database::getInstance()->sqlGetAll("SELECT currency FROM " . Config::get('DB_PREFIX')
                    . "paymentprocessors WHERE active = '1' AND processorId IN ('Stripe', 'PayPal') ORDER BY processorId");
                foreach ((array) $rows as $row) {
                    $code = self::code($row['currency']);
                    if ($code !== '') {
                        self::$currency = $code;
                        break;
                    }
                }
            } catch (Throwable $e) {
                // table absente (annuaire en cours d'installation) : l'euro
            }
        }
        return self::$currency;
    }

    /** Devises différentes entre les moyens de paiement activés (l'administration le signale) */
    public static function mixedCurrencies()
    {
        try {
            $rows = Database::getInstance()->sqlGetAll("SELECT DISTINCT UPPER(currency) AS c FROM " . Config::get('DB_PREFIX')
                . "paymentprocessors WHERE active = '1' AND processorId IN ('Stripe', 'PayPal')");
            return count((array) $rows) > 1;
        } catch (Throwable $e) {
            return false;
        }
    }

    /** Code ISO à trois lettres, en majuscules, ou '' */
    public static function code($currency)
    {
        $code = strtoupper(preg_replace('/[^a-z]/i', '', (string) $currency));
        return strlen($code) === 3 ? $code : '';
    }

    public static function symbol($currency = null)
    {
        $code = self::code($currency === null ? self::currency() : $currency) ?: 'EUR';
        return isset(self::SYMBOLS[$code]) ? self::SYMBOLS[$code] : $code;
    }

    /**
     * Prix lisible : « 14,99 € » ou « 14,99 $ » en français, « €14.99 » ou « CHF 14.99 » en anglais.
     * $decimals : 2, ou 'auto' (pas de décimales pour un prix rond, espace fine pour les milliers).
     */
    public static function label($amount, $currency = null, $decimals = 2)
    {
        $amount = (float) $amount;
        $en = Config::get('language') === 'en';
        if ($decimals === 'auto') {
            $text = number_format($amount, $amount == floor($amount) ? 0 : 2, $en ? '.' : ',', $en ? ',' : "\u{202F}");
        } else {
            $text = number_format($amount, (int) $decimals, $en ? '.' : ',', '');
        }
        $symbol = self::symbol($currency);
        if ($en) {
            return mb_strlen($symbol, 'UTF-8') === 1 ? $symbol . $text : $symbol . "\u{00A0}" . $text;
        }
        return $text . "\u{00A0}" . $symbol;
    }
}
