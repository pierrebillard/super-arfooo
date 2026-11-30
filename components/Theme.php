<?php
/**
 * Super Arfooo - Fiche d'identité d'un thème (templates/<nom>/theme.json)
 *
 * Exemple de theme.json pour un thème enfant :
 * {
 *   "name": "Maître Fou",
 *   "version": "1.0.0",
 *   "author": "Super Webmaster",
 *   "parent": "arfooo",
 *   "description": "Habillage Kung Fu",
 *   "preview": "preview.png",
 *   "mode": "dark",
 *   "accent": "#1463e6",
 *   "accentDark": "#6ea8ff"
 * }
 * « mode » (facultatif : "dark" ou "auto") : mode d'ouverture du thème, tant que le réglage d'Apparence est
 * resté sur « celui du thème ». Le visiteur garde son bouton clair / sombre.
 * « accent », « accentDark » (facultatifs, #rrggbb) : couleur d'accent du thème en clair et en sombre, reprise par
 * l'en-tête « Couleur d'accent » de la page Apparence quand aucune couleur n'y est choisie.
 * Un thème enfant ne contient que les fichiers qu'il change (css/theme.css, gabarits, images) :
 * tous les autres viennent du thème parent.
 */
class Theme
{
    private static $cache = array();

    public static function info($templateName, $localDir = "")
    {
        $key = $localDir . '|' . $templateName;
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $info = array('name' => $templateName, 'version' => '', 'author' => '', 'parent' => '',
                      'description' => '', 'preview' => '', 'mode' => '', 'accent' => '', 'accentDark' => '', 'hasThemeCss' => false);
        $dir = CODE_ROOT_DIR . $localDir . "templates/" . basename($templateName) . "/";
        $file = $dir . "theme.json";
        if (is_file($file)) {
            $json = json_decode((string) file_get_contents($file), true);
            if (is_array($json)) {
                foreach (array('name', 'version', 'author', 'parent', 'description', 'preview') as $k) {
                    if (isset($json[$k]) && is_string($json[$k])) {
                        $info[$k] = $json[$k];
                    }
                }
                if (isset($json['mode']) && in_array($json['mode'], array('dark', 'auto'), true)) {
                    $info['mode'] = $json['mode'];
                }
                foreach (array('accent', 'accentDark') as $k) {
                    if (isset($json[$k]) && is_string($json[$k]) && preg_match('/^#[0-9a-f]{6}$/i', $json[$k])) {
                        $info[$k] = strtolower($json[$k]);
                    }
                }
            }
        }
        // Feuille de styles propre au thème enfant, chargée après celle du parent
        $info['hasThemeCss'] = is_file($dir . "css/theme.css");
        return self::$cache[$key] = $info;
    }
}
