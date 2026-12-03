<?php
/**
 * Super Arfooo - données structurées de base pour les pages publiques qui n'en ont pas
 *
 * Écrit en décembre 2026. L'accueil, les catégories, les fiches, les villes et les guides décrivent déjà leur
 * contenu (JSON-LD). Les autres pages publiques indexées (offres, contact, mentions légales, à propos, listes,
 * pays...) n'avaient rien : Google et les IA ne savaient pas à quel site elles appartenaient. Cette classe ajoute,
 * avant </head>, une description courte : type de page, titre, description, adresse, site d'appartenance.
 * Rien n'est ajouté à une page qui a déjà son JSON-LD, ni à une page exclue de l'index (noindex).
 */
class PageJsonLd
{
    /** Types de page d'après le chemin de l'adresse canonique (le premier motif qui correspond l'emporte) */
    const TYPES = array(
        '#/contact(\.html)?$#' => 'ContactPage',
        '#/info/about$#' => 'AboutPage',
        '#/(nouveautes|allcategories|top-[a-z]+(-\d+)?)\.html$#' => 'CollectionPage',
        '#/geo(/|$)#' => 'CollectionPage',
        '#/guide/?$#' => 'CollectionPage',
        '#/(blog|articles)/?$#' => 'CollectionPage',
    );

    public static function complete($page)
    {
        $page = (string) $page;
        $head = stristr($page, '</head>', true);
        if ($head === false || stripos($head, 'application/ld+json') !== false || stripos($page, 'application/ld+json') !== false
            || preg_match('#<meta\s+name="robots"\s+content="[^"]*noindex#i', $head)) {
            return $page;
        }
        $get = function ($rx) use ($head) {
            return preg_match($rx, $head, $m) ? trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8')) : '';
        };
        $url = $get('#<link\s+rel="canonical"\s+href="([^"]+)"#i');
        $title = $get('#<title[^>]*>(.*?)</title>#is');
        if ($url === '' || $title === '') {
            return $page;
        }
        $type = 'WebPage';
        $path = (string) parse_url($url, PHP_URL_PATH);
        foreach (self::TYPES as $rx => $t) {
            if (preg_match($rx, $path)) {
                $type = $t;
                break;
            }
        }
        $root = (string) Config::get('siteRootUrl');
        $data = array('@context' => 'https://schema.org', '@type' => $type, '@id' => $url, 'url' => $url, 'name' => $title,
                      'inLanguage' => Config::get('language') === 'en' ? 'en' : 'fr',
                      'isPartOf' => array('@type' => 'WebSite', '@id' => $root . '#site', 'name' => Appearance::brandName(), 'url' => $root));
        $description = $get('#<meta\s+name="description"\s+content="([^"]*)"#i');
        if ($description !== '') {
            $data['description'] = $description;
        }
        if ($type === 'AboutPage' || $type === 'ContactPage') {
            $data['about'] = array('@id' => $root . '#organisation');
        }
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        $pos = stripos($page, '</head>');
        return substr($page, 0, $pos) . '<script type="application/ld+json">' . $json . "</script>\n" . substr($page, $pos);
    }
}
