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

    /** Tableau de bord : chiffres de l'annuaire et annonces de Super Webmaster */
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
