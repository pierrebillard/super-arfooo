<?php
/**
 * Super Arfooo - administration : mots-clés (pages de mots-clés de l'annuaire), classés par initiale
 *
 * Réécrit en novembre 2026.
 */

class Admin_KeywordController extends AppController
{
    const ALPHABET = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Index des initiales */
    function indexAction()
    {
        $this->set("letters", str_split(self::ALPHABET));
    }

    /** Mots-clés d'une initiale, regroupés par leurs premières lettres */
    function letterAction($letter)
    {
        $this->set("letters", str_split(self::ALPHABET));

        $groups = array();
        foreach ($this->keyword->getKeywordsWithPrefix($letter) as $keyword) {
            $groups[$keyword['prefix']]['keywords'][] = $keyword;
        }
        $this->set("selectedLetter", $letter);
        $this->set("keywordGroups", $groups);
        $this->set("adCriterias", $this->adCriteria->getSelectList());
    }

    /** Fiches rattachées à un mot-clé */
    function showAction($keywordId)
    {
        $keyword = $this->keyword->findByPk($keywordId);
        if (empty($keyword)) {
            return $this->return404();
        }
        $this->set("keyword", $keyword);
        $this->set("keywordSites", $this->siteList->getSitesThatOwnAKeyword($keywordId));
        $this->set("adCriterias", $this->adCriteria->getSelectList());
    }

    /** Contrôle en direct du formulaire : « true » si le mot-clé est libre */
    function checkIsBusyAction()
    {
        $this->autoRender = false;
        $c = new Criteria();
        $c->add("keyword", $this->request->keyword);
        echo $this->keyword->getCount($c) ? "false" : "true";
    }

    /** Nouveau mot-clé (un mot-clé vide n'est plus enregistré) */
    function saveNewAction()
    {
        $name = trim((string) $this->request->keyword);
        if ($name !== "") {
            $keyword = new KeywordRecord();
            $keyword->keyword = $name;
            $keyword->description = $this->request->description;
            $keyword->save();
        }
        $this->redirect($this->backTo($this->moduleLink()));
    }

    function editAction($keyId)
    {
        $keyword = $this->keyword->findByPk($keyId);
        if (empty($keyword)) {
            return $this->return404();
        }
        $this->set("keywordId", $keyId);
        $this->set("keyword", $keyword);
    }

    function saveEditAction($keywordId)
    {
        $name = trim((string) $this->request->keyword);
        if ($name !== "") {
            $this->keyword->updateByPk(array(
                "keyword" => $name,
                "description" => $this->request->description,
            ), $keywordId);
        }
        $this->redirect($this->moduleLink());
    }

    function deleteAction($keyId)
    {
        $this->keyword->delByPk($keyId);
        $this->redirect($this->moduleLink());
    }
}
