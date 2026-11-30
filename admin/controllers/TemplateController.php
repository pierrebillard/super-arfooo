<?php
/**
 * Super Arfooo - administration : choix du thème (dossiers de templates/) et aperçu
 *
 * Réécrit en novembre 2026.
 */

class Admin_TemplateController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Thèmes installés, en cartes avec leur vignette ; l'aperçu en cours est annulé */
    function indexAction()
    {
        setcookie("previewTemplateName", false, 0, "/");
        $current = (string) Config::get("templateName");
        $list = array();
        foreach ($this->installedTemplates() as $folder) {
            $t = Theme::info($folder);
            $dark = $t['mode'] === 'dark';
            // Thème d'origine (sans theme.json) : nom et description traduits, couleur de templates/arfooo/css/style.css
            $base = $folder === 'arfooo' && $t['name'] === 'arfooo';
            $accent = $dark && $t['accentDark'] !== '' ? $t['accentDark'] : ($t['accent'] !== '' ? $t['accent'] : '#dc3626');
            $list[] = array(
                'folder' => $folder,
                'name' => $base ? _t('templateIndex_base_name') : $t['name'],
                'description' => $base ? _t('templateIndex_base_desc') : $t['description'],
                'preview' => self::previewUrl($folder, $t['preview']),
                'accent' => $accent,
                'dark' => $dark,
                'active' => $folder === $current,
            );
        }
        // Le thème en service d'abord
        usort($list, function ($a, $b) {
            return $b['active'] <=> $a['active'];
        });
        $this->set("themesList", $list);
        $this->set("token", $this->adminFormToken());
        $applied = (string) ($_GET['applied'] ?? '');
        $this->set("appliedName", '');
        foreach ($list as $theme) {
            if ($applied !== '' && $theme['folder'] === $applied) {
                $this->set("appliedName", $theme['name']);
            }
        }
    }

    /**
     * Vignette déclarée dans theme.json (« preview ») : une image du dossier du thème, rien d'autre ;
     * chaîne vide sinon (la carte montre alors un aplat aux couleurs du thème)
     */
    private static function previewUrl($folder, $preview)
    {
        $preview = (string) $preview;
        if ($preview === '' || basename($preview) !== $preview || !preg_match('/\.(png|jpe?g|webp|gif)$/i', $preview)) {
            return '';
        }
        if (!is_file(CODE_ROOT_DIR . 'templates/' . basename($folder) . '/' . $preview)) {
            return '';
        }
        return AppRouter::getResourceUrl('/templates/' . rawurlencode(basename($folder)) . '/' . rawurlencode($preview));
    }

    /**
     * Aperçu d'un thème : cookie lu par AppTemplateLiteView, pour l'administrateur seulement,
     * puis retour à l'accueil de l'annuaire (l'ancienne page y renvoyait par un script)
     */
    function previewAction($previewTemplateName)
    {
        setcookie("previewTemplateName", basename((string) $previewTemplateName), 0, "/");
        $this->redirect(Config::get("siteRootUrl"));
    }

    /**
     * Thème de l'annuaire. Seul un dossier présent dans templates/ est accepté
     * (l'ancien code enregistrait n'importe quel nom, et l'annuaire s'affichait sans gabarits).
     */
    function updateAction()
    {
        $name = (string) $this->request->templateName;
        if ($this->validAdminPost() && in_array($name, $this->installedTemplates(), true)) {
            $this->setting->set("templateName", $name);
            Cacher::getInstance()->clean("tag", array("setting"));
            $this->redirect($this->moduleLink() . "?applied=" . rawurlencode($name));
        }
        $this->redirect($this->moduleLink());
    }

    /** Noms des dossiers de templates/ */
    private function installedTemplates()
    {
        $names = array();
        foreach (new DirectoryIterator(CODE_ROOT_DIR . 'templates') as $entry) {
            if (!$entry->isDot() && $entry->isDir()) {
                $names[] = $entry->getFilename();
            }
        }
        return $names;
    }
}
