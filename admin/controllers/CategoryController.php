<?php
/**
 * Super Arfooo - administration : arbre des catégories, fiches de chaque catégorie, création,
 * modification, déplacement et suppression
 *
 * Réécrit en novembre 2026.
 */

class Admin_CategoryController extends AppController
{
    const SITES_PER_PAGE = 50;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /**
     * Une catégorie (0 : la racine) : ses sous-catégories et, hors racine, ses fiches publiées,
     * avec les formulaires d'ajout de fiche et de réglage des publicités
     */
    function indexAction($parentCategoryId = 0, $page = 1)
    {
        $parentCategoryId = (int) $parentCategoryId;
        $page = max(1, (int) $page);

        if ($parentCategoryId) {
            $current = $this->category->findByPk($parentCategoryId);
            if (!$current) {
                return $this->return404();
            }
            $this->set("currentCategory", $current);

            $c = new Criteria();
            $c->setPagination($page, self::SITES_PER_PAGE);
            $this->set("sites", $this->siteList->getSitesInCategory($parentCategoryId, $c));

            $published = (new Criteria())->add("categoryId", $parentCategoryId)->add("status", "validated");
            $this->set("pageNavigation", array(
                "baseLink" => "/admin/category/index/$parentCategoryId/",
                "totalPages" => ceil($this->site->getCount($published) / self::SITES_PER_PAGE),
                "currentPage" => $page,
            ));

            $this->set("webmasters", $this->user->getArray((new Criteria())->add("role", "webmaster"), "email"));
            // Numéro provisoire qui rattache les photos envoyées avant la fiche
            $this->set("tempId", bin2hex(random_bytes(16)));
        }

        $this->set("parentCategoryId", $parentCategoryId);
        $this->set("categoryParentsData", $this->category->getParents($parentCategoryId));
        $this->set("categoriesSelect", $this->category->createOptionsList());
        $this->setItemFormChoices();

        $inOrder = (new Criteria())->addOrder("position")->addOrder("name");
        $this->set("categories", $this->category->getChilds($parentCategoryId, false, $inOrder));

        $this->set("countryFlags", CountryList::options());
    }

    /** Données d'une catégorie (réponse JSON) */
    function getCategoryDataAction()
    {
        $this->viewClass = "JsonView";
        $category = $this->category->findByPk($this->request->categoryId);
        // (l'ancien code s'arrêtait en erreur sur une catégorie disparue)
        if (empty($category)) {
            return $this->return404();
        }
        $this->set($category->toArray());
    }

    function editAction($categoryId)
    {
        $category = $this->category->findByPk($categoryId);
        if (empty($category)) {
            return $this->return404();
        }
        $this->set("category", $category);
        $this->set("categoryJson", JsonView::php2js($category));
        $this->set("categoryExtraFields", $this->extraField->getCategoryFields($categoryId));
        $this->set("categoriesSelect", $this->category->createOptionsList());
    }

    /** Suppression de la catégorie et de tout ce qui en dépend, retour à sa catégorie parente */
    function deleteAction($categoryId)
    {
        $category = $this->category->findByPk($categoryId);
        if (empty($category)) {
            return $this->return404();
        }
        $back = AppRouter::getRewrittedUrl("/admin/category/index/" . $category->parentCategoryId);
        $this->category->delByPk($categoryId);
        $this->redirect($back);
    }

    /**
     * Nouvelle catégorie ou catégorie modifiée. Une image JPEG ou PNG est convertie en WebP,
     * comme les photos des fiches ; un changement de catégorie parente reconstruit l'arbre et les compteurs.
     */
    function saveCategoryAction()
    {
        $edit = !empty($this->request->categoryId);
        if ($edit) {
            $category = $this->category->findByPk($this->request->categoryId);
            if (empty($category)) {
                return $this->return404();
            }
        } else {
            $category = new CategoryRecord();
        }

        $imageSrc = $this->uploadedImage();
        if (!$edit && !$imageSrc) {
            $imageSrc = 'defaultCategoryImage.svg';
        }

        $rebuild = $edit && $category->parentCategoryId != $this->request->parentCategoryId
                && $category->changeParent($this->request->parentCategoryId);

        $category->fromArray($this->request->getArray(array(
            "name", "nameEn", "urlName", "navigationName", "title", "headerDescription", "possibleTender",
            "description", "metaDescription", "parentCategoryId", "forbidden", "keywords", "nafCodes",
        )));
        if ($imageSrc) {
            if ($edit) {
                $category->removeImage();
            }
            $category->imageSrc = $imageSrc;
        }
        if (empty($category->urlName)) {
            $category->urlName = $category->name;
        }
        $category->urlName = $this->category->getFreeUrlName($category->urlName, $edit ? $category->categoryId : false);
        $category->save();

        if (!$edit) {
            $this->categoryParent->addNode($this->request->parentCategoryId, $category->categoryId);
        }
        if ($rebuild) {
            $this->categoryParent->moveNode($category->categoryId, $category->parentCategoryId);
            $this->category->updateValidatedSitesCount();
        }
        $this->redirect(AppRouter::getRewrittedUrl("/admin/category/index/" . $category->parentCategoryId));
    }

    /** Image envoyée avec le formulaire, enregistrée (en WebP si possible) ; false sans image valable */
    private function uploadedImage()
    {
        try {
            $file = new UploadedFile("categoryImage");
            $file->addFilter("extension", array("jpg", "jpeg", "gif", "png", "webp"));
            if (!$file->wasUploaded()) {
                return false;
            }
            $dir = CODE_ROOT_DIR . 'uploads/images_categories/';
            $file->setSavePath($dir);
            $file->save();
            return Image::convertToWebp($dir, $file->getSavedFileName());
        } catch (Exception $e) {
            return false;
        }
    }

    /** Ordre des catégories après glisser-déposer (réponse JSON) */
    function savePositionsAction()
    {
        $this->viewClass = "JsonView";
        foreach ((array) $this->request->positions as $categoryId => $position) {
            $this->category->updateByPk(array("position" => (int) $position), $categoryId);
        }
        $this->set("status", "ok");
    }

    /**
     * Position et taille de chaque champ supplémentaire dans le moteur de recherche de la catégorie
     * (réponse JSON). Seuls des nombres sont gardés : ces valeurs sont recopiées dans un attribut style
     * de la page publique.
     */
    function saveSearchEngineExtraFieldSettingsAction()
    {
        $this->viewClass = "JsonView";
        $fields = array();
        foreach ((array) $this->request->fields as $fieldId => $box) {
            if (!is_array($box) || (int) $fieldId <= 0) {
                continue;
            }
            $clean = array();
            foreach (array("left", "top", "width", "height") as $key) {
                $clean[$key] = isset($box[$key]) && is_numeric($box[$key]) ? round((float) $box[$key], 2) : 0;
            }
            $clean["display"] = empty($box["display"]) ? 0 : 1;
            $fields[(int) $fieldId] = $clean;
        }
        $this->category->updateByPk(array("searchEngineSettings" => serialize(array("fields" => $fields))),
                                    $this->request->categoryId);
        $this->set("status", "ok");
    }
}
