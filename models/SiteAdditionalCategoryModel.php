<?php
/**
 * Super Arfooo - catégories supplémentaires d'une fiche
 *
 * Réécrit en novembre 2026.
 */
class SiteAdditionalCategoryModel extends Model
{
    protected $dbTable = 'siteadditionalcategories';

    /** @return array numéros des catégories supplémentaires de la fiche */
    public function getCategoryIdsBySiteId($siteId)
    {
        return $this->getArray((new Criteria())->add('siteId', $siteId), 'categoryId', false);
    }
}

class SiteAdditionalCategoryRecord extends ModelRecord
{
}
