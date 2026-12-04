<?php
/**
 * Super Arfooo - partenaires affichés sur la page /partenaires.html (liens échangés avec d'autres sites)
 *
 * Écrit en novembre 2026. Administration : Annuaire > Partenaires (admin/controllers/PartnerController.php).
 * La liste visible est en cache (clé « partners ») : elle sert au pied de page de chaque page publique.
 */
class PartnerModel extends Model
{
    protected $primaryKey = "partnerId";

    /**
     * Partenaires visibles, dans l'ordre choisi ; tableau vide si la table n'existe pas encore (mise à jour 050).
     * Présentation dans la langue de la page (1.7.0, Annuaire > Traductions) : une liste en cache par langue.
     */
    function getVisible()
    {
        $cache = Cacher::getInstance();
        $cacheId = Lang::cacheKey("partners");
        $partners = $cache->load($cacheId);
        if (!is_array($partners)) {
            try {
                $c = new Criteria();
                $c->add("active", 1);
                $c->addOrder("position");
                $c->addOrder("name");
                $partners = $this->findAll($c);
            } catch (Throwable $e) {
                return array();
            }
            // Ni texte ni image : rien à montrer (le formulaire l'empêche, la base pourrait l'avoir reçu autrement)
            $partners = array_values(array_filter(is_array($partners) ? $partners : array(), function ($p) {
                return trim((string) $p['name']) !== '' || trim((string) $p['imageSrc']) !== '';
            }));
            foreach ($partners as &$p) {
                $p = ContentTranslation::apply('partner', (int) $p['partnerId'], $p, array('description'));
            }
            unset($p);
            $cache->save($partners, $cacheId, true, array("partner"));
        }
        return $partners;
    }

    /** Au moins un partenaire visible : la page et le lien du pied de page existent */
    function hasVisible()
    {
        return count($this->getVisible()) > 0;
    }

    /** Où l'administrateur affiche ses partenaires (Annuaire > Partenaires) : « page », « home » ou « both » */
    public static function display()
    {
        $value = (string) Config::get("partnersDisplay");
        return in_array($value, array("page", "home", "both"), true) ? $value : "page";
    }

    /** Page /partenaires.html et lien du pied de page */
    public static function onPage()
    {
        return self::display() !== "home";
    }

    /** Bloc « Nos partenaires » en bas de l'accueil */
    public static function onHome()
    {
        return self::display() !== "page";
    }

    /**
     * Partenaires prêts à afficher, avec le texte de remplacement de leur bannière : le texte du lien ; sans texte,
     * le nom de domaine quand l'image est le seul lien (un lien doit avoir un nom), sinon vide (image décorative).
     * Les fichiers envoyés ont un nom tiré au hasard (components/UploadedFile.php) : il ne dirait rien au visiteur.
     */
    public static function forDisplay(array $partners)
    {
        foreach ($partners as &$p) {
            if ((string) $p['name'] !== '') {
                $p['imageAlt'] = (string) $p['name'];
            } elseif ((string) $p['url'] === '') {
                $p['imageAlt'] = '';
            } else {
                $p['imageAlt'] = preg_replace('/^www[.]/i', '', (string) parse_url((string) $p['url'], PHP_URL_HOST));
            }
        }
        unset($p);
        return $partners;
    }

    /** Tous les partenaires, masqués compris, pour l'administration */
    function getAllForAdmin()
    {
        $c = new Criteria();
        $c->addOrder("position");
        $c->addOrder("name");
        return $this->findAll($c);
    }

    /** Toute écriture fait sortir la liste du cache (celle de chaque langue) */
    protected function afterWrite()
    {
        foreach (array_keys(Lang::installed()) as $lang) {
            Cacher::getInstance()->delete(Lang::cacheKey("partners", $lang));
        }
    }
}

class PartnerRecord extends ModelRecord
{
}
