<?php
/**
 * Super Arfooo - page publique « Partenaires » (/partenaires.html)
 *
 * Écrit en novembre 2026. Les partenaires se gèrent dans Annuaire > Partenaires (admin/controllers/PartnerController.php).
 * Sans partenaire visible, la page est introuvable et le pied de page n'a pas de lien.
 * Texte, adresse et présentation sont facultatifs (1.2.0) : une bannière seule s'affiche seule, sans lien sans adresse.
 */

class PartnerController extends AppController
{
    function indexAction()
    {
        // Partenaires affichés sur l'accueil seulement (réglage partnersDisplay) : pas de page dédiée
        $partners = PartnerModel::onPage() ? $this->partner->getVisible() : array();
        if (!$partners) {
            $this->return404();
        }
        $this->set("partners", PartnerModel::forDisplay($partners));
        // Texte sous la liste (Réglages > Page Partenaires) : sites acceptés, façon de proposer un échange...
        $this->set("partnerPageHtml", $this->customMessage->getPageTextHtml("partnerPage"));
    }
}
