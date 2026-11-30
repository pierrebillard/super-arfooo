<?php
/**
 * Super Arfooo - administration : publicités (codes HTML appelés « critères ») et leurs emplacements
 * sur chaque type de page
 *
 * Réécrit en novembre 2026.
 */

class Admin_AdController extends AppController
{
    /** Pages dont les emplacements se règlent ; valeur : réglage du nombre de fiches affichées */
    private static $pages = array(
        "news" => "maxNewsCount", "topHits" => "maxTopHitsCount", "topNotes" => "maxTopNotesCount",
        "topRank" => "maxTopRankCount", "topReferrers" => "maxTopReferrersCount", "search" => "sitesPerPageInSearch",
        "contact" => null, "error404" => null, "allcategories" => null, "index" => null,
        "predefineCategory" => null, "predefineSite" => null, "predefineKeyword" => null, "predefineTag" => null,
    );

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Tous les codes de publicité */
    function indexAction()
    {
        $this->set("adCriterias", $this->adCriteria->findAll((new Criteria())->addOrder("name")));
    }

    /** Emplacements réglés pour une page (réponse JSON) */
    function getAdsOnPageAction()
    {
        $this->viewClass = "JsonView";
        $this->set($this->ad->getAdsOnPage($this->request->page));
    }

    /** Réglage des emplacements d'une page */
    function inAction($page)
    {
        if (!array_key_exists($page, self::$pages)) {
            $this->return404();
        }
        $setting = self::$pages[$page];
        $this->set("itemsPerPage", $setting ? Config::get($setting) : 0);
        $this->set("adCriterias", $this->adCriteria->getSelectList());
        $this->set("adPage", $page);
        // Nom de la page dans la langue de l'administration (adPageName_news...), sinon son nom technique
        $name = _t("adPageName_" . $page);
        $this->set("adPageDescription", $name !== "adPageName_" . $page ? $name : str_replace("_", " ", NameTool::underscore($page)));

        // Pages à gabarit propre (prédéfinitions, accueil)
        if (strpos($page, "predefine") === 0 || $page == "index") {
            if ($page == "predefineKeyword") {
                $this->set("adPage2", "predefineLetter");
            }
            $this->viewFile = "pages/" . $page;
        }
    }

    function saveNewCriteriaAction()
    {
        $criteria = new AdCriteriaRecord();
        $criteria->name = $this->request->name;
        $criteria->htmlContent = $this->request->htmlContent;
        $criteria->save();
        Cacher::getInstance()->clean("tag", array("adCriteria"));
        $this->redirect($this->moduleLink());
    }

    function editCriteriaAction($adCriterionId)
    {
        $criteria = $this->adCriteria->findByPk($adCriterionId);
        if (empty($criteria)) {
            return $this->return404();
        }
        $this->set("adCriteria", $criteria);
    }

    function saveAdCriteriaEditAction($adCriterionId)
    {
        $this->adCriteria->updateByPk($this->request->getArray(array("name", "htmlContent")), $adCriterionId);
        Cacher::getInstance()->clean("tag", array("adCriteria"));
        $this->redirect($this->moduleLink());
    }

    /** Suppression d'un code ; ses emplacements disparaissent avec lui */
    function deleteCriteriaAction($adCriterionId)
    {
        $this->adCriteria->delByPk($adCriterionId);
        Cacher::getInstance()->clean("tag", array("adCriteria", "ad"));
        $this->redirect($this->moduleLink());
    }

    /**
     * Code choisi pour un emplacement (réponse JSON). Choisir une prédéfinition règle aussi
     * l'emplacement général sur « prédéfinition ».
     */
    function updateAction()
    {
        $this->viewClass = "JsonView";
        $data = $this->request->getArray(array("place", "page", "adCriterionId"));
        $this->ad->setAdOnPage($data);
        if ($data['place'] == "predefine") {
            $data['place'] = "general";
            $this->ad->setAdOnPage($data);
        }
        Cacher::getInstance()->clean("tag", array("ad"));
        $this->set("result", true);
        $this->set("message", _t("Saved"));
    }
}
