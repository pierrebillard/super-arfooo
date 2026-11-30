<?php
/**
 * Super Arfooo - modèle de mentions légales (novembre 2026)
 *
 * Proposé sur la page Réglages > Mentions légales (bouton « Partir du modèle »). Les crochets sont à remplacer
 * par l'annuairiste ; l'adresse de l'annuaire est déjà remplie. Les rubriques suivent ce que demande la loi
 * française pour un site édité par une entreprise (éditeur, directeur de la publication, hébergeur).
 * Ce n'est pas un avis juridique.
 */
class LegalNoticeTemplate
{
    public static function html($lang = 'fr', $siteName = '')
    {
        $parts = $lang === 'en' ? self::EN : self::FR;
        $siteName = trim((string) $siteName);
        if ($siteName === '') {
            $siteName = $lang === 'en' ? '[Directory name]' : '[Nom de l\'annuaire]';
        }
        $html = '';
        foreach ($parts as $title => $paragraphs) {
            if ($title !== '') {
                $html .= '<h2>' . $title . '</h2>';
            }
            foreach ($paragraphs as $p) {
                $html .= '<p>' . str_replace('{site}', htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'), $p) . '</p>';
            }
        }
        return $html;
    }

    /**
     * Nom affiché de l'annuaire : son adresse sans « https:// » ni « www. ». Pas son titre, souvent une longue
     * phrase pour les moteurs ; sur une installation locale, le passage reste entre crochets.
     */
    public static function siteName()
    {
        $host = (string) parse_url((string) Config::get('siteRootUrl'), PHP_URL_HOST);
        $host = preg_replace('/^www\./i', '', $host);
        if ($host === '' || $host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
            return '';
        }
        return $host;
    }

    const FR = array(
        'Éditeur du site' => array(
            '{site} est édité par [nom de la société ou de la personne], [forme juridique et capital, par exemple : SAS au capital de 1 000 €], immatriculée au RCS de [ville].',
            'SIRET : [numéro]<br />Numéro de TVA intracommunautaire : [numéro, si vous en avez un]<br />Siège social : [adresse postale]<br />E-mail : [adresse de contact]',
        ),
        'Directeur de la publication' => array(
            '[Prénom Nom], [fonction, par exemple : gérant ou président].',
        ),
        'Hébergeur' => array(
            '[Nom de l\'hébergeur]<br />[Adresse de l\'hébergeur]<br />Téléphone : [numéro de l\'hébergeur]',
        ),
        'Logiciel' => array(
            'L\'annuaire fonctionne avec Super Arfooo, le script d\'annuaire de Pierre Billard (Super Webmaster), distribué sous licence Creative Commons CC BY 4.0. Super Arfooo reprend Arfooo, de Guillaume Hocine et Adrian Galewski, distribué sous licence Creative Commons BY 2.0 France.',
        ),
        'Contenus et liens' => array(
            'Chaque fiche est rédigée par le webmaster qui inscrit son site, sous sa responsabilité, puis relue avant sa publication.',
            'Les sites présentés restent sous la responsabilité de leurs éditeurs : l\'annuaire ne contrôle pas leur contenu après la publication. Pour signaler un contenu ou demander le retrait d\'une fiche, utilisez la page de contact.',
        ),
        'Données personnelles' => array(
            'Les données gardées par l\'annuaire et vos droits sont décrits dans les conditions d\'utilisation.',
        ),
        '' => array(
            '<em>Mis à jour le [date].</em>',
        ),
    );

    const EN = array(
        'Publisher' => array(
            '{site} is published by [company or person name], [legal form and share capital], registered in [city].',
            'Company number: [number]<br />VAT number: [number, if you have one]<br />Registered office: [postal address]<br />E-mail: [contact address]',
        ),
        'Publication director' => array(
            '[First name Last name], [position].',
        ),
        'Hosting' => array(
            '[Hosting company]<br />[Hosting company address]<br />Phone: [hosting company phone number]',
        ),
        'Software' => array(
            'The directory runs on Super Arfooo, the directory script by Pierre Billard (Super Webmaster), released under the Creative Commons CC BY 4.0 licence. Super Arfooo is based on Arfooo, by Guillaume Hocine and Adrian Galewski, released under the Creative Commons BY 2.0 France licence.',
        ),
        'Listings and links' => array(
            'Each listing is written by the webmaster who submits the site, under their own responsibility, then reviewed before it is published.',
            'The sites listed remain the responsibility of their publishers: the directory does not check their content after publication. To report content or ask for a listing to be removed, use the contact page.',
        ),
        'Personal data' => array(
            'The data kept by the directory and your rights are described in the terms of use.',
        ),
        '' => array(
            '<em>Last updated on [date].</em>',
        ),
    );
}
