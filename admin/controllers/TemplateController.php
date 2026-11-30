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

    /** Thèmes installés, l'aperçu en cours est annulé */
    function indexAction()
    {
        setcookie("previewTemplateName", false, 0, "/");
        $this->set("alltemplates", $this->installedTemplates());
        // Nom et description de chaque thème (theme.json), affichés à côté du nom de son dossier
        $list = array();
        foreach ($this->installedTemplates() as $folder) {
            $t = Theme::info($folder);
            $list[] = array('folder' => $folder, 'name' => $t['name'], 'description' => $t['description']);
        }
        $this->set("themesList", $list);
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
        if (in_array($name, $this->installedTemplates(), true)) {
            $this->setting->set("templateName", $name);
            Cacher::getInstance()->clean("tag", array("setting"));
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
