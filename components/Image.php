<?php
/**
 * Super Arfooo - image à transformer : lecture et écriture en JPEG, PNG, GIF et WebP
 *
 * Réécrit en novembre 2026.
 * Transparence gardée en PNG et en WebP. Messages d'erreur en français (ils étaient en polonais).
 */

class Image
{
    private $width;
    private $height;
    private $path;
    private $jpegQuality = 90;
    private $webpQuality = 82;
    /** @var GdImage */
    public $im;

    public function __construct($srcPath = null)
    {
        if ($srcPath) {
            $this->loadFromFile($srcPath);
        }
    }

    public function setPath($path)
    {
        $this->path = $path;
    }

    public function loadFromFile($path)
    {
        if (!is_file($path)) {
            throw new Exception("Image file not found");
        }
        $loaders = array('jpg' => 'imagecreatefromjpeg', 'jpeg' => 'imagecreatefromjpeg', 'gif' => 'imagecreatefromgif',
                         'png' => 'imagecreatefrompng', 'webp' => 'imagecreatefromwebp');
        $ext = self::extension($path);
        if (!isset($loaders[$ext]) || !function_exists($loaders[$ext])) {
            throw new Exception("Image format not supported");
        }
        $im = @call_user_func($loaders[$ext], $path);
        if (!$im) {
            throw new Exception("Image could not be read");
        }
        $this->keepAlpha($im);
        $this->im = $im;
        $this->width = imagesx($im);
        $this->height = imagesy($im);
    }

    /** Nouvelle image vide (vraies couleurs, transparence possible) */
    public function createNew($width, $height)
    {
        $this->im = imagecreatetruecolor(max(1, (int) $width), max(1, (int) $height));
        $this->keepAlpha($this->im);
        $this->width = imagesx($this->im);
        $this->height = imagesy($this->im);
    }

    /** Enregistre dans le format de l'extension du chemin ; false si le format n'est pas prévu */
    public function saveToFile()
    {
        switch (self::extension($this->path)) {
            case 'jpg':
            case 'jpeg':
                return imagejpeg($this->im, $this->path, $this->jpegQuality);
            case 'gif':
                return imagegif($this->im, $this->path);
            case 'png':
                return imagepng($this->im, $this->path);
            case 'webp':
                return function_exists('imagewebp') && imagewebp($this->im, $this->path, $this->webpQuality);
        }
        return false;
    }

    public function getWidth()
    {
        return $this->width;
    }

    public function getHeight()
    {
        return $this->height;
    }

    private function keepAlpha($im)
    {
        if (imageistruecolor($im)) {
            imagealphablending($im, true);
            imagesavealpha($im, true);
        }
    }

    private static function extension($path)
    {
        return strtolower(pathinfo((string) $path, PATHINFO_EXTENSION));
    }

    /**
     * Fichier JPEG ou PNG de $dir converti en WebP (même nom, extension .webp), l'original supprimé ;
     * GIF et WebP inchangés. Sans prise en charge de WebP par le serveur, le fichier reste dans son format.
     * Sert aux photos des fiches et aux images des catégories.
     * @return string nom du fichier à garder
     */
    public static function convertToWebp($dir, $fileName)
    {
        if (!in_array(self::extension($fileName), array("jpg", "jpeg", "png"), true) || !function_exists("imagewebp")) {
            return $fileName;
        }
        $webp = pathinfo($fileName, PATHINFO_FILENAME) . ".webp";
        if (file_exists($dir . $webp)) {
            return $fileName;
        }
        $image = new Image($dir . $fileName);
        $image->setPath($dir . $webp);
        if (!$image->saveToFile() || !is_file($dir . $webp) || filesize($dir . $webp) === 0) {
            @unlink($dir . $webp);
            return $fileName;
        }
        @unlink($dir . $fileName);
        return $webp;
    }
}
