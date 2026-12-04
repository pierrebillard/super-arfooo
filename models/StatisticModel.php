<?php
/**
 * Super Arfooo - chiffres de l'annuaire (menu Statistiques, page des modérateurs), gardés en cache
 *
 * Réécrit en novembre 2026.
 */
class StatisticModel extends Model
{
    /** @var Cacher */
    protected $cache;

    public function __construct()
    {
        parent::__construct();
        $this->cache = Cacher::getInstance();
    }

    /** Valeur en cache sous $id, sinon calculée par $compute et gardée avec $tags */
    private function cached($id, array $tags, $compute)
    {
        $data = $this->cache->load($id);
        if ($data === null) {
            $data = $compute();
            $this->cache->save($data, $id, true, $tags);
        }
        return $data;
    }

    function getCountOfSitesWithStatus($type)
    {
        return $this->cached("websitesStatusCount" . $type, array("site"), function () use ($type) {
            $c = new Criteria();
            $c->add("status", $type);
            return $this->site->getCount($c);
        });
    }

    /**
     * Fiches validées affichées au public : celles de la langue de la page si les listes la suivent
     * (Lang::listsByLanguage), sinon toutes
     */
    function getCountOfListedSites()
    {
        if (!Lang::listsByLanguage()) {
            return $this->getCountOfSitesWithStatus("validated");
        }
        $lang = Lang::current();
        return $this->cached("websitesListedCount" . $lang, array("site"), function () use ($lang) {
            $c = new Criteria();
            $c->add("status", "validated");
            $c->add(Lang::siteLanguageSql($lang));
            return $this->site->getCount($c);
        });
    }

    function countOfAllRefusals()
    {
        return $this->cached("refusalsCount", array("refusal"), function () {
            return $this->refusal->get("SUM(refusedSitesCount)", new Criteria());
        });
    }

    function getCategoriesTotalCount()
    {
        return $this->cached("categoriesCount", array("category"), function () {
            return $this->category->getCount();
        });
    }

    function getCountOfKeywords()
    {
        return $this->cached("keywordsCount", array("keyword"), function () {
            return $this->keyword->getCount();
        });
    }

    function getCountOfUsersWithRole($role)
    {
        return $this->cached("usersWithRole" . ucfirst($role), array("user"), function () use ($role) {
            $c = new Criteria();
            $c->add("role", $role);
            return $this->user->getCount($c);
        });
    }

    /**
     * Chiffres affichés selon les réglages. En attente : seulement s'il y en a. Refusés, bannis et
     * webmasters : seulement à partir du seuil réglé (un petit nombre fait plus vide que sérieux).
     */
    function getAllStats()
    {
        $stats = array();
        $atLeast = function ($count, $setting) {
            return $count >= max(1, (int) Config::get($setting, 5));
        };
        if (Config::get("displayValidatedSitesCount")) {
            $stats["validatedSitesCount"] = $this->getCountOfListedSites();
        }
        if (Config::get("displayWaitingSitesCount")) {
            $count = (int) $this->getCountOfSitesWithStatus("waiting");
            if ($count > 0) {
                $stats["waitingSitesCount"] = $count;
            }
        }
        if (Config::get("displayRefusedSitesCount")) {
            $count = (int) $this->countOfAllRefusals();
            if ($atLeast($count, "refusedSitesCountMin")) {
                $stats["refusedSitesCount"] = $count;
            }
        }
        if (Config::get("displayBannedSitesCount")) {
            $count = (int) $this->getCountOfSitesWithStatus("banned");
            if ($atLeast($count, "bannedSitesCountMin")) {
                $stats["bannedSitesCount"] = $count;
            }
        }
        if (Config::get("displayAllCategoriesCount")) {
            $stats["allCategoriesCount"] = $this->getCategoriesTotalCount();
        }
        if (Config::get("displayKeywordsCount")) {
            $stats["keywordsCount"] = $this->getCountOfKeywords();
        }
        if (Config::get("displayWebmastersCount")) {
            $count = (int) $this->getCountOfUsersWithRole("webmaster");
            if ($atLeast($count, "webmastersCountMin")) {
                $stats["webmastersCount"] = $count;
            }
        }
        return $stats;
    }

    /** Chiffres du panneau du bandeau d'accueil, dans cet ordre */
    function getHeroStats()
    {
        $stats = array();
        if (Config::get("displayValidatedSitesCount")) {
            $stats["validatedSitesCount"] = $this->getCountOfListedSites();
        }
        if (Config::get("displayWaitingSitesCount")) {
            $stats["waitingSitesCount"] = $this->getCountOfSitesWithStatus("waiting");
        }
        if (Config::get("displayAllCategoriesCount")) {
            $stats["allCategoriesCount"] = $this->getCategoriesTotalCount();
        }
        return $stats;
    }

    /** Par modérateur : fiches bannies, validées, et nombre de refus */
    function getModeratorsStats()
    {
        $count = function ($status, $alias) {
            $c = new Criteria();
            $c->addGroup("moderatorId");
            $c->add("status", $status);
            return $this->site->getArray($c, "moderatorId, COUNT(*) as $alias", "moderatorId", true);
        };
        return array(
            'banned' => $count("banned", "bannedSitesCount"),
            'validated' => $count("validated", "validatedSitesCount"),
            'refused' => $this->refusal->getArray(new Criteria(), "moderatorId, refusedSitesCount", "moderatorId", true),
        );
    }
}
