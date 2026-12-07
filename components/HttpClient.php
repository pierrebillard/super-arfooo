<?php
/**
 * Super Arfooo - client HTTP des contrôles de sites (réponse du site, lien retour,
 * titre et description, miniatures, flux RSS)
 *
 * Réécrit en novembre 2026.
 * Seules les adresses http(s) de serveurs publics sont lues. Chaque nom d'hôte est résolu
 * et refusé s'il désigne le réseau interne du serveur (127.0.0.1, 10.x, 192.168.x,
 * 169.254.169.254...). La connexion part ensuite vers l'adresse contrôlée (CURLOPT_RESOLVE),
 * et chaque redirection est contrôlée de la même façon.
 */
class HttpClient
{
    const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36';
    const TIMEOUT = 15;
    const MAX_REDIRECTS = 5;
    const MAX_BYTES = 5242880; // 5 Mo : au-delà, la lecture s'arrête
    /** Réponses d'un site qui refuse le robot de l'annuaire (pare-feu, limite de débit, défi anti-robots) (1.8.4) */
    const BLOCKED_CODES = array(0, 401, 403, 406, 429, 503);
    /** Délai laissé au service de lecture des pages : il ouvre la page dans un vrai navigateur (1.8.4) */
    const READER_TIMEOUT = 45;

    /**
     * La dernière page lue par checkBacklinkOnSite ou readPage a-t-elle été refusée par le site lui-même, et restée
     * illisible même par le service de lecture des pages ? (1.8.4) Une page absente (404) ou un site en panne ne compte pas.
     */
    public $lastReadBlocked = false;
    /** La dernière page lue par readPage est-elle venue du service de lecture des pages ? (1.8.4) */
    public $lastReadViaService = false;

    private static $pageHeaders = array(
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
        'Accept-Language: fr,fr-FR;q=0.9,en;q=0.8',
    );

    /** Adresse http(s) d'un serveur public ? */
    public static function isPublicUrl($url)
    {
        return self::target($url) !== null;
    }

    /**
     * Lit une adresse en suivant ses redirections, chacune contrôlée.
     * Options : method, post, body (false : requête HEAD), redirects, timeout, max (octets), headers, userAgent.
     * @return array code (0 sans réponse), headers (en-têtes bruts de la dernière réponse),
     *               body (false en cas d'échec), url (adresse finale)
     */
    public function read($url, array $options = array())
    {
        $o = $options + array(
            'method' => 'GET', 'post' => '', 'body' => true, 'redirects' => self::MAX_REDIRECTS,
            'timeout' => self::TIMEOUT, 'max' => self::MAX_BYTES, 'headers' => self::$pageHeaders,
            'userAgent' => self::USER_AGENT,
        );
        $url = (string) $url;
        $result = array('code' => 0, 'headers' => '', 'body' => false, 'url' => $url);
        if (!function_exists('curl_init')) {
            return $result;
        }

        for ($hop = 0; $hop <= $o['redirects']; $hop++) {
            $target = self::target($url);
            if ($target === null) {
                return array('code' => 0, 'headers' => '', 'body' => false, 'url' => $url);
            }

            $headers = '';
            $body = '';
            $max = (int) $o['max'];
            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_TIMEOUT => (int) $o['timeout'],
                CURLOPT_CONNECTTIMEOUT => min(10, (int) $o['timeout']),
                CURLOPT_USERAGENT => $o['userAgent'],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_ENCODING => '',
                CURLOPT_HTTPHEADER => $o['headers'],
                CURLOPT_NOBODY => !$o['body'],
                CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$headers) {
                    $headers .= $line;
                    return strlen($line);
                },
                CURLOPT_WRITEFUNCTION => function ($ch, $chunk) use (&$body, $max) {
                    $room = $max - strlen($body);
                    if (strlen($chunk) > $room) {
                        $body .= substr($chunk, 0, max(0, $room));
                        return 0; // arrêt de la lecture, le début est gardé
                    }
                    $body .= $chunk;
                    return strlen($chunk);
                },
            ));
            if (!filter_var($target['host'], FILTER_VALIDATE_IP)) {
                $ip = strpos($target['ip'], ':') !== false ? '[' . $target['ip'] . ']' : $target['ip'];
                curl_setopt($ch, CURLOPT_RESOLVE, array($target['host'] . ':' . $target['port'] . ':' . $ip));
            }
            if ($o['method'] === 'POST' && $hop === 0) {
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $o['post']);
            }

            $ok = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            $next = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);

            $received = $ok !== false || $code > 0;
            $result = array('code' => $code, 'headers' => $headers, 'body' => $received ? $body : false, 'url' => $url);
            if (!in_array($code, array(301, 302, 303, 307, 308), true) || $next === '') {
                return $result;
            }
            $url = $next;
        }
        return $result;
    }

    /**
     * Contenu d'une adresse (en-têtes compris si $header), false en cas d'échec.
     * $canRedirect : suit les redirections (cinq au plus).
     */
    function getSiteContent($url, $header = true, $body = true, $canRedirect = false, $method = "GET", $postData = "")
    {
        $r = $this->read($url, array(
            'method' => $method, 'post' => $postData, 'body' => $body,
            'redirects' => $canRedirect ? self::MAX_REDIRECTS : 0,
        ));
        if ($r['body'] === false) {
            return false;
        }
        return $header ? $r['headers'] . $r['body'] : $r['body'];
    }

    /**
     * Code de réponse final du site (redirections suivies, cinq au plus), 0 s'il ne répond pas
     * ou s'il désigne une adresse interne. Les serveurs qui refusent HEAD sont relus en GET.
     */
    function checkResponseCodeOfSite($url)
    {
        if (!self::isPublicUrl($url)) {
            return 0;
        }
        $code = $this->read($url, array('body' => false, 'headers' => array()))['code'];
        // Toute réponse autre que 200 à la requête légère (HEAD) est vérifiée par une vraie lecture de la page (1.8.5 ;
        // avant, seuls 0, 403 et 405 l'étaient : un 406, 429 ou 503 d'un pare-feu restait affiché comme une erreur)
        if ($code !== 200) {
            $r = $this->read($url, array('headers' => array(), 'max' => 262144));
            $code = $r['code'];
            $body = is_string($r['body']) ? $r['body'] : '';
            $challenge = $code > 0 && $code < 400 && $body !== '' && self::isChallengePage($body);
            if ($code > 200 && $code < 300 && $code !== 204 && trim($body) !== '' && !$challenge) {
                // 202, 203, 206 avec une vraie page (Coveo répond 202) : le site est en ligne (1.8.5)
                $code = 200;
            } elseif ((in_array($code, self::BLOCKED_CODES, true) || $challenge) && $this->readThroughService($url) !== false) {
                // Un site qui refuse le robot de l'annuaire (WordPress.com, Cloudflare...) n'est pas un site en panne :
                // lu par le service de lecture des pages, il répond (1.8.4)
                $code = 200;
            }
        }
        return $code;
    }

    /**
     * Page de contrôle anti-robots (Cloudflare, Akamai, DataDome, WordPress.com...) servie à la place de la vraie page
     */
    public static function isChallengePage($page)
    {
        $page = (string) $page;
        return (bool) preg_match('#<title[^>]*>\s*(Just a moment|Attention Required|Access Denied|Accès refusé|Vérification de sécurité|'
            . 'Security check|Un instant|One moment|DDoS-Guard|Please wait|Checking your browser|403 Forbidden|Forbidden|Captcha)#i', $page)
            || stripos($page, 'cf-challenge') !== false || stripos($page, 'captcha-delivery.com') !== false;
    }

    /**
     * Code HTML d'une page, pour y chercher le badge ou le lien retour (1.8.4). Lue directement d'abord ; si le site
     * refuse le robot de l'annuaire (BLOCKED_CODES ou page de contrôle anti-robots), lue par le service de lecture
     * des pages (réglage pageReaderUrl), qui l'ouvre dans un vrai navigateur ailleurs. false si la page n'est pas
     * lisible ; lastReadBlocked dit alors si c'est le site qui bloque, lastReadViaService d'où vient la page.
     */
    public function readPage($url)
    {
        $this->lastReadBlocked = false;
        $this->lastReadViaService = false;
        if (!self::isPublicUrl($url)) {
            return false;
        }
        $r = $this->read($url);
        $body = $r['body'];
        $challenge = is_string($body) && $r['code'] > 0 && $r['code'] < 400 && self::isChallengePage($body);
        if (!in_array($r['code'], self::BLOCKED_CODES, true) && !$challenge) {
            return $body;
        }
        $html = $this->readThroughService($url);
        if ($html !== false) {
            $this->lastReadViaService = true;
            return $html;
        }
        $this->lastReadBlocked = true;
        return false;
    }

    /**
     * Page lue par le service de lecture des pages (réglage pageReaderUrl, « [url] » remplacé par l'adresse encodée,
     * sinon ajoutée à la fin) : son code HTML, ou false si le service n'est pas réglé, ne répond pas ou renvoie une
     * erreur ou une page de contrôle anti-robots (1.8.4)
     */
    private function readThroughService($url)
    {
        $service = trim((string) Config::get('pageReaderUrl'));
        if ($service === '' || !self::isPublicUrl($url)) {
            return false;
        }
        $address = stripos($service, '[url]') !== false
            ? str_ireplace('[url]', rawurlencode((string) $url), $service)
            : $service . rawurlencode((string) $url);
        $r = $this->read($address, array('redirects' => 0, 'timeout' => self::READER_TIMEOUT));
        if ($r['code'] !== 200 || !is_string($r['body']) || trim($r['body']) === '' || self::isChallengePage($r['body'])) {
            return false;
        }
        return $r['body'];
    }

    /**
     * La page $url contient-elle un lien vers l'annuaire ($backlink, son adresse racine) ?
     * Un lien en http, en https ou sans protocole (//annuaire.fr/), avec ou sans « www. », compte. Une page entière
     * en nofollow (balise meta robots) ne compte pas.
     */
    function checkBacklinkOnSite($url, $backlink)
    {
        // (l'ancienne expression « http(s) » refusait toute page en http)
        if (!preg_match('#^https?://.+#i', (string) $url)) {
            return false;
        }
        // Lue directement, ou par le service de lecture des pages quand le site refuse le robot de l'annuaire (1.8.4)
        $content = $this->readPage($url);
        if (!$content) {
            return false;
        }
        if (preg_match('#<meta\b(?=[^>]*\bname\s*=\s*["\']?(?:robots|googlebot)\b)(?=[^>]*nofollow)[^>]*>#i', $content)) {
            return false;
        }

        $root = preg_replace('#^https?://(www\.)?#i', '', rtrim((string) $backlink, '/'));
        if ($root === '') {
            return false;
        }
        return (bool) preg_match('#href\s*=\s*["\']?(?:https?:)?//(www\.)?' . preg_quote($root, '#') . '(?![\w.-])#i', $content);
    }

    /**
     * Titre, description, auteur et type de contenu d'une page ; avec $withText, aussi son premier
     * titre (h1) et son texte lisible, pour proposer une catégorie. Valeurs vides si la page
     * est illisible, en erreur ou remplacée par un contrôle anti-robots.
     */
    function getMetaValues($url, $withText = false)
    {
        $resultSet = array('title' => '', 'description' => '', 'author' => '', 'content-type' => '');
        $url = (string) $url;
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        $r = $this->read($url);
        $page = $r['body'];
        if (!$page || $r['code'] >= 400) {
            return $resultSet;
        }
        // Page de contrôle anti-robots (Cloudflare, Akamai, DataDome...) servie à la place de l'accueil
        if (self::isChallengePage($page)) {
            return $resultSet;
        }

        // Jeu de caractères : celui qu'annonce le serveur passe d'abord (astrotheme.fr déclare utf-8 dans sa page
        // mais envoie de l'ISO-8859-1 : son titre accentué devenait illisible et la réponse JSON se vidait),
        // puis <meta charset="..."> (HTML5) ou l'ancienne forme content-type
        $charset = 'UTF-8';
        // Après une redirection, plusieurs blocs d'en-têtes se suivent : le dernier est celui de la page lue
        if (preg_match_all('#^content-type:[^\r\n]*charset=["\']?([\w-]+)#im', (string) ($r['headers'] ?? ''), $all) && $all[1]) {
            $charset = end($all[1]);
        } elseif (preg_match('#<meta[^>]+charset=["\']?([\w-]+)#i', $page, $m) || preg_match('#charset=([\w-]+)#i', $page, $m)) {
            $charset = $m[1];
        }
        if (strcasecmp($charset, 'UTF-8') !== 0) {
            $converted = @mb_convert_encoding($page, 'UTF-8', $charset);
            if ($converted !== false) {
                $page = $converted;
            }
        }
        // Page annoncée en UTF-8 qui n'en est pas : lue comme Windows-1252, le codage des vieux sites français
        if (!mb_check_encoding($page, 'UTF-8')) {
            $page = mb_convert_encoding($page, 'UTF-8', 'Windows-1252');
        }

        $decode = function ($s) {
            return html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        };
        if (preg_match('#<title[^>]*>(.*?)</title>#si', $page, $m)) {
            $resultSet['title'] = $decode(trim($m[1]));
        }
        // Balises meta, fermées ou non, valeurs entre guillemets doubles ou simples
        preg_match_all('#<meta\s+([^>]+?)/?>#i', $page, $metas);
        foreach ($metas[1] as $attrs) {
            $name = preg_match('#(?:name|http-equiv)\s*=\s*(["\'])(.+?)\1#i', $attrs, $m) ? strtolower($m[2]) : '';
            $content = preg_match('#content\s*=\s*(["\'])(.*?)\1#i', $attrs, $m) ? $m[2] : '';
            if ($name !== '' && $content !== '' && isset($resultSet[$name])) {
                $resultSet[$name] = $decode($content);
            }
        }

        // Pour la détection de la catégorie : premier titre et texte lisible (non renvoyés au navigateur)
        if ($withText) {
            $resultSet['h1'] = preg_match('#<h1[^>]*>(.*?)</h1>#si', $page, $m) ? trim($decode(strip_tags($m[1]))) : '';
            $bodyHtml = preg_match('#<body\b[^>]*>(.*)#si', $page, $m) ? $m[1] : $page;
            $resultSet['text'] = CategoryDetector::htmlToText($bodyHtml);
            // Page presque vide dont le titre n'est que le nom de domaine (redirection en JavaScript,
            // domaine parqué) : ses quelques mots ne disent rien de l'activité du site
            $bareTitle = strtolower(preg_replace('#^www\.#', '', trim($resultSet['title'])));
            if (mb_strlen($resultSet['text'], 'UTF-8') < 200 && $resultSet['description'] === ''
                && ($bareTitle === '' || $bareTitle === preg_replace('#^www\.#', '', $host))) {
                $resultSet['text'] = '';
                $resultSet['h1'] = '';
            }
        }
        return $resultSet;
    }

    /**
     * Hôte, port et adresse IP contrôlée d'une adresse http(s) dont toutes les adresses sont publiques ;
     * null sinon (adresse mal formée, hôte inconnu, réseau interne)
     */
    private static function target($url)
    {
        $parts = parse_url((string) $url);
        $scheme = isset($parts['scheme']) ? strtolower($parts['scheme']) : '';
        if (!$parts || empty($parts['host']) || ($scheme !== 'http' && $scheme !== 'https')) {
            return null;
        }
        $host = strtolower(trim($parts['host'], '[]'));
        $ips = self::resolve($host);
        if (!$ips) {
            return null;
        }
        foreach ($ips as $ip) {
            if (!self::isPublicIp($ip)) {
                return null;
            }
        }
        return array(
            'host' => $host,
            'port' => isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80),
            'ip' => $ips[0],
        );
    }

    /** Adresses IPv4 puis IPv6 d'un nom d'hôte (l'adresse elle-même si c'en est une) */
    private static function resolve($host)
    {
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return array($host);
        }
        $ips = @gethostbynamel($host) ?: array();
        if (function_exists('dns_get_record')) {
            foreach ((array) @dns_get_record($host, DNS_AAAA) as $record) {
                if (!empty($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
        }
        return array_values(array_unique($ips));
    }

    private static function isPublicIp($ip)
    {
        // Adresse IPv4 écrite en IPv6 (::ffff:127.0.0.1)
        if (stripos($ip, '::ffff:') === 0 && filter_var(substr($ip, 7), FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $ip = substr($ip, 7);
        }
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }
        // 100.64.0.0/10, réseau partagé des opérateurs, que les filtres de PHP laissent passer
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && (ip2long($ip) & 0xFFC00000) === 0x64400000) {
            return false;
        }
        return true;
    }
}
