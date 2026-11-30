<?php
/**
 * Super Arfooo - administration : plan du site (sitemap.xml), robots.txt et IndexNow
 *
 * Réécrit en novembre 2026.
 */

class Admin_SitemapController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** État du plan du site ; le bouton « Reconstruire » vide son cache */
    function indexAction()
    {
        $rebuilt = false;
        if ($this->validAdminPost()) {
            SeoSitemap::clearCache();
            $rebuilt = true;
        }

        $root = SeoSitemap::root();
        $categoriesTotal = (int) $this->category->getCount();
        $this->set("sitemapUrl", $root . "sitemap.xml");
        $this->set("robotsUrl", $root . "robots.txt");
        $this->set("sitesCount", SeoSitemap::sitesCount());
        $this->set("categoriesListed", count(SeoSitemap::nonEmptyCategoryIds()));
        $this->set("categoriesTotal", $categoriesTotal);
        $this->set("filesCount", count(SeoSitemap::parts()));
        $this->set("inSubfolder", SeoSitemap::basePath() !== '/');
        $this->set("indexNowEnabled", IndexNow::enabled());
        $this->set("indexNowKeyUrl", IndexNow::key() !== '' ? IndexNow::keyLocation() : '');
        $this->set("indexNowPublicHost", IndexNow::isPublicHost());
        $this->set("rebuilt", $rebuilt);
        $this->set("token", $this->adminFormToken());
    }
}
