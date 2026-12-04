<?php
/**
 * Super Arfooo - index des mots-clés par lettre
 *
 * Réécrit en novembre 2026.
 */

class KeywordController extends AppController
{
    /** Mots-clés qui commencent par une lettre ou un chiffre, regroupés par leurs deux premières lettres, avec leur nombre de fiches */
    function showAction($letter)
    {
        if (!Config::get('keywordsEnabled') || !preg_match("#^[A-Z0-9]$#", $letter)) {
            return $this->return404();
        }
        Display::set("adPage", "letter$letter");

        $keywords = $this->keyword->getKeywordsWithPrefix($letter);
        // Nombre de fiches publiées par mot-clé de cette lettre
        $published = (new Criteria())->add("keywordId", array_column($keywords, 'keywordId'), "IN")
            ->addGroup("keywordId")
            ->addInnerJoin("sites", "sites.siteId", "keywordsofsites.siteId")
            ->add("status", "validated")
            ->add(Lang::listSql(Config::get('DB_PREFIX') . 'sites.language'));
        $counts = $this->keywordsOfSite->getArray($published, "count(*)", "keywordId");

        $groups = array();
        foreach ($keywords as $keyword) {
            $keyword['count'] = isset($counts[$keyword['keywordId']]) ? $counts[$keyword['keywordId']] : 0;
            $groups[$keyword['prefix']]['keywords'][] = $keyword;
        }
        $this->set("letter", $letter);
        $this->set("keywordGroups", $groups);
    }
}
