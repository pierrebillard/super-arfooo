<?php
/**
 * Super Arfooo - Apparence réglée dans l'administration (Configurations > Apparence)
 *
 * Thèmes prêts à l'emploi (tons, accent, police, arrondis, en-tête, mode par défaut), puis retouches :
 * couleur d'accent (claire et sombre), police, arrondis, style d'en-tête, mode clair ou sombre,
 * logo, icône du site (favicon), nom affiché, illustrations (accueil, page vide, page 404), bannière du haut
 * de page et styles personnalisés.
 * Chaque annuaire peut ainsi se donner sa propre identité sans toucher au code.
 */
class Appearance
{
    const KEYS = array(
        'appearanceAccent', 'appearanceAccentDark', 'appearanceFont', 'appearanceRadius',
        'appearanceBrandA', 'appearanceBrandB', 'appearanceLogo', 'appearanceHeroImage',
        'appearanceEmptyImage', 'appearance404Image', 'appearanceCustomCss',
        'appearanceTheme', 'appearanceHeader', 'appearanceMode',
        'appearanceMastheadImage', 'appearanceMastheadSmall', 'appearanceMastheadFit',
        'appearanceMastheadFocus', 'appearanceMastheadPlace', 'appearanceMastheadScope',
        'appearanceFavicon',
    );

    const HEADERS = array('light', 'ink', 'accent');
    const MODES = array('light', 'dark', 'auto');

    /**
     * Thèmes prêts à l'emploi. « palette » : tons neutres en clair et en sombre (null = ceux du thème de base).
     * Appliquer un thème écrit ses valeurs dans les réglages ; logo, nom, illustrations et styles personnalisés restent.
     */
    const THEMES = array(
        'classique' => array(
            'accent' => '', 'accentDark' => '', 'font' => '', 'radius' => '', 'header' => 'light', 'mode' => '',
            'palette' => null, 'hero' => '',
        ),
        'maitre-fou' => array(
            'accent' => '#b91c1c', 'accentDark' => '#f05252', 'font' => '', 'radius' => 'square', 'header' => 'ink', 'mode' => 'light',
            'hero' => 'maitre-fou.webp',
            'palette' => array(
                'light' => array('ink' => '#1a1412', 'ink-2' => '#4a3f37', 'muted' => '#71655a', 'paper' => '#ffffff', 'paper-2' => '#f7f1e7',
                                 'paper-3' => '#eee5d6', 'line' => '#e8dfcf', 'line-strong' => '#d6c7ae', 'header' => '#1a1412'),
                'dark' => array('ink' => '#f4eee6', 'ink-2' => '#d4c9bb', 'muted' => '#a9998a', 'paper' => '#15110f', 'paper-2' => '#1e1915',
                                'paper-3' => '#2a231d', 'line' => '#342b24', 'line-strong' => '#4c4036', 'header' => '#0d0a09'),
            ),
        ),
        'ardoise' => array(
            'accent' => '#2450c8', 'accentDark' => '#7ea2ff', 'font' => '', 'radius' => 'square', 'header' => 'ink', 'mode' => 'light',
            'hero' => '',
            'palette' => array(
                'light' => array('ink' => '#0f172a', 'ink-2' => '#334155', 'muted' => '#5b6678', 'paper' => '#ffffff', 'paper-2' => '#f3f5f8',
                                 'paper-3' => '#e7ebf1', 'line' => '#e1e6ed', 'line-strong' => '#c9d1dc', 'header' => '#111827'),
                'dark' => array('ink' => '#e8edf4', 'ink-2' => '#b9c3d1', 'muted' => '#8d98a8', 'paper' => '#0e131a', 'paper-2' => '#151b24',
                                'paper-3' => '#1d2531', 'line' => '#252f3d', 'line-strong' => '#364256', 'header' => '#0a0e14'),
            ),
        ),
        'atelier' => array(
            'accent' => '#9a4a0c', 'accentDark' => '#e8a05c', 'font' => 'humanist', 'radius' => 'round', 'header' => 'light', 'mode' => 'light',
            'hero' => '',
            'palette' => array(
                'light' => array('ink' => '#231b12', 'ink-2' => '#4f4334', 'muted' => '#76695a', 'paper' => '#fffdf9', 'paper-2' => '#f6f0e6',
                                 'paper-3' => '#ece3d4', 'line' => '#e7ddcd', 'line-strong' => '#d4c5ad', 'header' => '#231b12'),
                'dark' => array('ink' => '#f3ece2', 'ink-2' => '#d2c6b6', 'muted' => '#a79a88', 'paper' => '#17130e', 'paper-2' => '#1f1a13',
                                'paper-3' => '#2a231a', 'line' => '#352c21', 'line-strong' => '#4d4131', 'header' => '#0f0c08'),
            ),
        ),
        'lagon' => array(
            'accent' => '#0b6e86', 'accentDark' => '#4cc4e0', 'font' => 'rounded', 'radius' => 'round', 'header' => 'accent', 'mode' => 'light',
            'hero' => '',
            'palette' => array(
                'light' => array('ink' => '#0f2229', 'ink-2' => '#35505a', 'muted' => '#587079', 'paper' => '#ffffff', 'paper-2' => '#f0f6f7',
                                 'paper-3' => '#e0edef', 'line' => '#d9e7ea', 'line-strong' => '#bad2d7', 'header' => '#0b6e86'),
                'dark' => array('ink' => '#e6f2f4', 'ink-2' => '#b6cdd2', 'muted' => '#87a2a8', 'paper' => '#0b1518', 'paper-2' => '#111d21',
                                'paper-3' => '#18272c', 'line' => '#203238', 'line-strong' => '#2f474e', 'header' => '#0a3d4a'),
            ),
        ),
        'nuit' => array(
            'accent' => '#b45309', 'accentDark' => '#f5a524', 'font' => '', 'radius' => '', 'header' => 'light', 'mode' => 'dark',
            'hero' => '',
            'palette' => array(
                'light' => array('ink' => '#121826', 'ink-2' => '#3a4356', 'muted' => '#5f6a7d', 'paper' => '#ffffff', 'paper-2' => '#f4f5f8',
                                 'paper-3' => '#e8eaf0', 'line' => '#e2e5ec', 'line-strong' => '#cbd0db', 'header' => '#121826'),
                'dark' => array('ink' => '#eef1f6', 'ink-2' => '#c2cad6', 'muted' => '#929cab', 'paper' => '#0c1016', 'paper-2' => '#131922',
                                'paper-3' => '#1a222e', 'line' => '#232c39', 'line-strong' => '#333e4f', 'header' => '#080b10'),
            ),
        ),
    );

    const FONTS = array(
        'system'  => 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
        'rounded' => 'ui-rounded, "SF Pro Rounded", "Nunito", "Varela Round", system-ui, sans-serif',
        'serif'   => 'Georgia, Cambria, "Times New Roman", Times, serif',
        'humanist'=> '"Gill Sans", "Gill Sans MT", Calibri, "Trebuchet MS", sans-serif',
        'mono'    => 'ui-monospace, "Cascadia Code", "Source Code Pro", Menlo, Consolas, monospace',
    );

    const RADII = array('square' => array(2, 4, 6), 'default' => array(6, 10, 14), 'round' => array(10, 16, 24));

    const IMAGE_KEYS = array('appearanceLogo', 'appearanceFavicon', 'appearanceHeroImage', 'appearanceEmptyImage', 'appearance404Image');
    const FAVICON_SIZE = 192; // pixels : un multiple de 48, la taille que Google demande pour l'icône des résultats
    const IMAGE_MAX = 1400; // pixels, plus grand côté

    /**
     * Bannière du haut de page : une grande image aux couleurs de l'annuaire, au-dessus ou au-dessous de l'en-tête,
     * quel que soit le thème. « Image » : la bannière ; « Small » : une version pour téléphone, facultative.
     * Présentation : « cover » (bande sur toute la largeur de la fenêtre, recadrée si besoin) ou « whole »
     * (image entière, jamais agrandie, les côtés de la bande prolongent les couleurs de ses bords).
     * Les noms évitent le mot anglais des bloqueurs de publicité.
     */
    const MASTHEAD_KEYS = array('appearanceMastheadImage', 'appearanceMastheadSmall');
    const MASTHEAD_MAX = array('appearanceMastheadImage' => 2000, 'appearanceMastheadSmall' => 900); // largeur, pixels
    const MASTHEAD_MAX_HEIGHT = 1200;
    const MASTHEAD_LIGHT = 800;  // largeur de la copie allégée servie aux petits écrans
    const MASTHEAD_FITS = array('cover', 'whole');
    const MASTHEAD_FOCUS = array('center' => 'center', 'left' => 'left center', 'right' => 'right center',
                                 'top' => 'center top', 'bottom' => 'center bottom');
    const MASTHEAD_PLACES = array('top', 'under');
    const MASTHEAD_SCOPES = array('all', 'home');

    /**
     * Enregistre une image envoyée depuis l'administration : contrôlée, réduite si besoin
     * et réencodée en WebP (aucun fichier envoyé n'est conservé tel quel).
     * Retourne le nom du fichier dans uploads/appearance/, ou lève une exception.
     */
    public static function storeImage($tmpPath, $key)
    {
        $masthead = in_array($key, self::MASTHEAD_KEYS, true);
        if (!$masthead && !in_array($key, self::IMAGE_KEYS, true) || !is_uploaded_file($tmpPath) && !is_file($tmpPath)) {
            throw new Exception('appearance_error_upload');
        }
        if (filesize($tmpPath) > 3 * 1024 * 1024) {
            throw new Exception('appearance_error_size');
        }
        $info = @getimagesize($tmpPath);
        $loaders = array(IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_JPEG => 'imagecreatefromjpeg',
                         IMAGETYPE_WEBP => 'imagecreatefromwebp', IMAGETYPE_GIF => 'imagecreatefromgif');
        if (!$info || !isset($loaders[$info[2]])) {
            throw new Exception('appearance_error_format');
        }
        $src = @call_user_func($loaders[$info[2]], $tmpPath);
        if (!$src) {
            throw new Exception('appearance_error_format');
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $ratio = $masthead
            ? min(1, self::MASTHEAD_MAX[$key] / $w, self::MASTHEAD_MAX_HEIGHT / $h)
            : min(1, self::IMAGE_MAX / max($w, $h));
        $nw = max(1, (int) round($w * $ratio));
        $nh = max(1, (int) round($h * $ratio));
        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $dir = CODE_ROOT_DIR . 'uploads/appearance/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = strtolower(preg_replace('/[^a-z0-9]/i', '', substr($key, 10))) . '-' . bin2hex(random_bytes(6));
        if ($key === 'appearanceFavicon') {
            // Icône du site : un carré en PNG (lu par tous les navigateurs), l'image entière sur fond transparent.
            // Jamais agrandie : 192 px si l'image le permet, sinon le plus grand multiple de 48 qu'elle remplit.
            $side = max($nw, $nh);
            $size = $side >= self::FAVICON_SIZE ? self::FAVICON_SIZE : ($side >= 48 ? $side - $side % 48 : $side);
            $scale = $size / $side;
            $fw = max(1, (int) round($nw * $scale));
            $fh = max(1, (int) round($nh * $scale));
            $icon = imagecreatetruecolor($size, $size);
            imagealphablending($icon, false);
            imagesavealpha($icon, true);
            imagefill($icon, 0, 0, imagecolorallocatealpha($icon, 0, 0, 0, 127));
            imagecopyresampled($icon, $dst, (int) floor(($size - $fw) / 2), (int) floor(($size - $fh) / 2), 0, 0, $fw, $fh, $nw, $nh);
            $name .= '.png';
            if (!imagepng($icon, $dir . $name, 9)) {
                throw new Exception('appearance_error_upload');
            }
            return $name;
        }
        if ($masthead) {
            // Le nom porte les dimensions et la couleur de chaque bord : la page réserve la place de l'image
            // avant son chargement et prolonge ses bords, sans réglage de plus à tenir à jour.
            $name .= '-' . $nw . 'x' . $nh . '-' . self::edgeTone($dst, 0) . '-' . self::edgeTone($dst, $nw - 1);
            if ($nw > self::MASTHEAD_LIGHT + 100) {
                $lh = max(1, (int) round($nh * self::MASTHEAD_LIGHT / $nw));
                $light = imagecreatetruecolor(self::MASTHEAD_LIGHT, $lh);
                imagealphablending($light, false);
                imagesavealpha($light, true);
                imagecopyresampled($light, $dst, 0, 0, 0, 0, self::MASTHEAD_LIGHT, $lh, $nw, $nh);
                if (!imagewebp($light, $dir . $name . '-w' . self::MASTHEAD_LIGHT . '.webp', 82)) {
                    throw new Exception('appearance_error_upload');
                }
            }
        }
        $name .= '.webp';
        $ok = imagewebp($dst, $dir . $name, $masthead ? 84 : 88);
        if (!$ok) {
            throw new Exception('appearance_error_upload');
        }
        return $name;
    }

    /** Couleur moyenne d'un bord vertical de l'image (« rrggbb »), ou « x » si ce bord est surtout transparent */
    private static function edgeTone($img, $x)
    {
        $h = imagesy($img);
        $w = imagesx($img);
        $step = max(1, (int) floor($h / 48));
        $sum = array(0, 0, 0);
        $seen = 0;
        $opaque = 0;
        for ($dx = 0; $dx < 2; $dx++) {
            $cx = max(0, min($w - 1, $x === 0 ? $dx : $x - $dx));
            for ($y = 0; $y < $h; $y += $step) {
                $c = imagecolorat($img, $cx, $y);
                $seen++;
                if ((($c >> 24) & 0x7F) < 64) {
                    $opaque++;
                    $sum[0] += ($c >> 16) & 0xFF;
                    $sum[1] += ($c >> 8) & 0xFF;
                    $sum[2] += $c & 0xFF;
                }
            }
        }
        if ($opaque * 2 < $seen) {
            return 'x';
        }
        return sprintf('%02x%02x%02x', (int) round($sum[0] / $opaque), (int) round($sum[1] / $opaque), (int) round($sum[2] / $opaque));
    }

    /** Supprime une ancienne image d'apparence (seulement dans uploads/appearance/), avec sa copie allégée */
    public static function deleteImage($fileName)
    {
        if (preg_match('#^[a-z0-9_-]+\.(png|jpe?g|webp|gif)$#i', (string) $fileName)) {
            @unlink(CODE_ROOT_DIR . 'uploads/appearance/' . $fileName);
            $file = self::mastheadFile($fileName);
            if ($file && $file['light'] !== '') {
                @unlink(CODE_ROOT_DIR . 'uploads/appearance/' . $file['light']);
            }
        }
    }

    /** Lit le nom d'une image de bannière : dimensions, couleur des bords, copie allégée. Null si le nom n'en est pas un. */
    private static function mastheadFile($name)
    {
        if (!preg_match('#^(masthead[a-z]+-[0-9a-f]{12}-(\d{1,4})x(\d{1,4})-([0-9a-f]{6}|x)-([0-9a-f]{6}|x))\.webp$#', (string) $name, $m)) {
            return null;
        }
        $w = (int) $m[2];
        return array(
            'name' => $name, 'w' => $w, 'h' => (int) $m[3],
            'left' => $m[4] === 'x' ? '' : '#' . $m[4], 'right' => $m[5] === 'x' ? '' : '#' . $m[5],
            'light' => $w > self::MASTHEAD_LIGHT + 100 ? $m[1] . '-w' . self::MASTHEAD_LIGHT . '.webp' : '',
        );
    }

    /** Valeurs retenues pour les choix de la bannière (une valeur inconnue ou vide donne le premier choix) */
    public static function mastheadChoices($settings = null)
    {
        $s = $settings ?: self::settings();
        return array(
            'fit' => in_array($s['appearanceMastheadFit'], self::MASTHEAD_FITS, true) ? $s['appearanceMastheadFit'] : 'cover',
            'focus' => isset(self::MASTHEAD_FOCUS[$s['appearanceMastheadFocus']]) ? $s['appearanceMastheadFocus'] : 'center',
            'place' => in_array($s['appearanceMastheadPlace'], self::MASTHEAD_PLACES, true) ? $s['appearanceMastheadPlace'] : 'top',
            'scope' => in_array($s['appearanceMastheadScope'], self::MASTHEAD_SCOPES, true) ? $s['appearanceMastheadScope'] : 'all',
        );
    }

    /**
     * Bannière à afficher, prête pour le gabarit includes/masthead.tpl, ou null s'il n'y en a pas.
     * L'image principale est servie en deux largeurs (srcset) ; la version pour téléphone, si elle existe,
     * la remplace sous 640 px (élément <picture>).
     */
    public static function masthead($settings = null)
    {
        $s = $settings ?: self::settings();
        $main = self::mastheadFile($s['appearanceMastheadImage']);
        if (!$main) {
            return null;
        }
        $url = function ($name) {
            return AppRouter::getResourceUrl('/uploads/appearance/' . $name);
        };
        $c = self::mastheadChoices($s);
        $out = $c + array(
            'src' => $url($main['name']), 'w' => $main['w'], 'h' => $main['h'],
            'srcset' => $main['light'] !== '' ? $url($main['light']) . ' ' . self::MASTHEAD_LIGHT . 'w, ' . $url($main['name']) . ' ' . $main['w'] . 'w' : '',
            'sizes' => $c['fit'] === 'whole' ? '(min-width: ' . $main['w'] . 'px) ' . $main['w'] . 'px, 100vw' : '100vw',
            'small' => null,
        );
        $style = '--masthead-w:' . $main['w'] . 'px;--masthead-pos:' . self::MASTHEAD_FOCUS[$c['focus']] . ';';
        if ($main['left'] !== '') {
            $style .= '--masthead-left:' . $main['left'] . ';';
        }
        if ($main['right'] !== '') {
            $style .= '--masthead-right:' . $main['right'] . ';';
        }
        $out['style'] = $style;
        $small = self::mastheadFile($s['appearanceMastheadSmall']);
        if ($small) {
            $out['small'] = array('src' => $url($small['name']), 'w' => $small['w'], 'h' => $small['h']);
        }
        return $out;
    }

    /** Thème courant (identifiant connu) ou 'classique' */
    public static function themeId($settings = null)
    {
        $s = $settings ?: self::settings();
        return isset(self::THEMES[$s['appearanceTheme']]) ? $s['appearanceTheme'] : 'classique';
    }

    /** Réglages qu'écrit l'application d'un thème (retouches remises aux valeurs du thème) */
    public static function themeSettings($id)
    {
        if (!isset(self::THEMES[$id])) {
            return array();
        }
        $t = self::THEMES[$id];
        return array(
            'appearanceTheme' => $id,
            'appearanceAccent' => $t['accent'],
            'appearanceAccentDark' => $t['accentDark'],
            'appearanceFont' => $t['font'],
            'appearanceRadius' => $t['radius'],
            'appearanceHeader' => $t['header'],
            'appearanceMode' => $t['mode'],
        );
    }

    /** Illustration d'accueil fournie par le thème, quand le propriétaire n'en a pas envoyé */
    public static function themeHero($settings = null)
    {
        $t = self::THEMES[self::themeId($settings)];
        return $t['hero'] !== '' ? '/templates/arfooo/images/themes/' . $t['hero'] : '';
    }

    /** Couleurs d'aperçu d'un thème pour sa vignette dans l'administration */
    public static function themePreview($id)
    {
        $t = self::THEMES[$id];
        $dark = $t['mode'] === 'dark';
        $base = $dark
            ? array('ink' => '#f3f5fa', 'ink-2' => '#c9cfdd', 'paper' => '#12141c', 'paper-2' => '#181b26', 'line' => '#2a2f40', 'header' => '#0c0e14')
            : array('ink' => '#161a26', 'ink-2' => '#414858', 'paper' => '#ffffff', 'paper-2' => '#f7f9fd', 'line' => '#e2e8f2', 'header' => '#161a26');
        $pal = $t['palette'] ? $t['palette'][$dark ? 'dark' : 'light'] : $base;
        $accent = $dark ? ($t['accentDark'] ?: '#ff6b57') : ($t['accent'] ?: '#dc3626');
        $onAccent = self::readableOn($accent, '#ffffff') ? '#ffffff' : '#1c1917';
        if ($t['header'] === 'ink') {
            $headerBg = $pal['header'];
            $headerInk = '#f4f1ec';
        } elseif ($t['header'] === 'accent') {
            $headerBg = $accent;
            $headerInk = $onAccent;
        } else {
            $headerBg = $pal['paper'];
            $headerInk = $pal['ink'];
        }
        $font = isset(self::FONTS[$t['font']]) ? self::FONTS[$t['font']] : self::FONTS['system'];
        $radius = isset(self::RADII[$t['radius']]) ? self::RADII[$t['radius']][1] : 10;
        return array(
            'paper' => $pal['paper'], 'paper2' => $pal['paper-2'], 'ink' => $pal['ink'], 'ink2' => $pal['ink-2'],
            'line' => $pal['line'], 'accent' => $accent, 'onAccent' => $onAccent,
            'cta' => $t['header'] === 'accent' ? $onAccent : $accent,
            'headerBg' => $headerBg, 'headerInk' => $headerInk, 'headerLine' => $t['header'] === 'light' ? $pal['line'] : $headerBg,
            'font' => str_replace('"', "'", $font), 'radius' => $radius, 'hero' => $t['hero'] !== '',
        );
    }

    public static function settings()
    {
        $all = Config::getAll();
        $out = array();
        foreach (self::KEYS as $k) {
            $out[$k] = isset($all[$k]) ? (string) $all[$k] : '';
        }
        return $out;
    }

    /**
     * Variables CSS et styles personnalisés à placer dans <style> après la feuille du thème
     */
    public static function css()
    {
        $s = self::settings();
        $root = array();
        $dark = array();
        $theme = self::THEMES[self::themeId($s)];

        // Tons neutres du thème (fond, texte, filets), en clair et en sombre
        if ($theme['palette']) {
            foreach (array('light' => &$root, 'dark' => &$dark) as $mode => &$target) {
                $pal = $theme['palette'][$mode];
                foreach (array('ink', 'ink-2', 'paper', 'paper-2', 'paper-3', 'line', 'line-strong') as $k) {
                    $target['--' . $k] = $pal[$k];
                }
                $target['--color-text-muted'] = $pal['muted'];
            }
            unset($target);
        }

        $accent = self::hex($s['appearanceAccent']);
        if ($accent) {
            $root['--accent'] = $accent;
            $root['--accent-strong'] = self::mix($accent, '#000000', 0.14);
            $root['--accent-link'] = self::readableOn($accent, '#ffffff') ? self::mix($accent, '#000000', 0.08) : self::mix($accent, '#000000', 0.35);
            $root['--accent-soft'] = self::mix($accent, '#ffffff', 0.88);
            $root['--on-accent'] = self::readableOn($accent, '#ffffff') ? '#ffffff' : '#1c1917';
            $root['--color-primary'] = $accent;
            // Un thème peut donner aux boutons principaux une couleur d'action à part (l'orange du thème Marché) :
            // l'accent choisi dans l'administration la remplace aussi.
            $root['--action'] = $accent;
            $root['--action-strong'] = $root['--accent-strong'];
            $root['--on-action'] = $root['--on-accent'];
            $root += self::heroVars(self::readableOn($accent, '#ffffff') ? $accent : self::mix($accent, '#000000', 0.35));
        }
        $accentDark = self::hex($s['appearanceAccentDark']);
        if (!$accentDark && $accent) {
            // Accent du mode sombre déduit de l'accent : éclairci jusqu'à rester lisible comme texte (4,5:1),
            // sur le fond sombre comme sur son propre fond teinté (compteurs, pastilles). L'éclaircissement
            // fixe de 22 % donnait 4,07:1 pour un rouge soutenu, et 3,4:1 sur le fond teinté.
            $accentDark = self::mix($accent, '#ffffff', 0.22);
            for ($i = 0; $i < 12 && self::contrast($accentDark, self::mix($accentDark, '#171513', 0.82)) < 4.6; $i++) {
                $accentDark = self::mix($accentDark, '#ffffff', 0.08);
            }
        }
        if ($accentDark) {
            $dark['--accent'] = $accentDark;
            $dark['--accent-strong'] = self::mix($accentDark, '#ffffff', 0.18);
            $dark['--accent-link'] = self::mix($accentDark, '#ffffff', 0.18);
            $dark['--accent-soft'] = self::mix($accentDark, '#171513', 0.82);
            $dark['--on-accent'] = self::readableOn($accentDark, '#ffffff') ? '#ffffff' : '#1c1917';
            $dark['--color-primary'] = $accentDark;
            $dark['--action'] = $accentDark;
            $dark['--action-strong'] = $dark['--accent-strong'];
            $dark['--on-action'] = $dark['--on-accent'];
            $dark += self::heroVars(self::mix($accentDark, '#000000', self::readableOn($accentDark, '#ffffff') ? 0.2 : 0.55));
        }
        if (isset(self::FONTS[$s['appearanceFont']]) && $s['appearanceFont'] !== 'system') {
            $root['--font-family'] = self::FONTS[$s['appearanceFont']];
        }
        if (isset(self::RADII[$s['appearanceRadius']]) && $s['appearanceRadius'] !== 'default') {
            list($sm, $md, $lg) = self::RADII[$s['appearanceRadius']];
            $root['--radius-sm'] = $sm . 'px';
            $root['--radius'] = $md . 'px';
            $root['--radius-lg'] = $lg . 'px';
        }

        $css = '';
        if ($root) {
            $css .= ':root{' . self::decl($root) . '}';
        }
        if ($dark) {
            $css .= '[data-theme="dark"]{' . self::decl($dark) . '}';
        }
        // Sans couleur choisie, l'en-tête « Couleur d'accent » prend l'accent du thème public (theme.json : accent,
        // accentDark), et non plus le rouge d'arfooo écrit en dur (Marché et Minuit avaient un en-tête rouge)
        $folder = Theme::info((string) Config::get('templateName'));
        $css .= self::headerCss($s, $theme, $accent ?: ($folder['accent'] ?: '#dc3626'), $accentDark ?: ($folder['accentDark'] ?: '#ff6b57'));
        $custom = self::cleanCss($s['appearanceCustomCss']);
        if ($custom !== '') {
            $css .= "\n/* Styles personnalisés (Apparence) */\n" . $custom;
        }
        return $css;
    }

    /**
     * Bandeau d'accueil plein d'un thème (le bleu du thème Marché) : il prend la couleur d'accent choisie.
     * Le bouton principal du bandeau passe alors en blanc, pour ne pas se confondre avec le fond.
     */
    private static function heroVars($bg)
    {
        return array(
            '--hero-bg' => $bg,
            '--hero-shape' => self::mix($bg, '#ffffff', 0.07),
            '--hero-sun' => self::mix($bg, '#ffffff', 0.2),
            '--hero-mark' => '#ffffff',
            '--hero-action' => '#ffffff',
            '--hero-action-strong' => self::mix($bg, '#ffffff', 0.86),
            '--on-hero-action' => $bg,
        );
    }

    /**
     * Style d'en-tête : clair (celui du thème), bande sombre, ou couleur d'accent.
     * Les tons sont redéfinis dans l'en-tête seulement : marque, menu, boutons et tiroir mobile suivent d'eux-mêmes.
     */
    private static function headerCss($s, $theme, $accent, $accentDark)
    {
        $style = in_array($s['appearanceHeader'], self::HEADERS, true) ? $s['appearanceHeader'] : $theme['header'];
        if ($style === 'ink') {
            $light = $theme['palette'] ? $theme['palette']['light']['header'] : '#1c1917';
            $darkBg = $theme['palette'] ? $theme['palette']['dark']['header'] : '#0f0d0c';
            $vars = function ($bg) {
                return array(
                    '--paper' => $bg, '--paper-2' => self::mix($bg, '#ffffff', 0.09), '--paper-3' => self::mix($bg, '#ffffff', 0.16),
                    '--ink' => '#f4f1ec', '--ink-2' => '#d9d3cb', '--color-text-muted' => '#b4aca2',
                    '--line' => 'rgba(255,255,255,.13)', '--line-strong' => 'rgba(255,255,255,.24)',
                );
            };
            return '#top1.site-header{' . self::decl($vars($light)) . 'border-bottom-color:transparent}'
                 . '[data-theme="dark"] #top1.site-header{' . self::decl($vars($darkBg)) . 'border-bottom-color:var(--line)}';
        }
        if ($style === 'accent') {
            $vars = function ($bg) {
                $white = self::readableOn($bg, '#ffffff');
                $on = $white ? '#ffffff' : '#1c1917';
                $soft = $white ? 'rgba(255,255,255,' : 'rgba(28,25,23,';
                return array(
                    '--paper' => $bg, '--paper-2' => self::mix($bg, $white ? '#000000' : '#ffffff', 0.12),
                    '--paper-3' => self::mix($bg, $white ? '#000000' : '#ffffff', 0.2),
                    '--ink' => $on, '--ink-2' => $soft . '.88)', '--color-text-muted' => $soft . '.74)',
                    '--line' => $soft . '.22)', '--line-strong' => $soft . '.34)',
                    '--accent' => $on, '--accent-strong' => $on, '--on-accent' => $bg,
                );
            };
            return '#top1.site-header{' . self::decl($vars($accent)) . 'border-bottom-color:transparent}'
                 . '[data-theme="dark"] #top1.site-header{' . self::decl($vars($accentDark)) . 'border-bottom-color:transparent}'
                 . '#top1.site-header #menutop2 li#add a:hover{opacity:.9}';
        }
        return '';
    }

    /**
     * Les styles personnalisés ne doivent jamais pouvoir fermer la balise <style> ni charger un script
     */
    public static function cleanCss($css)
    {
        $css = (string) $css;
        $css = str_ireplace(array('</style', '<script', '<!--', '-->', 'javascript:', 'expression('), '', $css);
        return trim(str_replace('<', '', $css));
    }

    public static function hex($value)
    {
        $value = trim((string) $value);
        if (preg_match('/^#([0-9a-f]{3})$/i', $value, $m)) {
            $value = '#' . $m[1][0] . $m[1][0] . $m[1][1] . $m[1][1] . $m[1][2] . $m[1][2];
        }
        return preg_match('/^#[0-9a-f]{6}$/i', $value) ? strtolower($value) : '';
    }

    private static function rgb($hex)
    {
        return array(hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2)));
    }

    /** Mélange $a avec $b, $t = part de $b (0 à 1) */
    public static function mix($a, $b, $t)
    {
        $x = self::rgb($a);
        $y = self::rgb($b);
        $r = array();
        for ($i = 0; $i < 3; $i++) {
            $r[] = max(0, min(255, (int) round($x[$i] * (1 - $t) + $y[$i] * $t)));
        }
        return sprintf('#%02x%02x%02x', $r[0], $r[1], $r[2]);
    }

    private static function luminance($hex)
    {
        $c = array();
        foreach (self::rgb($hex) as $v) {
            $v /= 255;
            $c[] = $v <= 0.03928 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
        }
        return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
    }

    /** Contraste entre deux couleurs, de 1 (identiques) à 21 (noir sur blanc) */
    public static function contrast($a, $b)
    {
        $l1 = self::luminance($a);
        $l2 = self::luminance($b);
        return (max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05);
    }

    /** Vrai si le texte $fg est lisible sur le fond $bg (contraste au moins 4,5:1) */
    public static function readableOn($bg, $fg)
    {
        return self::contrast($bg, $fg) >= 4.5;
    }

    private static function decl($vars)
    {
        $out = '';
        foreach ($vars as $k => $v) {
            $out .= $k . ':' . $v . ';';
        }
        return $out;
    }

    /**
     * Nom de l'annuaire en deux parties, tel que l'en-tête l'affiche : celui réglé dans Apparence,
     * sinon le nom livré avec le script (fichier de langue). Texte brut, à échapper avant affichage.
     * @return array array(première partie, seconde partie en gras)
     */
    public static function brandParts()
    {
        $s = self::settings();
        $a = trim($s['appearanceBrandA']);
        $b = trim($s['appearanceBrandB']);
        if ($a === '' && $b === '') {
            return array(_t('includesHeader_brand_a'), _t('includesHeader_brand_b'));
        }
        return array($a, $b);
    }

    /**
     * Nom court de l'annuaire, en texte brut : celui réglé dans Apparence (les deux parties collées, comme dans
     * l'en-tête), sinon le titre du site (Réglages), sinon le nom livré avec le script. Sert au libellé des
     * paiements (Stripe, PayPal) et à og:site_name.
     */
    public static function brandName()
    {
        $s = self::settings();
        // Parties collées telles quelles : l'espace que l'administrateur a pu mettre entre elles reste
        $brand = trim($s['appearanceBrandA'] . $s['appearanceBrandB']);
        if ($brand !== '') {
            return $brand;
        }
        $title = trim(html_entity_decode((string) Config::get('siteTitle'), ENT_QUOTES, 'UTF-8'));
        if ($title !== '') {
            return $title;
        }
        return _t('includesHeader_brand_a') . _t('includesHeader_brand_b');
    }

    /**
     * Couleur de fond des pages, en clair et en sombre, pour la balise theme-color (barre du navigateur sur
     * téléphone). Dans l'ordre où le navigateur les applique : palette du thème d'Apparence, feuille du thème
     * public (css/theme.css d'un thème enfant), feuille du thème de base, puis les valeurs du thème de base.
     * @return array array('light' => '#rrggbb', 'dark' => '#rrggbb')
     */
    public static function paperColors()
    {
        $colors = array('light' => '', 'dark' => '');
        $theme = self::THEMES[self::themeId()];
        if ($theme['palette']) {
            $colors['light'] = $theme['palette']['light']['paper'];
            $colors['dark'] = $theme['palette']['dark']['paper'];
        }
        $name = basename((string) Config::get('templateName'));
        $info = Theme::info($name);
        $sheets = array();
        if ($info['hasThemeCss']) {
            $sheets[] = CODE_ROOT_DIR . 'templates/' . $name . '/css/theme.css';
        }
        $sheets[] = CODE_ROOT_DIR . 'templates/' . (!empty($info['parent']) ? basename($info['parent']) : $name) . '/css/style.css';
        foreach ($sheets as $file) {
            if (($colors['light'] !== '' && $colors['dark'] !== '') || !is_file($file)) {
                continue;
            }
            $css = (string) file_get_contents($file);
            $blocks = array('light' => '/^:root\s*\{([^}]*)\}/m', 'dark' => '/^\[data-theme="dark"\]\s*\{([^}]*)\}/m');
            foreach ($blocks as $mode => $pattern) {
                if ($colors[$mode] === '' && preg_match($pattern, $css, $m)
                    && preg_match('/--paper\s*:\s*(#[0-9a-f]{3,6})\s*;/i', $m[1], $p)) {
                    $colors[$mode] = self::hex($p[1]);
                }
            }
        }
        return array('light' => $colors['light'] ?: '#ffffff', 'dark' => $colors['dark'] ?: '#12141c');
    }
}
