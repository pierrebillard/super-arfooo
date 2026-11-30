<?php
/**
 * Super Arfooo - paiements des offres
 *
 * Réécrit en novembre 2026.
 */
class PaymentModel extends Model
{
    protected $primaryKey = "paymentId";

    /** Paiement payé (ou en attente) pas encore utilisé pour une fiche, du compte */
    public function getUnusedPaidOneByUserId($userId)
    {
        return $this->getUnusedPaidOne((new Criteria())->add("userId", $userId));
    }

    /** Même chose pour une adresse IP (visiteur sans compte) */
    public function getUnusedPaidOneByIp($ip)
    {
        return $this->getUnusedPaidOne((new Criteria())->add("ip", $ip));
    }

    /** Le plus ancien paiement payé ou en attente, non utilisé, parmi ceux de $c */
    public function getUnusedPaidOne($c)
    {
        $status = new Criteria();
        $status->add("status", "paid");
        $status->addOr("status", "pending");
        $c->add($status);
        $c->add("used", 0);
        // Le paiement d'une publicité (components/SponsoredAds.php) n'est jamais un crédit de fiche payante
        if (SponsoredAds::installed()) {
            $c->add("adBookingId", 0);
        }
        $c->addOrder("paymentId");
        return $this->find($c);
    }
}

class PaymentRecord extends ModelRecord
{
    public function updateStatus($status)
    {
        $this->status = $status;
        $this->save();
    }

    /**
     * Enregistre le paiement et reporte son état sur la fiche liée ; payé avec la validation automatique
     * activée : la fiche est validée
     */
    public function save()
    {
        $paidSite = empty($this->siteId) ? null : Model::factoryInstance("site")->findByPk($this->siteId);
        if ($paidSite) {
            $paidSite->paymentStatus = $this->status;
            $validates = $this->status == "paid" && Config::get("automaticSiteValidation");
            if ($validates) {
                $paidSite->status = "validated";
            }
            $paidSite->save();
        }
        parent::save();
    }
}
