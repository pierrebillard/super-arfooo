<?php
/**
 * Super Arfooo - arbre de catégories gardé en table de liens : chaque élément avec tous ses ancêtres et la profondeur
 *
 * Réécrit en novembre 2026.
 */
abstract class ParentModel extends Model
{
    /** Modèle des éléments et colonne de leur parent direct */
    protected $categoryModelName = "category";
    protected $categoryParentKey = "categoryParentId";

    /** Ajoute $childId sous $parentId (0 : à la racine) : un lien avec chaque ancêtre et avec lui-même */
    public function addNode($parentId, $childId)
    {
        $ancestors = $this->getParents($parentId);
        if (!$parentId) {
            $this->insert(array("parentId" => 0, "childId" => $childId, "depth" => 1));
        }
        foreach ($ancestors as $ancestor) {
            $this->insert(array("parentId" => $ancestor['parentId'], "childId" => $childId, "depth" => $ancestor['depth'] + 1));
        }
        $this->insert(array("parentId" => $childId, "childId" => $childId, "depth" => 0));
    }

    /** Déplace $nodeId (et toute sa branche) sous $parentId (0 : racine) */
    public function moveNode($nodeId, $parentId)
    {
        $strict = new Criteria();
        $strict->add("depth", 0, ">");
        $oldAncestors = $this->getParents($nodeId, $strict);
        $branch = $this->getChilds($nodeId, true);

        $c = new Criteria();
        $c->add("parentId", array_column($oldAncestors, 'parentId'), "IN");
        $c->add("childId", array_column($branch, 'childId'), "IN");
        $this->del($c);

        $newAncestors = $parentId ? $this->getParents($parentId) : array(array('parentId' => 0, 'depth' => 0));
        foreach ($newAncestors as $ancestor) {
            foreach ($branch as $child) {
                $this->insert(array("parentId" => $ancestor['parentId'], "childId" => $child['childId'],
                                    "depth" => $ancestor['depth'] + $child['depth'] + 1));
            }
        }
    }

    /**
     * Ancêtres de $childId, du plus lointain au plus proche (lui-même compris, profondeur 0).
     * $childId tableau : résultat indexé par élément.
     */
    public function getParents($childId, ?Criteria $c = null, $fields = null)
    {
        $c = ($c === null ? new Criteria() : $c)->addOrder("depth DESC");
        $fields = empty($fields) ? $this->dbTable . ".parentId, depth" : $fields;

        if (!is_array($childId)) {
            $c->add($this->dbTable . ".childId", $childId);
            return $this->findAll($c, $fields);
        }

        $c->add($this->dbTable . ".childId", array_unique($childId), "IN");
        $byChild = array();
        foreach ($this->findAll($c, $fields . "," . $this->dbTable . ".childId") as $row) {
            $id = $row['childId'];
            unset($row['childId']);
            $byChild[$id][] = $row;
        }
        return $byChild;
    }

    /** Enfants directs de $parentId, ou tous ses descendants par profondeur si $recursive */
    public function getChilds($parentId, $recursive = false, ?Criteria $c = null, $fields = null)
    {
        if (empty($c)) {
            $c = new Criteria();
        }
        if (empty($fields)) {
            $fields = $recursive ? "childId, depth" : "childId";
        }
        $c->add("parentId", $parentId);
        if ($recursive) {
            $c->addOrder("depth");
        } else {
            $c->add("depth", 1);
        }
        return $this->findAll($c, $fields);
    }

    /** $childId est-il dans la branche de $parentId (lui-même compris) ? */
    public function isChild($parentId, $childId)
    {
        return $this->getCount((new Criteria())->add("parentId", $parentId)->add("childId", $childId)) > 0;
    }

    /** Reconstruit toute la table à partir du parent direct de chaque élément */
    public function rebuildTable()
    {
        $this->del(new Criteria());
        $model = Model::factoryInstance($this->categoryModelName);
        $pk = $model->getPrimaryKey();

        $tree = new NavigationTree();
        foreach ($model->findAll(new Criteria(), $pk . "," . $this->categoryParentKey) as $row) {
            $tree->addNode($row[$pk], $row[$this->categoryParentKey]);
        }
        foreach ($tree->getAllConnections() as $connection) {
            $this->addNode($connection['parentCategoryId'], $connection['categoryId']);
        }
    }
}

abstract class ParentRecord extends ModelRecord
{
}
