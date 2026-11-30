<?php
/**
 * Super Arfooo - construction des requêtes SELECT, et des clauses WHERE des UPDATE et DELETE
 *
 * Réécrit en novembre 2026. Chaque valeur passée à add() devient un « ? » dans le texte de la requête et
 * part à part dans getParams() : Model et Database l'envoient en requête préparée.
 * Les noms des méthodes restent ceux de l'ancienne classe, utilisés partout dans le script.
 *
 * Exemples :
 *   $c->add("status", "validated");                 status = ?
 *   $c->add("siteId", array(1, 2, 3), "IN");        siteId IN (?,?,?)
 *   $c->add("title", "%pain%", "LIKE", "OR");       ... OR title LIKE ?
 *   $c->addRaw("LOCATE(?, url) = 1", array($host)); condition écrite à la main, valeurs à part
 *   $c->add("visitsCount > 10");                    condition écrite à la main, sans valeur extérieure
 *   $c->add($autreCriteria);                        sous-condition entre parenthèses
 */
class Criteria extends DataAggregator
{
    private $limit;
    private $offset;
    private $innerJoins = array();
    private $leftJoins = array();
    private $conditions = array();
    private $orders = array();
    private $havings = array();
    private $groups = array();
    /** findAll() avec enregistrements : tableau indexé par la clé primaire */
    public $keyArray = false;
    private $columns = array();
    private $tables = array();
    private $calcFoundRows = false;
    /** Valeurs de la dernière requête préparée par prepareQuery(), dans l'ordre des « ? » */
    private $params = array();

    /**
     * Condition WHERE.
     * $value null : $key est une condition complète écrite à la main (ou une Criteria).
     * Sinon : $key $comparison ?   (IN : $key IN (?,?...))
     * @return Criteria
     */
    public function add($key, $value = null, $comparison = "=", $conjunction = "AND")
    {
        $this->conditions[] = compact("key", "value", "comparison", "conjunction");
        return $this;
    }

    /**
     * Condition écrite à la main avec des « ? », et ses valeurs à part
     * @return Criteria
     */
    public function addRaw($sql, array $params = array(), $conjunction = "AND")
    {
        $this->conditions[] = array("key" => $sql,
                                    "value" => null,
                                    "params" => array_values($params),
                                    "comparison" => "=",
                                    "conjunction" => $conjunction);
        return $this;
    }

    /**
     * Condition complète (tableau key, value, comparison, conjunction), reprise d'une autre Criteria
     * @return Criteria
     */
    public function addCondition($condition)
    {
        $this->conditions[] = $condition;
        return $this;
    }

    /** @return Criteria */
    public function addOr($key, $value = null, $comparison = "=")
    {
        return $this->add($key, $value, $comparison, "OR");
    }

    /**
     * INNER JOIN : $tableName sans préfixe (alias possible : « sites s ») ; champs écrits table.champ
     * @return Criteria
     */
    public function addInnerJoin($tableName, $field1, $field2)
    {
        $parts = preg_split("#\s+#", $tableName);
        $parts[0] = strtolower($parts[0]);
        $this->innerJoins[] = array(Config::get("DB_PREFIX") . implode(" ", $parts),
                                    self::addPrefixToValueName($field1),
                                    self::addPrefixToValueName($field2));
        return $this;
    }

    /** @return Criteria */
    public function addLeftJoin($tableName, $field1, $field2)
    {
        $this->leftJoins[] = array(Config::get("DB_PREFIX") . strtolower($tableName),
                                   self::addPrefixToValueName($field1),
                                   self::addPrefixToValueName($field2));
        return $this;
    }

    /**
     * Tri : texte SQL écrit par le script (jamais une valeur venue d'un visiteur sans liste blanche)
     * @return Criteria
     */
    public function addOrder($order)
    {
        $this->orders[] = self::addPrefixToValueName($order);
        return $this;
    }

    /** @return Criteria */
    public function addColumn($column)
    {
        $this->columns[] = $column;
        return $this;
    }

    /** @return Criteria */
    public function addTable($table)
    {
        // Une table n'entre qu'une fois dans le FROM
        $full = Config::get("DB_PREFIX") . $table;
        if (array_search($full, $this->tables) === false) {
            $this->tables[] = $full;
        }
        return $this;
    }

    /** @return Criteria */
    public function addHaving($having)
    {
        $this->havings[] = $having;
        return $this;
    }

    /** @return Criteria */
    public function addGroup($group)
    {
        $this->groups[] = $group;
        return $this;
    }

    /** @return Criteria */
    public function setLimit($limit)
    {
        $this->limit = intval($limit);
        return $this;
    }

    /** @return Criteria */
    public function setOffset($offset)
    {
        $this->offset = intval($offset);
        return $this;
    }

    /** Première condition posée sur $key, ou false */
    public function getCondition($key)
    {
        $posed = array_filter($this->conditions, function ($entry) use ($key) {
            return $entry['key'] == $key;
        });
        return $posed ? reset($posed) : false;
    }

    /**
     * Ajoute le préfixe des tables devant « table. » : « sites.siteId » devient « arfooov3_sites.siteId »
     */
    public static function addPrefixToValueName($value)
    {
        $prefix = Config::get("DB_PREFIX");
        if ($prefix && strpos($value, ".") !== false) {
            $value = preg_replace_callback("#(\w+\.)#", function ($m) use ($prefix) {
                return $prefix . strtolower($m[1]);
            }, $value);
        }
        return $value;
    }

    public function setCalcFoundRows($value)
    {
        $this->calcFoundRows = $value;
    }

    public function getCalcFoundRows()
    {
        return $this->calcFoundRows;
    }

    /** Page $page (à partir de 1) de $resultsPerPage résultats */
    public function setPagination($page, $resultsPerPage)
    {
        // Numéro de page absent, nul ou illisible : première page
        $skipped = is_numeric($page) && $page >= 1 ? ($page - 1) * $resultsPerPage : 0;
        $this->setLimit($resultsPerPage)->setOffset($skipped);
    }

    /** Valeurs de la requête rendue par le dernier appel à prepareQuery() */
    public function getParams()
    {
        return $this->params;
    }

    /**
     * Texte de la requête (ou de la seule clause WHERE quand ni colonne ni table n'est donnée),
     * avec un « ? » par valeur ; les valeurs sont ensuite dans getParams()
     * @return string
     */
    public function prepareQuery()
    {
        $this->params = array();

        // Sans colonne ni table, seule la clause WHERE est rendue (UPDATE et DELETE de Model)
        $sql = "";
        if ($this->columns && $this->tables) {
            $sql = "SELECT " . ($this->calcFoundRows ? "SQL_CALC_FOUND_ROWS " : "")
                 . implode(",", $this->columns) . " FROM " . implode(",", $this->tables);
        }
        foreach (array(" INNER JOIN " => $this->innerJoins, " LEFT JOIN " => $this->leftJoins) as $keyword => $joins) {
            foreach ($joins as $join) {
                $sql .= $keyword . $join[0] . " ON " . $join[1] . " = " . $join[2];
            }
        }

        $where = $this->whereSql();
        if ($where) {
            $sql .= ($sql ? " WHERE " : "") . $where;
        }

        $sql .= $this->groups ? " GROUP BY " . implode(", ", $this->groups) : "";
        $sql .= $this->havings ? " HAVING " . implode(" AND ", $this->havings) : "";
        $sql .= $this->orders ? " ORDER BY " . implode(", ", $this->orders) : "";
        $sql .= $this->limit !== null ? " LIMIT " . (int) $this->limit : "";
        $sql .= $this->offset !== null ? " OFFSET " . (int) $this->offset : "";
        return $sql;
    }

    /** Conditions reliées par leur AND / OR, valeurs ajoutées à $this->params */
    private function whereSql()
    {
        $where = "";
        foreach ($this->conditions as $condition) {
            $key = $condition['key'];
            $params = isset($condition['params']) ? $condition['params'] : array();

            if ($key instanceof Criteria) {
                $sub = $key->prepareQuery();
                $params = $key->getParams();
                $key = $sub ? "(" . $sub . ")" : $sub;
            }

            if (!empty($where) && $key) {
                $where .= " " . $condition['conjunction'] . " ";
            }

            if ($condition['value'] === null) {
                $where .= $key;
                foreach ($params as $p) {
                    $this->params[] = $p;
                }
            } elseif ($condition['comparison'] == "IN") {
                $values = is_array($condition['value']) ? array_values($condition['value']) : array($condition['value']);
                if (!$values) {
                    $values = array(""); // IN () est refusé par la base : même résultat que l'ancien IN ('')
                }
                $where .= self::addPrefixToValueName($key) . " IN (" . implode(",", array_fill(0, count($values), "?")) . ") ";
                foreach ($values as $v) {
                    $this->params[] = $v;
                }
            } else {
                $where .= self::addPrefixToValueName($key) . " " . $condition['comparison'] . " ? ";
                $this->params[] = $condition['value'];
            }
        }
        return $where;
    }
}
