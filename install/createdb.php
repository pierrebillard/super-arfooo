<?php
/**
 * Super Arfooo - Assistant d'installation : création de la base d'un annuaire neuf
 *
 * Réécrit en novembre 2026. L'ancien fichier créait les tables d'Arfooo de 2010, que 33 mises à jour
 * transformaient ensuite une à une. Celui-ci crée directement la base dans son état final :
 *   install/schema.php : structure des tables ;
 *   install/seed.php   : lignes de départ, et liste des mises à jour déjà comprises.
 *   install/messages.php : messages de départ (e-mails, accueil, conditions) en français et en anglais.
 * Ces deux fichiers sont fabriqués par bin/build-install-schema.php à partir d'une vraie installation.
 * Les mises à jour ajoutées depuis sont appliquées ensuite par l'assistant (components/Migrator.php).
 */

/**
 * Crée les tables et les remplit.
 * @param string $tablesPrefix préfixe des tables
 * @param string $siteRootUrl adresse de l'annuaire, avec le « / » final
 * @param string $language langue de l'annuaire : fr ou en
 * @param string $urlRewriting « 1 » : adresses lisibles ; « 0 » : adresses classiques (choix de l'étape 1,
 *        que l'ancien fichier ignorait : il enregistrait toujours « 1 »)
 * @return array nom de la table => array('created' => bool, 'message' => erreur du serveur)
 */
function createDbTables($tablesPrefix, $siteRootUrl, $language, $urlRewriting)
{
    $db = $GLOBALS["___mysqli_ston"];
    $schema = require __DIR__ . '/schema.php';
    $seed = require __DIR__ . '/seed.php';
    $french = $language == 'fr';

    // Valeurs propres à cet annuaire, à la place des repères de install/seed.php
    $values = array(
        '{SITE_ROOT_URL}' => (string) $siteRootUrl,
        '{LANGUAGE}' => (string) $language,
        '{URL_REWRITING}' => (string) $urlRewriting === '0' ? '0' : '1',
        '{OPENING_DATE}' => date("Y-m-d"),
        // Titre et description de départ, modifiables dans Configurations
        '{SITE_TITLE}' => $french ? 'Super Arfooo : annuaire de référencement SEO' : 'Super Arfooo: SEO website directory',
        '{SITE_DESCRIPTION}' => $french
            ? "Inscrivez votre site dans un annuaire de référencement SEO : la catégorie se trouve d'après votre adresse et chaque site a sa fiche détaillée."
            : 'Submit your website to an SEO website directory: the category is found from your address and every website gets a detailed listing.',
        // Clés secrètes, tirées au hasard pour chaque annuaire
        '{RANDOM_32}' => bin2hex(random_bytes(16)),
        '{RANDOM_64}' => bin2hex(random_bytes(32)),
    );

    $run = function ($sql) use ($db) {
        try {
            return mysqli_query($db, $sql) ? '' : (string) mysqli_error($db);
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    };

    // 1. Les tables
    $tableStats = array();
    foreach ($schema as $name => $sql) {
        $error = $run(str_replace('{PREFIX}', $tablesPrefix, $sql));
        $tableStats[$name] = array('created' => $error === '', 'message' => $error);
    }
    foreach ($tableStats as $state) {
        if (!$state['created']) {
            return $tableStats;
        }
    }

    // 2. Les lignes de départ ; une ligne refusée marque sa table en échec
    $quote = function ($value) use ($db, $values) {
        if ($value === null) {
            return 'NULL';
        }
        if (isset($values[$value])) {
            $value = $values[$value];
        }
        return "'" . mysqli_real_escape_string($db, (string) $value) . "'";
    };
    foreach ($seed['rows'] as $name => $table) {
        $columns = '`' . implode('`, `', $table['columns']) . '`';
        foreach ($table['rows'] as $row) {
            $error = $run("INSERT INTO `" . $tablesPrefix . $name . "` (" . $columns . ") VALUES (" . implode(', ', array_map($quote, $row)) . ")");
            if ($error !== '') {
                $tableStats[$name] = array('created' => false, 'message' => $error);
                return $tableStats;
            }
        }
    }

    // Messages de départ dans la langue de l'annuaire (install/messages.php) : e-mails, texte d'accueil, conditions
    // d'utilisation. L'image de install/seed.php est en français ; un annuaire en anglais partait avec.
    $messages = require __DIR__ . '/messages.php';
    foreach ($messages[$french ? 'fr' : 'en'] as $messageId => $fields) {
        $sets = array();
        foreach ($fields as $column => $text) {
            $sets[] = "`" . $column . "` = '" . mysqli_real_escape_string($db, $text) . "'";
        }
        $error = $run("UPDATE `" . $tablesPrefix . "custommessages` SET " . implode(', ', $sets)
                    . " WHERE `messageId` = '" . mysqli_real_escape_string($db, $messageId) . "'");
        if ($error !== '') {
            $tableStats['custommessages'] = array('created' => false, 'message' => $error);
            return $tableStats;
        }
    }

    // Les adresses libres des catégories n'existent qu'avec les adresses lisibles : sans elles, on les coupe,
    // comme le fait l'administration (sinon les pages de catégorie se redirigent sur elles-mêmes)
    if ($values['{URL_REWRITING}'] === '0') {
        $error = $run("UPDATE `" . $tablesPrefix . "settings` SET `value` = '0' WHERE `key` = 'advancedUrlRewritingEnabled'");
        if ($error !== '') {
            $tableStats['settings'] = array('created' => false, 'message' => $error);
            return $tableStats;
        }
    }

    // 3. Les mises à jour déjà comprises dans cette image : notées comme appliquées
    foreach ($seed['migrations'] as $migration) {
        $error = $run("INSERT INTO `" . $tablesPrefix . "schema_migrations` (`name`, `appliedAt`) VALUES ("
                    . "'" . mysqli_real_escape_string($db, $migration) . "', NOW())");
        if ($error !== '') {
            $tableStats['schema_migrations'] = array('created' => false, 'message' => $error);
            return $tableStats;
        }
    }
    return $tableStats;
}
