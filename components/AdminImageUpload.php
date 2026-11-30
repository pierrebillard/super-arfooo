<?php
/**
 * Super Arfooo - Image envoyée depuis un formulaire de l'administration (bannière d'un partenaire, image d'un guide)
 *
 * L'administrateur n'a plus besoin d'héberger l'image ailleurs : elle est rangée dans uploads/files/<dossier>/,
 * où aucun script ne s'exécute (uploads/.htaccess), et le champ d'adresse du formulaire reçoit son adresse.
 */
class AdminImageUpload
{
    /** Formats acceptés : images seulement (pas de SVG, qui peut contenir du script) */
    const EXTENSIONS = array("jpg", "jpeg", "gif", "png", "webp");
    const MAX_BYTES = 5242880;

    /**
     * Range l'image envoyée par le champ $field.
     * $subdir : dossier dans uploads/files/ ; $toWebp : JPEG et PNG convertis en WebP (un GIF animé reste un GIF).
     * @return string|false adresse de l'image ('' si aucun fichier n'a été choisi), false si le fichier est refusé
     */
    public static function save($field, $subdir, $toWebp)
    {
        $file = new UploadedFile($field);
        $sent = isset($_FILES[$field]['error']) ? (int) $_FILES[$field]['error'] : UPLOAD_ERR_NO_FILE;
        if ($sent === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        if (!$file->wasUploaded()) {
            return false;
        }
        $file->addFilter("extension", self::EXTENSIONS);
        $file->addFilter("maxSize", self::MAX_BYTES);
        $dir = CODE_ROOT_DIR . 'uploads/files/' . $subdir . '/';
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return false;
        }
        try {
            $file->setSavePath($dir);
            if (!$file->save()) {
                return false;
            }
        } catch (Exception $e) {
            return false;
        }
        $name = $file->fileName;
        // Une vraie image, pas un fichier renommé
        if (@getimagesize($dir . $name) === false) {
            @unlink($dir . $name);
            return false;
        }
        if ($toWebp) {
            $name = Image::convertToWebp($dir, $name);
        }
        return self::url('uploads/files/' . $subdir . '/' . $name);
    }

    /**
     * Adresse d'un fichier de l'annuaire : un chemin depuis la racine (/uploads/...) quand l'annuaire est à la racine
     * du domaine, sinon l'adresse complète
     */
    private static function url($path)
    {
        $root = (string) Config::get("siteRootUrl");
        $base = (string) parse_url($root, PHP_URL_PATH);
        if ($base === '' || $base === '/') {
            return '/' . $path;
        }
        return rtrim($root, '/') . '/' . $path;
    }
}
