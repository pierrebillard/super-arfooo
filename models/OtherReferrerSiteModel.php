<?php
/**
 * Super Arfooo - sites d'où viennent les visiteurs (classement des référents)
 *
 * Réécrit en novembre 2026.
 */
class OtherReferrerSiteModel extends Model
{
    protected $primaryKey = "referrerSiteId";

    /** Remet le classement des référents à zéro et note la date */
    function removeAll()
    {
        $all = new Criteria();
        $this->del($all);
        $this->site->update(array("referrerTimes" => 0), $all);
        $this->setting->set('topReferrersLastResetDate', date("Y-m-d"));
        Cacher::getInstance()->clean("tag", array("setting"));
    }

    /** Visiteur venu d'un site inscrit (toutes ses fiches, avec ou sans www, http ou https) : +1 référent */
    function incReferrerTimesOfSiteIfSiteIsInscripted($referrerUrl)
    {
        $hostName = AppRouter::getHostNameFromUrl($referrerUrl);
        if (empty($hostName)) {
            return;
        }
        $siteIds = $this->siteStat->findSiteIdsByHost(parse_url($hostName, PHP_URL_HOST));
        if (!$siteIds) {
            return;
        }
        $c = new Criteria();
        $c->add("siteId", $siteIds, "IN");
        $this->site->update(array("_referrerTimes" => "referrerTimes + 1"), $c);
        if (!SiteStatModel::isBot()) {
            foreach ($siteIds as $siteId) {
                $this->siteStat->increment($siteId, 'referrals');
            }
        }
    }

    /** Compte la visite pour le domaine d'origine (inscrit ou non) */
    function saveRefferingFromNotRegisteredSite($referrerUrl)
    {
        $hostName = AppRouter::getHostNameFromUrl($referrerUrl);
        if (empty($hostName)) {
            return;
        }
        $sameHost = (new Criteria())->add("url", $hostName);
        if ($this->getCount($sameHost)) {
            $this->update(array("_referrerTimes" => "referrerTimes + 1"), $sameHost);
            return;
        }
        $first = new OtherReferrerSiteRecord();
        $first->fromArray(array("url" => $hostName, "referrerTimes" => 1));
        $first->save();
    }

    /** Remise à zéro quand la période réglée est écoulée (ou si la date enregistrée est illisible) */
    function checkReset()
    {
        $last = (string) Config::get('topReferrersLastResetDate');
        $due = !preg_match('#^\d{4}-\d{2}-\d{2}$#', $last)
            || strtotime($last . " + " . (int) Config::get('deletionPeriodOfTopReferrers') . " days") <= strtotime(date("Y-m-d"));
        if ($due) {
            $this->removeAll();
        }
    }

    /** Note la page d'origine d'un visiteur (une fois par adresse IP et par 24 h) */
    function saveReferrer($referrerUrl)
    {
        $this->checkReset();
        $ip = Request::getInstance()->getIp();
        if ($this->visit->exists($ip, "ref", null, 24)) {
            return;
        }
        $this->incReferrerTimesOfSiteIfSiteIsInscripted($referrerUrl);
        $this->saveRefferingFromNotRegisteredSite($referrerUrl);
        $visit = new VisitRecord();
        $visit->ip = $ip;
        $visit->type = "ref";
        $visit->save();
    }
}

class OtherReferrerSiteRecord extends ModelRecord
{
}
