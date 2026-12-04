<?php
/**
 * Super Arfooo - enregistrement d'une fiche depuis le formulaire de l'administration ou de la modération
 *
 * Écrit en novembre 2026 : les deux contrôleurs en avaient chacun une copie, avec des défauts différents
 * (photos jamais rattachées côté modération, mots-clés et catégories supplémentaires impossibles à retirer).
 */
class SiteEditor
{
    /** Champs du formulaire repris tels quels */
    const FIELDS = array(
        "categoryId", "webmasterName", "webmasterEmail", "webmasterId", "siteTitle",
        "url", "rssTitle", "rssFeedOfSite", "description", "returnBond",
        "status", "problemExists", "priority", "visitsCount", "referrerTimes",
        // Nom de l'entreprise, présentation courte et liens profonds
        "name", "shortDescription",
        // Titre pour les moteurs de recherche (balise title de la page de la fiche, vide = titre de la fiche)
        "seoTitle",
        "deepLink1Url", "deepLink1Anchor", "deepLink2Url", "deepLink2Anchor", "deepLink3Url", "deepLink3Anchor",
        // SIRET, zone d'intervention, tarifs indicatifs
        "siret", "areaServed", "priceRange",
    );

    /**
     * Enregistre la fiche décrite par $request (nouvelle si siteId est vide).
     * Options :
     *  - onlyWaiting : seule une fiche en attente peut être modifiée (modération) ;
     *  - extraFields : champs repris en plus quand ils sont envoyés (administration) ;
     *  - keywordLimit : nombre maximal de mots-clés, null pour la limite de l'offre ou de l'annuaire ;
     *  - additionalCategories : le formulaire envoie les catégories supplémentaires (administration).
     * @return array('error' => message à traduire ('' si tout va bien), 'site' => SiteRecord|null,
     *               'notFound' => vrai si la fiche à modifier n'existe pas ou n'est pas modifiable ici)
     */
    public static function save($request, $email, array $options = array())
    {
        $options += array('onlyWaiting' => false, 'extraFields' => array(), 'keywordLimit' => null, 'additionalCategories' => false);
        $sites = Model::factoryInstance("site");
        $validation = array("admin" => true, "forceCategoryDuplicate" => true, "forcePossibleTender" => true);

        // « http:// » laissé seul par le champ du formulaire
        if (trim((string) $request->url) === "http://" || trim((string) $request->url) === "https://") {
            $request->url = "";
        }

        $edit = !empty($request->siteId);
        $package = null;
        if ($edit) {
            $site = $sites->findByPk((int) $request->siteId);
            if (empty($site) || ($options['onlyWaiting'] && $site->status != "waiting")) {
                return array('error' => '', 'site' => null, 'notFound' => true);
            }
            // Première publication : la date de la fiche devient celle de la validation
            if ($site->status != "validated" && $request->status == "validated") {
                $site->_creationDate = "NOW()";
            }
            $package = $site->packageId ? Model::factoryInstance("package")->findByPk($site->packageId) : null;
            $error = Model::factoryInstance("siteValidator")->validate($request, $site, $validation + array("package" => $package));
        } else {
            $site = new SiteRecord();
            // Fiche créée depuis l'administration ou la modération : langue par défaut de l'annuaire
            if (Lang::hasColumns()) {
                $site->language = Lang::current();
            }
            $request->webmasterEmail = $email;
            $error = Model::factoryInstance("siteValidator")->validate($request, null, $validation);
        }
        if ($error) {
            return array('error' => $error, 'site' => null, 'notFound' => false);
        }

        $fields = self::FIELDS;
        if (Config::get("countryFlagsEnabled")) {
            $fields[] = "countryCode";
        }
        if (Config::get("companyInfoEnabled")) {
            array_push($fields, "address", "zipCode", "city", "country", "phoneNumber", "faxNumber");
        }
        foreach ($options['extraFields'] as $field) {
            if (isset($request->$field)) {
                $fields[] = $field;
            }
        }

        // Fiche déjà publiée : texte visible avant la modification, pour dater le changement (plus bas)
        $wasPublished = $edit && $site->status == "validated";
        $publicFields = array_diff($fields, array("status", "problemExists", "priority", "visitsCount", "referrerTimes",
                                                  "webmasterEmail", "webmasterId", "webmasterName"));
        $before = array();
        foreach ($publicFields as $field) {
            $before[$field] = (string) $site->$field;
        }

        $site->fromArray($request->getArray($fields));
        // Champs numériques laissés vides (« aucun webmaster ») : ils arrivent comme une chaîne vide, qu'un serveur
        // MySQL en mode strict refuse dans une colonne entière (« Incorrect integer value »), et la fiche ne
        // s'enregistrait pas. Un serveur tolérant y rangeait 0 : c'est 0 partout désormais.
        foreach (array("webmasterId", "priority", "visitsCount", "referrerTimes", "problemExists") as $field) {
            if (in_array($field, $fields, true) && ($site->$field === "" || $site->$field === false || $site->$field === null)) {
                $site->$field = 0;
            }
        }
        // Fiche non revendiquée (SiteClaim) : seulement sans webmaster ; '0' ou '1', rien d'autre
        if (in_array('unclaimed', $fields, true)) {
            $site->unclaimed = (string) $site->unclaimed === '1' && (int) $site->webmasterId === 0 ? '1' : '0';
        }
        // Titre pour les moteurs : une seule ligne, 150 caractères au plus (la colonne n'en reçoit jamais davantage,
        // même si le formulaire est contourné : un serveur MySQL strict refuserait l'enregistrement)
        $site->seoTitle = mb_substr(trim(preg_replace('/\s+/u', ' ', (string) $site->seoTitle)), 0, 150, 'UTF-8');
        // Description en HTML : filtrée avant d'entrer en base, avec les règles du mode choisi
        $site->description = SiteHtmlModel::storable($site);
        SiteOpenings::apply($site, $request);
        SitePublicAddress::apply($site, $request);
        SiretLookup::applyToSite($site);
        // Fiche publiée dont le texte visible change ici (administration, modération) : date de mise à jour, reprise
        // par le plan du site (lastmod), les données structurées (dateModified) et la ligne « Dernière mise à jour ».
        // Avant la 1.4.0, seule une modification par le webmaster la changeait : une correction faite par
        // l'administrateur laissait au plan du site une date trop ancienne.
        if ($wasPublished && $site->status == "validated") {
            foreach ($before as $field => $value) {
                if ((string) $site->$field !== $value) {
                    $site->lastModifiedDate = date('Y-m-d H:i:s');
                    break;
                }
            }
        }
        $site->save();

        // Mots-clés : en modification, une liste vide retire les anciens
        $keywords = array_filter((array) $request->keywords);
        if ($keywords || $edit) {
            $limit = $options['keywordLimit'] !== null ? $options['keywordLimit']
                   : ($package ? $package->maxKeywordsCountPerSite : Config::get("maxKeywordsCountPerSite"));
            Model::factoryInstance("keywordsOfSite")->storeKeywords($site->siteId, $keywords, $limit);
        }

        // Catégories supplémentaires : l'option « aucune » (valeur vide) n'est plus enregistrée comme catégorie 0
        if ($options['additionalCategories']) {
            $categoryIds = array_unique(array_filter(array_map('intval', (array) $request->additionalCategoryIds)));
            $links = Model::factoryInstance("siteAdditionalCategory");
            $c = new Criteria();
            $c->add('siteId', $site->siteId);
            $had = $links->getCount($c) > 0;
            if ($categoryIds || $had) {
                $links->del($c);
                foreach ($categoryIds as $categoryId) {
                    $link = new SiteAdditionalCategoryRecord(array('siteId' => $site->siteId, 'categoryId' => $categoryId));
                    $link->save();
                }
                $sites->updateStats();
            }
        }

        // Photos envoyées avant l'enregistrement, rattachées par le numéro provisoire du formulaire
        if (!empty($request->tempId)) {
            $c = new Criteria();
            $c->add("tempId", $request->tempId);
            Model::factoryInstance("photo")->update(array("itemId" => $site->siteId, "_tempId" => "NULL"), $c);
            $site->updatePhotos();
        }

        Model::factoryInstance("extraField")->saveExtraFieldsValues($site, $request);
        // Note de qualité (étoiles des listes et du classement) : recalculée tout de suite, au lieu d'attendre la
        // prochaine visite de la fiche (photos, liens profonds, case « pas d'adresse ouverte au public »...)
        (new QualityScoreCalculator())->recalculateOne((int) $site->siteId);
        return array('error' => '', 'site' => $site, 'notFound' => false);
    }

    /**
     * Image propre à la fiche envoyée depuis le formulaire (JPEG et PNG convertis en WebP),
     * l'ancienne image supprimée. @return bool vrai si une image a été enregistrée
     */
    public static function storeImage($site, $fieldName = "siteImage")
    {
        $upload = new UploadedFile($fieldName);
        $upload->addFilter("extension", array("jpg", "jpeg", "png", "gif", "webp"));
        if (!$upload->wasUploaded()) {
            return false;
        }
        $dir = Config::get("SITES_THUMBS_PATH");
        $upload->setSavePath($dir);
        if (!$upload->save()) {
            return false;
        }
        $name = Image::convertToWebp($dir, $upload->getSavedFileName());
        if ($site->imageSrc && is_file($dir . basename($site->imageSrc))) {
            @unlink($dir . basename($site->imageSrc));
        }
        $site->imageSrc = $name;
        $site->save();
        return true;
    }
}
