<?php
/**
 * Super Arfooo - accueil de l'annuaire et note des pages d'origine
 *
 * Réécrit en novembre 2026.
 * Texte de présentation absent de la base : accueil sans texte au lieu d'une erreur.
 */

class MainController extends AppController
{
    function indexAction()
    {
        Display::set("adPage", "index");
        $this->set("metaDescription", Config::get("siteDescription"));

        // Texte de présentation dans la langue du visiteur ({year} devient l'année)
        $key = Config::get('language') === 'en' ? 'directoryDescEn' : 'directoryDescription';
        $cache = Cacher::getInstance();
        $message = $cache->load($key);
        if (!is_array($message)) {
            $row = $this->customMessage->findByPk($key);
            if (empty($row)) {
                $row = $this->customMessage->findByPk("directoryDescription");
            }
            $message = $row ? $row->toArray() : array('title' => '', 'description' => '');
            $cache->save($message, $key, true, array("custommessage"));
        }
        foreach (array('title', 'description') as $k) {
            $message[$k] = str_replace('{year}', date('Y'), isset($message[$k]) ? $message[$k] : '');
        }
        $this->set("directoryDescription", $message);

        // Échelle de l'accueil : longueur de description et nombre de liens profonds
        $all = Config::getAll();
        $min = !empty($all['minSiteDescriptionLength']) ? intval($all['minSiteDescriptionLength']) : 0;
        $max = !empty($all['siteDescriptionMaxLength']) ? intval($all['siteDescriptionMaxLength']) : 0;
        $tiers = SiteValidatorModel::DEEP_LINK_TIERS;
        ksort($tiers);
        $ladder = $min > 0 ? array(array('chars' => $this->formatCount($min), 'links' => 0)) : array();
        foreach ($tiers as $chars => $links) {
            $ladder[] = array('chars' => $this->formatCount($chars), 'links' => $links);
        }
        $this->set("homeLadder", $ladder);
        $this->set("homeLadderNote", ($min > 0 && $max > 0)
            ? sprintf(_t('homeLadder_note'), $this->formatCount($min), $this->formatCount($max)) : '');

        // Nombre réglé dans Réglages généraux (homeLatestCount, 1.4.4), 6 par défaut
        $latestCount = (int) Config::get('homeLatestCount');
        $this->set("latestSites", $this->siteList->getLatestValidatedForHome($latestCount >= 1 ? min($latestCount, 30) : 6));
        // Bloc « Nos partenaires » en bas de l'accueil, selon Annuaire > Partenaires (réglage partnersDisplay)
        $this->set("homePartners", PartnerModel::onHome() ? PartnerModel::forDisplay($this->partner->getVisible()) : array());
        // Offres VIP et Pro : bloc « À la une », seulement quand une mise en avant est en cours
        $this->set("featuredSites", $this->siteList->getFeaturedForHome(6));
        // Carte de France cliquable (réglage franceMapOnHome), quand la navigation par localité est active
        $showMap = Config::get("geoEnabled") && Config::get("franceMapOnHome");
        $this->set("franceMap", $showMap ? FranceMap::regions() : null);
        $this->set("homeJsonLd", self::homeJsonLd());
    }

    /**
     * Données structurées de l'accueil : le site (WebSite, avec le nom court de l'annuaire, celui que Google affiche
     * au-dessus du résultat, et le titre long en nom secondaire) et son éditeur (Organization : logo et profils
     * officiels du réglage directoryProfiles, sameAs). Les IA s'en servent pour savoir qui parle.
     */
    public static function homeJsonLd()
    {
        $root = (string) Config::get('siteRootUrl');
        $brand = Appearance::brandName();
        $title = trim(html_entity_decode((string) Config::get('siteTitle'), ENT_QUOTES, 'UTF-8'));
        $site = array('@type' => 'WebSite', '@id' => $root . '#site', 'name' => $brand, 'url' => $root,
                      'inLanguage' => Config::get('language') === 'en' ? 'en' : 'fr', 'publisher' => array('@id' => $root . '#organisation'));
        if ($title !== '' && $title !== $brand) {
            $site['alternateName'] = $title;
        }
        $description = trim(html_entity_decode((string) Config::get('siteDescription'), ENT_QUOTES, 'UTF-8'));
        if ($description !== '') {
            $site['description'] = $description;
        }
        $org = array('@type' => 'Organization', '@id' => $root . '#organisation', 'name' => $brand, 'url' => $root);
        $origin = preg_replace('#^(https?://[^/]+).*$#i', '$1', $root);
        // Logo d'Apparence : un nom de fichier de uploads/appearance/ (même contrôle que AppTemplateLiteView)
        $logo = (string) (Appearance::settings()['appearanceLogo'] ?? '');
        if (preg_match('#^[a-z0-9_-]+\.(png|jpe?g|webp|gif)$#i', $logo)) {
            $org['logo'] = $origin . AppRouter::getResourceUrl('/uploads/appearance/' . $logo);
        }
        $profiles = array();
        foreach (preg_split('/[\r\n]+/', (string) Config::get('directoryProfiles')) as $line) {
            $line = trim($line);
            if ($line !== '' && preg_match('#^https?://[^\s"<>]+$#i', $line)) {
                $profiles[] = $line;
            }
        }
        if ($profiles) {
            $org['sameAs'] = $profiles;
        }
        return json_encode(array('@context' => 'https://schema.org', '@graph' => array($site, $org)),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    }

    /** 6000 donne « 6 000 » en français, « 6,000 » en anglais */
    private function formatCount($n)
    {
        return Config::get('language') === 'en' ? number_format($n, 0, '.', ',') : number_format($n, 0, ',', "\u{202F}");
    }

    /** Note la page d'origine du visiteur quand elle est sur un autre site (référents, nuage de tags) */
    function saveReferrerAction()
    {
        $this->autoRender = false;
        $referer = Request::getInstance()->getRefererUrl();
        if (!$referer) {
            return;
        }
        $from = AppRouter::getHostNameFromUrl($referer);
        if ($from && $from != AppRouter::getHostNameFromUrl(Config::get('siteRootUrl'))) {
            $this->otherReferrerSite->saveReferrer($referer);
            $this->searchTag->handleSearchEngineReferrer($referer);
        }
    }
}
