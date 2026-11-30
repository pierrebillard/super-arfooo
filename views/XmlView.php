<?php
/**
 * Super Arfooo - réponse en XML : le contrôleur fournit un DOMDocument dans la variable « doc »
 *
 * Réécrit en novembre 2026.
 */
class XmlView extends View
{
    public function render($controller)
    {
        if (!headers_sent()) {
            header('Content-Type: text/xml; charset=utf-8');
        }
        return $controller->viewVars['doc']->saveXML();
    }
}
