<?php
/**
 * Super Arfooo - modèle : une table de la base, lue et écrite avec des Criteria
 *
 * Réécrit en novembre 2026 : les valeurs des Criteria partent en requêtes préparées (voir Criteria::getParams()).
 * Les noms des méthodes restent ceux de l'ancienne classe, utilisés partout dans le script.
 *
 * Une classe XxxModel lit la table « xxxs » (préfixe compris), ou $dbTable si elle le précise ;
 * ses lignes deviennent des XxxRecord quand on les demande en enregistrements.
 */
#[AllowDynamicProperties]
abstract class Model extends CoreObject
{
    protected $dbTable;
    protected $primaryKey = "id";
    protected $name;
    protected $lastInsertId;
    protected $foundRows;
    /** @var Database */
    protected $db;

    /** Une instance par classe de modèle */
    private static $instances = array();

    /**
     * Instance partagée d'un modèle : factoryInstance("site") rend le SiteModel
     * @return Model
     */
    public static function factoryInstance($className)
    {
        $class = ucfirst($className) . "Model";
        return isset(self::$instances[$class]) ? self::$instances[$class] : (self::$instances[$class] = new $class());
    }

    /** Sans précision de la classe : SiteModel porte le nom « Site » et lit la table « sites » */
    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->name = $this->name ?: substr(get_class($this), 0, -strlen("Model"));
        $this->dbTable = $this->dbTable ?: strtolower($this->name) . "s";
    }

    /** $this->category dans un modèle donne le CategoryModel */
    public function __get($name)
    {
        return $this->$name = self::factoryInstance($name);
    }

    public function getPrimaryKey()
    {
        return $this->primaryKey;
    }

    /** Nom complet de la table, préfixe compris */
    private function table()
    {
        return Config::get("DB_PREFIX") . $this->dbTable;
    }

    /** Critère « clé primaire = $key », commun à findByPk, updateByPk et delByPk */
    private function byPk($key)
    {
        return (new Criteria())->add($this->primaryKey, $key);
    }

    /**
     * Première ligne répondant à $criteria, en enregistrement ; false si aucune
     * @return ModelRecord|false
     */
    public function find(Criteria $criteria, $fields = "*")
    {
        $fields = Criteria::addPrefixToValueName($fields);
        list($sql, $params) = $this->selectQuery($criteria, $fields);
        return $this->populateObject($this->db->sqlGetRow($sql, "", "", "", $params));
    }

    /**
     * Ligne en enregistrement XxxRecord
     * @return ModelRecord|false
     */
    protected function populateObject($data)
    {
        $class = $this->name . "record";
        return empty($data) ? false : new $class($data, false);
    }

    /** @return ModelRecord|false */
    public function findByPk($key, $fields = "*")
    {
        return $this->find($this->byPk($key), $fields);
    }

    /**
     * Toutes les lignes répondant à $criteria : tableaux, ou enregistrements si $returnModelRecords
     * (indexés par la clé primaire si $criteria->keyArray)
     * @return array
     */
    public function findAll(?Criteria $criteria = null, $fields = "*", $returnModelRecords = false)
    {
        $criteria = $criteria ?: new Criteria();
        list($sql, $params) = $this->selectQuery($criteria, Criteria::addPrefixToValueName($fields));
        $rows = $this->db->sqlGetAll($sql, "", "", "", $params);

        // Le total hors pagination se demande juste après la requête qui l'a compté
        $criteria->getCalcFoundRows() && $this->saveFoundRowsCount();
        if (empty($rows) || !$returnModelRecords) {
            return empty($rows) ? array() : $rows;
        }

        $records = array();
        foreach ($rows as $row) {
            $record = $this->populateObject($row);
            if ($criteria->keyArray) {
                $records[$row[$this->getPrimaryKey()]] = $record;
            } else {
                $records[] = $record;
            }
        }
        return $records;
    }

    protected function saveFoundRowsCount()
    {
        $this->foundRows = $this->db->sqlGet("SELECT FOUND_ROWS()");
    }

    /** Total hors pagination de la dernière recherche faite avec setCalcFoundRows(true) */
    public function getFoundRowsCount()
    {
        return $this->foundRows;
    }

    /** Nombre de lignes répondant à $criteria */
    public function getCount(?Criteria $criteria = null)
    {
        list($sql, $params) = $this->selectQuery($criteria ?: new Criteria(), "count(*) as cnt");
        return intval($this->db->sqlGet($sql, "", "", "", $params));
    }

    public function delByPk($key)
    {
        $this->del($this->byPk($key));
    }

    /** Supprime les lignes répondant à $c */
    public function del(Criteria $c)
    {
        $where = $c->prepareQuery();
        $this->db->sqlDelete($this->table(), $where, $c->getParams());
        $this->afterWrite();
    }

    /**
     * Appelé après chaque écriture dans la table (insert, update, del). Un modèle le redéfinit pour vider un
     * cache ou refaire un compteur, au lieu de recopier la même ligne dans ses trois méthodes.
     */
    protected function afterWrite()
    {
    }

    /** Ajoute une ligne ; son identifiant est ensuite dans getLastInsertId() */
    public function insert($data)
    {
        $this->db->sqlInsert($this->table(), $data);
        $this->lastInsertId = $this->db->getLastInsertId();
        $this->afterWrite();
    }

    public function getLastInsertId()
    {
        return $this->lastInsertId;
    }

    /** Modifie les lignes répondant à $c */
    public function update($data, Criteria $c)
    {
        $where = $c->prepareQuery();
        $this->db->sqlUpdate($this->table(), $data, $where, $c->getParams());
        $this->afterWrite();
    }

    public function updateByPk($data, $key)
    {
        $this->update($data, $this->byPk($key));
    }

    /**
     * Valeur de $what (une colonne ou une expression) sur la première ligne répondant à $c
     * @return mixed
     */
    public function get($what, ?Criteria $c = null)
    {
        $c = $c ?: new Criteria();
        $where = $c->prepareQuery();
        return $this->db->sqlGet($what, $this->table(), $where, "", $c->getParams());
    }

    /**
     * Tableau clé => $field (ou ligne entière si $wholeRow) ; clé = clé primaire, ou $key,
     * ou aucune ($key vide : liste simple)
     * @return array
     */
    public function getArray(?Criteria $c, $field, $key = null, $wholeRow = false)
    {
        $key = $key === null ? $this->primaryKey : $key;
        $rows = $this->findAll($c ?: new Criteria(), $field != "*" && $key ? $field . ", " . $key : $field);

        // Les lignes reviennent avec le nom nu des colonnes : sans table devant, sans accents graves
        $bare = function ($column) {
            return preg_replace("#.+\.#", "", trim((string) $column, "`"));
        };
        $keyColumn = $bare($key);
        $valueColumn = $bare($field);

        $out = array();
        foreach ($rows as $row) {
            $value = $wholeRow ? $row : $row[$valueColumn];
            if ($keyColumn) {
                $out[$row[$keyColumn]] = $value;
                continue;
            }
            $out[] = $value;
        }
        return $out;
    }

    /**
     * Texte de la requête SELECT (avec des « ? ») et ses valeurs. $criteria n'est pas modifiée.
     * @return array array($sql, $params)
     */
    private function selectQuery(Criteria $criteria, $fields)
    {
        $query = clone $criteria;
        $sql = $query->addColumn($fields)->addTable($this->dbTable)->prepareQuery();
        return array($sql, $query->getParams());
    }

    /**
     * Ancienne méthode publique gardée pour les appels extérieurs : texte de la requête seul.
     * Ses valeurs ne sont pas rendues : utiliser find() / findAll(), qui les envoient à part.
     * @return string
     */
    public function prepareCriteriaQuery(Criteria $criteria, $fields = "*")
    {
        list($sql) = $this->selectQuery($criteria, $fields);
        return $sql;
    }

    public function truncate()
    {
        $this->db->sqlQuery("TRUNCATE " . $this->table());
    }
}
