<?php
/**
 * Super Arfooo - administration : tags (recherches enregistrées) et tags bannis
 *
 * Réécrit en novembre 2026.
 */

class Admin_TagController extends AppController
{
    const PER_PAGE = 25;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Tags les plus recherchés d'abord */
    function indexAction($page = 1)
    {
        $page = max(1, (int) $page);
        $c = new Criteria();
        $c->addOrder("searchTimes DESC");
        $c->setPagination($page, self::PER_PAGE);
        $this->set("tags", $this->searchTag->findAll($c));
        $this->set("pageNavigation", array(
            "baseLink" => "/admin/tag/index/",
            "totalPages" => ceil($this->searchTag->getCount() / self::PER_PAGE),
            "currentPage" => $page,
        ));
    }

    function showAction($tagId)
    {
        $tag = $this->searchTag->findByPk($tagId);
        if (empty($tag)) {
            return $this->return404();
        }
        $this->set("tag", $tag);
        $this->set("adCriterias", $this->adCriteria->getSelectList());
    }

    /** Nombre de recherches modifié à la main (réponse JSON) */
    function saveTagAction($tagId)
    {
        $this->viewClass = "JsonView";
        $tag = $this->searchTag->findByPk($tagId);
        if (empty($tag)) {
            $this->return404();
        }
        $tag->fromArray($this->request->getArray(array("searchTimes")));
        $tag->save();
        $this->set("status", "ok");
    }

    /** Bannit le tag, ou le rétablit s'il l'était (l'ancien code tombait en erreur sur un tag disparu) */
    function banAction($tagId)
    {
        $tag = $this->searchTag->findByPk($tagId);
        if (empty($tag)) {
            return $this->return404();
        }
        $tag->banned = $tag->banned ? "0" : "1";
        $tag->save();
        $this->redirect($this->moduleLink());
    }

    function deleteAction($tagId)
    {
        $this->searchTag->delByPk($tagId);
        $this->redirect($this->moduleLink());
    }

    /** Expressions interdites dans les tags */
    function banTagAction()
    {
        $this->set("bannedTags", $this->bannedTag->getArray(null, "tag"));
    }

    /** Une expression par ligne ; les tags qui la contiennent sont supprimés */
    function saveNewTagBanAction()
    {
        foreach (self::typedLines($this->request->bannedTags) as $expression) {
            $ban = new BannedTagRecord();
            $ban->tag = $expression;
            $ban->save();
            $this->searchTag->delByPattern($expression);
        }
        $this->redirect($this->moduleLink("banTag"));
    }

    function deleteTagBanAction()
    {
        $this->unban($this->bannedTag, $this->request->unbanTags, "banTag");
    }
}
