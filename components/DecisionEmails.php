<?php
/**
 * Super Arfooo - e-mails de décision envoyés au webmaster : site validé (validateSite), refusé (banSite),
 * correction demandée (correctionSite)
 *
 * Textes de départ d'un annuaire neuf (install/messages.php) et de la migration 045, qui les pose sur un annuaire
 * déjà installé tant que l'administrateur n'a pas modifié les anciens. L'administrateur les change ensuite à sa
 * guise dans Réglages > E-mails : les deux encarts (annuaire de Super Webmaster, script Super Arfooo) en font
 * partie et peuvent être retirés comme le reste du texte.
 * Variables : voir install/messages.php. [reason], [edit link] et [refund] ne servent qu'aux refus et corrections.
 */
class DecisionEmails
{
    /** Titre et corps de chaque e-mail de décision, dans la langue demandée (fr par défaut) */
    public static function texts($lang = 'fr')
    {
        return $lang === 'en' ? self::en() : self::fr();
    }

    /** Anciens textes de départ (jusqu'au 24/11/2026), pour reconnaître un modèle jamais modifié */
    public static function previous($lang = 'fr')
    {
        return $lang === 'en' ? self::PREVIOUS_EN : self::PREVIOUS_FR;
    }

    private static function insertsFr()
    {
        return '<p><strong>Continuez votre référencement naturel</strong><br />'
            . 'Inscrivez aussi votre site sur l\'annuaire de Super Webmaster. Aucun lien retour, ça prend vraiment 3 minutes : '
            . '<a href="https://super-webmaster.com/annuaire/">inscrire mon site sur Super Webmaster</a>.</p>'
            . '<p><strong>Devenez annuairiste avec le script Super Arfooo</strong><br />'
            . 'Cet annuaire tourne sur Super Arfooo, un script d\'annuaire gratuit compatible PHP 8. PayPal et Stripe acceptés, '
            . 'thèmes personnalisables, 2 215 catégories prêtes.</p>'
            . self::button('Devenir annuairiste avec Super Arfooo');
    }

    private static function insertsEn()
    {
        return '<p><strong>Keep working on your SEO</strong><br />'
            . 'Also list your site in the Super Webmaster directory. No backlink needed, it really takes 3 minutes: '
            . '<a href="https://super-webmaster.com/annuaire/">list my site on Super Webmaster</a>.</p>'
            . '<p><strong>Run your own directory with the Super Arfooo script</strong><br />'
            . 'This directory runs on Super Arfooo, a free directory script for PHP 8. PayPal and Stripe accepted, '
            . 'customisable themes, 2,215 ready-made categories.</p>'
            . self::button('Start your directory with Super Arfooo');
    }

    private static function button($label)
    {
        return '<p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;'
            . 'color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">'
            . $label . '</a></p>';
    }

    private static function fr()
    {
        $inserts = self::insertsFr();
        return array(
            'validateSite' => array(
                'title' => '[name of directory] : votre site vient d\'être validé',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Bonne nouvelle : votre site [url site] vient d\'être validé dans la catégorie [name of the category].</p>'
                    . '<p>Lien vers votre page : <a href="[url site details]">[url site details]</a></p>'
                    . $inserts
                    . '<p>Merci de votre inscription sur <a href="[url of your directory]">[name of directory]</a>.</p>',
            ),
            'banSite' => array(
                'title' => '[name of directory] : votre site n\'a pas été retenu',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Merci d\'avoir proposé votre site [url site]. Après examen, nous ne pouvons pas le publier dans '
                    . 'l\'annuaire, pour la raison suivante :</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p>Cette décision est définitive pour ce site.[refund]</p>'
                    . $inserts
                    . '<p>L\'équipe de <a href="[url of your directory]">[name of directory]</a>.</p>',
            ),
            'correctionSite' => array(
                'title' => '[name of directory] : une modification et votre site est en ligne',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Merci d\'avoir inscrit votre site [url site]. Votre fiche est presque prête, il reste un point à '
                    . 'reprendre :</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p>Modifiez votre fiche ici (connectez-vous si besoin) : <a href="[edit link]">[edit link]</a><br />'
                    . 'Dès que vous l\'enregistrez, elle revient chez le modérateur.</p>'
                    . $inserts
                    . '<p>À bientôt sur <a href="[url of your directory]">[name of directory]</a>.</p>',
            ),
        );
    }

    private static function en()
    {
        $inserts = self::insertsEn();
        return array(
            'validateSite' => array(
                'title' => '[name of directory]: your site has just been approved',
                'description' => '<p>Hello,</p>'
                    . '<p>Good news: your site [url site] has just been approved in the category [name of the category].</p>'
                    . '<p>Link to your page: <a href="[url site details]">[url site details]</a></p>'
                    . $inserts
                    . '<p>Thank you for submitting your site to <a href="[url of your directory]">[name of directory]</a>.</p>',
            ),
            'banSite' => array(
                'title' => '[name of directory]: your site was not accepted',
                'description' => '<p>Hello,</p>'
                    . '<p>Thank you for submitting your site [url site]. After review, we cannot publish it in the directory, '
                    . 'for the following reason:</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p>This decision is final for this site.[refund]</p>'
                    . $inserts
                    . '<p>The <a href="[url of your directory]">[name of directory]</a> team</p>',
            ),
            'correctionSite' => array(
                'title' => '[name of directory]: one change and your site goes live',
                'description' => '<p>Hello,</p>'
                    . '<p>Thank you for submitting your site [url site]. Your listing is almost ready, one point needs fixing:</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p>Edit your listing here (log in if needed): <a href="[edit link]">[edit link]</a><br />'
                    . 'As soon as you save it, it goes back to the moderator.</p>'
                    . $inserts
                    . '<p>See you soon on <a href="[url of your directory]">[name of directory]</a>.</p>',
            ),
        );
    }

    const PREVIOUS_FR = array(
        'validateSite' => array(
            'title' => 'Votre site [site name] est en ligne dans l\'annuaire',
            'description' => 'Bonjour,<br /><br />Bonne nouvelle : [site name] est publié dans la catégorie [name of the category].<br /><br />Voici sa fiche : <a href="[url site details]">[url site details]</a><br /><br />Merci de votre inscription sur <a href="[url of your directory]">[name of directory]</a>.',
        ),
        'banSite' => array(
            'title' => 'Votre fiche [site name] n\'a pas été retenue',
            'description' => 'Bonjour,<br /><br />Merci d\'avoir proposé [site name] à <a href="[url of your directory]">[name of directory]</a>. Après examen, nous ne pouvons pas publier ce site dans l\'annuaire, pour la raison suivante :<br /><br /><strong>[reason]</strong><br /><br />Cette décision est définitive pour ce site.[refund]<br /><br />L\'équipe de [name of directory]',
        ),
        'correctionSite' => array(
            'title' => 'Votre fiche [site name] : une modification et elle est en ligne',
            'description' => 'Bonjour,<br /><br />Merci d\'avoir inscrit [site name] sur <a href="[url of your directory]">[name of directory]</a>. Votre fiche est presque prête, il reste un point à reprendre :<br /><br /><strong>[reason]</strong><br /><br />Modifiez votre fiche ici (connectez-vous si besoin) : <a href="[edit link]">[edit link]</a><br />Dès que vous l\'enregistrez, elle revient chez le modérateur.<br /><br />À bientôt sur [name of directory]',
        ),
    );

    const PREVIOUS_EN = array(
        'validateSite' => array(
            'title' => 'Your site [site name] is live in the directory',
            'description' => 'Hello,<br /><br />Good news: [site name] is published in the category [name of the category].<br /><br />Here is its listing: <a href="[url site details]">[url site details]</a><br /><br />Thank you for submitting your site to <a href="[url of your directory]">[name of directory]</a>.',
        ),
        'banSite' => array(
            'title' => 'Your listing [site name] was not accepted',
            'description' => 'Hello,<br /><br />Thank you for submitting [site name] to <a href="[url of your directory]">[name of directory]</a>. After review, we cannot publish this site in the directory, for the following reason:<br /><br /><strong>[reason]</strong><br /><br />This decision is final for this site.[refund]<br /><br />The [name of directory] team',
        ),
        'correctionSite' => array(
            'title' => 'Your listing [site name]: one change and it goes live',
            'description' => 'Hello,<br /><br />Thank you for submitting [site name] to <a href="[url of your directory]">[name of directory]</a>. Your listing is almost ready, one point needs fixing:<br /><br /><strong>[reason]</strong><br /><br />Edit your listing here (log in if needed): <a href="[edit link]">[edit link]</a><br />As soon as you save it, it goes back to the moderator.<br /><br />See you soon on [name of directory]',
        ),
    );
}
