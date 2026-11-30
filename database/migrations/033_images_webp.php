<?php
/**
 * Super Arfooo - Migration 033 : photos de la galerie et images des catégories déjà en ligne converties en WebP
 *
 * Les nouvelles photos le sont à l'envoi (controllers/PhotoController.php). Ici : chaque photo JPEG ou PNG
 * (et ses réductions s, m, n) devient un fichier .webp du même nom, la base est mise à jour (photos.src,
 * sites.firstGalleryImageSrc, categories.imageSrc), puis l'ancien fichier est supprimé. Un fichier absent ou
 * illisible est laissé tel quel. Sans prise en charge de WebP par le serveur, rien n'est fait.
 * Les GIF ne sont pas convertis (animations).
 *
 * Exécutée par components/Migrator.php, qui fournit $db (MigrationDb) et $prefix.
 */

if (!function_exists('imagewebp') || !function_exists('imagecreatefromjpeg') || !function_exists('imagecreatefrompng')) {
    echo "WebP non disponible sur ce serveur : images laissées dans leur format\n";
    return;
}

$root = dirname(__DIR__, 2) . '/';
$quote = function ($value) {
    return "'" . str_replace(array("\\", "'"), array("\\\\", "\\'"), (string) $value) . "'";
};
$rows = function ($sql) use ($db) {
    $res = $db->sqlQuery($sql);
    $out = array();
    while ($res && ($row = $db->sqlFetchArray($res))) {
        $out[] = $row;
    }
    return $out;
};
// Convertit un fichier ; true si le .webp existe ensuite
$convert = function ($from, $to) {
    if (is_file($to)) {
        return true;
    }
    if (!is_file($from)) {
        return false;
    }
    $ext = strtolower(pathinfo($from, PATHINFO_EXTENSION));
    $im = $ext === 'png' ? @imagecreatefrompng($from) : @imagecreatefromjpeg($from);
    if (!$im) {
        return false;
    }
    if (imageistruecolor($im)) {
        imagealphablending($im, true);
        imagesavealpha($im, true);
    } else {
        imagepalettetotruecolor($im);
        imagesavealpha($im, true);
    }
    $ok = imagewebp($im, $to, 82) && is_file($to) && filesize($to) > 0;
    if (!$ok) {
        @unlink($to);
    }
    return $ok;
};
$isConvertible = function ($name) {
    return (bool) preg_match('/^[A-Za-z0-9._-]+\.(jpe?g|png)$/i', (string) $name);
};

// Photos de la galerie : uploads/images_thumbs/<2 premiers caractères>/<nom> et ses réductions s, m, n
$photos = 0;
foreach ($rows("SELECT photoId, src FROM `{$prefix}photos`") as $photo) {
    $src = $photo['src'];
    if (!$isConvertible($src)) {
        continue;
    }
    $dir = $root . 'uploads/images_thumbs/' . substr($src, 0, 2) . '/';
    $webp = pathinfo($src, PATHINFO_FILENAME) . '.webp';
    if (!$convert($dir . $src, $dir . $webp)) {
        continue;
    }
    foreach (array('s', 'm', 'n') as $prefixLetter) {
        if (is_file($dir . $prefixLetter . $src) && $convert($dir . $prefixLetter . $src, $dir . $prefixLetter . $webp)) {
            @unlink($dir . $prefixLetter . $src);
        }
    }
    $db->sqlQuery("UPDATE `{$prefix}photos` SET src = " . $quote($webp) . " WHERE photoId = " . (int) $photo['photoId']);
    $db->sqlQuery("UPDATE `{$prefix}sites` SET firstGalleryImageSrc = " . $quote($webp) . " WHERE firstGalleryImageSrc = " . $quote($src));
    @unlink($dir . $src);
    $photos++;
}

// Images des catégories : uploads/images_categories/<nom>
$categories = 0;
$dir = $root . 'uploads/images_categories/';
foreach ($rows("SELECT categoryId, imageSrc FROM `{$prefix}categories` WHERE imageSrc <> ''") as $category) {
    $src = $category['imageSrc'];
    if (!$isConvertible($src)) {
        continue;
    }
    $webp = pathinfo($src, PATHINFO_FILENAME) . '.webp';
    if (!$convert($dir . $src, $dir . $webp)) {
        continue;
    }
    $db->sqlQuery("UPDATE `{$prefix}categories` SET imageSrc = " . $quote($webp) . " WHERE imageSrc = " . $quote($src));
    @unlink($dir . $src);
    $categories++;
}

echo "photos converties : $photos ; images de catégories converties : $categories\n";
