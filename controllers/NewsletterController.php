<?php
/**
 * Super Arfooo - lettre d'information : inscription et désinscription confirmées par e-mail
 *
 * Réécrit en novembre 2026.
 * Formulaire protégé contre les robots (champ piège, délai, Turnstile) et adresses jetables refusées : sans
 * cela, un robot pouvait faire envoyer des e-mails de confirmation à n'importe qui.
 */

class NewsletterController extends AppController
{
    /** Page introuvable tant que la lettre d'information est coupée (la désinscription, elle, marche toujours) */
    private function requireNewsletter()
    {
        Config::get("newsletterEnabled") || $this->return404();
    }

    function indexAction()
    {
        $this->requireNewsletter();
    }

    /** Demande d'inscription (addEmail) ou de désinscription (deleteEmail) : un e-mail demande de confirmer */
    function setEmailAction()
    {
        $this->viewClass = "JsonView";
        $this->requireNewsletter();
        $error = AntiSpam::check($this->request);
        if (!$error && AntiSpam::isDisposableEmail((string) $this->request->email)) {
            $error = AntiSpam::ERROR_DISPOSABLE;
        }
        if (!$error) {
            $error = $this->newsletterEmail->validate($this->request);
        }
        if ($error) {
            $this->set("status", "error");
            $this->set("message", _t($error));
            return;
        }

        // E-mail de confirmation refusé par le serveur d'envoi : le visiteur le sait (il lisait « ouvrez l'e-mail
        // que nous venons de vous envoyer »). L'adresse ajoutée est retirée : restée en attente, elle aurait bloqué
        // un nouvel essai (« adresse déjà inscrite »).
        $email = trim((string) $this->request->email);
        if (!empty($this->request->addEmail)) {
            $record = $this->newsletterEmail->addEmail($email);
            $verification = $this->verification->addVerification($record->emailId, "newsletterEmailAdd");
            if (!Mailer::getInstance()->sendEmailConfirmation("newsletterEmailAdd", $email, $this->confirmLink("confirmNewsletterEmailAdd", $verification))) {
                $verification->del();
                $record->del();
                $this->set("status", "error");
                $this->set("message", _t("newsletter_add_not_sent"));
                return;
            }
            $this->set("message", _t("Your email was added. Check your inbox to confirm it"));
        }
        if (!empty($this->request->deleteEmail)) {
            $verification = $this->verification->addVerification(null, "newsletterEmailDel", $email);
            // (le code de confirmation reste : il peut être celui d'une demande précédente, déjà reçue)
            if (!Mailer::getInstance()->sendEmailConfirmation("newsletterEmailDel", $email, $this->confirmLink("confirmNewsletterEmailDel", $verification))) {
                $this->set("status", "error");
                $this->set("message", _t("newsletter_del_not_sent"));
                return;
            }
            $this->set("message", _t("Check your inbox and click on remove link"));
        }
        $this->set("status", "ok");
        $this->set("redirectUrl", Config::get("siteRootUrl"));
    }

    private function confirmLink($action, $verification)
    {
        return Config::get("siteRootUrl") . $this->moduleLink($action . "/" . $verification->code, false);
    }

    /** Lien de l'e-mail : inscription activée */
    function confirmNewsletterEmailAddAction($confirmCode)
    {
        $this->requireNewsletter();
        $verification = $this->verification->findByCodeType($confirmCode, "newsletterEmailAdd");
        if (empty($verification)) {
            return;
        }
        $record = $this->newsletterEmail->findByPk($verification->itemId);
        if (!empty($record)) {
            $record->active = 1;
            $record->save();
        }
        $verification->del();
    }

    /** Lien de l'e-mail : adresse retirée de la lettre (et des envois aux webmasters) */
    function confirmNewsletterEmailDelAction($confirmCode)
    {
        $verification = $this->verification->findByCodeType($confirmCode, "newsletterEmailDel");
        if (empty($verification)) {
            return;
        }
        $email = $verification->data;
        $record = $this->newsletterEmail->find((new Criteria())->add("email", $email));
        empty($record) || $record->del();
        // Les fiches inscrites avec cette adresse ne reçoivent plus non plus les envois aux webmasters
        $this->site->update(array("newsletterActive" => "0"), (new Criteria())->add("webmasterEmail", $email));
        $verification->del();
    }
}
