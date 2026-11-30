<?php
/**
 * Super Arfooo - contrôle de la réponse des sites publiés (code HTTP), en tâche de fond
 *
 * Réécrit en novembre 2026. La page « Sites en erreur » de l'administration liste les codes autres que 200.
 */
class SiteHttpCodeBackgroundTask extends BackgroundTask
{
    protected $taskId = "siteHttpCode";
    private $httpClient;

    protected function loadItems()
    {
        $this->items = $this->site->findAll((new Criteria())->add("status", "validated"), "siteId, url");
    }

    protected function beforeParsing()
    {
        $this->httpClient = new HttpClient();
    }

    protected function parseItem($site)
    {
        $this->site->updateByPk(array("httpCode" => $this->httpClient->checkResponseCodeOfSite($site['url'])), $site['siteId']);
    }
}
