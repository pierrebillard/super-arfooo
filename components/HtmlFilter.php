<?php
/**
 * Super Arfooo - nettoyage du HTML tapé par un webmaster ou un administrateur (descriptions en HTML), par la
 * bibliothèque HTML Purifier (components/htmlpurifier, licence LGPL)
 *
 * Réécrit en novembre 2026.
 */
class HtmlFilter
{
    /**
     * HTML réduit aux balises et aux propriétés CSS permises ; tout le reste (scripts, événements, styles
     * non prévus) est retiré. Les liens peuvent s'ouvrir dans un nouvel onglet (target="_blank").
     * @param string $allowedTags liste au format de HTML Purifier : « p,b,a[href|target],ul,li »
     * @param string|array $allowedCssProperties propriétés CSS permises dans l'attribut style
     */
    public static function getFilteredHtml($html, $allowedTags, $allowedCssProperties)
    {
        $config = self::config($allowedTags, $allowedCssProperties);
        // Liens écrits dans une description en HTML : toujours en nofollow, y compris pour une offre payante (un
        // paiement n'achète jamais un lien). Les liens suivis d'une fiche sont ses liens profonds, champs à part,
        // limités par les paliers de longueur. Appliqué aussi aux fiches déjà en ligne : le filtre repasse à l'affichage.
        $config->set('HTML.Nofollow', true);
        return (new HTMLPurifier($config))->purify($html);
    }

    /**
     * Texte d'un guide (Annuaire > Guides), écrit par l'administrateur : intertitres h2 à h4 (le h1 est le titre
     * du guide), paragraphes, listes, citations, tableaux, images et liens. Scripts, cadres (iframe), objets,
     * formulaires et attributs d'événement (onclick...) sont retirés, comme toute balise absente de la liste.
     * Les liens restent suivis : c'est l'annuairiste qui les écrit ; il peut poser lui-même rel="nofollow".
     */
    public static function getArticleHtml($html)
    {
        $config = self::config(
            'p,br,h2,h3,h4,strong,b,em,i,u,s,sub,sup,code,pre,hr,blockquote,ul,ol,li,span,'
            . 'a[href|title|target|rel],img[src|alt|title|width|height],'
            . 'table[summary],caption,thead,tbody,tfoot,tr,th[colspan|rowspan|scope|abbr],td[colspan|rowspan]',
            'text-align'
        );
        $config->set('Attr.AllowedRel', 'nofollow,noopener,noreferrer,sponsored,ugc');
        return trim((new HTMLPurifier($config))->purify((string) $html));
    }

    /** Réglages communs : balises et propriétés CSS permises, liens en nouvel onglet possibles, cache des définitions */
    private static function config($allowedTags, $allowedCssProperties)
    {
        require_once(Config::get('COMPONENTS_PATH') . 'htmlpurifier/library/HTMLPurifier.auto.php');

        $config = HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Allowed', $allowedTags);
        $config->set('CSS.AllowedProperties', $allowedCssProperties);
        $config->set('Attr.AllowedFrameTargets', '_blank');

        // Définitions gardées dans cache/htmlpurifier (fermé au navigateur) ; sans dossier, pas de cache
        $cacheDir = CODE_ROOT_DIR . 'cache/htmlpurifier';
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }
        if (is_dir($cacheDir) && is_writable($cacheDir)) {
            $config->set('Cache.SerializerPath', $cacheDir);
        } else {
            $config->set('Cache.DefinitionImpl', null);
        }
        return $config;
    }
}
