<?php
/**
 * Super Arfooo - guides, blog et articles invités : pages écrites dans l'administration
 *
 * Écrit en novembre 2026 pour les guides (/guides.html et /guides/<slug>.html). Depuis la 1.6.0, la même table
 * range aussi les billets du blog (/blog/) et les articles invités (/articles/), selon la colonne kind
 * (migration 064). Administration : Annuaire > Guides, Blog, Articles invités (admin/controllers/GuideController.php).
 * La liste publiée de chaque sorte (sans le texte) est en cache (clés « guides », « guides_blog »,
 * « guides_article ») : elle sert au pied de page de chaque page publique et au plan du site.
 */
class GuideModel extends Model
{
    protected $primaryKey = "guideId";

    /** Sortes de pages : guide pratique, billet du blog, article invité d'un partenaire */
    const KINDS = array("guide", "blog", "article");

    /**
     * Chaque sorte de page : adresse interne de sa liste, début de l'adresse interne d'une page, préfixe de ses textes
     * (languages/fr.php). Les adresses publiques sont dans config/rewrite.php.
     */
    const SECTIONS = array(
        'guide' => array('list' => '/guide', 'show' => '/guide/show/', 'lang' => 'guide'),
        'blog' => array('list' => '/guide/blog', 'show' => '/guide/blogShow/', 'lang' => 'blog'),
        'article' => array('list' => '/guide/articles', 'show' => '/guide/articleShow/', 'lang' => 'article'),
    );

    /** Colonnes de la liste publique : tout sauf le texte, qui ne sert que sur la page elle-même */
    const LIST_FIELDS = "guideId, title, slug, metaDescription, intro, imageSrc, authorName, publishDate, updateDate, position";

    /** Colonnes de la liste publique, avec la langue et la page d'origine quand la base les a (mise à jour 066) */
    function listFields()
    {
        return self::LIST_FIELDS . ($this->hasLanguageColumn() ? ", language, translationOf" : "");
    }

    /** Adresse publique de la liste d'une sorte, dans une langue (celle de la page par défaut) */
    static function listUrl($kind, $lang = null)
    {
        return AppRouter::getRewrittedUrl(self::SECTIONS[self::kind($kind)]['list'], true, $lang);
    }

    /**
     * Adresse publique d'une page d'après sa sorte et la fin de son adresse, sous le préfixe de sa langue
     * ($lang : langue de la page, GuideModel::languageOf ; celle de la page en cours par défaut). Depuis la 1.7.0,
     * chaque guide, billet ou article est écrit dans une langue et n'existe qu'à cette adresse.
     */
    static function pageUrl($kind, $slug, $lang = null)
    {
        return AppRouter::getRewrittedUrl(self::SECTIONS[self::kind($kind)]['show'] . $slug, true, $lang);
    }

    /** Langue d'une page (tableau ou objet) : la sienne si elle est active, sinon la langue par défaut */
    static function languageOf($guide)
    {
        return Lang::siteLanguage($guide);
    }

    /** Sorte reconnue, sinon « guide » */
    static function kind($kind)
    {
        return in_array((string) $kind, self::KINDS, true) ? (string) $kind : "guide";
    }

    /** Clé du cache de la liste publiée d'une sorte (celle des guides reste « guides », comme avant la 1.6.0) */
    private static function cacheKey($kind, $lang = null)
    {
        return Lang::cacheKey($kind === "guide" ? "guides" : "guides_" . $kind, $lang);
    }

    /** Forme d'une adresse de guide : minuscules sans accents, chiffres, tirets entre les mots */
    const SLUG_PATTERN = '/^[a-z0-9]+(-[a-z0-9]+)*$/';

    /**
     * Pages publiées d'une sorte, dans l'ordre choisi puis de la plus récente à la plus ancienne ; vide si la table
     * n'existe pas encore (mise à jour 052), ou, pour le blog et les articles, avant la mise à jour 064
     */
    function getPublished($kind = "guide", $lang = null)
    {
        $kind = self::kind($kind);
        $lang = $lang === null ? Lang::current() : (string) $lang;
        $cache = Cacher::getInstance();
        $guides = $cache->load(self::cacheKey($kind, $lang));
        if (!is_array($guides)) {
            try {
                $c = new Criteria();
                $c->add("active", 1);
                if ($this->hasKindColumn()) {
                    $c->add("kind", $kind);
                } elseif ($kind !== "guide") {
                    return array();
                }
                // Pages de la langue demandée (1.7.0) ; une page d'une langue qui n'est plus active compte pour la
                // langue par défaut. Une seule langue : toutes les pages.
                if ($this->hasLanguageColumn() && Lang::isMultilingual()) {
                    $c->add(Lang::siteLanguageSql($lang));
                }
                $c->addOrder("position");
                $c->addOrder("publishDate DESC");
                $c->addOrder("guideId DESC");
                $guides = $this->findAll($c, $this->listFields());
            } catch (Throwable $e) {
                return array();
            }
            $guides = is_array($guides) ? $guides : array();
            $cache->save($guides, self::cacheKey($kind, $lang), true, array("guide"));
        }
        return $guides;
    }

    /** Au moins une page publiée de cette sorte (dans la langue de la page) : sa liste et le lien du pied de page existent */
    function hasPublished($kind = "guide", $lang = null)
    {
        return count($this->getPublished($kind, $lang)) > 0;
    }

    /** Langues actives qui ont au moins une page publiée de cette sorte (hreflang de la liste, plan du site) */
    function languagesWithPublished($kind)
    {
        $out = array();
        foreach (Lang::active() as $lang) {
            if ($this->hasPublished($kind, $lang)) {
                $out[] = $lang;
            }
        }
        return $out;
    }

    /**
     * Versions publiées d'une page (elle-même comprise) : la page d'origine et ses traductions (translationOf),
     * une par langue active. langue => adresse complète. Rien d'autre qu'elle-même sans traduction.
     */
    function translationsOf($guide)
    {
        $get = function ($row, $field) {
            return is_array($row) ? ($row[$field] ?? null) : ($row->$field ?? null);
        };
        $kind = self::kind($get($guide, 'kind') ?: 'guide');
        $origin = Lang::origin();
        $out = array(self::languageOf($guide) => $origin . self::pageUrl($kind, $get($guide, 'slug'), self::languageOf($guide)));
        if (!$this->hasLanguageColumn() || !Lang::isMultilingual()) {
            return $out;
        }
        $root = (int) ($get($guide, 'translationOf') ?: $get($guide, 'guideId'));
        $c = new Criteria();
        $c->add("active", 1);
        $c->add("kind", $kind);
        $c->add("(guideId = " . $root . " OR translationOf = " . $root . ")");
        foreach ($this->findAll($c, "guideId, slug, language, translationOf, publishDate") as $row) {
            $lang = self::languageOf($row);
            if (!isset($out[$lang])) {
                $out[$lang] = $origin . self::pageUrl($kind, $row['slug'], $lang);
            }
        }
        return $out;
    }

    /** La colonne language existe (mise à jour 066 passée) ; lu une fois par requête */
    function hasLanguageColumn()
    {
        static $has = null;
        if ($has === null) {
            try {
                $has = (bool) Database::getInstance()->sqlGetRow("SHOW COLUMNS FROM `" . Config::get("DB_PREFIX") . "guides` WHERE Field = 'language'");
            } catch (Throwable $e) {
                $has = false;
            }
        }
        return $has;
    }

    /** Page publiée d'après la fin de son adresse et sa sorte ; false si elle n'existe pas ou reste en brouillon */
    function findPublishedBySlug($slug, $kind = "guide")
    {
        $slug = (string) $slug;
        if (strlen($slug) > 160 || !preg_match(self::SLUG_PATTERN, $slug)) {
            return false;
        }
        $kind = self::kind($kind);
        $c = new Criteria();
        $c->add("slug", $slug);
        $c->add("active", 1);
        if ($this->hasKindColumn()) {
            $c->add("kind", $kind);
        } elseif ($kind !== "guide") {
            return false;
        }
        return $this->find($c);
    }

    /** La colonne kind existe (mise à jour 064 passée) ; lu une fois par requête */
    function hasKindColumn()
    {
        static $has = null;
        if ($has === null) {
            try {
                $has = (bool) Database::getInstance()->sqlGetRow("SHOW COLUMNS FROM `" . Config::get("DB_PREFIX") . "guides` WHERE Field = 'kind'");
            } catch (Throwable $e) {
                $has = false;
            }
        }
        return $has;
    }

    /** Adresse déjà prise par un autre guide ? */
    function slugTaken($slug, $exceptGuideId = 0)
    {
        $c = new Criteria();
        $c->add("slug", (string) $slug);
        $c->add("guideId", (int) $exceptGuideId, "<>");
        return $this->getCount($c) > 0;
    }

    /** Toutes les pages d'une sorte, brouillons compris, pour l'administration (sans leur texte) */
    function getAllForAdmin($kind = "guide")
    {
        $c = new Criteria();
        $c->add("kind", self::kind($kind));
        $c->addOrder("position");
        $c->addOrder("publishDate DESC");
        $c->addOrder("guideId DESC");
        return $this->findAll($c, "guideId, kind, title, slug, active, publishDate, updateDate, position, partnerName, internalNote"
            . ($this->hasLanguageColumn() ? ", language, translationOf" : ""));
    }

    /** Toute écriture fait sortir la liste du cache, et le plan du site est refait à la prochaine visite */
    protected function afterWrite()
    {
        foreach (self::KINDS as $kind) {
            foreach (array_keys(Lang::installed()) as $lang) {
                Cacher::getInstance()->delete(self::cacheKey($kind, $lang));
            }
        }
        SeoSitemap::clearCache();
    }
}

class GuideRecord extends ModelRecord
{
}
