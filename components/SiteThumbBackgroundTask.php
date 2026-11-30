<?php
/**
 * Super Arfooo - mise à jour des vignettes de tous les sites, en tâche de fond
 *
 * Réécrit en novembre 2026. Cinq secondes entre deux sites, pour ménager le service de captures.
 */
class SiteThumbBackgroundTask extends BackgroundTask
{
    protected $taskId = "siteThumb";

    protected function loadItems()
    {
        $this->items = array();
        foreach ($this->site->findAll(null, "siteId") as $site) {
            $this->items[] = (int) $site['siteId'];
        }
    }

    /** Une vignette refaite ; un site qui ne répond pas n'arrête pas la tâche */
    protected function parseItem($siteId)
    {
        $site = $this->site->findByPk($siteId, "siteId, url");
        if ($site) {
            try {
                $site->downloadAndCacheThumb(true);
            } catch (Exception $e) {
            }
        }
        if ($this->parsedItems + 1 < $this->totalItems) {
            sleep(5);
        }
    }

    protected function afterParsing()
    {
        if (!$this->stopped) {
            Mailer::getInstance()->sendSiteThumbTaskFinished();
        }
    }
}
