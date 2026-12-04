<?php
/**
 * Super Arfooo - envoi des e-mails de l'annuaire (messages types de l'administration, décisions de
 * modération, contact, lettre d'information)
 *
 * Réécrit en novembre 2026. Les noms des méthodes ne changent pas.
 * Les messages sont en HTML : les valeurs tirées d'une fiche ou tapées par un visiteur sont échappées dans le
 * corps (un titre de site ou un message de contact pouvait y glisser ses propres balises et ses liens).
 * Adresses contrôlées et sans retour à la ligne avant d'entrer dans les en-têtes ; chaque e-mail part en deux versions
 * (texte brut et HTML habillé aux couleurs de l'annuaire par components/EmailLayout.php), encodées en base64 (une ligne
 * de plus de 998 caractères, courante en HTML, est refusée par certains serveurs).
 * L'ancien mode de mise au point, qui recopiait chaque e-mail dans inbox.html à la racine du site, est retiré.
 * Annuaire en plusieurs langues (1.7.0) : chaque e-mail est écrit dans la langue de son destinataire (langue de la
 * fiche, sinon de son compte), ceux de l'administrateur dans la langue par défaut (recipientLanguage).
 */
class Mailer extends Model
{
    /** Messages types envoyés au webmaster selon l'état donné à sa fiche */
    private static $stateMessages = array("validated" => "validateSite", "refused" => "refuseSite", "banned" => "banSite");

    private static $instance = null;
    private $adminEmail = "";
    private $messages = array();
    private $lastError = "";
    /** Pourquoi le destinataire reçoit l'e-mail en cours (site, account, newsletter, contact) : phrase du pied, puis vidé */
    private $context = "";

    /** Résultat des envois, gardé hors de la base (dossier fermé au navigateur) */
    const STATUS_FILE = "save/mail-status.json";

    /** @return Mailer */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    /** L'adresse de l'annuaire est celle du premier compte administrateur */
    function __construct()
    {
        parent::__construct();
        $c = new Criteria();
        $c->add("role", "administrator");
        $c->setLimit(1);
        $admin = $this->user->find($c, "email");
        $this->adminEmail = $admin ? (string) $admin->email : "";
    }

    function getAdminEmail()
    {
        return $this->adminEmail;
    }

    /** Message type de l'administration (table custommessages), lu une fois par page ; null s'il n'existe pas */
    private function message($messageId)
    {
        // Gardé par langue : un même envoi peut écrire à des destinataires de langues différentes
        $key = Lang::current() . "|" . $messageId;
        if (!array_key_exists($key, $this->messages)) {
            $message = $this->customMessage->findByPk($messageId);
            // Titre et texte dans la langue de l'e-mail (Annuaire > Traductions), sinon en anglais, sinon d'origine
            $this->messages[$key] = $message ? CustomMessageModel::translate($messageId, $message) : null;
        }
        return $this->messages[$key];
    }

    /**
     * Langue d'un e-mail : la langue par défaut pour l'administrateur ; pour un e-mail qui concerne une fiche, la
     * langue de la fiche ; sinon la langue du compte du destinataire (users.language) ; sinon celle de la page.
     */
    private function recipientLanguage($email, $site = null)
    {
        if (!Lang::isMultilingual()) {
            return Lang::current();
        }
        $to = self::address($email);
        if ($to !== "" && $to === self::address($this->adminEmail)) {
            return Lang::default();
        }
        if ($site) {
            return Lang::siteLanguage($site);
        }
        $lang = Lang::ofEmail($to);
        return $lang !== "" ? $lang : Lang::current();
    }

    /** Écrit et envoie un e-mail ($send) dans la langue de son destinataire */
    private function inLanguageOf($email, $site, callable $send)
    {
        return Lang::using($this->recipientLanguage($email, $site), $send);
    }

    /** Envoie un message type, ses variables remplacées ; false si le message n'existe pas */
    /**
     * Variable sans laquelle un modèle ne sert plus à rien : un e-mail de confirmation sans [confirm link] ne se
     * confirme jamais, une newsletter sans [unsubscribe link] n'offre plus de désinscription (obligatoire).
     */
    const REQUIRED_TAGS = array(
        "newsletterEmailAdd" => "[confirm link]", "newsletterEmailDel" => "[confirm link]",
        "userEmail" => "[confirm link]", "siteEmail" => "[confirm link]", "newsletterFooter" => "[unsubscribe link]",
    );

    /** Variable indispensable absente du texte d'un modèle : son nom, sinon '' */
    public static function missingRequiredTag($messageId, $text)
    {
        $tag = isset(self::REQUIRED_TAGS[$messageId]) ? self::REQUIRED_TAGS[$messageId] : '';
        return ($tag !== '' && strpos((string) $text, $tag) === false) ? $tag : '';
    }

    /** Texte du modèle, avec sa variable indispensable ajoutée en bas si elle a été effacée */
    public static function withRequiredTag($messageId, $text)
    {
        $tag = self::missingRequiredTag($messageId, $text);
        return $tag === '' ? (string) $text : $text . '<br /><br /><a href="' . $tag . '">' . $tag . '</a>';
    }

    private function sendTemplate($messageId, $email, $site = null, array $more = array())
    {
        return $this->inLanguageOf($email, $site, function () use ($messageId, $email, $site, $more) {
            $message = $this->message($messageId);
            if (!$message) {
                return false;
            }
            // Les valeurs de $more passent avant celles de la fiche : elles peuvent en remplacer une ([url site] vide...)
            $body = $this->replaceTags(strtr(self::dropEmptyLines(self::withRequiredTag($messageId, $message->description), $more), $more), $site);
            return $this->sendEmail($email, $this->replaceTags($message->title, $site, false), $body);
        });
    }

    /**
     * Remplace les variables d'un message ([site name], [url site]...). $escape : le texte va dans le corps
     * HTML, les valeurs sont échappées ; false pour un sujet, qui est du texte simple.
     */
    function replaceTags($message, $site = null, $escape = true)
    {
        $values = array(
            "[name of directory]" => (string) Config::get("siteTitle"),
            // Nom court pour les objets (« Annuaire Super Arfooo : ... ») : nom réglé dans Apparence, sinon le titre
            // de l'annuaire coupé avant « : », « - » ou « | », sinon le domaine
            "[directory short name]" => EmailLayout::shortName(),
            "[url of your directory]" => Lang::homeUrl(),
        );
        if ($site) {
            $this->site->attachParents($site);
            $category = $this->category->findByPk($site->categoryId, "categoryId, name, nameEn, urlName");
            // Début de la description (100 caractères environ), coupé entre deux mots et suivi de « … »
            // (l'ancien code coupait au 100e caractère, en plein mot, sans rien signaler)
            $description = self::descriptionText($site, 100);
            $values += array(
                "[site name]" => (string) $site->siteTitle,
                "[name of the category]" => $category ? (string) Lang::categoryName($category) : "",
                // Adresse complète de la page de la catégorie (« dans la catégorie Agences SEO » devient un lien)
                "[url of the category]" => $category ? AppRouter::getObjectUrl($category, "category", true) : Lang::homeUrl(),
                "[url site details]" => AppRouter::getObjectUrl($site, "siteDetails", true),
                // Annuaire où l'adresse est facultative (réglage urlMandatory) : « votre site [url site] » garde son sens
                "[url site]" => (string) $site->url !== "" ? (string) $site->url : (string) $site->siteTitle,
                "[description of the site]" => $description,
                "[site type]" => $site->siteType == "basic" ? _t("Free") : _t("Privilege"),
            );
        }
        if ($escape) {
            foreach ($values as $tag => $value) {
                $values[$tag] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        }
        return strtr((string) $message, $values);
    }

    function sendEmailToAdmin($subject, $message, $fromEmail = "")
    {
        return $this->sendEmail($this->adminEmail, $subject, $message, $fromEmail);
    }

    /**
     * Une fiche vient d'être proposée : message à l'administrateur avec ce qui sert à décider vite (components/AdminEmails.php) :
     * offre, date, e-mail et adresse IP de l'expéditeur, lien vers les sites en attente ; « aucune » à la place d'une
     * adresse vide (annuaire où l'adresse est facultative)
     */
    function sendAdminNotification($site)
    {
        $root = parse_url((string) Config::get('siteRootUrl'));
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
                . (isset($root['port']) ? ':' . $root['port'] : '');
        $paris = date_default_timezone_get() === 'Europe/Paris';
        $values = array(
            "[url site]" => trim((string) $site->url) === "" ? AdminEmails::label("noAddress") : (string) $site->url,
            "[offer]" => $this->offerLabel($site),
            "[submission date]" => date(AdminEmails::label("dateFormat")) . ' (' . ($paris ? AdminEmails::label("parisTime") : date('T')) . ')',
            "[webmaster email]" => (string) $site->webmasterEmail,
            "[ip address]" => (string) $site->ip !== "" ? (string) $site->ip : "-",
            "[moderation link]" => $origin . AppRouter::getRewrittedUrl("/admin/site/waiting"),
        );
        $more = array();
        foreach ($values as $tag => $value) {
            $more[$tag] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }
        return $this->sendTemplate("submitSite", $this->adminEmail, $site, $more);
    }

    /** « Gratuite », ou « Payante : <offre>, <état du paiement> » pour une fiche Privilège */
    private function offerLabel($site)
    {
        if ($site->siteType != "premium") {
            return AdminEmails::label("free");
        }
        $package = !empty($site->packageId) ? $this->package->findByPk($site->packageId) : null;
        $details = array();
        if ($package && (string) $package->name !== "") {
            $details[] = (string) $package->name;
        }
        if ((string) $site->paymentStatus === "paid") {
            $details[] = AdminEmails::label("paymentPaid") . (!empty($site->paymentProcessorName) ? ' (' . $site->paymentProcessorName . ')' : '');
        } elseif ((string) $site->paymentStatus === "pending") {
            $details[] = AdminEmails::label("paymentPending");
        }
        return $details ? sprintf(AdminEmails::label("paidDetails"), implode(', ', $details)) : AdminEmails::label("paid");
    }

    /**
     * Description d'une fiche en texte simple : paragraphes gardés (sauts de ligne), balises et entités retirées.
     * $limit : nombre de caractères au plus, coupé à la fin d'un mot et suivi de « … » ; le texte tient alors sur une ligne.
     */
    public static function descriptionText($site, $limit = 0)
    {
        $html = preg_replace('#<br\s*/?>|</(p|div|li|h[1-6]|blockquote|tr)>#i', "\n", (string) $site->description);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t\x{00A0}]+/u', ' ', $text);
        $text = trim(preg_replace('/\s*\n\s*/', "\n", $text));
        if ($limit > 0) {
            $text = str_replace("\n", ' ', $text);
            if (utf8_strlen($text) > $limit) {
                $cut = utf8_substr($text, 0, $limit + 1);
                $space = mb_strrpos($cut, ' ', 0, 'UTF-8');
                $text = rtrim(utf8_substr($cut, 0, $space !== false && $space > $limit / 2 ? $space : $limit), " ,;:.-") . '…';
            }
        }
        return $text;
    }

    /**
     * Une fiche vient d'être proposée : accusé de réception au webmaster. [speed up link] et [speed up hours] :
     * lien signé pour payer l'accélération de la validation (components/SpeedUp.php) ; sans offre, sans moyen
     * de paiement ou pour une fiche déjà payante, ils sont vides et leur paragraphe disparaît.
     */
    function sendWebmasterNotification($site, $webmasterEmail)
    {
        $this->context = 'site';
        return $this->sendTemplate("webmasterSubmitSite", $webmasterEmail, $site, self::speedUpTags($site));
    }

    /** Variables de l'accélération pour une fiche (valeurs prêtes pour le corps HTML) */
    public static function speedUpTags($site)
    {
        $link = class_exists('SpeedUp') ? SpeedUp::link($site) : '';
        return array(
            "[speed up link]" => htmlspecialchars($link, ENT_QUOTES, 'UTF-8'),
            "[speed up hours]" => $link !== '' ? (string) SpeedUp::hours() : '',
        );
    }

    /**
     * Retire du texte le paragraphe (ou la carte) qui contient une variable sans valeur : pas de bouton vide ni de
     * phrase coupée quand l'accélération n'est pas proposée.
     */
    public static function dropEmptyLines($text, array $more)
    {
        foreach ($more as $tag => $value) {
            // Seules les variables facultatives sont concernées : un [confirm link] vide reste une erreur visible
            if (!in_array($tag, array("[speed up link]", "[speed up hours]"), true)
                || (string) $value !== '' || strpos((string) $text, $tag) === false) {
                continue;
            }
            $q = preg_quote($tag, '#');
            $text = preg_replace('#<div\s+class="encart"[^>]*>(?:(?!</div>).)*' . $q . '(?:(?!</div>).)*</div>#is', '', $text);
            $text = preg_replace('#<p\b[^>]*>(?:(?!</p>).)*' . $q . '(?:(?!</p>).)*</p>#is', '', $text);
            $text = str_replace($tag, '', $text);
        }
        return $text;
    }

    function sendNewCommentNotificationToAdmin($site)
    {
        return $this->sendTemplate("newComment", $this->adminEmail, $site);
    }

    function sendNewSiteProblemNotificationToAdmin($site)
    {
        return $this->sendTemplate("newSiteProblem", $this->adminEmail, $site);
    }

    /**
     * Fiche validée, refusée ou bannie : message type de cet état, ou sujet et texte tapés par le
     * modérateur. Un autre état n'a pas de message : rien n'est envoyé.
     */
    function sendSiteStateUpdate($webmasterEmail, $site, $subject = false, $description = false)
    {
        $status = (string) $site['status'];
        if (!isset(self::$stateMessages[$status])) {
            return false;
        }
        return $this->inLanguageOf($webmasterEmail, $site, function () use ($webmasterEmail, $site, $status, $subject, $description) {
            $message = $this->message(self::$stateMessages[$status]);
            if (!$subject) {
                $subject = $message ? $message->title : "";
            }
            if (!$description) {
                $description = $message ? $message->description : "";
            }
            $this->context = 'site';
            return $this->sendEmail($webmasterEmail, $this->replaceTags($subject, $site, false), $this->replaceTags($description, $site));
        });
    }

    /**
     * Demande de correction ou refus définitif : message de l'administration,
     * avec la raison précise ([reason]) et le lien pour modifier la fiche ([edit link]).
     */
    function sendSiteDecision($webmasterEmail, $site, $messageId, $reason, $editUrl = '', $moreTags = array())
    {
        return $this->inLanguageOf($webmasterEmail, $site, function () use ($webmasterEmail, $site, $messageId, $reason, $editUrl, $moreTags) {
            $message = $this->message($messageId);
            if (!$message) {
                return false;
            }
            $subject = strtr($this->replaceTags($message->title, $site, false),
                             array("[reason]" => (string) $reason, "[edit link]" => (string) $editUrl));
            $inBody = array_merge(array(
                "[reason]" => nl2br(htmlspecialchars((string) $reason, ENT_QUOTES, 'UTF-8')),
                "[edit link]" => htmlspecialchars((string) $editUrl, ENT_QUOTES, 'UTF-8'),
                "[refund]" => '',
            ), (array) $moreTags);
            $this->context = 'site';
            return $this->sendEmail($webmasterEmail, $subject, strtr($this->replaceTags($message->description, $site), $inBody));
        });
    }

    /** Lien de confirmation d'une adresse (inscription, lettre d'information...) */
    function sendEmailConfirmation($messageId, $email, $confirmLink)
    {
        $this->context = strpos((string) $messageId, 'newsletter') === 0 ? 'newsletter' : ($messageId === 'userEmail' ? 'account' : 'site');
        return $this->sendTemplate($messageId, $email, null,
                                   array("[confirm link]" => htmlspecialchars((string) $confirmLink, ENT_QUOTES, 'UTF-8')));
    }

    /** Mot de passe oublié : lien pour en choisir un nouveau (components/PasswordReset.php) */
    function sendPasswordResetLink($userEmail, $link)
    {
        $link = htmlspecialchars((string) $link, ENT_QUOTES, 'UTF-8');
        $name = EmailLayout::shortName();
        $this->context = 'account';
        // Texte en français pour un compte en français, en anglais pour toute autre langue
        if ($this->recipientLanguage($userEmail) !== "fr") {
            return $this->sendEmail($userEmail, $name . ' directory: choose a new password',
                '<p>Hello,</p><p>A new password was requested for your account. This link works once, for one hour.</p>'
                . '<p><a href="' . $link . '">Choose my new password</a></p>'
                . '<p>Not you? Ignore this email: your password does not change.</p>');
        }
        return $this->sendEmail($userEmail, 'Annuaire ' . $name . ' : choisissez un nouveau mot de passe',
            '<p>Bonjour,</p><p>Un nouveau mot de passe a été demandé pour votre compte. Ce lien sert une seule fois, pendant une heure.</p>'
            . '<p><a href="' . $link . '">Choisir mon nouveau mot de passe</a></p>'
            . '<p>Ce n\'est pas vous ? Ignorez cet e-mail : votre mot de passe ne change pas.</p>');
    }

    /**
     * Message d'un visiteur au webmaster d'une fiche. Le webmaster répond à l'adresse du visiteur
     * (en-tête Reply-To), l'expéditeur reste l'annuaire.
     */
    function sendContactEmailToUser($email, $title, $text, $fromEmail)
    {
        $message = $this->message("webmasterContact");
        if (!$message) {
            return false;
        }
        // (les variables de l'annuaire n'étaient pas remplacées : le message finissait par « [name of directory] »)
        // Objet : celui du modèle, au nom de l'annuaire ; l'objet tapé par le visiteur passe en tête de son message
        $title = trim((string) $title);
        $body = strtr($this->replaceTags($message->description), array(
            "[message]" => ($title !== "" ? '<strong>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</strong><br />' : '')
                           . self::visitorText($text),
            "[sender email]" => htmlspecialchars((string) $fromEmail, ENT_QUOTES, 'UTF-8'),
        ));
        $subject = trim($this->replaceTags($message->title, null, false));
        $this->context = 'contact';
        return $this->sendEmail($email, $subject !== "" ? $subject : $title, $body, "", $fromEmail);
    }

    /** Message d'un visiteur à l'administrateur de l'annuaire, même principe */
    function sendContactEmailToAdmin($title, $text, $fromEmail)
    {
        return $this->sendEmail($this->adminEmail, $title, self::visitorText($text), "", $fromEmail);
    }

    function sendNewsletterTaskFinished()
    {
        return $this->taskFinished('Sending the newsletter is finished successfully.');
    }

    function sendSiteBacklinkTaskFinished()
    {
        return $this->taskFinished('The search for backlinks is finished successfully.');
    }

    function sendSiteThumbTaskFinished()
    {
        return $this->taskFinished('The updating of thumbs is finished successfully.');
    }

    /** Fin d'une tâche de fond : message à l'administrateur */
    private function taskFinished($phrase)
    {
        return Lang::using(Lang::default(), function () use ($phrase) {
            return $this->sendEmailToAdmin(_t($phrase), _t($phrase) . _t('You can go in your administration for further informations.'));
        });
    }

    /**
     * En-têtes d'un message ; $replyTo : adresse à laquelle répondre, si ce n'est pas l'expéditeur.
     * $boundary : message en deux versions (texte et HTML, multipart/alternative) ; sans lui, HTML seul.
     */
    function createMailHeaders($from, $replyTo = "", $boundary = "")
    {
        $from = self::address($from);
        $replyTo = self::address($replyTo);
        return "From: " . $from . "\r\n"
             . "Reply-To: " . ($replyTo !== "" ? $replyTo : $from) . "\r\n"
             . "MIME-Version: 1.0\r\n"
             . ($boundary !== ""
                ? "Content-Type: multipart/alternative; boundary=\"" . $boundary . "\""
                : "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64");
    }

    /**
     * Corps d'un message en deux versions : texte brut (messageries qui n'affichent pas le HTML) et HTML habillé
     * aux couleurs de l'annuaire (components/EmailLayout.php). Chaque partie en base64 (lignes courtes).
     * @return array [corps, séparateur des parties]
     */
    private function buildBody($subject, $text, $to)
    {
        $html = (string) $text;
        try {
            $forAdmin = $to !== "" && $to === self::address($this->adminEmail);
            if (stripos($html, '<html') === false) {
                $plain = EmailLayout::plain($html, $forAdmin, $this->context);
                $html = EmailLayout::wrap($subject, $html, $forAdmin, null, null, $this->context);
            } else {
                $plain = EmailLayout::text($html);
            }
        } catch (Throwable $e) {
            // Un habillage impossible (réglage illisible...) ne doit jamais bloquer l'envoi : le texte part tel quel
            $plain = trim(html_entity_decode(strip_tags(preg_replace('#<br\s*/?>#i', "\n", (string) $text)), ENT_QUOTES, 'UTF-8')) . "\n";
        }
        $boundary = "sa-" . bin2hex(random_bytes(12));
        $part = function ($type, $content) use ($boundary) {
            return "--" . $boundary . "\r\n"
                 . "Content-Type: " . $type . "; charset=UTF-8\r\n"
                 . "Content-Transfer-Encoding: base64\r\n\r\n"
                 . rtrim(chunk_split(base64_encode($content))) . "\r\n";
        };
        return array($part("text/plain", $plain) . $part("text/html", $html) . "--" . $boundary . "--", $boundary);
    }

    /**
     * Envoie un message en HTML. Expéditeur : $fromEmail, ou l'adresse d'expédition de l'annuaire.
     * @return bool false si une adresse manque ou si le serveur refuse l'envoi ; la raison est gardée (lastError)
     */
    function sendEmail($email, $subject, $text, $fromEmail = "", $replyTo = "")
    {
        $to = self::address($email);
        $from = self::address($fromEmail);
        if ($from === "") {
            $from = $this->senderAddress();
        }
        if ($to === "" || $from === "") {
            $this->lastError = $to === "" ? "adresse du destinataire absente ou invalide" : "adresse d'expédition absente";
            self::remember(false, $this->lastError);
            return false;
        }
        // Sujet sur une ligne, en UTF-8 (RFC 2047)
        $plainSubject = EmailLayout::cleanSubject(trim(preg_replace('/[\r\n]+/', ' ', (string) $subject)));
        // Habillage dans la langue du destinataire, sauf si l'appelant l'a déjà choisie (Lang::using)
        list($body, $boundary) = Lang::isPinned() ? $this->buildBody($plainSubject, $text, $to)
            : Lang::using($this->recipientLanguage($to), function () use ($plainSubject, $text, $to) {
                return $this->buildBody($plainSubject, $text, $to);
            });
        $this->context = "";
        return $this->transport($to, '=?UTF-8?B?' . base64_encode($plainSubject) . '?=', $body,
                               $this->createMailHeaders($from, $replyTo, $boundary));
    }

    /** Adresse d'expédition : celle des réglages (Réglages > E-mails), sinon celle du premier administrateur */
    function senderAddress()
    {
        $own = self::address(Config::get("mailFromAddress", ""));
        return $own !== "" ? $own : self::address($this->adminEmail);
    }

    /** L'administrateur a choisi l'envoi par un serveur SMTP, et l'a nommé */
    public static function smtpEnabled()
    {
        return (string) Config::get("mailTransport", "mail") === "smtp" && trim((string) Config::get("smtpHost", "")) !== "";
    }

    /** Raison du dernier échec de cette page, ou chaîne vide */
    function getLastError()
    {
        return $this->lastError;
    }

    /**
     * Remise au serveur de messagerie (point unique, remplacé dans les essais) : serveur SMTP des réglages,
     * sinon fonction mail() de PHP. Le résultat est noté dans save/mail-status.json, que l'administration affiche.
     */
    protected function transport($to, $subject, $body, $headers)
    {
        if (self::smtpEnabled()) {
            $from = preg_match('/^From: (\S+)/m', $headers, $m) ? $m[1] : "";
            $host = parse_url((string) Config::get("siteRootUrl"), PHP_URL_HOST);
            $message = "Date: " . date("r") . "\r\n"
                     . "To: " . $to . "\r\n"
                     . "Subject: " . $subject . "\r\n"
                     . "Message-ID: <" . bin2hex(random_bytes(12)) . "@" . ($host ? $host : "localhost") . ">\r\n"
                     . $headers . "\r\n\r\n" . $body;
            $smtp = new SmtpClient(Config::get("smtpHost"), Config::get("smtpPort", "587"), Config::get("smtpEncryption", "tls"),
                                   Config::get("smtpUser", ""), Config::get("smtpPassword", ""));
            $sent = $smtp->send($from, $to, $message);
            $reason = $sent ? "" : "SMTP, " . $smtp->error;
        } else {
            $sent = (bool) @mail($to, $subject, $body, $headers);
            $reason = "";
            if (!$sent) {
                $last = error_get_last();
                $reason = "la fonction mail() de PHP a refusé le message"
                        . ($last && strpos((string) $last["message"], "mail(") === 0 ? " (" . $last["message"] . ")" : "");
            }
        }
        $this->lastError = $reason;
        self::remember($sent, $reason);
        return $sent;
    }

    /** Résultat des envois : dates du dernier envoi accepté et du dernier refus, raison du refus */
    public static function status()
    {
        $json = @file_get_contents(CODE_ROOT_DIR . self::STATUS_FILE);
        $status = $json ? json_decode($json, true) : null;
        return (is_array($status) ? $status : array()) + array("lastSuccessAt" => 0, "lastFailureAt" => 0, "lastFailure" => "", "failures" => 0);
    }

    /** Note un envoi : un refus s'ajoute au compteur, un envoi accepté le remet à zéro */
    private static function remember($sent, $reason)
    {
        $status = self::status();
        if ($sent) {
            $status["lastSuccessAt"] = time();
            $status["failures"] = 0;
        } else {
            $status["lastFailureAt"] = time();
            $reason = (string) $reason;
            if (!mb_check_encoding($reason, "UTF-8")) {
                $reason = mb_convert_encoding($reason, "UTF-8", "Windows-1252");
            }
            $status["lastFailure"] = mb_substr($reason, 0, 400);
            $status["failures"] = (int) $status["failures"] + 1;
        }
        $json = json_encode($status, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json !== false) {
            @file_put_contents(CODE_ROOT_DIR . self::STATUS_FILE, $json, LOCK_EX);
        }
    }

    /** Adresse e-mail valide, ou chaîne vide (un retour à la ligne ajouterait des en-têtes au message) */
    private static function address($email)
    {
        $email = trim((string) $email);
        if ($email === "" || preg_match('/[\r\n,;<>]/', $email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "";
        }
        return $email;
    }

    /** Texte tapé par un visiteur, pour le corps HTML : échappé, retours à la ligne gardés */
    private static function visitorText($text)
    {
        return nl2br(htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'));
    }
}
