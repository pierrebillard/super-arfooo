<?php
/**
 * Super Arfooo - fiches de l'annuaire
 *
 * Réécrit en novembre 2026.
 * SiteRecord::updateAscreen() : l'image ascreen.jpg proposée par le site est lue avec un délai et une taille
 * maximum (l'ancien code pouvait bloquer l'enregistrement d'une fiche, et tirait un nom de fichier avec un
 * nombre trop grand pour PHP 8, ce qui le faisait tomber en erreur à chaque image trouvée).
 */
class SiteModel extends Model
{
    protected $primaryKey = "siteId";
    protected $dbTable = "sites";
    protected $name = "site";

    /** Champs de la fiche qui portent une adresse web saisie par le webmaster et sortent dans un lien */
    const LINK_FIELDS = array('returnBond', 'rssFeedOfSite', 'socialLinkedIn', 'socialFacebook', 'socialInstagram',
                              'socialTwitter', 'reviewsUrl', 'legalUrl', 'privacyUrl',
                              'deepLink1Url', 'deepLink2Url', 'deepLink3Url');

    /** Vrai si $value est une adresse web complète en http ou https (seule forme acceptée à l'enregistrement) */
    public static function isWebUrl($value)
    {
        return (bool) preg_match('#^https?://[a-z0-9\-]+(\.[a-z0-9\-]+)*(:[0-9]+)?([/?\#][^\s"\'<>`\\\\]*)?$#i', (string) $value);
    }

    /**
     * Vrai si $value, placée dans un href, lancerait autre chose qu'une page web : « javascript: », « data: »,
     * « vbscript: »... Le navigateur ignore les espaces, tabulations et retours de ligne glissés dans le
     * protocole : ils sont retirés avant l'examen. Une adresse sans protocole n'est pas dangereuse.
     */
    public static function isUnsafeLink($value)
    {
        $bare = preg_replace('/[\x00-\x20\x7f]+/', '', (string) $value);
        return (bool) preg_match('#^[a-z][a-z0-9+.\-]*:#i', $bare) && !preg_match('#^https?://#i', $bare);
    }

    /** Ligne lue en base : tout lien au protocole dangereux est vidé avant d'atteindre un gabarit */
    private static function withSafeLinks($row)
    {
        if (is_array($row)) {
            foreach (array_merge(self::LINK_FIELDS, array('url')) as $field) {
                if (isset($row[$field]) && $row[$field] !== '' && self::isUnsafeLink($row[$field])) {
                    // L'adresse du site suit les protocoles réglés par l'annuairiste (ftp, par exemple)
                    if ($field === 'url' && preg_match('#^(?:' . Config::get("supportedUrlSchemes") . ')://#i', (string) $row[$field])) {
                        continue;
                    }
                    $row[$field] = '';
                }
            }
        }
        return $row;
    }

    protected function populateObject($data)
    {
        return parent::populateObject(self::withSafeLinks($data));
    }

    public function findAll(?Criteria $criteria = null, $fields = "*", $returnModelRecords = false)
    {
        $rows = parent::findAll($criteria, $fields, $returnModelRecords);
        return $returnModelRecords ? $rows : array_map(array(__CLASS__, 'withSafeLinks'), $rows);
    }

    /**
     * Fiches en enregistrements, avec isNew (nouveauté), isFeatured (à la une), image, offre payante
     * (packageName, packageImageSrc) et, en réécriture avancée, leurs catégories parentes
     */
    function selectWithNewFlag(Criteria $c, $fields = "*")
    {
        $noveltyPeriod = intval(Config::get("siteNoveltyPeriod"));
        // Langue de la fiche : ses liens vont directement à son adresse dans sa langue (1.7.0)
        if ($fields !== "*" && Lang::hasColumns()) {
            $fields .= ", sites.language";
        }
        $sites = $this->findAll($c, $fields . ", categoryId, packageId, ADDDATE(creationDate, $noveltyPeriod) > NOW() as isNew,"
            . " (featuredUntil IS NOT NULL AND featuredUntil > NOW()) as isFeatured", true);

        // Offre payante de chaque fiche : une seule requête pour toute la liste
        $offers = array();
        $offerIds = array_unique(array_filter(array_map(function ($record) {
            return $record->packageId;
        }, $sites)));
        if ($offerIds) {
            $offers = $this->package->getArray((new Criteria())->add("packageId", array_values($offerIds), "IN"), "name, imageSrc", null, true);
        }
        foreach ($sites as $record) {
            $offerId = (string) $record->packageId;
            $offer = isset($offers[$offerId]) ? $offers[$offerId] : array('imageSrc' => "", 'name' => "");
            $record->packageImageSrc = $offer['imageSrc'];
            $record->packageName = $offer['name'];
            $record->updateImageSrc();
        }
        Config::get("advancedUrlRewritingEnabled") && $this->attachParents($sites);
        return $sites;
    }

    /** Nouvelle sélection au hasard pour l'accueil, gardée dans les réglages avec sa date */
    function generateNewSelection()
    {
        // Listes par langue (Lang::listsByLanguage) : un tirage complet pour chaque langue, l'accueil de chaque
        // langue ne garde que les siennes
        $languages = Lang::listsByLanguage() ? Lang::active() : array(null);
        $siteIds = array();
        foreach ($languages as $lang) {
            $drawn = (new Criteria())->add("status", "validated")->add($this->getForbiddenRule())
                ->addOrder("RAND()")->setLimit(Config::get('selectionSitesCount'));
            if ($lang !== null) {
                $drawn->add(Lang::siteLanguageSql($lang, Config::get('DB_PREFIX') . 'sites.language'));
            }
            $siteIds = array_merge($siteIds, array_keys($this->getArray($drawn, "siteId")));
        }

        $this->setting->set('selectionSiteIds', implode(",", $siteIds));
        $this->setting->set('selectionGenerationDate', date('Y-m-d'));
        Cacher::getInstance()->clean("tag", array("site", "setting"));
        return $siteIds;
    }

    /** Condition SQL : la catégorie de la fiche n'est pas interdite */
    function getForbiddenRule()
    {
        $p = Config::get("DB_PREFIX");
        return "EXISTS(SELECT * FROM " . $p . "categories WHERE " . $p . "categories.categoryId=" . $p . "sites.categoryId AND forbidden='0')";
    }

    /** @return SiteRecord|false */
    function getSiteWithDetails($siteId)
    {
        $found = $this->selectWithNewFlag((new Criteria())->add("siteId", $siteId));
        return $found ? $found[0] : false;
    }

    /** Tri par défaut des listes (réglage sitesSortyBy : date, référents ou titre) */
    function addDefaultSortingOrder($c)
    {
        $order = Config::get("sitesSortyBy");
        if (!in_array($order, array("creationDate", "referrerTimes", "siteTitle"), true)) {
            $order = "creationDate";
        }
        // Date de validation : les plus récentes d'abord (avant, les plus anciennes passaient en tête des catégories,
        // des mots-clés et de la recherche) ; visiteurs envoyés : les plus nombreux d'abord ; titre : de A à Z
        $c->addOrder($order == "siteTitle" ? "siteTitle" : $order . " DESC");
        // À égalité, l'ordre doit rester le même d'une page à l'autre et d'un serveur à l'autre
        $c->addOrder($order == "siteTitle" ? "sites.siteId" : "sites.siteId DESC");
    }

    /** La colonne geocodedAt existe-t-elle (migration 030 appliquée) ? */
    private static function hasGeocodedAt()
    {
        static $has = null;
        if ($has === null) {
            $has = (bool) Database::getInstance()->sqlGetRow("SHOW COLUMNS FROM " . Config::get("DB_PREFIX") . "sites LIKE 'geocodedAt'");
        }
        return $has;
    }

    function addPageCriteria($c, $page, $resultsPerPage)
    {
        $c->setPagination($page, $resultsPerPage);
    }

    /**
     * Modifie des fiches. Adresse changée sans coordonnées fournies : coordonnées du plan effacées (elles
     * seront recherchées à nouveau). Priorité : ordre inverse tenu à jour. Statut ou catégorie : compteurs.
     */
    function update($data, Criteria $c)
    {
        $addressFields = array('address', 'zipCode', 'city', 'country', 'countryCode', 'geoCityId');
        if (array_intersect_key($data, array_flip($addressFields))
            && !array_key_exists('lat', $data) && !array_key_exists('lng', $data)) {
            $data['_lng'] = "NULL";
            $data['_lat'] = "NULL";
            if (self::hasGeocodedAt()) {
                $data['_geocodedAt'] = "NULL";
            }
        }
        $data = self::withReversePriority($data);
        // Statut ou catégorie : les compteurs des catégories concernées seront refaits (celles d'avant aussi)
        $counted = isset($data['status']) || isset($data['categoryId']);
        $before = $counted ? $this->categoryIdsOf($c) : array();
        parent::update($data, $c);

        // Page d'une fiche gardée en cache : vidée quand la modification vise une seule fiche
        $target = Config::get("siteDetailsCacheEnabled") ? $c->getCondition("siteId") : null;
        if ($target && !is_array($target['value'])) {
            Cacher::getInstance()->clean("tag", array("site" . $target['value']));
        }
        if ($counted) {
            $this->updateStats($before === null ? null
                : array_merge($before, isset($data['categoryId']) ? array($data['categoryId']) : array()));
        }
    }

    /** La priorité d'une fiche s'enregistre avec son opposé, qui sert au tri des listes */
    private static function withReversePriority(array $data)
    {
        return isset($data['priority']) ? array_merge($data, array('reversePriority' => -$data['priority'])) : $data;
    }

    /**
     * Supprime des fiches (critère sur siteId) avec leurs fichiers (logo publié ou en attente, capture),
     * mots-clés, avis, clics, champs supplémentaires et photos
     */
    function del(Criteria $c, $updateStats = true)
    {
        $condition = $c->getCondition("siteId");
        $before = $updateStats ? $this->categoryIdsOf($c) : array();

        foreach ($this->findAll($c, "siteId, logoSrc, pendingChanges") as $doomed) {
            SiteLogo::deleteFile($doomed['logoSrc']);
            $pending = !empty($doomed['pendingChanges']) ? json_decode($doomed['pendingChanges'], true) : null;
            if (is_array($pending) && !empty($pending['logo'])) {
                SiteLogo::deleteFile($pending['logo']);
            }
            foreach (array('.jpg', '-s.jpg', '.fail') as $ext) {
                $file = Config::get("SITES_THUMBS_PATH") . (int) $doomed['siteId'] . $ext;
                if (is_file($file)) {
                    @unlink($file);
                }
            }
        }

        parent::del($c);

        if ($condition) {
            $bySite = new Criteria();
            $bySite->addCondition($condition);
            Model::factoryInstance("keywordsOfSite")->del($bySite);
            Model::factoryInstance("comment")->del($bySite, false);
            Model::factoryInstance("hit")->del($bySite);

            $condition['key'] = "itemId";
            $byItem = new Criteria();
            $byItem->addCondition($condition);
            Model::factoryInstance("extraFieldValue")->del($byItem);
            foreach (Model::factoryInstance("photo")->findAll($byItem, "*", true) as $photo) {
                $photo->del(false);
            }
        }

        if ($updateStats) {
            $this->updateStats($before);
        }
    }

    function insert($data)
    {
        parent::insert(self::withReversePriority($data));
        $this->updateStats(isset($data['categoryId']) ? array($data['categoryId']) : null);
    }

    /**
     * Offres VIP et Pro : la mise en avant « À la une » démarre à la première validation d'une fiche payée,
     * pour la durée prévue par l'offre
     */
    function startFeaturedPeriod($siteIds)
    {
        $ids = array_filter(array_map('intval', (array) $siteIds));
        if (!$ids) {
            return;
        }
        $p = Config::get("DB_PREFIX");
        $this->db->sqlQuery("UPDATE {$p}sites s JOIN {$p}packages p ON p.packageId = s.packageId"
            . " SET s.featuredUntil = DATE_ADD(NOW(), INTERVAL p.featuredDays DAY)"
            . " WHERE s.siteId IN (" . implode(',', $ids) . ") AND s.status = 'validated'"
            . " AND s.siteType = 'premium' AND s.paymentStatus = 'paid'"
            . " AND s.featuredUntil IS NULL AND p.featuredDays > 0");
    }

    /**
     * Compteurs des catégories recalculés et caches vidés.
     * $categoryIds : seules ces catégories et leurs parentes sont recomptées (tableau vide : aucune, les caches
     * sont vidés quand même) ; null : toutes. Recompter toutes les catégories à chaque fiche inscrite ou validée
     * prenait de plus en plus longtemps à mesure que l'annuaire grossissait.
     */
    function updateStats($categoryIds = null)
    {
        if ($categoryIds === null) {
            $this->category->updateValidatedSitesCount();
        } else {
            $ids = $this->withParentCategories($categoryIds);
            if ($ids) {
                $this->category->updateValidatedSitesCount($ids);
            }
        }
        Cacher::getInstance()->clean("tag", array("site", "category", "keyword"));
    }

    /** Compteurs refaits pour les catégories (principale et supplémentaires) de ces fiches */
    function updateStatsForSites($siteIds)
    {
        $ids = array_values(array_filter(array_map('intval', (array) $siteIds)));
        $c = new Criteria();
        $c->add("siteId", $ids ?: array(0), "IN");
        $this->updateStats($this->categoryIdsOf($c));
    }

    /** Les catégories données et toutes leurs parentes */
    private function withParentCategories($categoryIds)
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $categoryIds))));
        if (!$ids) {
            return array();
        }
        $p = Config::get("DB_PREFIX");
        foreach ((array) $this->db->sqlGetAll("SELECT DISTINCT parentId FROM {$p}categoryparents WHERE childId IN (" . implode(',', $ids) . ")") as $row) {
            $ids[] = (int) $row['parentId'];
        }
        return array_values(array_unique(array_filter($ids)));
    }

    /**
     * Catégories (principale et supplémentaires) des fiches répondant à $c. Null au-delà de 500 fiches : un
     * recomptage complet vaut alors mieux que le détail.
     */
    private function categoryIdsOf(Criteria $c)
    {
        $rows = parent::findAll($c, "siteId, categoryId");
        if (count($rows) > 500) {
            return null;
        }
        $ids = array();
        $siteIds = array();
        foreach ($rows as $row) {
            $ids[] = (int) $row['categoryId'];
            $siteIds[] = (int) $row['siteId'];
        }
        if ($siteIds) {
            $p = Config::get("DB_PREFIX");
            foreach ((array) $this->db->sqlGetAll("SELECT DISTINCT categoryId FROM {$p}siteadditionalcategories WHERE siteId IN (" . implode(',', $siteIds) . ")") as $row) {
                $ids[] = (int) $row['categoryId'];
            }
        }
        return array_values(array_unique($ids));
    }

    /** Petites images des photos de la fiche, pour le formulaire */
    function attachPhotos(&$item)
    {
        $rows = $item->photosCount ? $this->photo->getItemPhotos($item->siteId) : array();
        $item->photos = array_values(array_map(function ($photo) {
            return array(
                "thumbSrc" => AppRouter::getResourceUrl("/uploads/images_thumbs/" . UploadedFile::fileNameToPath($photo['src']) . "s" . $photo['src']),
                "photoId"  => $photo['photoId'],
                "name"     => "",
            );
        }, (array) $rows));
    }

    function attachKeywordIds(&$item)
    {
        $item->keywordIds = $item->getKeywordIds();
    }

    /** Valeurs des champs supplémentaires sous les noms du formulaire (extraField[3], extraField[5][]...) */
    function fillExtraFields(&$item)
    {
        $values = array();
        foreach ($this->extraField->getItemExtraFields($item) as $fieldId => $field) {
            $name = 'extraField[' . $fieldId . ']' . ($field['type'] == 'checkbox' ? '[]' : '');
            if (in_array($field['type'], array('url', 'file'), true)) {
                foreach ((array) $field['value'] as $key => $value) {
                    $values[$name . '[' . $key . ']'] = $value;
                }
            } else {
                $values[$name] = $field['value'];
            }
        }
        $item->fromArray($values);
    }

    function attachExtraFields(&$item)
    {
        $item->extraFields = $item->haveExtraFields ? $this->extraField->getItemExtraFields($item) : array();
    }

    /** Ajoute à chaque fiche (ou à une seule) ses catégories parentes (categoryParents) */
    function attachParents(&$object)
    {
        if (empty($object)) {
            return;
        }
        // Une fiche seule est traitée comme une liste d'une fiche
        if ($object instanceof ModelRecord) {
            $alone = array($object);
            $this->attachParents($alone);
            return;
        }
        $missing = array();
        foreach ($object as $entry) {
            empty($entry['categoryParents']) && $missing[] = $entry['categoryId'];
        }
        $parents = $missing ? $this->category->getParents($missing) : array();
        foreach ($parents ? array_keys($object) : array() as $key) {
            $categoryId = $object[$key]['categoryId'];
            if (!empty($parents[$categoryId])) {
                $object[$key]['categoryParents'] = $parents[$categoryId];
            }
        }
    }
}

class SiteRecord extends ModelRecord
{
    /** Image montrée dans les listes ; $galleryAllowed : la première photo de la galerie peut la remplacer */
    function updateImageSrc($galleryAllowed = true)
    {
        $this->imageSrc = $this->getThumbnailSrc($galleryAllowed);
    }

    function getKeywordIds()
    {
        return $this->getKeywords(true);
    }

    /**
     * Fiches de la même catégorie au hasard (et partageant un mot-clé si le réglage le demande)
     */
    function getSimilarSites()
    {
        $c = (new Criteria())->add("categoryId", $this->categoryId)->add("siteId", $this->siteId, "!=")->add("status", "validated")
            ->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));

        if (Config::get("similarSiteKeywordMatch")) {
            if (empty($this->keywords)) {
                return array();
            }
            $ids = implode(",", array_map('intval', array_keys($this->keywords)));
            $p = Config::get("DB_PREFIX");
            $c->add("EXISTS(SELECT * FROM " . $p . "keywordsofsites
                     WHERE " . $p . "keywordsofsites.siteId=" . $p . "sites.siteId AND keywordId IN ($ids))");
        }

        $c->addOrder("RAND()");
        $c->setLimit(Config::get("randomSitesInDetailsCount"));
        $model = Model::factoryInstance("site");
        $sites = $model->findAll($c, "siteId, siteTitle, description, categoryId");
        if (Config::get("advancedUrlRewritingEnabled")) {
            $model->attachParents($sites);
        }
        return $sites;
    }

    /** Mots-clés de la fiche (numéros seulement si $onlyIds) */
    function getKeywords($onlyIds = false)
    {
        if (!$this->haveKeywords) {
            return array();
        }
        $c = new Criteria();
        $c->add("siteId", $this->siteId);
        if ($onlyIds) {
            $fields = "keywordId";
        } else {
            $fields = "keywords.keywordId, keyword";
            $c->addInnerJoin("keywords", "keywords.keywordId", "keywordsofsites.keywordId");
        }
        $values = array();
        foreach (Model::factoryInstance("keywordsOfSite")->findAll($c, $fields) as $row) {
            $values[] = $onlyIds ? $row['keywordId'] : $row;
        }
        return $values;
    }

    /** Adresse du service de miniatures pour ce site ([url] remplacé, sinon ajoutée à la fin) */
    private function getThumbGeneratorSiteUrl()
    {
        $service = (string) Config::get("thumbsGeneratorUrl");
        return stripos($service, "[url]") !== false ? str_ireplace("[url]", $this->url, $service) : $service . $this->url;
    }

    /**
     * Capture du site dans uploads/images_thumbs/<siteId>.jpg : par le service de miniatures s'il est réglé,
     * sinon par Chrome sur le serveur (nouvel essai au plus tôt 24 h après un échec)
     */
    function downloadAndCacheThumb($forced = false)
    {
        $dir = Config::get("SITES_THUMBS_PATH");
        $imageFileName = $dir . (int) $this->siteId . ".jpg";
        if (file_exists($imageFileName) && !$forced) {
            return;
        }

        if (!Config::get("thumbsGeneratorUrl")) {
            $failMarker = $dir . (int) $this->siteId . ".fail";
            if (!$forced && file_exists($failMarker) && filemtime($failMarker) > time() - 86400) {
                throw new Exception("Screenshot failed recently");
            }
            if (!SiteScreenshot::isAvailable()) {
                throw new Exception("No screenshot browser available");
            }
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            // Une seule capture à la fois sur le serveur : les autres demandes reçoivent l'image par défaut
            // et réessaieront (un navigateur par visiteur mettrait le serveur à genoux)
            $lock = @fopen($dir . "capture.lock", "c");
            if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
                $lock && fclose($lock);
                throw new Exception("Screenshot busy");
            }
            try {
                $captured = SiteScreenshot::capture($this->url, $imageFileName);
            } finally {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
            if ($captured) {
                @unlink($failMarker);
                SiteScreenshot::makeSmall($imageFileName);
                return;
            }
            @touch($failMarker);
            throw new Exception("Screenshot failed");
        }

        $httpClient = new HttpClient();
        $image = $httpClient->getSiteContent($this->getThumbGeneratorSiteUrl(), false, true, true);
        if ($image) {
            if (function_exists('imagecreatefromstring') && @imagecreatefromstring($image) === false) {
                throw new Exception("Downloaded thumb is not an image");
            }
            file_put_contents($imageFileName, $image);
            SiteScreenshot::makeSmall($imageFileName);
        }
    }

    /** Supprime l'image propre à la fiche (imageSrc) */
    function deleteImage()
    {
        if (!empty($this->imageSrc)) {
            $file = Config::get("SITES_THUMBS_PATH") . basename($this->imageSrc);
            if (is_file($file)) {
                unlink($file);
            }
            $this->imageSrc = "";
        }
    }

    /**
     * Image ascreen.jpg proposée par le site (250 x 200 au plus) : lue en 5 secondes et 512 Ko au plus,
     * adresse http(s) vers un serveur public seulement, puis enregistrée comme image de la fiche
     */
    function updateAscreen()
    {
        $url = rtrim((string) $this->url, "/") . "/ascreen.jpg";
        $host = (string) parse_url($url, PHP_URL_HOST);
        if (!preg_match('#^https?://#i', $url) || $host === '' || !self::isPublicHost($host)) {
            return;
        }
        $data = self::fetchSmall($url, 524288);
        $im = $data !== '' ? @imagecreatefromstring($data) : false;
        if (!$im || imagesx($im) > 250 || imagesy($im) > 200) {
            return;
        }
        $dir = Config::get("SITES_THUMBS_PATH");
        do {
            $name = bin2hex(random_bytes(8)) . ".jpg";
        } while (file_exists($dir . $name));
        imagejpeg($im, $dir . $name, 90);
        $this->deleteImage();
        $this->imageSrc = $name;
        $this->ascreen = 1;
    }

    /** Le nom d'hôte désigne-t-il seulement des adresses publiques (pas le réseau interne du serveur) ? */
    private static function isPublicHost($host)
    {
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? array($host) : (array) @gethostbynamel($host);
        if (!$ips) {
            return false;
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }
        return true;
    }

    /** Contenu d'une adresse, $max octets au plus, 5 secondes au plus ; '' en cas d'échec */
    private static function fetchSmall($url, $max)
    {
        if (!function_exists('curl_init')) {
            return '';
        }
        $buffer = '';
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_WRITEFUNCTION => function ($ch, $chunk) use (&$buffer, $max) {
                $buffer .= $chunk;
                return strlen($buffer) > $max ? 0 : strlen($chunk);
            },
        ));
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        return ($code === 200 && strlen($buffer) <= $max) ? $buffer : '';
    }

    function getDefaultImageSrc()
    {
        // Illustration neutre (l'ancienne image affichait le texte « image by default »).
        // Un thème enfant peut fournir la sienne : images/default-site.svg dans son dossier.
        $file = "images/default-site.svg";
        return AppRouter::getResourceUrl("/templates/" . AppRouter::assetTheme($file) . "/" . $file);
    }

    /**
     * Image de la fiche, dans cet ordre : logo de l'entreprise ; première photo de la galerie (si le réglage
     * le demande, ou fiche sans adresse) ; image propre ; capture en cache ou à faire ; service de
     * miniatures ; illustration par défaut
     */
    function getThumbnailSrc($canBeOverwrittenByGalleryImage = true)
    {
        if (!empty($this->logoSrc)) {
            return SiteLogo::url($this->logoSrc);
        }
        if ($canBeOverwrittenByGalleryImage
            && (empty($this->url) || (Config::get("firstGalleryImageForThumbEnabled") && $this->firstGalleryImageSrc))) {
            return $this->firstGalleryImageSrc
                ? AppRouter::getResourceUrl("/uploads/images_thumbs/" . UploadedFile::fileNameToPath($this->firstGalleryImageSrc) . 's' . $this->firstGalleryImageSrc)
                : $this->getDefaultImageSrc();
        }
        if ($this->imageSrc) {
            return AppRouter::getResourceUrl("/uploads/images_thumbs/" . $this->imageSrc);
        }
        if (empty($this->url)) {
            return $this->getDefaultImageSrc();
        }
        if (Config::get('cacheSiteImagesEnabled') == 1) {
            $fileName = $this->siteId . '.jpg';
            return file_exists(Config::get("SITES_THUMBS_PATH") . $fileName)
                ? AppRouter::getResourceUrl("/uploads/images_thumbs/" . $fileName)
                : AppRouter::getRewrittedUrl("/site/getThumb/" . $this->siteId);
        }
        return Config::get("thumbsGeneratorUrl") ? $this->getThumbGeneratorSiteUrl() : $this->getDefaultImageSrc();
    }

    /** Nombre de photos et première photo de la galerie, reportés sur la fiche */
    function updatePhotos()
    {
        $c = new Criteria();
        $c->add("itemId", $this->siteId);
        $photos = Model::factoryInstance("photo");
        $count = $photos->getCount($c);
        $first = "";
        if ($count) {
            $c->addOrder("photoId");
            $c->setLimit(1);
            $first = $photos->get("src", $c);
        }
        Model::factoryInstance("site")->updateByPk(array("firstGalleryImageSrc" => $first, "photosCount" => $count), $this->siteId);
    }

    /** Position du plan OpenStreetMap de la fiche (voir components/SiteMap.php), ou null */
    function getMapPoint()
    {
        return SiteMap::locate($this);
    }
}
