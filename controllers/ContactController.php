<?php
/**
 * Super Arfooo - formulaires de contact : annuaire, webmaster d'une fiche, signalement d'un problème
 *
 * Réécrit en novembre 2026.
 * Signalement : type limité aux valeurs prévues et description limitée à 2 000 caractères.
 */

class ContactController extends AppController
{
    const PROBLEM_TYPES = array('spam', 'badCategory', 'other');

    /** Le serveur d'envoi a refusé le message : le visiteur est prévenu, au lieu de croire son message parti */
    const ERROR_NOT_SENT = 'Your message could not be sent. Please try again later.';

    function indexAction()
    {
        Display::set("adPage", "contact");
        if (!Config::get("contactPageEnabled")) {
            return $this->return404();
        }
    }

    function problemPopupAction($itemId)
    {
        $this->popupPage();
        $item = $this->site->findByPk($itemId);
        if (empty($item)) {
            $this->return404();
        }
        $this->set("item", $item);
    }

    /** Signalement d'un problème sur une fiche */
    function saveItemProblemAction()
    {
        $site = !empty($this->request->siteId) ? $this->site->findByPk($this->request->siteId) : false;
        if (!$site) {
            $this->return404();
        }
        $this->viewClass = "JsonView";
        $error = AntiSpam::check($this->request) ?: $this->siteProblem->validate($this->request);
        if (!$error && !in_array($this->request->type, self::PROBLEM_TYPES, true)) {
            $error = AntiSpam::ERROR_CHECK;
        }
        if ($error) {
            return $this->fail($error);
        }
        $problem = new SiteProblemRecord();
        $problem->siteId = $site->siteId;
        $problem->type = $this->request->type;
        $problem->description = utf8_substr(trim((string) $this->request->description), 0, 2000);
        $problem->save();
        if (Config::get("sendEmailsOnSiteProblem")) {
            Mailer::getInstance()->sendNewSiteProblemNotificationToAdmin($site);
        }
        $this->set("status", "ok");
    }

    /** Formulaire « Contacter le webmaster » : fiche publiée qui coche au moins une case d'ouverture */
    function contactPopupAction($itemId)
    {
        $this->popupPage();
        $item = $this->contactableSite($itemId);
        $this->set("item", $item);
        $this->set("user", $this->user->findByPk($item->webmasterId));
    }

    /** Message au webmaster d'une fiche (sans lui montrer d'adresse : il répond à l'adresse donnée) */
    function sendMessageToUserAction()
    {
        $this->viewClass = "JsonView";
        $item = $this->contactableSite($this->request->siteId);
        $error = "";
        if (!in_array($this->session->get("role"), array("administrator", "moderator"), true)) {
            $error = $this->checkVisitor();
        }
        if ($error) {
            return $this->fail($error);
        }
        if (!Mailer::getInstance()->sendContactEmailToUser($item->webmasterEmail, $this->request->title, $this->request->description, $this->request->yourEmail)) {
            return $this->fail(self::ERROR_NOT_SENT);
        }
        $this->set("status", "ok");
    }

    /**
     * Message à l'administrateur de l'annuaire. L'expéditeur est l'annuaire et l'adresse du visiteur sert
     * de réponse : envoyé au nom du visiteur, le message était refusé par les messageries qui contrôlent
     * l'expéditeur (Gmail, Yahoo...).
     */
    function sendMessageToAdminAction()
    {
        $this->viewClass = "JsonView";
        $error = $this->checkVisitor();
        if ($error) {
            return $this->fail($error);
        }
        if (!Mailer::getInstance()->sendContactEmailToAdmin($this->request->title, $this->request->description, $this->request->yourEmail)) {
            return $this->fail(self::ERROR_NOT_SENT);
        }
        $this->set("status", "ok");
    }

    /** Fiche publiée ouverte aux contacts, sinon page introuvable (l'ancien formulaire acceptait toutes les fiches) */
    private function contactableSite($siteId)
    {
        $item = $siteId ? $this->site->findByPk($siteId) : false;
        if (empty($item) || $item->status != 'validated' || !SiteOpenings::contactable($item)) {
            $this->return404();
        }
        return $item;
    }

    /** Contrôle anti-robot et adresse jetable */
    private function checkVisitor()
    {
        $error = AntiSpam::check($this->request);
        if (!$error && AntiSpam::isDisposableEmail((string) $this->request->yourEmail)) {
            $error = AntiSpam::ERROR_DISPOSABLE;
        }
        return $error;
    }

    private function fail($error)
    {
        $this->set("status", "error");
        $this->set("message", _t($error));
    }
}
