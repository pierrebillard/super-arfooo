<?php
/**
 * Super Arfooo - base de données : taille, optimisation, sauvegarde et restauration (tables de l'annuaire seulement)
 *
 * Réécrit en novembre 2026.
 * Taille, optimisation et sauvegarde limitées aux tables du préfixe ; format de sauvegarde limité à txt et gz.
 */
class DatabaseModel extends Model
{
    /** Tables de l'annuaire (préfixe), sans celles d'autres sites qui partageraient la base */
    private function tables()
    {
        $prefix = (string) Config::get("DB_PREFIX");
        $tables = array();
        foreach ($this->db->sqlGetAll("SHOW TABLES") as $row) {
            $table = current($row);
            if ($prefix === '' || stripos($table, $prefix) === 0) {
                $tables[] = $table;
            }
        }
        return $tables;
    }

    /** Taille des tables de l'annuaire (données et index), « 12.3 MiB » */
    function getTotalSize()
    {
        $prefix = (string) Config::get("DB_PREFIX");
        $bytes = 0;
        foreach ($this->db->sqlGetAll("SHOW TABLE STATUS") as $row) {
            if ($prefix === '' || stripos($row['Name'], $prefix) === 0) {
                $bytes += $row['Data_length'] + $row['Index_length'];
            }
        }
        $units = array("B", "KiB", "MiB");
        $i = 0;
        while ($bytes >= 1024 && $i < 2) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 1) . " " . $units[$i];
    }

    /** Version du serveur de base de données, telle qu'il l'annonce (« 10.4.32-MariaDB ») */
    function getServerVersion()
    {
        return (string) $this->db->sqlGet("SELECT VERSION()");
    }

    /** OPTIMIZE TABLE sur chaque table de l'annuaire */
    function optimize()
    {
        foreach ($this->tables() as $table) {
            $this->db->sqlGet("OPTIMIZE TABLE `" . str_replace("`", "``", $table) . "`");
        }
    }

    /**
     * Sauvegarde SQL des tables de l'annuaire : $outputMethod « txt » ou « gz » ; $action contient
     * « store » (fichier dans save/) et/ou « download » (envoyé au navigateur). Renvoie le nom du fichier.
     */
    function createBackup($outputMethod = "txt", $action = "download")
    {
        $outputMethod = $outputMethod === "gz" && function_exists('gzopen') ? "gz" : "txt";
        $date = date("Y-m-d H-i-s");
        $link = $this->db->getLink();
        $fileName = "backup-" . $date . "." . $outputMethod;
        $store = strpos($action, "store") !== false;
        // Écrite table par table, par paquets de lignes : une grosse base ne tient plus tout entière en mémoire.
        // Sans enregistrement demandé, le fichier passe par le dossier temporaire du serveur.
        $path = $store ? CODE_ROOT_DIR . "save/" . $fileName : tempnam(sys_get_temp_dir(), 'sa-backup-');
        $handle = $outputMethod === "gz" ? @gzopen($path, 'wb6') : @fopen($path, 'wb');
        if (!$handle) {
            throw new Exception("Backup file cannot be written: " . ($store ? "save/" . $fileName : "temporary folder"));
        }
        $write = function ($text) use ($handle, $outputMethod) {
            $written = $outputMethod === "gz" ? gzwrite($handle, $text) : fwrite($handle, $text);
            if ($written === false || $written < strlen($text)) {
                throw new Exception("Backup file cannot be written (disk full?)");
            }
        };

        // Dates écrites en heure universelle, et le fichier le dit : restaurée par un autre outil que l'annuaire
        // (phpMyAdmin, ligne de commande), une colonne TIMESTAMP ne se décale plus du fuseau de cet outil
        mysqli_query($link, "SET @sa_backup_tz = @@session.time_zone, time_zone = '+00:00'");
        try {
            // Jeu de caractères de la connexion et clés étrangères coupées : une table qui en référence une
            // autre plus loin dans l'ordre alphabétique se recrée quand même
            $write("# Database backup $date\n\nSET NAMES " . Config::get('DEFAULT_CHARSET') . ";\nSET @OLD_TIME_ZONE = @@TIME_ZONE;\n"
                 . "SET TIME_ZONE = '+00:00';\nSET FOREIGN_KEY_CHECKS = 0;");
            foreach ($this->tables() as $table) {
                $quoted = "`" . str_replace("`", "``", $table) . "`";
                $create = $this->db->sqlGet("SHOW CREATE TABLE $quoted");
                $write("\n\n# -- $table structure ---\n\nDROP TABLE IF EXISTS $table;\n" . $create['Create Table'] . ";\n\n");

                // Lecture au fil de l'eau : les lignes ne sont pas toutes chargées avant d'être écrites
                $res = mysqli_query($link, "SELECT * FROM $quoted", MYSQLI_USE_RESULT);
                if (!$res) {
                    throw new Exception("Backup: table $table cannot be read");
                }
                $rows = array();
                try {
                    while ($row = mysqli_fetch_row($res)) {
                        $values = array();
                        foreach ($row as $value) {
                            $values[] = $value === null ? "NULL" : "'" . mysqli_real_escape_string($link, (string) $value) . "'";
                        }
                        $rows[] = "\n(" . implode(", ", $values) . ")";
                        if (count($rows) >= 200) {
                            $write("INSERT INTO $table VALUES" . implode(",", $rows) . ";\n");
                            $rows = array();
                        }
                    }
                } finally {
                    mysqli_free_result($res);
                }
                if ($rows) {
                    $write("INSERT INTO $table VALUES" . implode(",", $rows) . ";");
                }
            }
            $write("\n\nSET FOREIGN_KEY_CHECKS = 1;\nSET TIME_ZONE = @OLD_TIME_ZONE;\n");
        } catch (Throwable $e) {
            $outputMethod === "gz" ? gzclose($handle) : fclose($handle);
            @unlink($path);
            throw $e;
        } finally {
            mysqli_query($link, "SET time_zone = @sa_backup_tz");
        }
        $closed = $outputMethod === "gz" ? gzclose($handle) : fclose($handle);
        clearstatcache(true, $path);
        // Une sauvegarde vide ou absente n'en est pas une : celui qui l'a demandée doit le savoir
        if (!$closed || !is_file($path) || filesize($path) < 100) {
            @unlink($path);
            throw new Exception("Backup file is missing or empty");
        }

        if (strpos($action, "download") !== false) {
            header("Content-Type: application/octet-stream");
            header("Content-Disposition: attachment; filename=\"$fileName\"");
            header("Content-Length: " . filesize($path));
            readfile($path);
        }
        if (!$store) {
            @unlink($path);
        }
        return $fileName;
    }

    /**
     * Restaure une sauvegarde (texte ou gzip, reconnu tout seul), requête par requête, arrêt à la
     * première erreur. Renvoie array('queries' => nombre exécuté, 'error' => message ou '').
     */
    function restoreBackup($path)
    {
        $sql = @file_get_contents($path);
        if ($sql === false || $sql === '') {
            return array('queries' => 0, 'error' => 'empty file');
        }
        if (substr($sql, 0, 2) === "\x1f\x8b") {
            $sql = @gzdecode($sql);
            if ($sql === false) {
                return array('queries' => 0, 'error' => 'gzip file unreadable');
            }
        }
        $link = $this->db->getLink();
        $count = 0;
        $error = '';
        mysqli_query($link, "SET FOREIGN_KEY_CHECKS = 0");
        foreach (self::splitSql($sql) as $query) {
            try {
                $ok = mysqli_query($link, $query);
            } catch (Throwable $e) {
                $ok = false;
            }
            if (!$ok) {
                $error = mysqli_error($link) . ' : ' . mb_substr($query, 0, 160);
                break;
            }
            $count++;
        }
        mysqli_query($link, "SET FOREIGN_KEY_CHECKS = 1");
        return array('queries' => $count, 'error' => $error);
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
            if ($ch === '#' || substr($sql, $i, 3) === '-- ') {
                $end = strpos($sql, "\n", $i);
                $i = $end === false ? $len : $end - 1;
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

    function sqlQuery($sql)
    {
        $this->db->sqlQuery($sql);
    }
}
