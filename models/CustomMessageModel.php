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

    /** Textes libres des pages publiques qu'on peut compléter dans l'administration (1.4.0) */
    const PAGE_TEXTS = array('contact' => 'contactPage', 'partner' => 'partnerPage');

    /**
     * Texte d'une page (Réglages > Page Contact, Page Partenaires), prêt à afficher : '' s'il n'est pas rédigé.
     * Texte de l'éditeur gardé tel quel ; texte brut : retours à la ligne conservés (comme la page À propos).
     */
    function getPageTextHtml($messageId)
    {
        $cache = Cacher::getInstance();
        $message = $cache->load($messageId);
        if (!is_array($message)) {
            $record = $this->findByPk($messageId);
            $message = $record ? $record->toArray() : array('title' => '', 'description' => '');
            $cache->save($message, $messageId, true, array("custommessage"));
        }
        $html = htmlspecialchars_decode((string) ($message['description'] ?? ''));
        if (trim(strip_tags(html_entity_decode($html, ENT_QUOTES, 'UTF-8'))) === '') {
            return '';
        }
        if (preg_match('/<(p|h[1-6]|ul|ol|div)[\s>]/i', $html)) {
            return preg_replace('/>\s*[\r\n]+\s*</', '><', $html);
        }
        return nl2br($html);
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
