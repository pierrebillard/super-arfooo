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

    /** Partenaires visibles, dans l'ordre choisi ; tableau vide si la table n'existe pas encore (mise à jour 050) */
    function getVisible()
    {
        $cache = Cacher::getInstance();
        $partners = $cache->load("partners");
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
            $cache->save($partners, "partners", true, array("partner"));
        }
        return $partners;
    }

    /** Au moins un partenaire visible : la page et le lien du pied de page existent */
    function hasVisible()
    {
        return count($this->getVisible()) > 0;
    }

    /** Tous les partenaires, masqués compris, pour l'administration */
    function getAllForAdmin()
    {
        $c = new Criteria();
        $c->addOrder("position");
        $c->addOrder("name");
        return $this->findAll($c);
    }

    /** Toute écriture fait sortir la liste du cache */
    protected function afterWrite()
    {
        Cacher::getInstance()->delete("partners");
    }
}

class PartnerRecord extends ModelRecord
{
}
