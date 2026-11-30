<?php
/**
 * Super Arfooo - envoi de la lettre d'information en tâche de fond, à la cadence choisie
 *
 * Réécrit en novembre 2026.
 * Destinataires : les abonnés, tout le monde, l'administrateur seul (essai) ou un fichier d'adresses.
 * Chaque message se termine par le pied de lettre de l'administration, avec un lien de désinscription
 * propre au destinataire. Les lignes du fichier qui ne sont pas des adresses sont écartées (l'ancien code
 * les gardait telles quelles, fin de ligne Windows comprise).
 */
class NewsletterBackgroundTask extends BackgroundTask
{
    protected $taskId = "newsletter";
    private $mailer;
    private $timeDelay = 0;

    /** Formulaire d'envoi : sujet, texte, cadence, destinataires, expéditeur, adresses du fichier */
    protected function beforeInit()
    {
        $this->data = $this->request->getArray(array("subject", "text", "mailsPerMinute", "newsletterType", "fromEmail"));
        $footer = $this->customMessage->findByPk("newsletterFooter");
        // Le lien de désinscription est obligatoire : s'il a été effacé du pied de la newsletter, il est remis en bas
        $this->data['newsletterFooterDescription'] = Mailer::withRequiredTag("newsletterFooter", $footer ? (string) $footer->description : "");

        if ($this->data['newsletterType'] == 'csv') {
            $this->data['emails'] = array();
            $file = new UploadedFile('csvFile');
            if ($file->wasUploaded()) {
                foreach ((array) file($file->getTempName(), FILE_IGNORE_NEW_LINES) as $line) {
                    $email = trim((string) $line, " \t\r\n\"';,");
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $this->data['emails'][$email] = $email;
                    }
                }
                $this->data['emails'] = array_values($this->data['emails']);
            }
        }
    }

    /**
     * Adresses de la lettre, sans doublon. « all » : webmasters inscrits, abonnés et webmasters de toutes
     * les fiches ; sinon : abonnés et webmasters des fiches qui ont demandé la lettre.
     */
    public function getEmails($type = 'all')
    {
        $everyone = $type == "all";
        // Trois sources, dans cet ordre : comptes webmasters (envoi à tous seulement), abonnés confirmés, fiches
        $accounts = $everyone ? $this->user->getArray((new Criteria())->add("role", "webmaster"), "email") : array();
        $subscribers = $this->newsletterEmail->getArray((new Criteria())->add("active", 1), "email");
        $listings = $everyone ? new Criteria() : (new Criteria())->add("newsletterActive", 1);
        $owners = array_filter(array_column($this->site->findAll($listings, "DISTINCT webmasterEmail"), "webmasterEmail"));
        return array_values(array_unique(array_merge(array_values($accounts), array_values($subscribers), array_values($owners))));
    }

    protected function loadItems()
    {
        switch ($this->data['newsletterType']) {
            case 'csv':
                $this->items = isset($this->data['emails']) ? (array) $this->data['emails'] : array();
                break;
            case 'admin':
                $this->items = array(Mailer::getInstance()->getAdminEmail());
                break;
            default:
                $this->items = $this->getEmails($this->data['newsletterType']);
        }
    }

    protected function beforeParsing()
    {
        $this->mailer = Mailer::getInstance();
        $this->timeDelay = (int) floor(60 / max(1, (int) $this->data['mailsPerMinute']));
    }

    /** Un message : texte, pied de lettre et lien de désinscription du destinataire, puis attente */
    protected function parseItem($email)
    {
        $verification = $this->verification->addVerification(null, "newsletterEmailDel", $email);
        $unsubscribeLink = Config::get("siteRootUrl")
                         . AppRouter::getRewrittedUrl("/newsletter/confirmNewsletterEmailDel/" . $verification->code, false);
        $text = $this->data['text'] . str_replace("[unsubscribe link]", $unsubscribeLink, $this->data['newsletterFooterDescription']);
        $this->mailer->sendEmail($email, $this->data['subject'], $text, $this->data['fromEmail']);

        if ($this->parsedItems + 1 < $this->totalItems) {
            sleep($this->timeDelay);
        }
    }

    protected function afterParsing()
    {
        if (!$this->stopped) {
            Mailer::getInstance()->sendNewsletterTaskFinished();
        }
    }
}
