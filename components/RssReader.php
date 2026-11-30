<?php
/**
 * Super Arfooo - Lecture du flux RSS ou Atom d'un site, affiché sur sa fiche
 *
 * Remplace MagpieRSS (2005), incompatible avec PHP 8 (each(), split() supprimées).
 * Le flux est mis en cache dans cache/ pour la durée réglée (magpieRssCacheMaxAgeDays).
 */
class RssReader
{
    const TIMEOUT = 5;
    const MAX_BYTES = 2097152; // 2 Mo

    /**
     * Retourne array('channel' => array('title', 'link'), 'items' => array(array('title', 'link', 'description'), ...))
     * ou null si le flux est inaccessible ou illisible.
     */
    public static function fetch($url, $maxItems = 5, $cacheDays = 1)
    {
        if (!preg_match('#^https?://#i', (string) $url)) {
            return null;
        }
        $cacheFile = CODE_ROOT_DIR . 'cache/rss_' . md5($url) . '.xml';
        $maxAge = max(1, (int) $cacheDays) * 86400;
        $xml = null;
        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $maxAge) {
            $xml = file_get_contents($cacheFile);
        } else {
            // Lecture par HttpClient : serveurs publics seulement (le flux est donné par le webmaster)
            $client = new HttpClient();
            $r = $client->read($url, array(
                'timeout' => self::TIMEOUT,
                'redirects' => 3,
                'max' => self::MAX_BYTES,
                'userAgent' => 'SuperArfooo-annuaire (lecture du flux RSS de la fiche)',
                'headers' => array('Accept: application/rss+xml, application/atom+xml, application/xml, text/xml'),
            ));
            $xml = ($r['code'] > 0 && $r['code'] < 400) ? $r['body'] : false;
            if (is_string($xml) && $xml !== '') {
                @file_put_contents($cacheFile, $xml);
            } elseif (is_file($cacheFile)) {
                $xml = file_get_contents($cacheFile); // ancienne copie plutôt que rien
            }
        }
        return is_string($xml) ? self::parse($xml, $maxItems) : null;
    }

    public static function parse($xml, $maxItems = 5)
    {
        $prev = libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (!$doc) {
            return null;
        }
        $out = array('channel' => array('title' => '', 'link' => ''), 'items' => array());
        $clean = function ($s) {
            return trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
        };

        if (isset($doc->channel)) { // RSS 2.0
            $out['channel'] = array('title' => $clean($doc->channel->title), 'link' => (string) $doc->channel->link);
            $items = $doc->channel->item;
        } elseif (isset($doc->item)) { // RSS 1.0
            $out['channel'] = array('title' => $clean($doc->channel->title ?? ''), 'link' => '');
            $items = $doc->item;
        } else { // Atom
            $doc->registerXPathNamespace('a', 'http://www.w3.org/2005/Atom');
            $out['channel'] = array('title' => $clean($doc->title), 'link' => self::atomLink($doc));
            $items = $doc->entry;
        }

        foreach ($items as $item) {
            if (count($out['items']) >= $maxItems) {
                break;
            }
            $link = isset($item->link) && (string) $item->link !== '' ? (string) $item->link : self::atomLink($item);
            $desc = isset($item->description) ? $item->description : (isset($item->summary) ? $item->summary : (isset($item->content) ? $item->content : ''));
            $title = $clean($item->title);
            if ($title === '' || !preg_match('#^https?://#i', $link)) {
                continue;
            }
            $out['items'][] = array('title' => $title, 'link' => $link, 'description' => $clean($desc));
        }
        return $out;
    }

    private static function atomLink($node)
    {
        foreach ($node->link as $l) {
            $attrs = $l->attributes();
            if (!isset($attrs['rel']) || (string) $attrs['rel'] === 'alternate') {
                return (string) $attrs['href'];
            }
        }
        return '';
    }
}
