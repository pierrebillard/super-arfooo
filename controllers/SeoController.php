<?php
/**
 * Super Arfooo - Fichiers pour les moteurs de recherche : sitemap.xml, robots.txt, clé IndexNow
 * Plan du site et llms.txt existent dans chaque langue active (/en/sitemap.xml, /en/llms.txt) depuis la 1.7.0.
 */
class SeoController extends AppController
{
    /** /sitemap.xml : index des fichiers du plan */
    function sitemapAction()
    {
        $this->output(SeoSitemap::xml('index'), 'application/xml');
    }

    /** /sitemap-pages.xml, /sitemap-categories.xml, /sitemap-geo.xml, /sitemap-sites-N.xml */
    function sitemapPartAction($type = '', $number = '')
    {
        $part = (string) $type . ($number !== '' && $number !== null ? '-' . (int) $number : '');
        if (!preg_match('/^(pages|categories|geo|sites-[1-9][0-9]*)$/', $part)) {
            return $this->return404();
        }
        $xml = SeoSitemap::xml($part);
        if ($xml === null) {
            return $this->return404();
        }
        $this->output($xml, 'application/xml');
    }

    /**
     * /robots.txt (un fichier robots.txt posé à la racine par le propriétaire a la priorité). Un seul, à la racine :
     * /en/robots.txt n'existe pas.
     */
    function robotsAction()
    {
        if (!Lang::isDefault()) {
            return $this->return404();
        }
        $this->output(SeoSitemap::robotsTxt(), 'text/plain');
    }

    /** /llms.txt : présentation de l'annuaire pour les assistants d'IA (un fichier llms.txt posé à la racine l'emporte) */
    function llmsAction()
    {
        $this->output(SeoSitemap::llmsTxt(), 'text/plain');
    }

    /** /<clé>.txt : fichier de vérification IndexNow, seulement si IndexNow est activé */
    function indexNowKeyAction($key = '')
    {
        if (!IndexNow::enabled() || IndexNow::key() === '' || !hash_equals(IndexNow::key(), (string) $key)) {
            return $this->return404();
        }
        $this->output(IndexNow::key(), 'text/plain');
    }

    private function output($body, $type)
    {
        $this->autoRender = false;
        header('Content-Type: ' . $type . '; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=3600');
        echo $body;
    }
}
