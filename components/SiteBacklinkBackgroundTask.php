<?php
/**
 * Super Arfooo - contrôle du lien retour des fiches publiées qui en annoncent un, en tâche de fond
 *
 * Réécrit en novembre 2026. Le résultat (backlinkExists) compte dans la note de qualité, recalculée à la fin.
 */
class SiteBacklinkBackgroundTask extends BackgroundTask
{
    protected $taskId = "siteBacklink";
    private $httpClient;

    protected function loadItems()
    {
        $withLink = (new Criteria())->add("returnBond", "", "!=")->add("status", "validated");
        $this->items = $this->site->findAll($withLink, "siteId, url, returnBond");
    }

    protected function beforeParsing()
    {
        $this->httpClient = new HttpClient();
    }

    protected function parseItem($site)
    {
        $found = $this->httpClient->checkBacklinkOnSite($site['returnBond'], Config::get("siteRootUrl"));
        // Page refusée au robot de l'annuaire et illisible par le service de lecture : on ne sait pas, le lien
        // garde son dernier état connu (1.8.4 ; avant, un pare-feu faisait croire que le lien avait disparu)
        if (!$found && $this->httpClient->lastReadBlocked) {
            return;
        }
        $this->site->updateByPk(array("backlinkExists" => $found ? 1 : 0), $site['siteId']);
    }

    /** Les notes tiennent compte des liens contrôlés, même après un arrêt */
    protected function afterParsing()
    {
        (new QualityScoreCalculator())->recalculateAll();
        if (!$this->stopped) {
            Mailer::getInstance()->sendSiteBacklinkTaskFinished();
        }
    }
}
