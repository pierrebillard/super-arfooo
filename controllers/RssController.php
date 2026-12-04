<?php
/**
 * Super Arfooo - flux RSS : nouveautés, catégorie, fiche
 *
 * Réécrit en novembre 2026.
 * Langue du flux selon la langue de l'annuaire pour les trois flux (catégorie et fiche annonçaient toujours le français).
 */

class RssController extends AppController
{
    /** Ajoute les fiches au flux (titre, lien, début de la description, date) */
    function appendSites($channelNode, $sites)
    {
        foreach ($sites as $record) {
            $site = $record->toArray();
            $link = AppRouter::getObjectUrl($site, "siteDetails", true);
            $item = new XmlElement("item");
            $channelNode->appendChild($item);
            $item->addProperty('title', utf8_htmlspecialchars($site['siteTitle']));
            $item->addProperty('link', $link);
            $item->addProperty('description', utf8_htmlspecialchars(utf8_htmlspecialchars(utf8_substr($site['description'], 0, 75))));
            $item->addProperty('pubDate', date('D, j M Y H:i:s O', strtotime($site['creationDate'])));
            $item->addProperty('guid', $link);
        }
    }

    /** Document RSS et son canal */
    private function channel($title, $link, $description)
    {
        $doc = new XmlGenerator();
        $rss = $doc->createElement('rss');
        $doc->appendChild($rss);
        $rss->setAttribute('version', '2.0');
        $channel = new XmlElement('channel');
        $rss->appendChild($channel);
        $channel->addProperty('title', $title);
        $channel->addProperty('link', $link);
        $channel->addProperty('description', $description);
        $channel->addProperty('language', Lang::current() === 'en' ? 'en-gb' : (Lang::current() === 'fr' ? 'fr-fr' : Lang::current()));
        $channel->addProperty('lastBuildDate', date('D, j M Y H:i:s O'));
        $channel->addProperty('generator', 'RSS Generator');
        return array($doc, $channel);
    }

    private function output($doc)
    {
        $this->set("doc", $doc);
        $this->viewClass = "XmlView";
    }

    function newsAction()
    {
        if (!Config::get("rssNewsEnabled")) {
            $this->return404();
        }
        list($doc, $channel) = $this->channel(sprintf(_t('rss_news_title'), Config::get('siteTitle')),
            Config::get('siteRootUrl') . AppRouter::getRewrittedUrl('/site/news', false), _t('rss_news_description'));
        $this->appendSites($channel, $this->siteList->getNewValidatedSites());
        $this->output($doc);
    }

    /** Flux d'une catégorie ou d'une fiche : page introuvable si son réglage est coupé ou si elle n'existe pas */
    private function openFeed($setting, Model $model, $id)
    {
        Config::get($setting) || $this->return404();
        $record = $model->findByPk($id);
        empty($record) && $this->return404();
        return $record;
    }

    function categoryAction($categoryId)
    {
        $category = $this->openFeed("rssCategoriesEnabled", $this->category, $categoryId)->toArray();
        $name = utf8_htmlspecialchars(Lang::categoryName($category));
        list($doc, $channel) = $this->channel($name, AppRouter::getObjectUrl($category, "category", true), _t('Category') . ' ' . $name);
        $this->appendSites($channel, $this->siteList->getValidatedSitesInCategory($categoryId));
        $this->output($doc);
    }

    function siteAction($siteId)
    {
        $site = $this->openFeed("rssSitesEnabled", $this->site, $siteId);
        $this->site->attachParents($site);
        $title = utf8_htmlspecialchars($site['siteTitle']);
        list($doc, $channel) = $this->channel($title, AppRouter::getObjectUrl($site, "siteDetails", true), _t('Site') . ' ' . $title);
        $this->appendSites($channel, array($site));
        $this->output($doc);
    }
}
