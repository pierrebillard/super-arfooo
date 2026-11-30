<?php
/**
 * Super Arfooo - administration : visiteurs envoyés vers l'annuaire par chaque fiche
 *
 * Réécrit en novembre 2026.
 */

class Admin_ReferrerController extends AppController
{
    const PER_PAGE = 50;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Toutes les fiches, 50 par page, avec leur compteur */
    function indexAction($page = 1)
    {
        $page = max(1, (int) $page);
        $this->set("pageNavigation", array(
            "baseLink" => "/admin/referrer/index/",
            "totalPages" => ceil($this->site->getCount() / self::PER_PAGE),
            "currentPage" => $page,
        ));
        $this->set("sites", $this->siteList->getSites($page, self::PER_PAGE));
    }

    /** Remise à zéro du compteur d'une fiche */
    function resetAction($siteId)
    {
        $this->site->updateByPk(array("referrerTimes" => 0), (int) $siteId);
        $this->redirect($this->moduleLink());
    }
}
