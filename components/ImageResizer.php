<?php
/**
 * Super Arfooo - réductions d'images (galerie, vignettes) et filigrane
 *
 * Réécrit en novembre 2026.
 */

class ImageResizer
{
    /**
     * Réduit $srcPath vers $dstPath. $proporcion : garde les proportions ; $fixedSize : image exactement de
     * la taille demandée, l'image réduite centrée sur un fond blanc
     */
    function resize($srcPath, $dstPath, $newWidth, $newHeight, $proporcion = true, $fixedSize = false)
    {
        $src = new Image($srcPath);
        $boxWidth = $newWidth = max(1, (int) $newWidth);
        $boxHeight = $newHeight = max(1, (int) $newHeight);
        if ($proporcion) {
            $scale = max($src->getWidth() / $newWidth, $src->getHeight() / $newHeight);
            $newWidth = max(1, (int) floor($src->getWidth() / $scale));
            $newHeight = max(1, (int) floor($src->getHeight() / $scale));
        }

        $dst = new Image();
        if ($fixedSize) {
            $dst->createNew($boxWidth, $boxHeight);
            imagefill($dst->im, 0, 0, imagecolorallocate($dst->im, 255, 255, 255));
        } else {
            $dst->createNew($newWidth, $newHeight);
        }

        // Couleur transparente d'un GIF ou d'un PNG à palette : reprise sur l'image réduite
        $transparent = imagecolortransparent($src->im);
        if ($transparent >= 0 && $transparent < imagecolorstotal($src->im)) {
            $rgb = imagecolorsforindex($src->im, $transparent);
            $color = imagecolorallocate($dst->im, $rgb['red'], $rgb['green'], $rgb['blue']);
            imagefill($dst->im, 0, 0, $color);
            imagecolortransparent($dst->im, $color);
        }

        $x = $fixedSize ? (int) (($boxWidth - $newWidth) / 2) : 0;
        $y = $fixedSize ? (int) (($boxHeight - $newHeight) / 2) : 0;
        imagecopyresampled($dst->im, $src->im, $x, $y, 0, 0, $newWidth, $newHeight, $src->getWidth(), $src->getHeight());
        $dst->setPath($dstPath);
        $dst->saveToFile();
    }

    /** Filigrane (Configurations : image et coin, « t,l » = en haut à gauche) collé sur l'image */
    function addTag($srcPath, $dstPath)
    {
        $tagPath = CODE_ROOT_DIR . "uploads/custom/" . basename((string) Config::get("watermarkImageSrc"));
        if (!is_file($tagPath)) {
            return;
        }
        $src = new Image($srcPath);
        $tag = new Image($tagPath);
        $position = explode(",", (string) Config::get("imageWatermarkPosition") . ",");
        $margin = 5;
        $x = $position[1] == "l" ? $margin : max($src->getWidth() - $tag->getWidth() - $margin, 0);
        $y = $position[0] == "t" ? $margin : max($src->getHeight() - $tag->getHeight() - $margin, 0);
        imagecopyresampled($src->im, $tag->im, $x, $y, 0, 0, $tag->getWidth(), $tag->getHeight(), $tag->getWidth(), $tag->getHeight());
        $src->setPath($dstPath);
        $src->saveToFile();
    }
}
