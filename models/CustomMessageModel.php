<?php
/**
 * Super Arfooo - textes modifiables de l'annuaire (e-mails, conditions d'utilisation...)
 *
 * Réécrit en novembre 2026.
 * Texte des conditions absent de la base : page vide au lieu d'une erreur.
 */
class CustomMessageModel extends Model
{
    protected $primaryKey = "messageId";

    /** Messages ajoutés par l'administrateur (motifs de refus prêts à l'emploi) */
    function getUserDefinedMessages()
    {
        return $this->getArray((new Criteria())->add("userDefined", "1"), "userText, title, description", null, true);
    }

    /**
     * Conditions d'utilisation (gardées en cache). [refund policy] devient la règle de remboursement
     * choisie dans Offres et validation.
     * @return array
     */
    function getDirectoryCondition()
    {
        $cache = Cacher::getInstance();
        $message = $cache->load("directoryCondition");
        if (!is_array($message)) {
            $record = $this->findByPk("directoryCondition");
            $message = $record ? $record->toArray() : array('title' => '', 'description' => '');
            $cache->save($message, "directoryCondition", true, array("custommessage"));
        }
        if (isset($message['description']) && strpos($message['description'], '[refund policy]') !== false) {
            $policy = SiteModeration::refundOnFinalRefusal() ? _t('terms_refund_yes') : _t('terms_refund_no');
            $message['description'] = str_replace('[refund policy]', $policy, $message['description']);
        }
        return $message;
    }

    /**
     * Mentions légales (gardées en cache) : éditeur, directeur de la publication, hébergeur. Texte vide tant que
     * l'administrateur ne l'a pas rédigé : la page et le lien du pied de page n'apparaissent alors pas.
     * @return array
     */
    function getLegalNotice()
    {
        $cache = Cacher::getInstance();
        $message = $cache->load("legalNotice");
        if (!is_array($message)) {
            $record = $this->findByPk("legalNotice");
            $message = $record ? $record->toArray() : array('title' => '', 'description' => '');
            $cache->save($message, "legalNotice", true, array("custommessage"));
        }
        return $message;
    }

    /** Page « À propos » : qui est derrière l'annuaire et comment il fonctionne (message aboutPage) */
    function getAboutPage()
    {
        $cache = Cacher::getInstance();
        $message = $cache->load("aboutPage");
        if (!is_array($message)) {
            $record = $this->findByPk("aboutPage");
            $message = $record ? $record->toArray() : array('title' => '', 'description' => '');
            $cache->save($message, "aboutPage", true, array("custommessage"));
        }
        return $message;
    }

    /** Vrai si la page « À propos » est rédigée (lien du pied de page) */
    function hasAboutPage()
    {
        $message = $this->getAboutPage();
        return trim(strip_tags(html_entity_decode((string) ($message['description'] ?? ''), ENT_QUOTES, 'UTF-8'))) !== '';
    }

    /** Vrai si les mentions légales sont rédigées (lien du pied de page) */
    function hasLegalNotice()
    {
        $message = $this->getLegalNotice();
        return trim(strip_tags(html_entity_decode((string) ($message['description'] ?? ''), ENT_QUOTES, 'UTF-8'))) !== '';
    }
}

class CustomMessageRecord extends ModelRecord
{
}
