<?php
/**
 * Super Arfooo - catégories : liste de la page, toutes les catégories, listes de choix
 *
 * Réécrit en novembre 2026.
 */

class CategoryController extends AppController
{
    /**
     * Catégories de la page (sous-catégories de la catégorie affichée), avec quelques sous-catégories
     * chacune ; HTML gardé en cache
     */
    function listAction()
    {
        $parentId = Display::get("currentCategoryId", 0);
        $cacheId = "categoryMiddleHtml" . $parentId . Lang::current() . "Template" . AppTemplateLiteView::currentTemplateName();
        $cache = Cacher::getInstance();
        $html = $cache->load($cacheId, false);
        if ($html !== null) {
            return $html;
        }

        $c = new Criteria();
        $c->addOrder("position, name");
        $c->add("parentCategoryId", $parentId);
        $list = $this->category->getArray($c, "parentCategoryId, name, nameEn, urlName, imageSrc, validatedSitesCount", null, true);
        if ($list) {
            CategoryModel::applyLanguageCounts($list);
            $max = Config::get("countOfSubcategoriesUnderCategory");
            if ($max) {
                foreach (array_keys($list) as $id) {
                    $list[$id]['subcategories'] = array();
                }
                $sub = new Criteria();
                $sub->addOrder("position, name");
                $sub->add("parentCategoryId", array_keys($list), "IN");
                foreach ($this->category->findAll($sub) as $subcategory) {
                    $parent = &$list[$subcategory['parentCategoryId']];
                    if (count($parent['subcategories']) < $max) {
                        $parent['subcategories'][] = $subcategory;
                    }
                    unset($parent);
                }
            }
            $list = array_values($list);
            CategoryModel::localizeCategories($list, Lang::current());
        }
        $this->set("categoriesList", $list);
        // Page d'une catégorie : un intertitre H2 annonce ses sous-catégories, dont les noms sont en H3 (sans lui, la
        // page passait du H1 au H3). L'accueil a déjà le sien.
        $this->set("subcategoriesHeading", $parentId ? _t("categoryList_subcategories") : "");
        $html = $this->render();
        $cache->save($html, $cacheId, false, array("category", "site"));
        return $html;
    }

    /**
     * Page de toutes les catégories : familles et sous-catégories toujours ; à partir du troisième niveau,
     * seulement celles qui ont des fiches (sinon plus de 2 000 liens vers des pages vides)
     */
    function showAllAction()
    {
        Config::get("allCategoriesPageEnabled") || $this->return404();
        Display::set("adPage", "allcategories");
        $byParent = (new Criteria())->addOrder("parentCategoryId, name");
        $categories = $this->category->findAll($byParent, "categoryId, parentCategoryId, name, nameEn, urlName, validatedSitesCount");
        CategoryModel::applyLanguageCounts($categories);
        CategoryModel::localizeCategories($categories, Lang::current());

        $parentOf = array_column($categories, 'parentCategoryId', 'categoryId');
        $tree = new NavigationTree();
        foreach ($categories as $category) {
            $depth = 1;
            for ($p = $category['parentCategoryId']; $p && isset($parentOf[$p]) && $depth < 10; $p = $parentOf[$p]) {
                $depth++;
            }
            if ($depth < 3 || (int) $category['validatedSitesCount'] > 0) {
                $tree->addNode($category['categoryId'], $category['parentCategoryId'], $category);
            }
        }
        $this->set("allCategories", $tree->render());
    }

    /** La catégorie accepte-t-elle des fiches ? */
    function isPossibleSubmissionAction()
    {
        $this->viewClass = "JsonView";
        $open = (new Criteria())->add("categoryId", $this->request->categoryId)->add("possibleTender", 1);
        $this->set("status", $this->category->getCount($open) ? "ok" : "error");
    }

    /**
     * Sous-catégories d'une catégorie pour les listes de choix en cascade ; avec « all », tous les
     * niveaux depuis la racine jusqu'à elle
     */
    function getChildsOptionListAction()
    {
        $this->viewClass = "JsonView";
        $categoryId = $this->request->id;
        $c = (new Criteria())->addOrder("position");
        $children = function ($parentId) use ($c) {
            $rows = $this->category->getChilds($parentId, false, $c, "categoryId as id, name, nameEn, possibleTender");
            CategoryModel::localizeCategories($rows, Lang::current());
            return $rows;
        };
        if (empty($this->request->all)) {
            $this->set("childs", $children($categoryId));
            return;
        }
        $levels = array();
        $parentIds = array_merge(array(0), array_column($this->category->getParents($categoryId), 'categoryId'));
        foreach ($parentIds as $parentId) {
            $levels[] = array('selectedId' => $parentId, 'childs' => $children($parentId));
        }
        $this->set("levels", $levels);
    }
}
