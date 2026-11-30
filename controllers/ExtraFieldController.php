<?php
/**
 * Super Arfooo - champs supplémentaires d'une catégorie (formulaire de fiche, recherche)
 *
 * Réécrit en novembre 2026.
 */

class ExtraFieldController extends AppController
{
    /**
     * Champs supplémentaires d'une catégorie pour le formulaire de fiche (itemForm) ou la recherche
     * (search, searchEdit), avec les catégories de la recherche et les pays
     */
    function getByCategoryIdAction()
    {
        $categoryId = $this->request->categoryId;
        $this->set("categoryId", $categoryId);
        $mode = in_array($this->request->mode, array("itemForm", "search", "searchEdit"), true) ? $this->request->mode : "itemForm";
        $this->set("extraFields", $this->extraField->getCategoryFieldsWithOptions($categoryId));

        if ($mode == "searchEdit" || $mode == "search") {
            if ($mode == "searchEdit") {
                $this->set("edit", true);
                $mode = "search";
            }
            $category = $this->category->findClosestParent($categoryId, (new Criteria())->add("searchEngineSettings", "", "!="));
            if (!empty($category) && !empty($category->searchEngineSettings)) {
                $settings = @unserialize($category->searchEngineSettings, array('allowed_classes' => false));
                $this->set("searchEngineSettings", is_array($settings) ? $settings : array());
            }
        }

        $categories = array();
        $twoLevels = (new Criteria())->add("depth", 2, "<=")->addOrder("depth, position");
        foreach ($this->category->getChilds(0, true, $twoLevels) as $category) {
            if ($category['parentCategoryId']) {
                $categories[$category['parentCategoryId']]['subcategories'][] = $category;
            } else {
                $category['subcategories'] = array();
                $categories[$category['categoryId']] = $category;
            }
        }
        $this->set("searchCategories", $categories);
        if ($mode === "search" && Config::get("geoEnabled")) {
            $this->set("geoCountries", $this->geoCountry->getActiveCountriesLocalized(Config::get("language")));
        }
        $this->viewFile = $mode;
    }

    /** Supprime le fichier joint d'un champ (webmaster de la fiche ou administrateur) */
    public function deleteExtraFieldValueAction($siteId, $fieldId)
    {
        $site = $this->site->findByPk($siteId);
        if ($site && ($this->ownsSite($site) || $this->session->get('role') === 'administrator')) {
            $this->extraFieldValue->deleteFieldValue($siteId, $fieldId);
        }
        $this->viewClass = 'JsonView';
        $this->set('status', 'ok');
    }
}
