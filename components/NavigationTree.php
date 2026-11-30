<?php
/**
 * Super Arfooo - arbre des catégories en mémoire : liste à plat avec la profondeur, liste « Parent > Enfant »
 * pour les menus déroulants, liste avec les catégories parentes de chacune
 *
 * Réécrit en novembre 2026. Les noms des méthodes et l'ordre des résultats ne changent pas.
 * Le nœud 0 est la racine ; un nœud peut être ajouté avant son parent.
 */
class NavigationTree
{
    /** numéro du nœud => array('childs' => numéros des enfants, 'nodeId', 'value', 'parentId', 'depth') */
    private $tree = array();
    /** Compteur des bornes gauche et droite (calculateLeftRight) */
    private $nr = 0;

    function __construct()
    {
        $this->tree[0] = array("childs" => array(), "nodeId" => 0, "value" => array("name" => "Root", "count" => 0));
    }

    function addNode($nodeId, $parentId, $value = null)
    {
        foreach (array($parentId, $nodeId) as $id) {
            if (!isset($this->tree[$id])) {
                $this->tree[$id] = array("childs" => array());
            }
        }
        $this->tree[$nodeId]['nodeId'] = $nodeId;
        $this->tree[$nodeId]['value'] = $value;
        $this->tree[$nodeId]['parentId'] = $parentId;
        $this->tree[$parentId]['childs'][] = $nodeId;
    }

    /** Numérote les nœuds en « ensembles emboîtés » : value['left'] et value['right'] */
    function calculateLeftRight($nodeId = 0)
    {
        if (!$nodeId) {
            $this->nr = 0;
        }
        $this->tree[$nodeId]['value']['left'] = $this->nr++;
        foreach ($this->tree[$nodeId]['childs'] as $childId) {
            $this->calculateLeftRight($childId);
        }
        $this->tree[$nodeId]['value']['right'] = $this->nr++;
    }

    /**
     * Tous les nœuds sous $index, chaque parent avant ses enfants : parentCategoryId, categoryId, depth
     * (1 sous la racine), value. Parmi des frères, le dernier ajouté sort le premier (ordre d'origine, sur
     * lequel comptent les appelants). $filterFunction : un nœud refusé est écarté avec tout ce qu'il contient.
     */
    function getAllConnections($index = 0, $filterFunction = null)
    {
        $out = array();
        $this->tree[$index]['depth'] = 0;
        $pending = array($index);

        while ($pending) {
            $nodeId = array_pop($pending);
            $node = $this->tree[$nodeId];
            if ($nodeId) {
                if ($filterFunction && !$filterFunction($node)) {
                    continue;
                }
                $out[] = array("parentCategoryId" => $node['parentId'], "categoryId" => $nodeId,
                               "depth" => $node['depth'], "value" => $node['value']);
            }
            foreach ($node['childs'] as $childId) {
                $this->tree[$childId]['depth'] = $node['depth'] + 1;
                $pending[] = $childId;
            }
        }
        return $out;
    }

    /** numéro => « Parent > Enfant > Petit-enfant », pour les menus déroulants */
    function getFullOptionList()
    {
        $list = array();
        $labels = array(0 => "");
        foreach ($this->getAllConnections() as $node) {
            $parentLabel = $labels[$node['depth'] - 1];
            // (l'ancien test, « si le libellé du parent est vrai », collait l'enfant à un parent nommé « 0 »)
            $label = ($parentLabel !== "" ? $parentLabel . " > " : "") . $node['value']['name'];
            $labels[$node['depth']] = $label;
            $list[$node['categoryId']] = $label;
        }
        return $list;
    }

    /** Liste à plat dans l'ordre d'ajout : la valeur de chaque nœud, plus « parents » (ses ancêtres, du plus haut au plus proche) */
    function render()
    {
        $resultList = array();
        $this->renderNode(0, array(), $resultList);
        return $resultList;
    }

    function renderNode($nodeId, $parents, &$resultList, $level = 0)
    {
        $node = $this->tree[$nodeId];
        if ($level > 0) {
            $item = $node['value'];
            $item['parents'] = $parents;
            $parents[] = $item;
            $resultList[] = $item;
        }
        foreach ($node['childs'] as $childId) {
            $this->renderNode($childId, $parents, $resultList, $level + 1);
        }
    }
}
