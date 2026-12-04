<?php
/**
 * Super Arfooo - catégories de l'annuaire
 *
 * Réécrit en novembre 2026.
 * CategoryRecord::getParentsData() retirée : elle appelait une méthode qui n'existait pas et ne servait nulle part.
 */
class CategoryModel extends Model
{
    protected $primaryKey = "categoryId";
    protected $dbTable = "categories";

    /**
     * Sous-catégories directes de $categoryId (par nom), ou toutes les descendantes si $recursive
     * ($c : critères en plus, non modifiés)
     */
    function getChilds($categoryId, $recursive = false, $c = null, $fields = "*")
    {
        // Sans critères : par nom ; ceux qu'on reçoit sont copiés, jamais modifiés
        $c = $c === null ? (new Criteria())->addOrder("name") : clone $c;
        if ($recursive) {
            $c->addInnerJoin("categories", "categories.categoryId", "categoryparents.childId");
            return $this->categoryParent->getChilds($categoryId, true, $c, $fields);
        }
        $c->add("parentCategoryId", $categoryId);
        return $this->findAll($c, $fields);
    }

    /** Catégories parentes, de la racine à la catégorie elle-même (fil d'Ariane) */
    function getParents($categoryId)
    {
        $c = new Criteria();
        $c->addInnerJoin("categories", "categories.categoryId", "categoryparents.parentId");
        return $this->categoryParent->getParents($categoryId, $c, "categoryId, name, nameEn, urlName, navigationName");
    }

    /**
     * Nom de la catégorie dans la langue $lang à la place du nom (sous-catégories comprises) : Lang::categoryName,
     * nom anglais en anglais et dans les langues autres que celle par défaut. Le nom d'origine reste dans
     * « defaultName » : les adresses (AppRouter::getObjectUrl) ne changent pas avec la langue. Dans une langue autre
     * que celle par défaut, le nom court de navigation (écrit dans la langue par défaut) cède la place au nom traduit.
     */
    /**
     * Listes par langue (Lang::listsByLanguage) : remplace validatedSitesCount, qui compte les fiches de toutes les
     * langues, par le nombre de fiches de la langue de la page (même compte : sous-catégories et catégories
     * supplémentaires comprises). Clé du tableau ou champ categoryId : numéro de la catégorie. Sans effet sinon.
     */
    public static function applyLanguageCounts(array &$categories): void
    {
        if (!Lang::listsByLanguage()) {
            return;
        }
        static $counts = array();
        $lang = Lang::current();
        if (!isset($counts[$lang])) {
            $p = Config::get("DB_PREFIX");
            $counts[$lang] = array();
            foreach ((array) Database::getInstance()->sqlGetAll("SELECT cp.parentId AS id, COUNT(*) AS n
                FROM {$p}sites s, {$p}categoryparents cp
                WHERE s.status = 'validated' AND " . Lang::siteLanguageSql($lang, 's.language') . "
                AND (cp.childId = s.categoryId OR EXISTS (SELECT * FROM {$p}siteadditionalcategories ac WHERE ac.categoryId = cp.childId AND ac.siteId = s.siteId))
                GROUP BY cp.parentId") as $row) {
                $counts[$lang][(int) $row['id']] = (int) $row['n'];
            }
        }
        foreach ($categories as $key => &$category) {
            $id = isset($category['categoryId']) ? (int) $category['categoryId'] : (int) $key;
            $category['validatedSitesCount'] = isset($counts[$lang][$id]) ? $counts[$lang][$id] : 0;
        }
        unset($category);
    }

    public static function localizeCategories(array &$categories, string $lang): void
    {
        foreach ($categories as &$category) {
            if (isset($category['name'])) {
                $localized = Lang::categoryName($category, $lang);
                if ($localized !== $category['name']) {
                    $category['defaultName'] = $category['name'];
                    $category['name'] = $localized;
                    if ($lang !== Lang::default() && !empty($category['navigationName'])) {
                        $category['navigationName'] = '';
                    }
                }
            }
            // Autres textes de la catégorie traduits (1.7.0, Annuaire > Traductions ou formulaire de la catégorie) :
            // titre, textes, description pour les moteurs, nom court de navigation (sa traduction, sinon le nom traduit)
            if ($lang !== Lang::default() && isset($category['categoryId']) && ContentTranslation::ready()) {
                $id = (int) $category['categoryId'];
                foreach (array('title', 'description', 'metaDescription', 'headerDescription') as $field) {
                    if (isset($category[$field])) {
                        $category[$field] = ContentTranslation::get('category', $id, $field, $lang, (string) $category[$field]);
                    }
                }
                if (isset($category['navigationName'])) {
                    $nav = ContentTranslation::get('category', $id, 'navigationName', $lang, '');
                    if ($nav !== '') {
                        $category['navigationName'] = $nav;
                    }
                }
            }
            if (!empty($category['subcategories'])) {
                self::localizeCategories($category['subcategories'], $lang);
            }
        }
    }

    /**
     * Liste « Parent > Enfant » de toutes les catégories pour un menu de choix, par ordre alphabétique
     * ($onlyPossibleTender : seulement celles qui acceptent des fiches)
     */
    function createOptionsList($onlyPossibleTender = false)
    {
        $tree = new NavigationTree();
        foreach (Model::factoryInstance("categoryParent")->getCategoriesForSelect() as $category) {
            $tree->addNode($category->categoryId, $category->parentId, array("name" => $category->name));
        }
        $options = $tree->getFullOptionList();
        if ($onlyPossibleTender) {
            $possible = $this->getArray(null, "possibleTender");
            foreach (array_keys($options) as $id) {
                if (empty($possible[$id])) {
                    unset($options[$id]);
                }
            }
        }
        asort($options);
        return $options;
    }

    /** Recompte les fiches validées de chaque catégorie (sous-catégories et catégories supplémentaires comprises) */
    function updateValidatedSitesCount($categoriesIds = array())
    {
        $p = Config::get("DB_PREFIX");
        $sql = "UPDATE {$p}categories c SET validatedSitesCount = ( SELECT count( * )
                FROM {$p}sites s, {$p}categoryparents cp
                WHERE status = 'validated'
                AND cp.parentId = c.categoryId
                AND (cp.childId = s.categoryId OR EXISTS (SELECT * FROM {$p}siteadditionalcategories ac WHERE ac.categoryId = cp.childId AND ac.siteId = s.siteId)))";
        if (!empty($categoriesIds)) {
            $sql .= " WHERE categoryId IN (" . implode(",", array_map("intval", (array) $categoriesIds)) . ")";
        }
        $this->db->sqlQuery($sql);
    }

    /**
     * Supprime une catégorie avec toutes ses sous-catégories, leurs liens dans l'arbre, leurs champs
     * supplémentaires et leurs fiches, puis recompte les catégories parentes
     */
    function del(Criteria $c)
    {
        $condition = $c->getCondition("categoryId");
        $categoryId = $condition ? $condition['value'] : 0;

        $ids = array();
        foreach ($this->getChilds($categoryId, true) as $category) {
            $ids[] = $category["categoryId"];
        }
        $parentIds = array();
        foreach ($this->getParents($categoryId) as $category) {
            $parentIds[] = $category["categoryId"];
        }

        $inCategories = new Criteria();
        $inCategories->add("categoryId", $ids, "IN");
        $siteIds = $this->site->getArray($inCategories, "siteId", false);

        parent::del($inCategories);
        $this->extraFieldCategory->del($inCategories);

        $links = new Criteria();
        $links->add("childId", $ids, "IN");
        $links->addOr("parentId", $ids, "IN");
        $this->categoryParent->del($links);

        foreach ($siteIds as $siteId) {
            $one = new Criteria();
            $one->add("siteId", $siteId);
            $this->site->del($one, false);
        }

        $this->updateValidatedSitesCount($parentIds);
        Cacher::getInstance()->clean("tag", array("category", "site"));
    }

    function insert($data)
    {
        parent::insert($data);
        Cacher::getInstance()->clean("tag", array("category"));
    }

    function update($data, Criteria $c)
    {
        parent::update($data, $c);
        $this->updateValidatedSitesCount();
        Cacher::getInstance()->clean("tag", array("category"));
    }

    /** Parent le plus proche de $categoryId qui répond à $c (la catégorie elle-même comprise) */
    function findClosestParent($categoryId, $c)
    {
        return $this->find($c->addInnerJoin("categoryparents", "categoryParents.parentId", "categories.categoryId")
            ->add("categoryparents.childId", $categoryId)->addOrder("depth")->setLimit(1));
    }

    /**
     * Nom d'adresse libre tiré de $baseUrlName (« nom », puis « nom2 », « nom3 »...) ;
     * admin, moderation et webmaster sont réservés
     */
    function getFreeUrlName($baseUrlName, $excludeCategoryId = false)
    {
        $base = NameTool::strToAscii($baseUrlName, "_\\");
        for ($n = 1; ; $n++) {
            $urlName = $base . ($n > 1 ? $n : "");
            if (in_array($urlName, array('admin', 'moderation', 'webmaster'), true)) {
                continue;
            }
            $taken = (new Criteria())->add("urlName", $urlName);
            $excludeCategoryId && $taken->add("categoryId", $excludeCategoryId, "!=");
            if (!$this->getCount($taken)) {
                return $urlName;
            }
        }
    }

    /** Ordre manuel remis à zéro (tri alphabétique) */
    public function resetOrder()
    {
        $this->update(array('position' => 0), new Criteria());
    }
}

class CategoryRecord extends ModelRecord
{
    /**
     * Nouveau parent, sauf s'il fait partie des descendants de la catégorie (ou si c'est elle-même)
     * @return bool
     */
    function changeParent($newParentId)
    {
        if (Model::factoryInstance("categoryParent")->isChild($this->categoryId, $newParentId)) {
            return false;
        }
        $this->parentCategoryId = $newParentId;
        return true;
    }
}
