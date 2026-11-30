<?php
/**
 * Super Arfooo - publicités (code HTML) qu'on peut placer sur les pages
 *
 * Réécrit en novembre 2026.
 */
class AdCriteriaModel extends Model
{
    protected $primaryKey = "adCriterionId";

    /** Liste pour un menu de choix : 0 = pas de publicité, puis numéro => nom */
    function getSelectList()
    {
        // Premier choix de chaque emplacement : pas de publicité (libellé dans la langue de l'administration)
        return array("0" => _t("adCriteria_none")) + $this->getArray(null, "name");
    }

    /** Supprime la publicité et ses emplacements sur les pages */
    function del(Criteria $c)
    {
        $placements = new Criteria();
        $placements->addCondition($c->getCondition("adCriterionId"));
        parent::del($c);
        Model::factoryInstance("ad")->del($placements);
    }
}

class AdCriteriaRecord extends ModelRecord
{
}
