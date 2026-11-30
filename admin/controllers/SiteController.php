<?php
/**
 * Super Arfooo - administration : fiches (attente, modifications en attente, relecture des validations
 * automatiques, modification, image, miniature, problèmes, erreurs, bannies, domaines bannis, recherche)
 *
 * Réécrit en novembre 2026.
 */

class Admin_SiteController extends AppController
{
    const WAITING_PER_PAGE = 5;
    const BANNED_PER_PAGE = 20;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Modifications de fiches publiées en attente de modération, champ par champ */
    function revisionsAction()
    {
        $c = new Criteria();
        $c->add("pendingChanges IS NOT NULL");
        $c->addOrder("pendingSince");
        $sites = $this->site->findAll($c, "*", true);
        // Les adresses des fiches contiennent le chemin des catégories
        if ($sites) {
            $this->site->attachParents($sites);
        }

        $items = array();
        foreach ($sites as $site) {
            $pending = SiteRevision::decode($site);
            $rows = array();
            foreach (SiteRevision::diff($site) as $row) {
                $label = _t('revision_field_' . $row['field']);
                $row['label'] = ($label === 'revision_field_' . $row['field']) ? $row['field'] : $label;
                $rows[] = $row;
            }
            $items[] = array(
                'siteId' => $site->siteId,
                'siteTitle' => $site->siteTitle,
                'url' => $site->url,
                'pendingSince' => $site->pendingSince,
                'detailsUrl' => AppRouter::getObjectUrl($site, 'siteDetails'),
                'rows' => $rows,
                'qualityNotes' => ContentQualityChecker::notes($pending && isset($pending['quality']) ? $pending['quality'] : null),
            );
        }
        $this->set("revisions", $items);
    }

    /** Accepter ou refuser une modification en attente */
    function reviewRevisionAction()
    {
        $site = $this->site->findByPk((int) $this->request->siteId);
        $decision = (string) $this->request->decision;
        if (!empty($site) && in_array($decision, array("approve", "reject"), true)) {
            if ($decision == "approve") {
                SiteRevision::approve($site);
            } else {
                SiteRevision::reject($site);
            }
            Cacher::getInstance()->clean("tag", array("site" . $site->siteId));
        }
        $this->redirect(AppRouter::getRewrittedUrl("/admin/site/revisions"));
    }

    /** Suppression d'une fiche, retour à la page précédente ou à sa catégorie */
    function deleteAction($siteId, $categoryRedirect = false)
    {
        $back = $this->backTo(AppRouter::getRewrittedUrl("/admin/site/waiting"));
        if ($categoryRedirect) {
            $site = $this->site->findByPk($siteId);
            if (!empty($site)) {
                $back = AppRouter::getRewrittedUrl("/admin/category/index/" . $site->categoryId);
            }
        }
        $this->site->delByPk($siteId);
        $this->redirect($back);
    }

    /** Valider, demander une correction (raison + lien pour modifier) ou refuser définitivement */
    function updateSiteStateAction()
    {
        $missing = SiteModeration::applyWaitingDecision($this->request, 0);
        $this->redirect($this->moduleLink("waiting") . ($missing ? "?missingReason=" . (int) $missing : ""));
    }

    /** Fiches validées automatiquement, à relire */
    function autoReviewAction()
    {
        $c = new Criteria();
        $c->add("status", "validated");
        $c->add("moderatorId", -1);
        $c->add("humanReviewedDate IS NULL");
        $c->addOrder("verifiedDate DESC");
        $c->setLimit(100);
        $sites = $this->site->findAll($c, "siteId, siteTitle, url, categoryId, verifiedDate, siteType, packageId", true);
        $this->site->attachParents($sites);
        $this->set("sites", $sites);
        $this->set("reviewed", isset($_GET['reviewed']) ? (int) $_GET['reviewed'] : 0);
    }

    /** Fiches cochées : relues */
    function markReviewedAction()
    {
        $ids = array_values(array_filter(array_map('intval', (array) $this->request->siteIds)));
        if ($ids) {
            $c = new Criteria();
            $c->add("siteId", $ids, "IN");
            $c->add("humanReviewedDate IS NULL");
            $this->site->update(array("_humanReviewedDate" => "NOW()"), $c);
        }
        $this->redirect($this->moduleLink("autoReview") . "?reviewed=" . count($ids));
    }

    /** File d'attente, 5 fiches par page, avec les messages types de refus */
    function waitingAction($page = 1)
    {
        $page = max(1, (int) $page);

        $cc = new Criteria();
        $cc->add("status", "waiting");
        $cc->add("correctionReason IS NOT NULL");
        $this->set("correctionCount", $this->site->getCount($cc));
        $this->set("missingReason", isset($_GET['missingReason']) ? (int) $_GET['missingReason'] : 0);

        $messages = $this->customMessage->getUserDefinedMessages();
        $this->set("emailMessages", $messages);
        $this->set("emailMessagesJSON", JsonView::php2js($messages));
        // Boutons de variables au-dessus du message personnalisé de chaque fiche
        $this->set("messageCodeRows", EmailCodes::rows(false));

        $this->set("sites", $this->siteList->getWaitingSites(false, $page, self::WAITING_PER_PAGE));
        $total = $this->siteList->getFoundRowsCount();
        $this->set("totalCount", $total);
        $this->set("pageNavigation", array(
            "baseLink" => "/admin/site/waiting/",
            "totalPages" => ceil($total / self::WAITING_PER_PAGE),
            "currentPage" => $page,
        ));
        if ($total >= self::WAITING_PER_PAGE) {
            $this->set("skipAutoRefresh", true);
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

    /** Données d'une fiche (réponse JSON) */
    function getWebsiteDataAction()
    {
        $this->viewClass = "JsonView";
        $site = $this->site->findByPk((int) $this->request->siteId);
        if (!empty($site)) {
            $site->keywordIds = $site->getKeywordIds();
            $site->description = SiteHtmlModel::forEditor($site);
            $this->set($site->toArray());
        }
    }

    /** Titre et description du site (réponse JSON ; serveurs publics seulement) */
    function getMetaDataAction()
    {
        $this->viewClass = "JsonView";
        $client = new HttpClient();
        $this->set($client->getMetaValues((string) $this->request->url));
    }

    /** Formulaire de modification d'une fiche */
    function editAction($siteId)
    {
        $this->set("siteId", $siteId);
        $site = $this->site->findByPk($siteId);
        empty($site) && $this->return404();

        $this->set("package", $site->packageId ? $this->package->findByPk($site->packageId) : null);
        // Lien « supprimer l'image » seulement pour une image envoyée (pas pour ascreen.jpg)
        $this->set("displayRemoveImage", $site->imageSrc && !$site->ascreen);

        $site->updateImageSrc(false);
        $site->categoryParentsData = $this->category->getParents($site->categoryId);
        $this->site->attachPhotos($site);
        $this->site->fillExtraFields($site);
        $this->site->attachKeywordIds($site);
        $site['additionalCategoryIds[]'] = $this->siteAdditionalCategory->getCategoryIdsBySiteId($site->siteId);
        // L'éditeur de texte ne reçoit jamais une description brute
        $site->description = SiteHtmlModel::forEditor($site);
        $this->set("site", $site);
        $this->set("siteJson", JsonView::php2js($site));

        $this->setSiteFormLists($siteId);

        $this->set("countryFlags", CountryList::options());
    }

    /** Enregistrement du formulaire, nouvelle fiche ou fiche modifiée (réponse JSON) */
    function saveSiteAction()
    {
        $this->viewClass = "JsonView";
        $result = SiteEditor::save($this->request, $this->session->get("email"), array(
            'extraFields' => array('proposalForCategory', 'proposalForKeywords', 'descriptionDisplayMethod', 'unclaimed'),
            'keywordLimit' => 1000, // pas de limite pour l'administrateur
            'additionalCategories' => true,
        ));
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
        $this->set("redirectUrl", AppRouter::getRewrittedUrl("/admin/category/index/" . $result['site']->categoryId));
    }

    /** Image propre à la fiche, envoyée depuis le formulaire (réponse JSON) */
    function uploadSiteImageAction($siteId)
    {
        $this->viewClass = 'JsonView';
        $site = $this->site->findByPk((int) $siteId);
        if (empty($site)) {
            return $this->return404();
        }
        SiteEditor::storeImage($site);
        $site->updateImageSrc(false);
        $this->set('status', 'ok');
        $this->set('imageSrc', $site->imageSrc);
    }

    /** Suppression de l'image propre à la fiche */
    function deleteSiteImageAction($siteId)
    {
        $site = $this->site->findByPk((int) $siteId, 'imageSrc, siteId');
        // (l'ancien test « false === $site » ne voyait jamais une fiche absente)
        if (empty($site)) {
            return $this->return404();
        }
        $file = Config::get('SITES_THUMBS_PATH') . basename((string) $site->imageSrc);
        if ($site->imageSrc && is_file($file)) {
            unlink($file);
        }
        $site->imageSrc = '';
        $site->save();
        $this->redirect($this->moduleLink("edit/" . (int) $siteId));
    }

    /** Miniature : nouvelle capture, ou retour de l'image ascreen.jpg à la capture (et inversement) */
    function setThumbAction($siteId, $type)
    {
        $site = $this->site->findByPk($siteId);
        if (empty($site)) {
            $this->return404();
        }
        try {
            switch ($type) {
                case "refresh":
                    if ($site->ascreen) {
                        $site->updateAscreen();
                    } else {
                        $site->downloadAndCacheThumb(true);
                    }
                    break;
                case "delnormal":
                    $site->deleteImage();
                    $site->updateAscreen();
                    break;
                case "delascreen":
                    $site->deleteImage();
                    $site->ascreen = 0;
                    $site->downloadAndCacheThumb(true);
                    break;
            }
        } catch (Exception $e) {
            // service de captures en panne : la fiche garde son image
        }
        $site->save();
        $this->redirect($this->moduleLink("edit/" . (int) $siteId));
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

    /** Fiches signalées en problème */
    function problemAction()
    {
        $this->set("sites", $this->site->findAll((new Criteria())->add("problemExists", 1)));
    }

    /** Fiches dont le site ne répond pas par un code 200 */
    function errorCodeAction()
    {
        $unreachable = (new Criteria())->add("httpCode IS NOT NULL")->add("httpCode", 200, "!=");
        $this->set("sites", $this->site->findAll($unreachable, "siteId, siteTitle, httpCode"));
    }

    /** Fiches refusées définitivement, 20 par page */
    function bannedAction($page = 1)
    {
        $page = max(1, (int) $page);
        $c = new Criteria();
        $c->add('status', 'banned');
        $c->setPagination($page, self::BANNED_PER_PAGE);
        $c->setCalcFoundRows(true);
        $this->set('sites', $this->site->findAll($c));
        $this->set('pageNavigation', array(
            'baseLink' => '/admin/site/banned/',
            'totalPages' => ceil($this->site->getFoundRowsCount() / self::BANNED_PER_PAGE),
            'currentPage' => $page,
        ));
    }

    /** Recherche d'une fiche par son adresse */
    function searchAction()
    {
        $this->set("sites", !empty($this->request->searchedUrl) ? $this->siteSearcher->search($this->request->searchedUrl) : array());
    }

    /** Domaines interdits à l'inscription */
    function banSiteAction()
    {
        $this->set("bannedSites", $this->bannedSite->getArray(null, "site"));
    }

    function saveNewSiteBanAction()
    {
        foreach (self::typedLines($this->request->bannedSites) as $domain) {
            $ban = new BannedSiteRecord();
            $ban->site = $domain;
            $ban->save();
        }
        $this->redirect($this->moduleLink("banSite"));
    }

    function deleteSiteBanAction()
    {
        $this->unban($this->bannedSite, $this->request->unbanSites, "banSite");
    }
}
