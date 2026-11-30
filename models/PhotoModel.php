<?php
/**
 * Super Arfooo - photos de la galerie des fiches
 *
 * Réécrit en novembre 2026.
 * PhotoModel::getFields() retirée (elle renvoyait une propriété qui n'existait pas et ne servait nulle part).
 */
class PhotoModel extends Model
{
    protected $primaryKey = "photoId";

    /** Photos d'une fiche, dans l'ordre d'envoi */
    function getItemPhotos($itemId)
    {
        return $this->findAll((new Criteria())->add("itemId", $itemId)->addOrder("photoId"), "photoId, src, altText");
    }

    /** Nombre de photos d'une fiche (ou d'un envoi en cours, $tempId, avant l'enregistrement de la fiche) */
    function getSitePhotosCount($itemId, $tempId = null)
    {
        // Avant l'enregistrement de la fiche, ses photos ne portent que le numéro provisoire de l'envoi
        $owner = $tempId ? array("tempId", $tempId) : array("itemId", $itemId);
        return $this->getCount((new Criteria())->add($owner[0], $owner[1]));
    }

    function deleteFileIfExists($filePath)
    {
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }

    /** Supprime une photo et ses trois réductions (s, m, n) */
    function deleteSitePhotoFiles($src)
    {
        if (empty($src)) {
            return;
        }
        $src = basename($src);
        $dir = Config::get("SITES_THUMBS_PATH") . UploadedFile::fileNameToPath($src);
        foreach (array("s", "m", "n", "") as $prefix) {
            $this->deleteFileIfExists($dir . $prefix . $src);
        }
    }

    /** Photos envoyées depuis plus de 24 h pour une fiche jamais enregistrée */
    function removeExpiredTempPhotos()
    {
        $abandoned = (new Criteria())->add('tempId IS NOT NULL')->add('addDate < DATE_SUB(NOW(), INTERVAL 24 HOUR)');
        foreach ($this->findAll($abandoned, 'photoId, src', true) as $photo) {
            $photo->del(false);
        }
    }
}

class PhotoRecord extends ModelRecord
{
    function deletePhotoFiles()
    {
        Model::factoryInstance("photo")->deleteSitePhotoFiles($this->src);
    }

    /** Supprime la photo et ses fichiers ; met à jour la galerie de la fiche si $updateItemPhotos */
    function del($updateItemPhotos = true)
    {
        $this->deletePhotoFiles();
        parent::del();
        if ($updateItemPhotos) {
            $this->refreshSite();
        }
    }

    /** Enregistre la photo, met à jour la galerie de la fiche, et nettoie de temps en temps les envois abandonnés */
    function save()
    {
        parent::save();
        $this->refreshSite();
        if (mt_rand(1, 10) === 1) {
            Model::factoryInstance("photo")->removeExpiredTempPhotos();
        }
    }

    /** (l'ancien code tombait en erreur quand la fiche n'existait plus) */
    private function refreshSite()
    {
        if ($this->itemId) {
            $site = Model::factoryInstance("site")->findByPk($this->itemId);
            if ($site) {
                $site->updatePhotos();
            }
        }
    }
}
