<?php
/**
 * Super Arfooo - e-mail « Nouveau site proposé » envoyé à l'administrateur (texte de départ)
 *
 * Pas de description, trop longue, mais ce qui sert à décider vite : adresse, catégorie,
 * offre gratuite ou payante, date, e-mail et adresse IP de l'expéditeur, lien vers les sites en attente.
 * Sert à install/messages.php (annuaire neuf) et à la migration 047, qui remplace l'ancien texte de départ sur un annuaire
 * déjà installé (un texte modifié par l'administrateur n'est jamais touché).
 * Variables propres à cet e-mail, remplies par Mailer::sendAdminNotification : [offer], [submission date],
 * [webmaster email], [ip address], [moderation link].
 */
class AdminEmails
{
    /**
     * Textes des variables, gardés ici et non dans les fichiers de langue : l'e-mail part aussi depuis l'administration
     * (bouton d'essai), où seuls les fichiers de admin/languages/ sont lus
     */
    const LABELS = array(
        'fr' => array(
            'noAddress' => 'aucune (l\'adresse du site est facultative sur cet annuaire)',
            'free' => 'gratuite',
            'paid' => 'payante',
            'paidDetails' => 'payante : %s',
            'paymentPaid' => 'payée',
            'paymentPending' => 'paiement en attente',
            'dateFormat' => 'd/m/Y \à H:i',
            'parisTime' => 'heure de Paris',
        ),
        'en' => array(
            'noAddress' => 'none (the site address is optional in this directory)',
            'free' => 'free',
            'paid' => 'paid',
            'paidDetails' => 'paid: %s',
            'paymentPaid' => 'paid',
            'paymentPending' => 'payment pending',
            'dateFormat' => 'Y-m-d, H:i',
            'parisTime' => 'Paris time',
        ),
    );

    /** Texte d'une variable dans la langue de l'annuaire (français par défaut) */
    public static function label($key)
    {
        $lang = class_exists('Config') && Config::get('language') === 'en' ? 'en' : 'fr';
        return self::LABELS[$lang][$key];
    }

    /** Titre et corps de l'e-mail dans la langue demandée (fr par défaut) */
    public static function texts($lang = 'fr')
    {
        if ($lang === 'en') {
            return array('submitSite' => array(
                'title' => 'New site submitted: [site name]',
                'description' => '<p>A site has just been submitted to the directory.</p>'
                    . '<p>Site: [site name]<br />'
                    . 'Address: [url site]<br />'
                    . 'Category: [name of the category]<br />'
                    . 'Offer: [offer]<br />'
                    . 'Submitted on: [submission date]<br />'
                    . 'Email: [webmaster email]<br />'
                    . 'IP address: [ip address]</p>'
                    . '<p><a href="[moderation link]">Review waiting sites</a></p>',
            ));
        }
        return array('submitSite' => array(
            'title' => 'Nouveau site proposé : [site name]',
            'description' => '<p>Un site vient d\'être proposé à l\'annuaire.</p>'
                . '<p>Site : [site name]<br />'
                . 'Adresse : [url site]<br />'
                . 'Catégorie : [name of the category]<br />'
                . 'Offre : [offer]<br />'
                . 'Proposé le : [submission date]<br />'
                . 'E-mail : [webmaster email]<br />'
                . 'Adresse IP : [ip address]</p>'
                . '<p><a href="[moderation link]">Relire les sites en attente</a></p>',
        ));
    }

    /** Anciens textes de départ (Arfooo, puis Super Arfooo jusqu'à la version 1.0.0-beta4), pour la migration 047 */
    public static function previous($lang)
    {
        if ($lang === 'en') {
            return array(
                array('title' => 'New site submitted: [site name]',
                      'description' => 'A site has just been submitted to the directory.<br /><br />'
                          . 'Title: [site name]<br />'
                          . 'Address: [url site]<br />'
                          . 'Category: [name of the category]<br />'
                          . 'Description: [description of the site]'),
            );
        }
        return array(
            array('title' => 'Nouveau site proposé : [site name]',
                  'description' => 'Un site vient d\'être proposé à l\'annuaire.<br /><br />'
                      . 'Titre : [site name]<br />'
                      . 'Adresse : [url site]<br />'
                      . 'Catégorie : [name of the category]<br />'
                      . 'Description : [description of the site]'),
        );
    }
}
