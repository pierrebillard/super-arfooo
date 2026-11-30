<?php
/**
 * Super Arfooo - administration : emplacements publicitaires vendus (novembre 2026)
 *
 * Deux écrans : les publicités commandées (à relire, à corriger, en ligne, passées) et les emplacements à vendre
 * (ouverture et prix pour 1 semaine, 1 mois, 3 mois). Règles : components/SponsoredAds.php.
 */
class Admin_AdSaleController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Publicités commandées : à relire d'abord, puis en attente de correction, en ligne, et l'historique */
    function indexAction()
    {
        $groups = array('pending' => array(), 'correction' => array(), 'live' => array(), 'past' => array());
        if (SponsoredAds::installed()) {
            $prefix = Config::get("DB_PREFIX");
            $rows = Database::getInstance()->sqlGetAll(
                "SELECT b.*, u.email AS advertiserEmail, c.name AS categoryName
                 FROM {$prefix}adbookings b
                 LEFT JOIN {$prefix}users u ON u.userId = b.userId
                 LEFT JOIN {$prefix}categories c ON c.categoryId = b.categoryId
                 WHERE b.status IN ('pending', 'correction', 'live', 'refused', 'expired')
                    OR (b.status = 'cancelled' AND b.startDate IS NOT NULL)
                 ORDER BY b.bookingId DESC
                 LIMIT 300"
            );
            foreach ($rows ? $rows : array() as $b) {
                // Une publicité dont la durée est écoulée reste « live » jusqu'au passage de la tâche planifiée
                $over = $b['status'] === 'live' && strtotime((string) $b['endDate']) <= time();
                $status = $over ? 'expired' : $b['status'];
                $row = array(
                    'id' => (int) $b['bookingId'],
                    'slot' => _t('adSlot_' . $b['slotCode']) . ($b['categoryName'] ? ' : ' . $b['categoryName'] : ''),
                    'title' => $b['title'],
                    'text' => $b['text'],
                    'url' => $b['url'],
                    'image' => ($b['format'] === 'image' && $b['imageSrc'] !== '') ? SponsoredAds::imageUrl($b['imageSrc']) : '',
                    'email' => (string) $b['advertiserEmail'],
                    'duration' => _t('advertise_days_' . (int) $b['days']),
                    'price' => SponsoredAds::priceLabel($b['amount']),
                    'until' => empty($b['endDate']) ? '' : date('d/m/Y', strtotime($b['endDate'])),
                    'statusText' => _t('advertise_status_' . $status),
                    'reason' => $b['refusalReason'],
                );
                $groups[isset($groups[$status]) ? $status : 'past'][] = $row;
            }
        }

        $done = isset($_GET['done']) ? (string) $_GET['done'] : '';
        $this->set("pending", $groups['pending']);
        $this->set("correction", $groups['correction']);
        $this->set("live", $groups['live']);
        $this->set("past", $groups['past']);
        $this->set("done", in_array($done, array('validated', 'correction', 'refunded', 'refund_failed', 'stopped', 'busy', 'nothing'), true) ? $done : '');
        $this->set("selling", (bool) SponsoredAds::forSale());
    }

    /** Relecture acceptée : la publicité passe en ligne, sa durée démarre */
    function validateAction()
    {
        $ok = $this->isPost() ? SponsoredAds::activate((int) $this->request->bookingId) : false;
        $this->redirect($this->moduleLink("index") . "?done=" . ($ok === 'busy' ? 'busy' : ($ok ? 'validated' : 'nothing')));
    }

    /** Relecture : retouche demandée à l'annonceur, sans remboursement ; l'emplacement lui reste */
    function correctionAction()
    {
        $ok = $this->isPost() && SponsoredAds::askCorrection((int) $this->request->bookingId, (string) $this->request->reason);
        $this->redirect($this->moduleLink("index") . "?done=" . ($ok ? 'correction' : 'nothing'));
    }

    /** Refus définitif (cas rare) : remboursement et raison envoyée à l'annonceur */
    function refuseAction()
    {
        $result = $this->isPost() ? SponsoredAds::refuse((int) $this->request->bookingId, (string) $this->request->reason) : false;
        $this->redirect($this->moduleLink("index") . "?done=" . ($result ? $result : 'nothing'));
    }

    /** Retrait d'une publicité en ligne avant la fin de sa durée */
    function stopAction()
    {
        $ok = $this->isPost() && SponsoredAds::stop((int) $this->request->bookingId);
        $this->redirect($this->moduleLink("index") . "?done=" . ($ok ? 'stopped' : 'nothing'));
    }

    /** Emplacements à vendre : ouverture et prix */
    function slotsAction()
    {
        $this->set("currencySymbol", Money::symbol());
        $slots = array();
        foreach (SponsoredAds::slots() as $code => $slot) {
            $slots[] = array(
                'code' => $code,
                'name' => _t('adSlot_' . $code),
                'desc' => _t('adSlot_' . $code . '_desc'),
                'active' => !empty($slot['active']),
                'price7' => number_format((float) $slot['price7'], 2, '.', ''),
                'price30' => number_format((float) $slot['price30'], 2, '.', ''),
                'price90' => number_format((float) $slot['price90'], 2, '.', ''),
            );
        }
        // Promotion : pourcentage et fin (heure du serveur) ; « running » quand elle est en cours
        $all = Config::getAll();
        $end = empty($all['adPromoEnd']) ? 0 : (int) strtotime((string) $all['adPromoEnd']);
        $promoState = isset($_GET['promo']) ? (string) $_GET['promo'] : '';
        $this->set("promoPercent", isset($all['adPromoPercent']) ? (int) $all['adPromoPercent'] : 0);
        $this->set("promoEnd", $end ? date('Y-m-d\TH:i', $end) : '');
        $this->set("promoRunning", (bool) SponsoredAds::promo());
        $this->set("promoState", in_array($promoState, array('locked', 'past'), true) ? $promoState : '');
        $this->set("serverNow", date('d/m/Y H:i'));

        $this->set("slots", $slots);
        $this->set("installed", SponsoredAds::installed());
        $this->set("paymentReady", (bool) SponsoredAds::usableProcessors());
        $this->set("saved", !empty($_GET['saved']));
    }

    function saveSlotsAction()
    {
        if ($this->isPost()) {
            $active = (array) $this->request->active;
            $prices = (array) $this->request->price;
            foreach (SponsoredAds::slots() as $code => $slot) {
                $data = array("active" => empty($active[$code]) ? 0 : 1);
                foreach (SponsoredAds::DAYS as $days) {
                    $typed = isset($prices[$code][$days]) ? (string) $prices[$code][$days] : '0';
                    // « 12,50 » comme « 12.50 » ; une durée à 0 n'est pas vendue
                    $value = (float) str_replace(',', '.', preg_replace('/[^0-9.,]/', '', $typed));
                    $data["price" . $days] = number_format(max(0, min(99999, $value)), 2, '.', '');
                }
                $this->adSlot->updateByPk($data, $slot['slotId']);
            }
            SponsoredAds::clearCache();
            $promoState = $this->savePromo((int) $this->request->promoPercent, (string) $this->request->promoEnd);
        }
        $this->redirect($this->moduleLink("slots") . "?saved=1" . (empty($promoState) ? "" : "&promo=" . $promoState));
    }

    /**
     * Enregistre la promotion (pourcentage de 1 à 90 et date de fin). Deux garde-fous pour que le compte à
     * rebours reste vrai : une fin déjà passée est refusée, et la fin d'une promotion en cours ne se repousse
     * pas (on peut l'avancer ou l'arrêter). Retourne « locked », « past » ou une chaîne vide.
     */
    private function savePromo($percent, $typedEnd)
    {
        $state = '';
        $percent = max(0, min(90, $percent));
        $end = $typedEnd === '' ? 0 : (int) strtotime($typedEnd);
        $running = SponsoredAds::promo();

        if ($percent < 1 || !$end) {
            $percent = 0;
            $end = 0;
        } elseif ($end <= time()) {
            return 'past';
        } elseif ($running && $end > $running['end']) {
            $end = $running['end'];
            $state = 'locked';
        }

        $this->setting->set('adPromoPercent', (string) $percent);
        $this->setting->set('adPromoEnd', $end ? date('Y-m-d H:i:s', $end) : '');
        Cacher::getInstance()->clean("tag", array("setting"));

        return $state;
    }

    private function isPost()
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }
}
