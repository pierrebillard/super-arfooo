<?php
/**
 * Super Arfooo - offres payantes (Privilège, VIP, Pro)
 *
 * Réécrit en novembre 2026.
 */
class PackageModel extends Model
{
    protected $primaryKey = "packageId";
}

class PackageRecord extends ModelRecord
{
    /** Nom de fichier de l'image en adresse complète (uploads/images_packages/) */
    function updateImageSrc()
    {
        if ($this->imageSrc) {
            $this->imageSrc = AppRouter::getResourceUrl("/uploads/images_packages/" . $this->imageSrc);
        }
    }
}
