<?php
/**
 * Super Arfooo - affichage : chaque vue (gabarit, JSON, XML) transforme les variables d'un contrôleur en page
 *
 * Réécrit en novembre 2026.
 */
#[AllowDynamicProperties]
abstract class View extends CoreObject
{
    /**
     * Contenu de la page pour le contrôleur donné
     * @param Controller $controller
     * @return string
     */
    abstract public function render($controller);
}
