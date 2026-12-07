<?php
/**
 * Super Arfooo - espace webmaster : inscription et connexion, proposition et modification
 * des fiches, liste des fiches et statistiques, page des offres
 *
 * Réécrit en novembre 2026.
 * Sans inscription des webmasters (registrationOfWebmastersEnabled à 0), les visiteurs proposent
 * leurs fiches sans compte : mode « off » de saveSite.
 */

class WebmasterController extends AppController
{
    /** Vrai quand une modification de fiche publiée a été mise en attente de modération */
    private $pendingRevisionSaved = false;

    /** Vrai quand l'e-mail qui confirme l'adresse d'une fiche proposée sans compte n'a pas pu partir */
    private $siteEmailNotSent = false;

    /** Actions ouvertes aux visiteurs non connectés */
    private static $guestActions = array(
        "login", "lostPassword", "sendLostPassword", "resetPassword", "saveResetPassword", "isEmailAcceptable", "register", "submitDisabled",
        "getBackLinkData", "getMetaData", "checkBacklink", "checkHomeBadge", "chooseSiteType", "loading",
        "confirmUserEmail", "confirmSiteEmail", "siretLookup", "socialLogin",
    );

    function init()
    {
        $this->acl->allow('webmaster', $this->name, "*");
        foreach (self::$guestActions as $action) {
            $this->acl->allow('guest', $this->name, $action);
        }
        if (!Config::get("registrationOfWebmastersEnabled")) {
            $this->acl->allow('guest', $this->name, "submitWebsite");
            $this->acl->allow('guest', $this->name, "saveNewWebsite");
        }
        // L'administrateur et le modérateur ouvrent le formulaire d'inscription comme un webmaster : le bouton
        // « Inscrire mon site » les renvoyait vers l'administration, et ils ne pouvaient pas voir ni essayer le
        // parcours de leurs visiteurs. La fiche qu'ils envoient suit le circuit habituel (file d'attente).
        foreach (array('administrator', 'moderator') as $staff) {
            $this->acl->allow($staff, $this->name, "submitWebsite");
            $this->acl->allow($staff, $this->name, "saveNewWebsite");
        }
        $role = $this->session->get("role");
        if (!$this->acl->isAllowed($role, $this->name, $this->action)) {
            // Un administrateur ou un modérateur connecté n'a pas d'espace webmaster : il est conduit à son
            // propre espace, au lieu d'une page de connexion qui le laisse croire qu'il est déconnecté
            if ($role === "administrator") {
                $this->redirect(AppRouter::getRewrittedUrl("/admin"));
            }
            if ($role === "moderator") {
                $this->redirect(AppRouter::getRewrittedUrl("/moderation"));
            }
            // Revendication d'une fiche : le webmaster y revient une fois connecté ou inscrit (loginAction)
            // Inscription d'un site (offre gratuite) : même retour, au lieu de « Mon espace » (1.4.3)
            if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && in_array($this->action, array("claim", "confirmClaim", "submitWebsite"), true)) {
                $this->session->set("afterLogin", (string) ($_SERVER['REQUEST_URI'] ?? ''));
            }
            $this->redirect($this->moduleLink("login"));
        }
    }

    /**
     * Contrôle en direct du formulaire d'inscription : « true » si l'adresse peut servir
     * (ni déjà inscrite, ni bannie, ni jetable)
     */
    function isEmailAcceptableAction()
    {
        $this->autoRender = false;
        $email = (string) $this->request->email;
        echo $this->emailRefusal($email) === "" ? "true" : "false";
    }

    /** Raison du refus d'une adresse pour un nouveau compte, '' si elle convient */
    private function emailRefusal($email)
    {
        $c = new Criteria();
        $c->add("email", $email);
        if ($this->user->getCount($c) > 0) {
            return "Busy email";
        }
        if ($this->bannedEmail->isBanned($email)) {
            return "This email is banned.";
        }
        if (AntiSpam::isDisposableEmail($email)) {
            return AntiSpam::ERROR_DISPOSABLE;
        }
        return "";
    }

    /**
     * Données d'inscription d'un webmaster
     * @return string|false message d'erreur (clé de langue), false si tout va bien
     */
    function validateRegistration()
    {
        $spam = AntiSpam::check($this->request);
        if ($spam) {
            return $spam;
        }
        $email = (string) $this->request->email;
        // filter_var accepte les extensions longues (.photography, .immobilier...)
        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Missed email";
        }
        $refusal = $this->emailRefusal($email);
        if ($refusal !== "") {
            return $refusal;
        }
        if ($this->bannedIp->isBanned($this->request->getIp())) {
            return "Your IP is banned.";
        }
        if ((string) $this->request->password === "") {
            return "Empty password";
        }
        return false;
    }

    /** Inscription d'un webmaster (formulaire envoyé en arrière-plan, réponse JSON) */
    function registerAction()
    {
        $this->viewClass = "JsonView";

        $error = $this->validateRegistration();
        if ($error) {
            $this->set("status", "error");
            $this->set("message", _t($error));
            return;
        }

        $confirm = (bool) Config::get("emailConfirmationEnabled");
        $user = new UserRecord();
        $user->email = $this->request->email;
        $user->password = PasswordHash::hash($this->request->password);
        $user->role = 'webmaster';
        // Langue de la page d'inscription : celle des e-mails du compte
        if (Lang::hasColumns()) {
            $user->language = Lang::current();
        }
        if ($confirm) {
            $user->active = 0;
        }
        $user->save();

        if ($confirm) {
            $verification = $this->verification->addVerification($user->userId, "userEmail");
            $link = Config::get("siteRootUrl") . $this->moduleLink("confirmUserEmail/" . $verification->code, false);
            if (!Mailer::getInstance()->sendEmailConfirmation("userEmail", $user->email, $link)) {
                // E-mail refusé par le serveur d'envoi : sans lui, le compte ne pourrait jamais s'ouvrir, et
                // l'adresse resterait prise (« adresse déjà utilisée » au nouvel essai). Le compte est retiré.
                $verification->del();
                $user->del();
                $this->set("status", "error");
                $this->set("message", _t("register_email_not_sent"));
                return;
            }
            $this->set("message", _t("The registration was successful! You must confirm your email. Check your inbox."));
        } else {
            // Compte ouvert tout de suite : le webmaster est connecté et repart vers la page qu'il voulait
            // (formulaire d'inscription, paiement, revendication), sans retaper son e-mail et son mot de passe (1.4.3)
            if ($this->session->loginUser($user->email, (string) $this->request->password, "email", "webmaster")) {
                $this->set("message", _t("register_ok_logged_in"));
                $this->set("redirectUrl", $this->afterLoginTarget() ?? $this->moduleLink("manage"));
            } else {
                $this->set("message", _t("The registration was successful! You can login now."));
            }
        }
        $this->set("status", "ok");
    }

    /**
     * Page à rouvrir après la connexion ou l'inscription (notée par init() ou par PaymentController), puis oubliée.
     * Seule une adresse de ce site est acceptée : un seul « / » en tête, jamais d'adresse complète.
     */
    private function afterLoginTarget()
    {
        $next = $this->session->get("afterLogin");
        $this->session->del("afterLogin");
        if (!is_string($next) || strpos($next, '/') !== 0 || strpos($next, '//') === 0
            || strpos($next, chr(92)) !== false || preg_match('/[[:cntrl:]]/', $next)) {
            return null;
        }
        foreach (array('advertise/', 'webmaster/claim', 'webmaster/confirmClaim', 'webmaster-submit-website', 'webmaster/submitWebsite',
                       'payment-select-payment-options', 'payment/selectPaymentOptions') as $allowed) {
            if (strpos($next, $allowed) !== false) {
                return $next;
            }
        }
        return null;
    }

    /** Formulaire de changement du mot de passe, avec le résultat du dernier envoi */
    function changePasswordAction()
    {
        $result = isset($_GET['result']) && is_string($_GET['result']) ? $_GET['result'] : '';
        $known = in_array($result, array('saved', 'wrong', 'mismatch', 'empty', 'short'), true);
        $this->set("passwordResult", $known ? $result : '');
        $this->set("passwordMessage", $known ? _t('webmasterChangePassword_' . $result) : '');
        $this->set("passwordChosen", $this->passwordChosen());
        $this->set("passwordMinLength", PasswordReset::MIN_LENGTH);
    }

    /** Faux pour un compte créé avec Google ou Facebook dont le webmaster n'a pas encore choisi de mot de passe (1.5.1) */
    private function passwordChosen()
    {
        $user = $this->user->findByPk($this->userId);
        return empty($user) || !isset($user->passwordChosen) || (string) $user->passwordChosen !== '0';
    }

    /**
     * Nouveau mot de passe : le mot de passe actuel est demandé.
     * Compte créé avec Google ou Facebook, sans mot de passe choisi : le mot de passe actuel, aléatoire et jamais
     * montré, n'est pas demandé (1.5.1). Au moins PasswordReset::MIN_LENGTH caractères, comme « Mot de passe oublié ».
     * La session reste ouverte ; les cookies « se souvenir de moi » des autres appareils ne valent plus.
     * (L'ancien code ne demandait rien, n'affichait aucun message et coupait la session à la page suivante.)
     */
    function saveNewPasswordAction()
    {
        $new = (string) $this->request->newPassword;
        $user = $this->user->findByPk($this->userId);
        $chosen = $this->passwordChosen();

        if ($new === "") {
            $result = "empty";
        } elseif (mb_strlen($new, 'UTF-8') < PasswordReset::MIN_LENGTH) {
            $result = "short";
        } elseif ($new !== (string) $this->request->repeatedNewPassword) {
            $result = "mismatch";
        } elseif (empty($user) || ($chosen && !PasswordHash::verify((string) $this->request->currentPassword, $user->password))) {
            $result = "wrong";
        } else {
            $hash = PasswordHash::hash($new);
            $this->user->updateByPk(array("password" => $hash, "passwordChosen" => "1"), $this->userId);
            $this->session->set("password", $hash);
            if ($this->request->getCookie("rememberToken")) {
                $this->response->setCookie("rememberToken", $this->session->rememberToken(), time() + 60 * 60 * 24 * 30);
            }
            $result = "saved";
        }
        $this->redirect($this->moduleLink("changePassword") . "?result=" . $result);
    }

    function indexAction()
    {
        $this->redirect($this->moduleLink("manage"));
    }

    /**
     * Enregistre une fiche envoyée par le formulaire (nouvelle ou modifiée).
     * $mode « on » : webmaster connecté ; « off » : proposition sans compte.
     * @return bool ; en cas d'échec, status et message sont posés pour la réponse JSON
     */
    function saveSite($mode)
    {
        $registered = $mode == "on";
        if ($registered) {
            $this->request->webmasterEmail = $this->session->get("email");
        }
        // « http:// » laissé seul par le champ du formulaire
        $rawUrl = trim((string) ($this->request->url ?? ''));
        if ($rawUrl === "http://" || $rawUrl === "https://") {
            $this->request->url = "";
        }

        $siteType = $this->request->siteType;
        if (!$this->validSiteType($siteType)) {
            $this->return404();
        }

        $editing = $registered && !empty($this->request->siteId);
        $site = $package = $payment = $processor = null;
        $error = "";

        if ($editing) {
            $c = new Criteria();
            $c->add("siteId", $this->request->siteId);
            $c->add("webmasterId", $this->userId);
            $c->add("status", "banned", "<>"); // refus définitif : plus de modification
            $site = $this->site->find($c);
            if (empty($site)) {
                return $this->fail("This site doesn't exists");
            }
            $package = $site->packageId ? $this->package->findByPk($site->packageId) : null;
            // Certains contrôles comparent avec l'état actuel de la fiche
            $error = $this->siteValidator->validate($this->request, $site, array("package" => $package));
        } else {
            if ($siteType == "premium") {
                $payment = $registered ? $this->payment->getUnusedPaidOneByUserId($this->userId)
                                       : $this->payment->getUnusedPaidOneByIp($this->request->getIp());
                if (empty($payment)) {
                    $error = "You haven't credit for this action";
                } else {
                    $package = $this->package->findByPk($payment->packageId);
                    $processor = $this->paymentProcessor->findByPk($payment->processorId);
                }
            }
            // Proposition sans compte : champ piège, délai, Turnstile (components/AntiSpam.php) et e-mail jetable
            if (!$error && !$registered) {
                $error = AntiSpam::check($this->request);
                if (!$error && AntiSpam::isDisposableEmail((string) $this->request->webmasterEmail)) {
                    $error = AntiSpam::ERROR_DISPOSABLE;
                }
            }
            if (!$error) {
                $error = $this->siteValidator->validate($this->request, null, array("package" => $package));
            }
            if (!$error) {
                $site = new SiteRecord();
                $site->siteType = $siteType;
                // Langue de la page d'inscription : la fiche n'existe que dans cette langue
                if (Lang::hasColumns()) {
                    $site->language = Lang::current();
                }
                $site->descriptionDisplayMethod = Config::get('siteDescriptionHtmlEnabled') ? 'html' : 'text';
                if ($registered) {
                    $site->webmasterId = $this->userId;
                }
            }
        }

        // Logo (facultatif) : le fichier est contrôlé avant tout enregistrement
        $logoUpload = null;
        if (!$error) {
            try {
                $logoUpload = SiteLogo::validateUpload();
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        // SIRET (facultatif) : seul un format faux est refusé, jamais une absence de SIRET
        if (!$error) {
            $error = SiretLookup::validateFormat((string) $this->request->get('siret'));
        }
        if ($error) {
            return $this->fail($error);
        }

        $fields = $this->siteFormFields();

        // Fiche déjà publiée : la version en ligne reste visible, les changements attendent la modération
        if ($editing && $site->status == 'validated' && Config::get('automaticSiteValidation') != 1) {
            return $this->saveRevision($site, $fields, $logoUpload);
        }

        $site->fromArray($this->request->getArray($fields));
        // Année de création laissée vide : NULL. La chaîne vide était rangée comme 0 par un serveur tolérant
        // (le formulaire de modification affichait alors « 0 », valeur que le navigateur refuse), et refusée
        // par un serveur MySQL en mode strict.
        if (in_array("yearFounded", $fields, true) && (int) $site->yearFounded < 1) {
            $site->yearFounded = null;
        }
        // Listes géographiques non choisies : NULL plutôt que 0
        if (Config::get("geoEnabled")) {
            foreach (array('geoCountryId', 'geoRegionId', 'geoCityId') as $field) {
                if (empty($site->$field)) {
                    $site->$field = null;
                }
            }
        }

        // Fiche renvoyée par le webmaster après une demande de correction
        $wasCorrection = !empty($site->correctionReason);
        $site->status = (Config::get('automaticSiteValidation') == 1) ? 'validated' : 'waiting';
        SiteOpenings::apply($site, $this->request);
        SitePublicAddress::apply($site, $this->request);
        $site->newsletterActive = empty($this->request->newsletterActive) ? 0 : 1;
        $site->ip = $this->request->getIp();

        // Offre payante : la fiche reprend les réglages de l'offre
        if (!empty($payment)) {
            $site->siteType = "premium";
            $site->priority = $package->priority;
            $site->packageId = $package->packageId;
            $site->descriptionDisplayMethod = $package->siteDescriptionHtmlEnabled ? 'html' : 'text';
            if ($payment->status == "pending") {
                $site->status = "waiting";
                $site->paymentStatus = $payment->status;
            }
            $site->paymentProcessorName = $processor ? $processor->displayName : $payment->processorId;
        }

        $site->ascreen = 0;
        if (Config::get("ascreenEnabled")) {
            $site->updateAscreen();
        }
        // Date de la dernière modification du contenu par l'entreprise
        $site->lastModifiedDate = date('Y-m-d H:i:s');
        // SIRET : vérification auprès de l'API publique (badge « Entreprise vérifiée »)
        if (Config::get("companyInfoEnabled") || Config::get("googleMapEnabled")) {
            SiretLookup::applyToSite($site);
        }
        // Badge facultatif de l'inscription gratuite (1.4.3) : l'annuaire regarde lui-même l'accueil du site. Un lien
        // vers l'annuaire trouvé là compte comme lien retour : la fiche passe devant les autres fiches gratuites dans
        // la file du modérateur (SiteListModel::getWaitingSites) et sa validation automatique arrive plus tôt.
        if (!$editing && $site->siteType !== 'premium' && trim((string) $site->returnBond) === '') {
            $home = self::homeOf((string) $site->url);
            $site->backlinkCheckBlocked = null;
            if ($home !== '' && HttpClient::isPublicUrl($home)) {
                $badgeClient = new HttpClient();
                if ($badgeClient->checkBacklinkOnSite($home, Config::get("siteRootUrl"))) {
                    $site->returnBond = $home;
                    $site->backlinkExists = 1;
                } elseif ($badgeClient->lastReadBlocked) {
                    // Le site refuse le robot de l'annuaire (pare-feu de WordPress.com, Cloudflare...) et le service
                    // de lecture des pages n'a pas pu le lire non plus : le modérateur voit la mention et peut confirmer
                    // le badge lui-même, avec le même effet qu'un badge trouvé (1.8.4)
                    $site->backlinkCheckBlocked = $home;
                }
            }
        }
        // Description en HTML : filtrée avant d'entrer en base
        $site->description = SiteHtmlModel::storable($site);
        $site->save();

        // Retour dans la file du modérateur, avec un nouveau délai à partir de maintenant
        if ($wasCorrection) {
            $this->site->updateByPk(array(
                "correctionReason" => null,
                "correctionRequestedDate" => null,
                "_resubmittedDate" => "NOW()",
            ), $site->siteId);
        }

        // Contrôle de la description (copie, rédaction) : simple alerte pour le modérateur
        try {
            $quality = ContentQualityChecker::analyse($site->description, $site->url, $site->siteId);
            // Indices d'un pays que l'annuaire n'accepte pas (components/CountryCheck.php), en alerte comme le reste
            $quality['country'] = CountryCheck::signalsFor($site);
            $site->qualityFlags = json_encode($quality);
            $site->save();
        } catch (Exception $e) {
            // le contrôle ne doit jamais empêcher l'inscription
        }

        // Validation automatique : heure tirée dans le créneau de l'offre (si l'offre l'a activée)
        if ($site->status == 'waiting') {
            SiteModeration::scheduleAutoValidation($site->siteId);
        }

        // Logo : enregistré après la fiche, son nom de fichier contient l'identifiant de la fiche
        try {
            if ($logoUpload) {
                SiteLogo::store($logoUpload, $site);
                $site->save();
            } elseif ($this->request->get('deleteLogo')) {
                SiteLogo::delete($site);
                $site->save();
            }
        } catch (Exception $e) {
            // la fiche est enregistrée ; seul le logo a échoué
            return $this->fail($e->getMessage());
        }

        if (!empty($payment)) {
            $payment->siteId = $site->siteId;
            $payment->used = 1;
            $payment->save();
        }

        // Mots-clés : en modification, une liste vide retire les anciens
        // (l'ancien code ne touchait à rien quand le webmaster les retirait tous)
        if (!empty($this->request->keywords) || ($editing && Config::get("keywordsEnabled"))) {
            $max = $package ? $package->maxKeywordsCountPerSite : Config::get("maxKeywordsCountPerSite");
            $this->keywordsOfSite->storeKeywords($site->siteId, $this->request->keywords, $max);
        }

        // Photos envoyées avant l'enregistrement de la fiche, rattachées par le numéro provisoire du formulaire
        if (!empty($this->request->tempId)) {
            $c = new Criteria();
            $c->add("tempId", $this->request->tempId);
            $this->photo->update(array("itemId" => $site->siteId, "_tempId" => "NULL"), $c);
            $site->updatePhotos();
        }

        $this->extraField->saveExtraFieldsValues($site, $this->request);
        $this->site->attachParents($site);

        if (Config::get('sendEmailsOnInscriptionAndApproval')) {
            Mailer::getInstance()->sendAdminNotification($site);
        }
        if (Config::get('informWebmastersForAdminDecisions')) {
            Mailer::getInstance()->sendWebmasterNotification($site, $site->webmasterEmail);
        }
        if (!$registered && Config::get("emailConfirmationEnabled")) {
            $verification = $this->verification->addVerification($site->siteId, "siteEmail");
            $link = Config::get("siteRootUrl") . $this->moduleLink("confirmSiteEmail/" . $verification->code, false);
            $this->siteEmailNotSent = !Mailer::getInstance()->sendEmailConfirmation("siteEmail", $site->webmasterEmail, $link);
        }
        return true;
    }

    /**
     * Modification d'une fiche publiée, mise en attente (SiteRevision). Les cases d'ouverture,
     * simples préférences de contact, sont enregistrées tout de suite.
     */
    private function saveRevision($site, array $fields, $logoUpload)
    {
        $data = $this->request->getArray($fields);
        if (Config::get("geoEnabled")) {
            foreach (array('geoCountryId', 'geoRegionId', 'geoCityId') as $field) {
                if (empty($data[$field])) {
                    $data[$field] = null;
                }
            }
        }
        // Année de création laissée vide : NULL, comme à l'inscription
        if (array_key_exists('yearFounded', $data) && (int) $data['yearFounded'] < 1) {
            $data['yearFounded'] = null;
        }
        $data['siret'] = SiretLookup::normalize(isset($data['siret']) ? $data['siret'] : '');
        if (isset($data['description'])) {
            $data['description'] = SiteHtmlModel::storable($site, $data['description']);
        }

        try {
            $logoFile = $logoUpload ? SiteLogo::storeFile($logoUpload, $site->siteId) : null;
        } catch (Exception $e) {
            return $this->fail($e->getMessage());
        }
        $quality = null;
        try {
            $quality = ContentQualityChecker::analyse($data['description'], $data['url'], $site->siteId);
            $quality['country'] = CountryCheck::signalsFor($data + array('siteTitle' => $site->siteTitle,
                'phoneNumber' => $site->phoneNumber, 'whatsapp' => $site->whatsapp));
        } catch (Exception $e) {
            // le contrôle ne bloque jamais
        }

        SiteOpenings::saveNow($site->siteId, $this->request);
        SitePublicAddress::saveNow($site->siteId, $this->request);
        if (SiteRevision::capture($site, $data, $logoFile, (bool) $this->request->get('deleteLogo'), $quality)) {
            $this->extraField->saveExtraFieldsValues($site, $this->request);
            if (Config::get('sendEmailsOnInscriptionAndApproval')) {
                Mailer::getInstance()->sendAdminNotification($site);
            }
            $this->pendingRevisionSaved = true;
        }
        return true;
    }

    /** Page d'accueil d'une adresse (« https://www.exemple.fr/page » donne « https://www.exemple.fr/ »), ou chaîne vide */
    private static function homeOf($url)
    {
        $p = parse_url(trim($url));
        if (empty($p['host']) || empty($p['scheme']) || !in_array(strtolower($p['scheme']), array('http', 'https'), true)) {
            return '';
        }
        return strtolower($p['scheme']) . '://' . $p['host'] . (!empty($p['port']) ? ':' . (int) $p['port'] : '') . '/';
    }

    /** Badge facultatif du formulaire gratuit : le badge de l'annuaire est-il sur l'accueil de ce site ? (JSON) */
    function checkHomeBadgeAction()
    {
        $this->viewClass = "JsonView";
        $home = self::homeOf((string) ($this->request->url ?? ''));
        $this->set('home', $home);
        $client = new HttpClient();
        $found = $home !== '' && HttpClient::isPublicUrl($home)
            && (bool) $client->checkBacklinkOnSite($home, Config::get('siteRootUrl'));
        $this->set('found', $found);
        // Accueil refusé au robot de l'annuaire (pare-feu de l'hébergeur) : le formulaire le dit (1.8.4)
        $this->set('blocked', !$found && $client->lastReadBlocked);
    }

    /** Champs de la fiche repris du formulaire, selon les réglages de l'annuaire */
    private function siteFormFields()
    {
        $fields = array("categoryId", "siteTitle", "url", "rssTitle", "rssFeedOfSite",
                        "returnBond", "description", "proposalForCategory",
                        "proposalForKeywords", "webmasterEmail");
        if (Config::get("countryFlagsEnabled")) {
            $fields[] = "countryCode";
        }
        // Chapeau (référencement) et nom de l'entreprise ou de la marque (données structurées)
        $fields[] = "shortDescription";
        $fields[] = "name";
        // Liens profonds (paliers vérifiés par SiteValidatorModel::validateDeepLinks)
        array_push($fields, "deepLink1Url", "deepLink1Anchor", "deepLink2Url", "deepLink2Anchor",
                            "deepLink3Url", "deepLink3Anchor");
        if (Config::get("companyInfoEnabled") || Config::get("googleMapEnabled")) {
            array_push($fields,
                "address", "zipCode", "city", "country",
                "phoneNumber", "whatsapp", "openingHours", "yearFounded",
                "socialLinkedIn", "socialFacebook", "socialInstagram", "socialTwitter",
                "reviewsUrl", "legalUrl", "privacyUrl",
                "founderName", "founderRole",
                "siret", "areaServed", "priceRange"
            );
        }
        if (Config::get("geoEnabled")) {
            array_push($fields, "geoCountryId", "geoRegionId", "geoCityId");
        }
        return $fields;
    }

    /** Échec d'un envoi en arrière-plan : statut et message traduit pour la réponse JSON */
    private function fail($message)
    {
        $this->set("status", "error");
        $this->set("message", _t($message));
        return false;
    }

    /** Envoi du formulaire de fiche (nouvelle ou modifiée), réponse JSON */
    function saveNewWebsiteAction()
    {
        $this->viewClass = "JsonView";
        $registered = (bool) Config::get("registrationOfWebmastersEnabled");
        if (!$this->saveSite($registered ? "on" : "off")) {
            return;
        }
        $this->set("status", "ok");

        if (!empty($this->request->siteId)) {
            // Fiche publiée : la modification attend la modération, la version actuelle reste en ligne
            $this->set("message", _t($this->pendingRevisionSaved ? "revision_pending_saved" : "Your site was submitted again."));
            $this->set("redirectUrl", $this->moduleLink("manage"));
            return;
        }
        $this->set("redirectUrl", $this->moduleLink("submitWebsite"));
        if ($this->siteEmailNotSent) {
            // Fiche bien enregistrée, mais le webmaster ne recevra pas l'e-mail qu'on lui aurait demandé d'ouvrir
            $this->set("message", _t("site_email_not_sent"));
            return;
        }
        $this->set("message", _t(Config::get("emailConfirmationEnabled") && !$registered
            ? "The site was successfully submitted. You must confirm your email. Check your inbox."
            : "The site was successfully submitted."));
    }

    /** Code du lien retour à poser sur le site, vers la catégorie choisie */
    function getBackLinkDataAction()
    {
        $this->viewClass = "JsonView";
        $code = '';
        $category = $this->category->findByPk($this->request->categoryId);
        if (!empty($category)) {
            $url = AppRouter::getObjectUrl($category, "category", true);
            $text = Config::get("backLinkHtmlCode2Text");
            if (empty($text)) {
                $text = Config::get("siteTitle");
            }
            $text .= ' - ' . $category->name;
            $code = '<a href="' . htmlspecialchars($url) . '" title="' . htmlspecialchars($text) . '">' . htmlspecialchars($text) . '</a>';
        }
        $this->set("categoryBackLinkCode", $code);
    }

    /**
     * Recherche un SIRET dans l'API publique pour pré-remplir le formulaire.
     * Ne bloque jamais : sans réponse de l'API, le formulaire reste tel quel.
     */
    function siretLookupAction()
    {
        $this->viewClass = "JsonView";
        $siret = SiretLookup::normalize((string) $this->request->get('siret'));

        if ($siret === '' || SiretLookup::validateFormat($siret) !== '') {
            $this->set("status", "invalid");
            $this->set("message", _t('siret_error_format'));
            return;
        }
        $info = SiretLookup::lookup($siret);
        if ($info === null) {
            $this->set("status", "unavailable");
            $this->set("message", _t('siret_lookup_unavailable'));
            return;
        }
        if (!$info['found']) {
            $this->set("status", "notfound");
            $this->set("message", _t('siret_lookup_notfound'));
            return;
        }
        $this->set("status", $info['active'] ? "ok" : "closed");
        $this->set("message", _t($info['active'] ? 'siret_lookup_ok' : 'siret_lookup_closed'));
        $this->set("company", array(
            "name" => $info['name'],
            "address" => $info['address'],
            "zipCode" => $info['zipCode'],
            "city" => $info['city'],
            "yearFounded" => $info['creationDate'] ? substr($info['creationDate'], 0, 4) : '',
        ));
        // Catégorie désignée par le code d'activité de l'entreprise (NAF), si elle est assez précise
        $category = null;
        if (Config::get('categoryDetectionEnabled') !== '0' && !empty($info['naf'])) {
            $found = CategoryDetector::suggest('', '', '', $info['naf'], 1);
            // Une famille seule est trop vague pour être proposée : au moins une sous-catégorie
            $category = ($found && count($found[0]['path']) >= 2) ? $found[0] : null;
        }
        $this->set("category", $category);
    }

    /**
     * Titre et description de la page d'accueil du site proposé, et catégories suggérées.
     * Serveurs publics seulement (HttpClient).
     */
    function getMetaDataAction()
    {
        $this->viewClass = "JsonView";
        $client = new HttpClient();
        $meta = $client->getMetaValues((string) $this->request->url, true);
        $text = isset($meta['text']) ? $meta['text'] : '';
        $h1 = isset($meta['h1']) ? $meta['h1'] : '';
        unset($meta['text'], $meta['h1']);
        $meta['categories'] = Config::get('categoryDetectionEnabled') !== '0'
            ? CategoryDetector::suggest(trim($meta['title'] . ' ' . $h1), $meta['description'], $text)
            : array();
        $this->set($meta);
    }

    /** Bouton « Vérifier » du formulaire : la page indiquée contient-elle le lien retour ? */
    function checkBacklinkAction()
    {
        $this->viewClass = "JsonView";
        $url = trim((string) ($this->request->url ?? ''));
        $found = false;
        if (HttpClient::isPublicUrl($url)) {
            $client = new HttpClient();
            $found = (bool) $client->checkBacklinkOnSite($url, Config::get('siteRootUrl'));
        }
        $this->set('found', $found);
    }

    /** Formulaire de modification d'une fiche (le même gabarit que la proposition) */
    function editSiteAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId);
        if (empty($site) || !$this->ownsSite($site) || $site->status == 'banned') {
            $this->return404();
        }
        $this->site->attachPhotos($site);
        $this->site->fillExtraFields($site);
        $this->site->attachKeywordIds($site);

        // Modification en attente : le formulaire montre la dernière version envoyée
        $this->set("pendingRevision", SiteRevision::overlay($site) ? 1 : 0);

        $this->set("edit", true);
        // Catégorie actuelle, écrite en clair au-dessus des listes (elles ne servent plus qu'à en changer)
        $this->set("categoryPathLabel", CategoryDetector::label((int) $site->categoryId));
        $this->set("rootCategories", $this->rootCategories());
        $site->description = SiteHtmlModel::forEditor($site);
        // Année de création jamais donnée (0 dans les fiches d'avant) : champ vide, pas « 0 »
        if (empty($site->yearFounded)) {
            $site->yearFounded = '';
        }
        $this->set("item", $site);
        $this->set("itemJson", JsonView::php2js($site));
        $this->set("siteType", $site->siteType);
        $this->set("package", $site->packageId ? $this->package->findByPk($site->packageId) : null);

        // Même formulaire que la proposition : année en cours, textes du widget des horaires
        $this->setSiteFormExtras();

        $this->set("countryFlags", CountryList::options());
        $this->set("allKeywordsList", $this->keyword->generateSortedList());

        if (Config::get("geoEnabled")) {
            $this->set("geoCountries", $this->geoCountry->getActiveCountriesLocalized(Lang::current()));
            if ($site->geoCountryId) {
                $this->set("geoRegions", $this->geoRegion->getAllRegionsForCountry($site->geoCountryId));
            }
            if ($site->geoRegionId) {
                $this->set("geoCities", $this->geoCity->getCitiesByRegion($site->geoRegionId, 500));
            }
        }
        $this->viewFile = "submitWebsite";
    }

    /** Formulaire de proposition d'une fiche gratuite (basic) ou payante (premium) */
    function submitWebsiteAction($siteType = false)
    {
        $this->set("package", $this->checkSiteTypeAccess($siteType, "submitWebsite"));

        // Catégorie présélectionnée : la dernière visitée dans l'annuaire
        $this->set("selectedCategoryId", isset($_COOKIE['lastVisitedCategoryId']) ? (int) $_COOKIE['lastVisitedCategoryId'] : "");
        $this->set("allKeywordsList", $this->keyword->generateSortedList());
        $this->set("selectCategories", $this->category->createOptionsList(true));
        $this->set("rootCategories", $this->rootCategories());
        $this->set("metaDataUrl", $this->moduleLink("getMetaData"));
        $this->set("siteType", $siteType);
        // Numéro provisoire qui rattache les photos envoyées avant la fiche
        $this->set("tempId", bin2hex(random_bytes(16)));

        $this->set("countryFlags", CountryList::options());
        if (Config::get("geoEnabled")) {
            $this->set("geoCountries", $this->geoCountry->getActiveCountriesLocalized(Lang::current()));
        }
        $this->setSiteFormExtras();
    }

    /** Catégories racines du sélecteur, chargées avec la page (pas d'appel en arrière-plan) */
    private function rootCategories()
    {
        $c = new Criteria();
        $c->addOrder("position");
        $categories = $this->category->getChilds(0, false, $c, "categoryId as id, name, nameEn");
        CategoryModel::localizeCategories($categories, Lang::current());
        return $categories;
    }

    /**
     * Données communes au formulaire de fiche (proposition et modification) :
     * année en cours (année de création), libellés du widget des horaires d'ouverture.
     */
    private function setSiteFormExtras()
    {
        $days = array();
        foreach (array('Mo' => 'monday', 'Tu' => 'tuesday', 'We' => 'wednesday', 'Th' => 'thursday',
                       'Fr' => 'friday', 'Sa' => 'saturday', 'Su' => 'sunday') as $key => $day) {
            $days[] = array('key' => $key, 'label' => _t('oh_' . $day));
        }
        $this->set('currentYear', (int) date('Y'));
        $this->set('ohDaysJson', json_encode($days, JSON_UNESCAPED_UNICODE));
        $this->set('ohClosedJson', json_encode(_t('oh_closed'), JSON_UNESCAPED_UNICODE));
        $this->set('ohCopyAllJson', json_encode(_t('oh_copy_all'), JSON_UNESCAPED_UNICODE));
    }

    /** Liste des fiches du webmaster, avec les chiffres des 30 derniers jours */
    function manageAction()
    {
        // Les fiches refusées définitivement restent visibles, avec la raison, sans modification possible
        $mine = (new Criteria())->add("webmasterId", $this->userId)
            ->addOrder("sites.status")->addOrder("siteTitle")
            ->addLeftJoin("packages", "packages.packageId", "sites.packageId");
        $sites = $this->site->findAll($mine, "sites.*, packages.name as packageName");
        $this->site->attachParents($sites);

        foreach ($sites as &$s) {
            $s['stats30'] = $this->siteStat->getTotals($s['siteId'], 30);
            $s['featured'] = $this->isFeatured($s['featuredUntil'] ?? null);
        }
        unset($s);
        $this->set("sites", $sites);
        // Comptes Google et Facebook : reliés ou à relier (1.5.0)
        $providers = array();
        foreach (SocialLogin::enabledProviders() as $provider) {
            $providers[] = array(
                'name' => $provider === 'google' ? 'Google' : 'Facebook',
                'linked' => (string) $this->session->get(SocialLogin::column($provider)) !== '',
                'labelKey' => 'social_link_' . $provider,
                'url' => AppRouter::getRewrittedUrl('/webmaster/socialLogin/' . $provider),
            );
        }
        $this->set("socialProviders", $providers);
        $this->set("passwordLinkKey", $this->passwordChosen() ? "webmasterManage_change_password" : "webmasterManage_choose_password");
        $social = isset($_GET['social']) && is_string($_GET['social']) ? $_GET['social'] : '';
        $this->set("socialMessageKey", in_array($social, array('created', 'linked', 'linked_elsewhere'), true) ? "social_msg_" . $social : '');
        $this->set("socialMessageOk", $social !== 'linked_elsewhere');
    }

    /** Mise en avant encore en cours ? */
    private function isFeatured($until)
    {
        return !empty($until) && strtotime($until) > time();
    }

    /** Statistiques d'une fiche (12 derniers mois) et code du badge à poser sur son site */
    function statsAction($siteId)
    {
        $c = new Criteria();
        $c->add("siteId", (int) $siteId);
        $c->add("webmasterId", $this->userId);
        $c->add("status", "banned", "<>");
        $site = $this->site->find($c);
        if (empty($site)) {
            return $this->return404();
        }
        $this->site->attachParents($site);

        $months = $this->siteStat->getMonthly($site->siteId, 12);
        $max = 1;
        foreach ($months as $m) {
            $max = max($max, $m['views'], $m['clicks'], $m['referrals']);
        }
        $monthNames = explode(',', _t('webmasterStats_months'));
        foreach ($months as &$m) {
            $name = $monthNames[(int) date('n', $m['ts']) - 1];
            $m['label'] = $name . ' ' . date('Y', $m['ts']);
            $m['short'] = $name;
            foreach (array('views', 'clicks', 'referrals') as $f) {
                $m[$f . 'Pct'] = round($m[$f] * 100 / $max, 1);
            }
        }
        unset($m);

        // Adresses absolues pour le code du badge
        $root = parse_url((string) Config::get('siteRootUrl'));
        $origin = (isset($root['scheme']) ? $root['scheme'] : 'https') . '://' . (isset($root['host']) ? $root['host'] : '')
                . (isset($root['port']) ? ':' . $root['port'] : '');
        $detailsUrl = $origin . AppRouter::getObjectUrl($site, "siteDetails");
        $badgeUrl = $origin . AppRouter::getRewrittedUrl("/site/badge/" . $site->siteId);
        $alt = _t('badge_line1') . ' ' . implode('', Appearance::brandParts());
        $badgeCode = '<a href="' . htmlspecialchars($detailsUrl, ENT_QUOTES) . '">'
                   . '<img src="' . htmlspecialchars($badgeUrl, ENT_QUOTES) . '" width="200" height="44" alt="'
                   . htmlspecialchars($alt, ENT_QUOTES) . '"></a>';

        $this->set("site", $site);
        $this->set("isValidated", $site->status == "validated");
        $this->set("featured", $this->isFeatured($site->featuredUntil));
        $this->set("stats30", $this->siteStat->getTotals($site->siteId, 30));
        $this->set("statsAll", $this->siteStat->getAllTimeTotals($site->siteId));
        $this->set("months", $months);
        $this->set("detailsUrl", $detailsUrl);
        $this->set("badgeUrl", $badgeUrl);
        $this->set("badgeCode", $badgeCode);
        $this->set("badgeCodeDark", str_replace('.svg"', '.svg?theme=dark"', $badgeCode));
    }

    /** Suppression d'une fiche par son webmaster (sauf une fiche refusée définitivement) */
    function deleteSiteAction($siteId)
    {
        $own = (new Criteria())->add("siteId", (int) $siteId)->add("webmasterId", $this->userId)->add("status", "banned", "!=");
        $site = $this->site->find($own);
        $site && $site->del();
        $this->redirect($this->moduleLink("manage"));
    }

    /** Connexion (et formulaire d'inscription sur la même page) */
    function loginAction()
    {
        if (!Config::get("registrationOfWebmastersEnabled")) {
            $this->return404();
        }
        // Bouton « Revendiquer cette fiche » d'un visiteur non connecté (1.4.1) : il arrive ici directement, avec le
        // numéro de la fiche, au lieu de passer par /webmaster/claim/N et sa redirection. Une fois connecté ou
        // inscrit, il revient à la revendication de cette fiche, comme avant.
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && isset($_GET['claim']) && ctype_digit((string) $_GET['claim'])) {
            $this->session->set("afterLogin", AppRouter::getRewrittedUrl("/webmaster/claim/" . (int) $_GET['claim']));
        }
        if (isset($this->request->email) && isset($this->request->password)) {
            $email = $this->request->email;
            if (!$this->bannedEmail->isBanned($email) && !$this->bannedIp->isBanned($this->request->getIp())
                && $this->session->loginUser($email, $this->request->password, "email", "webmaster")) {
                if (!empty($this->request->rememberMe)) {
                    // Jeton signé, lié au mot de passe actuel (plus de mot de passe dans le cookie)
                    $this->response->setCookie("rememberToken", $this->session->rememberToken(), time() + 60 * 60 * 24 * 30);
                }
                // Page demandée avant la connexion (emplacement publicitaire, revendication, inscription d'un site,
                // paiement d'une offre) : on y retourne
                $next = $this->afterLoginTarget();
                if ($next !== null) {
                    $this->redirect($next);
                }
                $this->redirect($this->moduleLink("manage"));
            }
            $this->set("loginError", 1);
            $this->set("loginLockedMinutes", (int) ceil($this->session->loginLockedSeconds / 60));
        }
        // Même texte que la page des conditions, règle de remboursement comprise
        $this->set("directoryCondition", $this->customMessage->getDirectoryCondition());
        // Connexion avec Google ou Facebook (1.5.0) : boutons des applications réglées, message du dernier essai
        $this->set("socialProviders", SocialLogin::enabledProviders());
        $social = isset($_GET['social']) && is_string($_GET['social']) ? $_GET['social'] : '';
        $this->set("socialMessageKey", preg_match('/^(expired|cancelled|unreachable|refused|no_email|email_unverified|staff|other_account|exists)$/', $social)
            ? "social_msg_" . $social : '');
    }

    /**
     * Connexion avec un compte Google ou Facebook (1.5.0, components/SocialLogin.php), une seule adresse pour l'aller
     * et le retour : sans « code », le visiteur part chez le fournisseur ; avec, l'annuaire lit son identité.
     * - compte déjà relié : connexion ;
     * - sinon, compte webmaster de la même adresse e-mail (confirmée par le fournisseur) : il est relié, puis connecté ;
     * - sinon : compte créé, connecté, sans mot de passe à retenir (il peut en choisir un plus tard).
     * Un webmaster déjà connecté relie ainsi son compte. Un administrateur ou un modérateur n'est jamais connecté
     * par ce moyen.
     */
    function socialLoginAction($provider = "")
    {
        $provider = (string) $provider;
        if (!SocialLogin::enabled($provider)) {
            $this->return404();
        }
        $back = $this->moduleLink("login");
        $r = $this->request;

        // Aller : demande notée dans la session, puis page du fournisseur
        if (!isset($_GET['code']) && !isset($_GET['error'])) {
            $pending = SocialLogin::newState();
            $pending['provider'] = $provider;
            // Langue de la page de départ (1.7.0) : le retour arrive sur l'adresse déclarée, sans préfixe de langue
            $pending['lang'] = Lang::current();
            $this->session->set("socialLogin", $pending);
            $this->redirect(SocialLogin::authorizeUrl($provider, $pending['state'], $pending['verifier']));
        }

        // Retour : la demande doit venir de cette session, pour ce fournisseur, et être récente
        $pending = $this->session->get("socialLogin");
        $this->session->del("socialLogin");
        // Suite dans la langue de la page de départ : liens, compte créé (users.language, langue de ses e-mails)
        if (is_array($pending) && Lang::isActive((string) ($pending['lang'] ?? '')) && !Lang::isPinned()) {
            Lang::setCurrent($pending['lang']);
            $back = $this->moduleLink("login");
        }
        $state = isset($_GET['state']) && is_string($_GET['state']) ? $_GET['state'] : '';
        if (!is_array($pending) || ($pending['provider'] ?? '') !== $provider || $state === ''
            || !hash_equals((string) ($pending['state'] ?? ''), $state) || time() - (int) ($pending['time'] ?? 0) > SocialLogin::STATE_TTL) {
            $this->redirect($back . "?social=expired");
        }
        if (isset($_GET['error'])) {
            // Bouton « Annuler » chez le fournisseur, ou partage de l'adresse e-mail refusé
            $this->redirect($back . "?social=cancelled");
        }
        $identity = SocialLogin::identity($provider, $_GET['code'], (string) ($pending['verifier'] ?? ''));
        if (!is_array($identity)) {
            $this->redirect($back . "?social=" . $identity);
        }

        $column = SocialLogin::column($provider);
        $email = $identity['email'];
        if ($this->bannedEmail->isBanned($email) || $this->bannedIp->isBanned($r->getIp())) {
            $this->redirect($back . "?social=refused");
        }

        // Webmaster déjà connecté : il relie ce compte au sien
        if ($this->session->get("role") === "webmaster") {
            $userId = (int) $this->session->get("userId");
            $owner = $this->findUserBy($column, $identity['id']);
            if ($owner && (int) $owner->userId !== $userId) {
                $this->redirect($this->moduleLink("manage") . "?social=linked_elsewhere");
            }
            $this->user->updateByPk(array($column => $identity['id']), $userId);
            $this->session->set($column, $identity['id']);
            $this->redirect($this->moduleLink("manage") . "?social=linked");
        }

        $user = $this->findUserBy($column, $identity['id']);
        $created = false;
        if (!$user) {
            $user = $this->findUserBy("email", $email);
            if ($user) {
                if ($user->role !== "webmaster") {
                    $this->redirect($back . "?social=staff");
                }
                if (!empty($user->$column)) {
                    // Cette adresse est déjà reliée à un autre compte de ce fournisseur
                    $this->redirect($back . "?social=other_account");
                }
                if (empty($identity['emailVerified'])) {
                    // Adresse non garantie par le fournisseur (Facebook) : elle ne suffit pas à ouvrir un compte
                    // existant. Le webmaster se connecte avec son mot de passe, puis relie Facebook depuis son espace.
                    $this->redirect($back . "?social=exists");
                }
                // Adresse confirmée par le fournisseur (Google) : elle vaut la confirmation par e-mail de l'annuaire
                $this->user->updateByPk(array($column => $identity['id'], "active" => "1"), $user->userId);
            } else {
                if (AntiSpam::isDisposableEmail($email)) {
                    $this->redirect($back . "?social=refused");
                }
                $user = new UserRecord();
                $user->email = $email;
                // Mot de passe aléatoire jamais montré : le webmaster en choisit un depuis « Mes sites » (passwordChosen)
                $user->password = PasswordHash::hash(bin2hex(random_bytes(24)));
                $user->passwordChosen = '0';
                $user->role = 'webmaster';
                if (Lang::hasColumns()) {
                    $user->language = Lang::current();
                }
                $user->$column = $identity['id'];
                $user->save();
                $created = true;
            }
        } elseif ($user->role !== "webmaster") {
            $this->redirect($back . "?social=staff");
        }

        if (!$this->session->loginUserById($user->userId, "webmaster")) {
            $this->redirect($back . "?social=refused");
        }
        $next = $this->afterLoginTarget();
        if ($next !== null) {
            $this->redirect($next);
        }
        $this->redirect($this->moduleLink("manage") . ($created ? "?social=created" : ""));
    }

    /** Compte dont la colonne vaut cette valeur (e-mail, googleId, facebookId), ou null */
    private function findUserBy($column, $value)
    {
        $c = new Criteria();
        $c->add($column, (string) $value);
        $row = $this->user->find($c);
        return empty($row) ? null : $row;
    }

    function logOffAction()
    {
        $this->session->destroy();
        $this->response->setCookie("rememberToken", "");
        // Cookies de l'ancienne version, effacés aussi
        foreach (array("rememberMe", "email", "password") as $old) {
            $this->response->setCookie($old, "");
        }
        $this->redirect($this->moduleLink());
    }

    /**
     * Formulaire « mot de passe oublié » : fenêtre de la page de connexion (chargée par jquery.popup.js), ou page
     * complète quand l'adresse est ouverte directement (lien ouvert dans un nouvel onglet, moteur, favori) : le
     * morceau de fenêtre s'affichait seul, sans mise en page ni balise <html>.
     */
    function lostPasswordAction()
    {
        $this->popupPage();
        header('Vary: X-Requested-With');
        if (strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) !== 'xmlhttprequest') {
            $this->viewFile = "lostPasswordPage";
        }
    }

    /** Envoi du lien de réinitialisation à l'adresse d'un compte webmaster (réponse JSON) */
    function sendLostPasswordAction()
    {
        $this->viewClass = "JsonView";

        // Contrôle anti-spam d'abord : un robot ne doit pas pouvoir tester quelles adresses ont un compte
        $error = AntiSpam::check($this->request);

        $user = $this->user->find((new Criteria())->add("email", $this->request->email)->add("role", "webmaster"));

        if (!$error && empty($user)) {
            $error = "We haven't this email in database";
        }
        if ($error) {
            $this->fail($error);
            return;
        }
        if (PasswordReset::request($user) === 'failed') {
            $this->fail('The email could not be sent. Please try again later.');
            return;
        }
        $this->set("status", "ok");
    }

    /**
     * Page ouverte par le lien reçu par e-mail : choix d'un nouveau mot de passe, pour un compte webmaster,
     * modérateur ou administrateur. Le jeton n'est jamais transmis à un autre site (Referrer-Policy).
     */
    function resetPasswordAction($token = "")
    {
        $this->popupPage();
        header('Referrer-Policy: no-referrer');
        header('Cache-Control: no-store');
        $result = isset($_GET['result']) && is_string($_GET['result']) ? $_GET['result'] : '';
        $user = PasswordReset::userFor($token);
        $this->set("resetToken", $user ? $token : "");
        $this->set("resetState", $result === 'done' ? 'done' : ($user ? 'form' : 'expired'));
        $this->set("resetMessage", in_array($result, array('short', 'mismatch'), true) ? _t('webmasterReset_' . $result) : '');
        $role = isset($_GET['role']) && is_string($_GET['role']) ? $_GET['role'] : '';
        $this->set("resetLoginUrl", AppRouter::getRewrittedUrl($role === 'administrator' ? '/admin/main/login'
            : ($role === 'moderator' ? '/moderation/main/login' : '/webmaster/login')));
        $this->set("resetMinLength", PasswordReset::MIN_LENGTH);
    }

    /** Enregistre le mot de passe choisi depuis le lien ; le lien ne sert qu'une fois */
    function saveResetPasswordAction()
    {
        $token = (string) $this->request->token;
        $new = (string) $this->request->newPassword;
        $user = PasswordReset::userFor($token);
        $back = $this->moduleLink("resetPassword/" . (preg_match('/^[a-f0-9]{48}$/', $token) ? $token : "x"));
        if (!$user) {
            $this->redirect($back);
        }
        if (mb_strlen($new, 'UTF-8') < PasswordReset::MIN_LENGTH) {
            $this->redirect($back . "?result=short");
        }
        if ($new !== (string) $this->request->repeatedNewPassword) {
            $this->redirect($back . "?result=mismatch");
        }
        PasswordReset::finish($token, $user, $new);
        $this->redirect($this->moduleLink("resetPassword/x") . "?result=done&role=" . rawurlencode((string) $user->role));
    }

    /**
     * Accès au formulaire de proposition : inscriptions ouvertes, type de fiche permis,
     * paiement non utilisé pour une fiche payante (sinon redirection)
     * @return PackageRecord|null offre payée, pour une fiche payante
     */
    function checkSiteTypeAccess($siteType, $action)
    {
        if (!Config::get("inscriptionsOfSitesEnabled")) {
            $this->redirect($this->moduleLink("submitDisabled"));
        }
        if (empty($siteType)) {
            $this->redirect($this->moduleLink(Config::get("availableSiteTypes") == "basic" ? "$action/basic" : "chooseSiteType"));
        }
        if (!$this->validSiteType($siteType)) {
            $this->return404();
        }
        if ($siteType != "premium") {
            return null;
        }
        $payment = $this->unusedPayment();
        if (empty($payment)) {
            $this->redirect(AppRouter::getRewrittedUrl("/payment/selectPaymentOptions"));
        }
        return $this->package->findByPk($payment->packageId);
    }

    /** Paiement réglé et pas encore utilisé : du compte connecté, ou de l'adresse IP sans inscription */
    private function unusedPayment()
    {
        return Config::get("registrationOfWebmastersEnabled")
            ? $this->payment->getUnusedPaidOneByUserId($this->userId)
            : $this->payment->getUnusedPaidOneByIp($this->request->getIp());
    }

    /** Type de fiche existant et permis par les réglages (basic, premium ou both) */
    function validSiteType($siteType)
    {
        if (!in_array($siteType, array("basic", "premium"), true)) {
            return false;
        }
        $available = Config::get("availableSiteTypes");
        return $available == "both" || $available == $siteType;
    }

    /**
     * Page des offres : Gratuit, Privilège, VIP, Pro.
     * Les liens sont les mêmes pour toutes les offres ; le prix paie la rapidité et la visibilité.
     */
    function chooseSiteTypeAction()
    {
        if (Config::get("availableSiteTypes") == "basic") {
            $this->redirect($this->moduleLink("submitWebsite/basic"));
        }

        $c = new Criteria();
        $c->add("code", "", "<>");
        $c->addOrder("position");
        $packages = $this->package->findAll($c);

        // Dans la devise encaissée (Money), plus en euros écrits en dur
        $price = function ($amount) {
            return Money::label($amount, null, 'auto');
        };

        $tiers = SiteValidatorModel::DEEP_LINK_TIERS;
        ksort($tiers);
        $everyone = array('free' => true);
        foreach ($packages as $p) {
            $everyone[$p['code']] = true;
        }
        $paid = array('privilege' => 1, 'vip' => 1, 'pro' => 1);
        // Thèmes rencontre, tchat et voyance : offre par offre (Réglages > Offres), plus seulement Pro écrit en dur.
        // Ligne retirée quand toutes les offres les acceptent : il n'y a rien à comparer.
        $sensitive = array('free' => (string) Config::get('freeSensitiveThemesAllowed', '0') === '1');
        foreach ($packages as $p) {
            $sensitive[$p['code']] = (string) $p['sensitiveThemesAllowed'] === '1';
        }

        // Une ligne = un avantage ; la même liste sur chaque carte pour comparer d'un coup d'œil
        $rows = array(
            array('key' => 'offer_row_description', 'for' => $everyone),
            array('key' => 'offer_row_links', 'for' => $everyone,
                  'arg' => implode(' / ', array_map(array($this, 'formatChars'), array_keys($tiers)))),
            array('key' => 'offer_row_dofollow', 'for' => $everyone),
            array('key' => 'offer_row_lifetime', 'for' => $everyone),
            array('key' => 'offer_row_stats', 'for' => $everyone),
            array('key' => 'offer_row_priority', 'for' => $paid),
            array('key' => 'offer_row_proofreading', 'for' => $paid),
            array('key' => 'offer_row_featured', 'for' => array('vip' => 1, 'pro' => 1)),
        );
        if (in_array(false, $sensitive, true)) {
            $rows[] = array('key' => 'offer_row_sensitive', 'for' => array_filter($sensitive));
        }

        $settings = Config::getAll();
        $offers = array(array(
            'code' => 'free', 'name' => _t('offer_free_name'), 'price' => $price(0),
            'validation' => OfferText::validation(isset($settings['freeValidationHours']) ? (int) $settings['freeValidationHours'] : 48),
            'pitch' => OfferText::pitch('free'),
            'cta' => _t('offer_free_cta'), 'url' => AppRouter::getRewrittedUrl("/webmaster/submitWebsite/basic"),
            'highlight' => false, 'featuredDays' => 0,
        ));
        foreach ($packages as $p) {
            $offers[] = array(
                'code' => $p['code'], 'name' => $p['name'], 'price' => $price($p['amount']),
                'validation' => OfferText::validation((int) $p['validationHours']),
                'pitch' => OfferText::pitch($p['code'], $p),
                'cta' => sprintf(_t('offer_paid_cta'), $p['name']),
                'url' => AppRouter::getRewrittedUrl("/payment/selectPaymentOptions") . '?packageId=' . (int) $p['packageId'],
                'highlight' => $p['code'] === 'vip',
                // Jours réellement livrés (SiteModel::startFeaturedPeriod ne met rien à la une pour 0 jour)
                'featuredDays' => max(0, (int) $p['featuredDays']),
            );
        }
        foreach ($offers as &$o) {
            $o['features'] = array();
            foreach ($rows as $r) {
                $ok = !empty($r['for'][$o['code']]);
                if ($r['key'] === 'offer_row_featured') {
                    // Promis seulement si l'offre a des jours à la une (avant : 30 jours affichés même pour 0)
                    $ok = $o['featuredDays'] > 0;
                    $text = $ok ? sprintf(_t($r['key']), $o['featuredDays']) : _t('offer_featured_badge');
                } elseif ($r['key'] === 'offer_row_description') {
                    // Longueurs réglées dans l'administration, plus « 800 à 6 000 » écrit en dur
                    $text = OfferText::descriptionRow();
                } else {
                    $text = isset($r['arg']) ? sprintf(_t($r['key']), $r['arg']) : _t($r['key']);
                }
                $o['features'][] = array('text' => $text, 'ok' => $ok);
            }
            unset($o['featuredDays']);
        }
        unset($o);

        $this->set("offers", $offers);
        $this->set("offerCount", count($offers));
        $this->set("refundOnFinalRefusal", SiteModeration::refundOnFinalRefusal());
    }

    /** 1300 -> « 1 300 » en français, « 1,300 » en anglais */
    private function formatChars($n)
    {
        return Lang::current() === 'en' ? number_format($n, 0, '.', ',') : number_format($n, 0, ',', "\u{202F}");
    }

    /**
     * Inscriptions de fiches fermées par l'administrateur. Page jamais indexée ; quand les inscriptions sont
     * ouvertes, elle n'a plus lieu d'être et renvoie au formulaire d'inscription.
     */
    function submitDisabledAction()
    {
        if (Config::get("inscriptionsOfSitesEnabled")) {
            $this->redirect($this->moduleLink("submitWebsite"));
        }
        $this->set("metaRobots", "noindex, follow");
    }

    /** Attente du retour du paiement ; dès qu'il est réglé, direction le formulaire de la fiche payante */
    function loadingAction()
    {
        if (!empty($this->unusedPayment())) {
            $this->redirect($this->moduleLink("submitWebsite/premium"));
        }
    }

    /**
     * Revendiquer une fiche ajoutée par l'annuaire (components/SiteClaim.php) : les trois façons de prouver que
     * le site est le vôtre, avec le code propre à cette fiche et à ce compte.
     */
    function claimAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId);
        if (empty($site) || (!SiteClaim::isClaimable($site) && (int) $site->webmasterId !== (int) $this->userId)) {
            return $this->return404();
        }
        $this->showClaim($site, (string) ($_GET['r'] ?? ''));
    }

    private function showClaim($site, $result)
    {
        $code = SiteClaim::code($site->siteId, $this->userId);
        $this->set("site", $site);
        $this->set("claimCode", $code);
        $this->set("claimMeta", '<meta name="' . SiteClaim::META_NAME . '" content="' . $code . '">');
        $this->set("claimFile", 'super-arfooo-' . $code . '.txt');
        $domain = SiteClaim::domain($site->url);
        $this->set("claimDomain", $domain);
        // Phrases complètes, en texte simple : la vue échappe toutes les variables (views/TemplateLiteView.php)
        $this->set("claimFileText", sprintf(_t('claim_file_text'), 'super-arfooo-' . $code . '.txt'));
        $this->set("claimEmailText", sprintf(_t('claim_email_text'), '@' . $domain));
        $this->set("claimBadEmailText", sprintf(_t('claim_r_badEmail'), '@' . $domain));
        $this->set("claimDone", (int) $site->webmasterId === (int) $this->userId);
        $this->set("claimResult", in_array($result, array("notfound", "badEmail", "sent", "notSent", "expired"), true) ? $result : "");
        $this->set("detailsUrl", AppRouter::getObjectUrl($site, "siteDetails"));
        $this->viewFile = "claim";
    }

    /** « Vérifier » : cherche la balise dans la page d'accueil, ou le fichier à la racine du site */
    function checkClaimAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId);
        if (empty($site) || !SiteClaim::isClaimable($site) || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return $this->return404();
        }
        $method = (string) $this->request->method === 'file' ? 'file' : 'meta';
        if (!SiteClaim::check($site, $this->userId, $method)) {
            $this->redirect($this->moduleLink("claim/" . $site->siteId) . "?r=notfound");
        }
        SiteClaim::assign($site, $this->user->findByPk($this->userId), $method);
        $this->redirect($this->moduleLink("claim/" . $site->siteId));
    }

    /** Lien de confirmation envoyé à une adresse du domaine du site */
    function sendClaimEmailAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId);
        if (empty($site) || !SiteClaim::isClaimable($site) || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return $this->return404();
        }
        $email = trim((string) $this->request->email);
        if (!SiteClaim::emailMatchesSite($email, $site)) {
            $this->redirect($this->moduleLink("claim/" . $site->siteId) . "?r=badEmail");
        }
        $link = Config::get("siteRootUrl") . $this->moduleLink("confirmClaim/" . SiteClaim::emailToken($site->siteId, $this->userId, $email), false);
        $sent = Mailer::getInstance()->sendEmail($email, sprintf(_t('claim_email_subject'), $site->siteTitle),
            '<p>' . sprintf(_t('claim_email_body'), htmlspecialchars((string) $site->siteTitle, ENT_QUOTES, 'UTF-8'), SiteClaim::EMAIL_HOURS) . '</p>'
            . '<p><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '">' . _t('claim_email_button') . '</a></p>'
            . '<p>' . _t('claim_email_ignore') . '</p>');
        $this->redirect($this->moduleLink("claim/" . $site->siteId) . "?r=" . ($sent ? "sent" : "notSent"));
    }

    /** Clic sur le lien reçu par e-mail : il faut être connecté au compte qui a demandé le lien */
    function confirmClaimAction($token = "")
    {
        $data = SiteClaim::readEmailToken($token);
        $site = $data ? $this->site->findByPk($data[0]) : null;
        if (empty($site) || $data[1] !== (int) $this->userId) {
            return $this->return404();
        }
        if (!SiteClaim::isClaimable($site)) {
            $this->redirect($this->moduleLink("claim/" . $site->siteId));
        }
        SiteClaim::assign($site, $this->user->findByPk($this->userId), "email");
        $this->redirect($this->moduleLink("claim/" . $site->siteId));
    }

    /** Lien de confirmation de l'adresse donnée avec une fiche proposée sans compte */
    function confirmSiteEmailAction($confirmCode)
    {
        $verification = $this->verification->findByCodeType($confirmCode, "siteEmail");
        $site = !empty($verification) ? $this->site->findByPk($verification->itemId) : null;
        if (!empty($site)) {
            $site->emailConfirmed = 1;
            $site->save();
        }
    }

    /** Lien de confirmation de l'adresse d'un nouveau compte webmaster */
    function confirmUserEmailAction($confirmCode)
    {
        $verification = $this->verification->findByCodeType($confirmCode, "userEmail");
        $user = !empty($verification) ? $this->user->findByPk($verification->itemId) : null;
        if (!empty($user)) {
            $user->active = 1;
            $user->save();
        }
    }
}
