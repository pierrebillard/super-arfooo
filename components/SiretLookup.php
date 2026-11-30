<?php
/**
 * Super Arfooo - SIRET facultatif
 *
 * Vérifie le format (14 chiffres, clé de Luhn) puis interroge l'API publique
 * « Recherche d'entreprises » (recherche-entreprises.api.gouv.fr, sans clé,
 * 7 appels par seconde maximum). Les réponses sont gardées 30 jours en cache.
 *
 * Le SIRET n'est jamais obligatoire. Une entreprise introuvable (cas des
 * entreprises non diffusibles) ou fermée n'empêche pas l'inscription :
 * la fiche n'obtient simplement pas le badge « Entreprise vérifiée ».
 */
class SiretLookup
{
    const API_URL = 'https://recherche-entreprises.api.gouv.fr/search?q=';
    const CACHE_TTL = 2592000; // 30 jours
    const TIMEOUT = 6;

    public static function normalize($siret)
    {
        return preg_replace('/\D/', '', (string) $siret);
    }

    /**
     * Retourne '' si le SIRET est vide ou bien formé, sinon une clé de message.
     */
    public static function validateFormat($siret)
    {
        $siret = self::normalize($siret);
        if ($siret === '') {
            return '';
        }
        if (strlen($siret) !== 14 || !self::checksumOk($siret)) {
            return 'siret_error_format';
        }
        return '';
    }

    private static function checksumOk($siret)
    {
        // La Poste (SIREN 356000000) suit une autre règle : somme des chiffres multiple de 5
        if (substr($siret, 0, 9) === '356000000') {
            return array_sum(str_split($siret)) % 5 === 0;
        }
        $sum = 0;
        for ($i = 0; $i < 14; $i++) {
            $digit = (int) $siret[$i];
            if ($i % 2 === 0) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            $sum += $digit;
        }
        return $sum % 10 === 0;
    }

    /**
     * Interroge l'API (ou le cache). Retourne un tableau :
     * found (bool), active (bool), name, address, zipCode, city, naf, creationDate,
     * ou null si l'API n'a pas répondu (panne, quota) : dans ce cas on ne conclut rien.
     */
    public static function lookup($siret)
    {
        $siret = self::normalize($siret);
        if (self::validateFormat($siret) !== '' || $siret === '') {
            return null;
        }

        $cacheFile = CODE_ROOT_DIR . 'cache/siret_' . $siret . '.json';
        if (is_file($cacheFile) && filemtime($cacheFile) > time() - self::CACHE_TTL) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached)) {
                return $cached;
            }
        }

        $context = stream_context_create(array('http' => array(
            'method' => 'GET',
            'timeout' => self::TIMEOUT,
            'ignore_errors' => true,
            // L'API demande un User-Agent qui décrit l'appelant
            'header' => "User-Agent: SuperArfooo-annuaire/1.0 (verification SIRET)\r\nAccept: application/json\r\n",
        )));
        // En-têtes lus sur le flux ouvert : même code de PHP 7 à PHP 8.5
        // (la variable automatique des en-têtes est dépréciée en 8.5, dès la lecture du fichier)
        $body = false;
        $headers = array();
        $fp = @fopen(self::API_URL . $siret, 'r', false, $context);
        if ($fp) {
            $meta = stream_get_meta_data($fp);
            $headers = isset($meta['wrapper_data']) ? (array) $meta['wrapper_data'] : array();
            $body = stream_get_contents($fp);
            fclose($fp);
        }
        $status = 0;
        if (isset($headers[0]) && preg_match('#\s(\d{3})\s#', $headers[0], $m)) {
            $status = (int) $m[1];
        }
        if ($body === false || $status !== 200) {
            return null;
        }
        $data = json_decode($body, true);
        if (!is_array($data) || !isset($data['results'])) {
            return null;
        }

        $result = array('found' => false, 'active' => false, 'name' => '', 'address' => '',
                        'zipCode' => '', 'city' => '', 'naf' => '', 'creationDate' => '');

        foreach ($data['results'] as $company) {
            $etab = null;
            if (!empty($company['matching_etablissements'])) {
                foreach ($company['matching_etablissements'] as $candidate) {
                    if (isset($candidate['siret']) && $candidate['siret'] === $siret) {
                        $etab = $candidate;
                        break;
                    }
                }
            }
            if (!$etab && isset($company['siege']['siret']) && $company['siege']['siret'] === $siret) {
                $etab = $company['siege'];
            }
            if (!$etab) {
                continue;
            }
            $result['found'] = true;
            $result['active'] = (isset($etab['etat_administratif']) ? $etab['etat_administratif'] : '') === 'A'
                             && (isset($company['etat_administratif']) ? $company['etat_administratif'] : 'A') === 'A';
            $result['name'] = isset($company['nom_complet']) ? (string) $company['nom_complet'] : '';
            $street = trim((isset($etab['numero_voie']) ? $etab['numero_voie'] . ' ' : '')
                    . (isset($etab['type_voie']) ? $etab['type_voie'] . ' ' : '')
                    . (isset($etab['libelle_voie']) ? $etab['libelle_voie'] : ''));
            $result['address'] = $street !== '' ? $street : (isset($etab['adresse']) ? (string) $etab['adresse'] : '');
            $result['zipCode'] = isset($etab['code_postal']) ? (string) $etab['code_postal'] : '';
            $result['city'] = isset($etab['libelle_commune']) ? (string) $etab['libelle_commune'] : '';
            // Le champ « adresse » complet finit par « code postal + ville » : on les retire
            $suffix = trim($result['zipCode'] . ' ' . $result['city']);
            if ($suffix !== '' && substr($result['address'], -strlen($suffix)) === $suffix) {
                $result['address'] = trim(substr($result['address'], 0, -strlen($suffix)));
            }
            $result['naf'] = isset($company['activite_principale']) ? (string) $company['activite_principale'] : '';
            $result['creationDate'] = isset($company['date_creation']) ? (string) $company['date_creation'] : '';
            break;
        }

        @file_put_contents($cacheFile, json_encode($result));
        return $result;
    }

    /**
     * Met à jour siret / siretVerified / siretCheckedDate sur la fiche (sans la sauvegarder).
     */
    public static function applyToSite($site)
    {
        $siret = self::normalize(isset($site->siret) ? $site->siret : '');
        $site->siret = $siret !== '' ? $siret : null;

        if ($siret === '') {
            $site->siretVerified = '0';
            $site->siretCheckedDate = null;
            return;
        }
        $info = self::lookup($siret);
        if ($info === null) {
            // API muette : on garde l'état précédent, nouvelle tentative au prochain enregistrement
            return;
        }
        $site->siretVerified = ($info['found'] && $info['active']) ? '1' : '0';
        $site->siretCheckedDate = date('Y-m-d H:i:s');
    }
}
