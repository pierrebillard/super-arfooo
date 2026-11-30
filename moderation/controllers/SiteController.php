<?php
/**
 * Super Arfooo - modération : file des fiches en attente, décisions (validation, correction, refus),
 * modification d'une fiche en attente
 *
 * Réécrit en novembre 2026.
 * Un modérateur ne modifie que des fiches en attente (l'ancien enregistrement acceptait n'importe quelle fiche).
 */

class Moderation_SiteController extends AppController
{
    const PER_PAGE = 5;

    function init()
    {
        $this->requireRole(array("moderator", "administrator"), "/moderation/main/login");
    }

    function indexAction()
    {
        $this->redirect($this->moduleLink("waiting"));
    }

    /** File d'attente, 5 fiches par page, avec les messages types de refus */
    function waitingAction($page = 1)
    {
        $page = max(1, (int) $page);

        // Fiches renvoyées au webmaster pour correction, et décision envoyée sans raison
        $cc = new Criteria();
        $cc->add("status", "waiting");
        $cc->add("correctionReason IS NOT NULL");
        $this->set("correctionCount", $this->site->getCount($cc));
        $this->set("missingReason", isset($_GET['missingReason']) ? (int) $_GET['missingReason'] : 0);

        $messages = $this->customMessage->getUserDefinedMessages();
        $this->set("emailMessages", $messages);
        $this->set("emailMessagesJSON", JsonView::php2js($messages));
        $this->set("messageCodeRows", EmailCodes::rows(false));

        $this->set("sites", $this->siteList->getWaitingSites(false, $page, self::PER_PAGE));
        $total = $this->siteList->getFoundRowsCount();
        $this->set("totalCount", $total);
        $this->set("pageNavigation", array(
            "baseLink" => "/moderation/site/waiting/",
            "totalPages" => ceil($total / self::PER_PAGE),
            "currentPage" => $page,
        ));
        // Une page pleine n'est pas rechargée toute seule
        if ($total >= self::PER_PAGE) {
            $this->set("skipAutoRefresh", true);
        }
    }

    /** Valider, demander une correction (raison + lien pour modifier) ou refuser définitivement */
    function updateSiteStateAction()
    {
        $missing = SiteModeration::applyWaitingDecision($this->request, (int) $this->userId);
        $this->redirect($this->moduleLink("waiting") . ($missing ? "?missingReason=" . (int) $missing : ""));
    }

    /** Titre et description du site (réponse JSON ; serveurs publics seulement) */
    function getMetaDataAction()
    {
        $this->viewClass = "JsonView";
        $client = new HttpClient();
        $this->set($client->getMetaValues((string) $this->request->url));
    }

    /** Données d'une fiche en attente (réponse JSON) */
    function getWebsiteDataAction()
    {
        $this->viewClass = "JsonView";
        $site = $this->site->findByPk((int) $this->request->siteId);
        if (!empty($site) && $site->status == "waiting") {
            $site->keywordIds = $site->getKeywordIds();
            $site->description = SiteHtmlModel::forEditor($site);
            $this->set($site->toArray());
        }
    }

    /** Identifiant et adresse d'un webmaster choisi dans le formulaire (réponse JSON) */
    function getWebmasterDataAction()
    {
        $this->viewClass = "JsonView";
        $c = new Criteria();
        $c->add("userId", $this->request->webmasterId);
        $c->add("role", "webmaster");
        $user = $this->user->find($c, "login, email");
        if (!empty($user)) {
            $this->set($user->toArray());
        }
    }

    /** Formulaire de modification d'une fiche en attente */
    function editAction($siteId)
    {
        $this->set("siteId", $siteId);
        $c = new Criteria();
        $c->add("siteId", $siteId);
        $c->add("status", "waiting");
        $site = $this->site->find($c);
        if (empty($site)) {
            return $this->return404();
        }

        $this->set("package", $site->packageId ? $this->package->findByPk($site->packageId) : null);
        // Lien « supprimer l'image » seulement pour une image envoyée (pas pour ascreen.jpg)
        $this->set("displayRemoveImage", $site->imageSrc && !$site->ascreen);

        $site->updateImageSrc();
        $site->categoryParentsData = $this->category->getParents($site->categoryId);
        $this->site->attachPhotos($site);
        $this->site->fillExtraFields($site);
        $this->site->attachKeywordIds($site);
        // L'éditeur de texte ne reçoit jamais une description brute
        $site->description = SiteHtmlModel::forEditor($site);
        $this->set("site", $site);
        $this->set("siteJson", JsonView::php2js($site));

        $this->setSiteFormLists($siteId);

        $this->set("countryFlags", CountryList::options());
    }

    /** Enregistrement du formulaire (réponse JSON) */
    function saveSiteAction()
    {
        $this->viewClass = "JsonView";
        $result = SiteEditor::save($this->request, $this->session->get("email"), array('onlyWaiting' => true));
        if ($result['notFound']) {
            return $this->return404();
        }
        if ($result['error']) {
            $this->set("status", "error");
            $this->set("message", _t($result['error']));
            return;
        }
        $this->set("status", "ok");
        $this->set("message", _t("The site was successfully submitted."));
        $this->set("redirectUrl", AppRouter::getRewrittedUrl("/moderation/site/waiting"));
    }

    /** Ouvre la position de la fiche dans OpenStreetMap (page Modifier la fiche) */
    function showMapAction($siteId)
    {
        $site = $this->site->findByPk($siteId);
        $point = $site ? $site->getMapPoint() : null;
        if (empty($point)) {
            return $this->return404();
        }
        $this->redirect(SiteMap::linkUrl($point));
    }

    /**
     * Image propre à une fiche en attente, envoyée depuis le formulaire (réponse JSON lue par
     * moderation/javascript/site/editOnLoad.js). L'ancien code enregistrait le fichier à la racine du site,
     * notait « 1 » comme image, et le bouton de la page appelait l'administration, interdite aux modérateurs.
     */
    function uploadSiteImageAction($siteId)
    {
        $this->viewClass = 'JsonView';
        $site = $this->site->findByPk((int) $siteId);
        if (empty($site) || $site->status != "waiting") {
            return $this->return404();
        }
        SiteEditor::storeImage($site);
        $site->updateImageSrc(false);
        $this->set('status', 'ok');
        $this->set('imageSrc', $site->imageSrc);
    }

    /** Fiches en attente données (rafraîchissement de la file), avec les mêmes messages types que la page */
    function getWaitingSitesHtmlAction()
    {
        $ids = array_values(array_filter(array_map('intval', explode(",", (string) $this->request->siteIds))));
        $this->set("sites", $ids ? $this->siteList->getWaitingSites($ids) : array());
        $this->set("emailMessages", $this->customMessage->getUserDefinedMessages());
        $this->set("messageCodeRows", EmailCodes::rows(false));
        $this->viewFile = "item";
    }

    /** Fiches à retirer de la page ou à y ajouter, d'après la file réelle (réponse JSON) */
    function compareWaitingSitesAction()
    {
        $this->viewClass = "JsonView";
        $onPage = $this->request->waitingSitesIds ? explode(",", (string) $this->request->waitingSitesIds) : array();

        $c = new Criteria();
        $c->add("status", "waiting");
        $inBase = array_values($this->site->getArray($c, "siteId"));

        $this->set("toRemove", array_values(array_diff($onPage, $inBase)));
        $this->set("toAdd", array_values(array_diff($inBase, $onPage)));
        $this->set("waiting", $inBase);
    }
}
