<?php
/**
 * Super Arfooo - administration : filtres des campagnes (une expression par ligne)
 *
 * Réécrit en novembre 2026.
 */

class Admin_CampaignController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    function filterAction()
    {
        $this->set("filters", $this->setting->getCampaignFilters());
    }

    /** Ajoute les lignes non vides du champ aux filtres existants */
    function saveNewFilterAction()
    {
        $filters = $this->setting->getCampaignFilters();
        foreach (preg_split("#\r?\n#", (string) $this->request->filters) as $line) {
            $line = trim($line);
            if ($line !== "") {
                $filters[] = $line;
            }
        }
        $this->setting->saveCampaignFilters($filters);
        $this->redirect($this->moduleLink("filter"));
    }

    /** Retire les filtres cochés (par leur rang dans la liste) */
    function deleteFilterAction()
    {
        $filters = $this->setting->getCampaignFilters();
        foreach ((array) $this->request->filters as $index) {
            unset($filters[$index]);
        }
        $this->setting->saveCampaignFilters($filters);
        $this->redirect($this->moduleLink("filter"));
    }
}
