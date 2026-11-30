<?php
/**
 * Super Arfooo - Migrations de la base de données
 *
 * Applique, dans l'ordre, les fichiers de database/migrations/ qui ne l'ont pas encore été,
 * et les note dans la table {prefix}schema_migrations.
 *  - .sql : le marqueur {PREFIX} est remplacé par le préfixe des tables ;
 *  - .php : migrations historiques 001 à 005 (données géographiques, etc.).
 * Utilisé par l'installateur, par l'administration (Système > Mise à jour de la base) et par bin/migrate.php.
 * Hors du dossier install/ pour rester disponible après la suppression de celui-ci.
 * Ne dépend pas du reste de l'application.
 *
 * Reprise après un arrêt : un fichier .sql est joué requête par requête, et le rang de la dernière requête
 * passée est noté dans la table (ligne « ~nom:empreinte:rang »). Relancée, la mise à jour reprend à la requête
 * suivante au lieu de buter sur « Duplicate column » pour ce qui était déjà fait. Si le fichier a changé entre
 * deux essais, elle repart du début en passant sur ce qui existe déjà (colonne, index ou table en double,
 * colonne ou index déjà retiré).
 */
class Migrator
{
    private $mysqli;
    private $prefix;
    private $dir;
    private $dbConfig;
    public $log = array();

    /**
     * $dbConfig : paramètres de connexion (DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PREFIX)
     * transmis aux migrations PHP historiques qui ouvrent leur propre connexion.
     */
    public function __construct(mysqli $mysqli, $prefix, $dir = null, ?array $dbConfig = null)
    {
        $this->mysqli = $mysqli;
        $this->dbConfig = $dbConfig;
        $this->prefix = (string) $prefix;
        $this->dir = $dir ? rtrim($dir, '/\\') . '/' : dirname(__DIR__) . '/database/migrations/';
        $this->mysqli->set_charset('utf8mb4');
    }

    private function table()
    {
        return $this->prefix . 'schema_migrations';
    }

    public function ensureTable()
    {
        $this->mysqli->query("CREATE TABLE IF NOT EXISTS `" . $this->table() . "` (
            `name` VARCHAR(190) NOT NULL,
            `appliedAt` DATETIME NOT NULL,
            PRIMARY KEY (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    /** Toutes les migrations disponibles, dans l'ordre */
    public function available()
    {
        $files = array_merge(glob($this->dir . '*.sql') ?: array(), glob($this->dir . '*.php') ?: array());
        $names = array_map('basename', $files);
        sort($names, SORT_STRING);
        return array_values(array_filter($names, function ($n) {
            return preg_match('/^\d{3}_[a-z0-9_]+\.(sql|php)$/i', $n);
        }));
    }

    public function applied()
    {
        $this->ensureTable();
        $out = array();
        // Les lignes « ~... » sont les repères d'une mise à jour interrompue, pas des mises à jour appliquées
        if ($res = $this->mysqli->query("SELECT `name` FROM `" . $this->table() . "` WHERE `name` NOT LIKE '~%'")) {
            while ($row = $res->fetch_assoc()) {
                $out[] = $row['name'];
            }
        }
        return $out;
    }

    /** Repère d'une mise à jour interrompue : array(empreinte du fichier, requêtes déjà passées), ou null */
    private function progress($name)
    {
        $stmt = $this->mysqli->prepare("SELECT `name` FROM `" . $this->table() . "` WHERE `name` LIKE ?");
        $like = '~' . addcslashes($name, '%_\\') . ':%';
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row || !preg_match('/:([0-9a-f]{12}):(\d+)$/', $row['name'], $m)) {
            return null;
        }
        return array($m[1], (int) $m[2]);
    }

    private function saveProgress($name, $hash, $done)
    {
        $this->clearProgress($name);
        $mark = '~' . $name . ':' . $hash . ':' . (int) $done;
        $stmt = $this->mysqli->prepare("INSERT IGNORE INTO `" . $this->table() . "` (`name`, `appliedAt`) VALUES (?, NOW())");
        $stmt->bind_param('s', $mark);
        $stmt->execute();
        $stmt->close();
    }

    private function clearProgress($name)
    {
        $stmt = $this->mysqli->prepare("DELETE FROM `" . $this->table() . "` WHERE `name` LIKE ?");
        $like = '~' . addcslashes($name, '%_\\') . ':%';
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $stmt->close();
    }

    public function pending()
    {
        return array_values(array_diff($this->available(), $this->applied()));
    }

    /**
     * Des mises à jour attendent-elles ? En lecture seule, pour le gestionnaire d'erreurs : la table de suivi
     * n'est pas créée si elle manque (un annuaire d'origine n'en a pas, et tout y est donc en attente).
     */
    public function hasPending()
    {
        $done = array();
        try {
            $res = @$this->mysqli->query("SELECT `name` FROM `" . $this->table() . "` WHERE `name` NOT LIKE '~%'");
        } catch (Throwable $e) {
            $res = false;
        }
        while ($res && ($row = $res->fetch_row())) {
            $done[] = $row[0];
        }
        return (bool) array_diff($this->available(), $done);
    }

    /** Note des migrations comme appliquées sans les exécuter (base déjà à jour par d'autres moyens) */
    public function markApplied(array $names)
    {
        $this->ensureTable();
        $stmt = $this->mysqli->prepare("INSERT IGNORE INTO `" . $this->table() . "` (`name`, `appliedAt`) VALUES (?, NOW())");
        foreach ($names as $name) {
            $stmt->bind_param('s', $name);
            $stmt->execute();
        }
    }

    /**
     * Applique les migrations en attente. S'arrête à la première erreur.
     * Retourne array('applied' => [...], 'error' => '' ou message)
     */
    public function run()
    {
        $done = array();
        foreach ($this->pending() as $name) {
            $error = $this->applyOne($name);
            if ($error !== '') {
                return array('applied' => $done, 'error' => $name . ' : ' . $error);
            }
            $this->markApplied(array($name));
            $this->clearProgress($name);
            $done[] = $name;
        }
        return array('applied' => $done, 'error' => '');
    }

    private function applyOne($name)
    {
        $file = $this->dir . $name;
        if (substr($name, -4) === '.sql') {
            $raw = (string) file_get_contents($file);
            return $this->runSql($name, str_replace('{PREFIX}', $this->prefix, $raw), substr(hash('sha256', $raw), 0, 12));
        }
        return $this->runPhp($file);
    }

    /** Erreurs MySQL qui veulent dire « déjà fait » : table, colonne ou index en double, colonne ou index déjà retiré */
    const ALREADY_DONE = array(1050, 1060, 1061, 1091);

    /**
     * Joue un fichier .sql requête par requête, en notant où il en est. Retourne '' ou le message d'erreur.
     */
    private function runSql($name, $sql, $hash)
    {
        $m = $this->mysqli;
        $statements = self::splitSql($sql);
        $previous = $this->progress($name);
        // Essai précédent interrompu : on reprend après la dernière requête passée (même fichier), ou du début
        // (fichier corrigé depuis). Dans les deux cas, ce qui existe déjà n'arrête plus la mise à jour.
        $resumed = $previous !== null;
        $start = $resumed && $previous[0] === $hash ? min($previous[1], count($statements)) : 0;
        if (!$resumed) {
            $this->saveProgress($name, $hash, 0);
        }
        foreach ($statements as $i => $statement) {
            if ($i < $start) {
                continue;
            }
            $error = '';
            $errno = 0;
            try {
                $r = $m->query($statement);
                if ($r instanceof mysqli_result) {
                    $r->free();
                } elseif ($r === false) {
                    $error = $m->error;
                    $errno = $m->errno;
                }
            } catch (mysqli_sql_exception $e) {
                $error = $e->getMessage();
                $errno = (int) $e->getCode();
            }
            if ($error !== '') {
                if ($resumed && in_array($errno, self::ALREADY_DONE, true)) {
                    $this->log[$name][] = 'déjà fait, requête ' . ($i + 1) . ' : ' . $error;
                } else {
                    return $error . ' (requête ' . ($i + 1) . ' sur ' . count($statements) . ')';
                }
            }
            $this->saveProgress($name, $hash, $i + 1);
        }
        return '';
    }

    /** Découpe un script SQL en requêtes (point-virgule hors guillemets et hors commentaires) */
    public static function splitSql($sql)
    {
        $queries = array();
        $current = '';
        $quote = '';
        $len = strlen($sql);
        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            if ($quote !== '') {
                $current .= $ch;
                if ($ch === '\\' && $i + 1 < $len) {
                    $current .= $sql[++$i];
                } elseif ($ch === $quote) {
                    $quote = '';
                }
                continue;
            }
            if ($ch === '#' || ($ch === '-' && substr($sql, $i, 2) === '--' && ($i + 2 >= $len || ctype_space($sql[$i + 2])))) {
                $end = strpos($sql, "\n", $i);
                $i = $end === false ? $len : $end - 1;
                continue;
            }
            if ($ch === '/' && substr($sql, $i, 2) === '/*') {
                $end = strpos($sql, '*/', $i + 2);
                $i = $end === false ? $len : $end + 1;
                continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $quote = $ch;
            }
            if ($ch === ';') {
                if (trim($current) !== '') {
                    $queries[] = trim($current);
                }
                $current = '';
                continue;
            }
            $current .= $ch;
        }
        if (trim($current) !== '') {
            $queries[] = trim($current);
        }
        return $queries;
    }

    /**
     * Migrations PHP historiques : 001, 004, 005 ouvrent leur propre connexion avec config/db.php ;
     * 002 et 003 utilisent $db (adaptateur ci-dessous) et $prefix.
     */
    private function runPhp($file)
    {
        $prefix = $this->prefix;
        $db = new MigrationDb($this->mysqli);
        $dbConfig = $this->dbConfig;
        ob_start();
        try {
            include $file;
        } catch (Throwable $e) {
            $this->log[basename($file)] = ob_get_clean();
            return $e->getMessage();
        }
        $this->log[basename($file)] = ob_get_clean();
        return '';
    }
}

/**
 * Adaptateur minimal reprenant les méthodes de la classe Database d'Arfooo
 * utilisées par les migrations 002 et 003.
 */
class MigrationDb
{
    private $m;

    public function __construct(mysqli $m)
    {
        $this->m = $m;
    }

    public function sqlQuery($sql)
    {
        return $this->m->query($sql);
    }

    public function sqlFetchArray($res)
    {
        return $res ? $res->fetch_assoc() : false;
    }

    public function sqlGetRow($sql)
    {
        $res = $this->m->query($sql);
        return ($res && $res->num_rows) ? $res->fetch_assoc() : false;
    }

    public function sqlGet($sql)
    {
        $res = $this->m->query($sql);
        if (!$res || !$res->num_rows) {
            return false;
        }
        $row = $res->fetch_row();
        return $row[0];
    }
}
