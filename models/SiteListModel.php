<?php
/**
 * Super Arfooo - listes de fiches : en attente de modération, accueil, classements, catégorie, mot-clé
 *
 * Réécrit en novembre 2026.
 */
class SiteListModel extends SiteModel
{
    /**
     * Fiches en attente de modération (sans celles renvoyées au webmaster pour correction), avec l'heure
     * limite de validation promise, la validation automatique prévue, le fil des catégories, les mots-clés
     * et les alertes du contrôle de la description
     */
    function getWaitingSites($siteId = false, $page = false, $perPage = false)
    {
        $c = (new Criteria())->add("status", "waiting")->add("correctionReason IS NULL");
        // Ordre de la file : adresses confirmées d'abord (quand la confirmation sert sans compte webmaster),
        // puis offres payantes, liens retour posés, et enfin les plus anciennes
        $queue = array("siteType = 'premium' DESC", "returnBond = '' ASC", "creationDate");
        if (Config::get("emailConfirmationEnabled") && !Config::get("registrationOfWebmastersEnabled")) {
            array_unshift($queue, "emailConfirmed = '1' DESC");
        }
        array_map(array($c, "addOrder"), $queue);
        $siteId && $c->add("siteId", $siteId, is_array($siteId) ? "IN" : "=");
        $page !== false && $this->addPageCriteria($c, $page, $perPage);
        $c->setCalcFoundRows(true);
        $sites = $this->selectWithNewFlag($c);

        $hoursByPackage = $this->package->getArray(new Criteria(), "validationHours", "packageId");
        $all = Config::getAll();
        $freeHours = isset($all['freeValidationHours']) ? (int) $all['freeValidationHours'] : 48;
        foreach ($sites as $site) {
            $hours = $freeHours;
            if ($site->siteType == 'premium' && $site->packageId && !empty($hoursByPackage[$site->packageId])) {
                $hours = (int) $hoursByPackage[$site->packageId];
            }
            // Délai compté depuis la soumission, ou depuis le renvoi après correction
            $from = !empty($site->resubmittedDate) ? $site->resubmittedDate : $site->creationDate;
            $deadline = strtotime($from) + 3600 * $hours;
            $site->validationDeadlineText = $hours ? date('d/m/Y H:i', $deadline) : '';
            $site->validationLate = $hours && $deadline < time();
            $site->autoValidateText = !empty($site->autoValidateAt) ? date('d/m/Y H:i', strtotime($site->autoValidateAt)) : '';
            $site->categoryParentsData = $this->category->getParents($site->categoryId);
            $site->keywords = $site->getKeywords();
            $site->qualityNotes = ContentQualityChecker::notes(isset($site->qualityFlags) ? $site->qualityFlags : null);
        }
        return $sites;
    }

    /** Sélection au hasard de l'accueil (gardée dans les réglages, renouvelée si $refreshNeeded) */
    function getIndexRandomList($refreshNeeded)
    {
        $siteIds = $refreshNeeded ? $this->generateNewSelection() : explode(",", (string) Config::get("selectionSiteIds"));
        if (empty($siteIds)) {
            return array();
        }
        $drawn = $this->selectWithNewFlag((new Criteria())->add("siteId", $siteIds, "IN")
            ->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language')));
        $this->attachParents($drawn);
        return $drawn;
    }

    /** Dernières fiches validées (flux et page des nouveautés) */
    function getNewValidatedSites()
    {
        $c = $this->validatedCriteria();
        $c->addOrder("creationDate DESC");
        $c->setLimit(Config::get('maxNewsCount'));
        return $this->selectWithNewFlag($c, "url, siteTitle, siteId, imageSrc, logoSrc, firstGalleryImageSrc, description, creationDate, countryCode, unclaimed");
    }

    /** Fiches VIP et Pro dont la mise en avant court encore (accueil, bloc « À la une ») */
    function getFeaturedForHome($limit = 6)
    {
        $c = $this->validatedCriteria();
        $c->add("featuredUntil > NOW()");
        $c->addOrder("RAND()");
        $c->setLimit(intval($limit));
        return $this->prepareHomeCards($this->selectWithNewFlag($c, self::HOME_FIELDS));
    }

    /** Dernières fiches validées pour l'accueil, par date de dernière vérification (ou de création) */
    function getLatestValidatedForHome($limit = 6)
    {
        $c = $this->validatedCriteria();
        $c->addOrder("COALESCE(verifiedDate, creationDate) DESC");
        $c->setLimit(intval($limit));
        return $this->prepareHomeCards($this->selectWithNewFlag($c, self::HOME_FIELDS));
    }

    const HOME_FIELDS = "url, siteTitle, siteId, imageSrc, logoSrc, firstGalleryImageSrc, shortDescription, description, creationDate, verifiedDate";

    /** Cartes de l'accueil : date de vérification, catégorie de la fiche, résumé de 170 caractères */
    private function prepareHomeCards($sites)
    {
        $this->attachParents($sites);
        foreach ($sites as $site) {
            $checked = !empty($site->verifiedDate) ? $site->verifiedDate : $site->creationDate;
            $ts = $checked ? strtotime($checked) : false;
            $site->checkedDateText = $ts ? Lang::date($ts) : '';
            $site->checkedDateIso = $ts ? date('Y-m-d', $ts) : '';

            $site->categoryLabel = '';
            if (!empty($site->categoryParents)) {
                $parents = $site->categoryParents;
                $own = end($parents);
                $localized = Lang::categoryName($own);
                if ($localized !== $own['name']) {
                    $site->categoryLabel = $localized;
                } else {
                    $site->categoryLabel = !empty($own['navigationName']) ? $own['navigationName'] : $own['name'];
                }
            }

            $summary = !empty($site->shortDescription) ? $site->shortDescription : $site->description;
            $summary = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $summary, ENT_QUOTES, 'UTF-8'))));
            if (mb_strlen($summary) > 170) {
                $summary = rtrim(mb_substr($summary, 0, 167)) . '…';
            }
            $site->summary = $summary;
        }
        return $sites;
    }

    /** Classement des fiches les plus visitées */
    function getValidatedTopVisitedSites()
    {
        $c = $this->validatedCriteria(array("visitsCount", 0, ">"));
        $c->addOrder("visitsCount DESC");
        $c->setLimit(Config::get('maxTopHitsCount'));
        return $this->selectWithNewFlag($c, "siteId, url, imageSrc, logoSrc, firstGalleryImageSrc, siteTitle, description, visitsCount, countryCode, unclaimed");
    }

    /** Classement des fiches les mieux notées */
    function getValidatedTopElectedSites()
    {
        $c = $this->validatedCriteria(array("votesAverage", 0, ">"));
        $c->addOrder("votesAverage DESC");
        $c->addOrder("votesCount DESC");
        $c->setLimit(Config::get('maxTopNotesCount'));
        return $this->selectWithNewFlag($c, "siteId, url, imageSrc, logoSrc, firstGalleryImageSrc, siteTitle, description, votesAverage, votesCount, countryCode, unclaimed");
    }

    /** Classement par note de qualité (colonne pageRank) */
    function getValidatedTopRankSites($pageRank = false)
    {
        $c = $this->validatedCriteria();
        $c->addOrder("sites.pageRank DESC");
        $c->addOrder("siteId DESC");
        if ($pageRank !== false) {
            $c->add("sites.pageRank", $pageRank);
        }
        $c->setLimit(Config::get('maxTopRankCount'));
        return $this->selectWithNewFlag($c, "siteId, sites.url, imageSrc, logoSrc, firstGalleryImageSrc, siteTitle, description, sites.pageRank, countryCode, sites.unclaimed");
    }

    /** Classement des fiches qui envoient le plus de visiteurs */
    function getValidatedTopReferrersSites()
    {
        $c = $this->validatedCriteria(array("referrerTimes", 0, ">"));
        $c->addOrder("referrerTimes DESC");
        $c->setLimit(Config::get('maxTopReferrersCount'));
        return $this->selectWithNewFlag($c, "siteId, sites.url, imageSrc, logoSrc, firstGalleryImageSrc, siteTitle, description, referrerTimes, countryCode, unclaimed");
    }

    /** Fiches validées d'une catégorie, page par page */
    function getValidatedSitesInCategory($categoryId, $page = false, $perPage = false)
    {
        $c = (new Criteria())->add("status", "validated")->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        if ($page !== false) {
            $this->addPageCriteria($c, $page, $perPage === false ? Config::get("sitesPerPageInCategory") : $perPage);
        }
        return $this->getSitesInCategory($categoryId, $c);
    }

    /**
     * Fiches d'une catégorie (et de ses sous-catégories si le réglage le demande), catégories
     * supplémentaires comprises ; à la une d'abord, puis priorité, lien retour, tri par défaut
     */
    function getSitesInCategory($categoryId, ?Criteria $c = null)
    {
        if ($c === null) {
            $c = new Criteria();
        }
        $p = Config::get('DB_PREFIX');
        $inCategory = new Criteria();
        if (Config::get('sitesInParentCategoriesEnabled')) {
            $inCategory->add(
                "EXISTS(
                    SELECT * FROM {$p}categoryparents cp
                    WHERE cp.childId = {$p}sites.categoryId
                    AND cp.parentId = " . intval($categoryId) . ')'
            );
        } else {
            $inCategory->add('categoryId', $categoryId);
        }
        $extra = new Criteria();
        $extra->add('categoryId', $categoryId);
        $siteIds = $this->siteAdditionalCategory->getArray($extra, 'siteId', false);
        if ($siteIds) {
            $inCategory->addOr('sites.siteId', $siteIds, 'IN');
        }
        $c->add($inCategory);

        $c->addOrder("(sites.featuredUntil IS NOT NULL AND sites.featuredUntil > NOW()) DESC");
        $c->addOrder("sites.reversePriority");
        $c->addOrder("returnBond != '' DESC");
        $this->addDefaultSortingOrder($c);
        return $this->selectWithNewFlag($c);
    }

    function getSites($page = false, $perPage = 10)
    {
        $c = (new Criteria())->addOrder("referrerTimes DESC")->addOrder("sites.siteId");
        $page !== false && $this->addPageCriteria($c, $page, $perPage);
        return $this->selectWithNewFlag($c);
    }

    /** Fiches validées qui ont ce mot-clé */
    function getSitesThatOwnAKeyword($keywordId, $page = false)
    {
        $c = (new Criteria())->add("status", "validated")
            ->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'))
            ->addInnerJoin("keywordsofsites", "keywordsofsites.siteId", "sites.siteId")
            ->add("keywordsofsites.keywordId", $keywordId)
            ->addOrder("priority DESC");
        $this->addDefaultSortingOrder($c);
        $page !== false && $this->addPageCriteria($c, $page, Config::get("sitesPerPageInKeywords"));
        return $this->selectWithNewFlag($c);
    }

    /**
     * Critères des listes publiques : validées, catégorie non interdite, langue de la page si le réglage le demande
     * (Lang::listSql) ($first : condition placée avant, comme dans l'ordre des anciennes requêtes)
     */
    private function validatedCriteria($first = null)
    {
        $c = new Criteria();
        if ($first) {
            $c->add($first[0], $first[1], $first[2]);
        }
        $c->add("status", "validated");
        $c->add($this->getForbiddenRule());
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        return $c;
    }
}
