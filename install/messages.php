<?php
/**
 * Super Arfooo - messages de départ d'un annuaire neuf, dans la langue choisie à l'installation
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
// Textes rangés dans components/StarterMessages.php depuis la 1.7.0 (repris quand une langue est activée)
require_once dirname(__DIR__) . '/components/StarterMessages.php';
return StarterMessages::all();
