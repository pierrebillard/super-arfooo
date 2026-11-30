<?php
/**
 * Super Arfooo - contrôle d'une fiche proposée ou modifiée : champs obligatoires, adresse du site, domaines
 * bannis ou refusés, doublons, longueur de la description, liens profonds, lien retour, catégorie,
 * adresse e-mail et adresse IP bannies, champs supplémentaires
 *
 * Réécrit en novembre 2026. Les messages (clés de traduction) ne changent pas.
 */
class SiteValidatorModel extends SiteModel
{
    /**
     * Paliers des liens profonds : longueur minimale de la description
     * (texte sans balises) => nombre de liens profonds autorisés.
     */
    const DEEP_LINK_TIERS = array(2000 => 3, 1600 => 2, 1300 => 1);
    const DEEP_LINK_MAX = 3;
    const DEEP_LINK_ANCHOR_MAX = 80;

    /**
     * Nombre de liens profonds autorisés pour une description donnée.
     */
    public static function allowedDeepLinks($description)
    {
        $length = utf8_strlen(trim(strip_tags((string) $description)));
        foreach (self::DEEP_LINK_TIERS as $minLength => $count) {
            if ($length >= $minLength) {
                return $count;
            }
        }
        return 0;
    }

    /**
     * Retire le "www." pour comparer deux noms de domaine.
     */
    private static function bareHost($url)
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        return preg_replace('#^www\.#', '', $host);
    }

    /**
     * Vérifie les liens profonds : nombre autorisé selon la longueur
     * de la description, adresse valide, même domaine que le site,
     * page interne (pas la page d'accueil), texte du lien renseigné.
     * Retourne un message d'erreur, ou '' si tout est correct.
     */
    public function validateDeepLinks($newSite, $isAdmin = false)
    {
        $siteUrl = isset($newSite->url) ? trim((string) $newSite->url) : '';
        $allowed = self::allowedDeepLinks(isset($newSite->description) ? $newSite->description : '');
        $used = 0;

        for ($i = 1; $i <= self::DEEP_LINK_MAX; $i++) {
            $urlField = 'deepLink' . $i . 'Url';
            $anchorField = 'deepLink' . $i . 'Anchor';
            $linkUrl = isset($newSite->$urlField) ? trim((string) $newSite->$urlField) : '';
            $anchor = isset($newSite->$anchorField) ? trim((string) $newSite->$anchorField) : '';

            if ($linkUrl === '') {
                if ($anchor !== '') {
                    return _t('deepLink_error_url_missing');
                }
                continue;
            }
            $used++;

            if (!preg_match('#^https?://[a-z0-9\-]+(\.[a-z0-9\-]+)+(:[0-9]+)?(/.*)?$#i', $linkUrl)) {
                return _t('deepLink_error_invalid_url') . ' ' . $linkUrl;
            }
            if ($siteUrl === '' || self::bareHost($linkUrl) !== self::bareHost($siteUrl)) {
                return _t('deepLink_error_other_domain');
            }
            $path = (string) parse_url($linkUrl, PHP_URL_PATH);
            $query = (string) parse_url($linkUrl, PHP_URL_QUERY);
            if (trim($path, '/') === '' && $query === '') {
                return _t('deepLink_error_homepage');
            }
            if ($anchor === '') {
                return _t('deepLink_error_anchor_missing');
            }
            if (utf8_strlen($anchor) > self::DEEP_LINK_ANCHOR_MAX) {
                return _t('deepLink_error_anchor_too_long') . ' ' . self::DEEP_LINK_ANCHOR_MAX . ' ' . _t('characters length.');
            }
        }

        if (!$isAdmin && $used > $allowed) {
            return sprintf(_t('deepLink_error_too_many'), $allowed, $used);
        }

        return '';
    }

    /**
     * Une fiche refusée définitivement (statut banned) existe-t-elle déjà pour ce domaine ?
     * $hostname : « https://exemple.fr » (AppRouter::getHostNameFromUrl) ou « exemple.fr ».
     * Le domaine est reconnu en http comme en https, avec ou sans www.
     * (L'ancien code cherchait la fiche numéro $exceptSiteId, 0 : il ne trouvait jamais rien.)
     */
    public function getIfHostIsBanned($hostname, $exceptSiteId = 0)
    {
        $host = parse_url((string) $hostname, PHP_URL_HOST);
        if (!$host) {
            $host = preg_replace('#^[a-z]+://#i', '', (string) $hostname);
        }
        $host = strtolower(preg_replace('#^www\.#i', '', trim((string) $host, " /")));
        if ($host === '' || !preg_match('/^[a-z0-9.\-]+$/', $host)) {
            return false;
        }

        $c = new Criteria();
        $c->add("status", "banned");
        if ($exceptSiteId) {
            $c->add("siteId", (int) $exceptSiteId, "!=");
        }
        // Adresse qui commence par http(s)://, www. facultatif, puis le domaine suivi de / : ? # ou de la fin
        $c->addRaw("`url` REGEXP ?", array('^https?://(www\\.)?' . preg_quote($host) . '([/:?#]|$)'));
        return $this->find($c) ? true : false;
    }

    public function getCountOfSiteSubpages($url)
    {
        $sameHost = (new Criteria())->addRaw("LOCATE( ?, `url` ) = 1 ", array((string) AppRouter::getHostNameFromUrl($url)));
        return $this->getCount($sameHost);
    }

    public function getCountOfSiteCopiesInDifferentCategories($url)
    {
        return $this->getCount((new Criteria())->add("url", $url));
    }

    public function whetherSiteIsRegisteredInCategory($url, $categoryId)
    {
        $hostname = (string) AppRouter::getHostNameFromUrl($url);

        $c = new Criteria();
        $c->add("categoryId", $categoryId);
        $c->addRaw("LOCATE( ?, `url` ) = 1 ", array($hostname));

        return ($this->getCount($c) > 0);
    }

    /**
     * Message d'erreur (clé de traduction), ou '' si la fiche est acceptée.
     * $validationOptions : admin (l'administrateur passe outre la plupart des règles), package (offre),
     * forceCategoryDuplicate, forcePossibleTender.
     */
    function validate($newSite, $oldSite = null, $validationOptions = array())
    {
        $categoryId = intval($newSite->categoryId);
        $url = !empty($newSite->url) ? (string) $newSite->url : "";
        $isAdmin = !empty($validationOptions['admin']);
        $package = !empty($validationOptions['package']) ? $validationOptions['package'] : null;

        if (empty($newSite->siteTitle) || !isset($newSite->description)) {
            return 'Please, fill in the fields title and Description.';
        }
        if (empty($categoryId)) {
            return 'Please, select a category from the dropdown list.';
        }
        if (Config::get("urlMandatory") && $url === "") {
            return 'Please fill URL field';
        }

        if ($url !== "") {
            $error = $this->validateUrl($url, $categoryId, $oldSite, $isAdmin, $validationOptions);
            if ($error !== '') {
                return $error;
            }
        }

        if (!$isAdmin) {
            $error = $this->validateDescription((string) $newSite->description, $package);
            if ($error !== '') {
                return $error;
            }
        }

        $deepLinkError = $this->validateDeepLinks($newSite, $isAdmin);
        if ($deepLinkError) {
            return $deepLinkError;
        }
        // Les autres liens de la fiche sortent dans un href : adresse web en http ou https seulement,
        // pour tout le monde (un lien « javascript: » s'exécuterait dans la session de qui clique)
        foreach (self::LINK_FIELDS as $field) {
            $link = isset($newSite->$field) ? trim((string) $newSite->$field) : '';
            if ($link !== '' && $link !== 'http://' && $link !== 'https://' && !self::isWebUrl($link)) {
                return _t('link_error_not_web');
            }
        }
        if (!$isAdmin && Config::get('backLinkMandatory') && (!$package || $package['backLinkMandatory']) && empty($newSite->returnBond)) {
            return 'Backlink is mandatory.';
        }
        if (!$isAdmin && Config::get('countryFlagsEnabled') && empty($newSite->countryCode)) {
            return 'Country is mandatory.';
        }
        // Sites acceptés selon leur pays (components/CountryCheck.php) : pays du site obligatoire, parmi les pays cochés
        if (!$isAdmin && CountryCheck::enabled()) {
            $error = $this->validateCountry(isset($newSite->geoCountryId) ? (int) $newSite->geoCountryId : 0);
            if ($error !== '') {
                return $error;
            }
        }

        $category = $this->category->findByPk($categoryId);
        if (!$category || (!$isAdmin && $category->possibleTender != 1 && empty($validationOptions['forcePossibleTender']))) {
            return 'Sites cannot be offered for this category.';
        }
        if (!$isAdmin && $this->bannedEmail->isBanned($newSite->webmasterEmail)) {
            return 'This email is banned.';
        }
        if ($this->bannedIp->isBanned(Request::getInstance()->getIp())) {
            return 'Your IP is banned.';
        }

        $errorMessage = $this->extraField->validate($newSite);
        return $errorMessage ? $errorMessage : '';
    }

    /** Pays du site : choisi, et parmi les pays couverts ; sinon le message, avec la liste des pays acceptés */
    private function validateCountry($countryId)
    {
        if ($countryId <= 0) {
            return _t('country_error_required');
        }
        $names = array();
        foreach (Model::factoryInstance('geoCountry')->getActiveCountriesLocalized(Config::get('language')) as $country) {
            if ((int) $country->countryId === $countryId) {
                return '';
            }
            $names[] = $country->name;
        }
        return sprintf(_t('country_error_not_accepted'), implode(', ', $names));
    }

    /** Adresse du site : doublon dans la catégorie, protocole, forme, domaine banni ou refusé, nombre de copies */
    private function validateUrl($url, $categoryId, $oldSite, $isAdmin, $validationOptions)
    {
        if ((!$oldSite || $oldSite->categoryId != $categoryId)
            && !$isAdmin && empty($validationOptions['forceCategoryDuplicate'])
            && $this->whetherSiteIsRegisteredInCategory($url, $categoryId)) {
            return 'The site is already registered in this category.';
        }
        $schemes = '(?:' . Config::get("supportedUrlSchemes") . ')';
        if (!preg_match('#^' . $schemes . '://#i', $url)) {
            return 'We do not support this url protocol';
        }
        if (!preg_match('#^' . $schemes . '://[a-z0-9\-]+(\.[a-z0-9\-]+)*(:[0-9]+)?(/.*)?$#i', $url)) {
            return 'Url is invalid';
        }
        // Domaine d'une fiche refusée définitivement : la fiche elle-même n'est pas comptée, l'administrateur garde la main
        if (!$isAdmin && $this->getIfHostIsBanned(AppRouter::getHostNameFromUrl($url), $oldSite ? (int) $oldSite->siteId : 0)) {
            return 'This site is not allowed to be offered.';
        }
        if ($this->bannedSite->isBanned($url)) {
            return 'This site is not allowed to be offered.';
        }
        if (!$oldSite && !$isAdmin) {
            if ((int) $this->getCountOfSiteCopiesInDifferentCategories($url) >= (int) Config::get('maxCategoriesCountPerSite')) {
                return 'This site is not allowed to be offered more times.';
            }
            if ((int) $this->getCountOfSiteSubpages($url) >= (int) Config::get('maxSubpagesCountPerSite')) {
                return 'No more subpages of this site can be submitted.';
            }
        }
        if (Config::get('inscriptionCheckHttpResponseCode') == 1) {
            $httpClient = new HttpClient();
            if ($httpClient->checkResponseCodeOfSite($url) != 200) {
                return 'This site\' HTTP response code is not 200. The site is not accepted.';
            }
        }
        return '';
    }

    /** Description : longueur minimale et maximale (offre ou réglage), nombre de mots minimal */
    private function validateDescription($description, $package)
    {
        $text = strip_tags($description);
        $length = utf8_strlen($text);
        $min = $package ? $package['siteDescriptionMinLength'] : Config::get("minSiteDescriptionLength");
        if ($min && $length < $min) {
            return _t('Description of site must have minimum') . ' ' . $min . ' ' . _t('characters length.');
        }
        $max = $package ? $package['siteDescriptionMaxLength'] : Config::get('siteDescriptionMaxLength');
        if ($max && $length > $max) {
            return _t('Description of site must have maximum') . ' ' . $max . ' ' . _t('characters length.');
        }
        $minWords = (int) Config::get('minDescriptionWordCount');
        if ($minWords > 0 && preg_match_all('/\S+/', $text) < $minWords) {
            return _t('Description must have at least') . ' ' . $minWords . ' ' . _t('words to meet SEO/E-E-A-T quality standards.');
        }
        return '';
    }
}
