<?php
/**
 * Super Arfooo - modèle de conditions d'utilisation (novembre 2026)
 *
 * Proposé à l'installation et sur la page Réglages > Conditions d'utilisation (bouton « Partir du modèle »).
 * Il décrit ce que fait réellement le script ; l'annuairiste le relit et le complète (thèmes refusés, outils de
 * statistiques ou de publicité ajoutés). Ce n'est pas un avis juridique.
 * [refund policy] est remplacé à l'affichage par la règle de remboursement réglée dans Offres et validation
 * (models/CustomMessageModel.php). Le paragraphe sur Cloudflare Turnstile s'ajoute de lui-même quand il est en service.
 */
class TermsTemplate
{
    public static function html($lang = 'fr')
    {
        $parts = $lang === 'en' ? self::EN : self::FR;
        $html = '';
        foreach ($parts as $title => $paragraphs) {
            $html .= '<p><strong>' . $title . '</strong></p>';
            foreach ($paragraphs as $p) {
                $html .= '<p>' . $p . '</p>';
            }
        }
        return $html;
    }

    const FR = array(
        'Ce que fait cet annuaire' => array(
            'Cet annuaire présente des sites internet, classés par catégorie et, pour certains, par lieu : chaque site a sa fiche, avec une présentation, une adresse, parfois des coordonnées et quelques liens vers ses pages. Ces conditions s\'appliquent à toute personne qui consulte l\'annuaire ou qui y propose un site.',
        ),
        'Proposer un site' => array(
            'Vous pouvez proposer un site dont vous êtes le responsable, ou que vous êtes autorisé à présenter. Les informations doivent être exactes et le texte écrit pour cet annuaire, pas recopié d\'ailleurs. Une fiche n\'est publiée qu\'après un contrôle. L\'équipe de l\'annuaire peut la refuser, la corriger ou vous demander une correction.',
            'Ne sont pas acceptés les sites illégaux, trompeurs ou dangereux pour les visiteurs, ni ceux qui ne répondent pas. La liste des thèmes acceptés peut être précisée sur la page d\'inscription.',
        ),
        'Votre fiche dans la durée' => array(
            'Vous modifiez votre fiche depuis votre espace webmaster, aussi souvent que vous le voulez. Pour la faire retirer, écrivez à l\'annuaire depuis la page de contact. L\'annuaire peut retirer une fiche dont le site ne répond plus, ou dont le contenu ne correspond plus à la fiche.',
        ),
        'Offres payantes et publicité' => array(
            'Une offre payante fait relire votre fiche plus vite ou lui donne une meilleure place. Elle n\'achète jamais un lien : les liens d\'une fiche sont les mêmes pour toutes les offres. Un emplacement publicitaire acheté est signalé comme tel, et son lien ne transmet pas de popularité aux moteurs de recherche.',
            '[refund policy]',
        ),
        'Vos données personnelles' => array(
            'L\'annuaire garde ce que vous lui donnez : l\'adresse e-mail et le mot de passe de votre compte, le contenu de vos fiches et vos messages. Il garde aussi l\'adresse IP d\'un envoi de formulaire, pour se protéger des abus. Ces données servent à faire fonctionner l\'annuaire et à vous écrire à propos de vos fiches. Elles ne sont ni vendues ni louées.',
            'Vous pouvez demander à les consulter, à les corriger ou à les effacer en écrivant depuis la page de contact. Vous pouvez aussi adresser une réclamation à la CNIL.',
        ),
        'Cookies' => array(
            'L\'annuaire pose un cookie de session, nécessaire pour rester connecté à votre compte. Votre préférence d\'affichage, clair ou sombre, est gardée dans votre navigateur. Aucun cookie publicitaire n\'est posé par l\'annuaire lui-même.',
        ),
        'Liens vers d\'autres sites' => array(
            'Les sites présentés restent sous la responsabilité de leurs éditeurs. L\'annuaire ne contrôle pas leur contenu après la publication de la fiche. Signalez-nous un site qui pose problème depuis le lien prévu sur chaque fiche.',
        ),
        'Changements' => array(
            'Ces conditions peuvent évoluer. La version en ligne sur cette page est celle qui s\'applique.',
        ),
    );

    const EN = array(
        'What this directory does' => array(
            'This directory lists websites, sorted by category and, for some, by place: each site has its listing, with a description, an address, sometimes contact details and a few links to its pages. These terms apply to anyone who visits the directory or submits a site to it.',
        ),
        'Submitting a site' => array(
            'You may submit a site you are responsible for, or that you are allowed to present. The information must be accurate and the text written for this directory, not copied from elsewhere. A listing is published only after a check. The directory team may refuse it, edit it or ask you for a correction.',
            'Illegal, misleading or harmful sites are not accepted, nor sites that do not respond. The list of accepted topics may be given on the submission page.',
        ),
        'Your listing over time' => array(
            'You edit your listing from your webmaster area, as often as you like. To have it removed, write to the directory from the contact page. The directory may remove a listing whose site no longer responds, or whose content no longer matches the listing.',
        ),
        'Paid offers and advertising' => array(
            'A paid offer gets your listing reviewed faster or gives it a better position. It never buys a link: a listing\'s links are the same on every offer. A purchased ad slot is marked as such, and its link passes no ranking value to search engines.',
            '[refund policy]',
        ),
        'Your personal data' => array(
            'The directory keeps what you give it: your account email address and password, the content of your listings and your messages. It also keeps the IP address of a form submission, to protect itself from abuse. This data is used to run the directory and to write to you about your listings. It is neither sold nor rented.',
            'You may ask to see, correct or delete it by writing from the contact page. You may also file a complaint with your data protection authority.',
        ),
        'Cookies' => array(
            'The directory sets a session cookie, needed to stay signed in to your account. Your display preference, light or dark, is kept in your browser. The directory itself sets no advertising cookie.',
        ),
        'Links to other sites' => array(
            'The listed sites remain the responsibility of their publishers. The directory does not check their content after a listing is published. Report a problem site to us with the link on each listing.',
        ),
        'Changes' => array(
            'These terms may change. The version online on this page is the one that applies.',
        ),
    );
}
