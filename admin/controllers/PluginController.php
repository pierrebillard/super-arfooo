<?php
/**
 * Super Arfooo - administration : plugins installés (dossiers de plugins/) et leurs fonctions
 *
 * Réécrit en novembre 2026.
 */

class Admin_PluginController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Noms des dossiers de plugins/ */
    function getAvailablePlugins()
    {
        $plugins = array();
        foreach (new DirectoryIterator(CODE_ROOT_DIR . 'plugins/') as $entry) {
            if (!$entry->isDot() && $entry->isDir()) {
                $plugins[] = $entry->getFilename();
            }
        }
        return $plugins;
    }

    function indexAction()
    {
        $this->set("plugins", $this->getAvailablePlugins());
    }

    /** Description (info.txt) et fonctions (functions.xml) d'un plugin */
    function editAction($pluginName)
    {
        $dir = CODE_ROOT_DIR . "plugins/" . basename((string) $pluginName) . "/";

        $description = is_file($dir . "info.txt") ? file_get_contents($dir . "info.txt") : "";

        $functions = array();
        if (is_file($dir . "functions.xml")) {
            $xml = @simplexml_load_string(file_get_contents($dir . "functions.xml"), 'SimpleXMLElement', LIBXML_NONET);
            // (un fichier abîmé arrêtait la page sur une exception)
            if ($xml) {
                foreach ($xml->function as $function) {
                    $functions[] = array(
                        "action" => (string) $function->action,
                        "description" => (string) $function->description,
                    );
                }
            }
        }
        $this->set("pluginDescription", $description);
        $this->set("pluginFunctions", $functions);
    }
}
