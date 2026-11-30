<?php
/**
 * Super Arfooo - avis des visiteurs sur les fiches (note et commentaire)
 *
 * Réécrit en novembre 2026.
 * Modification d'avis : chaque fiche concernée est recomptée (l'ancien code ne recomptait que la première, et tombait en erreur si l'avis n'existait plus).
 */
class CommentModel extends Model
{
    protected $primaryKey = "commentId";

    function insert($data)
    {
        parent::insert($data);
        $this->updateSiteCommentsCount($data['siteId']);
    }

    /** Modifie les avis puis recompte chaque fiche concernée */
    function update($data, Criteria $c)
    {
        $siteIds = array_unique($this->getArray($c, "siteId", false));
        parent::update($data, $c);
        foreach ($siteIds as $siteId) {
            $this->updateSiteCommentsCount($siteId);
        }
    }

    /** Supprime les avis ; recompte les fiches concernées si $updateStats */
    function del(Criteria $c, $updateStats = true)
    {
        $siteIds = $updateStats ? array_unique($this->getArray($c, "siteId", false)) : array();
        parent::del($c);
        foreach ($siteIds as $siteId) {
            $this->updateSiteCommentsCount($siteId);
        }
    }

    /** Note moyenne, nombre de notes et d'avis publiés de la fiche, puis sa note de qualité */
    function updateSiteCommentsCount($siteId)
    {
        $votes = $this->find($this->published($siteId), "SUM(rating) as votesSum, COUNT(rating) as votesCount");
        $count = $votes ? (int) $votes['votesCount'] : 0;
        $this->site->updateByPk(array(
            "votesAverage"  => $count ? $votes['votesSum'] / $count : 0,
            "votesCount"    => $count,
            "commentsCount" => $count,
        ), $siteId);
        $calculator = new QualityScoreCalculator();
        $calculator->recalculateOne((int) $siteId);
    }

    /** Avis publiés d'une fiche, du plus récent au plus ancien */
    function getSiteValidatedComments($siteId)
    {
        return $this->findAll($this->published($siteId)->addOrder("commentId DESC"));
    }

    /** Critère des avis publiés d'une fiche */
    private function published($siteId)
    {
        return (new Criteria())->add("siteId", $siteId)->add("validated", "1");
    }

    /** Ce compte a-t-il déjà laissé un avis (publié ou en attente) sur cette fiche ? */
    function hasUserReviewed($siteId, $userId)
    {
        $c = new Criteria();
        $c->add("siteId", (int) $siteId);
        $c->add("userId", (int) $userId);
        return $this->getCount($c) > 0;
    }

    /** Règles d'un avis vérifié : clé du message d'erreur, ou '' si l'avis est accepté */
    function validateReview($request, $site, $userId)
    {
        if (!$userId) {
            return 'review_error_login';
        }
        if ($this->bannedIp->isBanned($request->getIp())) {
            return 'You are not allowed to post comments.';
        }
        if ((int) $site->webmasterId === (int) $userId) {
            return 'review_error_owner';
        }
        if ($this->hasUserReviewed($site->siteId, $userId)) {
            return 'review_error_done';
        }
        $pseudo = trim(strip_tags((string) $request->pseudo));
        if ($pseudo === '' || utf8_strlen($pseudo) > 40) {
            return 'review_error_name';
        }
        $rating = (int) $request->rating;
        if ($rating < 1 || $rating > 5) {
            return 'review_error_rating';
        }
        $text = trim(strip_tags((string) $request->text));
        if (utf8_strlen($text) < 40) {
            return 'review_error_short';
        }
        if (utf8_strlen($text) > 2000) {
            return 'review_error_long';
        }
        return '';
    }
}

class CommentRecord extends ModelRecord
{
}
