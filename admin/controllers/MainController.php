<?php
/**
 * Super Arfooo - administration : connexion, tableau de bord et outils de maintenance
 * (compteurs, cache, adresses des catégories, ordre des catégories, notes de qualité)
 *
 * Réécrit en novembre 2026.
 */

class Admin_MainController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login", array("login", "lostPassword"));
    }

    /** Tableau de bord : premiers pas d'un annuaire neuf, chiffres de l'annuaire, annonces de Super Webmaster */
    function indexAction()
    {
        $this->set("databaseSize", $this->database->getTotalSize());
        $this->set("waitingSitesCount", $this->statistic->getCountOfSitesWithStatus("waiting"));
        $this->set("validatedSitesCount", $this->statistic->getCountOfSitesWithStatus("validated"));
        $this->set("refusedSitesCount", $this->statistic->countOfAllRefusals());
        $this->set("bannedSitesCount", $this->statistic->getCountOfSitesWithStatus("banned"));
        $this->set("webmastersCount", $this->user->getCount((new Criteria())->add("role", "webmaster")));
        $this->set("categoriesCount", $this->category->getCount());
        $this->set("keywordsCount", $this->keyword->getCount());
        $this->set("directoryVersion", UpdateChecker::versionInfo()['current']);
        $this->set("latestUpdate", UpdateChecker::latest());
        $this->set("pendingMigrationsCount", count(UpdateChecker::pendingMigrations()));

        // Carte anti-robot tant que Turnstile ne protège rien (clé manquante ou case décochée), liste « Premiers pas »
        $all = Config::getAll();
        $turnstileReady = !empty($all['turnstileEnabled']) && trim((string) ($all['turnstileSiteKey'] ?? '')) !== ''
            && trim((string) ($all['turnstileSecretKey'] ?? '')) !== '';
        $this->set("turnstileMissing", !$turnstileReady);
        $steps = $this->firstSteps($all, $turnstileReady);
        $done = count(array_filter($steps, function ($s) { return $s['done']; }));
        $this->set("firstSteps", $done < count($steps) ? $steps : array());
        $this->set("firstStepsDone", $done);
        $this->set("firstStepsPercent", $steps ? (int) round(100 * $done / count($steps)) : 100);
        $this->set("token", $this->adminFormToken());
        $this->set("unsentContactCount", UnsentContactMessages::count());
    }

    /** Messages de la page Contact qui n'ont pas pu partir par e-mail (components/UnsentContactMessages.php) */
    function contactMessagesAction()
    {
        $this->set("messages", UnsentContactMessages::all());
        $this->set("token", $this->adminFormToken());
        $this->set("cleared", !empty($_GET['cleared']));
    }

    /** « Tout effacer » : supprime le fichier des messages gardés */
    function clearContactMessagesAction()
    {
        if ($this->validAdminPost() && UnsentContactMessages::clear()) {
            $this->redirect($this->moduleLink("contactMessages") . "?cleared=1");
        }
        $this->redirect($this->moduleLink("contactMessages"));
    }

    /**
     * Liste « Premiers pas » : une ligne par réglage à faire sur un annuaire neuf, cochée d'elle-même quand le
     * réglage est rempli. Seule « Ranger les catégories » se coche à la main (rien ne dit qu'elles sont rangées).
     * Liste vide si l'administrateur l'a masquée (réglage adminChecklist, migration 053).
     */
    private function firstSteps(array $all, $turnstileReady)
    {
        $state = array_filter(explode('|', (string) ($all['adminChecklist'] ?? '')));
        if (in_array('hidden', $state, true)) {
            return array();
        }
        // Apparence : un réglage de la page Apparence (logo, couleurs, nom affiché...) ou un autre thème que celui d'origine
        $appearance = (string) ($all['templateName'] ?? 'arfooo') !== 'arfooo';
        foreach (Appearance::settings() as $value) {
            $appearance = $appearance || trim($value) !== '';
        }
        // Description : remplie et différente du texte d'attente posé par l'installation
        $description = $this->customMessage->findByPk("directoryDescription");
        $text = $description ? trim(strip_tags(html_entity_decode((string) $description->description, ENT_QUOTES, 'UTF-8'))) : '';
        $descriptionDone = $text !== '' && strpos($text, "celui de l'installation") === false
            && strpos($text, 'the one from installation') === false;
        // E-mails : adresse d'expédition choisie, ou serveur SMTP réglé
        $mail = trim((string) ($all['mailFromAddress'] ?? '')) !== ''
            || ((string) ($all['mailTransport'] ?? '') === 'smtp' && trim((string) ($all['smtpHost'] ?? '')) !== '');

        $steps = array(
            array('key' => 'appearance', 'done' => $appearance, 'href' => '/admin/setting/appearance'),
            array('key' => 'legal', 'done' => $this->customMessage->hasLegalNotice(), 'href' => '/admin/setting/legalNotice'),
            array('key' => 'description', 'done' => $descriptionDone, 'href' => '/admin/setting/description'),
            array('key' => 'email', 'done' => $mail, 'href' => '/admin/setting/email#envoi'),
            array('key' => 'categories', 'done' => in_array('categories', $state, true), 'href' => '/admin/category', 'manual' => true),
            array('key' => 'antispam', 'done' => $turnstileReady, 'href' => '/admin/setting/antispam'),
        );
        foreach ($steps as &$step) {
            $parts = explode('#', $step['href'], 2);
            $step['href'] = AppRouter::getRewrittedUrl($parts[0]) . (isset($parts[1]) ? '#' . $parts[1] : '');
            $step['manual'] = !empty($step['manual']);
        }
        unset($step);
        return $steps;
    }

    /** Liste « Premiers pas » : « C'est fait » sur une ligne à cocher à la main, ou « Masquer cette liste » */
    function firstStepsAction()
    {
        if ($this->validAdminPost()) {
            $state = array_filter(explode('|', (string) Config::get('adminChecklist', '')));
            $word = (string) $this->request->step === 'categories' ? 'categories' : ((string) $this->request->step === 'hide' ? 'hidden' : '');
            if ($word !== '' && !in_array($word, $state, true)) {
                $state[] = $word;
                $this->setting->set('adminChecklist', implode('|', $state));
                Cacher::getInstance()->clean("tag", array("setting"));
            }
        }
        $this->redirect($this->moduleLink("index"));
    }

    /** Connexion par identifiant (les nouvelles versions sont annoncées par UpdateChecker, plus par script.arfooo.com) */
    function loginAction()
    {
        if (isset($this->request->login) && isset($this->request->password)) {
            if ($this->session->loginUser($this->request->login, $this->request->password, "login", "administrator")) {
                // Fichiers remplacés mais base pas encore à jour (mise à jour à la main, vieil Arfooo repris) :
                // droit à l'écran qui la termine, le tableau de bord lirait des colonnes pas encore créées
                if (UpdateChecker::pendingMigrations()) {
                    $this->redirect(AppRouter::getRewrittedUrl("/admin/system/databaseUpdate"));
                }
                // Première connexion après l'installation : droit aux Réglages, une seule fois (migration 053)
                if ((string) Config::get('adminFirstLoginPending', '0') === '1') {
                    $this->setting->set('adminFirstLoginPending', '0');
                    Cacher::getInstance()->clean("tag", array("setting"));
                    $this->redirect(AppRouter::getRewrittedUrl("/admin/setting") . "?welcome=1");
                }
                $this->redirect($this->moduleLink("index"));
            }
            $this->set("loginError", 1);
            $this->set("loginLockedMinutes", (int) ceil($this->session->loginLockedSeconds / 60));
        }
    }

    function logOutAction()
    {
        $this->session->destroy();
        $this->redirect($this->moduleLink());
    }

    /**
     * Mot de passe oublié : un lien de réinitialisation part à l'adresse du compte. La réponse est la même que
     * l'adresse soit connue ou non ; seul un e-mail que le serveur refuse est signalé.
     */
    function lostPasswordAction()
    {
        if (empty($this->request->email)) {
            return;
        }
        $user = $this->user->find((new Criteria())->add("email", $this->request->email)->add("role", "administrator"));
        $this->set("resetState", $user && PasswordReset::request($user) === 'failed' ? 'failed' : 'sent');
    }

    /** Outils de maintenance : un bouton par opération */
    function clearAction()
    {
        $operation = "";
        foreach (array("topHits", "topReferrers", "fileCache", "createUrlNames", "categoryOrder", "recalcQuality") as $name) {
            if ($this->request->hasValue($name)) {
                $operation = $name;
            }
        }
        switch ($operation) {
            case "topHits":
                $this->hit->removeAll();
                (new QualityScoreCalculator())->recalculateAll();
                break;
            case "topReferrers":
                $this->otherReferrerSite->removeAll();
                (new QualityScoreCalculator())->recalculateAll();
                break;
            case "fileCache":
                Cacher::getInstance()->clean("all");
                $this->clearDir(CODE_ROOT_DIR . "compiled/");
                break;
            case "recalcQuality":
                (new QualityScoreCalculator())->recalculateAll();
                break;
            case "createUrlNames":
                $this->createUrlNames();
                break;
            case "categoryOrder":
                $this->category->resetOrder();
                break;
        }
        $this->redirect($this->moduleLink());
    }

    /**
     * Adresses libres de toutes les catégories, d'après leur nom (précédé de ceux des parents si
     * advancedUrlRewritingParentsEnabled). Une adresse qui change garde une redirection depuis l'ancienne.
     */
    function createUrlNames()
    {
        set_time_limit(600);
        $withParents = Config::get('advancedUrlRewritingParentsEnabled');

        $tree = new NavigationTree();
        foreach ($this->category->findAll(null, "categoryId, parentCategoryId, name, urlName") as $category) {
            $tree->addNode($category['categoryId'], $category['parentCategoryId'],
                           array("name" => $category['name'], "urlName" => $category['urlName']));
        }

        // Adresse de la catégorie parente, par profondeur dans l'arbre
        $byDepth = array("");
        foreach ($tree->getAllConnections() as $node) {
            $urlName = NameTool::strToAscii($node['value']['name']);
            if ($withParents) {
                $urlName = ltrim($byDepth[$node['depth'] - 1] . "\\" . $urlName, "\\");
                $byDepth[$node['depth']] = $urlName;
            }
            $urlName = $this->category->getFreeUrlName($urlName, $node['categoryId']);

            $old = $node['value']['urlName'];
            if ($old && $old != $urlName && !$this->rewrite->findByPk($old)) {
                $rewrite = new RewriteRecord();
                $rewrite->originalUrl = $old;
                $rewrite->rewrittedUrl = $urlName;
                $rewrite->save();
            }
            $this->category->updateByPk(array("urlName" => $urlName), $node['categoryId']);
        }
    }

    /** Vide un dossier (gabarits compilés), sauf ses .htaccess */
    private function clearDir($path)
    {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
                                               RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            if ($file->getFilename() === '.htaccess') {
                continue;
            }
            if ($file->isDir()) {
                @rmdir($file->getPathname());
            } else {
                @unlink($file->getPathname());
            }
        }
    }
}
