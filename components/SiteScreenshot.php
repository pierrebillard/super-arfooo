<?php
/**
 * Super Arfooo - Capture d'écran d'un site avec Chrome ou Chromium en mode invisible
 *
 * Remplace les anciens services de miniatures (fermés). Aucun service extérieur :
 * le navigateur tourne sur notre serveur.
 * Chemin du navigateur : réglage "screenshotBrowserPath", sinon détection automatique.
 *
 * Seule une adresse publique est capturée : l'adresse de la fiche est d'abord lue par HttpClient, qui refuse
 * les adresses internes (127.0.0.1, réseau local, 169.254.169.254) à chaque redirection, et c'est l'adresse
 * d'arrivée qui est donnée au navigateur. Limite connue : une page publique peut encore, par un script, faire
 * charger au navigateur une adresse interne ; seul un pare-feu sortant sur le serveur l'empêche tout à fait.
 */
class SiteScreenshot
{
    const WIDTH = 1280;
    const HEIGHT = 960;
    const THUMB_WIDTH = 640;
    const THUMB_HEIGHT = 480;
    const TIMEOUT = 25; // secondes

    public static function browserPath()
    {
        // Config::get() ignore la valeur par défaut et alerte si le réglage n'existe pas
        $all = Config::getAll();
        $configured = isset($all['screenshotBrowserPath']) ? $all['screenshotBrowserPath'] : null;
        $candidates = $configured ? array($configured) : array(
            'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
            '/usr/bin/chromium',
            '/usr/bin/chromium-browser',
            '/usr/bin/google-chrome',
            '/snap/bin/chromium',
        );
        foreach ($candidates as $path) {
            // Sans avertissement : chez un hébergeur qui borne PHP à certains dossiers (open_basedir), regarder
            // /usr/bin/chromium en déclenche un, et la tâche planifiée s'arrêtait là à chaque passage. Un dossier
            // interdit vaut « pas de navigateur ici ».
            if ($path && @is_file($path)) {
                return $path;
            }
        }
        return null;
    }

    public static function isAvailable()
    {
        return function_exists('exec') && self::browserPath() !== null;
    }

    /**
     * Capture $url et écrit une miniature JPEG dans $destination.
     * Retourne true si la capture a réussi.
     */
    public static function capture($url, $destination)
    {
        // Seules les adresses http(s) déjà valides sont capturées
        if (!preg_match('#^https?://[a-z0-9\-]+(\.[a-z0-9\-]+)+(:[0-9]+)?(/[^\s"\'<>]*)?$#i', (string) $url)) {
            return false;
        }
        $browser = self::browserPath();
        if (!$browser || !function_exists('exec')) {
            return false;
        }
        $url = self::publicTarget($url);
        if ($url === null) {
            return false;
        }

        $tmpDir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'arfooo-shot-' . bin2hex(random_bytes(4));
        @mkdir($tmpDir, 0700, true);
        $png = $tmpDir . DIRECTORY_SEPARATOR . 'shot.png';

        $args = array(
            '--headless=new', '--disable-gpu', '--hide-scrollbars', '--mute-audio',
            '--no-first-run', '--no-default-browser-check', '--disable-extensions',
            '--user-data-dir=' . $tmpDir . DIRECTORY_SEPARATOR . 'profile',
            '--window-size=' . self::WIDTH . ',' . self::HEIGHT,
            '--virtual-time-budget=5000',
            '--timeout=' . (self::TIMEOUT * 1000),
            '--screenshot=' . $png,
        );
        if (DIRECTORY_SEPARATOR === '/') {
            // Sur le serveur Linux, Chromium tourne sous l'utilisateur web
            $args[] = '--no-sandbox';
        }
        $cmd = escapeshellarg($browser);
        foreach ($args as $arg) {
            $cmd .= ' ' . escapeshellarg($arg);
        }
        $cmd .= ' ' . escapeshellarg($url) . ' 2>&1';

        @exec($cmd, $output, $code);

        $ok = false;
        if (is_file($png) && filesize($png) > 0) {
            $src = @imagecreatefrompng($png);
            if ($src) {
                $dst = imagecreatetruecolor(self::THUMB_WIDTH, self::THUMB_HEIGHT);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, self::THUMB_WIDTH, self::THUMB_HEIGHT, imagesx($src), imagesy($src));
                $ok = imagejpeg($dst, $destination, 82);
            }
        }
        self::removeDir($tmpDir);
        return $ok;
    }

    /** Largeur de la petite version d'une capture : deux fois celle de la vignette d'une ligne de liste (168 px) */
    const SMALL_WIDTH = 336;

    /** Fichier de la petite version d'une capture (12.jpg donne 12-s.jpg) */
    public static function smallPath($jpg)
    {
        return preg_replace('/\.jpg$/', '-s.jpg', (string) $jpg);
    }

    /**
     * Petite version d'une capture, pour les listes : une ligne de liste affiche la vignette en 168 px de
     * large, et lui servir la capture entière (640 x 480, près de 40 Ko) triple le poids d'une page de
     * vingt fiches. Faite si elle manque ou si la capture a été refaite depuis.
     * Retourne true si la petite version existe et est à jour.
     */
    public static function makeSmall($jpg)
    {
        $small = self::smallPath($jpg);
        clearstatcache(true, $small);
        if (!is_file($jpg)) {
            return false;
        }
        if (is_file($small) && filemtime($small) >= filemtime($jpg)) {
            return true;
        }
        $info = @getimagesize($jpg);
        if (!$info || $info[0] <= self::SMALL_WIDTH || !function_exists('imagecreatefromstring')) {
            return false;
        }
        $src = @imagecreatefromstring((string) @file_get_contents($jpg));
        if (!$src) {
            return false;
        }
        $height = max(1, (int) round(imagesy($src) * self::SMALL_WIDTH / imagesx($src)));
        $dst = imagecreatetruecolor(self::SMALL_WIDTH, $height);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, self::SMALL_WIDTH, $height, imagesx($src), imagesy($src));
        // Écrite à côté puis renommée : une page servie au même moment ne lit jamais un fichier à moitié écrit
        $tmp = $small . "." . getmypid() . ".tmp";
        $ok = @imagejpeg($dst, $tmp, 80) && @rename($tmp, $small);
        if (!$ok) {
            @unlink($tmp);
        }
        return $ok;
    }

    /**
     * Adresse à capturer : celle où mène $url après ses redirections, toutes publiques. Null si l'adresse ou
     * l'une de ses redirections vise le serveur lui-même ou un réseau interne, ou si le site ne répond pas.
     */
    public static function publicTarget($url)
    {
        if (!HttpClient::isPublicUrl($url)) {
            return null;
        }
        $client = new HttpClient();
        $answer = $client->read($url, array('body' => false, 'timeout' => 8));
        $final = isset($answer['url']) ? (string) $answer['url'] : '';
        if (empty($answer['code']) || $final === ''
            || !preg_match('#^https?://[a-z0-9\-]+(\.[a-z0-9\-]+)+(:[0-9]+)?(/[^\s"\'<>]*)?$#i', $final)
            || !HttpClient::isPublicUrl($final)) {
            return null;
        }
        return $final;
    }

    private static function removeDir($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }
        @rmdir($dir);
    }
}
