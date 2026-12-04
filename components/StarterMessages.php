<?php
/**
 * Super Arfooo - messages de départ d'un annuaire (e-mails, accueil, conditions), en français et en anglais
 *
 * Déplacé de install/messages.php en décembre 2026 (1.7.0) : le dossier install/ est supprimé après l'installation,
 * et une langue activée plus tard reçoit ses e-mails de départ d'ici (ContentTranslation::seedMessages).
 * install/messages.php renvoie toujours ce tableau pour l'assistant d'installation.
 *
 * install/seed.php contient la version française (c'est elle que bin/build-install-schema.php relit) ;
 * install/createdb.php applique ensuite le jeu de la langue de l'annuaire. L'administrateur modifie tout
 * cela dans Réglages > E-mails, Description de l'annuaire et Conditions d'utilisation.
 *
 * Chaque entrée : identifiant du message => title (objet de l'e-mail ou titre), description (texte),
 * userText (note affichée à l'administrateur). Une clé absente laisse la valeur de install/seed.php.
 * Variables remplacées à l'envoi (components/Mailer.php) : [name of directory], [directory short name] (nom court, pour
 * les objets), [url of your directory] partout ;
 * [site name], [name of the category], [url site details], [url site], [description of the site] pour un site ;
 * [reason], [edit link], [refund] pour une correction ou un refus ; [speed up link], [speed up hours] dans l'accusé de
 * réception (accélération payante, components/SpeedUp.php ; paragraphe retiré quand elle n'est pas proposée) ;
 * [confirm link] pour une confirmation ; [offer], [submission date], [webmaster email], [ip address] et [moderation link]
 * dans « Nouveau site proposé » (components/AdminEmails.php) ;
 * [message], [sender email] pour un message de visiteur ; [unsubscribe link] dans le pied de la newsletter.
 */
class StarterMessages
{
    /** Messages de départ : langue => identifiant du message => title, description, userText */
    public static function all()
    {
        static $messages = null;
        if ($messages !== null) {
            return $messages;
        }
        // Modèle de conditions d'utilisation, le même que le bouton « Partir du modèle » de l'administration
        require_once __DIR__ . '/TermsTemplate.php';
        // E-mails de décision (site validé, refusé, correction demandée) : textes communs avec la migration 045
        require_once __DIR__ . '/DecisionEmails.php';
        $decisionFr = DecisionEmails::texts('fr');
        $decisionEn = DecisionEmails::texts('en');

        $messages = array(
            'fr' => array(
                'validateSite' => $decisionFr['validateSite'] + array(
                    'userText' => 'Envoyé au webmaster quand son site est validé',
                ),
                'refuseSite' => array(
                    'title' => 'Votre site [site name] n\'a pas été accepté',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Nous avons examiné [site name], proposé dans la catégorie [name of the category]. '
                        . 'En l\'état, il ne répond pas aux critères de l\'annuaire.<br /><br />'
                        . 'Vous pouvez le proposer à nouveau après l\'avoir modifié : <a href="[url of your directory]">[name of directory]</a>.',
                    'userText' => 'Envoyé au webmaster quand son site est refusé',
                ),
                'banSite' => $decisionFr['banSite'] + array(
                    'userText' => 'Envoyé au webmaster quand son site est refusé pour de bon, avec la raison',
                ),
                'submitSite' => array(
                    'title' => 'Nouveau site proposé : [site name]',
                    'description' => 'Un site vient d\'être proposé à l\'annuaire.<br /><br />'
                        . 'Titre : [site name]<br />'
                        . 'Adresse : [url site]<br />'
                        . 'Catégorie : [name of the category]<br />'
                        . 'Description : [description of the site]',
                    'userText' => 'Envoyé à l\'administrateur à chaque site proposé',
                ),
                'directoryDescription' => array(
                    'title' => 'Bienvenue sur cet annuaire',
                    'description' => 'Ce texte d\'accueil est celui de l\'installation. L\'administrateur le remplace dans '
                        . 'Réglages, puis Description de l\'annuaire : quelques paragraphes pour dire à qui l\'annuaire s\'adresse, '
                        . 'quels sites il accepte et comment en proposer un.',
                ),
                'directoryCondition' => array(
                    'description' => TermsTemplate::html('fr'),
                ),
                'webmasterSubmitSite' => array(
                    'title' => 'Nous avons bien reçu votre site [site name]',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Votre site est bien enregistré dans la catégorie [name of the category].<br /><br />'
                        . 'Titre : [site name]<br />'
                        . 'Adresse : [url site]<br />'
                        . 'Description : [description of the site]<br /><br />'
                        . 'Merci de votre inscription sur <a href="[url of your directory]">[name of directory]</a>.',
                    'userText' => 'Envoyé au webmaster quand il propose un site',
                ),
                'newsletterEmailAdd' => array(
                    'title' => 'Confirmez votre abonnement à la newsletter',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Pour recevoir la newsletter de [name of directory], confirmez votre abonnement avec ce lien :<br /><br />'
                        . '<a href="[confirm link]">Confirmer mon abonnement</a><br /><br />'
                        . 'Si vous n\'avez rien demandé, ne tenez pas compte de ce message.<br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Envoyé à la personne qui s\'abonne à la newsletter',
                ),
                'newsletterEmailDel' => array(
                    'title' => 'Confirmez votre désabonnement de la newsletter',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Pour ne plus recevoir la newsletter de [name of directory], confirmez avec ce lien :<br /><br />'
                        . '<a href="[confirm link]">Confirmer mon désabonnement</a><br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Envoyé à la personne qui se désabonne de la newsletter',
                ),
                'siteEmail' => array(
                    'title' => 'Confirmez l\'inscription de votre site',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Pour finir l\'inscription de votre site sur [name of directory], confirmez votre adresse e-mail avec ce lien :<br /><br />'
                        . '<a href="[confirm link]">Confirmer l\'inscription de mon site</a><br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Envoyé au webmaster sans compte, quand la confirmation par e-mail est en service',
                ),
                'userEmail' => array(
                    'title' => 'Confirmez la création de votre compte',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Pour activer votre compte sur [name of directory], confirmez votre adresse e-mail avec ce lien :<br /><br />'
                        . '<a href="[confirm link]">Activer mon compte</a><br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Envoyé au webmaster qui crée un compte, pour confirmer son adresse',
                ),
                'newsletterFooter' => array(
                    'description' => '<br /><br /><a href="[unsubscribe link]">Me désabonner de cette newsletter</a>',
                    'userText' => 'Pied de la newsletter',
                ),
                'newComment' => array(
                    'title' => 'Nouvel avis sur votre annuaire',
                    'description' => 'Un visiteur vient de laisser un avis sur un site de l\'annuaire. Vous le trouverez dans l\'administration.<br /><br />'
                        . '<a href="[url of your directory]">[url of your directory]</a>',
                    'userText' => 'Envoyé à l\'administrateur à chaque nouvel avis',
                ),
                'newSiteProblem' => array(
                    'title' => 'Un problème a été signalé sur une fiche',
                    'description' => 'Un visiteur vient de signaler un problème sur une fiche. '
                        . 'Vous le trouverez dans l\'administration, rubrique Problèmes signalés.<br /><br />'
                        . '<a href="[url of your directory]">[url of your directory]</a>',
                    'userText' => 'Envoyé à l\'administrateur à chaque problème signalé',
                ),
                'webmasterContact' => array(
                    'title' => 'Un visiteur de l\'annuaire vous écrit',
                    'description' => 'Bonjour,<br /><br />'
                        . 'Un visiteur de <a href="[url of your directory]">[name of directory]</a> vous a écrit depuis la fiche de votre site.<br /><br />'
                        . 'Son message :<br />[message]<br /><br />'
                        . 'Son adresse e-mail : <b>[sender email]</b><br /><br />'
                        . 'Pour lui répondre, écrivez-lui à cette adresse.',
                    'userText' => 'Message d\'un visiteur au webmaster d\'une fiche',
                ),
                'correctionSite' => $decisionFr['correctionSite'] + array(
                    'userText' => 'Envoyé au webmaster quand un modérateur demande une correction',
                ),
            ),

            'en' => array(
                'validateSite' => $decisionEn['validateSite'] + array(
                    'userText' => 'Sent to the webmaster when the site is approved',
                ),
                'refuseSite' => array(
                    'title' => 'Your site [site name] was not accepted',
                    'description' => 'Hello,<br /><br />'
                        . 'We reviewed [site name], submitted in the category [name of the category]. '
                        . 'As it stands, it does not meet the directory\'s criteria.<br /><br />'
                        . 'You can submit it again once you have changed it: <a href="[url of your directory]">[name of directory]</a>.',
                    'userText' => 'Sent to the webmaster when the site is rejected',
                ),
                'banSite' => $decisionEn['banSite'] + array(
                    'userText' => 'Sent to the webmaster when the site is refused for good, with the reason',
                ),
                'submitSite' => array(
                    'title' => 'New site submitted: [site name]',
                    'description' => 'A site has just been submitted to the directory.<br /><br />'
                        . 'Title: [site name]<br />'
                        . 'Address: [url site]<br />'
                        . 'Category: [name of the category]<br />'
                        . 'Description: [description of the site]',
                    'userText' => 'Sent to the administrator for each submitted site',
                ),
                'directoryDescription' => array(
                    'title' => 'Welcome to this directory',
                    'description' => 'This welcome text is the one from installation. The administrator replaces it in '
                        . 'Settings, then Directory description: a few paragraphs to say who the directory is for, '
                        . 'which sites it accepts and how to submit one.',
                ),
                'directoryCondition' => array(
                    'description' => TermsTemplate::html('en'),
                ),
                'webmasterSubmitSite' => array(
                    'title' => 'We have received your site [site name]',
                    'description' => 'Hello,<br /><br />'
                        . 'Your site has been received in the category [name of the category].<br /><br />'
                        . 'Title: [site name]<br />'
                        . 'Address: [url site]<br />'
                        . 'Description: [description of the site]<br /><br />'
                        . 'Thank you for submitting your site to <a href="[url of your directory]">[name of directory]</a>.',
                    'userText' => 'Sent to the webmaster who submits a site',
                ),
                'newsletterEmailAdd' => array(
                    'title' => 'Confirm your newsletter subscription',
                    'description' => 'Hello,<br /><br />'
                        . 'To receive the [name of directory] newsletter, confirm your subscription with this link:<br /><br />'
                        . '<a href="[confirm link]">Confirm my subscription</a><br /><br />'
                        . 'If you did not ask for anything, simply ignore this message.<br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Sent to the person who subscribes to the newsletter',
                ),
                'newsletterEmailDel' => array(
                    'title' => 'Confirm your newsletter unsubscription',
                    'description' => 'Hello,<br /><br />'
                        . 'To stop receiving the [name of directory] newsletter, confirm with this link:<br /><br />'
                        . '<a href="[confirm link]">Confirm my unsubscription</a><br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Sent to the person who unsubscribes from the newsletter',
                ),
                'siteEmail' => array(
                    'title' => 'Confirm your site submission',
                    'description' => 'Hello,<br /><br />'
                        . 'To finish submitting your site to [name of directory], confirm your email address with this link:<br /><br />'
                        . '<a href="[confirm link]">Confirm my site submission</a><br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Sent to a webmaster without an account, when email confirmation is on',
                ),
                'userEmail' => array(
                    'title' => 'Confirm your new account',
                    'description' => 'Hello,<br /><br />'
                        . 'To activate your account on [name of directory], confirm your email address with this link:<br /><br />'
                        . '<a href="[confirm link]">Activate my account</a><br /><br />'
                        . '<a href="[url of your directory]">[name of directory]</a>',
                    'userText' => 'Sent to the webmaster who creates an account, to confirm the address',
                ),
                'newsletterFooter' => array(
                    'description' => '<br /><br /><a href="[unsubscribe link]">Unsubscribe from this newsletter</a>',
                    'userText' => 'Newsletter footer',
                ),
                'newComment' => array(
                    'title' => 'New review in your directory',
                    'description' => 'A visitor has just left a review of a site in the directory. You will find it in the administration.<br /><br />'
                        . '<a href="[url of your directory]">[url of your directory]</a>',
                    'userText' => 'Sent to the administrator for each new review',
                ),
                'newSiteProblem' => array(
                    'title' => 'A problem was reported on a listing',
                    'description' => 'A visitor has just reported a problem on a listing. '
                        . 'You will find it in the administration, under Reported problems.<br /><br />'
                        . '<a href="[url of your directory]">[url of your directory]</a>',
                    'userText' => 'Sent to the administrator for each reported problem',
                ),
                'webmasterContact' => array(
                    'title' => 'A visitor of the directory is writing to you',
                    'description' => 'Hello,<br /><br />'
                        . 'A visitor of <a href="[url of your directory]">[name of directory]</a> wrote to you from your site\'s listing.<br /><br />'
                        . 'The message:<br />[message]<br /><br />'
                        . 'The visitor\'s email address: <b>[sender email]</b><br /><br />'
                        . 'To reply, write to that address.',
                    'userText' => 'Message from a visitor to the webmaster of a listing',
                ),
                'correctionSite' => $decisionEn['correctionSite'] + array(
                    'userText' => 'Sent to the webmaster when a moderator asks for a correction',
                ),
            ),
        );

        // E-mails aux webmasters et aux visiteurs (objets courts, titre, bouton, encarts) : textes communs avec la migration 046,
        // qui remplacent ceux ci-dessus ; la note pour l'administrateur (userText) reste celle d'ici
        require_once __DIR__ . '/WebmasterEmails.php';
        foreach (array('fr', 'en') as $lang) {
            foreach (WebmasterEmails::texts($lang) as $messageId => $fields) {
                $messages[$lang][$messageId] = $fields + (isset($messages[$lang][$messageId]) ? $messages[$lang][$messageId] : array());
            }
        }
        // E-mail « Nouveau site proposé » à l'administrateur (informations utiles, sans la description) : texte commun avec la
        // migration 047
        require_once __DIR__ . '/AdminEmails.php';
        foreach (array('fr', 'en') as $lang) {
            foreach (AdminEmails::texts($lang) as $messageId => $fields) {
                $messages[$lang][$messageId] = $fields + (isset($messages[$lang][$messageId]) ? $messages[$lang][$messageId] : array());
            }
        }
        return $messages;
    }
}
