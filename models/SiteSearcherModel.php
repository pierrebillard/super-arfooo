<?php
/**
 * Super Arfooo - recherche dans les fiches (plein texte, mots partiels, adresse, lieu, champs supplémentaires)
 *
 * Réécrit en novembre 2026. Les valeurs tapées partent en requête préparée. Une recherche faite seulement
 * de signes (« - », « + »...) ne produit plus de recherche plein texte vide.
 */
class SiteSearcherModel extends SiteModel
{
    /**
     * Critères pour une recherche ($phrase : mots ; $where : adresse, ville ou code postal), selon les
     * réglages : champs fouillés (titre, description, adresse du site), opérateur ET ou OU, recherche des
     * mots partiels (LIKE) pour les mots de longueur réglée
     */
    function createSearchCriteria($phrase, $where = false)
    {
        $c = new Criteria();
        if ($phrase) {
            $rawPhrase = $phrase;
            $words = preg_split("#\s+#", trim(strtr($phrase, '+-><()~*"', '         ')), -1, PREG_SPLIT_NO_EMPTY);
            $and = Config::get("searchEngineWordDefaultOperator") == "AND";
            $searchIn = explode("|", (string) Config::get("searchEngineSearchIn"));
            $textFields = array_values(array_intersect(array("siteTitle", "description"), $searchIn));
            $inUrl = in_array("url", $searchIn, true);
            // Aucune case cochée dans « Chercher dans » : titre et description, plutôt que toutes les fiches
            if (!$textFields && !$inUrl) {
                $textFields = array("siteTitle", "description");
            }

            if ($textFields || $inUrl) {
                $cc = new Criteria();
                // Seule l'adresse du site est fouillée : avant, aucune condition n'était posée et la recherche
                // renvoyait toutes les fiches
                if (!$textFields) {
                    $cc->addRaw("LOCATE( ?, url ) > 0 ", array($rawPhrase));
                }
                if ($textFields && $words) {
                    $boolean = ($and ? "+" : "") . implode(" " . ($and ? "+" : ""), $words);
                    $cc->addRaw("MATCH (" . implode(", ", $textFields) . ") AGAINST (? IN BOOLEAN MODE)", array($boolean));
                }
                if ($textFields && Config::get('searchEngineLikeMethodEnabled')) {
                    $min = Config::get('searchEngineLikeMethodWordMinLength');
                    $max = Config::get('searchEngineLikeMethodWordMaxLength');
                    foreach ($words as $word) {
                        $length = strlen($word);
                        if ($length <= $max && $length >= $min) {
                            foreach ($textFields as $field) {
                                $cc->add($field, "%" . str_replace(array("%", "?"), "", $word) . "%", "LIKE", $and ? 'AND' : 'OR');
                            }
                        }
                    }
                }
                if ($textFields && $inUrl) {
                    $cc->addRaw("LOCATE( ?, url ) > 0 ", array($rawPhrase), "OR");
                }
                $c->add($cc);
            }
        }
        if ($where) {
            $place = new Criteria();
            foreach (array("address", "city", "zipCode") as $column) {
                $place->addRaw("LOCATE( ?, $column ) > 0 ", array($where), "OR");
            }
            $c->add($place);
        }
        return $c;
    }

    /**
     * Recherche publique : fiches validées de catégories autorisées, mots, lieu, catégorie (et ses
     * sous-catégories), champs supplémentaires, pays et région
     */
    function searchValidated($values, $page = false)
    {
        $c = (new Criteria())->add("status", "validated")->add($this->getForbiddenRule())->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'))
            ->addOrder("sites.priority DESC");
        $this->addDefaultSortingOrder($c);

        if (!empty($values['phrase']) || !empty($values['where'])) {
            $c->add($this->createSearchCriteria(!empty($values['phrase']) ? $values['phrase'] : false,
                                                !empty($values['where']) ? $values['where'] : false));
        }

        $categoryId = !empty($values['categoryId']) ? $values['categoryId'] : 0;
        $c->addInnerJoin("categoryparents", "categoryparents.childId", "sites.categoryId");
        $c->add("categoryparents.parentId", $categoryId);
        if (!empty($values['extraField'])) {
            $c->add($this->extraField->createExtraFieldsCriteria($categoryId, $values['extraField']));
        }
        if (!empty($values['geoCountryId'])) {
            $c->add("geoCountryId", intval($values['geoCountryId']));
        }
        if (!empty($values['geoRegionId'])) {
            $c->add("geoRegionId", intval($values['geoRegionId']));
        }
        if ($page !== false) {
            $c->setPagination($page, Config::get("sitesPerPageInSearch"));
        }
        $c->setCalcFoundRows(true);
        return $this->selectWithNewFlag($c);
    }

    function search($phrase, $page = false)
    {
        $found = $this->createSearchCriteria($phrase);
        $page !== false && $this->addPageCriteria($found, $page, Config::get("sitesPerPageInSearch"));
        return $this->selectWithNewFlag($found);
    }

    /** Une fiche validée qui répond à la recherche (nuage de tags) */
    function searchValidatedSite($phrase)
    {
        $c = new Criteria();
        $c->add("status", "validated");
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        $c->add($this->createSearchCriteria($phrase));
        $c->setLimit(1);
        return $this->find($c, "url, description, siteTitle");
    }

    function getSearchValidatedCount($phrase)
    {
        $c = new Criteria();
        $c->add($this->createSearchCriteria($phrase));
        $c->add("status", "validated");
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        return $this->getCount($c);
    }
}
