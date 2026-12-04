<?php
/**
 * Super Arfooo - pages d'information (conditions d'utilisation)
 *
 * Réécrit en novembre 2026.
 */

class InfoController extends AppController
{
    /** Conditions d'utilisation, avec l'avenant de Cloudflare quand Turnstile est actif (Cloudflare le demande) */
    function useConditionAction()
    {
        $this->set("directoryCondition", $this->customMessage->getDirectoryCondition());
        $this->set("turnstileActive", AntiSpam::turnstileEnabled());
        $this->set("turnstilePrivacyUrl", AntiSpam::PRIVACY_ADDENDUM);
        // Connexion avec Google ou Facebook : ce que l'annuaire reçoit, et comment l'effacer (1.5.0)
        $this->set("socialActive", (bool) SocialLogin::enabledProviders());
    }

    /**
     * Suppression des données (1.5.0) : comment effacer son compte et ce que l'annuaire a reçu de Google ou de
     * Facebook. Facebook demande cette adresse (« instructions de suppression des données ») avant de publier
     * l'application de connexion.
     */
    function dataDeletionAction()
    {
    }

    /** Mentions légales (loi pour la confiance dans l'économie numérique) : page introuvable tant qu'elles sont vides */
    function legalNoticeAction()
    {
        if (!$this->customMessage->hasLegalNotice()) {
            $this->return404();
        }
        $message = $this->customMessage->getLegalNotice();
        $html = htmlspecialchars_decode((string) ($message['description'] ?? ''));
        // Texte de l'éditeur (paragraphes et intertitres) : ses retours à la ligne entre deux balises ne doivent pas
        // devenir des <br /> ; un texte brut, lui, garde ses retours à la ligne
        if (preg_match('/<(p|h[1-6]|ul|ol|div)[\s>]/i', $html)) {
            $html = preg_replace('/>\s*[\r\n]+\s*</', '><', $html);
        } else {
            $html = nl2br($html);
        }
        $this->set("legalNotice", $message);
        $this->set("legalNoticeHtml", $html);
        $this->setAlternates('/info/legalNotice', 'hasLegalNotice');
    }

    /**
     * Page rédigée dans certaines langues seulement (1.7.0) : hreflang et sélecteur vers les langues où elle a un
     * texte ($has : méthode de CustomMessageModel qui le dit, dans la langue en cours)
     */
    private function setAlternates($internal, $has)
    {
        if (!Lang::isMultilingual()) {
            return;
        }
        $alternates = array();
        foreach (Lang::active() as $lang) {
            if (Lang::using($lang, function () use ($has) {
                return $this->customMessage->$has();
            })) {
                $alternates[$lang] = Lang::urlFor($lang, $internal);
            }
        }
        $this->set("languageAlternates", $alternates);
    }

    /**
     * À propos : qui édite l'annuaire et comment les fiches sont choisies (Réglages > À propos). Google et les
     * assistants d'IA cherchent cette page pour savoir à qui ils ont affaire. Introuvable tant qu'elle est vide.
     */
    function aboutAction()
    {
        if (!$this->customMessage->hasAboutPage()) {
            $this->return404();
        }
        $message = $this->customMessage->getAboutPage();
        $html = htmlspecialchars_decode((string) ($message['description'] ?? ''));
        if (preg_match('/<(p|h[1-6]|ul|ol|div)[\s>]/i', $html)) {
            $html = preg_replace('/>\s*[\r\n]+\s*</', '><', $html);
        } else {
            $html = nl2br($html);
        }
        $this->set("aboutHtml", $html);
        $this->setAlternates('/info/about', 'hasAboutPage');
    }
}
