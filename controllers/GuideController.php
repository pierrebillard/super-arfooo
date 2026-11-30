<?php
/**
 * Super Arfooo - guides publics : liste (/guides.html) et article (/guides/<slug>.html)
 *
 * Écrit en novembre 2026. Les guides s'écrivent dans Annuaire > Guides (admin/controllers/GuideController.php).
 * Sans guide publié, la liste est introuvable ; un guide en brouillon ou inconnu aussi.
 * Le texte, nettoyé à l'enregistrement (HtmlFilter::getArticleHtml), arrive échappé au gabarit comme toute
 * variable et y est rendu avec |htmlspecialchars_decode, comme les mentions légales.
 */

class GuideController extends AppController
{
    /** Guides cités en bas d'un article */
    const OTHERS = 5;

    function indexAction()
    {
        $guides = $this->guide->getPublished();
        if (!$guides) {
            $this->return404();
        }
        $origin = $this->siteOrigin();
        foreach ($guides as &$g) {
            $g['url'] = AppRouter::getRewrittedUrl("/guide/show/" . $g['slug']);
            $g['image'] = self::absoluteUrl((string) $g['imageSrc'], $origin);
            list($g['imageWidth'], $g['imageHeight']) = self::imageSize((string) $g['imageSrc']);
            $g['dateIso'] = self::isoDate($g['publishDate']);
            $g['dateText'] = self::longDate($g['publishDate']);
        }
        unset($g);
        $this->set("guides", $guides);
        $this->set("canonicalUrl", $this->siteOrigin() . AppRouter::getRewrittedUrl("/guide"));
    }

    function showAction($slug = '')
    {
        $guide = $this->guide->findPublishedBySlug($slug);
        if (!$guide) {
            $this->return404();
        }
        $origin = $this->siteOrigin();
        $pageUrl = $origin . AppRouter::getRewrittedUrl("/guide/show/" . $guide->slug);
        $image = self::absoluteUrl((string) $guide->imageSrc, $origin);
        list($imageWidth, $imageHeight) = self::imageSize((string) $guide->imageSrc);

        // Tableaux dans un cadre qui défile de côté sur un petit écran (posé à l'affichage : le texte enregistré,
        // repris par l'éditeur, reste sans ce cadre)
        $html = preg_replace(array('#<table\b#i', '#</table>#i'),
            array('<div class="guide-table"><table', '</table></div>'), (string) $guide->content);

        $others = array();
        foreach ($this->guide->getPublished() as $g) {
            if ((int) $g['guideId'] !== (int) $guide->guideId && count($others) < self::OTHERS) {
                $others[] = array('title' => $g['title'], 'url' => AppRouter::getRewrittedUrl("/guide/show/" . $g['slug']));
            }
        }

        $updated = !empty($guide->updateDate) && !empty($guide->publishDate)
            && substr($guide->updateDate, 0, 10) > substr($guide->publishDate, 0, 10);
        $this->set("guide", array(
            'title' => $guide->title,
            'slug' => $guide->slug,
            'intro' => $guide->intro,
            'authorName' => $guide->authorName,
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
        $this->set("guideJsonLd", $this->jsonLd($guide, $pageUrl, $image));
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

    /** Données structurées Schema.org (Article et fil d'Ariane), construites en PHP : json_encode garantit un JSON valable */
    private function jsonLd($guide, $pageUrl, $image)
    {
        $txt = function ($value) {
            return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        };
        $root = rtrim((string) Config::get('siteRootUrl'), '/') . '/';
        $directory = $txt(Config::get('siteTitle'));
        $publisher = array('@type' => 'Organization', 'name' => $directory, 'url' => $root);

        $article = array(
            '@type' => 'Article',
            '@id' => $pageUrl . '#article',
            'headline' => $txt($guide->title),
            'description' => $txt(self::description($guide)),
            'datePublished' => self::isoDate($guide->publishDate),
            // Un brouillon publié après sa dernière modification : la date de publication fait foi
            'dateModified' => self::isoDate(max((string) $guide->updateDate, (string) $guide->publishDate)),
            'author' => trim((string) $guide->authorName) !== ''
                ? array('@type' => 'Person', 'name' => $txt($guide->authorName))
                : $publisher,
            'publisher' => $publisher,
            'mainEntityOfPage' => array('@type' => 'WebPage', '@id' => $pageUrl),
            'inLanguage' => Config::get('language') === 'en' ? 'en' : 'fr',
        );
        if ($image !== '') {
            $article['image'] = $image;
        }
        $breadcrumb = array(
            '@type' => 'BreadcrumbList',
            'itemListElement' => array(
                array('@type' => 'ListItem', 'position' => 1, 'name' => $txt(_t('show_arbo_directory')), 'item' => $root),
                array('@type' => 'ListItem', 'position' => 2, 'name' => $txt(_t('guideIndex_arbo')),
                      'item' => $this->siteOrigin() . AppRouter::getRewrittedUrl("/guide")),
                array('@type' => 'ListItem', 'position' => 3, 'name' => $txt($guide->title), 'item' => $pageUrl),
            ),
        );
        return json_encode(array('@context' => 'https://schema.org', '@graph' => array($article, $breadcrumb)),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    }

    /** Image du guide en adresse complète (un chemin « /uploads/... » reçoit le domaine de l'annuaire) */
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
