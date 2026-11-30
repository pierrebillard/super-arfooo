<?php
/**
 * Super Arfooo - Logo d'une fiche
 *
 * Formats acceptés : PNG, JPG/JPEG, WebP (contrôle du contenu réel, pas de l'extension).
 * Le logo est redimensionné (512 px maximum), la transparence est conservée,
 * puis il est enregistré en WebP dans uploads/logos/.
 */
class SiteLogo
{
    const FIELD = 'logo';
    const MAX_BYTES = 2097152;   // 2 Mo
    const MAX_SIZE = 512;        // côté le plus long, en pixels
    const MIN_SIZE = 32;

    private static $types = array(
        'image/png'  => 'png',
        'image/jpeg' => 'jpeg',
        'image/webp' => 'webp',
    );

    public static function dir()
    {
        return CODE_ROOT_DIR . 'uploads/logos/';
    }

    public static function url($fileName)
    {
        return AppRouter::getResourceUrl('/uploads/logos/' . $fileName);
    }

    /**
     * Vérifie le fichier envoyé, sans rien enregistrer.
     * Retourne null si aucun fichier n'a été envoyé, sinon les infos utiles.
     * Lève une Exception (message à traduire) si le fichier est refusé.
     */
    public static function validateUpload()
    {
        if (empty($_FILES[self::FIELD]) || $_FILES[self::FIELD]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[self::FIELD];

        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
            || $file['size'] > self::MAX_BYTES) {
            throw new Exception('logo_error_too_big');
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new Exception('logo_error_upload');
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = (string) finfo_file($finfo, $file['tmp_name']);
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset(self::$types[$info['mime']]) || ($mime !== '' && $mime !== $info['mime'])) {
            throw new Exception('logo_error_format');
        }
        if ($info[0] < self::MIN_SIZE || $info[1] < self::MIN_SIZE) {
            throw new Exception('logo_error_too_small');
        }

        return array('tmp' => $file['tmp_name'], 'type' => self::$types[$info['mime']]);
    }

    /**
     * Redimensionne, convertit en WebP et rattache le logo à la fiche.
     * Ne sauvegarde pas la fiche : l'appelant le fait.
     */
    public static function store(array $upload, $site)
    {
        $fileName = self::storeFile($upload, $site->siteId);
        self::delete($site);
        $site->logoSrc = $fileName;
    }

    /**
     * Enregistre le logo et retourne son nom de fichier, sans toucher à la fiche
     * (utilisé pour une modification en attente de modération).
     */
    public static function storeFile(array $upload, $siteId)
    {
        $loader = 'imagecreatefrom' . $upload['type'];
        $src = @$loader($upload['tmp']);
        if (!$src) {
            throw new Exception('logo_error_format');
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $ratio = min(1, self::MAX_SIZE / max($w, $h));
        $nw = max(1, (int) round($w * $ratio));
        $nh = max(1, (int) round($h * $ratio));

        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $dir = self::dir();
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $fileName = (int) $siteId . '-' . bin2hex(random_bytes(6)) . '.webp';
        if (!imagewebp($dst, $dir . $fileName, 85)) {
            throw new Exception('logo_error_upload');
        }

        return $fileName;
    }

    /** Supprime un fichier de logo par son nom (logo en attente refusé, par exemple). */
    public static function deleteFile($fileName)
    {
        if ($fileName) {
            $path = self::dir() . basename($fileName);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * Supprime le fichier du logo actuel (ne sauvegarde pas la fiche).
     */
    public static function delete($site)
    {
        if (!empty($site->logoSrc)) {
            $path = self::dir() . basename($site->logoSrc);
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $site->logoSrc = null;
    }
}
