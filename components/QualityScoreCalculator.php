<?php

/**
 * QualityScoreCalculator
 *
 * Calcule un score de qualité de 1 à 5 étoiles (100 points max).
 * Basé sur des critères SEO/GEO/E-E-A-T absolus — non relatif au reste de l'annuaire.
 *
 * Répartition :
 *   - SEO Technique (20 pts) : HTTPS + HTTP 200
 *   - Contenu      (25 pts) : Titre + Description + Mots-clés
 *   - GEO / NAP    (25 pts) : Pays + Région + Ville + Adresse + Téléphone
 *   - E-E-A-T      (15 pts) : Photos + Champs extra + URL backlink
 *   - Engagement   (15 pts) : Backlink vérifié + Votes/commentaires + Visites
 *
 * Score final : ceil(points / 20), borné entre 1 et 5.
 *
 * Fiche « sans adresse ouverte au public » (sites.noPublicAddress, case du formulaire) : la rubrique
 * GEO n'est ni affichée ni comptée, la note se calcule sur les 75 points restants (ramenés à 100). Un site en ligne
 * ou qui travaille chez ses clients ne perd plus 25 points faute d'adresse.
 * Code HTTP jamais mesuré (NULL) : « pas encore vérifié », sans croix ; cron/autovalidate.php le mesure
 * (SiteHttpCodeQueue).
 */
class QualityScoreCalculator
{
    private $prefix;

    public function __construct()
    {
        $this->prefix = Config::get('DB_PREFIX');
    }

    /**
     * Recalcule le score pour TOUS les sites validés.
     * @return int Nombre de sites mis à jour
     */
    public function recalculateAll(): int
    {
        $db = Database::getInstance();

        $sites = $db->sqlGetAll(
            "*",
            $this->prefix . "sites",
            "status = 'validated'"
        );

        $count = 0;
        foreach ($sites as $site) {
            $score = $this->calculateScore($site);
            $db->sqlQuery(
                "UPDATE " . $this->prefix . "sites SET pageRank = " . (int)$score
                . " WHERE siteId = " . (int)$site['siteId']
            );
            $count++;
        }

        return $count;
    }

    /**
     * Calcule et met à jour le score d'UN seul site.
     * @param int $siteId
     * @return int Score de 1 à 5
     */
    public function recalculateOne(int $siteId): int
    {
        $db = Database::getInstance();

        $site = $db->sqlGetRow(
            "*",
            $this->prefix . "sites",
            "siteId = " . (int)$siteId
        );

        if (empty($site)) {
            return 0;
        }

        $score = $this->calculateScore($site);

        $db->sqlQuery(
            "UPDATE " . $this->prefix . "sites SET pageRank = " . (int)$score
            . " WHERE siteId = " . (int)$siteId
        );
        // (la table cachegoogledetails, supprimée par la mise à jour 020, était encore écrite ici :
        // le premier clic d'un visiteur vers un site finissait en erreur avant le compteur de clics)

        return $score;
    }

    /**
     * Calcule le score (1-5) à partir d'un tableau de données du site.
     * @param array $site Données du site (tableau associatif)
     * @return int Score de 1 à 5
     */
    public function calculateScore(array $site): int
    {
        $pts = 0;
        $max = 0;
        foreach ($this->getCriteria($site) as $cat) {
            $max += $cat['max'];
            foreach ($cat['items'] as $item) {
                if ($item['ok']) {
                    $pts += $item['pts'];
                }
            }
        }
        return self::stars($pts, $max);
    }

    /** Étoiles (1 à 5) d'après les points gagnés sur le maximum en jeu (100, ou 75 sans la rubrique GEO) */
    private static function stars(int $pts, int $max): int
    {
        $percent = $max > 0 ? $pts * 100 / $max : 0;
        return max(1, min(5, (int)ceil($percent / 20)));
    }

    /**
     * Retourne le détail des critères évalués, pour affichage dans la fiche site.
     * @param array $site Données du site
     * @return array Structure : total, totalMax, score, categories
     */
    public function getBreakdown(array $site): array
    {
        $cats     = $this->getCriteria($site);
        $totalPts = 0;
        $totalMax = 0;

        foreach ($cats as &$cat) {
            // Resolve category label to translated string
            $cat['label']  = _t($cat['label_key']);
            $cat['earned'] = 0;
            foreach ($cat['items'] as &$item) {
                // Resolve item label to translated string
                $item['label'] = _t($item['label_key']);
                if ($item['ok']) {
                    $cat['earned'] += $item['pts'];
                }
            }
            unset($item);
            $totalPts += $cat['earned'];
            $totalMax += $cat['max'];
        }
        unset($cat);

        return [
            'categories' => $cats,
            'total'      => $totalPts,
            'totalMax'   => $totalMax,
            // Part du maximum en jeu, pour le cercle de la note (0 à 100)
            'percent'    => $totalMax > 0 ? (int)round($totalPts * 100 / $totalMax) : 0,
            'score'      => self::stars($totalPts, $totalMax),
        ];
    }

    /**
     * Définit tous les critères et leur évaluation pour un site donné.
     */
    private function getCriteria(array $site): array
    {
        $url      = trim($site['url'] ?? '');
        $titleLen = mb_strlen(trim($site['siteTitle'] ?? ''));
        // Longueur du texte visible, comme pour les paliers de liens profonds
        $descLen  = mb_strlen(trim(strip_tags($site['description'] ?? '')));
        $hasDeepLink = trim($site['deepLink1Url'] ?? '') !== ''
                    || trim($site['deepLink2Url'] ?? '') !== ''
                    || trim($site['deepLink3Url'] ?? '') !== '';
        $httpCode = $site['httpCode'] ?? null;
        $httpPending = $httpCode === null || $httpCode === '';

        $criteria = [
            'technical' => [
                'label_key' => 'score_cat_technical',
                'max'       => 20,
                'items'     => [
                    [
                        'label_key' => 'score_https',
                        'ok'        => stripos($url, 'https://') === 0,
                        'pts'       => 15,
                    ],
                    [
                        'label_key' => $httpPending ? 'score_http200_pending' : 'score_http200',
                        'ok'        => (int)$httpCode === 200,
                        'pending'   => $httpPending,
                        'pts'       => 5,
                    ],
                ],
            ],
            'content' => [
                'label_key' => 'score_cat_content',
                'max'       => 25,
                'items'     => [
                    [
                        'label_key' => 'score_title',
                        'ok'        => $titleLen >= 10,
                        'pts'       => 6,
                    ],
                    // Paliers alignés sur les liens profonds (1300 / 2000 caractères)
                    [
                        'label_key' => 'score_description',
                        'ok'        => $descLen >= 1300,
                        'pts'       => 7,
                    ],
                    [
                        'label_key' => 'score_description_long',
                        'ok'        => $descLen >= 2000,
                        'pts'       => 4,
                    ],
                    [
                        'label_key' => 'score_short_description',
                        'ok'        => mb_strlen(trim($site['shortDescription'] ?? '')) >= 120,
                        'pts'       => 4,
                    ],
                    [
                        'label_key' => 'score_deep_links',
                        'ok'        => $hasDeepLink,
                        'pts'       => 4,
                    ],
                ],
            ],
            'geo' => [
                'label_key' => 'score_cat_geo',
                'max'       => 25,
                'items'     => [
                    [
                        'label_key' => 'score_country',
                        'ok'        => (int)($site['geoCountryId'] ?? 0) > 0,
                        'pts'       => 5,
                    ],
                    [
                        'label_key' => 'score_region',
                        'ok'        => (int)($site['geoRegionId'] ?? 0) > 0,
                        'pts'       => 5,
                    ],
                    [
                        'label_key' => 'score_city',
                        'ok'        => (int)($site['geoCityId'] ?? 0) > 0
                                      || trim($site['city'] ?? '') !== '',
                        'pts'       => 5,
                    ],
                    [
                        'label_key' => 'score_address',
                        'ok'        => trim($site['address'] ?? '') !== '',
                        'pts'       => 5,
                    ],
                    [
                        'label_key' => 'score_phone',
                        'ok'        => trim($site['phoneNumber'] ?? '') !== '',
                        'pts'       => 5,
                    ],
                ],
            ],
            'eeat' => [
                'label_key' => 'score_cat_eeat',
                'max'       => 15,
                'items'     => [
                    [
                        'label_key' => 'score_photos',
                        'ok'        => (int)($site['photosCount'] ?? 0) > 0 || trim($site['logoSrc'] ?? '') !== '',
                        'pts'       => 4,
                    ],
                    [
                        'label_key' => 'score_social_presence',
                        'ok'        => trim($site['socialLinkedIn']  ?? '') !== ''
                                    || trim($site['socialFacebook']  ?? '') !== ''
                                    || trim($site['socialInstagram'] ?? '') !== ''
                                    || trim($site['socialTwitter']   ?? '') !== ''
                                    || trim($site['whatsapp']        ?? '') !== '',
                        'pts'       => 4,
                    ],
                    [
                        'label_key' => 'score_legal_transparency',
                        'ok'        => trim($site['legalUrl']   ?? '') !== ''
                                    || trim($site['privacyUrl'] ?? '') !== '',
                        'pts'       => 4,
                    ],
                    [
                        'label_key' => 'score_founder_info',
                        'ok'        => trim($site['founderName'] ?? '') !== '',
                        'pts'       => 3,
                    ],
                ],
            ],
            'engagement' => [
                'label_key' => 'score_cat_engagement',
                'max'       => 15,
                'items'     => [
                    [
                        'label_key' => 'score_backlink_verified',
                        'ok'        => ($site['backlinkExists'] ?? '0') === '1',
                        'pts'       => 5,
                    ],
                    [
                        'label_key' => 'score_ratings',
                        'ok'        => (int)($site['votesCount'] ?? 0) > 0,
                        'pts'       => (int)round((float)($site['votesAverage'] ?? 0)),
                    ],
                    [
                        'label_key' => 'score_visits',
                        'ok'        => (int)($site['visitsCount'] ?? 0) > 0,
                        'pts'       => 5,
                    ],
                ],
            ],
        ];

        // Pas d'adresse ouverte au public : la rubrique GEO ne compte pas et ne s'affiche pas
        if (!empty($site['noPublicAddress']) && (string)$site['noPublicAddress'] !== '0') {
            unset($criteria['geo']);
        }
        return $criteria;
    }
}
