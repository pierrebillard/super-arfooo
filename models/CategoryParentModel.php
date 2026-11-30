<?php
/**
 * Super Arfooo - arbre des catégories (chaque catégorie avec tous ses parents et sa profondeur)
 *
 * Réécrit en novembre 2026.
 */
class CategoryParentModel extends ParentModel
{
    protected $categoryModelName = "category";
    protected $categoryParentKey = "parentCategoryId";

    /** Catégories avec leur parent direct, pour les listes de choix */
    function getCategoriesForSelect()
    {
        // Chaque catégorie avec son parent direct (profondeur 1), parents regroupés
        $direct = (new Criteria())->addOrder("parentId")
            ->addInnerJoin("categories", "categories.categoryId", "categoryparents.childId")
            ->add("depth", 1);
        return $this->findAll($direct, "categoryparents.childId as categoryId, categoryparents.parentId, name, possibleTender", true);
    }
}

class CategoryParentRecord extends ParentRecord
{
}
