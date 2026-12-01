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
        // Encadré au-dessus du formulaire (Réglages > Page Contact), vide tant qu'il n'est pas rédigé
        $this->set("contactPageHtml", $this->customMessage->getPageTextHtml("contactPage"));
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
            // Le message n'est pas perdu : une copie est gardée dans save/ (le texte reste aussi dans le formulaire)
            return $this->fail($this->keepUnsentMessage() ? 'contact_saved_not_sent' : self::ERROR_NOT_SENT);
        }
        $this->set("status", "ok");
    }

    /** Messages de la page Contact que le serveur d'envoi a refusés, un par ligne (JSON) */
    const UNSENT_FILE = 'save/messages-contact-non-envoyes.php';

    /**
     * Garde une copie d'un message de la page Contact qui n'a pas pu partir. Fichier PHP qui s'arrête dès sa
     * première ligne : jamais lisible depuis le Web, même sans le .htaccess de save/ (serveur Nginx).
     * @return bool vrai si la copie est écrite
     */
    private function keepUnsentMessage()
    {
        $file = CODE_ROOT_DIR . self::UNSENT_FILE;
        $line = json_encode(array(
            'date' => date('Y-m-d H:i:s'),
            'email' => utf8_substr(trim((string) $this->request->yourEmail), 0, 254),
            'title' => utf8_substr(trim((string) $this->request->title), 0, 255),
            'message' => utf8_substr(trim((string) $this->request->description), 0, 10000),
            'ip' => (string) $this->request->getIp(),
        // JSON_HEX_TAG : jamais de « <? » dans le fichier, qui ne doit contenir aucun code en dehors de sa première ligne
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($line === false) {
            return false;
        }
        $head = is_file($file) ? '' : "<?php exit; ?>\n";
        return @file_put_contents($file, $head . $line . "\n", FILE_APPEND | LOCK_EX) !== false;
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
