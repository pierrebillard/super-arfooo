<?php
/**
 * Super Arfooo - plugin d'exemple versionTool : version installée du script
 *
 * Réécrit en novembre 2026.
 */

class Plugins_VersionTool_MainController extends AppController
{
    /** Version de référence comparée à la version installée */
    const CHECKED_BASE_VERSION = "1.0.0-beta";

    function indexAction()
    {
    }

    function checkVersionAction()
    {
        $current = $this->installedVersion();
        $this->set("checkedBaseVersion", self::CHECKED_BASE_VERSION);
        // Au moins la version de référence (avant : égalité exacte, toujours fausse pour une bêta)
        $this->set("correctVersion", $current !== "" && version_compare($current, self::CHECKED_BASE_VERSION, ">="));
    }

    function displayCurrentVersionAction()
    {
        $this->set("currentVersion", $this->installedVersion());
    }

    /** $currentVersion de config/version.php */
    private function installedVersion()
    {
        require CODE_ROOT_DIR . "config/version.php";
        return isset($currentVersion) ? $currentVersion : "";
    }
}
