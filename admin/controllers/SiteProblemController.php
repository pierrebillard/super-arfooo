<?php
/**
 * Super Arfooo - administration : signalements de fiches envoyés par les visiteurs
 *
 * Réécrit en novembre 2026.
 */

class Admin_SiteProblemController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Liste des signalements, avec le titre de la fiche */
    function indexAction()
    {
        $withTitle = (new Criteria())->addInnerJoin("sites", "sites.siteId", "siteproblems.siteId");
        $this->set("siteProblems", $this->siteProblem->findAll($withTitle, "siteproblems.*, siteTitle"));
    }

    /** Signalement traité : supprimé, retour à la page précédente */
    function deleteAction($problemId)
    {
        $this->siteProblem->delByPk((int) $problemId);
        $this->redirect($this->backTo($this->moduleLink()));
    }
}
