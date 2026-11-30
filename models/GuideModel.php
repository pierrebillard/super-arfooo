<?php
/**
 * Super Arfooo - guides : articles publiés par l'annuairiste (/guides.html et /guides/<slug>.html)
 *
 * Écrit en novembre 2026. Administration : Annuaire > Guides (admin/controllers/GuideController.php).
 * La liste des guides publiés (sans leur texte) est en cache (clé « guides ») : elle sert au pied de page de
 * chaque page publique et au plan du site.
 */
class GuideModel extends Model
{
    protected $primaryKey = "guideId";

    /** Colonnes de la liste publique : tout sauf le texte, qui ne sert que sur la page du guide */
    const LIST_FIELDS = "guideId, title, slug, metaDescription, intro, imageSrc, authorName, publishDate, updateDate, position";

    /** Forme d'une adresse de guide : minuscules sans accents, chiffres, tirets entre les mots */
    const SLUG_PATTERN = '/^[a-z0-9]+(-[a-z0-9]+)*$/';

    /** Guides publiés, dans l'ordre choisi puis du plus récent au plus ancien ; vide si la table n'existe pas encore (mise à jour 052) */
    function getPublished()
    {
        $cache = Cacher::getInstance();
        $guides = $cache->load("guides");
        if (!is_array($guides)) {
            try {
                $c = new Criteria();
                $c->add("active", 1);
                $c->addOrder("position");
                $c->addOrder("publishDate DESC");
                $c->addOrder("guideId DESC");
                $guides = $this->findAll($c, self::LIST_FIELDS);
            } catch (Throwable $e) {
                return array();
            }
            $guides = is_array($guides) ? $guides : array();
            $cache->save($guides, "guides", true, array("guide"));
        }
        return $guides;
    }

    /** Au moins un guide publié : la page /guides.html et le lien du pied de page existent */
    function hasPublished()
    {
        return count($this->getPublished()) > 0;
    }

    /** Guide publié d'après la fin de son adresse ; false s'il n'existe pas ou reste en brouillon */
    function findPublishedBySlug($slug)
    {
        $slug = (string) $slug;
        if (strlen($slug) > 160 || !preg_match(self::SLUG_PATTERN, $slug)) {
            return false;
        }
        $c = new Criteria();
        $c->add("slug", $slug);
        $c->add("active", 1);
        return $this->find($c);
    }

    /** Adresse déjà prise par un autre guide ? */
    function slugTaken($slug, $exceptGuideId = 0)
    {
        $c = new Criteria();
        $c->add("slug", (string) $slug);
        $c->add("guideId", (int) $exceptGuideId, "<>");
        return $this->getCount($c) > 0;
    }

    /** Tous les guides, brouillons compris, pour l'administration (sans leur texte) */
    function getAllForAdmin()
    {
        $c = new Criteria();
        $c->addOrder("position");
        $c->addOrder("publishDate DESC");
        $c->addOrder("guideId DESC");
        return $this->findAll($c, "guideId, title, slug, active, publishDate, updateDate, position");
    }

    /** Toute écriture fait sortir la liste du cache, et le plan du site est refait à la prochaine visite */
    protected function afterWrite()
    {
        Cacher::getInstance()->delete("guides");
        SeoSitemap::clearCache();
    }
}

class GuideRecord extends ModelRecord
{
}
