<?php
/**
 * Super Arfooo - Migration 031 : tables de l'annuaire en utf8mb4
 *
 * Arfooo créait ses tables en « utf8 » de MySQL (3 octets par caractère) : un émoji ou certains caractères
 * rares tapés par un webmaster devenaient « ???? », ou faisaient échouer l'enregistrement quand la base est
 * en mode strict (cas de la plupart des hébergements récents).
 *
 * Pour chaque table du préfixe qui n'est pas encore en utf8mb4 :
 *  1. les index B-tree qui dépasseraient la taille maximale d'une clé une fois en utf8mb4 (1 000 octets en
 *     MyISAM, 767 ou 3 072 en InnoDB selon le format des lignes) portent sur le début des colonnes texte
 *     (249 caractères pour une adresse de site en MyISAM, par exemple) ; les index plein texte n'ont pas
 *     de limite et ne changent pas ;
 *  2. la table est convertie en utf8mb4_general_ci : même règle de comparaison des textes que
 *     utf8_general_ci (une autre règle pourrait rendre égales deux valeurs jusqu'ici différentes et faire
 *     échouer un index unique).
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

$q = function ($sql) use ($db) {
    $res = $db->sqlQuery($sql);
    if ($res === false) {
        throw new RuntimeException("requête refusée : " . $sql);
    }
    return $res;
};
$all = function ($sql) use ($db, $q) {
    $res = $q($sql);
    $rows = array();
    while ($row = $db->sqlFetchArray($res)) {
        $rows[] = $row;
    }
    return $rows;
};
$quote = function ($value) {
    return "'" . str_replace(array("\\", "'"), array("\\\\", "\\'"), (string) $value) . "'";
};

$likePrefix = $quote(addcslashes((string) $prefix, "%_\\") . "%");
$tables = $all("SELECT TABLE_NAME, ENGINE, ROW_FORMAT, TABLE_COLLATION FROM information_schema.TABLES"
             . " WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE' AND TABLE_NAME LIKE $likePrefix");

foreach ($tables as $t) {
    $table = $t['TABLE_NAME'];
    if (stripos((string) $t['TABLE_COLLATION'], 'utf8mb4') === 0) {
        continue;
    }

    // Taille maximale d'une clé pour ce moteur
    if (strcasecmp($t['ENGINE'], 'InnoDB') === 0) {
        $maxBytes = in_array(strtoupper((string) $t['ROW_FORMAT']), array('DYNAMIC', 'COMPRESSED'), true) ? 3072 : 767;
    } else {
        $maxBytes = 1000;
    }

    // Colonnes des index B-tree, avec leur longueur en caractères une fois en utf8mb4
    $parts = $all("SELECT s.INDEX_NAME, s.NON_UNIQUE, s.SEQ_IN_INDEX, s.COLUMN_NAME, s.SUB_PART, c.CHARACTER_SET_NAME,"
                . " c.CHARACTER_MAXIMUM_LENGTH, c.DATA_TYPE"
                . " FROM information_schema.STATISTICS s JOIN information_schema.COLUMNS c"
                . " ON c.TABLE_SCHEMA = s.TABLE_SCHEMA AND c.TABLE_NAME = s.TABLE_NAME AND c.COLUMN_NAME = s.COLUMN_NAME"
                . " WHERE s.TABLE_SCHEMA = DATABASE() AND s.TABLE_NAME = " . $quote($table)
                . " AND s.INDEX_TYPE = 'BTREE' ORDER BY s.INDEX_NAME, s.SEQ_IN_INDEX");
    $indexes = array();
    foreach ($parts as $p) {
        $indexes[$p['INDEX_NAME']]['unique'] = !$p['NON_UNIQUE'];
        $indexes[$p['INDEX_NAME']]['cols'][] = $p;
    }

    $alter = array();
    foreach ($indexes as $name => $index) {
        $bytes = 0;
        foreach ($index['cols'] as $c) {
            $bytes += $c['CHARACTER_SET_NAME'] !== null
                ? 4 * (int) ($c['SUB_PART'] !== null ? $c['SUB_PART'] : $c['CHARACTER_MAXIMUM_LENGTH']) + 2
                : 8;
        }
        if ($bytes <= $maxBytes) {
            continue;
        }
        // Raccourcir la plus longue colonne texte jusqu'à ce que la clé tienne
        $lengths = array();
        foreach ($index['cols'] as $i => $c) {
            if ($c['CHARACTER_SET_NAME'] !== null) {
                $lengths[$i] = (int) ($c['SUB_PART'] !== null ? $c['SUB_PART'] : $c['CHARACTER_MAXIMUM_LENGTH']);
            }
        }
        while ($bytes > $maxBytes && $lengths) {
            arsort($lengths);
            $i = key($lengths);
            $cut = min($lengths[$i] - 1, (int) ceil(($bytes - $maxBytes) / 4));
            if ($cut < 1) {
                break;
            }
            $lengths[$i] -= $cut;
            $bytes -= 4 * $cut;
        }
        if ($bytes > $maxBytes) {
            throw new RuntimeException("index $name de $table impossible à raccourcir");
        }
        $cols = array();
        foreach ($index['cols'] as $i => $c) {
            $col = "`" . str_replace("`", "``", $c['COLUMN_NAME']) . "`";
            if (isset($lengths[$i])) {
                $col .= "(" . $lengths[$i] . ")";
            }
            $cols[] = $col;
        }
        if ($name === 'PRIMARY') {
            $alter[] = "DROP PRIMARY KEY, ADD PRIMARY KEY (" . implode(", ", $cols) . ")";
        } else {
            $n = "`" . str_replace("`", "``", $name) . "`";
            $alter[] = "DROP INDEX $n, ADD " . ($index['unique'] ? "UNIQUE " : "") . "INDEX $n (" . implode(", ", $cols) . ")";
        }
    }

    $sqlTable = "`" . str_replace("`", "``", $table) . "`";
    if ($alter) {
        $q("ALTER TABLE $sqlTable " . implode(", ", $alter));
        echo "$table : index raccourcis (" . count($alter) . ")\n";
    }
    $q("ALTER TABLE $sqlTable CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "$table : utf8mb4\n";
}
