<?php
/**
 * Super Arfooo - réglages de l'annuaire (table settings : clé, valeur)
 *
 * Réécrit en novembre 2026.
 */
class SettingModel extends Model
{
    protected $primaryKey = "`key`";

    /** Change un réglage existant */
    function set($key, $value)
    {
        $this->updateByPk(array("value" => $value), $key);
    }

    /** Filtres de campagnes (paramètres d'adresse à ignorer) */
    public function getCampaignFilters()
    {
        $filters = @unserialize((string) Config::get('campaignFilters'), array('allowed_classes' => false));
        return is_array($filters) ? $filters : array();
    }

    public function saveCampaignFilters($filters)
    {
        $this->set('campaignFilters', serialize(array_values((array) $filters)));
        Cacher::getInstance()->clean('all');
    }
}

class SettingRecord extends ModelRecord
{
}
