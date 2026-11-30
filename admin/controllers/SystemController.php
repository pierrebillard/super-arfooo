<?php
/**
 * Super Arfooo - administration : système (versions et mises à jour, compte Super Webmaster,
 * sauvegarde, restauration et optimisation de la base, sécurité, informations du serveur)
 *
 * Réécrit en novembre 2026.
 */

class Admin_SystemController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    function indexAction()
    {
        $this->checkScriptVersion();
        // Retour du bouton « Vérifier maintenant » : relu à l'instant, ou Super Webmaster n'a pas répondu
        $checked = (string) ($_GET['checked'] ?? '');
        $this->set("checkedNow", in_array($checked, array('ok', 'ko'), true) ? $checked : '');
    }

    /** « Vérifier maintenant » : relit la dernière version tout de suite, sans attendre le cache de 24 heures */
    function checkNowAction()
    {
        $state = '';
        if ($this->validAdminPost()) {
            $result = UpdateChecker::refresh();
            $state = $result['ok'] ? 'ok' : 'ko';
        }
        $this->redirect($this->moduleLink("index") . ($state !== '' ? "?checked=" . $state : ""));
    }

    /**
     * Version installée et dernière version publiée par Super Webmaster
     * (l'ancienne adresse script.arfooo.com n'appartient plus au projet)
     */
    function checkScriptVersion()
    {
        $info = UpdateChecker::versionInfo();
        $latest = UpdateChecker::latest();
        $newer = $latest && $latest['isNewer'];

        $this->set("currentVersion", $info['current']);
        $this->set("lastVersion", $latest ? $latest['version'] : "-");
        $this->set("newVersionAvailable", $newer);
        $this->set("latestUpdate", $latest);
        $this->set("pendingMigrationsCount", count(UpdateChecker::pendingMigrations()));
        $token = $this->adminFormToken();
        $all = Config::getAll();
        $this->set("updateCheckEnabled", !isset($all['updateCheckEnabled']) || $all['updateCheckEnabled']);
        $this->set("token", $token);
        // Mise à jour en un clic possible ? (sinon, la raison est affichée et la méthode classique reste décrite)
        $obstacles = Updater::obstacles();
        $this->set("updateObstacles", $obstacles);
        $this->set("canSelfUpdate", $newer && !empty($latest['zip']) && !$obstacles);
        // Clé de licence : absente, ou refusée par Super Webmaster au dernier passage (401 inconnue ou révoquée, 409 autre annuaire)
        $this->set("licenceLinked", SuperWebmasterAccount::linked());
        $this->set("licenceState", UpdateChecker::licenceState());
    }

    /** Mise à jour en un clic : sauvegarde, téléchargement signé, copie, base, caches (components/Updater.php) */
    function selfUpdateAction()
    {
        $session = Session::getInstance();
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            // Compte rendu de la mise à jour qui vient de finir (voir plus bas), lu une seule fois
            $report = $session->get('selfUpdateReport');
            if (!is_array($report) || !isset($report['log']) || !is_array($report['log'])) {
                $this->redirect($this->moduleLink("index"));
            }
            $session->del('selfUpdateReport');
            $this->set("log", $this->selfUpdateLabels($report['log']));
            $this->set("ok", !empty($report['ok']));
            $this->set("newVersion", UpdateChecker::versionInfo()['current']);
            return;
        }
        $log = array();
        if (!$this->validAdminPost()) {
            $log[] = array('key' => 'token', 'ok' => false, 'detail' => '');
            $ok = false;
        } elseif ($obstacles = Updater::obstacles()) {
            foreach ($obstacles as $obstacle) {
                $log[] = array('key' => 'obstacle_' . $obstacle, 'ok' => false, 'detail' => '');
            }
            $ok = false;
        } else {
            $updater = new Updater();
            $ok = $updater->run($this->database);
            $log = $updater->log();
        }

        // Le compte rendu s'affiche sur une page neuve. Cette demande-ci a commencé avec les fichiers de l'ancienne
        // version : ses classes sont en mémoire, alors que la vue et les gabarits seraient lus dans la nouvelle.
        // Ce mélange a déjà donné une erreur fatale à la place du compte rendu (de la 1.0.0-beta à la suivante).
        $session->set('selfUpdateReport', array('log' => $log, 'ok' => $ok));
        $this->redirect($this->moduleLink("selfUpdate"));
    }

    /** Libellés des étapes du compte rendu, et explication traduite d'un code d'erreur connu (« zip: ... ») */
    private function selfUpdateLabels(array $log)
    {
        foreach ($log as $i => $row) {
            $key = isset($row['key']) ? (string) $row['key'] : '';
            $detail = isset($row['detail']) ? (string) $row['detail'] : '';
            $log[$i] = array('key' => $key, 'ok' => !empty($row['ok']), 'detail' => $detail, 'label' => _t('selfUpdate_step_' . $key));
            $code = preg_replace('/:.*$/', '', $detail);
            if (empty($row['ok']) && preg_match('/^[a-z]+$/', $code) && _t('selfUpdate_err_' . $code) !== 'selfUpdate_err_' . $code) {
                $log[$i]['detail'] = _t('selfUpdate_err_' . $code);
            }
        }
        return $log;
    }

    /** Clé de licence de l'annuaire (mises à jour, PageRank des fiches, liste publique des annuaires, thèmes et plugins) */
    function accountAction()
    {
        $message = '';
        if ($this->validAdminPost()) {
            $key = empty($this->request->unlink) ? strtoupper(trim((string) $this->request->swAccountKey)) : '';
            if ($key !== '' && strncmp($key, 'SA-', 3) !== 0) {
                $key = trim((string) $this->request->swAccountKey); // clé d'avant les licences : sa casse compte
            }
            if ($key === '' && empty($this->request->unlink)) {
                // Champ laissé vide : rien ne change. Seul le bouton « Retirer la clé » retire une clé enregistrée
                // (avant, « Enregistrer » sans coller de clé effaçait celle de l'annuaire et coupait les mises à jour).
                $message = 'empty';
            } elseif ($key !== '' && !SuperWebmasterAccount::validKey($key)) {
                $message = 'invalid';
            } else {
                // La clé est présentée à Super Webmaster avant d'être gardée : inconnue, révoquée ou prise par un autre
                // annuaire, elle est refusée ici. Serveur injoignable : elle est gardée, et vérifiée au prochain passage.
                $contact = $key === '' ? null : SuperWebmasterAccount::contact('contact', '', $key);
                if ($contact !== null && $contact['code'] === 401) {
                    $message = 'unknown';
                } elseif ($contact !== null && $contact['code'] === 409) {
                    $message = 'used';
                } else {
                    $this->setting->set('swAccountKey', $key);
                    Config::set('swAccountKey', $key);
                    Cacher::getInstance()->clean("tag", array("setting"));
                    @unlink(CODE_ROOT_DIR . 'cache/update_info.json');
                    // Ni 200, ni 401, ni 409 (panne, service pas encore ouvert) : comme une absence de réponse
                    $message = $key === '' ? 'unlinked' : (($contact === null || $contact['code'] !== 200) ? 'offline' : 'linked');
                }
            }
        }
        $this->set("linked", SuperWebmasterAccount::linked());
        $this->set("keyHint", SuperWebmasterAccount::keyHint());
        $this->set("accountUrl", SuperWebmasterAccount::accountUrl());
        $this->set("message", $message);
        $this->set("token", $this->adminFormToken());
    }

    /** Active ou coupe la vérification quotidienne des nouvelles versions */
    function saveUpdateCheckAction()
    {
        if ($this->validAdminPost()) {
            $this->setting->set('updateCheckEnabled', empty($this->request->updateCheckEnabled) ? '0' : '1');
            @unlink(CODE_ROOT_DIR . 'cache/update_info.json');
            Cacher::getInstance()->clean("tag", array("setting"));
        }
        $this->redirect($this->moduleLink("index"));
    }

    /** Mise à jour de la base : applique les migrations en attente (bouton, sans ligne de commande) */
    function databaseUpdateAction()
    {
        $result = null;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            if (!$this->validAdminPost()) {
                $result = array('applied' => array(), 'error' => _t('dbUpdate_bad_token'), 'backup' => '');
            } else {
                $backup = $this->backupBeforeUpdate();
                if ($backup === '' && empty($this->request->withoutBackup)) {
                    // Pas de sauvegarde, pas de mise à jour : certaines retirent des colonnes ou convertissent des images.
                    // L'administrateur qui a sa propre sauvegarde peut passer outre, en le disant.
                    $result = array('applied' => array(), 'error' => _t('dbUpdate_backup_failed'), 'backup' => '', 'backupFailed' => true);
                } else {
                    $result = UpdateChecker::migrator()->run();
                    $result['backup'] = $backup;
                    $result['backupFailed'] = false;
                    $this->clearCaches(true);
                    if ($result['error'] === '') {
                        $this->finishTakeover();
                    }
                }
            }
        }
        $migrator = UpdateChecker::migrator();
        $pending = $migrator->pending();
        $this->set("pending", $pending);
        $this->set("pendingCount", count($pending));
        $this->set("appliedNowCount", $result ? count($result['applied']) : 0);
        $this->set("appliedCount", count($migrator->applied()));
        $this->set("result", $result);
        $this->set("token", $this->adminFormToken());
    }

    /**
     * Reprise d'un ancien Arfooo arrivée au bout (install/reprise.php a laissé cache/reprise.json) : la clé de licence
     * posée par l'installateur est enregistrée, maintenant que la base a son réglage, et Super Webmaster apprend que la
     * reprise est finie. Sans ce fichier, il n'y a rien à faire.
     */
    private function finishTakeover()
    {
        $marker = CODE_ROOT_DIR . 'cache/reprise.json';
        if (!is_file($marker)) {
            return;
        }
        $data = json_decode((string) @file_get_contents($marker), true);
        @unlink($marker);
        $key = (is_array($data) && isset($data['key'])) ? (string) $data['key'] : '';
        try {
            if (SuperWebmasterAccount::validKey($key) && !SuperWebmasterAccount::linked()) {
                $this->setting->set('swAccountKey', $key);
                Config::set('swAccountKey', $key);
                Cacher::getInstance()->clean("tag", array("setting"));
            }
            SuperWebmasterAccount::contact('reprise_terminee');
        } catch (Throwable $e) {
            // la base est à jour : un contact manqué ne doit pas faire échouer l'écran
        }
    }

    /** Sauvegarde de la base dans save/ avant une mise à jour (format relu par Système > Restaurer) */
    private function backupBeforeUpdate()
    {
        try {
            return $this->database->createBackup('gz', 'store');
        } catch (Throwable $e) {
            return '';
        }
    }

    /** Cache des données, et gabarits compilés si $templates */
    private function clearCaches($templates)
    {
        $files = glob(CODE_ROOT_DIR . 'cache/arfooo_cache_*') ?: array();
        if ($templates) {
            $files = array_merge($files, glob(CODE_ROOT_DIR . 'compiled/*/*/*.php') ?: array());
        }
        foreach ($files as $file) {
            @unlink($file);
        }
    }

    function checkSecurityAction()
    {
        $this->checkScriptVersion();
        $this->set("installDirExists", self::installDirPresent());
    }

    /**
     * Le dossier install/ est-il encore là avec des fichiers ? Le bouton « Supprimer le dossier install/ » de
     * l'assistant vide le dossier, mais certains hébergeurs (OVH) refusent d'effacer le dossier d'où tourne le
     * programme : il restait vide, sans danger, et l'alerte s'affichait quand même. Un dossier vide est effacé ici,
     * depuis l'administration, et ne déclenche plus l'alerte.
     */
    public static function installDirPresent()
    {
        $dir = CODE_ROOT_DIR . "install";
        if (!is_dir($dir)) {
            return false;
        }
        $rest = array_diff(scandir($dir) ?: array(), array('.', '..'));
        if ($rest === array()) {
            @rmdir($dir);
            return false;
        }
        return true;
    }

    function optimizeAction()
    {
        if (isset($this->request->start)) {
            $this->database->optimize();
        }
    }

    /** Sauvegarde : enregistrée dans save/ ou envoyée au navigateur (format txt ou gz) */
    function saveAction()
    {
        if (empty($this->request->saveMethod)) {
            return;
        }
        try {
            $this->database->createBackup($this->request->fileType, $this->request->saveMethod);
        } catch (Exception $e) {
            $this->set("backupError", _t('dbUpdate_backup_failed'));
            return;
        }
        if (strpos($this->request->saveMethod, "download") !== false) {
            $this->autoRender = false;
        }
    }

    /**
     * Restauration d'une sauvegarde envoyée (gzip ou texte, reconnu tout seul).
     * L'ancien lecteur, ligne par ligne, se trompait sur les apostrophes échappées et ne disait rien en cas d'échec.
     */
    function restoreAction()
    {
        $this->set("token", $this->adminFormToken());
        $this->set("restoreError", "");
        $this->set("restoreDone", false);
        $this->set("restoreQueries", 0);

        $backupFile = new UploadedFile("backupFile");
        if (!$backupFile->wasUploaded()) {
            return;
        }
        if (!hash_equals($this->adminFormToken(), (string) $this->request->token)) {
            $this->set("restoreError", _t('dbUpdate_bad_token'));
            return;
        }
        @set_time_limit(0);
        $result = $this->database->restoreBackup($backupFile->getTempName());
        $this->clearCaches(false);
        $this->set("restoreQueries", $result['queries']);
        $this->set("restoreError", $result['error']);
        $this->set("restoreDone", true);
    }

    function thumbAction()
    {
    }

    /** Fiches dont le lien retour n'a pas été trouvé */
    function backlinkAction()
    {
        $missing = (new Criteria())->add("returnBond", "", "!=")->add("backlinkExists", "0");
        $this->set("sites", $this->site->findAll($missing, "siteId, siteTitle, httpCode"));
    }

    /** Dossiers à surveiller et versions du serveur (celle de la base était écrite en dur, « 5.0.44 ») */
    function informationAction()
    {
        $this->set("phpVersion", phpversion());
        $this->set("databaseVersion", $this->database->getServerVersion());
        $this->set("installDirExists", self::installDirPresent());
        foreach (array("cacheDirWritable" => "cache", "saveDirWritable" => "save",
                       "imagesThumbsDirWritable" => "uploads/images_thumbs",
                       "imagesCategoriesDirWritable" => "uploads/images_categories") as $var => $dir) {
            $this->set($var, is_writable(CODE_ROOT_DIR . $dir));
        }
    }
}
