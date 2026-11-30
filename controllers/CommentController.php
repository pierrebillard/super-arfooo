<?php
/**
 * Super Arfooo - avis vérifiés des visiteurs
 *
 * Réécrit en novembre 2026.
 * Compte obligatoire, un avis par compte et par fiche, jamais sur sa propre fiche, toujours relu avant publication.
 */

class CommentController extends AppController
{
    public function saveCommentAction()
    {
        if (!Config::get('commentsEnabled')) {
            $this->return404();
        }
        $this->viewClass = "JsonView";
        $site = $this->site->findByPk($this->request->itemId);
        if (empty($site) || $site->status != "validated") {
            return $this->return404();
        }
        $error = $this->comment->validateReview($this->request, $site, $this->reviewerId());
        if ($error) {
            $this->set("status", "error");
            $this->set("message", _t($error));
            return;
        }
        $comment = new CommentRecord();
        $comment->pseudo = utf8_substr(trim(strip_tags((string) $this->request->pseudo)), 0, 40);
        $comment->text = trim(strip_tags((string) $this->request->text));
        $comment->rating = (int) $this->request->rating;
        $comment->siteId = $site->siteId;
        $comment->userId = $this->reviewerId();
        $comment->validated = 0;
        $comment->remoteIp = $this->request->getIp();
        $comment->save();
        if (Config::get("sendEmailsOnComment")) {
            Mailer::getInstance()->sendNewCommentNotificationToAdmin($site);
        }
        $this->set("status", "ok");
        $this->set("message", _t('review_saved'));
    }

    /** Fenêtre de l'avis : connexion demandée, propre fiche, avis déjà laissé, ou formulaire */
    public function popupAction($itemId)
    {
        $this->popupPage();
        if (!Config::get('commentsEnabled')) {
            $this->return404();
        }
        $site = $this->site->findByPk($itemId);
        if (empty($site)) {
            return $this->return404();
        }
        $userId = $this->reviewerId();
        if (!$userId) {
            $state = "login";
        } elseif ((int) $site->webmasterId === $userId) {
            $state = "owner";
        } elseif ($this->comment->hasUserReviewed($site->siteId, $userId)) {
            $state = "done";
        } else {
            $state = "form";
        }
        $this->set("reviewState", $state);
        $this->set("item", $site);
    }

    /** Compte connecté (0 pour un visiteur) */
    private function reviewerId()
    {
        $role = $this->session->get("role");
        return (!$role || $role == "guest") ? 0 : (int) $this->session->get("userId");
    }
}
