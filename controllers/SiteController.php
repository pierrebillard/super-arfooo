<?php
/**
 * Super Arfooo - pages publiques des fiches : listes (nouveautés, catégories, mots-clés, tops,
 * tags, recherche), fiche détaillée, compteur de visites, miniature et badge
 *
 * Réécrit en novembre 2026.
 */

class SiteController extends AppController
{
    /**
     * Sélection de l'accueil : tirée au hasard tous les selectionPeriod jours et gardée en cache
     * (une copie par langue et par thème)
     */
    function randomListAction()
    {
        $cache = Cacher::getInstance();
        $cacheName = "indexRandomSites" . Lang::current() . "Template" . AppTemplateLiteView::currentTemplateName();

        $lastDraw = (string) Config::get('selectionGenerationDate');
        $redraw = !preg_match('#^\d{4}-\d{2}-\d{2}$#', $lastDraw)
               || strtotime($lastDraw . " +" . (int) Config::get('selectionPeriod') . " days") <= strtotime(date("Y-m-d"));

        if (!$redraw) {
            $html = $cache->load($cacheName, false);
            if ($html !== null) {
                return $html;
            }
        }
        $this->set("randomSites", $this->siteList->getIndexRandomList($redraw));
        $html = $this->render();
        $cache->save($html, $cacheName, false, array("site", "setting"));
        return $html;
    }

    /**
     * Ouvre une page de liste (nouveautés, classements) : page introuvable tant que son réglage est coupé,
     * puis son emplacement publicitaire et, pour un classement, la colonne ajoutée à chaque fiche
     */
    private function openListPage($setting, $adPage, $listColumn = null)
    {
        Config::get($setting) || $this->return404();
        Display::set("adPage", $adPage);
        if ($listColumn !== null) {
            Display::set($listColumn, true);
        }
    }

    /** Une seule adresse par page : renvoi permanent vers l'adresse exacte de la catégorie ou du mot-clé */
    private function toExactAddress($record, $kind, $page)
    {
        $record->page = $page;
        $this->redirect(AppRouter::getObjectUrl($record, $kind), 301);
    }

    /**
     * Liste vide (nouveautés, classements) : la page dit qu'il n'y a encore aucun site et propose l'inscription,
     * et elle ne va pas dans Google (elle sort aussi du plan du site : SeoSitemap::listPageHasSites)
     */
    private function setListState($sites)
    {
        $empty = empty($sites);
        $this->set("listIsEmpty", $empty);
        if ($empty) {
            $this->set("metaRobots", "noindex, follow");
        }
    }

    /** Dernières fiches publiées */
    function newsAction()
    {
        $this->openListPage("newsEnabled", "news");
        $sites = $this->siteList->getNewValidatedSites();
        $this->set("newSites", $sites);
        $this->setListState($sites);
    }

    /**
     * Fiches d'une catégorie. Adresse par identifiant et nom (/site/category/12/nom/),
     * ou par adresse libre quand la réécriture avancée est active.
     */
    function categoryAction($categoryId, $urlName, $page = 1)
    {
        $page = max(1, (int) $page);
        $advanced = (bool) Config::get("advancedUrlRewritingEnabled");

        // Recherche par l'adresse libre (réécriture avancée, sans identifiant), sinon par l'identifiant
        $byAddress = $advanced && empty($categoryId);
        $wanted = $byAddress ? $urlName : $categoryId;
        empty($wanted) && $this->return404();
        // Sous le préfixe d'une autre langue : adresse libre traduite d'abord (1.7.0), puis celle de la langue par défaut
        // (renvoyée ensuite vers l'adresse traduite quand elle existe)
        $translatedId = $byAddress ? ContentTranslation::categoryIdByUrlName($urlName, Lang::current()) : null;
        $category = $translatedId ? $this->category->findByPk($translatedId) : null;
        if (empty($category)) {
            $category = $this->category->find((new Criteria())->add($byAddress ? "urlName" : "categoryId", $wanted));
        }

        if (empty($category)) {
            // Ancienne adresse libre d'une catégorie renommée
            if ($advanced && ($rewrite = $this->rewrite->findByPk($urlName))) {
                $this->redirect(AppRouter::getRewrittedUrl('/' . $rewrite->rewrittedUrl . '/'), 301);
            }
            $this->return404();
        }

        // Une seule adresse par page : l'adresse libre (traduite dans la langue de la page s'il y a lieu), ou
        // l'identifiant suivi du nom exact
        if (($categoryId && $advanced) || (!$advanced && NameTool::strToAscii($category->name) != $urlName)
            || ($byAddress && ContentTranslation::categoryUrlName($category->categoryId, $category->urlName) !== (string) $urlName)) {
            $this->toExactAddress($category, "category", $page);
        }

        $categoryId = $category->categoryId;
        // Nom de la catégorie dans la langue de la page (l'adresse garde le nom d'origine)
        $localized = array($category);
        CategoryModel::localizeCategories($localized, Lang::current());
        foreach (array("adPage" => "category" . $categoryId, "currentCategoryId" => $categoryId,
                       "categoryRssHref" => AppRouter::getRewrittedUrl("/rss/category/$categoryId")) as $name => $value) {
            Display::set($name, $value);
        }

        // Catégorie présélectionnée dans le formulaire d'inscription d'une fiche
        // (posé sur tout l'annuaire : l'ancien cookie ne valait que pour le dossier de la catégorie)
        $this->response->setCookie('lastVisitedCategoryId', $categoryId);

        $sites = $this->siteList->getValidatedSitesInCategory($categoryId, $page);

        $this->set("category", $category);
        // Texte de la catégorie : avant une ligne [suite], le chapeau sous le titre ; après, le texte sous les sites
        $parts = preg_split('/^[ \t]*\[suite\][ \t]*\r?$/mi', (string) $category->description, 2);
        $this->set("categoryIntro", trim($parts[0]));
        $this->set("categoryOutro", isset($parts[1]) ? trim($parts[1]) : '');
        // Catégorie sans aucune fiche, même dans ses sous-catégories, et sans vrai texte : page vide, pas dans Google
        // (elle reste accessible et ses liens sont suivis ; elle sort aussi du plan du site). Avec un texte d'au moins
        // 150 mots (réglage emptyCategoryIndexMinWords), elle reste indexée : SeoSitemap::categoryIndexable.
        $hasSites = SeoSitemap::categoryHasSites($categoryId);
        if (!$hasSites && !SeoSitemap::categoryIndexable($category)) {
            $this->set("metaRobots", "noindex, follow");
        }
        $this->set("categoryHasSites", $hasSites);
        $parents = $this->category->getParents($categoryId);
        CategoryModel::localizeCategories($parents, Lang::current());
        $this->set("categoryParentsData", $parents);
        // Une seule adresse annoncée, celle de la catégorie telle qu'elle est enregistrée (pas celle qui a été tapée)
        $exact = clone $category;
        $exact->page = $page;
        $this->set("canonicalUrl", $this->siteOrigin() . AppRouter::getObjectUrl($exact, "category"));
        // Même catégorie dans chaque langue active (hreflang et sélecteur) : chaque langue a son adresse libre
        // (listes par langue : seulement les langues où la catégorie est indexée, comme dans le plan du site)
        $alternates = array();
        foreach (Lang::listsByLanguage() ? SeoSitemap::categoryLanguages($category) : Lang::active() as $lang) {
            $alternates[$lang] = $this->siteOrigin() . AppRouter::getObjectUrl($exact, "category", false, $lang);
        }
        $this->set("languageAlternates", $alternates);
        $this->set("categoryJsonLd", $this->buildCategoryJsonLd($category, $parents, $sites, $this->siteOrigin() . AppRouter::getObjectUrl($exact, "category")));
        $this->set("siteCategoryLink", $this->moduleLink("category/"));
        $this->set("sitesInCategory", $sites);
        // Rubriques voisines (même famille), en bas d'une sous-catégorie : maillage entre rubriques proches
        $neighbours = array();
        if (!empty($category->parentCategoryId)) {
            $byPosition = (new Criteria())->addOrder("position, name");
            foreach ($this->category->getChilds($category->parentCategoryId, false, $byPosition, "categoryId, name, nameEn, urlName, parentCategoryId") as $row) {
                if ((int) $row['categoryId'] !== (int) $categoryId) {
                    $neighbours[] = array('name' => Lang::categoryName($row), 'url' => AppRouter::getObjectUrl($row, "category"));
                }
            }
        }
        $this->set("categoryNeighbours", $neighbours);
        $this->setCategorySeo($category);

        $c = new Criteria();
        $c->add("categoryId", $categoryId);
        $c->add("status", "validated");
        $c->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        $nameInUrl = $advanced ? ContentTranslation::categoryUrlName($categoryId, $category->urlName) : NameTool::strToAscii($category->name);
        $this->set("pageNavigation", array(
            "baseLink" => "/site/category/$categoryId/$nameInUrl/",
            "totalPages" => ceil($this->site->getCount($c) / max(1, (int) Config::get("sitesPerPageInCategory"))),
            "currentPage" => $page,
            "title" => $category->name,
        ));
    }

    /**
     * Titre, H1 et description propres à chaque catégorie, d'après des modèles de la langue (« [name] : annuaire de référencement SEO »).
     * Ils servent quand la catégorie n'a pas son propre titre, son propre H1 ou sa propre description dans l'administration :
     * deux catégories n'ont ainsi jamais le même titre ni la même description, même vides.
     */
    private function setCategorySeo($category)
    {
        $label = function ($row) {
            return Lang::categoryName($row);
        };
        $name = $label($category);

        $parentName = '';
        if (!empty($category->parentCategoryId)) {
            $parent = $this->category->findByPk($category->parentCategoryId);
            $parentName = $parent ? $label($parent) : '';
        }
        $c = new Criteria();
        $c->addOrder("position, name");
        $childNames = array_map($label, $this->category->getChilds($category->categoryId, false, $c, "categoryId, name, nameEn"));

        if ($childNames) {
            $list = implode(', ', array_slice($childNames, 0, 3));
            if (count($childNames) > 3) {
                $more = count($childNames) - 3;
                $list .= ' ' . str_replace('[n]', $more, _t($more === 1 ? 'categoryPage_more_child' : 'categoryPage_more_children'));
            }
            $meta = str_replace(array('[name]', '[children]'), array($name, $list), _t('categoryPage_meta_children'));
        } elseif ($parentName !== '') {
            $meta = str_replace(array('[name]', '[parent]'), array($name, $parentName), _t('categoryPage_meta_leaf'));
        } else {
            $meta = str_replace('[name]', $name, _t('categoryPage_meta_root'));
        }
        $this->set("categorySeoTitle", str_replace('[name]', $name, _t('categoryPage_title_pattern')));
        $this->set("categorySeoH1", str_replace('[name]', $name, _t('categoryPage_h1_pattern')));
        $this->set("categorySeoMeta", $meta);
    }

    /** Fiches rattachées à un mot-clé */
    function keywordAction($keywordId, $name, $page = 1)
    {
        if (!Config::get('keywordsEnabled')) {
            return $this->return404();
        }
        $keywordId = (int) $keywordId;
        $page = max(1, (int) $page);
        Display::set("adPage", "keyword" . $keywordId);

        $keyword = $this->keyword->findByPk($keywordId);
        empty($keyword) && $this->return404();
        NameTool::strToAscii($keyword->keyword) == $name || $this->toExactAddress($keyword, "keyword", $page);
        $this->set("keyword", $keyword);
        $this->set("keywordSites", $this->siteList->getSitesThatOwnAKeyword($keywordId, $page));

        $withKeyword = (new Criteria())->add("status", "validated")
            ->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'))
            ->addInnerJoin("keywordsofsites", "keywordsofsites.siteId", "sites.siteId")
            ->add("keywordsofsites.keywordId", $keywordId);
        $this->set("pageNavigation", array(
            "baseLink" => "/site/keyword/$keywordId/$name/",
            "totalPages" => ceil($this->site->getCount($withKeyword) / max(1, (int) Config::get("sitesPerPageInKeywords"))),
            "currentPage" => $page,
            "title" => $keyword->keyword,
        ));
    }

    /** Fiches les plus visitées */
    function topHitsAction()
    {
        $this->openListPage("hitsEnabled", "topHits", "hitsCountInListItem");
        $sites = $this->siteList->getValidatedTopVisitedSites();
        $this->set("topHitSites", $sites);
        $this->setListState($sites);
    }

    /** Fiches les mieux notées */
    function topNotesAction()
    {
        $this->openListPage("notationsEnabled", "topNotes", "notesCountInListItem");
        $sites = $this->siteList->getValidatedTopElectedSites();
        $this->set("topNoteSites", $sites);
        $this->setListState($sites);
    }

    /** Fiches classées par note (toutes, ou une note de 1 à 10) */
    function topRankAction($pageRank = false)
    {
        $this->openListPage("topRankEnabled", "topRank", "pageRankImgInListItem");
        if ($pageRank) {
            $pageRank = (int) $pageRank;
            ($pageRank >= 1 && $pageRank <= 10) || $this->return404();
        }
        $this->set("pageRank", $pageRank);
        $sites = $this->siteList->getValidatedTopRankSites($pageRank);
        $this->set("topRankSites", $sites);
        $this->setListState($sites);
        // Classement filtré par note (top-rank-1.html à top-rank-10.html) : variante de la page principale, presque
        // la même liste. Hors de Google, adresse de référence sur top-rank.html (doublons signalés par l'audit)
        if ($pageRank) {
            $this->set("metaRobots", "noindex, follow");
            $this->set("canonicalUrl", $this->siteOrigin() . AppRouter::getRewrittedUrl("/site/topRank"));
        }
    }

    /** Fiches qui envoient le plus de visiteurs vers l'annuaire */
    function topReferrersAction()
    {
        $this->openListPage("topReferrersEnabled", "topReferrers", "referrersCountInListItem");
        $this->otherReferrerSite->checkReset();
        $sites = $this->siteList->getValidatedTopReferrersSites();
        $this->set("topReferrerSites", $sites);
        $this->setListState($sites);
    }

    /**
     * Fiche détaillée d'un site publié. Les données lourdes (champs, photos, avis, sites proches)
     * peuvent venir du cache (siteDetailsCacheEnabled) ; la note, les horaires et le PageRank
     * sont recalculés à chaque affichage.
     */
    function detailsAction($siteId, $niceUrl = "")
    {
        $siteId = (int) $siteId;
        Display::set("adPage", "site" . $siteId);

        $cache = Cacher::getInstance();
        $cacheEnabled = (bool) Config::get("siteDetailsCacheEnabled");
        $site = $cacheEnabled ? $cache->load(Lang::cacheKey("siteDetails$siteId"), true, Config::get("siteDetailsCacheLifeTime")) : null;

        if ($site === null) {
            $site = $this->site->getSiteWithDetails($siteId);
            $published = !empty($site) && $site->status == "validated";
            $published || $this->return404();
            $this->site->attachParents($site);
            $this->redirectToCanonical($site);

            $this->site->attachExtraFields($site);
            $site->photos = $this->photo->getItemPhotos($siteId);
            $site->keywords = $site->getKeywords();
            $this->setScoreAndHours($site);
            if (Config::get("showRandomSitesInDetails")) {
                $site->randomSites = $site->getSimilarSites();
            }
            $site->comments = $this->comment->getSiteValidatedComments($siteId);

            if ($cacheEnabled) {
                $cache->save($site, null, null, array("site", "site" . $siteId));
            }
        } else {
            $this->redirectToCanonical($site);
            // (l'ancien code ne les remettait pas : une fiche lue dans le cache perdait sa note et ses horaires)
            $this->setScoreAndHours($site);
        }

        Display::set("adSiteCategoryId", $site->categoryId);
        Display::set("siteRssHref", AppRouter::getRewrittedUrl("/rss/site/" . $site->siteId));

        // Description pour les moteurs : le chapeau s'il existe, sinon le début de la description
        $metaSource = !empty($site->shortDescription) ? $site->shortDescription : $site->description;
        $this->set("metaDescription", utf8_substr(preg_replace("#\r?\n#", " ", strip_tags($metaSource)), 0, 300));

        $this->siteHtml->configureSiteHtmlDisplay($site);
        // Fil d'Ariane et données structurées : noms des catégories dans la langue de la page
        if (!empty($site->categoryParents)) {
            $parents = $site->categoryParents;
            CategoryModel::localizeCategories($parents, Lang::current());
            $site->categoryParents = $parents;
        }
        $this->set("site", $site);
        // Détail du score qualité (les critères cochés ou non, environ 150 mots) : pour le webmaster de la fiche et
        // l'équipe de l'annuaire. Les visiteurs voient la note seule. Avant la 1.4.1, ce bloc identique sur chaque
        // fiche faisait passer les fiches courtes pour des pages en double aux yeux de Google.
        $role = $this->session->get("role");
        $this->set("showScoreDetails", $this->ownsSite($site) || in_array($role, array("administrator", "moderator"), true));

        // Statistiques du webmaster : une vue par visiteur et par jour, robots exclus
        $this->siteStat->recordView($site->siteId, $this->request->getIp());

        $geoCountry = $geoRegion = $geoCity = null;
        if (Config::get("geoEnabled") && !empty($site->geoCountryId)) {
            $geoCountry = $this->geoCountry->findByPk($site->geoCountryId);
            $this->set("geoCountry", $geoCountry);
            if (!empty($site->geoRegionId)) {
                $geoRegion = $this->geoRegion->findByPk($site->geoRegionId);
                $this->set("geoRegion", $geoRegion);
                // Département : sa région aussi
                if ($geoRegion && $geoRegion->parentRegionId) {
                    $this->set("geoParentRegion", $this->geoRegion->findByPk($geoRegion->parentRegionId));
                }
            }
            if (!empty($site->geoCityId)) {
                $geoCity = $this->geoCity->findByPk($site->geoCityId);
                $this->set("geoCity", $geoCity);
            }
        }

        $this->setProvenance($site);
        $this->set('siteLogoUrl', !empty($site->logoSrc) ? SiteLogo::url($site->logoSrc) : '');

        // Partage sur les réseaux : adresse canonique de la fiche et image (logo, sinon capture)
        $origin = $this->siteOrigin();
        $this->set('canonicalUrl', $origin . AppRouter::getObjectUrl($site, 'siteDetails'));
        $this->set('ogType', 'website');
        if (!empty($site->logoSrc)) {
            $this->set('ogImage', $origin . SiteLogo::url($site->logoSrc));
        } elseif (($thumb = $this->thumbPath($site)) !== '') {
            $this->set('ogImage', $origin . $thumb);
            $this->set('ogImageLarge', true);
        }

        // Plan OpenStreetMap (Configurations > Pages détails des sites) : chargé seulement au clic du visiteur
        $mapPoint = $site->getMapPoint();
        $this->set('siteMap', $mapPoint ? array(
            'embed' => SiteMap::embedUrl($mapPoint),
            'link' => SiteMap::linkUrl($mapPoint),
            'precise' => $mapPoint['precise'],
        ) : false);

        // Données structurées Schema.org, construites en PHP : json_encode garantit un JSON valide
        $this->set('siteJsonLd', $this->buildSiteJsonLd($site, $geoCountry, $geoRegion, $geoCity, $mapPoint));

        if (Config::get("remoteRssParsingEnabled") && !empty($site->rssFeedOfSite)) {
            $remoteRss = RssReader::fetch($site->rssFeedOfSite, (int) Config::get("numberOfItemsForRssParsing", 5),
                (int) Config::get('magpieRssCacheMaxAgeDays', 1));
            if (!empty($remoteRss['items'])) {
                $this->set("remoteRss", $remoteRss);
            }
        }
    }

    /**
     * Redirection permanente vers l'adresse exacte de la fiche quand son chemin a changé (titre ou catégorie modifiés).
     * Les paramètres de l'adresse (utm_source, gclid, fbclid...) sont gardés : avant, toute adresse avec paramètres
     * était renvoyée vers l'adresse nue et un outil de statistiques perdait la campagne. Les moteurs, eux, suivent la
     * balise canonique, qui désigne toujours l'adresse sans paramètres.
     */
    private function redirectToCanonical($site)
    {
        $url = AppRouter::getObjectUrl($site, "siteDetails");
        $requested = (string) $_SERVER['REQUEST_URI'];
        $path = (string) strtok($requested, '?');
        if ($url != $path) {
            $query = (string) parse_url($requested, PHP_URL_QUERY);
            $this->redirect($url . ($query !== '' ? '?' . $query : ''), 301);
        }
    }

    /**
     * Note de qualité (gardée dans pageRank), détail de la note, horaires d'ouverture
     * et PageRank calculé par Super Webmaster
     */
    private function setScoreAndHours($site)
    {
        $scoreFields = array(
            'url' => '', 'siteTitle' => '', 'description' => '', 'haveKeywords' => '0',
            'geoCountryId' => 0, 'geoRegionId' => 0, 'geoCityId' => 0, 'city' => '', 'address' => '',
            'phoneNumber' => '', 'photosCount' => 0, 'logoSrc' => '', 'returnBond' => '', 'backlinkExists' => '0',
            'votesCount' => 0, 'votesAverage' => 0, 'commentsCount' => 0, 'visitsCount' => 0, 'httpCode' => null,
            'socialLinkedIn' => '', 'socialFacebook' => '', 'socialInstagram' => '', 'socialTwitter' => '',
            'whatsapp' => '', 'legalUrl' => '', 'privacyUrl' => '', 'shortDescription' => '', 'founderName' => '',
            'deepLink1Url' => '', 'deepLink2Url' => '', 'deepLink3Url' => '', 'noPublicAddress' => 0,
        );
        $scoreData = array();
        foreach ($scoreFields as $field => $default) {
            $scoreData[$field] = $site->$field ?? $default;
        }
        $calculator = new QualityScoreCalculator();
        $breakdown = $calculator->getBreakdown($scoreData);

        // Horaires {"Mo":{"open":true,"from":"09:00","to":"18:00"}, ...}, dans l'ordre de la semaine
        $decoded = !empty($site->openingHours) ? json_decode($site->openingHours, true) : null;
        if (is_array($decoded)) {
            $rows = array();
            foreach (array('Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su') as $day) {
                if (isset($decoded[$day])) {
                    $rows[] = array_merge(array('key' => $day), $decoded[$day]);
                }
            }
            $this->set('openingHoursData', $rows);

            // Forme Schema.org : ["Mo 09:00-18:00", ...]
            $schema = array();
            foreach ($rows as $row) {
                if (!empty($row['open'])) {
                    $schema[] = $row['key'] . ' ' . ($row['from'] ?? '09:00') . '-' . ($row['to'] ?? '18:00');
                }
            }
            if ($schema) {
                $this->set('openingHoursSchemaJson', json_encode($schema));
            }
        }

        $site->qualityScore = $breakdown['score'];
        if ((int) $site->pageRank !== $site->qualityScore) {
            $this->site->updateByPk(array("pageRank" => $site->qualityScore), $site->siteId);
        }
        $this->set('scoreBreakdown', $breakdown);

        // PageRank calculé par Super Webmaster (remplace les chiffres lus sur la recherche Google,
        // que Google bloque) : note gardée dans la fiche, mise à jour une fois par mois par la tâche automatique
        $this->set('swPageRank', SwPageRank::forSite($site->siteId, $site->url));
    }

    /**
     * Provenance de la fiche (qui l'a écrite, quand l'annuaire l'a vérifiée) et badge SIRET.
     * Variables toujours définies : le moteur de gabarits signale celles qui manquent.
     */
    /**
     * La fiche a-t-elle été écrite par l'équipe de l'annuaire ? Aucun compte webmaster, et soit aucune adresse
     * e-mail (fiche ajoutée par un outil), soit celle d'un administrateur ou d'un modérateur.
     */
    private static function writtenByDirectory($site)
    {
        if ((int) $site->webmasterId !== 0) {
            return false;
        }
        $email = strtolower(trim((string) $site->webmasterEmail));
        if ($email === '') {
            return true;
        }
        $c = new Criteria();
        $c->add('email', $email);
        $c->add('role', array('administrator', 'moderator'), 'IN');
        return Model::factoryInstance('user')->getCount($c) > 0;
    }

    private function setProvenance($site)
    {
        $verified = !empty($site->verifiedDate) ? strtotime($site->verifiedDate) : strtotime($site->creationDate);
        $modified = !empty($site->lastModifiedDate) ? strtotime($site->lastModifiedDate) : 0;
        $author = !empty($site->name) ? html_entity_decode($site->name, ENT_QUOTES, 'UTF-8') : _t('siteDetails_provenance_company');
        $text = '';
        if ($verified) {
            $text = self::writtenByDirectory($site)
                ? sprintf(_t('siteDetails_provenance_by_directory'), Lang::date($verified))
                : sprintf(_t('siteDetails_provenance'), $author, Lang::date($verified));
        }

        $this->set('provenanceText', $text);
        $this->set('lastUpdatedText', ($modified && $verified && $modified > $verified + 60)
            ? sprintf(_t('siteDetails_provenance_updated'), Lang::date($modified)) : '');
        $this->set('siretBadgeTooltip', (!empty($site->siretVerified) && $site->siretVerified == '1' && !empty($site->siretCheckedDate))
            ? sprintf(_t('siteDetails_verified_company_tooltip'), Lang::date($site->siretCheckedDate)) : '');
    }

    /** Fil d'Ariane d'une catégorie en données structurées Schema.org (les mêmes liens que le fil affiché) */
    private function buildCategoryJsonLd($category, $parents, $sites = array(), $pageUrl = '')
    {
        $origin = $this->siteOrigin();
        $items = array(array('@type' => 'ListItem', 'position' => 1, 'name' => _t('show_arbo_directory'),
                             'item' => Lang::homeUrl()));
        $seen = array();
        $chain = is_array($parents) ? array_values($parents) : array();
        $chain[] = $category;
        foreach ($chain as $row) {
            $id = is_array($row) ? $row['categoryId'] : $row->categoryId;
            if (isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $name = is_array($row)
                ? (!empty($row['navigationName']) ? $row['navigationName'] : $row['name'])
                : (!empty($row->navigationName) ? $row->navigationName : $row->name);
            $items[] = array('@type' => 'ListItem', 'position' => count($items) + 1, 'name' => (string) $name,
                             'item' => $origin . AppRouter::getObjectUrl($row, 'category'));
        }
        $breadcrumb = array('@type' => 'BreadcrumbList', 'itemListElement' => $items);
        if ($pageUrl === '') {
            return json_encode(array('@context' => 'https://schema.org') + $breadcrumb,
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
        }
        // Page de catégorie : une page de liste (CollectionPage) avec son fil d'Ariane et les fiches qu'elle montre
        // (ItemList), ce que les moteurs et les IA lisent pour comprendre de quoi parle la page et ce qu'elle classe
        $root = (string) Config::get('siteRootUrl');
        $txt = function ($s) {
            return trim(html_entity_decode(strip_tags((string) $s), ENT_QUOTES, 'UTF-8'));
        };
        $page = array('@type' => 'CollectionPage', '@id' => $pageUrl, 'url' => $pageUrl,
                      'name' => $txt(!empty($category->headerDescription) ? $category->headerDescription : $category->name),
                      'isPartOf' => array('@type' => 'WebSite', '@id' => $root . '#site', 'url' => $root),
                      'inLanguage' => Lang::current(),
                      'breadcrumb' => $breadcrumb);
        if (!empty($category->metaDescription)) {
            $page['description'] = $txt($category->metaDescription);
        }
        $list = array();
        foreach ((array) $sites as $site) {
            $title = is_array($site) ? ($site['siteTitle'] ?? '') : ($site->siteTitle ?? '');
            if ($title === '') {
                continue;
            }
            $list[] = array('@type' => 'ListItem', 'position' => count($list) + 1, 'name' => $txt($title),
                            'url' => $origin . AppRouter::getObjectUrl($site, 'siteDetails'));
        }
        if ($list) {
            $page['mainEntity'] = array('@type' => 'ItemList', 'numberOfItems' => count($list), 'itemListElement' => $list);
        }
        return json_encode(array('@context' => 'https://schema.org', '@graph' => array($page)),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    }

    /** Adresse de la capture du site si elle existe déjà, '' sinon */
    private function thumbPath($site)
    {
        $id = (int) $site->siteId;
        return is_file(Config::get('SITES_THUMBS_PATH') . $id . '.jpg')
            ? AppRouter::getResourceUrl('/uploads/images_thumbs/' . $id . '.jpg') : '';
    }

    /** Fiches qui contiennent un tag (recherche enregistrée) */
    function tagAction($tagId, $tag, $page = 1)
    {
        $page = max(1, (int) $page);
        $searchTag = $this->searchTag->findByPk((int) $tagId);
        if (empty($searchTag) || $searchTag->banned || NameTool::strToAscii($searchTag->tag) != $tag) {
            return $this->return404();
        }
        Display::set("adPage", "tag" . (int) $tagId);

        $sites = $this->siteSearcher->searchValidated(array("phrase" => $searchTag->tag), $page);
        $this->set("searchTag", $searchTag);
        $this->set("searchedSites", $sites);
        $this->set("pageNavigation", array(
            "baseLink" => "/site/tag/" . (int) $tagId . "/" . NameTool::strToAscii($tag) . "/",
            "totalPages" => ceil($this->siteSearcher->getFoundRowsCount() / max(1, (int) Config::get("sitesPerPageInSearch"))),
            "currentPage" => $page,
            "title" => $tag,
        ));
    }

    /**
     * Recherche (phrase, lieu, champs supplémentaires) d'après les paramètres de l'adresse.
     * Une phrase qui donne des résultats devient un tag.
     */
    function searchAction($searchQuery = "")
    {
        Display::set("adPage", "search");
        Display::set("searchPanel", true);
        // Une page de résultats n'a rien à faire dans un moteur de recherche ; ses liens restent suivis
        $this->set("metaRobots", "noindex, follow");

        $this->request->fromArray($_GET);
        $searchValues = $this->request->toArray();
        $this->set("searchValuesJson", JsonView::php2js($searchValues));

        $page = 1;
        $sites = array();
        $resultsCount = 0;
        $totalPages = 0;
        if (!empty($searchValues)) {
            $page = max(1, (int) $this->request->page);
            $sites = $this->siteSearcher->searchValidated($searchValues, $page);
            $resultsCount = $this->siteSearcher->getFoundRowsCount();
            if (!empty($sites) && !empty($this->request->phrase)) {
                $this->searchTag->addSearchTag($this->request->phrase, $sites[0]);
            }
            $this->set('searchValues', $searchValues);
            $totalPages = empty($sites) ? 0 : ceil($resultsCount / max(1, (int) Config::get("sitesPerPageInSearch")));
        }
        $this->set("resultsCount", $resultsCount);
        $this->set("searchedSites", $sites);

        // Liens de pagination : mêmes critères, sans page ni bouton, valeurs vides retirées
        $criteria = array();
        foreach (explode("&", ltrim((string) $searchQuery, "?")) as $pair) {
            if (strpos($pair, "=") === false) {
                continue;
            }
            list($key, $value) = explode("=", $pair, 2);
            if ($value === "" || $value === "0" || in_array($key, array("page", "search"), true)) {
                continue;
            }
            $criteria[urldecode($key)] = urldecode($value);
        }
        $this->set("pageNavigation", array(
            "baseLink" => "/site/search/?" . str_replace("%", "%%", http_build_query($criteria)) . "&page=",
            "totalPages" => $totalPages,
            "currentPage" => $page,
        ));
    }

    /**
     * Clic vers un site (appel en arrière-plan avant la redirection du visiteur) :
     * une visite comptée par adresse IP et par fiche toutes les 24 heures
     */
    function visitAction()
    {
        $this->autoRender = false;
        $siteId = (int) $this->request->siteId;
        if (!$siteId) {
            return;
        }
        $ip = $this->request->getIp();
        $today = date('d.m.Y');
        $cookie = md5('site' . $siteId);

        if ((isset($_COOKIE[$cookie]) && $_COOKIE[$cookie] == $today) || $this->visit->exists($ip, "vis", $siteId, 24)) {
            return;
        }
        $visit = new VisitRecord();
        $visit->ip = $ip;
        $visit->type = "vis";
        $visit->id = $siteId;
        $visit->save();

        // Jusqu'à minuit
        setcookie($cookie, $today, mktime(0, 0, 0, date('n'), date('j') + 1, date('Y')));

        $this->hit->insertHit($ip, $siteId);
        if (!SiteStatModel::isBot()) {
            $this->siteStat->increment($siteId, 'clicks');
        }
    }

    /** Miniature absente du cache : récupérée chez le service de captures, sinon image par défaut */
    function getThumbAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId, "siteId, url, imageSrc, status");
        if (empty($site)) {
            $this->return404();
        }
        // Une fiche qui n'est pas publiée n'est capturée que pour l'équipe : sinon il suffirait de proposer une
        // adresse pour faire visiter n'importe quelle page au serveur, avant toute relecture
        $isStaff = in_array($this->session->get("role"), array("administrator", "moderator"), true);
        if ($site->status != "validated" && !$isStaff) {
            $this->redirect($site->getDefaultImageSrc());
        }
        // Tâche planifiée en service : la capture lui revient (components/SiteThumbQueue.php). Le visiteur reçoit
        // tout de suite la vignette si elle vient d'être faite, sinon l'illustration par défaut, au lieu
        // d'attendre jusqu'à 25 secondes qu'un navigateur démarre sur le serveur. L'équipe, qui relit une
        // fiche, obtient toujours sa capture sur-le-champ.
        if (!$isStaff && SiteThumbQueue::cronIsAlive()) {
            $thumb = Config::get("SITES_THUMBS_PATH") . (int) $site->siteId . ".jpg";
            $this->redirect(is_file($thumb)
                ? AppRouter::getResourceUrl("/uploads/images_thumbs/" . (int) $site->siteId . ".jpg")
                : $site->getDefaultImageSrc());
        }
        // La capture peut durer : la session est rendue, pour ne pas bloquer les autres pages du visiteur
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        try {
            $site->downloadAndCacheThumb();
            $site->updateImageSrc(false);
            $location = $site->imageSrc;
        } catch (Exception $e) {
            // service en panne, délai dépassé, réponse qui n'est pas une image
            $location = $site->getDefaultImageSrc();
        }
        $this->redirect($location);
    }

    /**
     * Construit les données structurées Schema.org d'une fiche (format @graph) :
     * l'entreprise (LocalBusiness si elle a un ancrage local, sinon Organization),
     * la page de la fiche et le fil d'Ariane.
     * Chaque valeur correspond à une information affichée sur la fiche.
     */
    private function buildSiteJsonLd($site, $geoCountry, $geoRegion, $geoCity, $mapPoint = null)
    {
        // Texte brut : sans balises ni entités HTML (les valeurs peuvent être stockées échappées)
        $txt = function ($value) {
            $value = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return trim(preg_replace('/\s+/u', ' ', $value));
        };

        $root = Config::get('siteRootUrl');
        $origin = $this->siteOrigin();
        $pageUrl = $origin . AppRouter::getObjectUrl($site, 'siteDetails');
        $businessId = $pageUrl . '#entreprise';

        $description = $txt(!empty($site->shortDescription) ? $site->shortDescription : $site->description);
        if (utf8_strlen($description) > 300) {
            $description = rtrim(utf8_substr($description, 0, 297)) . '...';
        }

        // Adresse
        $address = array('@type' => 'PostalAddress');
        if (!empty($site->address)) {
            $address['streetAddress'] = $txt($site->address);
        }
        if ($geoCity) {
            $address['addressLocality'] = $txt($geoCity->name);
        } elseif (!empty($site->city)) {
            $address['addressLocality'] = $txt($site->city);
        }
        // Code postal de la fiche (celui de la ville de la liste n'est que le code principal : 75001 pour tout Paris)
        if (!empty($site->zipCode)) {
            $address['postalCode'] = $txt($site->zipCode);
        } elseif ($geoCity && !empty($geoCity->zipCode)) {
            $address['postalCode'] = $txt($geoCity->zipCode);
        }
        if ($geoRegion) {
            $address['addressRegion'] = $txt($geoRegion->name);
        }
        // Pays : code ISO à deux lettres quand il est connu (forme préférée par les moteurs), sinon le nom
        if ($geoCountry && !empty($geoCountry->code)) {
            $address['addressCountry'] = strtoupper($geoCountry->code);
        } elseif (!empty($site->countryCode) && preg_match('/^[a-z]{2}$/i', $site->countryCode)) {
            $address['addressCountry'] = strtoupper($site->countryCode);
        } elseif (!empty($site->country)) {
            $address['addressCountry'] = $txt($site->country);
        }

        // Horaires : {"Mo":{"open":true,"from":"09:00","to":"18:00"}, ...}
        $hours = array();
        $days = array('Mo' => 'Monday', 'Tu' => 'Tuesday', 'We' => 'Wednesday', 'Th' => 'Thursday',
                      'Fr' => 'Friday', 'Sa' => 'Saturday', 'Su' => 'Sunday');
        $decoded = !empty($site->openingHours) ? json_decode($site->openingHours, true) : null;
        if (is_array($decoded)) {
            foreach ($days as $key => $day) {
                if (!empty($decoded[$key]['open']) && !empty($decoded[$key]['from']) && !empty($decoded[$key]['to'])) {
                    $hours[] = array(
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => 'https://schema.org/' . $day,
                        'opens' => $decoded[$key]['from'],
                        'closes' => $decoded[$key]['to'],
                    );
                }
            }
        }

        // Établissement local seulement s'il a une adresse ou une ville, un téléphone ou des horaires
        // (un pays seul ne suffit pas)
        $isLocal = isset($address['streetAddress']) || isset($address['addressLocality'])
                || !empty($site->phoneNumber) || $hours;
        $business = array(
            '@type' => $isLocal ? 'LocalBusiness' : 'Organization',
            '@id' => $businessId,
            // Nom de l'entreprise s'il est renseigné, sinon le titre de la fiche
            'name' => $txt(!empty($site->name) ? $site->name : $site->siteTitle),
        );
        if (!empty($site->name)) {
            $business['alternateName'] = $txt($site->siteTitle);
        }
        if (!empty($site->url)) {
            $business['url'] = $site->url;
        }
        if ($description !== '') {
            $business['description'] = $description;
        }
        if (count($address) > 1) {
            $business['address'] = $address;
        }
        // Coordonnées : position précise de l'adresse quand elle est connue (même plan désactivé),
        // sinon celles de la ville
        if (!$mapPoint && is_numeric($site->lat) && is_numeric($site->lng)
            && abs((float) $site->lat) <= 90 && abs((float) $site->lng) <= 180 && ((float) $site->lat != 0 || (float) $site->lng != 0)) {
            $mapPoint = array('lat' => (float) $site->lat, 'lng' => (float) $site->lng, 'precise' => true);
        }
        if ($mapPoint && $mapPoint['precise']) {
            $business['geo'] = array('@type' => 'GeoCoordinates',
                'latitude' => $mapPoint['lat'], 'longitude' => $mapPoint['lng']);
            $business['hasMap'] = SiteMap::linkUrl($mapPoint);
        } elseif ($geoCity && !empty($geoCity->lat) && !empty($geoCity->lng)) {
            $business['geo'] = array('@type' => 'GeoCoordinates',
                'latitude' => (float) $geoCity->lat, 'longitude' => (float) $geoCity->lng);
        }
        if (!empty($site->phoneNumber)) {
            $business['telephone'] = $txt($site->phoneNumber);
        }
        if ($hours) {
            $business['openingHoursSpecification'] = $hours;
        }
        if (!empty($site->yearFounded)) {
            $business['foundingDate'] = (string) (int) $site->yearFounded;
        }
        // Logo envoyé par l'entreprise, sinon la capture du site (si elle existe déjà)
        if (!empty($site->logoSrc)) {
            $business['logo'] = $origin . SiteLogo::url($site->logoSrc);
            $business['image'] = $business['logo'];
        } elseif (($thumb = $this->thumbPath($site)) !== '') {
            $business['image'] = $origin . $thumb;
        }
        if (!empty($site->areaServed)) {
            $business['areaServed'] = $txt($site->areaServed);
        }
        if (!empty($site->priceRange) && $isLocal) {
            $business['priceRange'] = $txt($site->priceRange);
        }
        if (!empty($site->siret) && $site->siretVerified == '1') {
            $business['identifier'] = array('@type' => 'PropertyValue', 'propertyID' => 'SIRET', 'value' => $site->siret);
        }
        if (!empty($site->founderName)) {
            $founder = array('@type' => 'Person', 'name' => $txt($site->founderName));
            if (!empty($site->founderRole)) {
                $founder['jobTitle'] = $txt(_t('founder_role_' . $site->founderRole));
            }
            $business['founder'] = $founder;
        }
        $sameAs = array();
        foreach (array('socialLinkedIn', 'socialFacebook', 'socialInstagram', 'socialTwitter') as $field) {
            if (!empty($site->$field)) {
                $sameAs[] = $txt($site->$field);
            }
        }
        if ($sameAs) {
            $business['sameAs'] = $sameAs;
        }
        // Notes déposées sur l'annuaire lui-même (autorisé : ce ne sont pas des avis importés)
        if ((int) $site->votesCount > 0) {
            $business['aggregateRating'] = array(
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $site->votesAverage, 1),
                'bestRating' => 5,
                'worstRating' => 1,
                'ratingCount' => (int) $site->votesCount,
            );
        }

        // Fil d'Ariane : annuaire > catégories > fiche
        $crumbs = array(array('name' => $txt(_t('show_arbo_directory')), 'item' => Lang::homeUrl()));
        if (!empty($site->categoryParents)) {
            foreach ($site->categoryParents as $category) {
                $name = !empty($category['navigationName']) ? $category['navigationName'] : $category['name'];
                $crumbs[] = array('name' => $txt($name), 'item' => $origin . AppRouter::getObjectUrl($category, 'category'));
            }
        }
        $crumbs[] = array('name' => $txt($site->siteTitle), 'item' => $pageUrl);
        $breadcrumb = array('@type' => 'BreadcrumbList', 'itemListElement' => array());
        foreach ($crumbs as $i => $crumb) {
            $breadcrumb['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i + 1,
                'name' => $crumb['name'], 'item' => $crumb['item']);
        }

        // La page de la fiche : la date publiée est la date de validation affichée
        $webPage = array(
            '@type' => 'WebPage',
            '@id' => $pageUrl,
            'url' => $pageUrl,
            'name' => $txt($site->siteTitle),
            'about' => array('@id' => $businessId),
            'breadcrumb' => $breadcrumb,
            'isPartOf' => array('@type' => 'WebSite', 'name' => $txt(Config::get('siteTitle')), 'url' => $root),
        );
        if (!empty($site->creationDate) && strtotime($site->creationDate)) {
            $webPage['datePublished'] = date('c', strtotime($site->creationDate));
        }
        // Date de modification : la plus récente entre la modification par l'entreprise et la vérification
        $modified = max(
            !empty($site->lastModifiedDate) ? (int) strtotime($site->lastModifiedDate) : 0,
            !empty($site->verifiedDate) ? (int) strtotime($site->verifiedDate) : 0
        );
        if ($modified) {
            $webPage['dateModified'] = date('c', $modified);
        }

        $graph = array('@context' => 'https://schema.org', '@graph' => array($webPage, $business));

        // JSON_HEX_TAG : empêche une valeur contenant </script> de casser la page
        return json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    }

    /**
     * Badge « Site validé sur super-arfooo » à poser sur le site du webmaster (image SVG).
     * Seules les fiches validées ont un badge. ?theme=dark donne la version sombre.
     */
    function badgeAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId, "siteId, status");
        if (empty($site) || $site->status != "validated") {
            return $this->return404();
        }
        $this->sendBadge(_t('badge_line1'));
    }

    /**
     * Badge de l'annuaire lui-même, le même dessin que celui d'une fiche, à poser avant la validation : le
     * formulaire d'inscription gratuite le propose, facultatif, sur l'accueil du site (1.4.3). Deux textes au choix :
     * « Référencé sur… » avec une coche (/badge.svg), « Je soutiens… » avec un cœur (/badge-support.svg).
     */
    function directoryBadgeAction($style = '')
    {
        if ($style === 'support') {
            return $this->sendBadge(_t('badge_line1_support'), 'heart');
        }
        if ($style !== '' && $style !== null) {
            return $this->return404();
        }
        $this->sendBadge(_t('badge_line1_directory'));
    }

    /**
     * Image SVG du badge : première ligne donnée, précédée d'une coche ('check') ou d'un cœur ('heart'), nom de
     * l'annuaire en dessous ; ?theme=dark pour la version sombre
     */
    private function sendBadge($firstLine, $mark = 'check')
    {
        $dark = isset($_GET['theme']) && $_GET['theme'] === 'dark';
        $bg     = $dark ? '#171513' : '#ffffff';
        $border = $dark ? '#4a443d' : '#d6cfc5';
        $ink    = $dark ? '#f2eee9' : '#1c1917';
        $muted  = $dark ? '#cfc8bf' : '#6b645c';
        $check  = $dark ? '#5fbf8a' : '#1f7a4d';
        $heart  = $dark ? '#f07c98' : '#c2385a';

        $e = function ($s) { return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8'); };
        $line1 = $e($firstLine);
        // Nom de l'annuaire réglé dans Apparence (sinon celui du script), en deux parties comme dans l'en-tête
        list($a, $b) = Appearance::brandParts();
        $brandA = $e($a);
        $brandB = $e($b);
        $label = $e($firstLine . ' ' . $a . $b);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="200" height="44" viewBox="0 0 200 44" role="img" aria-label="' . $label . '">'
             . '<title>' . $label . '</title>'
             . '<rect x="0.5" y="0.5" width="199" height="43" rx="9" fill="' . $bg . '" stroke="' . $border . '"/>'
             . self::badgeIcon($bg)
             . '<g font-family="system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif">'
             . ($mark === 'heart'
                ? '<path d="M48 20.2l-3.5-3.4a2.3 2.3 0 0 1 3.5-3 2.3 2.3 0 0 1 3.5 3z" fill="' . $heart . '"/>'
                : '<path d="M44 16.5l2.6 2.6 5-5.2" fill="none" stroke="' . $check . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>')
             . '<text x="56" y="19" font-size="11" fill="' . $muted . '">' . $line1 . '</text>'
             . '<text x="44" y="35" font-size="15" fill="' . $ink . '" letter-spacing="-0.2">' . $brandA
             . '<tspan font-weight="800">' . $brandB . '</tspan></text>'
             . '</g></svg>';

        $this->autoRender = false;
        header('Content-Type: image/svg+xml; charset=utf-8');
        header('Cache-Control: public, max-age=86400');
        header('X-Content-Type-Options: nosniff');
        echo $svg;
    }

    /**
     * Icône à gauche du badge : l'icône du site réglée dans Apparence, copiée dans l'image (un SVG affiché par
     * une balise <img> ne charge aucun fichier extérieur), sinon la fleur de Super Arfooo.
     */
    private static function badgeIcon($bg)
    {
        $name = (string) Config::get('appearanceFavicon');
        $file = CODE_ROOT_DIR . 'uploads/appearance/' . $name;
        if (preg_match('#^[a-z0-9_-]+\.(png|jpe?g|webp|gif)$#i', $name, $m) && is_file($file) && filesize($file) <= 150 * 1024) {
            $type = strtolower($m[1]) === 'jpg' ? 'jpeg' : strtolower($m[1]);
            $data = 'data:image/' . $type . ';base64,' . base64_encode((string) file_get_contents($file));
            return '<image x="7" y="7" width="30" height="30" href="' . $data . '" xlink:href="' . $data . '" preserveAspectRatio="xMidYMid meet"/>';
        }
        return '<g transform="translate(22 22) scale(0.8)">'
             . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/>'
             . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/>'
             . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/>'
             . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/>'
             . '<ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/>'
             . '<circle r="4.2" fill="' . $bg . '"/></g>';
    }
}
