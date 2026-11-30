<?php
/**
 * Super Arfooo - nuage de tags : recherches des visiteurs
 *
 * Réécrit en novembre 2026.
 * delByPattern : motif protégé, un « # » ne casse plus la suppression.
 */
class SearchTagModel extends Model
{
    protected $primaryKey = "tagId";

    /**
     * Visiteur venu d'une recherche Google dont l'adresse contient encore les mots (q=) : mots ajoutés
     * au nuage (l'ancien code prenait la mauvaise partie de l'adresse et ajoutait le mot « s »)
     */
    public function handleSearchEngineReferrer($url)
    {
        if (preg_match("#^https?://www\.google\.\w{2,3}(?:\.\w{2})?/search\?(?:.*&)?q=([^&]+)#", (string) $url, $m)) {
            $tag = trim(urldecode($m[1]));
            if ($tag !== '') {
                $this->addSearchTag($tag);
            }
        }
    }

    /**
     * Ajoute une recherche au nuage (une fois par visiteur et par 24 h pour un tag existant).
     * Nouveau tag : gardé seulement si une fiche validée contient chacun de ses mots.
     */
    public function addSearchTag($tag, $site = null)
    {
        if (!Config::get("tagCloudEnabled") || $this->bannedTag->isBanned($tag)) {
            return;
        }
        // Les signes de recherche deviennent des espaces ; un seul reste entre deux mots, aucun au bord,
        // sinon « +mot* » donnait un second tag « mot » entouré d'espaces
        $tag = trim(preg_replace('/\s+/u', ' ', strtr((string) $tag, "+-<>()~*\"", "         ")));
        if ($tag === "") {
            return;
        }
        $known = $this->find((new Criteria())->add("tag", $tag));

        if ($known) {
            // Tag déjà au nuage : une recherche comptée par visiteur et par 24 heures
            $ip = Request::getInstance()->getIp();
            if ($this->visit->exists($ip, "tag", $known->tagId, 24)) {
                return;
            }
            $seen = new VisitRecord();
            $seen->fromArray(array("ip" => $ip, "type" => "tag", "id" => $known->tagId));
            $seen->save();
        } else {
            $site = empty($site) ? $this->siteSearcher->searchValidatedSite($tag) : $site;
            if (empty($site) || !self::wordsAllIn($tag, $site)) {
                return;
            }
            $known = new SearchTagRecord();
            $known->fromArray(array("tag" => $tag, "searchTimes" => 0));
        }

        $known->searchTimes = $known->searchTimes + 1;
        $known->save();
    }

    /** Chaque mot du tag figure-t-il dans le titre ou la description de la fiche ? */
    private static function wordsAllIn($tag, $site)
    {
        foreach (explode(" ", $tag) as $word) {
            if (stripos($site->description, $word) === false && stripos($site->siteTitle, $word) === false) {
                return false;
            }
        }
        return true;
    }

    /**
     * Tags les plus recherchés, par ordre alphabétique, avec une taille de 1 à 10 selon leur nombre de
     * recherches ; vide s'il y en a moins que le minimum réglé
     */
    public function getTagCloud()
    {
        $limit = Config::get("numberOfTagInTagCloud");
        $c = new Criteria();
        $c->addOrder("searchTimes DESC");
        $c->add("banned", "0");
        $c->setLimit($limit);
        $tags = $this->findAll($c);
        if (count($tags) < min($limit, Config::get("minNumberOfTagInTagCloud"))) {
            return array();
        }
        usort($tags, function ($a, $b) {
            return strcmp($a['tag'], $b['tag']);
        });

        $counts = array_column($tags, 'searchTimes');
        $min = $counts ? min($counts) : 0;
        $range = ($counts ? max($counts) : 0) - $min;
        $step = 9 / ($range ? $range : 1);
        foreach ($tags as &$tag) {
            $tag['size'] = intval(1 + ($tag['searchTimes'] - $min) * $step);
        }
        return $tags;
    }

    /** Supprime les tags qui correspondent au motif (« * » : n'importe quelle suite de caractères) */
    function delByPattern($pattern)
    {
        $regex = "#^" . str_replace("\\*", ".*", preg_quote((string) $pattern, "#")) . "$#i";
        foreach ($this->findAll(null, "*", true) as $searchTag) {
            if (preg_match($regex, $searchTag->tag)) {
                $searchTag->del();
            }
        }
    }
}

class SearchTagRecord extends ModelRecord
{
    public function save()
    {
        parent::save();
        Cacher::getInstance()->clean("tag", array("searchTag"));
    }

    public function del()
    {
        parent::del();
        Cacher::getInstance()->clean("tag", array("searchTag"));
    }
}
