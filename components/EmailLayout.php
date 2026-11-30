<?php
/**
 * Super Arfooo - habillage des e-mails : bandeau au nom (ou au logo) de l'annuaire, aux couleurs du thème public choisi
 * (dossier templates/ : arfooo, marche, minuit) et des retouches d'Apparence (thème de couleurs, accent, style
 * d'en-tête) ; titre, bouton principal, encarts en cartes ; pied avec le lien de l'annuaire, la raison de l'envoi
 * et la mention du pied de page public.
 *
 * Forme des e-mails transactionnels : une colonne de 600 px, un texte de prévisualisation caché, un titre court,
 * deux ou trois phrases et un seul bouton principal, police du système en 16 px, contrastes lisibles (4,5:1).
 * Seul l'habillage change : le texte de chaque e-mail reste celui de Réglages > E-mails. Écrit pour les messageries
 * (tableaux, styles en ligne, sans police distante) : Gmail, Outlook, Apple Mail. Chaque e-mail part aussi en texte
 * brut (plain()), pour les messageries qui n'affichent pas le HTML.
 *
 * Dans le texte d'un e-mail : un lien seul sur sa ligne, dont le texte n'est pas une adresse, devient le bouton
 * principal ; un bloc <div class="encart"> devient une carte, et un lien seul dans la carte, un bouton secondaire.
 */
class EmailLayout
{
    /**
     * Couleurs de départ de chaque thème public. band : bandeau du haut ; action : boutons ; accent : cartes et pastilles.
     * header : style d'en-tête quand Apparence n'en impose pas (« ink » : bandeau sombre, sinon couleur d'accent).
     */
    const FOLDERS = array(
        'arfooo' => array('header' => 'accent', 'accent' => '#dc3626', 'action' => '#dc3626', 'onAction' => '#ffffff',
                          'link' => '#b42318', 'ink' => '#161a26', 'muted' => '#555c6e', 'dark' => '#161a26',
                          'brandAlt' => '#ffd9d2'),
        'marche' => array('header' => 'accent', 'accent' => '#1463e6', 'action' => '#ffb41f', 'onAction' => '#0f1e3d',
                          'link' => '#0f51c2', 'ink' => '#0f1e3d', 'muted' => '#4a5a78', 'dark' => '#0f1e3d',
                          'brandAlt' => '#ffb41f'),
        'minuit' => array('header' => 'ink', 'accent' => '#2450d8', 'action' => '#ffc53d', 'onAction' => '#1a1206',
                          'link' => '#1b3fb4', 'ink' => '#0b1220', 'muted' => '#4d5870', 'dark' => '#0b1220',
                          'brandAlt' => '#ffc53d'),
    );

    /** Polices du système : aucune police distante (souvent bloquée par les messageries) */
    const FONT = "-apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif";

    /** Textes du pied de page public (languages/), lus une fois */
    private static $phrases = null;

    /**
     * Couleurs de l'e-mail : thème public, puis thème de couleurs d'Apparence (tons neutres, bandeau sombre),
     * puis couleur d'accent choisie par l'administrateur (bandeau, boutons, liens, cartes).
     */
    public static function palette($settings = null, $templateName = null)
    {
        $s = $settings ?: Appearance::settings();
        $folder = basename((string) ($templateName !== null ? $templateName : Config::get('templateName', 'arfooo')));
        $p = isset(self::FOLDERS[$folder]) ? self::FOLDERS[$folder] : self::FOLDERS['arfooo'];
        if (!isset(self::FOLDERS[$folder])) {
            // Thème ajouté par l'annuairiste : son accent (theme.json), sur la base du thème classique
            $info = Theme::info($folder);
            $own = Appearance::hex($info['accent']);
            if ($own) {
                $p['accent'] = $p['action'] = $own;
            }
        }
        $themeId = Appearance::themeId($s);
        $pal = Appearance::THEMES[$themeId]['palette'];
        if ($pal) {
            $p['ink'] = $pal['light']['ink'];
            $p['muted'] = $pal['light']['muted'];
            $p['dark'] = $pal['light']['header'];
        }
        $accent = Appearance::hex($s['appearanceAccent']);
        if (!$accent && $themeId !== 'classique') {
            $accent = Appearance::hex(Appearance::THEMES[$themeId]['accent']);
        }
        if ($accent) {
            $p['accent'] = $p['action'] = $accent;
            $p['onAction'] = Appearance::readableOn($accent, '#ffffff') ? '#ffffff' : '#1c1917';
            $p['link'] = Appearance::readableOn($accent, '#ffffff') ? Appearance::mix($accent, '#000000', 0.12)
                                                                    : Appearance::mix($accent, '#000000', 0.4);
            $p['brandAlt'] = Appearance::mix($accent, '#ffffff', 0.7);
        }
        // Lien toujours lisible sur blanc (4,5:1), même avec un accent clair choisi par l'administrateur
        for ($i = 0; $i < 10 && Appearance::contrast($p['link'], '#ffffff') < 4.5; $i++) {
            $p['link'] = Appearance::mix($p['link'], '#000000', 0.12);
        }
        $style = in_array($s['appearanceHeader'], array('ink', 'accent'), true) ? $s['appearanceHeader'] : $p['header'];
        if ($style === 'ink') {
            $p['band'] = $p['dark'];
        } else {
            $p['band'] = $p['accent'];
        }
        $p['bandInk'] = Appearance::readableOn($p['band'], '#ffffff') ? '#ffffff' : '#1c1917';
        if (Appearance::contrast($p['brandAlt'], $p['band']) < 3) {
            $p['brandAlt'] = $p['bandInk'];
        }
        // Liseré sous le bandeau : la couleur des boutons quand elle diffère du bandeau (jaune sous le bleu)
        $p['stripe'] = Appearance::contrast($p['action'], $p['band']) >= 1.5 ? $p['action'] : Appearance::mix($p['band'], '#000000', 0.25);
        // Fond de page teinté (jamais gris) : couleur du bandeau, ou de l'accent quand le bandeau est sombre
        $p['bg'] = Appearance::mix($style === 'ink' ? $p['accent'] : $p['band'], '#ffffff', 0.9);
        $p['card'] = Appearance::mix($p['accent'], '#ffffff', 0.92);
        $p['cardLine'] = Appearance::mix($p['accent'], '#ffffff', 0.75);
        $p['dot'] = Appearance::contrast($p['action'], $p['card']) >= 1.8 ? $p['action'] : $p['accent'];
        $p['line'] = Appearance::mix($p['ink'], '#ffffff', 0.86);
        // Contour du bouton secondaire : au moins 3:1 sur blanc
        $p['outline'] = Appearance::contrast($p['accent'], '#ffffff') >= 3 ? $p['accent'] : $p['link'];
        return $p;
    }

    /** Nom court de l'annuaire, pour les objets : nom réglé dans Apparence, sinon titre coupé avant « : », « - », « | », sinon domaine */
    public static function shortName($settings = null)
    {
        $s = $settings ?: Appearance::settings();
        $a = trim($s['appearanceBrandA']);
        $b = trim($s['appearanceBrandB']);
        if ($a !== '' || $b !== '') {
            return trim($a !== '' && $b !== '' && preg_match('/^\p{Lu}/u', $b) ? $a . ' ' . $b : $a . $b);
        }
        $title = trim((string) Config::get('siteTitle'));
        $parts = preg_split('/\s+[:|\x{2013}\x{2014}-]\s+|\s*:\s+/u', $title);
        $name = trim((string) $parts[0]);
        if ($name !== '') {
            return $name;
        }
        return preg_replace('#^www\.#', '', (string) parse_url((string) Config::get('siteRootUrl'), PHP_URL_HOST));
    }

    /** Objet sans répétition quand le nom court contient déjà le mot (« Annuaire Annuaire du vin » devient « Annuaire du vin ») */
    public static function cleanSubject($subject)
    {
        $subject = preg_replace('/\b(annuaire)\s+(?=annuaire\b)/iu', '', (string) $subject);
        return preg_replace('/\b(directory)\s+(?=directory\b)/iu', '', $subject);
    }

    /**
     * E-mail complet en HTML autour de $body (le texte du message, déjà en HTML).
     * $forAdmin : message à l'administrateur de l'annuaire (sans la mention du script).
     * $context : type d'e-mail (site, account, newsletter, contact), gardé pour les appels existants.
     */
    public static function wrap($subject, $body, $forAdmin = false, $settings = null, $templateName = null, $context = '')
    {
        $s = $settings ?: Appearance::settings();
        $p = self::palette($s, $templateName);
        $e = function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };
        $root = rtrim((string) Config::get('siteRootUrl'), '/') . '/';
        $host = preg_replace('#^www\.#', '', (string) parse_url($root, PHP_URL_HOST));
        $lang = Config::get('language') === 'en' ? 'en' : 'fr';
        $siteTitle = trim((string) Config::get('siteTitle'));
        $directory = $siteTitle !== '' ? $siteTitle : $host;

        // Bandeau : logo envoyé dans Apparence, sinon le nom en deux parties, comme sur le site
        $logo = preg_match('#^[a-z0-9_-]+\.(png|jpe?g|webp|gif)$#i', $s['appearanceLogo'])
            ? $root . 'uploads/appearance/' . $s['appearanceLogo'] : '';
        $a = trim($s['appearanceBrandA']);
        $b = trim($s['appearanceBrandB']);
        if ($a === '' && $b === '') {
            $a = self::phrase('includesHeader_brand_a', 'super');
            $b = self::phrase('includesHeader_brand_b', 'arfooo');
        }
        $brand = $logo !== ''
            ? '<img src="' . $e($logo) . '" alt="' . $e(trim($a . $b) ?: $directory) . '" height="44" style="display:block;height:44px;width:auto;max-width:260px;border:0">'
            : '<span style="font-size:28px;line-height:1.15;letter-spacing:-0.5px;color:' . $p['bandInk'] . '">'
              . '<span style="font-weight:600">' . $e($a) . '</span><span style="font-weight:900;color:' . $p['brandAlt'] . '">' . $e($b) . '</span></span>';

        // Texte de prévisualisation : la première phrase utile du message (après le titre et la salutation)
        $preheader = '';
        if (preg_match_all('#<p[^>]*>(.*?)</p>#is', (string) $body, $m)) {
            foreach ($m[1] as $para) {
                $t = trim(html_entity_decode(strip_tags($para), ENT_QUOTES, 'UTF-8'));
                if ($t !== '' && !preg_match('/^(bonjour|hello)\b/iu', $t)) {
                    $preheader = mb_substr($t, 0, 110, 'UTF-8');
                    break;
                }
            }
        }

        $content = self::styleBody((string) $body, $p, $root);
        // Pied allégé : le seul lien vers l'annuaire est le bandeau ; plus de phrase
        // « Vous recevez cet e-mail parce que… » ; une seule
        // ligne « Propulsé par ». « Basé sur Arfooo… » reste dans le pied de page du site.
        $foot = '';
        if (!$forAdmin) {
            if (empty(Config::get('hideModernizedCredit'))) {
                $link = 'color:' . $p['muted'] . ';text-decoration:underline';
                $foot .= '<p style="margin:0;font-size:12px">' . $e(self::phrase('includesFooter_powered', 'Propulsé par')) . ' <a href="'
                    . $e(self::phrase('includesFooter_product_url', 'https://super-arfooo.com/')) . '" style="' . $link . '">'
                    . $e(self::phrase('includesFooter_product_name', 'Super Arfooo')) . '</a>'
                    . $e(self::phrase('includesFooter_modernized', ', script sous licence Creative Commons BY 4.0, de')) . ' <a href="'
                    . $e(self::phrase('includesFooter_legacy_url', 'https://super-webmaster.com/')) . '" style="' . $link . '">'
                    . $e(self::phrase('includesFooter_legacy_name', 'Super Webmaster')) . '</a>.</p>';
            }
        }
        $note = $forAdmin ? ($lang === 'en' ? 'Message from your directory' : 'Message de votre annuaire') : '';
        $font = 'font-family:' . self::FONT . ';';

        return '<!doctype html>' . "\n"
            . '<html lang="' . $lang . '"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<meta name="color-scheme" content="light"><meta name="supported-color-schemes" content="light">'
            . '<title>' . $e($subject) . '</title>'
            // Petits écrans : marges réduites, titre plus petit, boutons sur toute la largeur (messageries qui lisent <style>)
            . '<style>@media screen and (max-width:520px){.sa-px{padding-left:20px!important;padding-right:20px!important}'
            . '.sa-h1{font-size:24px!important}.sa-btn{display:block!important;text-align:center!important}'
            . '.sa-out{padding:12px 6px!important}}</style>'
            . '</head>' . "\n"
            . '<body style="margin:0;padding:0;background:' . $p['bg'] . ';-webkit-text-size-adjust:100%">' . "\n"
            . ($preheader !== '' ? '<div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:' . $p['bg'] . ';opacity:0">'
                . $e($preheader) . str_repeat('&#847;&zwnj;&nbsp;', 40) . '</div>' . "\n" : '')
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:' . $p['bg'] . '"><tr>'
            . '<td align="center" class="sa-out" style="padding:32px 12px">' . "\n"
            // Largeur fixe de 600 px pour Outlook (qui ignore max-width), largeur souple partout ailleurs (téléphones)
            . '<!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->' . "\n"
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;'
            . 'table-layout:fixed;background:#ffffff;border-radius:16px;border-collapse:separate;overflow:hidden;'
            . 'box-shadow:0 6px 24px rgba(15,23,42,0.08)">' . "\n"
            // Bandeau aux couleurs du thème
            . '<tr><td class="sa-px" style="padding:26px 36px;background:' . $p['band'] . ';' . $font . '">'
            . '<a href="' . $e($root) . '" style="text-decoration:none;color:' . $p['bandInk'] . '">' . $brand . '</a>'
            . ($note !== '' ? '<div style="margin-top:6px;font-size:13px;color:' . $p['bandInk'] . '">' . $e($note) . '</div>' : '')
            . '</td></tr>' . "\n"
            . '<tr><td style="height:5px;line-height:5px;font-size:0;background:' . $p['stripe'] . '">&nbsp;</td></tr>' . "\n"
            . '<tr><td class="sa-px" style="padding:34px 36px 18px;' . $font . 'font-size:16px;line-height:1.6;'
            . 'overflow-wrap:break-word;word-wrap:break-word;color:' . $p['ink'] . '">' . "\n"
            . $content . "\n</td></tr>\n"
            . ($foot !== '' ? '<tr><td class="sa-px" style="padding:18px 36px 24px;border-top:1px solid ' . $p['line'] . ';' . $font
                . 'font-size:13px;line-height:1.55;color:' . $p['muted'] . '">' . $foot . '</td></tr>' . "\n" : '')
            . '</table>' . "\n"
            . '<!--[if mso]></td></tr></table><![endif]-->' . "\n"
            . '</td></tr></table>' . "\n"
            . '</body></html>' . "\n";
    }

    /**
     * Styles en ligne du texte du message : titre, paragraphes, liens, boutons, cartes.
     * Un lien seul sur sa ligne, dont le texte n'est pas une adresse (« Voir ma fiche »), devient le bouton principal ;
     * un bouton déjà dessiné dans le texte (style en ligne avec un fond) prend les couleurs du thème. Dans une carte
     * (<div class="encart">), ces liens deviennent des boutons secondaires. Le lien vers l'accueil reste un lien.
     */
    public static function styleBody($html, $p = null, $root = '')
    {
        $p = $p ?: self::palette();
        $primary = 'display:inline-block;background:' . $p['action'] . ';color:' . $p['onAction'] . ';text-decoration:none;'
                 . 'font-weight:bold;font-size:16px;padding:14px 28px;border-radius:10px;line-height:1.2';
        $secondary = 'display:inline-block;background:#ffffff;color:' . $p['link'] . ';text-decoration:none;font-weight:bold;'
                   . 'font-size:15px;padding:10px 20px;border-radius:10px;border:2px solid ' . $p['outline'] . ';line-height:1.2';

        // Cartes : mises de côté le temps de dessiner les boutons principaux, avec leurs boutons secondaires
        $cards = array();
        $html = preg_replace_callback('#<div\s+class="encart"[^>]*>(.*?)</div>#is', function ($m) use (&$cards, $p, $secondary, $root) {
            $inner = self::buttons($m[1], $secondary, $root);
            // Pastille de couleur devant le titre de la carte
            $inner = preg_replace('#<strong>#i', '<span style="display:inline-block;width:10px;height:10px;border-radius:5px;background:'
                . $p['dot'] . ';margin-right:8px;vertical-align:1px"></span><strong style="font-size:17px">', $inner, 1);
            $inner = preg_replace('#<p(?![^>]*\bstyle=)(\s[^>]*)?>#i', '<p$1 style="margin:0 0 12px">', $inner);
            $cards[] = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 16px;border-collapse:separate">'
                . '<tr><td style="background:' . $p['card'] . ';border:1px solid ' . $p['cardLine'] . ';border-radius:12px;padding:18px 20px 6px;'
                . 'font-size:15px;line-height:1.55">' . $inner . '</td></tr></table>';
            return '%%CARTE' . (count($cards) - 1) . '%%';
        }, $html);

        $html = self::buttons($html, $primary, $root);
        // Titre du message
        $html = preg_replace('#<h1(?![^>]*\bstyle=)(\s[^>]*)?>#i', '<h1$1 class="sa-h1" style="margin:0 0 20px;font-size:28px;line-height:1.25;'
            . 'font-weight:800;letter-spacing:-0.3px;color:' . $p['ink'] . '">', $html);
        // Paragraphes, puis cartes remises à leur place
        $html = preg_replace('#<p(?![^>]*\bstyle=)(\s[^>]*)?>#i', '<p$1 style="margin:0 0 18px">', $html);
        foreach ($cards as $i => $card) {
            $html = str_replace('%%CARTE' . $i . '%%', $card, $html);
        }
        // Liens ordinaires
        $html = preg_replace('#<a\s+(?![^>]*\bstyle=)([^>]*)>#i', '<a $1 style="color:' . $p['link'] . ';text-decoration:underline;word-break:break-word">', $html);
        // Nombres écrits à la française (« 2 215 ») : jamais coupés en fin de ligne (texte seulement, hors balises)
        $html = preg_replace_callback('#(^|>)([^<]+)#', function ($m) {
            return $m[1] . preg_replace('/(\d) (\d{3})(?!\d)/u', "$1\u{00A0}$2", $m[2]);
        }, $html);
        return $html;
    }

    /** Boutons d'un morceau de texte : liens seuls sur leur ligne et boutons déjà dessinés prennent le style $style */
    private static function buttons($html, $style, $root)
    {
        $html = preg_replace_callback('#<a\s([^>]*?)style="([^"]*background[^"]*)"([^>]*)>#i', function ($m) use ($style) {
            return '<a ' . $m[1] . 'class="sa-btn" style="' . $style . '"' . $m[3] . '>';
        }, $html);
        return preg_replace_callback(
            '#(^|<p[^>]*>|<br\s*/?>)(\s*)<a\s+href="([^"]+)"\s*>([^<]{2,60})</a>(\s*)(?=<br\s*/?>|</p>|$)#i',
            function ($m) use ($style, $root) {
                $label = trim(html_entity_decode($m[4], ENT_QUOTES, 'UTF-8'));
                $href = html_entity_decode($m[3], ENT_QUOTES, 'UTF-8');
                if (preg_match('#^(https?://|www\.)#i', $label) || ($root !== '' && rtrim($href, '/') . '/' === $root)) {
                    return $m[0];
                }
                return $m[1] . $m[2] . '<a href="' . $m[3] . '" class="sa-btn" style="' . $style . '">' . $m[4] . '</a>' . $m[5];
            }, $html);
    }

    /**
     * Version texte d'un e-mail : le texte du message, puis l'adresse de l'annuaire (son seul lien) et (hors e-mails à
     * l'administrateur) la ligne « Propulsé par ».
     */
    public static function plain($body, $forAdmin = false, $context = '')
    {
        $root = rtrim((string) Config::get('siteRootUrl'), '/') . '/';
        $foot = self::shortName() . ' : ' . $root . "\n";
        if (!$forAdmin) {
            if (empty(Config::get('hideModernizedCredit'))) {
                $foot .= self::phrase('includesFooter_powered', 'Propulsé par') . ' '
                    . self::phrase('includesFooter_product_name', 'Super Arfooo')
                    . self::phrase('includesFooter_modernized', ', script sous licence Creative Commons BY 4.0, de') . ' '
                    . self::phrase('includesFooter_legacy_name', 'Super Webmaster') . ".\n";
            }
        }
        return self::text($body) . "\n-- \n" . $foot;
    }

    /** Texte brut d'un morceau de HTML : paragraphes et sauts de ligne gardés, lien écrit après son texte */
    public static function text($html)
    {
        $t = (string) $html;
        $t = preg_replace('#<(script|style|head|title)[^>]*>.*?</\1>#is', '', $t);
        $t = preg_replace_callback('#<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>#is', function ($m) {
            $label = trim(strip_tags($m[2]));
            $href = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
            $plain = html_entity_decode($label, ENT_QUOTES, 'UTF-8');
            return ($plain === '' || $plain === $href || strpos($href, 'mailto:') === 0) ? ($plain !== '' ? $plain : $href) : $plain . ' : ' . $href;
        }, $t);
        $t = preg_replace('#<br\s*/?>#i', "\n", $t);
        $t = preg_replace('#</(p|div|tr|h[1-6]|li|table)>#i', "\n\n", $t);
        $t = preg_replace('#<li[^>]*>#i', '- ', $t);
        $t = html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8');
        $t = str_replace("\xC2\xA0", ' ', $t);
        $t = preg_replace("/[ \t]+/", ' ', $t);
        $t = preg_replace("/ *\n */", "\n", $t);
        $t = preg_replace("/\n{3,}/", "\n\n", $t);
        return trim($t) . "\n";
    }

    /** Texte du fichier de langue public (le pied de page du site), quel que soit le dossier qui envoie l'e-mail */
    private static function phrase($key, $default)
    {
        if (self::$phrases === null) {
            self::$phrases = array();
            $lang = basename((string) Config::get('language', 'fr'));
            $file = CODE_ROOT_DIR . 'languages/' . $lang . '.php';
            if (!is_file($file)) {
                $file = CODE_ROOT_DIR . 'languages/fr.php';
            }
            if (is_file($file)) {
                $language = array();
                include $file;
                self::$phrases = $language;
            }
        }
        return isset(self::$phrases[$key]) && is_string(self::$phrases[$key]) ? self::$phrases[$key] : $default;
    }
}
