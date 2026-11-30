<?php
/**
 * Super Arfooo - textes de départ des e-mails envoyés aux webmasters et aux visiteurs (accusé de réception, confirmations,
 * décisions de modération, message d'un visiteur), en français et en anglais.
 *
 * Forme des e-mails transactionnels : objet court au nom de l'annuaire,
 * sans le nom ni l'adresse du site ; pas de titre qui répète l'objet ; une à trois phrases et un seul bouton pour
 * l'action du message (lien seul sur sa ligne, que components/EmailLayout.php dessine en bouton) ; dans les e-mails
 * de décision, les deux encarts de Super Webmaster en version courte (blocs <div class="encart">, dessinés en cartes).
 * [speed up link] / [speed up hours] : accélération payante de la validation (components/SpeedUp.php) ; sans offre,
 * leur paragraphe disparaît (Mailer::dropEmptyLines). L'administrateur change tout dans Réglages > E-mails.
 * Sert à install/messages.php (annuaire neuf) et à la migration 046, qui pose ces textes sur un annuaire déjà installé
 * tant que l'e-mail porte encore un ancien texte de départ (PREVIOUS ou DecisionEmails::previous()).
 * Variables : voir install/messages.php ; [directory short name] est le nom court de l'annuaire (components/Mailer.php).
 */
class WebmasterEmails
{
    /** Logos des boutons des encarts : PNG hébergés en https (messageries : ni WebP, ni SVG, ni pièce jointe), 2x */
    const LOGO_SUPER_WEBMASTER = 'https://super-webmaster.com/img/sw/favicon-192.png';
    const LOGO_SUPER_ARFOOO = 'https://super-webmaster.com/img/super-arfooo-email.png';

    /** E-mails concernés, dans l'ordre de l'aperçu */
    const IDS = array('webmasterSubmitSite', 'siteEmail', 'userEmail', 'validateSite', 'correctionSite', 'banSite',
                      'refuseSite', 'webmasterContact', 'newsletterEmailAdd', 'newsletterEmailDel');

    /** Titre et corps de chaque e-mail dans la langue demandée (fr par défaut) */
    public static function texts($lang = 'fr')
    {
        return $lang === 'en' ? self::en() : self::fr();
    }

    /** Anciens textes de départ d'un e-mail (toutes versions connues), pour reconnaître un modèle jamais modifié */
    public static function previous($lang, $messageId)
    {
        $list = array();
        if (isset(self::PREVIOUS[$lang][$messageId])) {
            $list[] = self::PREVIOUS[$lang][$messageId];
        }
        if (class_exists('DecisionEmails')) {
            $old = DecisionEmails::previous($lang);
            if (isset($old[$messageId])) {
                $list[] = $old[$messageId];
            }
        }
        return $list;
    }

    private static function insertsFr()
    {
        return '<div class="encart"><p><strong>Continuez votre référencement naturel</strong><br />'
            . 'Inscrivez aussi votre site sur l\'annuaire de Super Webmaster : aucun lien retour, ça prend vraiment 3 minutes.</p>'
            . '<p><a href="https://super-webmaster.com/annuaire/" style="background:#ffffff">Inscrire mon site '
            . '<img src="' . self::LOGO_SUPER_WEBMASTER . '" width="22" height="22" alt="" style="display:inline-block;vertical-align:middle;margin:-3px 0 0 8px;border:0;width:22px;height:22px"></a></p>' . '</div>'
            . '<div class="encart"><p><strong>Devenez annuairiste avec le script Super Arfooo</strong><br />'
            . 'Un script d\'annuaire gratuit compatible PHP 8 : PayPal et Stripe acceptés, thèmes personnalisables, '
            . '2 215 catégories prêtes.</p>'
            . '<p><a href="https://super-webmaster.com/super-arfooo.php" style="background:#ffffff">Devenir annuairiste '
            . '<img src="' . self::LOGO_SUPER_ARFOOO . '" width="22" height="22" alt="" style="display:inline-block;vertical-align:middle;margin:-3px 0 0 8px;border:0;width:22px;height:22px"></a></p>' . '</div>';
    }

    private static function insertsEn()
    {
        return '<div class="encart"><p><strong>Keep working on your SEO</strong><br />'
            . 'Also list your site in the Super Webmaster directory: no backlink needed, it really takes 3 minutes.</p>'
            . '<p><a href="https://super-webmaster.com/annuaire/" style="background:#ffffff">List my site '
            . '<img src="' . self::LOGO_SUPER_WEBMASTER . '" width="22" height="22" alt="" style="display:inline-block;vertical-align:middle;margin:-3px 0 0 8px;border:0;width:22px;height:22px"></a></p>' . '</div>'
            . '<div class="encart"><p><strong>Start your own directory with the Super Arfooo script</strong><br />'
            . 'A free directory script that works with PHP 8: PayPal and Stripe accepted, customisable themes, '
            . '2,215 ready-made categories.</p>'
            . '<p><a href="https://super-webmaster.com/super-arfooo.php" style="background:#ffffff">Start a directory '
            . '<img src="' . self::LOGO_SUPER_ARFOOO . '" width="22" height="22" alt="" style="display:inline-block;vertical-align:middle;margin:-3px 0 0 8px;border:0;width:22px;height:22px"></a></p>' . '</div>';
    }

    private static function fr()
    {
        $inserts = self::insertsFr();
        $ignore = '<p>Vous n\'avez rien demandé ? Ignorez ce message.</p>';
        return array(
            'webmasterSubmitSite' => array(
                'title' => 'Annuaire [directory short name] : votre site est en attente de validation',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Votre site [url site] est bien enregistré dans la catégorie <a href="[url of the category]">[name of the category]</a>. '
                    . 'Un modérateur le relit avant de le publier.</p>'
                    . '<p><a href="[speed up link]">Validation en - de [speed up hours]h</a></p>'
                    . $inserts,
            ),
            'siteEmail' => array(
                'title' => 'Annuaire [directory short name] : confirmez votre adresse e-mail',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Confirmez votre adresse e-mail pour finir l\'inscription de votre site.</p>'
                    . '<p><a href="[confirm link]">Confirmer mon adresse</a></p>'
                    . $ignore,
            ),
            'userEmail' => array(
                'title' => 'Annuaire [directory short name] : activez votre compte',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Confirmez votre adresse e-mail pour activer votre compte.</p>'
                    . '<p><a href="[confirm link]">Activer mon compte</a></p>'
                    . $ignore,
            ),
            'validateSite' => array(
                'title' => 'Annuaire [directory short name] : votre site vient d\'être validé',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Bonne nouvelle : votre site [url site] vient d\'être validé dans la catégorie <a href="[url of the category]">[name of the category]</a>.</p>'
                    . '<p><a href="[url site details]">Voir ma fiche</a></p>'
                    . $inserts,
            ),
            'correctionSite' => array(
                'title' => 'Annuaire [directory short name] : modification nécessaire pour que votre site soit validé',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Il reste un point à reprendre sur votre site [url site] :</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p><a href="[edit link]">Modifier ma fiche</a></p>'
                    . '<p>Dès que vous l\'enregistrez, elle revient chez le modérateur.</p>'
                    . $inserts,
            ),
            'banSite' => array(
                'title' => 'Annuaire [directory short name] : votre site n\'a pas été accepté',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Après examen, nous ne pouvons pas publier votre site [url site], pour la raison suivante :</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p>Cette décision est définitive pour ce site.[refund]</p>'
                    . $inserts,
            ),
            'refuseSite' => array(
                'title' => 'Annuaire [directory short name] : votre site n\'a pas été accepté',
                'description' => '<p>Bonjour,</p>'
                    . '<p>En l\'état, votre site [url site] ne répond pas aux critères de l\'annuaire. '
                    . 'Vous pouvez le proposer à nouveau après l\'avoir modifié.</p>',
            ),
            'webmasterContact' => array(
                'title' => 'Annuaire [directory short name] : un visiteur vous écrit',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Un visiteur vous a écrit depuis la fiche de votre site :</p>'
                    . '<p>[message]</p>'
                    . '<p>Pour lui répondre : <b>[sender email]</b></p>',
            ),
            'newsletterEmailAdd' => array(
                'title' => 'Annuaire [directory short name] : confirmez votre abonnement',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Confirmez votre abonnement à la newsletter de [directory short name].</p>'
                    . '<p><a href="[confirm link]">Confirmer mon abonnement</a></p>'
                    . $ignore,
            ),
            'newsletterEmailDel' => array(
                'title' => 'Annuaire [directory short name] : confirmez votre désabonnement',
                'description' => '<p>Bonjour,</p>'
                    . '<p>Confirmez votre désabonnement de la newsletter de [directory short name].</p>'
                    . '<p><a href="[confirm link]">Confirmer mon désabonnement</a></p>',
            ),
        );
    }

    private static function en()
    {
        $inserts = self::insertsEn();
        $ignore = '<p>Not you? Ignore this message.</p>';
        return array(
            'webmasterSubmitSite' => array(
                'title' => '[directory short name] directory: your site is awaiting approval',
                'description' => '<p>Hello,</p>'
                    . '<p>Your site [url site] has been received in the category <a href="[url of the category]">[name of the category]</a>. '
                    . 'A moderator reviews it before publishing it.</p>'
                    . '<p><a href="[speed up link]">Approval in under [speed up hours] hours</a></p>'
                    . $inserts,
            ),
            'siteEmail' => array(
                'title' => '[directory short name] directory: confirm your email address',
                'description' => '<p>Hello,</p>'
                    . '<p>Confirm your email address to finish submitting your site.</p>'
                    . '<p><a href="[confirm link]">Confirm my address</a></p>'
                    . $ignore,
            ),
            'userEmail' => array(
                'title' => '[directory short name] directory: activate your account',
                'description' => '<p>Hello,</p>'
                    . '<p>Confirm your email address to activate your account.</p>'
                    . '<p><a href="[confirm link]">Activate my account</a></p>'
                    . $ignore,
            ),
            'validateSite' => array(
                'title' => '[directory short name] directory: your site has just been approved',
                'description' => '<p>Hello,</p>'
                    . '<p>Good news: your site [url site] has just been approved in the category <a href="[url of the category]">[name of the category]</a>.</p>'
                    . '<p><a href="[url site details]">See my listing</a></p>'
                    . $inserts,
            ),
            'correctionSite' => array(
                'title' => '[directory short name] directory: a change is needed before your site can be approved',
                'description' => '<p>Hello,</p>'
                    . '<p>One point needs fixing on your site [url site]:</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p><a href="[edit link]">Edit my listing</a></p>'
                    . '<p>As soon as you save it, it goes back to the moderator.</p>'
                    . $inserts,
            ),
            'banSite' => array(
                'title' => '[directory short name] directory: your site was not accepted',
                'description' => '<p>Hello,</p>'
                    . '<p>After review, we cannot publish your site [url site], for the following reason:</p>'
                    . '<p><strong>[reason]</strong></p>'
                    . '<p>This decision is final for this site.[refund]</p>'
                    . $inserts,
            ),
            'refuseSite' => array(
                'title' => '[directory short name] directory: your site was not accepted',
                'description' => '<p>Hello,</p>'
                    . '<p>As it stands, your site [url site] does not meet the directory\'s criteria. '
                    . 'You can submit it again once you have changed it.</p>',
            ),
            'webmasterContact' => array(
                'title' => '[directory short name] directory: a visitor wrote to you',
                'description' => '<p>Hello,</p>'
                    . '<p>A visitor wrote to you from your site\'s listing:</p>'
                    . '<p>[message]</p>'
                    . '<p>To answer: <b>[sender email]</b></p>',
            ),
            'newsletterEmailAdd' => array(
                'title' => '[directory short name] directory: confirm your subscription',
                'description' => '<p>Hello,</p>'
                    . '<p>Confirm your subscription to the newsletter of [directory short name].</p>'
                    . '<p><a href="[confirm link]">Confirm my subscription</a></p>'
                    . $ignore,
            ),
            'newsletterEmailDel' => array(
                'title' => '[directory short name] directory: confirm your unsubscription',
                'description' => '<p>Hello,</p>'
                    . '<p>Confirm your unsubscription from the newsletter of [directory short name].</p>'
                    . '<p><a href="[confirm link]">Confirm my unsubscription</a></p>',
            ),
        );
    }

    /** Textes de départ des migrations 044 et 045 (annuaires installés jusqu'au 24/11/2026) */
    const PREVIOUS = array (
      'fr' => 
      array (
        'webmasterSubmitSite' => 
        array (
          'title' => 'Nous avons bien reçu votre site [site name]',
          'description' => 'Bonjour,<br /><br />Votre site est bien enregistré dans la catégorie [name of the category].<br /><br />Titre : [site name]<br />Adresse : [url site]<br />Description : [description of the site]<br /><br />Merci de votre inscription sur <a href="[url of your directory]">[name of directory]</a>.',
        ),
        'siteEmail' => 
        array (
          'title' => 'Confirmez l\'inscription de votre site',
          'description' => 'Bonjour,<br /><br />Pour finir l\'inscription de votre site sur [name of directory], confirmez votre adresse e-mail avec ce lien :<br /><br /><a href="[confirm link]">Confirmer l\'inscription de mon site</a><br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'userEmail' => 
        array (
          'title' => 'Confirmez la création de votre compte',
          'description' => 'Bonjour,<br /><br />Pour activer votre compte sur [name of directory], confirmez votre adresse e-mail avec ce lien :<br /><br /><a href="[confirm link]">Activer mon compte</a><br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'newsletterEmailAdd' => 
        array (
          'title' => 'Confirmez votre abonnement à la newsletter',
          'description' => 'Bonjour,<br /><br />Pour recevoir la newsletter de [name of directory], confirmez votre abonnement avec ce lien :<br /><br /><a href="[confirm link]">Confirmer mon abonnement</a><br /><br />Si vous n\'avez rien demandé, ne tenez pas compte de ce message.<br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'newsletterEmailDel' => 
        array (
          'title' => 'Confirmez votre désabonnement de la newsletter',
          'description' => 'Bonjour,<br /><br />Pour ne plus recevoir la newsletter de [name of directory], confirmez avec ce lien :<br /><br /><a href="[confirm link]">Confirmer mon désabonnement</a><br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'webmasterContact' => 
        array (
          'title' => 'Un visiteur de l\'annuaire vous écrit',
          'description' => 'Bonjour,<br /><br />Un visiteur de <a href="[url of your directory]">[name of directory]</a> vous a écrit depuis la fiche de votre site.<br /><br />Son message :<br />[message]<br /><br />Son adresse e-mail : <b>[sender email]</b><br /><br />Pour lui répondre, écrivez-lui à cette adresse.',
        ),
        'refuseSite' => 
        array (
          'title' => 'Votre site [site name] n\'a pas été accepté',
          'description' => 'Bonjour,<br /><br />Nous avons examiné [site name], proposé dans la catégorie [name of the category]. En l\'état, il ne répond pas aux critères de l\'annuaire.<br /><br />Vous pouvez le proposer à nouveau après l\'avoir modifié : <a href="[url of your directory]">[name of directory]</a>.',
        ),
        'validateSite' => 
        array (
          'title' => '[name of directory] : votre site vient d\'être validé',
          'description' => '<p>Bonjour,</p><p>Bonne nouvelle : votre site [url site] vient d\'être validé dans la catégorie [name of the category].</p><p>Lien vers votre page : <a href="[url site details]">[url site details]</a></p><p><strong>Continuez votre référencement naturel</strong><br />Inscrivez aussi votre site sur l\'annuaire de Super Webmaster. Aucun lien retour, ça prend vraiment 3 minutes : <a href="https://super-webmaster.com/annuaire/">inscrire mon site sur Super Webmaster</a>.</p><p><strong>Devenez annuairiste avec le script Super Arfooo</strong><br />Cet annuaire tourne sur Super Arfooo, un script d\'annuaire gratuit compatible PHP 8. PayPal et Stripe acceptés, thèmes personnalisables, 2 215 catégories prêtes.</p><p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">Devenir annuairiste avec Super Arfooo</a></p><p>Merci de votre inscription sur <a href="[url of your directory]">[name of directory]</a>.</p>',
        ),
        'banSite' => 
        array (
          'title' => '[name of directory] : votre site n\'a pas été retenu',
          'description' => '<p>Bonjour,</p><p>Merci d\'avoir proposé votre site [url site]. Après examen, nous ne pouvons pas le publier dans l\'annuaire, pour la raison suivante :</p><p><strong>[reason]</strong></p><p>Cette décision est définitive pour ce site.[refund]</p><p><strong>Continuez votre référencement naturel</strong><br />Inscrivez aussi votre site sur l\'annuaire de Super Webmaster. Aucun lien retour, ça prend vraiment 3 minutes : <a href="https://super-webmaster.com/annuaire/">inscrire mon site sur Super Webmaster</a>.</p><p><strong>Devenez annuairiste avec le script Super Arfooo</strong><br />Cet annuaire tourne sur Super Arfooo, un script d\'annuaire gratuit compatible PHP 8. PayPal et Stripe acceptés, thèmes personnalisables, 2 215 catégories prêtes.</p><p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">Devenir annuairiste avec Super Arfooo</a></p><p>L\'équipe de <a href="[url of your directory]">[name of directory]</a>.</p>',
        ),
        'correctionSite' => 
        array (
          'title' => '[name of directory] : une modification et votre site est en ligne',
          'description' => '<p>Bonjour,</p><p>Merci d\'avoir inscrit votre site [url site]. Votre fiche est presque prête, il reste un point à reprendre :</p><p><strong>[reason]</strong></p><p>Modifiez votre fiche ici (connectez-vous si besoin) : <a href="[edit link]">[edit link]</a><br />Dès que vous l\'enregistrez, elle revient chez le modérateur.</p><p><strong>Continuez votre référencement naturel</strong><br />Inscrivez aussi votre site sur l\'annuaire de Super Webmaster. Aucun lien retour, ça prend vraiment 3 minutes : <a href="https://super-webmaster.com/annuaire/">inscrire mon site sur Super Webmaster</a>.</p><p><strong>Devenez annuairiste avec le script Super Arfooo</strong><br />Cet annuaire tourne sur Super Arfooo, un script d\'annuaire gratuit compatible PHP 8. PayPal et Stripe acceptés, thèmes personnalisables, 2 215 catégories prêtes.</p><p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">Devenir annuairiste avec Super Arfooo</a></p><p>À bientôt sur <a href="[url of your directory]">[name of directory]</a>.</p>',
        ),
      ),
      'en' => 
      array (
        'webmasterSubmitSite' => 
        array (
          'title' => 'We have received your site [site name]',
          'description' => 'Hello,<br /><br />Your site has been received in the category [name of the category].<br /><br />Title: [site name]<br />Address: [url site]<br />Description: [description of the site]<br /><br />Thank you for submitting your site to <a href="[url of your directory]">[name of directory]</a>.',
        ),
        'siteEmail' => 
        array (
          'title' => 'Confirm your site submission',
          'description' => 'Hello,<br /><br />To finish submitting your site to [name of directory], confirm your email address with this link:<br /><br /><a href="[confirm link]">Confirm my site submission</a><br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'userEmail' => 
        array (
          'title' => 'Confirm your new account',
          'description' => 'Hello,<br /><br />To activate your account on [name of directory], confirm your email address with this link:<br /><br /><a href="[confirm link]">Activate my account</a><br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'newsletterEmailAdd' => 
        array (
          'title' => 'Confirm your newsletter subscription',
          'description' => 'Hello,<br /><br />To receive the [name of directory] newsletter, confirm your subscription with this link:<br /><br /><a href="[confirm link]">Confirm my subscription</a><br /><br />If you did not ask for anything, simply ignore this message.<br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'newsletterEmailDel' => 
        array (
          'title' => 'Confirm your newsletter unsubscription',
          'description' => 'Hello,<br /><br />To stop receiving the [name of directory] newsletter, confirm with this link:<br /><br /><a href="[confirm link]">Confirm my unsubscription</a><br /><br /><a href="[url of your directory]">[name of directory]</a>',
        ),
        'webmasterContact' => 
        array (
          'title' => 'A visitor of the directory is writing to you',
          'description' => 'Hello,<br /><br />A visitor of <a href="[url of your directory]">[name of directory]</a> wrote to you from your site\'s listing.<br /><br />The message:<br />[message]<br /><br />The visitor\'s email address: <b>[sender email]</b><br /><br />To reply, write to that address.',
        ),
        'refuseSite' => 
        array (
          'title' => 'Your site [site name] was not accepted',
          'description' => 'Hello,<br /><br />We reviewed [site name], submitted in the category [name of the category]. As it stands, it does not meet the directory\'s criteria.<br /><br />You can submit it again once you have changed it: <a href="[url of your directory]">[name of directory]</a>.',
        ),
        'validateSite' => 
        array (
          'title' => '[name of directory]: your site has just been approved',
          'description' => '<p>Hello,</p><p>Good news: your site [url site] has just been approved in the category [name of the category].</p><p>Link to your page: <a href="[url site details]">[url site details]</a></p><p><strong>Keep working on your SEO</strong><br />Also list your site in the Super Webmaster directory. No backlink needed, it really takes 3 minutes: <a href="https://super-webmaster.com/annuaire/">list my site on Super Webmaster</a>.</p><p><strong>Run your own directory with the Super Arfooo script</strong><br />This directory runs on Super Arfooo, a free directory script for PHP 8. PayPal and Stripe accepted, customisable themes, 2,215 ready-made categories.</p><p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">Start your directory with Super Arfooo</a></p><p>Thank you for submitting your site to <a href="[url of your directory]">[name of directory]</a>.</p>',
        ),
        'banSite' => 
        array (
          'title' => '[name of directory]: your site was not accepted',
          'description' => '<p>Hello,</p><p>Thank you for submitting your site [url site]. After review, we cannot publish it in the directory, for the following reason:</p><p><strong>[reason]</strong></p><p>This decision is final for this site.[refund]</p><p><strong>Keep working on your SEO</strong><br />Also list your site in the Super Webmaster directory. No backlink needed, it really takes 3 minutes: <a href="https://super-webmaster.com/annuaire/">list my site on Super Webmaster</a>.</p><p><strong>Run your own directory with the Super Arfooo script</strong><br />This directory runs on Super Arfooo, a free directory script for PHP 8. PayPal and Stripe accepted, customisable themes, 2,215 ready-made categories.</p><p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">Start your directory with Super Arfooo</a></p><p>The <a href="[url of your directory]">[name of directory]</a> team</p>',
        ),
        'correctionSite' => 
        array (
          'title' => '[name of directory]: one change and your site goes live',
          'description' => '<p>Hello,</p><p>Thank you for submitting your site [url site]. Your listing is almost ready, one point needs fixing:</p><p><strong>[reason]</strong></p><p>Edit your listing here (log in if needed): <a href="[edit link]">[edit link]</a><br />As soon as you save it, it goes back to the moderator.</p><p><strong>Keep working on your SEO</strong><br />Also list your site in the Super Webmaster directory. No backlink needed, it really takes 3 minutes: <a href="https://super-webmaster.com/annuaire/">list my site on Super Webmaster</a>.</p><p><strong>Run your own directory with the Super Arfooo script</strong><br />This directory runs on Super Arfooo, a free directory script for PHP 8. PayPal and Stripe accepted, customisable themes, 2,215 ready-made categories.</p><p><a href="https://super-webmaster.com/super-arfooo.php" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;">Start your directory with Super Arfooo</a></p><p>See you soon on <a href="[url of your directory]">[name of directory]</a>.</p>',
        ),
      ),
    );
}
