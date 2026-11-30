<?php
/**
 * Super Arfooo - administration : avis des visiteurs (en attente ou validés)
 *
 * Réécrit en novembre 2026.
 * Le modèle des avis recompte la note et le nombre d'avis de chaque fiche touchée.
 */

class Admin_CommentController extends AppController
{
    const PER_PAGE = 20;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Avis en attente (0) ou validés (1), les plus récents d'abord */
    function indexAction($validatedComment = 0, $page = 1)
    {
        $validated = $validatedComment ? 1 : 0;
        $page = max(1, (int) $page);

        $c = new Criteria();
        $c->add("validated", $validated);
        $this->set("pageNavigation", array(
            "baseLink" => "/admin/comment/index/$validated/",
            "totalPages" => ceil($this->comment->getCount($c) / self::PER_PAGE),
            "currentPage" => $page,
        ));
        $c->setPagination($page, self::PER_PAGE);
        $c->addOrder("date DESC");
        // Jointure : l'état de la fiche est affiché avec l'avis
        $c->addInnerJoin("sites", "sites.siteId", "comments.siteId");

        $this->set("validatedComment", $validated);
        $this->set("comments", $this->comment->findAll($c));
    }

    /** Avis corrigé par l'administrateur, et validé */
    function saveAction()
    {
        $this->viewClass = "JsonView";
        $data = $this->request->getArray(array("text", "pseudo", "date"));
        $data['validated'] = '1';
        $this->comment->updateByPk($data, $this->request->commentId);
        $this->set("status", "OK");
    }

    function deleteAction()
    {
        $this->viewClass = "JsonView";
        $this->comment->delByPk($this->request->commentId);
        $this->set("status", "OK");
    }

    /** Bannit l'adresse IP de l'auteur (l'ancien code enregistrait aussi une adresse vide) */
    function banIpAction()
    {
        $this->viewClass = "JsonView";
        $ip = trim((string) $this->request->remoteIp);
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $this->set("status", "error");
            return;
        }
        $bannedIp = new BannedIpRecord();
        $bannedIp->remoteIp = $ip;
        $bannedIp->save();
        $this->set("status", "OK");
    }
}
