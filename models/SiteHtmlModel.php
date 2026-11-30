<?php
/**
 * Super Arfooo - description de la fiche en HTML filtré ou en texte, selon l'offre et les réglages
 *
 * Réécrit en novembre 2026.
 */
class SiteHtmlModel extends SiteModel
{
    /**
     * Prépare la description pour l'affichage :
     *  - « html » : HTML filtré si l'offre de la fiche l'autorise, sinon si le réglage général l'autorise ;
     *  - « htmlAdmin » : HTML filtré avec les règles de l'administrateur, si le réglage l'autorise ;
     *  - sinon (ou HTML non autorisé) : texte brut.
     * $site->htmlModeEnabled dit lequel des deux a été retenu.
     */
    public function configureSiteHtmlDisplay(&$site)
    {
        $rules = $this->htmlRules($site);
        if ($rules) {
            $site->htmlModeEnabled = true;
            $site->description = HtmlFilter::getFilteredHtml($site->description, $rules[0], $rules[1]);
        } else {
            $site->htmlModeEnabled = false;
            $site->description = self::cleanupHtml($site->description);
        }
    }

    /** Balises et propriétés CSS permises pour la description de cette fiche, ou null si elle est en texte */
    public function htmlRules($site)
    {
        if ($site->descriptionDisplayMethod == 'html') {
            $package = $site->packageId ? $this->package->findByPk($site->packageId) : null;
            if ($package && $package->siteDescriptionHtmlEnabled) {
                return array($package->siteDescriptionHtmlAllowedTags, $package->siteDescriptionHtmlAllowedCssProperties);
            }
            if (Config::get('siteDescriptionHtmlEnabled')) {
                return array(Config::get('siteDescriptionHtmlAllowedTags'), Config::get('siteDescriptionHtmlAllowedCssProperties'));
            }
        } elseif ($site->descriptionDisplayMethod == 'htmlAdmin' && Config::get('siteDescriptionHtmlEnabledAdmin')) {
            return array(Config::get('siteDescriptionHtmlAllowedTagsAdmin'), Config::get('siteDescriptionHtmlAllowedCssPropertiesAdmin'));
        }
        return null;
    }

    /**
     * Description à enregistrer pour cette fiche : en HTML, elle est filtrée tout de suite (scripts, événements
     * et balises hors liste retirés), au lieu d'attendre l'affichage ; en texte, elle est gardée telle quelle.
     * $description : le texte reçu, s'il n'est pas encore dans $site.
     */
    public static function storable($site, $description = null)
    {
        $text = (string) ($description === null ? $site->description : $description);
        $rules = Model::factoryInstance("siteHtml")->htmlRules($site);
        return $rules ? HtmlFilter::getFilteredHtml($text, $rules[0], $rules[1]) : $text;
    }

    /**
     * Description remise à un formulaire de modification. L'éditeur de texte interprète ce qu'on lui donne :
     * il ne reçoit donc jamais une description brute, même ancienne. HTML filtré si la fiche est en HTML,
     * texte sans balises sinon (ce que le visiteur voit déjà).
     */
    public static function forEditor($site)
    {
        $rules = Model::factoryInstance("siteHtml")->htmlRules($site);
        return $rules ? HtmlFilter::getFilteredHtml((string) $site->description, $rules[0], $rules[1])
                      : self::cleanupHtml($site->description);
    }

    /** HTML en texte brut (les <br /> deviennent des retours à la ligne) */
    public static function cleanupHtml($html)
    {
        return strip_tags(str_replace('<br />', "\n", html_entity_decode((string) $html, ENT_COMPAT, 'UTF-8')));
    }
}
