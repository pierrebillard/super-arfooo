<?php
/**
 * Super Arfooo - page publique « Partenaires » (/partenaires.html)
 *
 * Écrit en novembre 2026. Les partenaires se gèrent dans Annuaire > Partenaires (admin/controllers/PartnerController.php).
 * Sans partenaire visible, la page est introuvable et le pied de page n'a pas de lien.
 */

class PartnerController extends AppController
{
    function indexAction()
    {
        $partners = $this->partner->getVisible();
        if (!$partners) {
            $this->return404();
        }
        $this->set("partners", $partners);
    }
}
