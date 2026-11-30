<?php
/**
 * Super Arfooo - plan OpenStreetMap de la fiche (remplace la carte Google Maps d'Arfooo, novembre 2026)
 *
 * Sans clé ni facturation. Le plan n'est chargé depuis openstreetmap.org que si le visiteur clique sur
 * « Afficher le plan » (aucune donnée envoyée à OpenStreetMap avant ce clic).
 *
 * Coordonnées de la fiche :
 *  - lat / lng de la fiche quand elles sont connues (position précise) ;
 *  - sinon, recherche de l'adresse auprès de Nominatim (service de recherche d'OpenStreetMap) une seule
 *    fois par fiche et au plus une fois tous les 30 jours, APRÈS l'envoi de la page au visiteur, et jamais
 *    plus d'une demande par seconde pour tout l'annuaire (règle d'usage de Nominatim) ;
 *  - en attendant, ou si l'adresse est introuvable : coordonnées de la ville de la fiche (position approchée).
 */
class SiteMap
{
    const NOMINATIM_URL = 'https://nominatim.openstreetmap.org/search';
    const RETRY_DAYS = 30;
    const MIN_INTERVAL = 1.1;

    /**
     * Position à montrer pour la fiche, ou null s'il n'y en a aucune
     * @return array|null array('lat' => float, 'lng' => float, 'precise' => bool)
     */
    public static function locate($site)
    {
        if (!Config::get('googleMapEnabled')) {
            return null;
        }
        if (self::valid($site->lat, $site->lng)) {
            return array('lat' => (float) $site->lat, 'lng' => (float) $site->lng, 'precise' => true);
        }

        if (self::hasAddress($site) && self::dueForGeocoding($site)) {
            $siteId = (int) $site->siteId;
            register_shutdown_function(function () use ($siteId) {
                if (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                SiteMap::geocodeSite($siteId);
            });
        }

        if (!empty($site->geoCityId)) {
            $city = Model::factoryInstance('geoCity')->findByPk((int) $site->geoCityId);
            if ($city && self::valid($city->lat, $city->lng)) {
                return array('lat' => (float) $city->lat, 'lng' => (float) $city->lng, 'precise' => false);
            }
        }
        return null;
    }

    /** Adresse du plan intégré (iframe) : environ 300 m autour d'une position précise, 3 km autour d'une ville */
    public static function embedUrl(array $point)
    {
        $d = $point['precise'] ? 0.004 : 0.03;
        $bbox = implode(',', array(self::num($point['lng'] - $d * 1.6), self::num($point['lat'] - $d),
                                   self::num($point['lng'] + $d * 1.6), self::num($point['lat'] + $d)));
        $url = 'https://www.openstreetmap.org/export/embed.html?bbox=' . $bbox . '&layer=mapnik';
        if ($point['precise']) {
            $url .= '&marker=' . self::num($point['lat']) . ',' . self::num($point['lng']);
        }
        return $url;
    }

    /** Lien « Ouvrir dans OpenStreetMap » */
    public static function linkUrl(array $point)
    {
        $zoom = $point['precise'] ? 17 : 13;
        $lat = self::num($point['lat']);
        $lng = self::num($point['lng']);
        return 'https://www.openstreetmap.org/' . ($point['precise'] ? "?mlat=$lat&mlon=$lng" : '') . "#map=$zoom/$lat/$lng";
    }

    /**
     * Recherche les coordonnées de l'adresse d'une fiche et les enregistre (appelée après l'envoi de la page)
     * @return bool coordonnées trouvées
     */
    public static function geocodeSite($siteId)
    {
        $site = Model::factoryInstance('site')->findByPk((int) $siteId);
        if (!$site || !array_key_exists('geocodedAt', iterator_to_array($site))) {
            return false; // base pas encore mise à jour (migration 030)
        }
        if (self::valid($site->lat, $site->lng) || !self::hasAddress($site) || !self::dueForGeocoding($site)) {
            return false;
        }
        if (!self::takeTurn()) {
            return false; // une autre recherche vient de partir : nouvel essai à une prochaine visite
        }

        $point = self::nominatim($site);
        $data = array('_geocodedAt' => 'NOW()');
        if ($point) {
            $data['lat'] = $point['lat'];
            $data['lng'] = $point['lng'];
        }
        Model::factoryInstance('site')->updateByPk($data, (int) $siteId);
        Cacher::getInstance()->clean("tag", array("site" . (int) $siteId));
        return (bool) $point;
    }

    /** Demande à Nominatim la position de l'adresse : array('lat', 'lng') ou null */
    private static function nominatim($site)
    {
        $query = array(
            'street'         => self::text($site->address),
            'city'           => self::text($site->city),
            'postalcode'     => self::text($site->zipCode),
            'country'        => self::text($site->country),
            'format'         => 'jsonv2',
            'limit'          => '1',
            'addressdetails' => '0',
        );
        if (!empty($site->countryCode) && preg_match('/^[a-z]{2}$/i', $site->countryCode)) {
            $query['countrycodes'] = strtolower($site->countryCode);
        }
        $query = array_filter($query, 'strlen');

        $ch = curl_init(self::NOMINATIM_URL . '?' . http_build_query($query));
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_SSL_VERIFYPEER => true,
            // Nominatim demande que chaque application s'identifie
            CURLOPT_USERAGENT      => 'Super Arfooo (annuaire ; +' . Config::get('siteRootUrl') . ')',
            CURLOPT_HTTPHEADER     => array('Accept-Language: ' . (Config::get('language') === 'en' ? 'en' : 'fr')),
        ));
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($code !== 200 || !is_string($body)) {
            return null;
        }
        $rows = json_decode($body, true);
        if (empty($rows[0]['lat']) || empty($rows[0]['lon']) || !self::valid($rows[0]['lat'], $rows[0]['lon'])) {
            return null;
        }
        return array('lat' => round((float) $rows[0]['lat'], 7), 'lng' => round((float) $rows[0]['lon'], 7));
    }

    /** Au plus une demande à Nominatim par seconde pour tout l'annuaire (verrou dans cache/) */
    private static function takeTurn()
    {
        $file = CODE_ROOT_DIR . 'cache/nominatim.last';
        $fp = @fopen($file, 'c+');
        if (!$fp) {
            return false;
        }
        $ok = false;
        if (flock($fp, LOCK_EX | LOCK_NB)) {
            $last = (float) stream_get_contents($fp);
            $now = microtime(true);
            if ($now - $last >= self::MIN_INTERVAL) {
                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, (string) $now);
                fflush($fp);
                $ok = true;
            }
            flock($fp, LOCK_UN);
        }
        fclose($fp);
        return $ok;
    }

    private static function hasAddress($site)
    {
        return self::text($site->city) !== '' && (self::text($site->address) !== '' || self::text($site->zipCode) !== '');
    }

    private static function dueForGeocoding($site)
    {
        return empty($site->geocodedAt) || strtotime($site->geocodedAt) < time() - self::RETRY_DAYS * 86400;
    }

    private static function valid($lat, $lng)
    {
        if ($lat === null || $lng === null || $lat === '' || $lng === '' || !is_numeric($lat) || !is_numeric($lng)) {
            return false;
        }
        $lat = (float) $lat;
        $lng = (float) $lng;
        return $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180 && !($lat == 0 && $lng == 0);
    }

    /** Valeur de la base (échappée en HTML à l'enregistrement) en texte brut */
    private static function text($value)
    {
        return trim(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'));
    }

    private static function num($value)
    {
        return rtrim(rtrim(sprintf('%.6F', $value), '0'), '.');
    }
}
