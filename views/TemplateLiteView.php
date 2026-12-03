<?php
/**
 * Super Arfooo - affichage par gabarit (moteur Template Lite, bibliothèque sous licence LGPL)
 *
 * Réécrit en novembre 2026.
 * Gabarit : <dossier de la partie du site>templates/<thème>/<contrôleur>/<action ou viewFile>.tpl ;
 * thème enfant (theme.json, clé parent) : les fichiers absents viennent du thème parent.
 * Toutes les variables du contrôleur sont échappées (htmlspecialchars) avant d'arriver au gabarit.
 * Dossiers des gabarits compilés créés en 0755 (l'ancien code les ouvrait en écriture à tous, 0777).
 */
class TemplateLiteView extends View
{
    /** @var Template_Lite */
    protected $templateLite;
    protected $viewFile;
    protected $vars;
    protected $debug = false;
    protected $templateName;

    public function __construct()
    {
        require_once(Config::get("COMPONENTS_PATH") . "template_lite/class.template.php");
        $this->templateLite = new Template_Lite();
        $this->templateLite->debugging = $this->debug;
        $this->templateName = Config::get("templateName");
    }

    public function render($controller)
    {
        $tpl = $this->templateLite;
        $templatesDir = CODE_ROOT_DIR . $controller->localDir . "templates/";

        // Thème choisi, ou thème par défaut s'il n'existe pas dans cette partie du site
        $templateName = $this->templateName;
        if (!is_dir($templatesDir . $templateName)) {
            $templateName = Config::get("DEFAULT_TEMPLATE_NAME");
        }
        $tpl->template_dir = $templatesDir . $templateName;

        // Thème parent éventuel
        $tpl->parent_template_dir = "";
        $parentName = "";
        $themeInfo = Theme::info($templateName, $controller->localDir);
        if (!empty($themeInfo['parent']) && $themeInfo['parent'] !== $templateName
            && is_dir($templatesDir . basename($themeInfo['parent']))) {
            $parentName = basename($themeInfo['parent']);
            $tpl->parent_template_dir = $templatesDir . $parentName;
        }
        $tpl->assign("parentTemplateName", $parentName);
        // Fichiers communs (jQuery, drapeaux, icônes) : ceux du parent quand le thème est un enfant
        $tpl->assign("assetTemplateName", $parentName !== "" ? $parentName : $templateName);
        $tpl->assign("themeInfo", $themeInfo);

        $tpl->compile_dir = CODE_ROOT_DIR . "compiled/" . $controller->localDir . $templateName . "_template/" . Config::get("language");
        if (!is_dir($tpl->compile_dir)) {
            @mkdir($tpl->compile_dir, 0755, true);
        }

        $tpl->assign("setting", Config::getAll());
        $tpl->assign("display", Display::getAll());
        $tpl->assign("templateName", $templateName);
        $tpl->assign("controllerAction", $controller->action);
        $tpl->assign("controllerName", $controller->name);
        $tpl->assign(array_map_recursive("htmlspecialchars", $controller->viewVars));
        $tpl->assign("action", $controller->action);
        $tpl->assign("sessionLifeTime", ini_get('session.gc_maxlifetime'));
        // Lien « Mentions légales » du pied de page public : seulement quand le texte est rédigé
        if ($controller->localDir === "") {
            $tpl->assign("hasLegalNotice", Model::factoryInstance('customMessage')->hasLegalNotice());
            $tpl->assign("hasAboutPage", Model::factoryInstance('customMessage')->hasAboutPage());
            $tpl->assign("hasPartners", PartnerModel::onPage() && Model::factoryInstance('partner')->hasVisible());
            $tpl->assign("hasGuides", Model::factoryInstance('guide')->hasPublished());
            // Blog et articles invités (1.6.0) : liens du pied de page dès la première page publiée
            $tpl->assign("hasBlog", Model::factoryInstance('guide')->hasPublished('blog'));
            $tpl->assign("hasArticles", Model::factoryInstance('guide')->hasPublished('article'));
        }
        // Administration : pastille sur « Système » quand une nouvelle version est publiée (fichier de version gardé
        // 24 heures par UpdateChecker, même en cas d'échec : au plus une requête par jour)
        if ($controller->localDir === "admin/" && Session::getInstance()->get("role") == "administrator") {
            $latest = UpdateChecker::latest();
            $tpl->assign("updateBadge", $latest && $latest['isNewer']);
        }

        $page = $controller->viewFile ? $controller->viewFile : $controller->action;
        $tpl->encode_file_name = false;
        return $tpl->fetch(NameTool::getTemplateFileName($controller->niceName . "/" . $page));
    }
}
