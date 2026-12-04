<?php
/**
 * Super Arfooo - pages écrites dans l'administration : guides, blog et articles invités
 *
 * Écrit en novembre 2026 pour les guides : liste (/guides.html) et guide (/guides/<slug>.html).
 * Version 1.6.0 : la même mécanique sert le blog (/blog/ et /blog/<slug>/) et les articles invités
 * (/articles/ et /articles/<slug>/), écrits par un partenaire de l'annuaire et signés « en partenariat avec ».
 * Les pages s'écrivent dans Annuaire > Guides, Blog, Articles invités (admin/controllers/GuideController.php).
 * Sans page publiée, la liste d'une sorte est introuvable ; une page en brouillon ou inconnue aussi.
 * Le texte, nettoyé à l'enregistrement (HtmlFilter::getArticleHtml), arrive échappé au gabarit comme toute
 * variable et y est rendu avec |htmlspecialchars_decode, comme les mentions légales.
 */

class GuideController extends AppController
{
    /** Pages de la même sorte citées en bas d'une page */
    const OTHERS = 5;

    /** Adresses et textes de chaque sorte de page : GuideModel::SECTIONS */
    const SECTIONS = GuideModel::SECTIONS;

    /** Adresse publique de la liste d'une sorte (GuideModel::listUrl, aussi utilisée par l'administration) */
    static function listUrl($kind, $lang = null)
    {
        return GuideModel::listUrl($kind, $lang);
    }

    /** Adresse publique d'une page d'après sa sorte et la fin de son adresse (sous le préfixe de $lang) */
    static function pageUrl($kind, $slug, $lang = null)
    {
        return GuideModel::pageUrl($kind, $slug, $lang);
    }

    function indexAction()
    {
        $this->showList('guide');
    }

    function showAction($slug = '')
    {
        $this->showPage('guide', $slug);
    }

    function blogAction()
    {
        $this->showList('blog');
    }

    function blogShowAction($slug = '')
    {
        $this->showPage('blog', $slug);
    }

    function articlesAction()
    {
        $this->showList('article');
    }

    function articleShowAction($slug = '')
    {
        $this->showPage('article', $slug);
    }

    /** Textes d'une sorte de page (titre de la liste, fil d'Ariane, liens...), lus dans le fichier de langue */
    private static function labels($kind)
    {
        $p = self::SECTIONS[$kind]['lang'];
        $labels = array();
        foreach (array('html_title', 'meta_description', 'arbo', 'h1', 'intro', 'read', 'others', 'all') as $key) {
            $labels[$key] = _t($p . 'Section_' . $key);
        }
        return $labels;
    }

    /**
     * Blog et articles : une seule adresse par page, celle qui finit par « / ». Arrivé sans la barre finale
     * (/blog, /articles/mon-article), le visiteur est envoyé sur la bonne adresse (301), requête comprise.
     */
    private function requireTrailingSlash($kind, $url)
    {
        $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        if ($kind !== 'guide' && $path !== '' && substr($path, -1) !== '/' && substr($url, -1) === '/') {
            $query = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
            $this->redirect($this->siteOrigin() . $url . ($query !== '' ? '?' . $query : ''), 301);
        }
    }

    /**
     * Rien de publié à cette adresse : un annuaire aux adresses libres peut avoir une catégorie nommée « blog » ou
     * « articles » (/blog/, /articles/sous-categorie/), créée avant la 1.6.0. Elle reste joignable tant qu'aucune page
     * de cette sorte n'est publiée : l'adresse est rendue à la catégorie, qui répond 404 si elle n'existe pas.
     */
    private function notFound($kind, $path)
    {
        if ($kind !== 'guide' && Config::get("advancedUrlRewritingEnabled")) {
            FrontController::getInstance()->dispatch('/site/category//' . str_replace('/', "\\", $path));
            exit;
        }
        return $this->return404();
    }

    private function showList($kind)
    {
        $guides = $this->guide->getPublished($kind);
        if (!$guides) {
            return $this->notFound($kind, $kind === 'blog' ? 'blog' : 'articles');
        }
        $this->requireTrailingSlash($kind, self::listUrl($kind));
        $origin = $this->siteOrigin();
        foreach ($guides as &$g) {
            $g['url'] = self::pageUrl($kind, $g['slug']);
            $g['image'] = self::absoluteUrl((string) $g['imageSrc'], $origin);
            list($g['imageWidth'], $g['imageHeight']) = self::imageSize((string) $g['imageSrc']);
            $g['dateIso'] = self::isoDate($g['publishDate']);
            $g['dateText'] = self::longDate($g['publishDate']);
        }
        unset($g);
        $this->viewFile = "index";
        $this->set("guides", $guides);
        $this->set("kind", $kind);
        $this->set("section", self::labels($kind));
        $this->set("sectionUrl", self::listUrl($kind));
        $this->set("canonicalUrl", $origin . self::listUrl($kind));
        // Liste dans les langues qui ont au moins une page de cette sorte (hreflang et sélecteur de langue)
        $alternates = array();
        foreach ($this->guide->languagesWithPublished($kind) as $lang) {
            $alternates[$lang] = $origin . self::listUrl($kind, $lang);
        }
        $this->set("languageAlternates", $alternates);
    }

    private function showPage($kind, $slug)
    {
        $guide = $this->guide->findPublishedBySlug($slug, $kind);
        if (!$guide) {
            return $this->notFound($kind, ($kind === 'blog' ? 'blog/' : 'articles/') . $slug);
        }
        // Une page n'existe que dans sa langue (1.7.0) : demandée sous le préfixe d'une autre, renvoi vers son adresse
        $lang = GuideModel::languageOf($guide);
        if ($lang !== Lang::current()) {
            $this->redirect($this->siteOrigin() . self::pageUrl($kind, $guide->slug, $lang), 301);
        }
        $this->requireTrailingSlash($kind, self::pageUrl($kind, $guide->slug));
        $origin = $this->siteOrigin();
        $pageUrl = $origin . self::pageUrl($kind, $guide->slug);
        // hreflang : seulement entre la page et ses traductions (page d'origine et pages qui la traduisent)
        $this->set("languageAlternates", $this->guide->translationsOf($guide));
        $image = self::absoluteUrl((string) $guide->imageSrc, $origin);
        list($imageWidth, $imageHeight) = self::imageSize((string) $guide->imageSrc);

        // Tableaux dans un cadre qui défile de côté sur un petit écran (posé à l'affichage : le texte enregistré,
        // repris par l'éditeur, reste sans ce cadre)
        $html = preg_replace(array('#<table\b#i', '#</table>#i'),
            array('<div class="guide-table"><table', '</table></div>'), (string) $guide->content);

        $others = array();
        foreach ($this->guide->getPublished($kind) as $g) {
            if ((int) $g['guideId'] !== (int) $guide->guideId && count($others) < self::OTHERS) {
                $others[] = array('title' => $g['title'], 'url' => self::pageUrl($kind, $g['slug']));
            }
        }

        $updated = !empty($guide->updateDate) && !empty($guide->publishDate)
            && substr($guide->updateDate, 0, 10) > substr($guide->publishDate, 0, 10);
        $this->viewFile = "show";
        $this->set("kind", $kind);
        $this->set("section", self::labels($kind));
        $this->set("sectionUrl", self::listUrl($kind));
        $this->set("guide", array(
            'title' => $guide->title,
            'slug' => $guide->slug,
            'intro' => $guide->intro,
            'authorName' => $guide->authorName,
            // Article invité : nom du partenaire, affiché sous le titre (« en partenariat avec »)
            'partnerName' => $kind === 'article' ? (string) $guide->partnerName : '',
            'image' => $image,
            'imageWidth' => $imageWidth,
            'imageHeight' => $imageHeight,
            'dateIso' => self::isoDate($guide->publishDate),
            'dateText' => self::longDate($guide->publishDate),
            'updatedIso' => $updated ? self::isoDate($guide->updateDate) : '',
            'updatedText' => $updated ? self::longDate($guide->updateDate) : '',
        ));
        $this->set("guideHtml", $html);
        $this->set("guideDescription", self::description($guide));
        $this->set("otherGuides", $others);
        $this->set("canonicalUrl", $pageUrl);
        $this->set("guideJsonLd", $this->jsonLd($kind, $guide, $pageUrl, $image));
    }

    /** Description de la page : celle saisie, sinon le début du chapô, sinon le début du texte */
    private static function description($guide)
    {
        $text = trim((string) $guide->metaDescription);
        if ($text === '') {
            // Balises du texte remplacées par une espace : « <h2>Partie</h2><p>Texte</p> » donne « Partie Texte »
            $source = trim((string) $guide->intro) !== '' ? (string) $guide->intro
                : preg_replace('/<[^>]*>/', ' ', (string) $guide->content);
            $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode($source, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if (mb_strlen($text) > 160) {
                $cut = mb_substr($text, 0, 157);
                $space = mb_strrpos($cut, ' ');
                $text = rtrim($space > 100 ? mb_substr($cut, 0, $space) : $cut, " ,;:.") . '...';
            }
        }
        return $text;
    }

    /** Données structurées Schema.org (article et fil d'Ariane), construites en PHP : json_encode garantit un JSON valable */
    private function jsonLd($kind, $guide, $pageUrl, $image)
    {
        $txt = function ($value) {
            return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        };
        $root = rtrim((string) Config::get('siteRootUrl'), '/') . '/';
        $directory = $txt(Config::get('siteTitle'));
        $publisher = array('@type' => 'Organization', 'name' => $directory, 'url' => $root);

        // Auteur : la personne nommée, sinon, pour un article invité, le partenaire, sinon l'annuaire
        if (trim((string) $guide->authorName) !== '') {
            $author = array('@type' => 'Person', 'name' => $txt($guide->authorName));
        } elseif ($kind === 'article' && trim((string) $guide->partnerName) !== '') {
            $author = array('@type' => 'Organization', 'name' => $txt($guide->partnerName));
            if (trim((string) $guide->partnerUrl) !== '') {
                $author['url'] = (string) $guide->partnerUrl;
            }
        } else {
            $author = $publisher;
        }
        $article = array(
            '@type' => $kind === 'blog' ? 'BlogPosting' : 'Article',
            '@id' => $pageUrl . '#article',
            'headline' => $txt($guide->title),
            'description' => $txt(self::description($guide)),
            'datePublished' => self::isoDate($guide->publishDate),
            // Un brouillon publié après sa dernière modification : la date de publication fait foi
            'dateModified' => self::isoDate(max((string) $guide->updateDate, (string) $guide->publishDate)),
            'author' => $author,
            'publisher' => $publisher,
            'mainEntityOfPage' => array('@type' => 'WebPage', '@id' => $pageUrl),
            'inLanguage' => Lang::current(),
        );
        if ($image !== '') {
            $article['image'] = $image;
        }
        $breadcrumb = array(
            '@type' => 'BreadcrumbList',
            'itemListElement' => array(
                array('@type' => 'ListItem', 'position' => 1, 'name' => $txt(_t('show_arbo_directory')), 'item' => $root),
                array('@type' => 'ListItem', 'position' => 2, 'name' => $txt(_t(self::SECTIONS[$kind]['lang'] . 'Section_arbo')),
                      'item' => $this->siteOrigin() . self::listUrl($kind)),
                array('@type' => 'ListItem', 'position' => 3, 'name' => $txt($guide->title), 'item' => $pageUrl),
            ),
        );
        return json_encode(array('@context' => 'https://schema.org', '@graph' => array($article, $breadcrumb)),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    }

    /** Image de la page en adresse complète (un chemin « /uploads/... » reçoit le domaine de l'annuaire) */
    private static function absoluteUrl($src, $origin)
    {
        if ($src === '') {
            return '';
        }
        return ($src[0] === '/' && substr($src, 0, 2) !== '//') ? $origin . $src : $src;
    }

    /** Largeur et hauteur d'une image rangée dans l'annuaire (« /uploads/... ») : écrites dans la page, elles
        réservent sa place avant son arrivée. Zéro pour une image d'un autre site ou un fichier illisible. */
    private static function imageSize($src)
    {
        if ($src === '' || $src[0] !== '/' || substr($src, 0, 2) === '//' || strpos($src, '..') !== false) {
            return array(0, 0);
        }
        $file = CODE_ROOT_DIR . ltrim((string) parse_url($src, PHP_URL_PATH), '/');
        if (!is_file($file) || !is_readable($file)) {
            return array(0, 0);
        }
        $size = getimagesize($file);
        return $size ? array((int) $size[0], (int) $size[1]) : array(0, 0);
    }

    /** Date au format ISO 8601 (2026-11-27T09:30:00+08:00), vide sans date */
    private static function isoDate($date)
    {
        return !empty($date) ? date('c', strtotime($date)) : '';
    }

    /** Date en toutes lettres : « 27 novembre 2026 » (« November 27, 2026 » en anglais) */
    private static function longDate($date)
    {
        if (empty($date)) {
            return '';
        }
        $t = strtotime($date);
        $months = explode(',', _t('guide_months'));
        $month = isset($months[(int) date('n', $t) - 1]) ? $months[(int) date('n', $t) - 1] : date('m', $t);
        return sprintf(_t('guide_date_pattern'), (int) date('j', $t), $month, (int) date('Y', $t));
    }
}
