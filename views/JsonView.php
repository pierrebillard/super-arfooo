<?php
/**
 * Super Arfooo - réponse en JSON (appels des scripts de la page), et JSON à placer dans un gabarit
 *
 * Réécrit en novembre 2026. Les caractères < > & ' " sont écrits en <... : le JSON est lu à
 * l'identique par les scripts, mais ne peut pas fermer une balise <script> ni injecter de HTML.
 */
class JsonView extends View
{
    const FLAGS = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PARTIAL_OUTPUT_ON_ERROR;

    /**
     * Valeur PHP en JSON (un enregistrement ou un DataAggregator est converti en tableau)
     * @return string
     */
    public static function php2js($value)
    {
        if ($value instanceof DataAggregator) {
            $value = $value->toArray();
        }
        return json_encode($value, self::FLAGS);
    }

    public function render($controller)
    {
        return self::php2js($controller->viewVars);
    }
}
