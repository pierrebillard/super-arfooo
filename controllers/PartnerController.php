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
        $partners = $this->partner->getVisible();
        if (!$partners) {
            $this->return404();
        }
        foreach ($partners as &$p) {
            $p['imageAlt'] = self::imageAlt($p);
        }
        unset($p);
        $this->set("partners", $partners);
    }

    /**
     * Texte de remplacement de la bannière : le texte du lien ; sans texte, le nom de domaine quand l'image est le
     * seul lien (un lien doit avoir un nom), sinon vide (image décorative). Les fichiers envoyés ont un nom tiré au
     * hasard (components/UploadedFile.php) : il ne dirait rien au visiteur.
     */
    private static function imageAlt(array $p)
    {
        if ((string) $p['name'] !== '') {
            return (string) $p['name'];
        }
        if ((string) $p['url'] === '') {
            return '';
        }
        return preg_replace('/^www\./i', '', (string) parse_url((string) $p['url'], PHP_URL_HOST));
    }
}
