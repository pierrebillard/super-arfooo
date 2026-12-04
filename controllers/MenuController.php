<?php
/**
 * Super Arfooo - blocs des menus (catégories, lettres des mots-clés, statistiques, nuage de tags), gardés en cache
 *
 * Réécrit en novembre 2026.
 * displayExecutionStatsAction retirée : elle appelait une méthode qui n'existait pas, et l'adresse
 * /menu/displayExecutionStats faisait une erreur 500.
 */

class MenuController extends AppController
{
    /** HTML en cache sous $name (langue et thème compris), sinon fabriqué par $build et gardé avec $tags */
    private function cachedHtml($name, array $tags, $build)
    {
        $id = $name . Lang::current() . "Template" . Config::get("templateName");
        $cache = Cacher::getInstance();
        $html = $cache->load($id, false);
        if ($html === null) {
            $html = $build();
            $cache->save($html, $id, false, $tags);
        }
        return $html;
    }

    /** Catégories du menu de gauche (sous-catégories de la catégorie affichée) */
    function displayCategoriesAction()
    {
        $parentId = Display::get("currentCategoryId", 0);
        return $this->cachedHtml("categoryMenuHtml" . $parentId, array("category"), function () use ($parentId) {
            $c = new Criteria();
            $c->addOrder('position, name');
            $categories = $this->category->getChilds($parentId, false, $c);
            CategoryModel::localizeCategories($categories, Lang::current());
            $this->set("categories", $categories);
            $this->viewFile = "menuleft/categories";
            return $this->render();
        });
    }

    /**
     * Catégories principales pour un menu d'en-tête : les mêmes sur toutes les pages, dans l'ordre de l'annuaire.
     * Le thème de base ne s'en sert pas ; un thème enfant l'appelle par {"menu/displayMainCategories"|action}.
     */
    function displayMainCategoriesAction()
    {
        return $this->cachedHtml("mainCategoriesHtml", array("category"), function () {
            $c = new Criteria();
            $c->add("parentCategoryId", 0);
            $c->addOrder('position, name');
            $c->setLimit(9);
            $categories = $this->category->findAll($c, "categoryId, name, nameEn, urlName");
            CategoryModel::localizeCategories($categories, Lang::current());
            $this->set("categories", $categories);
            $this->viewFile = "menuheader/mainCategories";
            return $this->render();
        });
    }

    /** Lettres A à Z et 0 à 9 avec leur nombre de mots-clés, par colonnes de 10 */
    function displayKeywordsAction()
    {
        return $this->cachedHtml("letterIndexHtml", array("keyword"), function () {
            $counts = array();
            foreach ($this->keyword->getLetterIndex() as $row) {
                $counts[$row['letter']] = $row['keywordsCount'];
            }
            $columns = array();
            foreach (array(range('A', 'Z'), range('0', '9')) as $range) {
                $letters = array();
                foreach ($range as $letter) {
                    $letters[] = array("letter" => $letter, "counter" => isset($counts[$letter]) ? $counts[$letter] : 0);
                }
                $columns = array_merge($columns, array_chunk($letters, 10));
            }
            $this->set("keywordParts", $columns);
            $this->viewFile = "menuleft/keywords";
            return $this->render();
        });
    }

    /** Statistiques de l'annuaire */
    function displayStatisticsAction()
    {
        return $this->cachedHtml("statisticHtml", array("user", "site", "category", "keyword", "refusal"), function () {
            $this->set("statistic", $this->statistic->getAllStats());
            $this->viewFile = "menuleft/statistics";
            return $this->render();
        });
    }

    /**
     * Chiffres du panneau du bandeau d'accueil (includes/heroPanel.tpl) : sites publiés, en attente, catégories,
     * selon les mêmes réglages que le bloc Statistiques. Les sites en attente s'affichent même à zéro.
     */
    function displayHeroStatsAction()
    {
        return $this->cachedHtml("heroStatsHtml", array("site", "category"), function () {
            $sep = Lang::current() === 'fr' ? "\u{202F}" : ',';
            $stats = array();
            foreach ($this->statistic->getHeroStats() as $key => $count) {
                $stats[$key] = number_format((int) $count, 0, '', $sep);
            }
            $this->set("heroStats", $stats);
            $this->viewFile = "menuheader/heroStats";
            return $this->render();
        });
    }

    /** Nuage de tags */
    function displayTagCloudAction()
    {
        return $this->cachedHtml("tagCloudHtml", array("searchTag"), function () {
            $this->set("tags", $this->searchTag->getTagCloud());
            $this->viewFile = "menuright/tagCloud";
            return $this->render();
        });
    }
}
