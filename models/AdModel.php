<?php
/**
 * Super Arfooo - emplacements des publicités sur les pages
 *
 * Réécrit en novembre 2026.
 * Page d'une fiche avec son propre réglage de publicités : plus d'erreur (la fiche n'était lue que dans un cas).
 */
class AdModel extends Model
{
    protected $primaryKey = "adId";

    /**
     * Place une publicité ($data : page, place, adCriterionId). 0 sur un emplacement : retiré.
     * Interrupteur général d'un type de page (predefineCategory...) : les réglages propres à chaque page
     * de ce type sont effacés.
     */
    function setAdOnPage($data)
    {
        $c = $this->slot($data['page'], $data['place']);

        if ($data['adCriterionId'] == 0 && !in_array($data['place'], array("general", "predefine"))) {
            $this->del($c);
        } else {
            $ad = $this->find($c);
            if (!$ad) {
                $ad = new AdRecord();
                $ad->fromArray($data);
            } else {
                $ad->adCriterionId = $data['adCriterionId'];
            }
            $ad->save();
        }

        if ($data['place'] == "general"
            && preg_match("#^predefine(Category|Site|Keyword|Letter|Tag)#", $data['page'], $m)) {
            $c = new Criteria();
            $c->addRaw("page LIKE ?", array(strtolower($m[1]) . "%"));
            $switches = new Criteria();
            $switches->add("place", "general");
            $switches->addOr("place", "predefine");
            $c->add($switches);
            $this->del($c);
        }
    }

    /**
     * Publicités d'une page : place => numéro de publicité, avec general et predefine (interrupteurs).
     * Page de fiche (siteN) : réglages de sa catégorie quand la fiche n'a pas les siens.
     */
    function getAdsOnPage($page)
    {
        $ads = $this->placesOf($page);
        $globalSwitchOn = false;
        $isCustom = strpos($page, "Custom") !== false;

        if (!$isCustom && preg_match("#^(site|category|keyword|letter|tag)#", $page, $m)) {
            $c = new Criteria();
            $c->add("page", "predefine" . ucfirst($m[1]));
            $c->add("place", "general");
            $c->add("adCriterionId", 1);
            $globalSwitchOn = $this->getCount($c) > 0;
        }

        if (!$isCustom && strncmp($page, "site", 4) === 0) {
            // (l'ancien code lisait ici la fiche seulement dans un cas, puis s'en servait dans tous les cas)
            $site = Model::factoryInstance("site")->findByPk(substr($page, 4), "categoryId");
            if ($site) {
                // Sans réglage propre à la fiche, sa catégorie peut imposer ou couper les publicités
                $imposed = empty($ads['general']) ? $this->isSiteAdsPredefinedInCategory($site->categoryId) : null;
                $globalSwitchOn = $imposed === null ? $globalSwitchOn : $imposed;
                $categoryAds = $this->getCustomCategorySiteAds($site->categoryId);
                if (!empty($categoryAds['general'])) {
                    $ads += $categoryAds;
                }
            }
        }

        // Interrupteurs absents : ils prennent l'état général du type de page
        foreach (array('general', 'predefine') as $switch) {
            isset($ads[$switch]) || $ads[$switch] = $globalSwitchOn ? 1 : 0;
        }
        return $ads;
    }

    /** Réglages prédéfinis par type de page : type => place => numéro de publicité */
    function getAllPredefinitions()
    {
        $c = new Criteria();
        $c->add("page", array("predefineCategory", "predefineSite", "predefineKeyword", "predefineLetter", "predefineTag"), "IN");
        $out = array();
        foreach ($this->findAll($c) as $ad) {
            $out[strtolower(substr($ad['page'], strlen("predefine")))][$ad['place']] = $ad['adCriterionId'];
        }
        return $out;
    }

    /** La catégorie impose-t-elle ses publicités à ses fiches ? null si elle n'en dit rien */
    function isSiteAdsPredefinedInCategory($categoryId)
    {
        $ad = $this->find($this->slot("category" . $categoryId, "predefine"));
        return empty($ad) ? null : ($ad->adCriterionId == "1");
    }

    /** Publicités réglées pour les fiches d'une catégorie */
    function getCustomCategorySiteAds($categoryId)
    {
        return $this->placesOf("siteCustomCategory" . $categoryId);
    }

    /** Emplacements réglés d'une page : place => numéro de publicité */
    private function placesOf($page)
    {
        $rows = $this->findAll((new Criteria())->add("page", $page), "adCriterionId, place");
        return array_column($rows, 'adCriterionId', 'place');
    }

    /** Critère qui désigne un emplacement d'une page */
    private function slot($page, $place)
    {
        return (new Criteria())->add("page", $page)->add("place", $place);
    }
}

class AdRecord extends ModelRecord
{
}
