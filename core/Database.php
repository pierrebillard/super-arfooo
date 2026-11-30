<?php
/**
 * Super Arfooo - accès à la base de données MySQL / MariaDB
 *
 * Réécrit en novembre 2026. Les valeurs venues de l'extérieur partent en requêtes préparées : la base les reçoit
 * à part du texte de la requête, une injection SQL n'est donc plus possible par ces chemins.
 * Les noms des méthodes restent ceux de l'ancienne classe, utilisés partout dans le script.
 *
 * Valeurs transmises comme chaînes de caractères (type « s ») : la base les compare et les convertit exactement
 * comme les anciennes valeurs entre apostrophes. null part en NULL.
 */
class Database extends CoreObject
{
    private $dbHost;
    private $dbUser;
    private $dbPass;
    private $dbName;

    /** @var mysqli|null */
    private $link = null;
    private $debug = false;
    private $lastInsertId = false;
    private $lastAffectedRows = 0;
    private $queriesCnt = 0;
    private $queriesTime = 0;
    private static $instance = null;

    /**
     * @return Database
     */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }


    public function __construct()
    {
        $this->dbHost = Config::get("DB_HOST");
        $this->dbUser = Config::get("DB_USER");
        $this->dbPass = Config::get("DB_PASS");
        $this->dbName = Config::get("DB_NAME");
    }

    /** Mode débogage : chaque requête, avec ses valeurs et sa durée, part dans le journal PHP */
    public function setDebug($value)
    {
        $this->debug = (bool) $value;
    }

    /**
     * Ouvre la connexion (appelée d'elle-même à la première requête).
     * Le détail d'un échec part dans le journal (save/error.html), jamais à l'écran du visiteur,
     * sauf si l'administrateur a activé l'affichage des erreurs pour un dépannage (voir ErrorHandler).
     */
    public function connect()
    {
        if ($this->link) {
            return;
        }
        $link = @mysqli_connect($this->dbHost, $this->dbUser, $this->dbPass);
        if (!$link) {
            trigger_error("Connexion au serveur MySQL impossible : " . mysqli_connect_error(), E_USER_WARNING);
        }
        if (!@mysqli_select_db($link, $this->dbName)) {
            trigger_error("Base de données introuvable : " . mysqli_error($link), E_USER_WARNING);
        }
        $this->link = $link;
        $this->sqlQuery("SET NAMES " . Config::get('DEFAULT_CHARSET'));
        // Même heure que PHP (Europe/Paris, heure d'été comprise)
        $this->sqlQuery("SET time_zone = '" . date('P') . "'");
    }

    /**
     * Connexion mysqli, ouverte si besoin
     * @return mysqli
     */
    public function getLink()
    {
        $this->connect();
        return $this->link;
    }

    /**
     * Exécute une requête.
     * Sans $params : requête directe. Avec $params : requête préparée, un « ? » par valeur, dans l'ordre.
     * @param string $sql
     * @param array $params
     * @return mysqli_result|bool
     */
    public function sqlQuery($sql, array $params = array())
    {
        $this->connect();
        $params = array_values($params);
        $startTime = microtime(true);

        if (!$params) {
            $res = mysqli_query($this->link, $sql);
            if ($res !== false) {
                $insertId = mysqli_insert_id($this->link);
                $this->lastInsertId = $insertId === null ? false : $insertId;
                $this->lastAffectedRows = mysqli_affected_rows($this->link);
            }
        } else {
            $res = $this->runPrepared($sql, $params);
        }

        $queryTime = microtime(true) - $startTime;
        if ($this->debug) {
            error_log(sprintf("[Super Arfooo SQL %.4f s] %s", $queryTime, self::interpolate($sql, $params)));
        }

        $this->queriesCnt++;
        $this->queriesTime += $queryTime;
        Display::set("queriesCount", $this->queriesCnt);
        Display::set("queriesTime", $this->queriesTime);

        // Requête refusée (quand mysqli ne lève pas d'exception) : la requête et l'erreur vont dans le journal
        if ($res === false) {
            trigger_error("Erreur SQL " . mysqli_errno($this->link) . " : " . mysqli_error($this->link)
                          . " | Requête : " . self::interpolate($sql, $params), E_USER_WARNING);
        }

        return $res;
    }

    /**
     * Requête préparée : toutes les valeurs liées comme chaînes, null comme NULL
     * @return mysqli_result|bool
     */
    private function runPrepared($sql, array $params)
    {
        $stmt = mysqli_prepare($this->link, $sql);
        if ($stmt === false) {
            return false;
        }
        $values = array();
        foreach ($params as $value) {
            $values[] = $value === null ? null : (is_bool($value) ? ($value ? "1" : "") : (string) $value);
        }
        $stmt->bind_param(str_repeat("s", count($values)), ...$values);
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }
        $res = $stmt->field_count > 0 ? DatabaseResult::fromMysqli($stmt->get_result()) : true;
        $this->lastInsertId = $stmt->insert_id;
        $this->lastAffectedRows = $stmt->affected_rows;
        $stmt->close();
        return $res;
    }

    /**
     * Texte de la requête avec ses valeurs, pour le journal (jamais renvoyé à la base)
     */
    public static function interpolate($sql, array $params)
    {
        if (!$params) {
            return $sql;
        }
        $params = array_values($params);
        $out = "";
        $i = 0;
        $quote = null;
        $len = strlen($sql);
        for ($p = 0; $p < $len; $p++) {
            $ch = $sql[$p];
            if ($quote !== null) {
                $out .= $ch;
                if ($ch === "\\" && $p + 1 < $len) {
                    $out .= $sql[++$p];
                } elseif ($ch === $quote) {
                    $quote = null;
                }
            } elseif ($ch === "'" || $ch === '"' || $ch === "`") {
                $quote = $ch;
                $out .= $ch;
            } elseif ($ch === "?" && $i < count($params)) {
                $v = $params[$i++];
                $out .= $v === null ? "NULL" : "'" . addslashes(is_bool($v) ? ($v ? "1" : "") : (string) $v) . "'";
            } else {
                $out .= $ch;
            }
        }
        return $out;
    }

    /**
     * Partie « valeur » d'un INSERT ou d'un UPDATE.
     * Clé commençant par « _ » : expression SQL écrite telle quelle (NOW(), compteur + 1...), jamais une valeur
     * venue d'un visiteur.
     */
    private static function valueSql($key, $value, array &$params)
    {
        if ($key[0] == "_") {
            return (string) $value;
        }
        if ($value === null) {
            return "NULL";
        }
        $params[] = $value;
        return "?";
    }

    /**
     * UPDATE : $vars = colonne => valeur ; $where et $params viennent en général d'une Criteria
     * @return mysqli_result|bool
     */
    public function sqlUpdate($tabname, $vars, $where = "", array $params = array())
    {
        $set = array();
        $values = array();
        foreach ($vars as $key => $value) {
            $set[] = ltrim($key, "_") . "=" . self::valueSql($key, $value, $values);
        }
        $sql = "UPDATE $tabname SET " . implode(", ", $set);
        if (!empty($where)) {
            $sql .= " WHERE $where";
        }
        return $this->sqlQuery($sql, array_merge($values, array_values($params)));
    }

    /**
     * INSERT d'une ligne, ou de plusieurs lignes ($multi) ayant les mêmes colonnes
     * @return mysqli_result|bool
     */
    public function sqlInsert($tabname, $varsTab, $multi = false)
    {
        if (!$multi) {
            $varsTab = array($varsTab);
        }
        $columns = array();
        foreach (array_keys($varsTab[0]) as $key) {
            $columns[] = ltrim($key, "_");
        }
        $params = array();
        $rows = array();
        foreach ($varsTab as $vars) {
            $vals = array();
            foreach ($vars as $key => $value) {
                $vals[] = self::valueSql($key, $value, $params);
            }
            $rows[] = "(" . implode(",", $vals) . ")";
        }
        $sql = "INSERT INTO $tabname(" . implode(", ", $columns) . ") VALUES" . implode(", ", $rows);
        return $this->sqlQuery($sql, $params);
    }

    public function sqlMultiInsert($tabname, $varsTab)
    {
        return $this->sqlInsert($tabname, $varsTab, true);
    }

    /**
     * @return mysqli_result|bool
     */
    public function sqlDelete($tabname, $where = "", array $params = array())
    {
        $sql = "DELETE FROM $tabname";
        if ($where) {
            $sql .= " WHERE $where";
        }
        return $this->sqlQuery($sql, $params);
    }

    /**
     * SELECT simple ; $joins = array(table, colonne commune) pour un LEFT JOIN
     * @return mysqli_result|bool
     */
    public function sqlSelect($tabname, $arrWhat = "*", $where = "", $options = "", $joins = "", array $params = array())
    {
        $tables = is_array($tabname) ? implode(", ", $tabname) : $tabname;
        $columns = !is_array($arrWhat) ? $arrWhat : ($arrWhat ? implode(", ", $arrWhat) : "*");
        // Même texte que l'ancienne méthode, espace après la table compris
        $sql = "SELECT $columns FROM $tables ";
        if (is_array($joins) && count($joins) == 2) {
            list($joined, $shared) = array_values($joins);
            $sql .= " LEFT JOIN $joined ON $tables.$shared = $joined.$shared";
        }
        $sql .= empty($where) ? "" : " WHERE $where";
        $sql .= empty($options) ? "" : " $options";
        return $this->sqlQuery($sql, $params);
    }

    /** Identifiant créé par le dernier INSERT */
    public function insertID()
    {
        return $this->lastInsertId;
    }

    /** Nombre de lignes touchées par la dernière requête */
    public function affectedRows()
    {
        return $this->lastAffectedRows;
    }

    /**
     * @param mysqli_result $res
     * @return array|null
     */
    public function sqlFetchArray($res)
    {
        return $res instanceof DatabaseResult ? $res->fetchAssoc() : mysqli_fetch_assoc($res);
    }

    /**
     * @param mysqli_result $res
     * @return int
     */
    public function sqlNumRows($res)
    {
        return $res instanceof DatabaseResult ? $res->numRows() : mysqli_num_rows($res);
    }

    /**
     * Texte complet de la requête à partir de ses morceaux : soit $what est déjà une requête complète,
     * soit SELECT $what FROM $tabname WHERE $where $opt
     */
    private static function buildSql($what, $tabname, $where, $opt)
    {
        $sql = $tabname != "" ? "SELECT $what FROM $tabname" : $what;
        $sql .= $where != "" ? " WHERE $where" : "";
        return $opt != "" ? $sql . " $opt" : $sql;
    }

    /**
     * Une valeur (une colonne) ou une ligne (plusieurs colonnes) ; false si aucune ligne
     * @return string|array|false
     */
    public function sqlGet($what, $tabname = "", $where = "", $opt = "", array $params = array())
    {
        $res = $this->sqlQuery(self::buildSql($what, $tabname, $where, $opt), $params);
        if ($this->sqlNumRows($res) == 0) {
            return false;
        }
        if (($res instanceof DatabaseResult ? $res->numFields() : mysqli_num_fields($res)) > 1) {
            return $this->sqlFetchArray($res);
        }
        return $this->mysqli_result($res, 0, 0);
    }

    /**
     * Valeur d'une case d'un résultat ($col : numéro ou nom de colonne)
     * @return mixed|false
     */
    public function mysqli_result($res, $row = 0, $col = 0)
    {
        $rows = $this->sqlNumRows($res);
        if ($rows && $row <= ($rows - 1) && $row >= 0) {
            if ($res instanceof DatabaseResult) {
                $res->seek($row);
                $resrow = is_numeric($col) ? $res->fetchRow() : $res->fetchAssoc();
            } else {
                mysqli_data_seek($res, $row);
                $resrow = is_numeric($col) ? mysqli_fetch_row($res) : mysqli_fetch_assoc($res);
            }
            if (isset($resrow[$col])) {
                return $resrow[$col];
            }
        }
        return false;
    }

    /**
     * Première ligne ; false si aucune
     * @return array|false
     */
    public function sqlGetRow($what, $tabname = "", $where = "", $opt = "", array $params = array())
    {
        $res = $this->sqlQuery(self::buildSql($what, $tabname, $where, $opt), $params);
        if ($this->sqlNumRows($res) == 0) {
            return false;
        }
        return $this->sqlFetchArray($res);
    }

    /**
     * Toutes les lignes
     * @return array
     */
    public function sqlGetAll($what, $tabname = "", $where = "", $opt = "", array $params = array())
    {
        $res = $this->sqlQuery(self::buildSql($what, $tabname, $where, $opt), $params);
        $rows = array();
        for ($row = $this->sqlFetchArray($res); $row; $row = $this->sqlFetchArray($res)) {
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * Nombre de lignes de $tabname répondant à $where
     * @return int
     */
    public function sqlCount($tabname, $where = "", array $params = array())
    {
        $sql = "SELECT count(*) as cnt FROM $tabname";
        if ($where != "") {
            $sql .= " WHERE $where";
        }
        $row = $this->sqlFetchArray($this->sqlQuery($sql, $params));
        return intval($row['cnt']);
    }

    public function getLastInsertId()
    {
        return $this->lastInsertId;
    }

    /** Nombre de requêtes envoyées pendant la page (pied de page de l'administration) */
    public function getTotalQueriesCount()
    {
        return $this->queriesCnt;
    }

    /** Ancien nom de getTotalQueriesCount(), gardé pour les thèmes qui l'appellent */
    public function getQueriesCnt()
    {
        return $this->getTotalQueriesCount();
    }

    /** Temps passé dans la base pendant la page, en secondes */
    public function getTotalQueriesTime()
    {
        return $this->queriesTime;
    }
}

/**
 * Résultat d'une requête préparée, lu en entier puis rendu sous la même forme que le résultat d'une requête
 * directe : chaque valeur en chaîne de caractères, comme la base l'écrit en texte (une requête préparée rend
 * sinon des nombres PHP, et un FLOAT comme 3.1 reviendrait en 3.0999999046325684).
 */
class DatabaseResult
{
    private $names = array();
    private $rows = array();
    private $pos = 0;

    public static function fromMysqli(mysqli_result $result)
    {
        $r = new self();
        $types = array();
        $decimals = array();
        foreach ($result->fetch_fields() as $field) {
            $r->names[] = $field->name;
            $types[] = $field->type;
            $decimals[] = $field->decimals;
        }
        while ($row = $result->fetch_row()) {
            foreach ($row as $i => $value) {
                if ($value !== null && !is_string($value)) {
                    $row[$i] = self::text($value, $types[$i], $decimals[$i]);
                }
            }
            $r->rows[] = $row;
        }
        $result->free();
        return $r;
    }

    /**
     * Écriture texte d'un nombre, comme MariaDB / MySQL l'envoie pour une requête directe :
     * FLOAT avec 6 chiffres significatifs, DOUBLE avec le plus petit nombre de chiffres qui redonne la même
     * valeur (17 au plus), zéros finaux retirés, notation scientifique (1e15, 1.23457e17) au-delà de 10^15.
     * Nombre de décimales fixé par la requête (ROUND(x, 1)) : toujours ce nombre de décimales (7.0).
     * Au-delà de 10^15, MariaDB suit des règles de largeur que ce code ne reproduit pas à l'identique.
     */
    private static function text($value, $type, $decimals = 31)
    {
        if (!is_float($value) || is_nan($value) || is_infinite($value)) {
            return (string) $value;
        }
        if ($decimals > 0 && $decimals < 31) {
            return sprintf("%." . $decimals . "F", $value);
        }
        if ($value == 0) {
            return "0";
        }
        if ($type == MYSQLI_TYPE_FLOAT) {
            $sci = sprintf("%.5e", $value);
        } else {
            for ($d = 1; $d <= 17; $d++) {
                $sci = sprintf("%." . ($d - 1) . "e", $value);
                if ((float) $sci == $value) {
                    break;
                }
            }
        }
        list($mantissa, $exp) = explode("e", $sci);
        $exp = (int) $exp;
        $sign = $mantissa[0] === "-" ? "-" : "";
        $digits = rtrim(str_replace(array("-", "."), "", $mantissa), "0");
        if ($digits === "") {
            return "0";
        }
        if ($exp >= 15 || $exp < -15) {
            return $sign . $digits[0] . (strlen($digits) > 1 ? "." . substr($digits, 1) : "") . "e" . $exp;
        }
        if ($exp < 0) {
            return $sign . "0." . str_repeat("0", -$exp - 1) . $digits;
        }
        if (strlen($digits) <= $exp + 1) {
            return $sign . $digits . str_repeat("0", $exp + 1 - strlen($digits));
        }
        return $sign . substr($digits, 0, $exp + 1) . "." . substr($digits, $exp + 1);
    }

    public function numRows()
    {
        return count($this->rows);
    }

    public function numFields()
    {
        return count($this->names);
    }

    public function seek($pos)
    {
        $this->pos = (int) $pos;
    }

    /** @return array|null */
    public function fetchRow()
    {
        if (!isset($this->rows[$this->pos])) {
            return null;
        }
        return $this->rows[$this->pos++];
    }

    /** @return array|null comme mysqli_fetch_assoc : une colonne en double garde la dernière valeur */
    public function fetchAssoc()
    {
        $row = $this->fetchRow();
        if ($row === null) {
            return null;
        }
        $assoc = array();
        foreach ($this->names as $i => $name) {
            $assoc[$name] = $row[$i];
        }
        return $assoc;
    }
}
