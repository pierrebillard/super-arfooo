<?php
/**
 * Super Arfooo - administration : configuration (réglages généraux, messages et e-mails, moyens de
 * paiement, offres, protection anti-spam, apparence, forfaits)
 *
 * Réécrit en novembre 2026.
 */

class Admin_SettingController extends AppController
{
    /** Réglages à plusieurs valeurs, enregistrés séparés par « | » */
    private static $checkboxFields = array("supportedUrlSchemes", "searchEngineSearchIn");

    /** Nombres des réglages généraux : clé => array(minimum, maximum) appliqués à l'enregistrement */
    const NUMBER_BOUNDS = array(
        "sitesPerPageInCategory" => array(1, 200), "sitesPerPageInKeywords" => array(1, 200), "sitesPerPageInSearch" => array(1, 200),
        "maxNewsCount" => array(1, 500), "maxTopRankCount" => array(1, 500), "homeLatestCount" => array(1, 30), "countOfSubcategoriesUnderCategory" => array(0, 50),
        "siteNoveltyPeriod" => array(0, 365), "numberOfCharactersForItemDescription" => array(0, 2000),
        "maxCategoriesCountPerSite" => array(1, 100), "maxSubpagesCountPerSite" => array(1, 1000), "maxKeywordsCountPerSite" => array(0, 100),
        "minNumberOfTagInTagCloud" => array(0, 1000), "numberOfTagInTagCloud" => array(1, 200),
        "randomSitesInDetailsCount" => array(0, 50), "randomSitesInDetailsDescriptionLength" => array(0, 1000),
        "selectionSitesCount" => array(0, 50), "selectionPeriod" => array(1, 365), "deletionPeriodOfTopReferrers" => array(1, 3650),
        "itemGalleryImagesMaxCount" => array(0, 100), "itemGalleryImageMaxWeight" => array(50, 20000),
        "numberOfItemsForRssParsing" => array(1, 50), "numberOfCharactersForRssParsing" => array(0, 2000), "magpieRssCacheMaxAgeDays" => array(1, 365),
        "searchEngineLikeMethodWordMinLength" => array(1, 20), "searchEngineLikeMethodWordMaxLength" => array(1, 50),
        "minSiteDescriptionLength" => array(0, 20000), "siteDescriptionMaxLength" => array(100, 50000),
        "siteDetailsCacheLifeTime" => array(60, 604800),
        "mediumThumbWidth" => array(16, 2000), "mediumThumbHeight" => array(16, 2000), "smallThumbWidth" => array(16, 2000),
        "smallThumbHeight" => array(16, 2000), "microThumbWidth" => array(16, 2000), "microThumbHeight" => array(16, 2000),
    );

    /**
     * Réglages internes ou gérés par une page dédiée (avec ses propres contrôles) : le formulaire général
     * ne peut pas les écraser, même si un champ portant leur nom lui est ajouté.
     */
    private static $protectedKeys = array(
        "antispamSecret", "swAccountKey", "turnstileSecretKey", "turnstileSiteKey", "turnstileEnabled",
        "indexNowKey", "indexNowLastPing", "campaignFilters", "selectionGenerationDate", "selectionSiteIds",
        "templateName", "topReferrersLastResetDate", "blockDisposableEmails", "disposableEmailExceptions",
        "updateCheckEnabled", "freeValidationHours", "freeAutoValidationEnabled", "freeAutoMinHours",
        "freeAutoMaxHours", "refundOnFinalRefusal", "watermarkImageSrc", "categoryDetectionEnabled",
        "adSalesInstalled", "adPromoPercent", "adPromoEnd", "adminFirstLoginPending", "adminChecklist",
        "freeSensitiveThemesAllowed", "googleClientId", "googleClientSecret", "facebookAppId", "facebookAppSecret",
    );

    /** Moyens de paiement gérés : PayPal (API Orders v2) et Stripe (Checkout). Allopass a fermé. */
    private static $paymentProcessorIds = array("PayPal", "Stripe");

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Réglages généraux (le formulaire est rempli par le JavaScript à partir de settingJSON) */
    function indexAction()
    {
        $languages = $this->getAvailableLanguages();
        $this->set("languageOptions", $languages);
        SettingsForm::setLanguages($languages);
        $this->set("settingsSections", SettingsForm::sections());
        $settings = $this->setting->getArray(null, "value");
        // Langues actives : une case par langue (codes séparés par des virgules dans le réglage)
        $settings["languages[]"] = Lang::active();
        unset($settings["languages"]);
        foreach (self::$checkboxFields as $field) {
            $values = isset($settings[$field]) ? (string) $settings[$field] : "";
            unset($settings[$field]);
            $settings[$field . "[]"] = explode("|", $values);
        }
        $admin = $this->user->findByPk($this->userId, "email");
        $settings['adminEmail'] = $admin ? $admin->email : "";
        $this->set("settingJSON", JsonView::php2js($settings));
        // Retour d'un enregistrement (message « Réglages enregistrés »), première connexion après l'installation
        $this->set("saved", !empty($_GET['saved']));
        $this->set("welcome", !empty($_GET['welcome']));
    }

    /** Langues installées : code => nom ($languageName du fichier de langue), par ordre alphabétique */
    function getAvailableLanguages()
    {
        $languages = array();
        foreach (new DirectoryIterator(CODE_ROOT_DIR . 'admin/languages/') as $file) {
            if ($file->isDot() || !preg_match('#^(.+)\.php$#', $file->getFilename(), $m)) {
                continue;
            }
            $path = CODE_ROOT_DIR . 'languages/' . $file->getFilename();
            if (!is_file($path)) {
                continue;
            }
            $head = (string) file_get_contents($path, false, null, 0, 4096);
            if (preg_match("#languageName = '(.*?)';#", $head, $name)) {
                $languages[$m[1]] = $name[1];
            }
        }
        // Langues ajoutées dans Annuaire > Traductions sans fichier livré (1.7.0) : textes anglais en attendant
        foreach (Lang::declared() as $code => $name) {
            if (!isset($languages[$code])) {
                $languages[$code] = $name;
            }
        }
        asort($languages);
        return $languages;
    }

    /** Enregistrement des réglages généraux, du filigrane et des boutons d'action de la page */
    function saveAction()
    {
        // Le format d'adresse avancé n'a de sens qu'avec la réécriture d'URL : on le coupe seulement si la
        // réécriture est envoyée à « Non ». Un enregistrement partiel (sans ce champ) ne doit rien changer.
        if (isset($this->request->urlRewriting) && empty($this->request->urlRewriting)) {
            $this->request->advancedUrlRewritingEnabled = "0";
        }
        foreach (array("refusedSitesCountMin", "bannedSitesCountMin", "webmastersCountMin") as $key) {
            if (isset($this->request->$key)) {
                $this->request->$key = (string) max(1, min(100000, (int) $this->request->$key));
            }
        }
        // Nombres de la page : jamais vides ni hors bornes. Un 0 dans « Sites par page » faisait planter les pages de
        // catégorie, de mot-clé et de recherche (division par zéro) ; une largeur d'image à 0 cassait les vignettes.
        foreach (self::NUMBER_BOUNDS as $key => $bounds) {
            if (isset($this->request->$key)) {
                $this->request->$key = (string) max($bounds[0], min($bounds[1], (int) $this->request->$key));
            }
        }
        // Longueurs de description et de mot recherché : le maximum n'est jamais sous le minimum
        foreach (array("minSiteDescriptionLength" => "siteDescriptionMaxLength",
                       "searchEngineLikeMethodWordMinLength" => "searchEngineLikeMethodWordMaxLength") as $min => $max) {
            if (isset($this->request->$min, $this->request->$max) && (int) $this->request->$max < (int) $this->request->$min) {
                $this->request->$max = $this->request->$min;
            }
        }
        // Service de lecture des pages (1.8.4) : une adresse http(s) complète, sinon rien (jamais un chemin local)
        if (isset($this->request->pageReaderUrl)) {
            $reader = trim((string) $this->request->pageReaderUrl);
            $this->request->pageReaderUrl = preg_match('#^https?://[^\s/]+[^\s]*$#i', $reader) ? $reader : "";
        }
        $indexNowWasEnabled = IndexNow::enabled();
        $languagesBefore = Lang::default() . "|" . implode(",", Lang::active());
        $activeBefore = Lang::active();
        $listsBefore = (string) Config::get("siteListsByLanguage", "0");
        $this->prepareLanguages();

        foreach ($this->request as $key => $value) {
            if ($key == "adminEmail") {
                // (l'ancien code enregistrait aussi une adresse mal formée)
                if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->user->updateByPk(array("email" => $value), $this->userId);
                }
                continue;
            }
            if (in_array($key, self::$protectedKeys, true) || strpos($key, "appearance") === 0 || $key === "settingsTab") {
                continue;
            }
            if (in_array($key, self::$checkboxFields, true) && is_array($value)) {
                $value = implode("|", $value);
            }
            // Seuls les réglages existants sont modifiés (SettingModel::set ne crée pas de réglage)
            $this->setting->set($key, $value);
            Config::set($key, $value);
        }

        // IndexNow vient d'être activé : on signale seulement ce qui sera publié à partir de maintenant
        if (!$indexNowWasEnabled && IndexNow::enabled()) {
            IndexNow::onEnable();
        }
        // Les pages listées dans le plan du site dépendent des réglages
        SeoSitemap::clearCache();
        // Langues changées : gabarits compilés refaits (en-tête : hreflang et sélecteur de langue)
        Config::set("defaultLanguage", Lang::clean((string) Config::get("language")));
        Lang::reset();
        if ($languagesBefore !== Lang::default() . "|" . implode(",", Lang::active())) {
            self::clearCompiledTemplates();
            // Langue qui vient d'être activée : ses e-mails et pages de départ, s'ils existent dans cette langue
            // (components/StarterMessages.php : français et anglais), au lieu des textes de la langue par défaut
            foreach (array_diff(Lang::active(), $activeBefore) as $lang) {
                ContentTranslation::seedMessages($lang);
            }
        }

        $this->saveWatermark();
        // Listes par langue mises ou retirées (1.8.2) : nouveau tirage de l'accueil, un par langue ou commun
        if ($listsBefore !== (string) Config::get("siteListsByLanguage", "0") && !isset($this->request->newSelectionButton)) {
            $this->site->generateNewSelection();
        }
        if (isset($this->request->newSelectionButton)) {
            $this->site->generateNewSelection();
        }
        if (isset($this->request->resetTopReferrersButton)) {
            $this->otherReferrerSite->removeAll();
        }
        Cacher::getInstance()->clean("all");
        // Retour sur l'onglet d'où l'on vient, avec le message « Réglages enregistrés »
        $tab = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $this->request->settingsTab);
        $this->redirect($this->moduleLink() . "?saved=1" . ($tab !== '' ? "#" . $tab : ""));
    }

    /**
     * Langues de l'annuaire envoyées par le formulaire : langue par défaut parmi les langues installées, langues
     * actives (cases cochées) en texte « fr,en », la langue par défaut toujours comprise. Un envoi partiel (sans le
     * repère languagesSent) ne change pas les langues actives.
     */
    private function prepareLanguages()
    {
        $installed = $this->getAvailableLanguages();
        if (isset($this->request->language) && !isset($installed[(string) $this->request->language])) {
            unset($this->request["language"]);
        }
        if (!isset($this->request->languagesSent)) {
            unset($this->request["languages"]);
            return;
        }
        $default = isset($this->request->language) ? (string) $this->request->language : Lang::default();
        $list = array();
        foreach ((array) $this->request->languages as $code) {
            $code = Lang::clean((string) $code);
            if ($code !== "" && isset($installed[$code]) && !in_array($code, $list, true)) {
                $list[] = $code;
            }
        }
        if (!in_array($default, $list, true)) {
            array_unshift($list, $default);
        }
        $this->request->languages = implode(",", $list);
        unset($this->request["languagesSent"]);
    }

    /** Gabarits compilés de toutes les parties du site et de toutes les langues (refaits à la page suivante) */
    private static function clearCompiledTemplates()
    {
        foreach (array_merge(glob(CODE_ROOT_DIR . 'compiled/*/*/*.php') ?: array(),
                             glob(CODE_ROOT_DIR . 'compiled/*/*/*/*.php') ?: array()) as $file) {
            @unlink($file);
        }
    }

    /** Filigrane des photos (uploads/custom/watermark.<extension>) */
    private function saveWatermark()
    {
        $file = new UploadedFile("imageWatermarkFile");
        $file->addFilter("extension", array("jpg", "gif", "png"));
        if (!$file->wasUploaded()) {
            return;
        }
        try {
            $file->validate();
            $name = "watermark." . $file->getFileExtension();
            $file->setSavePath(CODE_ROOT_DIR . "uploads/custom/");
            $file->setFileName($name);
            $file->save();
            $this->setting->set("watermarkImageSrc", $name);
        } catch (Exception $e) {
            // fichier refusé : l'ancien filigrane reste
        }
    }

    /** Messages et e-mails modifiables */
    function emailAction()
    {
        // « refuseSite » n'est plus envoyé (un refus passe par banSite, une correction par correctionSite) : masqué
        $this->set("emails", $this->customMessage->findAll((new Criteria())->add("type", "email")->add("messageId", "refuseSite", "<>")));
        $this->set("autocodeRows", EmailCodes::rows());

        // Envoi des e-mails : réglages, et résultat des derniers envois
        $mailer = Mailer::getInstance();
        $status = Mailer::status();
        $this->set("mailTransport", (string) Config::get("mailTransport", "mail") === "smtp" ? "smtp" : "mail");
        $this->set("smtpHost", (string) Config::get("smtpHost", ""));
        $this->set("smtpPort", (string) Config::get("smtpPort", "587"));
        $this->set("smtpEncryption", (string) Config::get("smtpEncryption", "tls"));
        $this->set("smtpUser", (string) Config::get("smtpUser", ""));
        $this->set("hasSmtpPassword", (string) Config::get("smtpPassword", "") !== "");
        $this->set("mailFromAddress", (string) Config::get("mailFromAddress", ""));
        $this->set("adminEmail", $mailer->getAdminEmail());
        $this->set("senderAddress", $mailer->senderAddress());
        $this->set("mailLastSuccess", $status["lastSuccessAt"] ? date("d/m/Y H:i", $status["lastSuccessAt"]) : "");
        $this->set("mailLastFailure", $status["lastFailureAt"] > $status["lastSuccessAt"] ? date("d/m/Y H:i", $status["lastFailureAt"]) : "");
        $this->set("mailLastReason", (string) $status["lastFailure"]);
        $this->set("mailFailures", (int) $status["failures"]);
        $test = isset($_GET["test"]) ? (string) $_GET["test"] : "";
        $this->set("mailTest", in_array($test, array("ok", "ko", "nosite"), true) ? $test : "");
        $this->set("mailSaved", !empty($_GET["saved"]));
    }

    /** Mode d'envoi des e-mails ; « sendTest » : un e-mail d'essai part aussitôt avec les nouveaux réglages */
    function saveMailAction()
    {
        $r = $this->request;
        $this->setting->set("mailTransport", (string) $r->mailTransport === "smtp" ? "smtp" : "mail");
        $this->setting->set("smtpHost", substr(preg_replace('/[^A-Za-z0-9.\-]/', "", (string) $r->smtpHost), 0, 190));
        $port = (int) $r->smtpPort;
        $this->setting->set("smtpPort", (string) ($port >= 1 && $port <= 65535 ? $port : 587));
        $encryption = (string) $r->smtpEncryption;
        $this->setting->set("smtpEncryption", in_array($encryption, array("tls", "ssl", "none"), true) ? $encryption : "tls");
        $this->setting->set("smtpUser", substr(trim(str_replace(array("\r", "\n"), "", (string) $r->smtpUser)), 0, 190));
        // Mot de passe laissé vide = on garde celui déjà enregistré ; il n'est jamais réaffiché
        if ((string) $r->smtpPassword !== "") {
            $this->setting->set("smtpPassword", substr((string) $r->smtpPassword, 0, 250));
        }
        if (!empty($r->clear_smtpPassword)) {
            $this->setting->set("smtpPassword", "");
        }
        $from = trim((string) $r->mailFromAddress);
        $this->setting->set("mailFromAddress", $from !== "" && filter_var($from, FILTER_VALIDATE_EMAIL) ? $from : "");
        Cacher::getInstance()->clean("tag", array("setting"));
        $this->redirect($this->moduleLink(empty($r->sendTest) ? "email" : "testMail") . (empty($r->sendTest) ? "?saved=1#envoi" : ""));
    }

    /** E-mail d'essai du mode d'envoi, à l'adresse du compte administrateur ; le résultat s'affiche sur la page */
    function testMailAction()
    {
        $mailer = Mailer::getInstance();
        $sent = $mailer->sendEmailToAdmin(_t("mail_test_subject"),
            "<p>" . _t("mail_test_body") . " " . (Mailer::smtpEnabled() ? _t("mail_transport_smtp") : _t("mail_transport_mail")) . ".</p>");
        $this->redirect($this->moduleLink("email") . "?test=" . ($sent ? "ok" : "ko") . "#envoi");
    }

    function editEmailAction($messageId)
    {
        $message = $this->customMessage->findByPk($messageId);
        if (empty($message)) {
            return $this->return404();
        }
        $this->set("message", $message);
        $this->set("autocodeRows", EmailCodes::rows());
        // Variable indispensable du modèle (rappelée sur la page), et avis quand elle vient d'être remise
        $this->set("requiredTag", isset(Mailer::REQUIRED_TAGS[$messageId]) ? Mailer::REQUIRED_TAGS[$messageId] : '');
        $this->set("tagRestored", !empty($_GET['restored']));
    }

    /** Message modifié ; le texte d'accueil et les conditions sortent du cache */
    function saveEditMessageAction()
    {
        $messageId = $this->request->get("messageId");
        $fields = array("title", "description");
        if (!empty($this->request->userText)) {
            $fields[] = "userText";
        }
        // Variable indispensable effacée ([confirm link], [unsubscribe link]) : le texte est gardé et la variable
        // remise en bas, puis la page du modèle le dit (sans elle, l'e-mail ne servirait plus à rien)
        $missing = Mailer::missingRequiredTag((string) $messageId, (string) $this->request->description);
        if ($missing !== '') {
            $this->request->description = Mailer::withRequiredTag((string) $messageId, (string) $this->request->description);
        }
        $this->customMessage->updateByPk($this->request->getArray($fields), $messageId);
        if ($missing !== '') {
            $this->redirect($this->moduleLink("editEmail/" . rawurlencode((string) $messageId)) . "?restored=1");
        }
        if (in_array($messageId, array("directoryDescription", "directoryCondition", "legalNotice", "aboutPage", "contactPage", "partnerPage"), true)) {
            Cacher::getInstance()->delete($messageId);
        }
        // Textes des pages Contact et Partenaires : retour sur leur page de réglage
        $page = array_search($messageId, CustomMessageModel::PAGE_TEXTS, true);
        if ($page !== false) {
            $this->redirect($this->moduleLink("pageText/" . $page) . "?saved=1");
        }
        // Description et conditions : retour sur leur propre page (avant, sur la page des e-mails, sans message)
        if ($messageId === "directoryCondition") {
            $this->redirect($this->moduleLink("condition") . "?saved=1");
        }
        if ($messageId === "directoryDescription") {
            $this->redirect($this->moduleLink("description") . "?saved=1");
        }
        if ($messageId === "legalNotice") {
            $this->redirect($this->moduleLink("legalNotice") . "?saved=1");
        }
        if ($messageId === "aboutPage") {
            $this->redirect($this->moduleLink("about") . "?saved=1");
        }
        $this->redirect($this->moduleLink("email"));
    }

    /** Nouveau message type (refus, correction...) */
    function saveNewEmailAction()
    {
        $message = new CustomMessageRecord();
        $message->fromArray($this->request->getArray(array("title", "description", "userText")));
        $message->messageId = "own" . bin2hex(random_bytes(8));
        $message->save();
        $this->redirect($this->moduleLink("email"));
    }

    /** Suppression d'un message type créé par l'administrateur (jamais d'un message du script) */
    function deleteEmailAction($messageId)
    {
        $c = new Criteria();
        $c->add("messageId", $messageId);
        $c->add("userDefined", "1");
        $this->customMessage->del($c);
        $this->redirect($this->moduleLink("email"));
    }

    /** Texte de présentation de l'annuaire */
    function descriptionAction()
    {
        $this->set("saved", !empty($_GET['saved']));
        $this->set("message", $this->customMessage->findByPk("directoryDescription"));
    }

    /** Conditions d'utilisation */
    function conditionAction()
    {
        $message = $this->customMessage->findByPk("directoryCondition");
        $this->set("message", $message);
        // Modèle à adapter (components/TermsTemplate.php), proposé par un bouton ; rappel si le texte est encore celui
        // d'attente de l'installation (« pas encore rédigées ») ou vide
        $this->set("termsModelJson", json_encode(TermsTemplate::html(Lang::default() === "en" ? "en" : "fr"),
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
        $text = $message ? trim(strip_tags((string) $message->description)) : '';
        $this->set("termsEmpty", $text === '' || strpos($text, 'pas encore rédigées') !== false || strpos($text, 'not been written yet') !== false);
        $this->set("saved", !empty($_GET['saved']));
    }

    /** Page « À propos » : la page publique et son lien en pied de page n'existent qu'une fois le texte rédigé */
    function aboutAction()
    {
        $this->set("message", $this->customMessage->findByPk("aboutPage"));
        $this->set("aboutEmpty", !$this->customMessage->hasAboutPage());
        $this->set("saved", !empty($_GET['saved']));
    }

    /**
     * Texte libre d'une page publique (1.4.0) : encadré au-dessus du formulaire de Contact, texte sous la liste des
     * Partenaires. Vide = la page reste comme avant.
     */
    function pageTextAction($page = '')
    {
        if (!isset(CustomMessageModel::PAGE_TEXTS[$page])) {
            $this->redirect($this->moduleLink("pageText/contact"));
        }
        $messageId = CustomMessageModel::PAGE_TEXTS[$page];
        $this->set("page", $page);
        $this->set("messageId", $messageId);
        $this->set("message", $this->customMessage->findByPk($messageId));
        $this->set("textEmpty", $this->customMessage->getPageTextHtml($messageId) === '');
        $this->set("publicUrl", $page === 'contact' ? '/contact' : '/partner');
        $this->set("pageOpen", $page === 'contact' ? (bool) Config::get("contactPageEnabled")
            : PartnerModel::onPage() && $this->partner->hasVisible());
        $this->set("saved", !empty($_GET['saved']));
    }

    /** Mentions légales : la page publique et son lien en pied de page n'existent qu'une fois le texte rédigé */
    function legalNoticeAction()
    {
        $message = $this->customMessage->findByPk("legalNotice");
        $this->set("message", $message);
        $lang = Lang::default() === "en" ? "en" : "fr";
        $this->set("legalModelJson", json_encode(LegalNoticeTemplate::html($lang, LegalNoticeTemplate::siteName()),
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
        $this->set("legalEmpty", !$this->customMessage->hasLegalNotice());
        // Passages du modèle encore entre crochets (« [numéro] ») : rappel tant qu'il en reste
        $plain = $message ? html_entity_decode(strip_tags((string) $message->description), ENT_QUOTES, 'UTF-8') : '';
        // (sans compter une adresse e-mail masquée : « contact [arobase] site [point] fr »)
        $plain = preg_replace('/\[\s*(arobase|at|point|dot)\s*\]/iu', '', $plain);
        $this->set("legalBrackets", (bool) preg_match('/\[[^\]\n]{2,80}\]/u', $plain));
        $this->set("saved", !empty($_GET['saved']));
    }

    /**
     * Envoie à l'administrateur un exemple de l'e-mail choisi, avec une fiche tirée au hasard.
     * Le lien de confirmation d'exemple pointe vers l'espace webmaster (il menait à l'administration).
     */
    function sendTestEmailAction($messageId)
    {
        $c = new Criteria();
        $c->addOrder("RAND()");
        $c->setLimit(1);
        $site = $this->site->find($c);

        $sent = false;
        if ($site) {
            $mailer = Mailer::getInstance();
            $adminEmail = $mailer->getAdminEmail();
            $confirmLink = Config::get("siteRootUrl") . AppRouter::getRewrittedUrl("/webmaster/confirmSiteEmail/testcode", false);

            switch ($messageId) {
                case "submitSite":
                    $sent = $mailer->sendAdminNotification($site);
                    break;
                case "webmasterSubmitSite":
                    $sent = $mailer->sendWebmasterNotification($site, $adminEmail);
                    break;
                case "validateSite":
                    $site->status = "validated";
                    $sent = $mailer->sendSiteStateUpdate($adminEmail, $site);
                    break;
                case "refuseSite":
                    $site->status = "refused";
                    $sent = $mailer->sendSiteStateUpdate($adminEmail, $site);
                    break;
                case "newsletterEmailAdd":
                case "newsletterEmailDel":
                case "siteEmail":
                case "userEmail":
                    $sent = $mailer->sendEmailConfirmation($messageId, $adminEmail, $confirmLink);
                    break;
                default:
                    $message = $this->customMessage->findByPk($messageId);
                    if ($message) {
                        $site->status = "validated";
                        $sent = $mailer->sendSiteStateUpdate($adminEmail, $site, $message->title, $message->description);
                    }
            }
        }
        // Sans fiche, pas d'exemple pour remplir les variables du message : on le dit, au lieu d'un faux échec
        $this->redirect($this->moduleLink("email") . "?test=" . ($sent ? "ok" : ($site ? "ko" : "nosite")) . "#envoi");
    }

    function paymentProcessorAction()
    {
        $c = new Criteria();
        $c->add("processorId", self::$paymentProcessorIds, "IN");
        $this->set("paymentProcessors", $this->paymentProcessor->findAll($c));
        // Les prix s'affichent dans une seule devise : deux moyens de paiement en devises différentes se signalent
        $this->set("mixedCurrencies", Money::mixedCurrencies());

        // Journal des erreurs : cause et conseil préparés ici, le modificateur |lang ne lit que des clés fixes
        $errors = PaymentLog::recent();
        foreach ($errors as &$error) {
            $error['when'] = date('d/m/Y H:i', strtotime($error['lastDate']));
            $error['stepText'] = _t('paymentLog_step_' . $error['step']);
            $error['causeText'] = _t('paymentLog_cause_' . $error['cause']);
            $error['adviceText'] = _t('paymentLog_advice_' . $error['cause']);
        }
        unset($error);
        $this->set("paymentErrors", $errors);
        $this->set("hasReadKey", PaymentLog::hasKey());
        $this->set("readUrl", $this->siteOrigin() . AppRouter::getRewrittedUrl("/payment/journal"));
        // Montrée une seule fois, juste après sa création
        $this->set("newReadKey", (string) $this->session->get("paymentLogNewKey"));
        $this->session->del("paymentLogNewKey");
        $this->set("token", $this->adminFormToken());
    }

    /** Clé de lecture du journal des erreurs de paiement : création (remplace l'ancienne) ou suppression */
    function paymentLogKeyAction()
    {
        if ($this->validAdminPost()) {
            if ((string) $this->request->do === 'remove') {
                PaymentLog::removeKey();
            } else {
                $this->session->set("paymentLogNewKey", PaymentLog::createKey());
            }
        }
        $this->redirect($this->moduleLink("paymentProcessor") . "#suivi");
    }

    /** Moyen de paiement géré et présent en base, sinon retour à la liste */
    private function knownProcessor($processorId)
    {
        $processor = in_array($processorId, self::$paymentProcessorIds, true) ? $this->paymentProcessor->findByPk($processorId) : null;
        if (empty($processor)) {
            $this->redirect($this->moduleLink("paymentProcessor"));
        }
        return $processor;
    }

    function editPaymentProcessorAction($processorId)
    {
        $processor = $this->knownProcessor($processorId);
        $this->set("paymentProcessor", $processor);
        // Les clés secrètes ne sont jamais réaffichées : on indique seulement si elles sont saisies
        $this->set("hasSecretKey", trim((string) $processor->secretKey) !== '');
        $this->set("hasWebhookSecret", trim((string) $processor->webhookSecret) !== '');
        $root = parse_url((string) Config::get('siteRootUrl'));
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
                . (isset($root['port']) ? ':' . $root['port'] : '');
        $this->set("stripeWebhookUrl", $origin . AppRouter::getRewrittedUrl("/payment/stripeWebhook"));
    }

    function savePaymentProcessorAction($processorId)
    {
        $processor = $this->knownProcessor($processorId);
        $data = $this->request->getArray(array("displayName", "active", "currency", "testMode", "publicKey", "feePercent", "feeFixed"));
        $data['feePercent'] = max(0, min(50, round((float) str_replace(',', '.', (string) $data['feePercent']), 2)));
        $data['feeFixed'] = max(0, min(10, round((float) str_replace(',', '.', (string) $data['feeFixed']), 2)));
        $data['currency'] = strtoupper(substr(preg_replace('/[^a-z]/i', '', (string) $data['currency']), 0, 3)) ?: 'EUR';
        $data['publicKey'] = trim((string) $data['publicKey']);
        // TVA (1.8.0) : seulement pour Stripe, valeurs fermées. Un seul choix : aucune, Stripe Tax ou Managed Payments
        if ($processorId === 'Stripe') {
            $taxMode = (string) $this->request->taxMode;
            $data['automaticTax'] = $taxMode === 'stripe_tax' ? '1' : '0';
            $data['managedPayments'] = $taxMode === 'managed' ? '1' : '0';
            $data['taxBehavior'] = (string) $this->request->taxBehavior === 'exclusive' ? 'exclusive' : 'inclusive';
            $data['paypalButton'] = (string) $this->request->paypalButton === '1' ? '1' : '0';
        }

        // Clé laissée vide = on garde celle déjà enregistrée
        foreach (array("secretKey", "webhookSecret") as $field) {
            $value = trim((string) $this->request->$field);
            if ($value !== '') {
                $data[$field] = $value;
            }
            if ($this->request->{"clear_" . $field}) {
                $data[$field] = '';
            }
        }
        $processor->fromArray($data);
        $processor->save();
        $this->redirect($this->moduleLink("paymentProcessor"));
    }

    /**
     * Offres : prix, délai promis, mise en avant, créneau de validation automatique,
     * et montant réellement perçu après les frais de chaque moyen de paiement.
     */
    function offersAction()
    {
        $this->set("currencySymbol", Money::symbol());
        $all = Config::getAll();
        $c = new Criteria();
        $c->add("code", "", "<>");
        $c->addOrder("position");
        $packages = $this->package->findAll($c);

        $pc = new Criteria();
        $pc->add("processorId", self::$paymentProcessorIds, "IN");
        $processors = $this->paymentProcessor->findAll($pc);

        foreach ($packages as &$p) {
            $p['nets'] = array();
            foreach ($processors as $pr) {
                $fee = round((float) $p['amount'] * (float) $pr['feePercent'] / 100 + (float) $pr['feeFixed'], 2);
                $p['nets'][] = array(
                    'name' => $pr['processorId'],
                    'fee' => number_format($fee, 2, ',', ' '),
                    'net' => number_format(max(0, (float) $p['amount'] - $fee), 2, ',', ' '),
                    // Taxe comprise dans le prix (Managed Payments, ou Stripe Tax taxe comprise) : la TVA, qui dépend
                    // du pays du client, sort aussi du montant ; le perçu affiché est donc avant TVA
                    'beforeTax' => (isset($pr['managedPayments']) && (string) $pr['managedPayments'] === '1')
                        || (isset($pr['automaticTax']) && (string) $pr['automaticTax'] === '1'
                            && (string) ($pr['taxBehavior'] ?? 'inclusive') === 'inclusive'),
                );
            }
            $p['slotTooLate'] = (int) $p['autoMaxHours'] > (int) $p['validationHours'];
        }
        unset($p);

        $free = array(
            'validationHours' => isset($all['freeValidationHours']) ? (int) $all['freeValidationHours'] : 48,
            'autoValidationEnabled' => !empty($all['freeAutoValidationEnabled']),
            'autoMinHours' => isset($all['freeAutoMinHours']) ? (int) $all['freeAutoMinHours'] : 24,
            'autoMaxHours' => isset($all['freeAutoMaxHours']) ? (int) $all['freeAutoMaxHours'] : 30,
        );
        $free['slotTooLate'] = $free['autoMaxHours'] > $free['validationHours'];
        $free['sensitiveThemesAllowed'] = !empty($all['freeSensitiveThemesAllowed']);

        $this->set("packages", $packages);
        $this->set("processors", $processors);
        $this->set("free", $free);
        $this->set("refundOnFinalRefusal", !empty($all['refundOnFinalRefusal']));
        // Remboursements refusés par PayPal ou Stripe : à faire à la main depuis leur tableau de bord
        $rc = new Criteria();
        $rc->add("status", "refund_failed");
        $this->set("failedRefunds", $this->payment->findAll($rc, "paymentId, processorId, amount, siteId, createDate"));
        $this->set("saved", !empty($_GET['saved']));
    }

    function saveOffersAction()
    {
        $hours = function ($v, $default) {
            $v = (int) $v;
            return ($v >= 0 && $v <= 720) ? $v : $default;
        };
        $r = $this->request;

        // Offre gratuite
        // Créneau de validation automatique des fiches gratuites : jusqu'à 180 jours (4 320 h), comme le délai
        // annoncé (1.8.2 ; les offres payantes gardent 720 h)
        $freeSlot = function ($v, $default) {
            $v = (int) $v;
            return ($v >= 0 && $v <= 4320) ? $v : $default;
        };
        $min = $freeSlot($r->freeAutoMinHours, 24);
        $max = max($min, $freeSlot($r->freeAutoMaxHours, 30));
        // Délai des fiches gratuites : jusqu'à 180 jours (4 320 h), pour pousser vers une offre payante plus rapide
        $freeHours = (int) $r->freeValidationHours;
        $this->setting->set('freeValidationHours', ($freeHours >= 1 && $freeHours <= 4320) ? $freeHours : 48);
        $this->setting->set('freeAutoValidationEnabled', empty($r->freeAutoValidationEnabled) ? '0' : '1');
        $this->setting->set('freeAutoMinHours', $min);
        $this->setting->set('freeAutoMaxHours', $max);
        // Thèmes rencontre, tchat et voyance acceptés : ligne des cartes de la page publique des offres (migration 054)
        $this->setting->set('freeSensitiveThemesAllowed', empty($r->freeSensitiveThemesAllowed) ? '0' : '1');
        // Remboursement d'une fiche payante refusée définitivement : choix de chaque annuaire
        $this->setting->set('refundOnFinalRefusal', empty($r->refundOnFinalRefusal) ? '0' : '1');

        // Offres payantes
        foreach ((array) $r->offer as $packageId => $o) {
            $package = $this->package->findByPk((int) $packageId);
            if (empty($package) || $package->code === '' || !is_array($o)) {
                continue;
            }
            $amount = round((float) str_replace(',', '.', (string) ($o['amount'] ?? $package->amount)), 2);
            $min = $hours($o['autoMinHours'] ?? 12, 12);
            $max = max($min, $hours($o['autoMaxHours'] ?? 20, 20));
            $package->amount = $amount > 0 ? $amount : $package->amount;
            $package->validationHours = max(1, $hours($o['validationHours'] ?? 24, 24));
            $package->featuredDays = $hours($o['featuredDays'] ?? 0, 0);
            $package->autoValidationEnabled = empty($o['autoValidationEnabled']) ? '0' : '1';
            $package->sensitiveThemesAllowed = empty($o['sensitiveThemesAllowed']) ? '0' : '1';
            $package->autoMinHours = $min;
            $package->autoMaxHours = $max;
            $package->save();
        }

        // Les fiches déjà en attente reprennent un créneau selon les nouveaux réglages
        $c = new Criteria();
        $c->add("status", "waiting");
        $this->site->update(array("autoValidateAt" => null, "autoValidationBlocked" => null), $c);
        Cacher::getInstance()->clean("tag", array("setting"));
        $this->redirect($this->moduleLink("offers") . "?saved=1");
    }

    /**
     * Protection anti-spam : Cloudflare Turnstile en mode invisible, adresses e-mail jetables.
     * Le champ piège et le délai minimal sont toujours actifs (components/AntiSpam.php).
     */
    function antispamAction()
    {
        $root = parse_url((string) Config::get('siteRootUrl'));
        $this->set("host", isset($root['host']) ? $root['host'] : '');
        $this->set("turnstileWanted", (string) Config::get('turnstileEnabled', '0') === '1');
        $this->set("turnstileActive", AntiSpam::turnstileEnabled());
        $this->set("siteKey", AntiSpam::siteKey());
        $this->set("hasSecretKey", trim((string) Config::get('turnstileSecretKey', '')) !== '');
        $this->set("blockDisposable", (string) Config::get('blockDisposableEmails', '1') === '1');
        $this->set("disposableCount", number_format(AntiSpam::disposableCount(), 0, ',', ' '));
        $this->set("exceptions", (string) Config::get('disposableEmailExceptions', ''));
        $check = isset($_GET['check']) ? (string) $_GET['check'] : '';
        $this->set("check", in_array($check, array('ok', 'bad_secret', 'unreachable', 'missing'), true) ? $check : '');
        $this->set("saved", !empty($_GET['saved']));
    }

    /**
     * Connexion avec Google et Facebook (1.5.0, components/SocialLogin.php) : adresses à recopier chez Google et chez
     * Facebook, pas-à-pas, identifiants des deux applications. Les clés secrètes ne sont jamais réaffichées.
     */
    function socialLoginAction()
    {
        $root = rtrim((string) Config::get('siteRootUrl'), '/');
        $host = parse_url($root, PHP_URL_HOST);
        $this->set("homeUrl", $root . '/');
        $this->set("domain", is_string($host) ? preg_replace('/^www\./i', '', $host) : '');
        $this->set("privacyUrl", $root . '/' . AppRouter::getRewrittedUrl('/info/useCondition', false));
        $this->set("deletionUrl", $root . '/' . AppRouter::getRewrittedUrl('/info/dataDeletion', false));
        $this->set("iconUrl", Config::get('appearanceFavicon') ? $root . '/uploads/appearance/' . rawurlencode((string) Config::get('appearanceFavicon')) : '');
        $providers = array();
        foreach (SocialLogin::PROVIDERS as $provider) {
            list($id, $secret) = SocialLogin::credentials($provider);
            $providers[$provider] = array(
                'id' => $id,
                'hasSecret' => $secret !== '',
                'active' => SocialLogin::enabled($provider),
                'redirectUri' => SocialLogin::redirectUri($provider),
                'tryUrl' => SocialLogin::redirectUri($provider),
            );
        }
        $this->set("providers", $providers);
        $this->set("registrationEnabled", (bool) Config::get("registrationOfWebmastersEnabled"));
        $this->set("token", $this->adminFormToken());
        $result = isset($_GET['result']) ? (string) $_GET['result'] : '';
        $this->set("result", in_array($result, array('saved', 'token'), true) ? $result : '');
    }

    function saveSocialLoginAction()
    {
        if (!$this->validAdminPost()) {
            $this->redirect($this->moduleLink("socialLogin") . "?result=token");
        }
        $r = $this->request;
        // Formats des identifiants : ID client Google « ….apps.googleusercontent.com », ID d'application Facebook en chiffres
        $this->setting->set('googleClientId', substr(preg_replace('/[^A-Za-z0-9._-]/', '', (string) $r->googleClientId), 0, 200));
        $this->setting->set('facebookAppId', substr(preg_replace('/[^0-9]/', '', (string) $r->facebookAppId), 0, 32));
        // Clé secrète laissée vide : on garde celle déjà enregistrée
        foreach (array('googleClientSecret', 'facebookAppSecret') as $key) {
            $secret = substr(preg_replace('/[^A-Za-z0-9_.-]/', '', (string) $r->$key), 0, 200);
            if ($secret !== '') {
                $this->setting->set($key, $secret);
            }
            $clear = 'clear_' . $key;
            if (!empty($r->$clear)) {
                $this->setting->set($key, '');
            }
        }
        Cacher::getInstance()->clean("tag", array("setting"));
        $this->redirect($this->moduleLink("socialLogin") . "?result=saved");
    }

    /** Pays couverts par la navigation par localité : choix prêts à l'emploi et cases par pays */
    function geoAction()
    {
        $counts = array();
        foreach ((array) Database::getInstance()->sqlGetAll("SELECT geoCountryId, COUNT(*) AS n FROM " . Config::get("DB_PREFIX") . "sites"
            . " WHERE geoCountryId IS NOT NULL GROUP BY geoCountryId") as $row) {
            $counts[(int) $row['geoCountryId']] = (int) $row['n'];
        }
        $continents = array();
        $active = 0;
        foreach ($this->geoCountry->getAllCountriesLocalized(Lang::default()) as $country) {
            $continents[strtolower($country->continent ?: 'other')][] = array(
                'id' => (int) $country->countryId, 'code' => $country->code, 'name' => $country->name,
                'active' => $country->active == '1', 'sites' => isset($counts[(int) $country->countryId]) ? $counts[(int) $country->countryId] : 0,
            );
            $active += $country->active == '1' ? 1 : 0;
        }
        $this->set("continents", $continents);
        $this->set("activeCount", $active);
        $this->set("geoEnabled", (bool) Config::get("geoEnabled"));
        $this->set("restrictCountries", (bool) Config::get("restrictCountries"));
        $this->set("suggested", GeoPresets::forLanguage(Lang::default()));
        $this->set("token", $this->adminFormToken());
        $result = isset($_GET['result']) ? (string) $_GET['result'] : '';
        $this->set("result", in_array($result, array('saved', 'none', 'token'), true) ? $result : '');
    }

    function saveGeoAction()
    {
        if (!$this->validAdminPost()) {
            $this->redirect($this->moduleLink("geo") . "?result=token");
        }
        $r = $this->request;
        $link = Database::getInstance()->getLink();
        $prefix = Config::get("DB_PREFIX");
        if (GeoPresets::exists((string) $r->preset)) {
            // Bouton d'un choix prêt à l'emploi : il remplace les cases cochées
            GeoPresets::apply($link, $prefix, (string) $r->preset);
        } else {
            $ids = array_values(array_filter(array_map('intval', (array) $r->countries)));
            if (!$ids) {
                // Aucun pays coché : rien n'est enregistré (coupez plutôt la navigation par localité)
                $this->redirect($this->moduleLink("geo") . "?result=none");
            }
            mysqli_query($link, "UPDATE `" . $prefix . "geo_countries` SET `active` = IF(`countryId` IN (" . implode(',', $ids) . "), '1', '0')");
            $this->setting->set('geoEnabled', empty($r->geoEnabled) ? '0' : '1');
            $this->setting->set('restrictCountries', empty($r->restrictCountries) ? '0' : '1');
        }
        Cacher::getInstance()->clean("all");
        SeoSitemap::clearCache();
        $this->redirect($this->moduleLink("geo") . "?result=saved");
    }

    function saveAntispamAction()
    {
        $r = $this->request;
        $this->setting->set('turnstileEnabled', empty($r->turnstileEnabled) ? '0' : '1');
        $siteKey = substr(preg_replace('/[^A-Za-z0-9_-]/', '', (string) $r->turnstileSiteKey), 0, 100);
        $this->setting->set('turnstileSiteKey', $siteKey);
        // Clé secrète laissée vide = on garde celle déjà enregistrée ; elle n'est jamais réaffichée
        $secret = substr(preg_replace('/[^A-Za-z0-9_.-]/', '', (string) $r->turnstileSecretKey), 0, 200);
        if ($secret !== '') {
            $this->setting->set('turnstileSecretKey', $secret);
        }
        if (!empty($r->clear_turnstileSecretKey)) {
            $this->setting->set('turnstileSecretKey', '');
        }
        $this->setting->set('blockDisposableEmails', empty($r->blockDisposableEmails) ? '0' : '1');
        $this->setting->set('disposableEmailExceptions', implode("\n", array_keys(AntiSpam::domainList((string) $r->disposableEmailExceptions))));
        Cacher::getInstance()->clean("tag", array("setting"));

        // Contrôle de la clé secrète auprès de Cloudflare, dès qu'il y en a une
        $savedSecret = $secret !== '' ? $secret : (empty($r->clear_turnstileSecretKey) ? trim((string) Config::get('turnstileSecretKey', '')) : '');
        $query = "?saved=1";
        if (!empty($r->turnstileEnabled)) {
            $query .= "&check=" . ($savedSecret === '' || $siteKey === '' ? 'missing' : AntiSpam::checkSecret($savedSecret));
        }
        $this->redirect($this->moduleLink("antispam") . $query);
    }

    /** Apparence : couleurs, police, arrondis, logo, nom affiché, illustrations, bannière, styles personnalisés */
    function appearanceAction()
    {
        $s = Appearance::settings();
        $images = array();
        foreach (Appearance::IMAGE_KEYS as $k) {
            $images[$k] = $s[$k] !== '' ? AppRouter::getResourceUrl('/uploads/appearance/' . $s[$k]) : '';
        }
        $mastheadImages = array();
        foreach (Appearance::MASTHEAD_KEYS as $k) {
            $mastheadImages[$k] = $s[$k] !== '' ? AppRouter::getResourceUrl('/uploads/appearance/' . $s[$k]) : '';
        }
        $this->set("appearance", $s);
        $this->set("appearanceImages", $images);
        $this->set("mastheadImages", $mastheadImages);
        $this->set("masthead", Appearance::mastheadChoices($s));
        $this->set("fonts", array_keys(Appearance::FONTS));

        // Vignettes des thèmes : couleurs d'aperçu calculées, noms et descriptions traduits
        $current = Appearance::themeId($s);
        $themes = array();
        foreach (array_keys(Appearance::THEMES) as $id) {
            $key = str_replace('-', '_', $id);
            $themes[] = array(
                'id' => $id,
                'name' => _t('appearance_theme_' . $key . '_name'),
                'desc' => _t('appearance_theme_' . $key . '_desc'),
                'current' => $id === $current,
                'p' => Appearance::themePreview($id),
                'heroUrl' => AppRouter::getResourceUrl('/templates/arfooo/images/themes/maitre-fou.webp'),
            );
        }
        $this->set("themes", $themes);
        $this->set("headerStyle", in_array($s['appearanceHeader'], Appearance::HEADERS, true)
            ? $s['appearanceHeader'] : Appearance::THEMES[$current]['header']);
        // Vide : le mode du thème (Minuit s'ouvre en sombre) ; « light » force le clair sur tous les thèmes
        $this->set("modeValue", in_array($s['appearanceMode'], Appearance::MODES, true) ? $s['appearanceMode'] : '');
        $this->set("themeApplied", isset($_GET['saved']) && $_GET['saved'] === 'theme');
        $this->set("saved", !empty($_GET['saved']));
        // Message d'erreur : seulement une clé de langue connue (l'adresse ne peut pas imposer un texte)
        $error = isset($_GET['error']) ? (string) $_GET['error'] : '';
        $this->set("uploadError", preg_match('/^appearance_error_[a-z_]+$/', $error) ? _t($error) : '');
    }

    function saveAppearanceAction()
    {
        $r = $this->request;
        $s = Appearance::settings();
        $error = '';

        if (!empty($r->applyTheme) && isset(Appearance::THEMES[(string) $r->applyTheme])) {
            // Thème prêt à l'emploi : couleurs, police, arrondis, en-tête et mode ; le reste ne bouge pas
            foreach (Appearance::themeSettings((string) $r->applyTheme) as $k => $v) {
                $this->setting->set($k, $v);
            }
            Cacher::getInstance()->clean("tag", array("setting"));
            $this->redirect($this->moduleLink("appearance") . "?saved=theme");
        }

        $imageKeys = array_merge(Appearance::IMAGE_KEYS, Appearance::MASTHEAD_KEYS);
        // Retour à l'apparence du thème : seulement après la confirmation de la page (les images sont supprimées du serveur)
        if (!empty($r->resetAppearance) && (string) $r->resetConfirmed === '1') {
            foreach ($imageKeys as $k) {
                Appearance::deleteImage($s[$k]);
            }
            foreach (Appearance::KEYS as $k) {
                $this->setting->set($k, '');
            }
        } else {
            $this->setting->set('appearanceAccent', empty($r->useAccent) ? '' : Appearance::hex($r->appearanceAccent));
            $this->setting->set('appearanceAccentDark', empty($r->useAccentDark) ? '' : Appearance::hex($r->appearanceAccentDark));
            $this->setting->set('appearanceFont', isset(Appearance::FONTS[(string) $r->appearanceFont]) ? (string) $r->appearanceFont : '');
            $this->setting->set('appearanceRadius', isset(Appearance::RADII[(string) $r->appearanceRadius]) ? (string) $r->appearanceRadius : '');
            $this->setting->set('appearanceHeader', in_array((string) $r->appearanceHeader, Appearance::HEADERS, true) ? (string) $r->appearanceHeader : '');
            $this->setting->set('appearanceMode', in_array((string) $r->appearanceMode, Appearance::MODES, true) ? (string) $r->appearanceMode : '');
            $this->setting->set('appearanceBrandA', mb_substr(trim(strip_tags((string) $r->appearanceBrandA)), 0, 40, 'UTF-8'));
            $this->setting->set('appearanceBrandB', mb_substr(trim(strip_tags((string) $r->appearanceBrandB)), 0, 40, 'UTF-8'));
            $this->setting->set('appearanceCustomCss', mb_substr(Appearance::cleanCss($r->appearanceCustomCss), 0, 20000, 'UTF-8'));
            $this->setting->set('appearanceMastheadFit', in_array((string) $r->appearanceMastheadFit, Appearance::MASTHEAD_FITS, true) ? (string) $r->appearanceMastheadFit : '');
            $this->setting->set('appearanceMastheadFocus', isset(Appearance::MASTHEAD_FOCUS[(string) $r->appearanceMastheadFocus]) ? (string) $r->appearanceMastheadFocus : '');
            $this->setting->set('appearanceMastheadPlace', in_array((string) $r->appearanceMastheadPlace, Appearance::MASTHEAD_PLACES, true) ? (string) $r->appearanceMastheadPlace : '');
            $this->setting->set('appearanceMastheadScope', in_array((string) $r->appearanceMastheadScope, Appearance::MASTHEAD_SCOPES, true) ? (string) $r->appearanceMastheadScope : '');

            foreach ($imageKeys as $k) {
                if (!empty($r->{'remove_' . $k})) {
                    Appearance::deleteImage($s[$k]);
                    $this->setting->set($k, '');
                }
                if (!empty($_FILES[$k]['tmp_name']) && $_FILES[$k]['error'] === UPLOAD_ERR_OK) {
                    try {
                        $name = Appearance::storeImage($_FILES[$k]['tmp_name'], $k);
                        Appearance::deleteImage($s[$k]);
                        $this->setting->set($k, $name);
                    } catch (Exception $e) {
                        $error = $e->getMessage();
                    }
                } elseif (!empty($_FILES[$k]['name']) && $_FILES[$k]['error'] !== UPLOAD_ERR_NO_FILE) {
                    $error = 'appearance_error_upload';
                }
            }
        }

        Cacher::getInstance()->clean("tag", array("setting"));
        $this->redirect($this->moduleLink("appearance") . ($error ? "?error=" . urlencode($error) : "?saved=1"));
    }

    /** Forfaits (offres) et leur fiche de réglage */
    function packageAction()
    {
        $this->set("packages", $this->package->findAll());
        $this->set("priorities", range(0, 10));
        $this->set("packageKept", isset($_GET['kept']) && in_array($_GET['kept'], array('used', 'builtin'), true) ? $_GET['kept'] : '');
    }

    function editPackageAction($packageId)
    {
        $package = $this->package->findByPk($packageId);
        if (empty($package)) {
            return $this->return404();
        }
        $this->set('displayRemoveImage', (bool) $package->imageSrc);
        $package->updateImageSrc();
        $this->set("package", $package);
        $this->set("packageJSON", JsonView::php2js($package));
        $this->set("priorities", range(0, 10));
    }

    /** Nouveau forfait ou forfait modifié, avec son image (JPEG et PNG convertis en WebP) */
    function savePackageAction($packageId = null)
    {
        if (empty($packageId)) {
            $package = new PackageRecord();
        } else {
            $package = $this->package->findByPk($packageId);
            // (l'ancien code s'arrêtait en erreur sur un forfait disparu)
            if (empty($package)) {
                return $this->return404();
            }
        }
        $data = $this->request->getArray(array(
            'name', 'amount', 'priority', 'description', 'siteDescriptionMaxLength', 'maxKeywordsCountPerSite',
            'backLinkMandatory', 'siteDescriptionHtmlEnabled', 'siteDescriptionHtmlAllowedTags',
            'siteDescriptionHtmlAllowedCssProperties', 'siteDescriptionMinLength',
        ));
        // 1,50 ou 1.50 : les deux écritures sont acceptées. Un prix laissé vide vaut 0 (offre gratuite) : un serveur
        // MySQL en mode strict refusait la chaîne vide dans la colonne du prix, et l'offre ne s'enregistrait pas.
        $data['amount'] = max(0, round((float) str_replace(array(',', ' '), array('.', ''), (string) $data['amount']), 2));
        // Même chose pour les nombres et les cases : vide vaut 0, comme le rangeait un serveur tolérant
        foreach (array('priority', 'siteDescriptionMaxLength', 'maxKeywordsCountPerSite', 'siteDescriptionMinLength') as $field) {
            $data[$field] = max(0, (int) $data[$field]);
        }
        foreach (array('backLinkMandatory', 'siteDescriptionHtmlEnabled') as $field) {
            $data[$field] = !empty($data[$field]) ? '1' : '0';
        }
        foreach (array('name', 'description', 'siteDescriptionHtmlAllowedTags', 'siteDescriptionHtmlAllowedCssProperties') as $field) {
            $data[$field] = (string) $data[$field];
        }
        $package->fromArray($data);

        $upload = new UploadedFile("uploadImage");
        $upload->addFilter("extension", array("jpg", "jpeg", "png", "gif", "webp"));
        if ($upload->wasUploaded()) {
            $dir = Config::get("PACKAGES_THUMBS_PATH");
            $upload->setSavePath($dir);
            if ($upload->save()) {
                if (!empty($package->imageSrc) && is_file($dir . basename($package->imageSrc))) {
                    unlink($dir . basename($package->imageSrc));
                }
                $package->imageSrc = Image::convertToWebp($dir, $upload->getSavedFileName());
            }
        }
        $package->save();
        $this->redirect($this->moduleLink("package"));
    }

    function deletePackageAction($packageId)
    {
        // Garde-fou : une offre déjà achetée (fiche rattachée ou paiement reçu) ou une offre fournie par le script
        // (code privilege, vip, pro : impossible à recréer) ne se supprime pas. Avant, un webmaster qui avait payé
        // sans avoir fini sa fiche perdait son offre.
        $package = $this->package->findByPk((int) $packageId);
        if ($package) {
            $p = Config::get("DB_PREFIX");
            $db = Database::getInstance();
            $used = $db->sqlCount("{$p}sites", "packageId = ?", array((int) $packageId))
                  + $db->sqlCount("{$p}payments", "packageId = ? AND status IN ('paid', 'pending')", array((int) $packageId));
            if ($used > 0 || trim((string) $package->code) !== '') {
                $this->redirect($this->moduleLink("package") . "?kept=" . ($used > 0 ? "used" : "builtin"));
            }
            $this->package->delByPk((int) $packageId);
        }
        $this->redirect($this->moduleLink("package"));
    }

    function deletePackageImageAction($packageId)
    {
        $package = $this->package->findByPk($packageId, 'imageSrc, packageId');
        if (empty($package)) {
            $this->return404();
        }
        $file = Config::get('PACKAGES_THUMBS_PATH') . basename((string) $package->imageSrc);
        if ($package->imageSrc && is_file($file)) {
            unlink($file);
        }
        $package->imageSrc = '';
        $package->save();
        $this->redirect($this->moduleLink("editPackage/" . (int) $packageId));
    }
}
