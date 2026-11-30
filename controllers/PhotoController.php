<?php
/**
 * Super Arfooo - photos de la galerie d'une fiche : envoi, texte alternatif, suppression
 *
 * Réécrit en novembre 2026.
 * Nombre maximal de photos contrôlé AVANT d'enregistrer le fichier (l'ancien code l'enregistrait d'abord et
 * le laissait sur le disque au-delà de la limite : n'importe quel visiteur pouvait remplir le disque).
 * JPEG et PNG convertis en WebP (photo et ses réductions s, m, n) ; GIF gardé tel quel (animations).
 * Fichiers d'un envoi refusé effacés.
 */

class PhotoController extends AppController
{
    public function init()
    {
        $this->acl->allow('webmaster', $this->name, "*");
        foreach (array("save", "delete", "edit", "saveEdit") as $action) {
            $this->acl->allow('guest', $this->name, $action);
        }
        if (!$this->acl->isAllowed($this->session->get("role"), $this->name, $this->action)) {
            $this->redirect($this->moduleLink("login"));
        }
    }

    public function deleteAction()
    {
        $this->viewClass = "JsonView";
        $this->photoWithAccess($this->request->uniqueId)->del();
    }

    /**
     * Envoi d'une photo pour une fiche ($itemId) ou pour un formulaire pas encore enregistré ($tempId).
     * Une nouvelle photo sur une fiche publiée la renvoie en modération (sauf validation automatique).
     */
    public function saveAction()
    {
        $this->viewClass = "JsonView";
        $max = (int) Config::get("itemGalleryImagesMaxCount");
        $itemId = !empty($this->request->itemId) ? $this->request->itemId : 0;
        $tempId = !empty($this->request->tempId) ? $this->request->tempId : 0;
        $isStaff = in_array($this->session->get("role"), array("administrator", "moderator"), true);
        $item = null;
        if ($itemId) {
            $item = $this->site->findByPk($itemId);
            if (empty($item) || (!$isStaff && !$this->ownsSite($item))) {
                $this->return404();
            }
        }

        $saved = array();
        try {
            if ($this->photo->getSitePhotosCount($itemId, $tempId) >= $max) {
                throw new Exception("Maximum photo count $max was reached");
            }
            $upload = new UploadedFile("file");
            $upload->addFilter("extension", array("jpg", "jpeg", "gif", "png"));
            $upload->addFilter("maxSize", intval(Config::get("itemGalleryImageMaxWeight")) * 1024);
            if (!$upload->wasUploaded()) {
                throw new Exception("Photo wasn't uploaded");
            }
            $upload->validate();
            $upload->setSavePath(Config::get("SITES_THUMBS_PATH"));
            $upload->setAutoCreateDirs(true);
            $upload->save();
            $dir = $upload->getSavePath();
            $fileName = $upload->getSavedFileName();
            $saved[] = $dir . $fileName;

            $fileName = Image::convertToWebp($dir, $fileName);
            $saved = array($dir . $fileName);

            $resizer = new ImageResizer();
            foreach (array("m" => "medium", "s" => "small", "n" => "micro") as $prefix => $size) {
                $resizer->resize($dir . $fileName, $dir . $prefix . $fileName,
                                 Config::get($size . "ThumbWidth"), Config::get($size . "ThumbHeight"), true, true);
                $saved[] = $dir . $prefix . $fileName;
            }
            if (Config::get("imageWatermarkEnabled")) {
                $resizer->addTag($dir . $fileName, $dir . $fileName);
            }

            // Avant l'enregistrement de la fiche, la photo porte aussi le numéro provisoire de l'envoi
            $photo = new PhotoRecord();
            $photo->fromArray(array("itemId" => $itemId) + ($tempId ? array("tempId" => $tempId) : array()) + array("src" => $fileName));
            $photo->save();

            if ($item && !Config::get('automaticSiteValidation') && !$isStaff) {
                $item->status = 'waiting';
                $item->save();
            }

            $this->set("status", "ok");
            $this->set("file", array(
                "thumbSrc" => Config::get("siteRootUrl") . str_replace(CODE_ROOT_DIR, "", $dir) . "s" . $fileName,
                "photoId"  => $photo->photoId,
                "uniqueId" => $photo->photoId,
                "name"     => $upload->getOriginalName(),
            ));
        } catch (Exception $e) {
            foreach ($saved as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
            $this->set("status", "error");
            $this->set("message", $e->getMessage());
        }
    }

    public function editAction($photoId, $tempId = null)
    {
        $this->popupPage();
        if ($tempId) {
            $this->request->tempId = $tempId;
        }
        $this->set('photo', $this->photoWithAccess($photoId));
        $this->set('tempId', $tempId);
    }

    /** Texte alternatif de la photo */
    public function saveEditAction()
    {
        $this->viewClass = 'JsonView';
        $photo = $this->photoWithAccess($this->request->photoId);
        $photo->altText = $this->request->altText;
        $photo->save();
        $this->set('status', 'ok');
        $this->set('message', _t('Alt text has been updated'));
    }

    /**
     * Photo que le visiteur a le droit de modifier : équipe de l'annuaire, webmaster de la fiche, ou auteur
     * d'un envoi en cours (même tempId) ; sinon page introuvable
     */
    protected function photoWithAccess($photoId)
    {
        $photo = $this->photo->findByPk($photoId);
        if (empty($photo)) {
            $this->return404();
        }
        $allow = in_array($this->session->get("role"), array("administrator", "moderator"), true);
        if (!$allow && $photo->itemId) {
            $item = $this->site->findByPk($photo->itemId);
            $allow = $this->ownsSite($item);
        } elseif (!$allow) {
            $allow = !empty($this->request->tempId) && $this->request->tempId == $photo->tempId;
        }
        if (!$allow) {
            $this->return404();
        }
        return $photo;
    }

    /** Ancien nom, gardé pour les contrôleurs qui en héritent */
    protected function _getPhotoWithAclCheck($photoId)
    {
        return $this->photoWithAccess($photoId);
    }
}
