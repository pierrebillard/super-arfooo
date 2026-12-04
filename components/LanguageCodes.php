<?php
/**
 * Super Arfooo - codes de langue ISO 639-1 et nom de chaque langue dans cette langue (1.7.0)
 *
 * Écrit en décembre 2026. Sert à la page Traductions de l'administration : « Ajouter une langue » n'accepte qu'un
 * code de cette liste et propose son nom, que l'administrateur peut changer (réglage languageNames).
 */
class LanguageCodes
{
    const NAMES = array(
        'aa' => 'Afaraf', 'ab' => 'Аҧсуа', 'af' => 'Afrikaans', 'ak' => 'Akan', 'am' => 'አማርኛ', 'an' => 'Aragonés',
        'ar' => 'العربية', 'as' => 'অসমীয়া', 'av' => 'Авар', 'ay' => 'Aymar aru', 'az' => 'Azərbaycan dili',
        'ba' => 'Башҡорт', 'be' => 'Беларуская', 'bg' => 'Български', 'bh' => 'भोजपुरी', 'bi' => 'Bislama',
        'bm' => 'Bamanankan', 'bn' => 'বাংলা', 'bo' => 'བོད་ཡིག', 'br' => 'Brezhoneg', 'bs' => 'Bosanski',
        'ca' => 'Català', 'ce' => 'Нохчийн', 'ch' => 'Chamoru', 'co' => 'Corsu', 'cr' => 'ᓀᐦᐃᔭᐍᐏᐣ', 'cs' => 'Čeština',
        'cu' => 'Словѣньскъ', 'cv' => 'Чӑваш', 'cy' => 'Cymraeg', 'da' => 'Dansk', 'de' => 'Deutsch',
        'dv' => 'ދިވެހި', 'dz' => 'རྫོང་ཁ', 'ee' => 'Eʋegbe', 'el' => 'Ελληνικά', 'en' => 'English', 'eo' => 'Esperanto',
        'es' => 'Español', 'et' => 'Eesti', 'eu' => 'Euskara', 'fa' => 'فارسی', 'ff' => 'Fulfulde', 'fi' => 'Suomi',
        'fj' => 'Vosa Vakaviti', 'fo' => 'Føroyskt', 'fr' => 'Français', 'fy' => 'Frysk', 'ga' => 'Gaeilge',
        'gd' => 'Gàidhlig', 'gl' => 'Galego', 'gn' => 'Avañe\'ẽ', 'gu' => 'ગુજરાતી', 'gv' => 'Gaelg', 'ha' => 'Hausa',
        'he' => 'עברית', 'hi' => 'हिन्दी', 'ho' => 'Hiri Motu', 'hr' => 'Hrvatski', 'ht' => 'Kreyòl ayisyen',
        'hu' => 'Magyar', 'hy' => 'Հայերեն', 'hz' => 'Otjiherero', 'ia' => 'Interlingua', 'id' => 'Bahasa Indonesia',
        'ie' => 'Interlingue', 'ig' => 'Igbo', 'ii' => 'ꆈꌠꉙ', 'ik' => 'Iñupiaq', 'io' => 'Ido', 'is' => 'Íslenska',
        'it' => 'Italiano', 'iu' => 'ᐃᓄᒃᑎᑐᑦ', 'ja' => '日本語', 'jv' => 'Basa Jawa', 'ka' => 'ქართული',
        'kg' => 'Kikongo', 'ki' => 'Gĩkũyũ', 'kj' => 'Kuanyama', 'kk' => 'Қазақ тілі', 'kl' => 'Kalaallisut',
        'km' => 'ខ្មែរ', 'kn' => 'ಕನ್ನಡ', 'ko' => '한국어', 'kr' => 'Kanuri', 'ks' => 'कश्मीरी', 'ku' => 'Kurdî',
        'kv' => 'Коми', 'kw' => 'Kernewek', 'ky' => 'Кыргызча', 'la' => 'Latina', 'lb' => 'Lëtzebuergesch',
        'lg' => 'Luganda', 'li' => 'Limburgs', 'ln' => 'Lingála', 'lo' => 'ລາວ', 'lt' => 'Lietuvių', 'lu' => 'Tshiluba',
        'lv' => 'Latviešu', 'mg' => 'Malagasy', 'mh' => 'Kajin M̧ajeļ', 'mi' => 'Te reo Māori', 'mk' => 'Македонски',
        'ml' => 'മലയാളം', 'mn' => 'Монгол', 'mr' => 'मराठी', 'ms' => 'Bahasa Melayu', 'mt' => 'Malti',
        'my' => 'မြန်မာစာ', 'na' => 'Dorerin Naoero', 'nb' => 'Norsk bokmål', 'nd' => 'isiNdebele', 'ne' => 'नेपाली',
        'ng' => 'Owambo', 'nl' => 'Nederlands', 'nn' => 'Norsk nynorsk', 'no' => 'Norsk', 'nr' => 'isiNdebele',
        'nv' => 'Diné bizaad', 'ny' => 'Chichewa', 'oc' => 'Occitan', 'oj' => 'ᐊᓂᔑᓈᐯᒧᐎᓐ', 'om' => 'Afaan Oromoo',
        'or' => 'ଓଡ଼ିଆ', 'os' => 'Ирон', 'pa' => 'ਪੰਜਾਬੀ', 'pi' => 'पाऴि', 'pl' => 'Polski', 'ps' => 'پښتو',
        'pt' => 'Português', 'qu' => 'Runa Simi', 'rm' => 'Rumantsch', 'rn' => 'Ikirundi', 'ro' => 'Română',
        'ru' => 'Русский', 'rw' => 'Ikinyarwanda', 'sa' => 'संस्कृतम्', 'sc' => 'Sardu', 'sd' => 'सिन्धी',
        'se' => 'Davvisámegiella', 'sg' => 'Sängö', 'si' => 'සිංහල', 'sk' => 'Slovenčina', 'sl' => 'Slovenščina',
        'sm' => 'Gagana Samoa', 'sn' => 'chiShona', 'so' => 'Soomaali', 'sq' => 'Shqip', 'sr' => 'Српски',
        'ss' => 'SiSwati', 'st' => 'Sesotho', 'su' => 'Basa Sunda', 'sv' => 'Svenska', 'sw' => 'Kiswahili',
        'ta' => 'தமிழ்', 'te' => 'తెలుగు', 'tg' => 'Тоҷикӣ', 'th' => 'ไทย', 'ti' => 'ትግርኛ', 'tk' => 'Türkmençe',
        'tl' => 'Tagalog', 'tn' => 'Setswana', 'to' => 'Faka Tonga', 'tr' => 'Türkçe', 'ts' => 'Xitsonga',
        'tt' => 'Татар теле', 'tw' => 'Twi', 'ty' => 'Reo Tahiti', 'ug' => 'ئۇيغۇرچە', 'uk' => 'Українська',
        'ur' => 'اردو', 'uz' => 'Oʻzbek', 've' => 'Tshivenḓa', 'vi' => 'Tiếng Việt', 'vo' => 'Volapük', 'wa' => 'Walon',
        'wo' => 'Wollof', 'xh' => 'isiXhosa', 'yi' => 'ייִדיש', 'yo' => 'Yorùbá', 'za' => 'Saɯ cueŋƅ', 'zh' => '中文',
        'zu' => 'isiZulu',
    );

    /** Pays le plus courant de chaque langue, pour la locale (it_IT, pt_PT, sv_SE...) ; sinon le code en majuscules */
    const COUNTRIES = array(
        'fr' => 'FR', 'en' => 'US', 'ar' => 'SA', 'bn' => 'BD', 'ca' => 'ES', 'cs' => 'CZ', 'da' => 'DK', 'el' => 'GR',
        'et' => 'EE', 'eu' => 'ES', 'fa' => 'IR', 'ga' => 'IE', 'gl' => 'ES', 'he' => 'IL', 'hi' => 'IN', 'hy' => 'AM',
        'ja' => 'JP', 'ka' => 'GE', 'kk' => 'KZ', 'km' => 'KH', 'ko' => 'KR', 'ms' => 'MY', 'nb' => 'NO', 'nn' => 'NO',
        'no' => 'NO', 'pt' => 'PT', 'sl' => 'SI', 'sq' => 'AL', 'sr' => 'RS', 'sv' => 'SE', 'sw' => 'KE', 'ta' => 'IN',
        'te' => 'IN', 'tl' => 'PH', 'uk' => 'UA', 'ur' => 'PK', 'vi' => 'VN', 'zh' => 'CN', 'af' => 'ZA', 'be' => 'BY',
        'bs' => 'BA', 'cy' => 'GB', 'gu' => 'IN', 'kn' => 'IN', 'lb' => 'LU', 'ml' => 'IN', 'mr' => 'IN', 'ne' => 'NP',
        'pa' => 'IN', 'si' => 'LK', 'zu' => 'ZA', 'xh' => 'ZA', 'eo' => '', 'la' => '',
    );

    /** Code ISO 639-1 connu ? */
    public static function isValid($code)
    {
        return is_string($code) && isset(self::NAMES[$code]);
    }

    /** Nom de la langue dans cette langue (« Italiano »), ou le code */
    public static function name($code)
    {
        return isset(self::NAMES[$code]) ? self::NAMES[$code] : (string) $code;
    }

    /** Locale d'une langue : « it_IT », « pt_PT », « eo » */
    public static function locale($code)
    {
        $country = array_key_exists($code, self::COUNTRIES) ? self::COUNTRIES[$code] : strtoupper($code);
        return $country !== '' ? $code . '_' . $country : $code;
    }
}
