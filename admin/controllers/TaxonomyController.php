<?php
/**
 * Super Arfooo - Catégories de départ et détection automatique de la catégorie (administration)
 *
 * Importe l'arborescence fournie (database/taxonomy/categories.json) dans un annuaire déjà installé, sans rien supprimer
 * ni renommer ; règle et teste la détection de la catégorie d'après l'adresse d'un site.
 */
class Admin_TaxonomyController extends AppController
{
    function init()
    {
        $this->acl->allow("administrator", $this->name, "*");

        if (!$this->acl->isAllowed($this->session->get("role"), $this->name, $this->action)) {
            $this->redirect(AppRouter::getRewrittedUrl("/admin/main/login"));
        }
    }

    function indexAction()
    {
        if (empty($_SESSION['adminFormToken'])) {
            $_SESSION['adminFormToken'] = bin2hex(random_bytes(16));
        }
        $posted = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
            && hash_equals($_SESSION['adminFormToken'], (string) $this->request->token);

        $report = null;
        $error = '';
        $test = null;
        $testUrl = '';
        $saved = false;

        if ($posted && $this->request->do === 'import') {
            try {
                $importer = new CategoryTaxonomy(Database::getInstance()->getLink(), Config::get('DB_PREFIX'));
                $report = $importer->import(array(), !empty($this->request->matchByName));
                Cacher::getInstance()->clean("tag", array("category", "site"));
                @unlink(CODE_ROOT_DIR . 'cache/category_vocabulary.php');
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } elseif ($posted && $this->request->do === 'settings') {
            $value = !empty($this->request->categoryDetectionEnabled) ? '1' : '0';
            Model::factoryInstance("setting")->set('categoryDetectionEnabled', $value);
            Config::set('categoryDetectionEnabled', $value);
            Cacher::getInstance()->clean("tag", array("setting"));
            $saved = true;
        } elseif ($posted && $this->request->do === 'test') {
            $testUrl = trim((string) $this->request->url);
            if ($testUrl !== '' && !preg_match('#^https?://#i', $testUrl)) {
                $testUrl = 'https://' . $testUrl;
            }
            $http = new HttpClient();
            $meta = $http->getMetaValues($testUrl, true);
            $test = array(
                'title' => $meta['title'],
                'description' => $meta['description'],
                'read' => ($meta['title'] !== '' || $meta['description'] !== '' || (isset($meta['text']) && $meta['text'] !== '')),
                'categories' => CategoryDetector::suggest(trim($meta['title'] . ' ' . (isset($meta['h1']) ? $meta['h1'] : '')),
                    $meta['description'], isset($meta['text']) ? $meta['text'] : ''),
            );
        }

        $db = Database::getInstance();
        $table = Config::get('DB_PREFIX') . 'categories';
        $counts = CategoryTaxonomy::counts();
        $this->set("fileFamilies", $counts[1]);
        $this->set("fileSubs", $counts[2]);
        $this->set("fileActivities", $counts[3]);
        $this->set("fileTotal", $counts[1] + $counts[2] + $counts[3]);
        $this->set("dbTotal", (int) $db->sqlGet("SELECT COUNT(*) FROM `$table`"));
        $this->set("dbLinked", (int) $db->sqlGet("SELECT COUNT(*) FROM `$table` WHERE taxonomyKey <> ''"));
        $this->set("dbWithKeywords", (int) $db->sqlGet("SELECT COUNT(*) FROM `$table` WHERE keywords <> '' OR nafCodes <> ''"));
        $this->set("detectionEnabled", Config::get('categoryDetectionEnabled') !== '0');
        $this->set("report", $report);
        $this->set("error", $error);
        $this->set("saved", $saved);
        $this->set("test", $test);
        $this->set("testUrl", $testUrl);
        $this->set("token", $_SESSION['adminFormToken']);
    }
}
