<?php
/**
 * Super Arfooo - textes de la modération, en français (Super Webmaster, licence Creative Commons BY 4.0).
 * Ce fichier garde des libellés d'Arfooo 2.0.3 : sa mention d'origine suit, telle quelle.
 *
 * Arfooo
 * 
 * @package    Arfooo
 * @copyright  Copyright (c) Arfooo Annuaire (fr) and Arfooo Directory (en)
 *             by Guillaume Hocine (c) 2007 - 2010
 *             http://www.arfooo.com/ (fr) and http://www.arfooo.net/ (en)
 * @author     Guillaume Hocine & Adrian Galewski
 * @license    http://creativecommons.org/licenses/by/2.0/fr/ Creative Commons
 */

/* !! set this value to the current language name, when creating new languages !! */
$languageName = 'Français';

/*  English language dictionary
	To create another language, 
	please, copy this file and replace 
	expressions with the same ones in the 
	new language.
	
	The file should be posted in /languages 
	folder. Its name sould be LanguageName.php,
	where LanguageName is the language, shown 
	in the CMS as an language option.
*/

$language = array();


/* Moderation Texts */

// all
// Deux-points entre un libellé et sa valeur (espace avant en français, pas en anglais)
$language['punct_colon'] = ' : ';
$language['Management'] = 'Actions';
$language['button_save'] = 'Enregistrer';
$language['button_delete'] = 'Supprimer';
$language['link_edit'] = 'Modifier';
$language['link_delete'] = 'Supprimer';
$language['On'] = 'Oui';
$language['Off'] = 'Non';
$language['Yes'] = 'Oui';
$language['No'] = 'Non';
$language['The site was successfully submitted.'] = 'Le site a été enregistré.';
$language['Root'] = 'Racine';
$language['Do you really want to delete it?'] = 'Confirmez-vous la suppression ?';


//// --> template/templateName/includes/
// footer.tpl & footerLogin.tpl
$language['includesFooter_powered'] = 'Propulsé par';
$language['includesFooter_by'] = 'de Pierre Billard';
$language['includesFooter_free'] = 'gratuit et open source, sous licence';
$language['includesFooter_license_url'] = 'https://creativecommons.org/licenses/by/4.0/deed.fr';
$language['includesFooter_forum'] = 'Forum des annuairistes';
$language['adminBrand_by'] = 'par';
$language['adminBrand_view_site'] = 'Voir l\'annuaire';
$language['adminBrand_area'] = 'Modération';
$language['sites in wait'] = 'site(s) en attente';
$language['includesFooter_generatedIn'] = 'Page générée en';
$language['includesFooter_queries'] = 'Requêtes SQL';

// header.tpl
$language['includesHeader_language'] = 'fr';

// pageNavigation.tpl
$language['includesPageNavigation_pages'] = 'Pages';


//// --> template/templateName/main/
// changePassword.tpl
$language['moderation404_html_title'] = 'Élément introuvable';
$language['moderation404_h1'] = 'Cet élément n\'existe pas ou plus';
$language['moderation404_desc'] = 'La fiche ou la page demandée a peut-être été supprimée ou déjà traitée, ou le lien est ancien.';
$language['moderation404_back'] = 'Retour à la modération';
$language['mainChangePassword_html_title'] = 'Changer de mot de passe';
$language['mainChangePassword_meta_description'] = 'Choisissez un nouveau mot de passe pour votre compte de modérateur.';
$language['mainChangePassword_arbo'] = 'Mot de passe';
$language['mainChangePassword_h1'] = 'Changer de mot de passe';
$language['mainChangePassword_new_pass'] = 'Nouveau mot de passe';
$language['mainChangePassword_repeat_new_pass'] = 'Nouveau mot de passe, une seconde fois';
$language['mainChangePassword_current_pass'] = 'Mot de passe actuel';
$language['mainChangePassword_saved'] = 'Votre mot de passe est changé.';
$language['mainChangePassword_wrong'] = 'Le mot de passe actuel ne correspond pas. Rien n\'a été changé.';
$language['mainChangePassword_mismatch'] = 'Les deux saisies du nouveau mot de passe sont différentes. Rien n\'a été changé.';
$language['mainChangePassword_empty'] = 'Indiquez un nouveau mot de passe.';

// logIn.tpl
$language['mainLogIn_html_title'] = 'Connexion à la modération';
$language['mainLogIn_login'] = 'Adresse e-mail';
$language['mainLogIn_pass'] = 'Mot de passe';
$language['mainLogIn_button_login'] = 'Se connecter';
$language['mainLogIn_forgot_pass'] = 'Mot de passe oublié ?';
$language['mainLogIn_error'] = 'Adresse e-mail ou mot de passe incorrect.';

// site/edit.tpl : boutons des images
$language['siteEdit_add_an_image'] = 'Ajouter une image';
$language['siteEdit_upload_another_thumbs'] = 'Envoyer une autre image';

// extraField/itemForm.tpl
$language['extraFieldItemForm_select_option'] = 'Sélectionner une option';
$language['extraFieldItemForm_url'] = 'URL';
$language['extraFieldItemForm_anchor_text'] = 'Ancre texte';
$language['extraFieldItemForm_file'] = 'Fichier';
$language['extraFieldItemForm_file_title'] = 'Nom du fichier';

// lostPassword.tpl
$language['lostPassword_html_title'] = 'Mot de passe oublié';
$language['lostPassword_desc'] = 'Saisissez l\'adresse e-mail de votre compte : nous y enverrons un lien pour choisir un nouveau mot de passe.';
$language['lostPassword_email'] = 'Adresse e-mail';
$language['lostPassword_button'] = 'Recevoir le lien';
$language['lostPassword_sent'] = 'Si cette adresse est celle d\'un compte, un e-mail vient de partir. Il contient un lien valable une heure pour choisir un nouveau mot de passe.';
$language['lostPassword_failed'] = 'L\'e-mail n\'a pas pu partir : l\'annuaire n\'arrive pas à expédier ses messages. Votre mot de passe n\'a pas changé.';
$language['Choose a new password'] = 'Choisissez un nouveau mot de passe';
$language['A new password was requested for your account. Open this link to choose it:'] = 'Un nouveau mot de passe a été demandé pour votre compte. Ouvrez ce lien pour le choisir :';
$language['This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.'] = 'Ce lien sert une seule fois, pendant une heure. Si la demande ne vient pas de vous, ignorez cet e-mail : votre mot de passe ne change pas.';


//// --> template/templateName/memu/
// /menuheader/menuheader.tpl
$language['menuMenuHeader_directory'] = 'Annuaire';
$language['menuMenuHeader_users'] = 'Utilisateurs';

// /menuleft/menuleftIndex.tpl
$language['menuLeftIndex_site_cat'] = 'Sites et catégories';
$language['menuLeftIndex_pending'] = 'Sites en attente';
$language['Waiting sites'] = 'Sites en attente';

// /menuleft/menuleftUsers.tpl
$language['menuLeftUsers_users'] = 'Utilisateurs';
$language['menuLeftUsers_change_pass'] = 'Changer de mot de passe';

// /menuleft/login.tpl
$language['menuLeftLogIn_login'] = 'Connecté sous le compte';
$language['menuLeftLogIn_logout'] = 'Se déconnecter';


//// --> template/templateName/site/
// edit.tpl
$language['siteEdit_html_title'] = 'Modifier la fiche';
$language['siteEdit_h1'] = 'Modifier la fiche';
$language['siteEdit_cat'] = 'Catégories';
$language['siteEdit_images'] = 'Photos';
$language['siteEdit_add_images'] = 'Ajouter des photos';
$language['siteEdit_general_information'] = 'Présentation du site';
$language['siteEdit_language_site'] = 'Langue du site';
$language['siteEdit_select_language_site'] = 'Choisissez la langue du site';
$language['siteEdit_webmaster_email'] = 'Adresse e-mail du webmaster';
$language['siteEdit_webmaster_contact'] = 'Écrire au webmaster';
$language['siteEdit_webmaster_name'] = 'Nom du webmaster';
$language['siteEdit_website_title'] = 'Titre du site';
$language['siteEdit_website_url'] = 'Adresse du site';
$language['siteEdit_button_metas'] = 'Remplir depuis le site';
$language['siteEdit_display_website'] = 'Voir le site';
$language['siteEdit_rss_feed_title'] = 'Titre du flux RSS';
$language['siteEdit_rss_feed_url'] = 'Adresse du flux RSS';
$language['siteEdit_display_rss_feed'] = 'Voir le flux RSS';
$language['siteEdit_backlink_url'] = 'Adresse de la page qui porte le lien retour';
$language['siteEdit_website_desc'] = 'Description';
$language['siteEdit_additional_fields'] = 'Champs supplémentaires';
$language['siteEdit_select_keywords'] = 'Choisissez les mots-clés';
$language['siteEdit_select_keyword'] = 'Choisissez un mot-clé';
$language['siteEdit_keyword'] = 'Mot-clé';
$language['siteEdit_company_info'] = 'Informations sur la société (adresse, téléphone, horaires)';
$language['siteEdit_adress'] = 'Adresse';
$language['siteEdit_display_google_maps'] = 'Voir sur le plan';
$language['siteEdit_postal_code'] = 'Code postal';
$language['siteEdit_city'] = 'Ville';
$language['siteEdit_country'] = 'Pays';
$language['siteEdit_phone'] = 'Téléphone';
$language['siteEdit_fax'] = 'Fax';
$language['siteEdit_other_settings'] = 'Chiffres et réglages de la fiche';
$language['siteEdit_guest_posts'] = 'Ouvert aux articles invités';
$language['siteEdit_for_sale'] = 'Site bientôt à vendre';
$language['siteEdit_search_partner'] = 'Ouvert aux partenariats';
$language['siteEdit_hits_numbers'] = 'Nombre de clics';
$language['siteEdit_rating_number'] = 'Nombre de notes';
$language['siteEdit_rating_average'] = 'Moyenne des notes';
$language['siteEdit_visitors_sent'] = 'Visiteurs que ce site nous a envoyés';
$language['siteEdit_website_problem'] = 'Le site a un problème';
$language['siteEdit_websiste_status'] = 'Statut';
$language['siteEdit_websiste_approved'] = 'Validé';
$language['siteEdit_websiste_pending'] = 'En attente';
$language['siteEdit_websiste_banned'] = 'Banni';
$language['siteEdit_website_priority'] = 'Priorité';
$language['siteEdit_website_payment_detail'] = 'Détails';
$language['siteEdit_payment_free'] = 'Gratuit';
$language['siteEdit_payment_premium'] = 'Offre payante';
$language['siteEdit_payment_status'] = 'Statut du paiement';
$language['siteEdit_payment_status_pending'] = 'En attente';
$language['siteEdit_payment_status_denied'] = 'Refusé';
$language['siteEdit_payment_status_paid'] = 'Payé';
$language['siteEdit_webmaster_IP'] = 'Adresse IP';
$language['siteEdit_thumbs'] = 'Vignette';
$language['siteEdit_update_thumbs'] = 'Refaire la capture du site';
$language['siteEdit_delete_thumbs'] = 'Supprimer la capture et afficher l\'image ascreen.jpg du site';
$language['siteEdit_delete_ascreen'] = 'Supprimer l\'image ascreen.jpg et afficher la capture';
$language['siteEdit_checking_website'] = 'Contrôle du site en cours...';
$language['siteEdit_delete_image'] = 'Supprimer cette photo ?';
$language['siteEdit_website_comments'] = 'Avis sur ce site';
$language['siteEdit_th_comments'] = 'Avis';
$language['siteEdit_th_users'] = 'Utilisateurs';
$language['siteEdit_th_date'] = 'Date';
$language['siteEdit_th_ip'] = 'Adresse IP';
$language['siteEdit_th_validated'] = 'Validé';
$language['siteEdit_ad_website_detail'] = 'Publicité sur la fiche du site';

// waiting.tpl
$language['siteWaiting_html_title'] = 'Sites en attente';
$language['siteWaiting_h1'] = 'Sites en attente';
$language['siteWaiting_edit_website'] = 'Modifier la fiche';
$language['siteWaiting_description'] = 'Description';
$language['siteWaiting_rss_feed'] = 'Flux RSS';
$language['siteWaiting_keywords'] = 'Mots-clés';
$language['siteWaiting_cat'] = 'Catégorie';
$language['siteWaiting_suggest_cat'] = 'Catégories proposées par le webmaster';
$language['siteWaiting_suggest_key'] = 'Mots-clés proposés par le webmaster';
$language['siteWaiting_backlink'] = 'Lien retour';
$language['siteWaiting_payment_detail'] = 'Détails';
$language['siteWaiting_payment_free'] = 'Gratuit';
$language['siteWaiting_payment_premium'] = 'Offre payante';
$language['siteWaiting_payment_status'] = 'Statut du paiement';
$language['siteWaiting_payment_pending'] = 'En attente';
$language['siteWaiting_payment_denied'] = 'Refusé';
$language['siteWaiting_payment_paid'] = 'Payé';
$language['siteWaiting_email_confirmed'] = 'Adresse e-mail confirmée';
$language['siteWaiting_select_email'] = 'Message à envoyer au webmaster';
$language['siteWaiting_email_default'] = 'Message par défaut';
$language['siteWaiting_email_custo'] = 'Message personnalisé';
$language['siteWaiting_predefined_email'] = 'Message type';
$language['siteWaiting_select_customized_email'] = 'Choisissez un message type, si besoin';
$language['siteWaiting_subject'] = 'Objet';
$language['siteWaiting_message'] = 'Message';
$language['siteWaiting_validate'] = 'Valider';
$language['siteWaiting_button_check'] = 'Tout cocher';
$language['siteWaiting_button_ok'] = 'OK';

/* Moderation Texts END */
	
/*foreach ($language as $key => $val)
{
	$language[$key] = str_replace("'", "`",$val);
} */


// Liens profonds (deep links)
$language['quality_alert_title'] = 'À vérifier avant validation';
$language['quality_note_copy_homepage'] = '%d %% de la description se retrouve mot pour mot sur le site soumis (page d\'accueil ou page indiquée).';
$language['quality_note_copy_site'] = '%d %% de la description se retrouve dans la fiche n°%d de l\'annuaire.';
$language['quality_note_placeholder'] = 'Le texte contient un modèle non rempli, par exemple [Nom de l\'entreprise].';
$language['quality_note_assistant'] = 'Le texte contient une phrase d\'assistant IA copiée telle quelle.';
$language['quality_note_markdown'] = 'Le texte contient des restes de mise en forme Markdown (**, #, tirets de liste).';
$language['quality_note_emoji'] = 'Le texte contient des emoji.';
$language['quality_note_cliches'] = 'Le texte accumule les formules creuses (%d trouvées).';
$language['quality_note_no_facts'] = 'Le texte ne contient aucun chiffre : ni année, ni prix, ni quantité.';
$language['quality_note_repetitive'] = 'Le vocabulaire est très répétitif.';
$language['quality_note_country_tld'] = 'Adresse en .%s : extension d\'un pays que l\'annuaire n\'accepte pas.';
$language['quality_note_country_phone'] = 'Téléphone en %s : indicatif d\'un pays que l\'annuaire n\'accepte pas.';
$language['quality_note_country_name'] = '« %s » figure dans le titre ou la description : pays que l\'annuaire n\'accepte pas.';
$language['siteEdit_siret'] = 'SIRET';
$language['siteEdit_area_served'] = 'Zone d\'intervention';
$language['siteEdit_no_public_address'] = 'Adresse ouverte au public';
$language['siteEdit_no_public_address_label'] = 'Pas d\'adresse ouverte au public (activité en ligne ou chez les clients) : la rubrique GEO ne compte pas dans la note';
$language['siteEdit_price_range'] = 'Tarifs indicatifs';
$language['siret_error_format'] = 'Ce SIRET n\'est pas valide : il doit compter 14 chiffres.';
$language['siteEdit_seo_title'] = 'Titre pour les moteurs de recherche';
$language['siteEdit_seo_title_help'] = 'Il remplace le titre de la fiche dans l\'onglet du navigateur et dans les résultats de Google. Laissez vide pour garder le titre de la fiche. 60 caractères suffisent.';
$language['siteEdit_company_name'] = 'Nom de l\'entreprise';
$language['siteEdit_short_desc'] = 'Présentation courte (chapeau)';
$language['Description of site must have minimum'] = 'La description du site doit faire au moins';
$language['Description of site must have maximum'] = 'La description du site doit faire au plus';
$language['characters length.'] = 'caractères.';
$language['deepLink_error_url_missing'] = 'Vous avez écrit le texte d\'un lien profond sans son adresse.';
$language['deepLink_error_invalid_url'] = 'Adresse de lien profond invalide :';
$language['deepLink_error_other_domain'] = 'Un lien profond doit pointer vers une page de votre propre site (même nom de domaine que l\'adresse du site).';
$language['link_error_not_web'] = 'Un des liens de la fiche n\'est pas une adresse web complète : lien retour, flux RSS, réseaux sociaux, pages d\'avis, mentions légales ou confidentialité. Chaque lien doit commencer par http:// ou https://.';
$language['login_locked'] = 'Trop de tentatives de connexion. Nouvel essai possible dans';
$language['login_locked_minutes'] = 'min.';
$language['deepLink_error_homepage'] = 'Un lien profond doit pointer vers une page intérieure de votre site, pas vers sa page d\'accueil.';
$language['deepLink_error_anchor_missing'] = 'Indiquez le texte de chaque lien profond.';
$language['deepLink_error_anchor_too_long'] = 'Le texte d\'un lien profond doit faire au plus';
$language['deepLink_error_too_many'] = 'Votre description permet %1$d lien(s) profond(s), vous en avez rempli %2$d. Allongez la description ou retirez un lien.';
$language['deepLink_section_title'] = 'Liens vers vos pages intérieures';
$language['deepLink_section_help'] = 'Une description de 1 300 caractères débloque 1 lien vers une page intérieure de votre site, 1 600 caractères en débloquent 2, et 2 000 caractères ou plus en débloquent 3.';
$language['deepLink_url_label'] = 'Adresse de la page';
$language['deepLink_anchor_label'] = 'Texte du lien';
$language['deepLink_url_placeholder'] = 'https://www.example.com/une-page';
$language['deepLink_anchor_placeholder'] = 'Ex : nos tarifs de livraison';
$language['deepLink_locked'] = 'Encore %d caractères de description pour débloquer ce lien.';
$language['deepLink_unlocked'] = 'Lien débloqué.';
$language['siteDetails_deep_links_label'] = 'Pages à découvrir';

// Délai des offres payantes
$language['siteWaiting_deadline'] = 'À valider avant';

// Corrections et refus définitif
$language['siteWaiting_correction'] = 'Demander une correction';
$language['siteWaiting_refuse_final'] = 'Refus définitif';
$language['siteWaiting_reason'] = 'Raison envoyée au webmaster (obligatoire pour une correction ou un refus définitif)';
$language['siteWaiting_reason_placeholder'] = 'Exemple : la description reprend le texte de votre page d\'accueil, réécrivez-la avec vos propres mots.';
$language['siteWaiting_missing_reason'] = 'Fiches non traitées : écrivez la raison avant de demander une correction ou de refuser.';
$language['siteWaiting_corrections_pending'] = 'Fiches en attente de la correction du webmaster';
$language['siteWaiting_auto_at'] = 'Validation automatique prévue le';
$language['siteWaiting_auto_blocked'] = 'Validation automatique bloquée :';
$language['siteWaiting_badge_blocked'] = 'Vérification bloquée par l\'hébergeur du site.';
$language['siteWaiting_badge_blocked_help'] = 'Le site refuse le robot de l\'annuaire : son accueil n\'a pas pu être lu pour y chercher le badge. Ouvrez-le ; si le badge y est, confirmez-le ci-dessous, la fiche passe alors devant les fiches gratuites et sa validation automatique arrive plus tôt.';
$language['siteWaiting_badge_confirm'] = 'J\'ai vérifié le badge';
$language['siteWaiting_select'] = 'Cocher cette fiche';
$language['siteWaiting_received'] = 'reçue le';
$language['siteWaiting_offer'] = 'Offre';
$language['siteWaiting_open_site'] = 'Voir le site';
$language['siteWaiting_read_more'] = 'Lire toute la description';
$language['siteWaiting_read_less'] = 'Réduire la description';
$language['siteWaiting_reason_toggle'] = 'Raison et e-mail au webmaster';
$language['siteWaiting_need_reason'] = 'Écrivez d\'abord la raison : le webmaster la reçoit avec la demande de correction ou le refus.';
$language['siteWaiting_selected'] = 'cochée(s)';
$language['siteWaiting_bulk'] = 'Pour les fiches cochées :';
$language['siteWaiting_bulk_apply'] = 'Appliquer';
$language['siteWaiting_empty'] = 'Aucune fiche en attente. Les nouvelles inscriptions s\'afficheront ici.';

if ($languageName == 'English')
{
	foreach ($language as $key => $val)
	{
		if ($val == '')       
			$language[$key] = $key;
	}
}
?>