<?php
/**
 * Super Arfooo - Ancien captcha image d'Arfooo, retiré dans Super Arfooo (voir AntispamController et components/AntiSpam.php).
 *
 * Ce fichier reste pour les annuaires mis à jour : la mise à jour remplace les fichiers sans supprimer les anciens, et
 * l'ancien contrôleur interrogeait une table supprimée par la migration 028. Toute adresse /captcha/... répond 404.
 */
class CaptchaController extends AppController
{
    function init()
    {
        $this->return404();
    }
}
