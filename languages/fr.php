<?php
/**
 * Super Arfooo - textes des pages publiques, en français (Super Webmaster, licence Creative Commons BY 4.0).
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


/* Front Sites Texts */


// all
// Deux-points entre un libellé et sa valeur (espace avant en français, pas en anglais)
$language['punct_colon'] = ' : ';
$language['show_arbo_directory'] = 'Annuaire';
$language['page'] = 'page';


//// --> template/templateName/category/

// showAll.tpl
$language['categoryShowAll_html_title'] = 'Toutes les catégories de l\'annuaire';
$language['categoryShowAll_meta_description'] = 'La liste complète des catégories et des sous-catégories de l\'annuaire, avec le nombre de sites de chacune.';
$language['categoryShowAll_categories'] = 'Catégories';
$language['categoryShowAll_h1'] = 'Toutes les catégories';


//// --> template/templateName/comment/
// popup.tpl
$language['commentPopup_rating'] = 'Note';
$language['commentPopup_button_send'] = 'Envoyer mon avis';
$language['commentPopup_button_cancel'] = 'Annuler';


//// --> template/templateName/contact/
// contactPopup.tpl
$language['contactPopup_send_message'] = 'Écrire au webmaster de ce site';
$language['contactPopup_mandatory_fields'] = 'Champs obligatoires';
$language['contactPopup_your_email'] = 'Votre adresse e-mail';
$language['contactPopup_object'] = 'Objet';
$language['contactPopup_message'] = 'Message';
$language['contactPopup_button_send'] = 'Envoyer';
$language['contactPopup_button_cancel'] = 'Annuler';

// index.tpl
$language['contactIndex_html_title'] = 'Contacter l\'annuaire';
$language['contactIndex_meta_description'] = 'Une question sur l\'annuaire ou sur une fiche ? Écrivez-nous avec ce formulaire.';
$language['contactIndex_contact'] = 'Contact';
$language['contactIndex_form'] = 'Nous écrire';
$language['contactIndex_email'] = 'Votre adresse e-mail';
$language['contactIndex_subject'] = 'Objet';
$language['contactIndex_message'] = 'Message';
$language['contactIndex_button_send'] = 'Envoyer';

// problemPopup.tpl
$language['problemPopup_title'] = 'Signaler un problème sur cette fiche';
$language['problemPopup_mandatory_fields'] = 'Champs obligatoires';
$language['problemPopup_problem_type'] = 'Nature du problème';
$language['problemPopup_select_choice'] = 'Choisissez dans la liste';
$language['problemPopup_spam'] = 'Spam';
$language['problemPopup_bad_category'] = 'Fiche rangée dans la mauvaise catégorie';
$language['problemPopup_others'] = 'Autre problème';
$language['problemPopup_message'] = 'Message';
$language['problemPopup_description_why'] = 'Dites-nous ce qui ne va pas. Seuls nos modérateurs liront votre message.';
$language['problemPopup_button_send'] = 'Envoyer';
$language['problemPopup_button_cancel'] = 'Annuler';


//// --> template/templateName/extraField/
// itemForm.tpl
$language['extraFieldItemForm_select_option'] = 'Choisissez une option';
$language['extraFieldItemForm_url'] = 'URL';
$language['extraFieldItemForm_anchor'] = 'Texte du lien';
$language['extraFieldItemForm_file'] = 'Fichier';
$language['extraFieldItemForm_file_title'] = 'Titre du fichier';
$language['extraFieldItemForm_see_file'] = 'Voir le fichier';
$language['extraFieldItemForm_delete_file'] = 'Supprimer le fichier';

// search.tpl
$language['extraFieldSearch_all_categories'] = 'Toutes les catégories';
$language['extraFieldSearch_select_option'] = 'Choisissez une option';
$language['extraFieldSearch_from'] = 'De';
$language['extraFieldSearch_to'] = 'à';


//// --> template/templateName/front/
// 404.tpl
$language['front404_html_title'] = 'Page introuvable';
$language['front404_meta_description'] = 'Cette page n\'existe pas ou plus.';
$language['front404_h1'] = 'Cette page n\'existe pas, ou plus';
$language['front404_description'] = 'Le lien est peut-être ancien, ou la fiche a été retirée de l\'annuaire. Cherchez ce qui vous intéresse, ou repartez de l\'accueil.';
$language['front404_search_label'] = 'Rechercher dans l\'annuaire';
$language['front404_search_placeholder'] = 'Un site, un métier, une ville...';
$language['front404_search_button'] = 'Rechercher';
$language['front404_home'] = 'Revenir à l\'accueil';
$language['front404_categories'] = 'Voir toutes les catégories';


//// --> template/templateName/includes/
// header.tpl
$language['includesHeader_language'] = 'fr';
$language['includesHeader_languages'] = 'Choix de la langue';

// footer.tpl
$language['includesFooter_powered'] = 'Propulsé par';
$language['includesFooter_product_url'] = 'https://super-webmaster.com/super-arfooo.php';
$language['includesFooter_by'] = 'de Pierre Billard';
$language['includesFooter_free'] = 'gratuit et open source, sous licence';
$language['includesFooter_license_url'] = 'https://creativecommons.org/licenses/by/4.0/deed.fr';
$language['includesFooter_forum'] = 'Forum des annuairistes';
$language['includesFooter_forum_url'] = 'https://forum.super-webmaster.com/';
$language['includesFooter_product_name'] = 'Super Arfooo';
$language['includesFooter_product_title'] = 'Super Arfooo, script d\'annuaire gratuit';
$language['includesFooter_modernized'] = ', script sous licence Creative Commons BY 4.0, de';
$language['includesFooter_legacy_url'] = 'https://super-webmaster.com/';
$language['includesFooter_legacy_name'] = 'Super Webmaster';
$language['includesFooter_legacy_title'] = 'Super Webmaster, qui maintient Super Arfooo';
$language['includesFooter_date'] = (string) date('Y');
$language['includesFooter_newsletter'] = 'Newsletter';
$language['includesFooter_contact'] = 'Contact';
$language['includesFooter_generatedIn'] = 'Page générée en';
$language['includesFooter_queries'] = 'Requêtes SQL';

// pageNavigation.tpl
$language['includesPageNavigation_page'] = 'page';
$language['includesPageNavigation_from'] = 'sur';


//// --> template/templateName/info/
// useCondition.tpl
$language['infoUseCondition_html_title'] = 'Conditions d\'utilisation';
$language['infoUseCondition_meta_description'] = 'Les règles à respecter pour proposer un site à l\'annuaire et pour s\'en servir.';
$language['infoUseCondition_arbo'] = 'Conditions d\'utilisation';
$language['infoUseCondition_h1'] = 'Conditions d\'utilisation';
$language['infoLegalNotice_html_title'] = 'Mentions légales';
$language['infoLegalNotice_meta_description'] = 'Mentions légales de l\'annuaire : qui l\'édite, qui en répond, où il est hébergé et à qui écrire pour une question ou une réclamation.';
$language['infoLegalNotice_arbo'] = 'Mentions légales';
$language['infoLegalNotice_h1'] = 'Mentions légales';
$language['infoAbout_html_title'] = 'À propos de l\'annuaire';
$language['infoAbout_meta_description'] = 'Qui édite cet annuaire, comment les sites sont choisis et relus avant de paraître.';
$language['infoAbout_arbo'] = 'À propos';
$language['infoAbout_h1'] = 'À propos de l\'annuaire';
$language['partnerIndex_html_title'] = 'Partenaires';
$language['partnerIndex_meta_description'] = 'Les sites et les annuaires partenaires de l\'annuaire, avec un lien direct vers chacun et quelques mots sur ce que vous y trouverez.';
$language['partnerIndex_arbo'] = 'Partenaires';
$language['partnerIndex_h1'] = 'Partenaires';
$language['homePartners_title'] = 'Nos partenaires';
$language['homePartners_all'] = 'Tous les partenaires';
$language['partnerIndex_intro'] = 'Les sites et annuaires avec lesquels nous échangeons des liens.';
$language['guideSection_html_title'] = 'Guides pratiques';
$language['guideSection_meta_description'] = 'Les guides de l\'annuaire : conseils pratiques pour choisir un professionnel et préparer vos démarches.';
$language['guideSection_arbo'] = 'Guides';
$language['guideSection_h1'] = 'Guides pratiques';
$language['guideSection_intro'] = 'Des conseils écrits par l\'équipe de l\'annuaire, pour choisir un professionnel et préparer vos démarches.';
$language['guideSection_read'] = 'Lire le guide';
$language['guideSection_others'] = 'Autres guides';
$language['guideSection_all'] = 'Tous les guides';
$language['blogSection_html_title'] = 'Blog';
$language['blogSection_meta_description'] = 'Le blog de l\'annuaire : nouveautés, conseils et coulisses, écrits par l\'équipe.';
$language['blogSection_arbo'] = 'Blog';
$language['blogSection_h1'] = 'Blog';
$language['blogSection_intro'] = 'Les nouvelles de l\'annuaire et les conseils de l\'équipe.';
$language['blogSection_read'] = 'Lire le billet';
$language['blogSection_others'] = 'Autres billets';
$language['blogSection_all'] = 'Tout le blog';
$language['articleSection_html_title'] = 'Articles invités';
$language['articleSection_meta_description'] = 'Les articles invités de l\'annuaire, écrits par ses partenaires.';
$language['articleSection_arbo'] = 'Articles';
$language['articleSection_h1'] = 'Articles invités';
$language['articleSection_intro'] = 'Des articles écrits par des partenaires de l\'annuaire. Chacun porte le nom de son auteur.';
$language['articleSection_read'] = 'Lire l\'article';
$language['articleSection_others'] = 'Autres articles';
$language['articleSection_all'] = 'Tous les articles';
$language['articleShow_partner'] = 'Article invité · en partenariat avec';
$language['guideShow_published'] = 'Publié le';
$language['guideShow_updated'] = 'mis à jour le';
$language['guideShow_by'] = 'par';
$language['guide_months'] = 'janvier,février,mars,avril,mai,juin,juillet,août,septembre,octobre,novembre,décembre';
$language['guide_date_pattern'] = '%1$d %2$s %3$d';


//// --> template/templateName/javascript/
// config.tpl
$language['javascriptConfig_you_have_already_chosen_this_keyword_Select_another_one'] = 'Ce mot-clé est déjà choisi. Prenez-en un autre.';
$language['javascriptConfig_loading'] = 'Chargement...';
$language['javascriptConfig_the_comment_was_saved'] = 'Avis enregistré';
$language['javascriptConfig_the_comment_was_deleted'] = 'Avis supprimé';
$language['javascriptConfig_the_IP_was_banned'] = 'Adresse IP bannie';
$language['javascriptConfig_the_tag_was_saved'] = 'Tag enregistré';
$language['javascriptConfig_delete'] = 'Supprimer';
$language['javascriptConfig_edit'] = 'Modifier';
$language['javascriptConfig_file'] = 'Fichier';
$language['javascriptConfig_of'] = 'sur';
$language['javascriptConfig_available_photos_uploaded'] = 'photos';
$language['javascriptConfig_popup_loading_title'] = 'Chargement';
$language['javascriptConfig_popup_loading_content'] = 'Chargement...';
$language['javascript_config_email_format'] = 'Cette adresse e-mail n\'est pas valide. Exemple : nom@domaine.fr';
$language['javascript_config_email_was_used_earlier'] = 'Un compte existe déjà avec cette adresse';
$language['javascript_config_please_enter_password'] = 'Saisissez votre mot de passe';
$language['javascript_config_please_confirm_your_password'] = 'Saisissez votre mot de passe une seconde fois';
$language['javascript_config_passwords_are_not_equal'] = 'Les deux mots de passe sont différents';
$language['javascript_config_please_enter_your_email'] = 'Saisissez votre adresse e-mail';
$language['javascript_config_validation_message'] = 'Information';
$language['javascript_config_your_message_was_saved'] = 'Votre message est enregistré';
$language['javascript_config_your_message_was_sent'] = 'Votre message a bien été envoyé';
$language['javascript_config_new_file_has_been_uploaded_sucessfully'] = 'Photo ajoutée';
$language['javascript_config_uploading'] = 'Envoi en cours...';
$language['javascript_config_server_error'] = 'Erreur serveur. Veuillez réessayer.';
$language['javascript_config_task_not_started'] = 'La tâche n\'a pas pu démarrer : l\'annuaire n\'arrive pas à s\'appeler lui-même. Vérifiez l\'adresse de l\'annuaire dans Configurations.';
$language['javascript_config_desc_min_words_before'] = 'La description doit contenir au minimum';
$language['javascript_config_desc_min_words_after'] = 'mots pour respecter les critères SEO/E-E-A-T.';
$language['Description must have at least'] = 'La description doit contenir au minimum';
$language['words to meet SEO/E-E-A-T quality standards.'] = 'mots pour respecter les critères SEO/E-E-A-T.';
$language['This site\' HTTP response code is not 200. The site is not accepted.'] = 'Ce site ne répond pas correctement : nous ne pouvons pas l\'accepter pour l\'instant.';
$language['You haven\'t credit for this action'] = 'Aucun paiement n\'est disponible pour cette offre. Revenez à l\'étape précédente pour la régler.';


//// --> template/templateName/keyword/
// show.tpl
$language['keywordShow_html_title'] = 'Mots-clés commençant par';
$language['keywordShow_meta_description'] = 'Les mots-clés de l\'annuaire qui commencent par';
$language['keywordShow_arbo'] = 'Mots-clés commençant par';
$language['keywordShow_h1'] = 'Mots-clés commençant par';


//// --> template/templateName/menu/
// menuheader/menuheader.tpl
$language['menuMenuheader_directory'] = 'Annuaire';
$language['menuMenuheader_news'] = 'Nouveautés';
$language['menuMenuheader_top_rank'] = 'Top qualité';
$language['menuMenuheader_categories'] = 'Catégories';
$language['menuMenuheader_submit_website'] = 'Inscrire mon site';

// menuheader/searchEngine.tpl
$language['menuSearchEngine_what'] = 'Quoi';
$language['menuSearchEngine_where'] = 'Où';
$language['menuSearchEngine_type_keyword'] = 'Un site, un métier, un mot-clé';
$language['menuSearchEngine_adress'] = 'Adresse, ville, code postal ou pays';
$language['menuSearchEngine_search_button'] = 'Rechercher';
$language['menuSearchEngine_advanced_search'] = 'Recherche avancée';

// menuleft/categories.tpl
$language['menuleftCategories_categories'] = 'Catégories';

// menuleft/keywords.tpl
$language['menuleftKeywords_keywords'] = 'Mots-clés';


// menuleft/statistics.tpl
$language['menuleftStatistics_stats'] = 'Statistiques';
$language['menuleftStatistics_approved_links'] = 'Sites publiés';
$language['menuleftStatistics_pending_links'] = 'En attente de validation';
$language['menuleftStatistics_rejected_links'] = 'Sites refusés';
$language['menuleftStatistics_banned_links'] = 'Sites bannis';
$language['menuleftStatistics_categories'] = 'Catégories';
$language['menuleftStatistics_keywords'] = 'Mots-clés';
$language['menuleftStatistics_webmasters'] = 'Webmasters';

// menuright/menuright.tpl
$language['menuright_members_area'] = 'Espace webmaster';
$language['menuright_management'] = 'Gestion';
$language['menuright_change_password'] = 'Changer de mot de passe';
$language['menuright_logout'] = 'Se déconnecter';

// includes/heroPanel.tpl
$language['heroPanel_title'] = "L'annuaire en chiffres";

// components/EmailShield.php (adresses des pages publiques)
$language['emailShield_reveal'] = "Cliquer pour voir l'e-mail";

// menuright/tagCloud.tpl
$language['menurightTagCloud_tag_cloud'] = 'Recherches fréquentes';


//// --> template/templateName/newsletter/
// confirmNewsletterEmailAdd.tpl
$language['confirmNewsletterEmailAdd_html_title'] = 'Abonnement à la newsletter confirmé';
$language['confirmNewsletterEmailAdd_meta_description'] = 'Votre abonnement à la newsletter de l\'annuaire est confirmé.';
$language['confirmNewsletterEmailAdd_h1'] = 'Abonnement confirmé';
$language['confirmNewsletterEmailAdd_description'] = 'Merci. Vous recevrez nos prochaines lettres à cette adresse.';

// confirmNewsletterEmailDel.tpl.tpl
$language['confirmNewsletterEmailDel_html_title'] = 'Désabonnement de la newsletter confirmé';
$language['confirmNewsletterEmailDel_meta_description'] = 'Votre adresse est retirée de la newsletter de l\'annuaire.';
$language['confirmNewsletterEmailDel_h1'] = 'Désabonnement confirmé';
$language['confirmNewsletterEmailDel_description'] = 'C\'est fait : vous ne recevrez plus notre newsletter.';

// index.tpl
$language['newsletterIndex_html_title'] = 'Newsletter de l\'annuaire';
$language['newsletterIndex_meta_description'] = 'Recevez par e-mail les nouvelles de l\'annuaire, ou retirez votre adresse de la liste.';
$language['newsletterIndex_arbo'] = 'Newsletter';
$language['newsletterIndex_h1'] = 'Recevoir la newsletter';
$language['newsletterIndex_email'] = 'Votre adresse e-mail';
$language['newsletterIndex_button_subscribe'] = 'S\'abonner';
$language['newsletterIndex_button_unsubscribe'] = 'Se désabonner';
$language['Your email was added. Check your inbox to confirm it'] = 'Il reste une étape : ouvrez l\'e-mail que nous venons de vous envoyer et cliquez sur le lien pour confirmer votre abonnement.';
$language['This email was added earlier'] = 'Cette adresse est déjà abonnée à la newsletter';
$language['Check your inbox and click on remove link'] = 'Pour vous désabonner, ouvrez l\'e-mail que nous venons de vous envoyer et cliquez sur le lien de confirmation.';
$language['newsletter_add_not_sent'] = 'L\'e-mail de confirmation n\'a pas pu partir : l\'annuaire n\'arrive pas à expédier ses messages en ce moment. Votre abonnement n\'est donc pas enregistré. Réessayez plus tard.';
$language['newsletter_del_not_sent'] = 'L\'e-mail de confirmation n\'a pas pu partir : l\'annuaire n\'arrive pas à expédier ses messages en ce moment. Votre adresse reste inscrite à la lettre d\'information. Réessayez plus tard.';
$language['This email do not exists in our db'] = 'Cette adresse n\'est pas abonnée à la newsletter';


//// --> template/templateName/payment/


// selectPaymentOptions.tpl


//// --> template/templateName/photo/
// edit.tpl
$language['photoEdit_title'] = 'Décrire la photo';
$language['photoEdit_name_alt'] = 'Texte de remplacement';
$language['photoEdit_save_button'] = 'Enregistrer';
$language['photoEdit_cancel_button'] = 'Annuler';


//// --> template/templateName/site/
// category.tpl
$language['siteCategory_rss'] = 'RSS';

// details.tpl
$language['siteDetails_backlink'] = 'Lien retour';
$language['siteDetails_hits'] = 'Clics';
$language['siteDetails_rate'] = 'Note';
$language['siteDetails__rate'] = 'avis';
$language['siteDetails_for'] = 'sur';
$language['siteDetails_validation_date'] = 'Validée le';
$language['siteDetails_report_problem'] = 'Signaler un problème sur cette fiche';
$language['siteDetails_contact_webmaster'] = 'Écrire au webmaster';
$language['siteDetails_google_infos'] = 'Indicateurs de qualité';
$language['siteDetails_pagerank'] = 'Score de qualité';
$language['siteDetails_rss_feed'] = 'Dernières publications du site';
$language['siteDetails_company_information'] = 'Coordonnées de l\'entreprise';
$language['siteDetails_adress'] = 'Adresse';
$language['siteDetails_phone_number'] = 'Téléphone';
$language['siteDetails_whatsapp']       = 'WhatsApp';
$language['siteDetails_opening_hours']  = 'Horaires';
$language['siteDetails_year_founded']   = 'Fondé en';
$language['siteDetails_social_networks']= 'Réseaux sociaux';
$language['siteDetails_reviews_url']    = 'Avis clients';
$language['siteDetails_see_reviews']    = 'Voir les avis';
$language['siteDetails_legal_links']    = 'Informations légales';
$language['siteDetails_legal_url']      = 'Mentions légales';
$language['siteDetails_privacy_url']    = 'Confidentialité';
$language['siteDetails_wrote_on'] = 'a écrit';
$language['siteDetails_related_sites'] = 'Thématique proche de';
$language['siteDetails_visit_site'] = 'Visiter le site';
$language['siteDetails_description_label'] = 'Description';
$language['siteDetails_info_section'] = 'Informations';
$language['siteDetails_gallery'] = 'Galerie';
$language['siteDetails_keywords_label'] = 'Mots-clés';
$language['siteDetails_extra_fields_label'] = 'Informations complémentaires';
$language['siteDetails_quality_score'] = 'Score qualité';
$language['swPageRank_label'] = 'PageRank';
$language['swPageRank_by'] = 'calculé par Super Webmaster';
$language['swPageRank_title'] = 'Note de popularité sur 10, calculée sur les liens que reçoit le site';
$language['siteDetails_score_breakdown'] = 'Répartition du score';
$language['siteDetails_score_not_yet'] = 'Non évalué';
// Score categories
$language['score_cat_technical']  = 'SEO Technique';
$language['score_cat_content']    = 'Contenu';
$language['score_cat_geo']        = 'GEO / Local SEO';
$language['score_cat_eeat']       = 'E-E-A-T / Enrichissement';
$language['score_cat_engagement'] = 'Engagement';
// Score criteria — Technical
$language['score_https']   = 'Site en HTTPS (sécurisé)';
$language['score_http200'] = 'Page accessible (HTTP 200)';
$language['score_http200_pending'] = 'Page accessible (pas encore vérifiée)';
// Score criteria — Content
$language['score_title']       = 'Titre optimisé (≥ 10 caractères)';
$language['score_description'] = 'Description de 1 300 caractères ou plus';
// Score criteria — GEO / NAP
$language['score_country'] = 'Pays renseigné';
$language['score_region']  = 'Région renseignée';
$language['score_city']    = 'Ville renseignée';
$language['score_address'] = 'Adresse physique';
$language['score_phone']   = 'Numéro de téléphone';
// Score criteria — E-E-A-T
$language['score_photos']       = 'Logo ou photos';
$language['score_extra_fields'] = 'Champs complémentaires remplis';
$language['score_backlink_url']         = 'URL de lien retour fournie';
$language['score_social_presence']     = 'Présence sur les réseaux sociaux';
$language['score_legal_transparency']  = 'Mentions légales / CGU renseignées';
// Score criteria — Engagement
$language['score_backlink_verified'] = 'Lien retour vérifié';
$language['score_ratings']           = 'Note moyenne des visiteurs (0–5 pts)';
$language['score_visits']            = 'Au moins une visite enregistrée';

// item.tpl
$language['siteItem_details'] = 'Voir la fiche';
$language['siteItem_new_website'] = 'Nouveau';
$language['siteItem_keywords'] = 'Mots-clés';
$language['siteItem_number_visitors_sent'] = 'Visiteurs que ce site nous a envoyés';
$language['siteItem_pagerank'] = 'Score de qualité';
$language['siteItem_hits'] = 'Clics';
$language['siteItem_rate'] = 'Note';
$language['siteItem_5'] = '/5';
$language['siteItem__rate'] = 'avis';
$language['siteItem_for'] = 'sur';


// news.tpl
$language['siteNews_html_title'] = 'Les derniers sites inscrits dans l\'annuaire';
$language['siteNews_meta_description'] = 'Les sites que nos modérateurs viennent de valider, du plus récent au plus ancien.';
$language['siteNews_arbo'] = 'Nouveautés';
$language['siteNews_h1'] = 'Les derniers sites inscrits';
$language['siteNews_rss'] = 'Flux RSS des derniers sites inscrits';


// search.tpl
$language['siteSearch_html_title'] = 'Résultats de la recherche';
$language['siteSearch_arbo'] = 'Résultats de la recherche';
$language['siteSearch_h1'] = 'Résultats de la recherche';


// topHits.tpl
$language['siteTopHits_html_title'] = 'Les sites les plus visités';
$language['siteTopHits_meta_description'] = 'Le classement des sites de l\'annuaire qui reçoivent le plus de clics de nos visiteurs.';
$language['siteTopHits_arbo'] = 'Les plus visités';
$language['siteTopHits_h1'] = 'Les sites les plus visités';

// topNotes.tpl
$language['siteTopNotes_html_title'] = 'Les sites les mieux notés';
$language['siteTopNotes_meta_description'] = 'Le classement des sites de l\'annuaire d\'après les notes laissées par les visiteurs.';
$language['siteTopNotes_arbo'] = 'Les mieux notés';
$language['siteTopNotes_h1'] = 'Les sites les mieux notés';

// topRank.tpl
$language['siteTopRank_html_title'] = 'Sites classés par score de qualité';
$language['siteTopRank_meta_description'] = 'Les sites de l\'annuaire classés par note de qualité, de 1 à 5 étoiles : une fiche complète et un site soigné passent devant les autres.';
$language['siteTopRank_arbo'] = 'Classement par qualité';
$language['siteTopRank_h1'] = 'Sites classés par score de qualité';
$language['siteTopRank_whit_pagerank'] = 'Sites avec un score de qualité de';
$language['siteTopRank_info_notice'] = 'La note de qualité, de 1 à 5 étoiles, est calculée sur 100 points pour chaque site : site sécurisé et accessible (20 points), titre, descriptions et liens vers ses pages intérieures (25), coordonnées complètes (25), photos, réseaux sociaux, mentions légales et dirigeant renseigné (15), puis lien retour vérifié, notes des visiteurs et visites (15). Un site sans adresse ouverte au public est noté sans la partie coordonnées. Choisissez une note pour voir les sites qui l\'ont obtenue.';
$language['siteTopRank_tab_quality'] = 'Top Qualité';
$language['siteTopRank_tab_hits'] = 'Top Hits';

// topReferrers.tpl
$language['siteTopReferrers_html_title'] = 'Les sites qui nous envoient le plus de visiteurs';
$language['siteTopReferrers_meta_description'] = 'Le classement des sites qui envoient le plus de visiteurs vers l\'annuaire.';
$language['siteTopReferrers_arbo'] = 'Meilleurs référents';
$language['siteTopReferrers_h1'] = 'Les sites qui nous envoient le plus de visiteurs';


//// --> template/templateName/webmaster/
// changePassword.tpl
$language['webmasterChangePassword_html_title'] = 'Changer de mot de passe';
$language['webmasterChangePassword_meta_description'] = 'Choisissez un nouveau mot de passe pour votre espace webmaster.';
$language['webmasterChangePassword_arbo'] = 'Mot de passe';
$language['webmasterChangePassword_h1'] = 'Changer de mot de passe';
$language['webmasterChangePassword_new_pass'] = 'Nouveau mot de passe';
$language['webmasterChangePassword_repeat_pass'] = 'Nouveau mot de passe, une seconde fois';
$language['webmasterChangePassword_button'] = 'Enregistrer';
$language['webmasterChangePassword_current_pass'] = 'Mot de passe actuel';
$language['webmasterChangePassword_saved'] = 'Votre mot de passe est changé. Sur vos autres appareils, il faudra vous reconnecter.';
$language['webmasterChangePassword_wrong'] = 'Le mot de passe actuel ne correspond pas. Rien n\'a été changé.';
$language['webmasterChangePassword_mismatch'] = 'Les deux saisies du nouveau mot de passe sont différentes. Rien n\'a été changé.';
$language['webmasterChangePassword_empty'] = 'Indiquez un nouveau mot de passe.';
$language['webmasterChangePassword_short'] = 'Ce mot de passe est trop court : 10 caractères au moins. Rien n\'a été changé.';
$language['webmasterChoosePassword_h1'] = 'Choisir un mot de passe';
$language['webmasterChoosePassword_intro'] = 'Votre compte a été ouvert avec Google ou Facebook. Avec un mot de passe, vous pourrez aussi vous connecter par votre adresse e-mail.';

// chooseSiteType.tpl

// confirmSiteEmail.tpl
$language['webmasterConfirmSiteEmail_html_title'] = 'Adresse e-mail confirmée';
$language['webmasterConfirmSiteEmail_meta_description'] = 'Merci, votre adresse e-mail est confirmée.';
$language['webmasterConfirmSiteEmail_h1'] = 'Adresse e-mail confirmée';
$language['webmasterConfirmSiteEmail_desc'] = 'Merci, votre adresse e-mail est confirmée.';

// confirmUserEmail.tpl
$language['webmasterConfirmUserEmail_html_title'] = 'Compte confirmé';
$language['webmasterConfirmUserEmail_meta_description'] = 'Votre compte webmaster est confirmé. Vous pouvez vous connecter.';
$language['webmasterConfirmUserEmail_h1'] = 'Votre compte est confirmé';
$language['webmasterConfirmUserEmail_desc'] = 'Merci, votre adresse e-mail est confirmée';
$language['webmasterConfirmUserEmail_desc2'] = 'Vous pouvez maintenant vous connecter et proposer vos sites';


// loading.tpl
$language['webmasterLoading_html_title'] = 'Vérification du paiement';
$language['webmasterLoading_meta_description'] = 'Nous vérifions votre paiement auprès du prestataire.';
$language['webmasterLoading_h1'] = 'Nous vérifions votre paiement';
$language['webmasterLoading_desc'] = 'Vérification en cours';
$language['webmasterLoading_desc2'] = 'Cela prend quelques secondes, merci de patienter';
$language['webmasterLoading_desc3'] = 'Le formulaire d\'inscription s\'ouvrira dès que le paiement sera confirmé';

// logIn.tpl
$language['webmasterLogIn_html_title'] = 'Connexion à l\'espace webmaster';
$language['webmasterLogIn_meta_description'] = 'Connectez-vous pour gérer vos sites, ou créez un compte pour en proposer un.';
$language['webmasterLogIn_arbo'] = 'Connexion';
$language['webmasterLogIn_h1'] = 'Déjà inscrit ? Connectez-vous';
$language['webmasterLogIn_desc'] = 'Avec l\'adresse e-mail et le mot de passe de votre compte.';
$language['webmasterLogIn_wrong'] = 'Adresse e-mail ou mot de passe incorrect';
$language['webmasterLogIn_email'] = 'Adresse e-mail';
$language['webmasterLogIn_pass'] = 'Mot de passe';
$language['webmasterLogIn_remember'] = 'Rester connecté';
$language['webmasterLogIn_forgot_pass'] = 'Mot de passe oublié ?';
$language['webmasterLogIn_button_login'] = 'Se connecter';
$language['webmasterLogIn_new_create'] = 'Pas encore de compte ? Créez-le';
$language['webmasterLogIn_desc2'] = 'Un compte sert à proposer vos sites et à suivre leur validation.';
$language['webmasterLogIn_repeat_pass'] = 'Mot de passe, une seconde fois';
$language['webmasterLogIn_subscribe_news'] = 'Recevoir la newsletter de l\'annuaire';
$language['webmasterLogIn_button_registration'] = 'Créer mon compte';
// Connexion avec Google ou Facebook (1.5.0)
$language['social_intro'] = 'Le plus rapide, sans mot de passe à retenir :';
$language['social_google'] = 'Continuer avec Google';
$language['social_facebook'] = 'Continuer avec Facebook';
$language['social_note'] = 'L\'annuaire reçoit seulement votre nom et votre adresse e-mail. Rien n\'est publié sur votre compte.';
$language['social_or_email'] = 'ou avec votre adresse e-mail';
$language['social_msg_expired'] = 'La demande de connexion a expiré. Cliquez de nouveau sur le bouton.';
$language['social_msg_cancelled'] = 'Connexion annulée. Vous pouvez réessayer, ou utiliser votre adresse e-mail.';
$language['social_msg_unreachable'] = 'Le service de connexion ne répond pas. Réessayez dans quelques minutes, ou utilisez votre adresse e-mail.';
$language['social_msg_refused'] = 'La connexion n\'a pas abouti. Utilisez votre adresse e-mail et un mot de passe.';
$language['social_msg_no_email'] = 'Votre compte ne nous a pas transmis d\'adresse e-mail (compte ouvert avec un numéro de téléphone, ou partage refusé). Créez votre compte avec votre adresse e-mail.';
$language['social_msg_email_unverified'] = 'Votre adresse e-mail n\'est pas confirmée chez Google. Créez votre compte avec votre adresse e-mail.';
$language['social_msg_staff'] = 'Cette adresse appartient à un compte de l\'équipe de l\'annuaire : connectez-vous par l\'administration.';
$language['social_msg_other_account'] = 'Cette adresse e-mail est déjà reliée à un autre compte du même service. Connectez-vous avec votre adresse e-mail et votre mot de passe.';
$language['social_msg_exists'] = 'Un compte existe déjà avec cette adresse e-mail. Connectez-vous avec votre mot de passe (ou « Mot de passe oublié »), puis reliez Facebook depuis « Mes sites ».';
$language['social_msg_created'] = 'Votre compte est créé. Pour revenir, utilisez le même bouton. Si vous voulez aussi un mot de passe, choisissez-le avec « Mot de passe oublié » sur la page de connexion.';
$language['social_msg_linked'] = 'C\'est fait : vous pourrez vous connecter avec ce bouton.';
$language['social_msg_linked_elsewhere'] = 'Ce compte est déjà relié à un autre compte de l\'annuaire.';
$language['social_linked'] = 'relié';
$language['social_link_google'] = 'Relier mon compte Google';
$language['social_link_facebook'] = 'Relier mon compte Facebook';
$language['infoUseCondition_social_title'] = 'Connexion avec Google ou Facebook';
$language['infoUseCondition_social_text'] = 'Si vous vous connectez avec Google ou Facebook, l\'annuaire reçoit de ce service votre nom, votre adresse e-mail et l\'identifiant de votre compte. Il garde l\'adresse e-mail et l\'identifiant, pour vous reconnaître à la connexion suivante, et ne publie rien sur votre compte. Votre mot de passe Google ou Facebook ne lui est jamais transmis.';
$language['infoUseCondition_social_link'] = 'Supprimer ces données';
$language['infoDataDeletion_html_title'] = 'Suppression de vos données';
$language['infoDataDeletion_meta_description'] = 'Comment effacer votre compte de l\'annuaire et les données reçues de Google ou de Facebook.';
$language['infoDataDeletion_arbo'] = 'Suppression de vos données';
$language['infoDataDeletion_h1'] = 'Supprimer vos données';
$language['infoDataDeletion_account_title'] = 'Effacer votre compte';
$language['infoDataDeletion_account_text'] = 'Écrivez-nous depuis la page de contact, avec l\'adresse e-mail de votre compte, en demandant sa suppression. Le compte est effacé avec ce qu\'il contient : votre adresse e-mail, l\'identifiant reçu de Google ou de Facebook et votre mot de passe. Vos fiches, elles, peuvent rester dans l\'annuaire sans compte ou être retirées : dites-nous ce que vous préférez.';
$language['infoDataDeletion_contact'] = 'Écrire à l\'annuaire';
$language['infoDataDeletion_unlink_title'] = 'Couper seulement le lien avec Google ou Facebook';
$language['infoDataDeletion_unlink_text'] = 'Vous pouvez retirer l\'accès de l\'annuaire depuis votre propre compte : dans votre compte Google, rubrique des applications et services tiers ; sur Facebook, dans les paramètres, rubrique « Applications et sites web ». Votre compte dans l\'annuaire reste ouvert : connectez-vous alors avec votre adresse e-mail et un mot de passe, choisi avec « Mot de passe oublié ».';

// lostPassword.tpl
$language['webmasterLostPass_lost_pass'] = 'Mot de passe oublié';
$language['webmasterLostPass_desc'] = 'Saisissez l\'adresse e-mail de votre compte.';
$language['webmasterLostPass_desc2'] = 'Nous vous enverrons un lien pour choisir un nouveau mot de passe.';
$language['webmasterReset_h1'] = 'Choisir un nouveau mot de passe';
$language['webmasterReset_intro'] = 'Choisissez votre nouveau mot de passe : 10 caractères au moins.';
$language['webmasterReset_button'] = 'Enregistrer ce mot de passe';
$language['webmasterReset_short'] = 'Ce mot de passe est trop court : il en faut 10 caractères au moins.';
$language['webmasterReset_mismatch'] = 'Les deux saisies sont différentes. Rien n\'a été changé.';
$language['webmasterReset_done'] = 'Votre mot de passe est changé. Vous pouvez vous connecter.';
$language['webmasterReset_login'] = 'Se connecter';
$language['webmasterReset_expired'] = 'Ce lien n\'est plus valable : il sert une seule fois, pendant une heure.';
$language['webmasterReset_again'] = 'Demander un nouveau lien depuis la page de connexion';
$language['Choose a new password'] = 'Choisissez un nouveau mot de passe';
$language['A new password was requested for your account. Open this link to choose it:'] = 'Un nouveau mot de passe a été demandé pour votre compte. Ouvrez ce lien pour le choisir :';
$language['This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.'] = 'Ce lien sert une seule fois, pendant une heure. Si la demande ne vient pas de vous, ignorez cet e-mail : votre mot de passe ne change pas.';
$language['The email could not be sent. Please try again later.'] = 'L\'e-mail n\'a pas pu partir : l\'annuaire n\'arrive pas à expédier ses messages en ce moment. Réessayez plus tard.';
$language['webmasterLostPass_mandatory'] = 'Champs obligatoires';
$language['webmasterLostPass_your_email'] = 'Votre adresse e-mail';
$language['webmasterLostPass_button_send'] = 'Recevoir un nouveau mot de passe';
$language['webmasterLostPass_button_cancel'] = 'Annuler';
$language['We haven\'t this email in database'] = 'Aucun compte n\'utilise cette adresse e-mail';

// manage.tpl
$language['webmasterManage_html_title'] = 'Mes sites';
$language['webmasterManage_meta_description'] = 'Vos fiches, leur état et leurs chiffres.';
$language['webmasterManage_logout'] = 'Se déconnecter';
$language['webmasterManage_validated'] = 'En ligne';
$language['webmasterManage_pending'] = 'En attente';
$language['webmasterManage_free'] = 'Gratuit';
$language['webmasterManage_edit'] = 'Modifier';
$language['webmasterManage_delete_website?'] = 'Supprimer ce site et sa fiche ? Cette action est sans retour.';
$language['webmasterManage_delete'] = 'Supprimer';

// submitDisabled.tpl
$language['webmasterSubmitDisabled_html_title'] = 'Inscriptions fermées pour le moment';
$language['webmasterSubmitDisabled_meta_description'] = 'L\'annuaire n\'accepte pas de nouveau site pour le moment.';
$language['webmasterSubmitDisabled_arbo'] = 'Inscriptions fermées';
$language['webmasterSubmitDisabled_h1'] = 'Les inscriptions sont fermées pour le moment';
$language['webmasterSubmitDisabled_desc'] = 'Nous n\'acceptons pas de nouveau site pour l\'instant. Revenez un peu plus tard.';

// submitWebsite.tpl
$language['webmasterSubmitWebsite_html_title'] = 'Proposer un site à l\'annuaire';
$language['webmasterSubmitWebsite_meta_description'] = 'Proposez votre site en quelques étapes : catégorie, présentation, coordonnées et lien retour.';
$language['webmasterSubmitWebsite_arbo'] = 'Mes sites';
$language['webmasterSubmitWebsite_arbo2'] = 'Proposer ou modifier un site';
$language['webmasterSubmitWebsite_step'] = 'Étape';
$language['webmasterSubmitWebsite_select_categorie'] = 'Choisissez la catégorie de votre site';
$language['webmasterSubmitWebsite_suggest_cat'] = 'Proposer une catégorie qui manque';
$language['webmasterSubmitWebsite_select_other_category'] = 'Cette catégorie est trop large. Choisissez une de ses sous-catégories pour continuer.';
$language['webmasterSubmitWebsite_general_information'] = 'Présentation du site';
$language['webmasterSubmitWebsite_mandatory_fields'] = 'Champs obligatoires';
$language['webmasterSubmitWebsite_language_site'] = 'Langue du site';
$language['webmasterSubmitWebsite_select_language_site'] = 'Choisissez la langue du site';
$language['webmasterSubmitWebsite_webmaster_email'] = 'Votre adresse e-mail';
$language['webmasterSubmitWebsite_webmaster_email_tooltip'] = 'Une adresse que vous consultez : nous y écrivons au sujet de votre site.';
$language['webmasterSubmitWebsite_website_title'] = 'Titre du site';
$language['webmasterSubmitWebsite_website_title_tooltip'] = 'Ce titre devient le texte du lien vers votre site.';
$language['webmasterSubmitWebsite_website_url'] = 'Adresse du site';
$language['register_ok_logged_in'] = 'Votre compte est créé et vous êtes connecté.';
$language['webmasterSubmitWebsite_button_metas'] = 'Remplir depuis le site';
$language['webmasterSubmitWebsite_metas_loading'] = 'Lecture du site...';
$language['webmasterSubmitWebsite_metas_done'] = 'Titre et description repris du site : relisez-les et complétez la description.';
$language['webmasterSubmitWebsite_metas_none'] = 'Impossible de lire le titre et la description de ce site : remplissez-les vous-même.';
$language['webmasterSubmitWebsite_website_url_tooltip'] = 'Exemple : https://www.example.com/';
$language['webmasterSubmitWebsite_site_country'] = 'Pays du site';
$language['webmasterSubmitWebsite_site_country_tooltip'] = 'Le pays où se trouve votre entreprise ou, pour un blog, le pays de son auteur. Cet annuaire n\'accepte que les sites des pays de la liste.';
$language['country_error_required'] = 'Choisissez le pays du site.';
$language['country_error_not_accepted'] = 'Cet annuaire n\'accepte que les sites de ces pays : %s.';
$language['webmasterSubmitWebsite_rss_feed_title'] = 'Titre du flux RSS';
$language['webmasterSubmitWebsite_rss_feed_title_tooltip'] = 'Ce titre devient le texte du lien vers votre flux.';
$language['webmasterSubmitWebsite_rss_feed_url'] = 'Adresse du flux RSS';
$language['webmasterSubmitWebsite_rss_feed_url_tooltip'] = 'Exemple : https://www.example.com/rss.xml';
$language['title_chars_count']          = 'car.';
$language['webmasterSubmitWebsite_characters'] = 'car.';
$language['sd_quality_too_short'] = 'Trop court';
$language['sd_quality_short']     = 'Court';
$language['sd_quality_optimal']   = 'Idéal pour les snippets ✓';
$language['sd_quality_long']      = 'Approche la limite';
$language['title_px_count']             = 'px estimés';
$language['title_quality_too_short']    = 'Titre trop court';
$language['title_quality_short']        = 'Titre court';
$language['title_quality_optimal']      = 'Titre optimal SEO ' . date('Y') . ' ✓';
$language['title_quality_border']       = 'Limite Google';
$language['title_quality_truncated']    = 'Tronqué par Google';
$language['title_quality_tooltip']      = 'Google affiche ~600px max. Idéal : 380–580px (50–60 car.). Le compteur mesure la largeur réelle des caractères (SEO ' . date('Y') . ').';
$language['webmasterSubmitWebsite_website_desc'] = 'Description';
$language['webmasterSubmitWebsite_website_desc_tooltip'] = 'Parlez de ce que vous faites vraiment : services, zone, méthodes, chiffres. Un texte écrit pour cet annuaire, pas recopié de votre site. Le compteur sous le champ indique combien de caractères il vous reste.';
$language['webmasterSubmitWebsite_characters_left'] = 'caractères';
$language['webmasterSubmitWebsite_words_count'] = 'mots';
$language['wc_quality_too_short'] = 'Trop court : 800 caractères minimum';
$language['wc_quality_insufficient'] = 'Accepté';
$language['wc_quality_acceptable'] = 'Liens profonds débloqués';
$language['wc_quality_optimal'] = 'Complet : 3 liens profonds';
$language['wc_quality_too_verbose'] = 'Trop long : 6 000 caractères maximum';
$language['wc_quality_tooltip'] = 'À 1 300 caractères, vous débloquez 1 lien vers une page intérieure de votre site, 2 liens à 1 600 et 3 liens à 2 000. Ce qui compte le plus : des faits précis sur votre activité, écrits pour cet annuaire et pas recopiés.';
$language['webmasterSubmitWebsite_add_photo'] = 'Photos';
$language['webmasterSubmitWebsite_add_photo_button'] = 'Ajouter une photo';
$language['webmasterSubmitWebsite_search_partnership'] = 'Ouvert aux partenariats';
$language['webmasterSubmitWebsite_search_partnership_tooltip'] = 'Cochez la case si vous acceptez d\'être contacté pour un partenariat. Un bouton « Contacter le webmaster » apparaît sur votre fiche, sans montrer votre adresse e-mail.';
$language['webmasterSubmitWebsite_company_info'] = 'Informations sur votre société (adresse, téléphone, horaires) : elles apparaissent sur votre fiche, avec un plan si l\'annuaire l\'a activé';
$language['webmasterSubmitWebsite_adress'] = 'Adresse';
$language['webmasterSubmitWebsite_postal_code'] = 'Code postal';
$language['webmasterSubmitWebsite_city'] = 'Ville';
$language['webmasterSubmitWebsite_country'] = 'Pays';
$language['webmasterSubmitWebsite_phone'] = 'Téléphone';
$language['webmasterSubmitWebsite_adress_tooltip']              = 'Adresse physique complète de votre activité — améliore le référencement local (NAP).';
$language['webmasterSubmitWebsite_phone_tooltip']               = 'Numéro de téléphone avec indicatif pays (ex: +33 6 12 34 56 78)';
$language['webmasterSubmitWebsite_whatsapp']                    = 'WhatsApp';
$language['webmasterSubmitWebsite_whatsapp_tooltip']            = 'Numéro WhatsApp avec indicatif pays (ex: +33612345678) — signal de contact instantané pour les visiteurs.';
$language['webmasterSubmitWebsite_opening_hours']               = 'Horaires d\'ouverture';
$language['webmasterSubmitWebsite_opening_hours_placeholder']   = 'Lun-Ven 9h-18h, Sam 9h-12h';
$language['webmasterSubmitWebsite_year_founded']                = 'Année de création';
$language['webmasterSubmitWebsite_year_founded_tooltip']        = 'Renseignez l\'année de fondation ou de création de votre site/activité — signal d\'ancienneté et de crédibilité.';
$language['webmasterSubmitWebsite_year_founded_placeholder']    = 'ex: 2015';
$language['webmasterSubmitWebsite_social_networks']             = 'Réseaux sociaux';
$language['webmasterSubmitWebsite_social_networks_tooltip']     = 'Indiquez vos profils officiels (LinkedIn, Facebook, Instagram, X/Twitter). Signal E-E-A-T fort pour Google.';
$language['webmasterSubmitWebsite_reviews_url']                 = 'Lien vers vos avis clients';
$language['webmasterSubmitWebsite_reviews_url_tooltip']         = 'URL de votre fiche Google Business, Trustpilot ou autre plateforme d\'avis. Renforce la crédibilité de la fiche.';
$language['webmasterSubmitWebsite_legal_url']                   = 'Mentions légales (URL)';
$language['webmasterSubmitWebsite_legal_url_tooltip']           = 'URL de vos mentions légales. Signal de transparence important pour le score de qualité.';
$language['webmasterSubmitWebsite_privacy_url']                 = 'Politique de confidentialité (URL)';
$language['webmasterSubmitWebsite_privacy_url_tooltip']         = 'URL de votre politique de confidentialité / RGPD. Obligatoire pour les sites collectant des données personnelles.';

// Présentation courte (shortDescription)
$language['webmasterSubmitWebsite_short_desc']             = 'Présentation courte';
$language['webmasterSubmitWebsite_short_desc_tooltip'] = 'En 1 à 3 phrases, de 120 à 300 caractères : le nom de votre site, ce qu\'il fait, où et pour qui, avec un fait précis (année de création, ville, chiffre). C\'est le passage que Google et les IA reprennent en premier. Les superlatifs comme « le meilleur » ne prouvent rien : un fait vaut mieux.';
$language['webmasterSubmitWebsite_short_desc_placeholder'] = 'En une phrase : ce que propose votre site, et à qui.';

// Fondateur / dirigeant
$language['webmasterSubmitWebsite_founder_name']             = 'Fondateur / Dirigeant';
$language['webmasterSubmitWebsite_founder_name_tooltip']     = 'Nom du fondateur, PDG ou dirigeant principal. Signal d\'expertise fort pour le critère « Authoritativeness » (E-E-A-T).';
$language['webmasterSubmitWebsite_founder_name_placeholder'] = 'Ex : Marie Dupont';
$language['webmasterSubmitWebsite_founder_role']             = 'Fonction / Rôle';
$language['webmasterSubmitWebsite_founder_role_select']      = 'Sélectionner une fonction';

// Options de rôle
$language['founder_role_founder']   = 'Fondateur';
$language['founder_role_cofounder'] = 'Co-fondateur';
$language['founder_role_ceo']       = 'PDG / CEO';
$language['founder_role_president'] = 'Président';
$language['founder_role_director']  = 'Directeur Général';
$language['founder_role_cto']       = 'CTO – Directeur Technique';
$language['founder_role_cmo']       = 'CMO – Directeur Marketing';
$language['founder_role_coo']       = 'COO – Directeur des Opérations';
$language['founder_role_manager']   = 'Gérant';
$language['founder_role_partner']   = 'Associé';

// Noms de jours — widget horaires
$language['oh_monday']    = 'Lundi';
$language['oh_tuesday']   = 'Mardi';
$language['oh_wednesday'] = 'Mercredi';
$language['oh_thursday']  = 'Jeudi';
$language['oh_friday']    = 'Vendredi';
$language['oh_saturday']  = 'Samedi';
$language['oh_sunday']    = 'Dimanche';
$language['oh_closed']    = 'Fermé';
$language['oh_copy_all']  = 'Copier sur tous les jours ouverts';
$language['webmasterSubmitWebsite_opening_hours_tooltip'] = 'Définissez vos horaires jour par jour. Les jours non cochés apparaissent comme « Fermé ».';

// Page de détail
$language['siteDetails_short_description'] = 'Présentation';
$language['siteMap_show'] = 'Afficher le plan';
$language['siteMap_note_city'] = 'Position approximative : centre de la ville';
$language['siteMap_open'] = 'Agrandir le plan';
$language['siteMap_iframe_title'] = 'Plan d\'accès';
$language['webmasterSubmitWebsite_guest_posts'] = 'Ouvert aux articles invités';
$language['webmasterSubmitWebsite_guest_posts_tooltip'] = 'Cochez la case si vous acceptez de publier des articles écrits par d\'autres sites, ou d\'en écrire pour eux.';
$language['webmasterSubmitWebsite_for_sale'] = 'Site internet bientôt à vendre';
$language['webmasterSubmitWebsite_for_sale_tooltip'] = 'Facultatif. Cochez la case si vous pensez vendre ce site : les acheteurs intéressés pourront vous écrire.';
$language['siteDetails_open_partnership'] = 'Ouvert aux partenariats';
$language['siteDetails_open_guest_posts'] = 'Ouvert aux articles invités';
$language['siteDetails_for_sale'] = 'Site bientôt à vendre';
$language['siteDetails_founder']           = 'Fondateur / Dirigeant';

// Score E-E-A-T
$language['score_short_description'] = 'Présentation courte de 120 caractères ou plus';
$language['score_description_long'] = 'Description de 2 000 caractères ou plus';
$language['score_deep_links'] = 'Au moins un lien vers une page intérieure';
$language['score_founder_info']      = 'Fondateur / dirigeant renseigné';

$language['webmasterSubmitWebsite_select_keywords'] = 'Choisissez vos mots-clés';
$language['webmasterSubmitWebsite_keyword'] = 'Mot-clé';
$language['webmasterSubmitWebsite_select_your_keyword'] = 'Choisissez un mot-clé';
$language['webmasterSubmitWebsite_suggest_keywords'] = 'Proposer des mots-clés qui manquent';
$language['webmasterSubmitWebsite_backlink'] = 'Lien retour';
$language['webmasterSubmitWebsite_backlink_desc'] = 'Un lien retour (backlink) vers cet annuaire est recommandé — il renforce la confiance mutuelle et améliore votre positionnement dans votre catégorie (SEO ' . date('Y') . ')';
$language['webmasterSubmitWebsite_desc2'] = 'En plaçant ce lien dans un contexte éditorial pertinent sur votre site, vous envoyez un signal de qualité supplémentaire aux moteurs de recherche';
$language['webmasterSubmitWebsite_desc3'] = 'Le lien doit être déjà présent sur votre site avant de soumettre votre inscription';
$language['webmasterSubmitWebsite_desc4'] = 'Indiquez l\'URL de la page de votre site où se trouve le lien retour';
$language['webmasterSubmitWebsite_backlink_url'] = 'Page de votre site contenant le lien (URL)';
$language['webmasterSubmitWebsite_backlink_html1'] = 'Code HTML — lien vers l\'accueil';
$language['webmasterSubmitWebsite_backlink_html2'] = 'Code HTML — lien vers votre catégorie';
$language['webmasterSubmitWebsite_backlink_check_btn']     = 'Vérifier le lien';
$language['webmasterSubmitWebsite_backlink_checking']      = 'Vérification…';
$language['webmasterSubmitWebsite_backlink_check_found']   = 'Lien détecté ✓';
$language['webmasterSubmitWebsite_backlink_check_missing'] = 'Lien non détecté ✗';
$language['webmasterSubmitWebsite_backlink_check_invalid'] = 'Entrez une URL valide (http://…)';
$language['webmasterSubmitWebsite_backlink_check_error']   = 'Erreur de connexion';
$language['webmasterSubmitWebsite_backlink_html1_tooltip'] = 'Lien vers l\'accueil de l\'annuaire. Copiez ce code HTML sur votre site. L\'attribut title renforce la pertinence sémantique pour les moteurs de recherche (SEO ' . date('Y') . ').';
$language['webmasterSubmitWebsite_backlink_html2_tooltip'] = 'Lien contextuel vers la catégorie de votre site dans l\'annuaire. Le texte d\'ancre catégorisé renforce la pertinence thématique et locale (SEO / GEO). Copiez ce code dans une page éditoriale de votre site pour maximiser l\'impact.';
$language['Form submission failed. Please try again.'] = 'Soumission échouée. Veuillez corriger les erreurs et réessayer.';
$language['Security check failed. Please refresh the page and try again.'] = 'Erreur de sécurité. Veuillez rafraîchir la page (F5) et réessayer.';
$language['webmasterSubmitWebsite_submit_website'] = 'Dernière étape : l\'envoi';
$language['webmasterSubmitWebsite_subscribe_newsletter'] = 'Recevoir la newsletter de l\'annuaire';
$language['webmasterSubmitWebsite_terms_use_desc'] = 'En cliquant sur « Proposer mon site », vous acceptez les conditions d\'utilisation.';
$language['webmasterSubmitWebsite_read_terms'] = 'Lire les conditions d\'utilisation';
$language['webmasterSubmitWebsite_checking'] = 'Nous contrôlons votre site...';
$language['webmasterSubmitWebsite_button_submit'] = 'Proposer mon site';

// Formulaire d'inscription d'un site : disposition par rubriques (webmaster/submitWebsite.tpl)
$language['submitForm_h1_new'] = 'Proposer mon site';
$language['submitForm_h1_edit'] = 'Modifier ma fiche';
$language['submitForm_lead'] = 'Donnez l\'adresse de votre site : nous y lisons sa catégorie, son titre et sa description. Seuls les champs marqués d\'un astérisque sont obligatoires, le reste peut attendre.';
$language['submitForm_site_title'] = 'Votre site';
$language['submitForm_category_title'] = 'Catégorie';
$language['submitForm_category_manual'] = 'Choisir la catégorie dans les listes';
$language['submitForm_category_current'] = 'Catégorie actuelle :';
$language['submitForm_category_change'] = 'Changer de catégorie';
$language['submitForm_button_save'] = 'Enregistrer les modifications';
$language['submitForm_main_title'] = 'Votre fiche';
$language['submitForm_more_title'] = 'Pour une fiche plus complète';
$language['submitForm_more_lead'] = 'Rien d\'obligatoire ici. Une fiche complète inspire plus confiance et se classe mieux dans l\'annuaire.';
$language['submitForm_more_later'] = 'Vous pourrez y revenir après l\'envoi, depuis votre espace.';
$language['submitForm_more_identity'] = 'Nom, logo et photos';
$language['submitForm_more_identity_hint'] = 'Ce que le visiteur voit en premier.';
$language['submitForm_more_links'] = 'Liens vers vos pages intérieures';
$language['submitForm_more_links_hint'] = 'Un à trois liens, débloqués par la longueur de la description.';
$language['submitForm_more_company'] = 'Entreprise et contact';
$language['submitForm_more_company_hint'] = 'Adresse, téléphone, horaires, réseaux sociaux.';
$language['submitForm_more_place'] = 'Localisation';
$language['submitForm_more_place_hint'] = 'Pour figurer dans les pages par pays, région et ville.';
$language['submitForm_more_keywords'] = 'Mots-clés';
$language['submitForm_more_keywords_hint'] = 'Pour être trouvé par thème.';
$language['submitForm_more_options'] = 'Flux RSS et partenariats';
$language['submitForm_more_options_hint'] = 'Vos dernières actualités, votre ouverture aux échanges.';
$language['submitForm_more_backlink'] = 'Lien retour';
$language['submitForm_more_backlink_hint'] = 'Un lien vers l\'annuaire depuis votre site, vérifié en un clic.';
$language['submitForm_filled_one'] = 'renseigné';
$language['submitForm_filled_many'] = 'renseignés';
$language['submitForm_missing'] = 'Il reste à remplir :';
$language['submitForm_ready'] = 'L\'essentiel est rempli, vous pouvez envoyer.';
$language['submitForm_draft_restored'] = 'Votre saisie du %s est revenue. Seuls le logo et les photos sont à remettre.';
$language['submitForm_draft_clear'] = 'Tout effacer';


$language['This site is not allowed to be offered more times.'] = 'Ce site a déjà été proposé à l\'annuaire.';
$language['Description of site must have minimum'] = 'La description doit compter au moins';
$language['characters length.'] = 'caractères.';
$language['The registration was successful! You can login now.'] = 'Votre compte est créé. Vous pouvez vous connecter.';
$language['The registration was successful! You must confirm your email. Check your inbox.'] = 'Votre compte est presque prêt. Ouvrez l\'e-mail que nous venons de vous envoyer et cliquez sur le lien : vous pourrez ensuite vous connecter et proposer un site.';
$language['register_email_not_sent'] = 'Votre compte n\'a pas été créé : l\'e-mail qui confirme votre adresse n\'a pas pu partir, car l\'annuaire n\'arrive pas à expédier ses messages en ce moment. Réessayez plus tard.';
$language['The site was successfully submitted.'] = 'Votre site est bien enregistré. Un modérateur va l\'examiner.';
$language['This field is required'] = 'Ce champ est obligatoire';
$language['The site was successfully submitted. You must confirm your email. Check your inbox.'] = 'Votre site est bien enregistré. Pour finir, ouvrez l\'e-mail que nous venons de vous envoyer et cliquez sur le lien de confirmation.';
$language['site_email_not_sent'] = 'Votre site est bien enregistré et un modérateur va l\'examiner. En revanche, l\'e-mail qui confirme votre adresse n\'a pas pu partir : l\'annuaire n\'arrive pas à expédier ses messages en ce moment.';

/* Validator messages */
$language['Please, fill in the fields title and Description.'] = 'Veuillez remplir les champs Titre et Description.';
$language['Please, select a category from the dropdown list.'] = 'Veuillez sélectionner une catégorie dans la liste.';
$language['Please fill URL field'] = 'Veuillez renseigner le champ URL.';
$language['The site is already registered in this category.'] = 'Ce site est déjà enregistré dans cette catégorie.';
$language['We do not support this url protocol'] = 'Ce protocole d\'URL n\'est pas pris en charge (utilisez http:// ou https://).';
$language['Url is invalid'] = 'L\'URL saisie est invalide. Vérifiez le format (ex : https://www.monsite.com).';
$language['This site is not allowed to be offered.'] = 'Ce site ne peut pas être soumis à l\'annuaire.';
$language['No more subpages of this site can be submitted.'] = 'Vous avez atteint le nombre maximum de sous-pages pour ce site.';
$language['Backlink is mandatory.'] = 'Le lien retour est obligatoire. Veuillez renseigner l\'URL de la page contenant notre lien.';
$language['Country is mandatory.'] = 'Veuillez sélectionner le pays d\'origine du site.';
$language['Sites cannot be offered for this category.'] = 'La soumission de sites est désactivée pour cette catégorie.';
$language['This email is banned.'] = 'Cette adresse e-mail est bannie.';
$language['Your IP is banned.'] = 'Votre adresse IP est bannie.';

/* END Front Sites Texts */

/* =========================================
   GEO-REFERENCING / SEO LOCAL
   ========================================= */

// Navigation & Index
$language['geo_navigation_title'] = 'Annuaire géographique';
$language['geo_index_title'] = 'Annuaire par localisation géographique';
$language['geo_index_meta'] = 'Parcourez notre annuaire par pays, région, département et ville. Référencement local et SEO géographique.';
$language['geo_index_h1'] = 'Parcourir par localisation';
$language['geo_index_intro'] = 'Retrouvez les sites web classés par localisation géographique. Sélectionnez un pays pour découvrir les sites référencés dans votre zone.';

// Continents
$language['geo_continent_europe'] = 'Europe';
$language['geo_continent_america'] = 'Amériques';
$language['geo_continent_north_america'] = 'Amérique du Nord';
$language['geo_continent_south_america'] = 'Amérique du Sud';
$language['geo_continent_africa'] = 'Afrique';
$language['geo_continent_asia'] = 'Asie';
$language['geo_continent_oceania'] = 'Océanie';

// Country page
$language['geo_country_title'] = 'Sites web en';
$language['geo_country_title_in'] = 'Sites web %s';
$language['geo_country_meta_in'] = 'Les sites web %s inscrits dans l\'annuaire, avec la présentation de chacun et un lien direct, à parcourir aussi par région.';
$language['geo_country_meta'] = 'Annuaire des sites web référencés par région et département en';
$language['geo_regions_title'] = 'Régions et départements';
$language['geo_view_sites'] = 'Voir les sites';

// Region page
$language['geo_region_meta'] = 'Annuaire des sites web référencés en';
$language['geo_departments_title'] = 'Départements';
$language['geo_cities_title'] = 'Villes principales';

// City page
$language['geo_city_meta'] = 'Sites web référencés à';

// Common
$language['geo_sites_count'] = 'sites';
$language['geo_sites_in'] = 'Sites référencés en';
$language['geo_no_sites'] = 'Aucun site n\'est encore référencé dans cette zone géographique.';
$language['geo_no_sites_city'] = 'Aucun site n\'est encore référencé dans cette ville. Soyez le premier à soumettre le vôtre !';

// Submit form
$language['webmasterSubmitWebsite_geo_location'] = 'Localisation géographique';
$language['webmasterSubmitWebsite_geo_hint'] = 'Facultatif : indiquez la localisation de votre activité pour améliorer le référencement local de votre site.';
$language['webmasterSubmitWebsite_geo_country'] = 'Pays';
$language['webmasterSubmitWebsite_geo_select_country'] = '-- Sélectionnez un pays --';
$language['webmasterSubmitWebsite_geo_region'] = 'Région / Département';
$language['webmasterSubmitWebsite_geo_select_region'] = '-- Sélectionnez une région --';
$language['webmasterSubmitWebsite_geo_city'] = 'Ville';
$language['webmasterSubmitWebsite_geo_select_city'] = '-- Sélectionnez une ville (facultatif) --';

// Site details
$language['siteDetails_geo_location'] = 'Localisation';
$language['siteDetails_geo_country'] = 'Pays';
$language['siteDetails_geo_region'] = 'Région';
$language['siteDetails_geo_department'] = 'Département';
$language['siteDetails_geo_city'] = 'Ville';

// Menu
$language['menuMenuheader_geo'] = 'Par localité';
$language['menuMenuheader_guides'] = 'Guides';
$language['menuMenuheader_blog'] = 'Blog';

// Search filter
$language['searchGeo_all_countries'] = 'Tous les pays';
$language['searchGeo_all_regions']   = 'Toutes les régions';

/* END GEO-REFERENCING */
	
/*foreach ($language as $key => $val)
{
	$language[$key] = str_replace("'", "`",$val);
} */


// Liens profonds (deep links)
$language['revision_pending_saved'] = 'Votre modification est enregistrée. Votre fiche actuelle reste en ligne jusqu\'à sa validation par l\'annuaire.';
$language['revision_pending_notice'] = 'Une modification de cette fiche attend la validation de l\'annuaire. Le formulaire affiche votre dernière version ; la version actuelle reste en ligne en attendant.';
$language['revision_pending_badge'] = 'modification en attente';
$language['webmasterSubmitWebsite_logo'] = 'Logo';
$language['webmasterSubmitWebsite_logo_tooltip'] = 'Le logo de votre entreprise. Il s\'affiche sur votre fiche, dans les listes et quand la fiche est partagée sur les réseaux.';
$language['webmasterSubmitWebsite_logo_help'] = 'PNG, JPG ou WebP, 2 Mo maximum, au moins 32 pixels de côté. Il sera redimensionné automatiquement.';
$language['webmasterSubmitWebsite_logo_delete'] = 'Supprimer le logo actuel';
$language['logo_error_too_big'] = 'Le logo dépasse 2 Mo. Enregistrez-le en plus petit et réessayez.';
$language['logo_error_upload'] = 'Le logo n\'a pas pu être envoyé. Réessayez.';
$language['logo_error_format'] = 'Ce fichier n\'est pas une image PNG, JPG ou WebP valide.';
$language['logo_error_too_small'] = 'Le logo est trop petit : 32 pixels de côté minimum.';
$language['webmasterSubmitWebsite_siret'] = 'SIRET (facultatif)';
$language['webmasterSubmitWebsite_siret_tooltip'] = 'Si votre entreprise est immatriculée en France, indiquez son SIRET : nous remplissons l\'adresse pour vous et votre fiche reçoit le badge « Entreprise vérifiée ». Sans SIRET, votre site est accepté normalement.';
$language['webmasterSubmitWebsite_siret_placeholder'] = '14 chiffres';
$language['webmasterSubmitWebsite_siret_button'] = 'Rechercher';
$language['siret_error_format'] = 'Ce SIRET n\'est pas valide : il doit compter 14 chiffres. Corrigez-le ou laissez le champ vide.';
$language['siret_lookup_ok'] = 'Entreprise trouvée et active. Les champs vides ont été remplis.';
$language['siret_lookup_closed'] = 'Ce SIRET correspond à un établissement fermé. Vérifiez le numéro.';
$language['categoryPage_title_pattern'] = '[name] : annuaire de référencement SEO';
$language['categoryPage_h1_pattern'] = 'Annuaire [name]';
$language['categoryPage_meta_children'] = 'Annuaire de référencement SEO [name] : [children]. Inscrivez votre site dans la bonne rubrique.';
$language['categoryPage_meta_leaf'] = 'Annuaire de référencement SEO [name] ([parent]) : les sites de cette activité et leurs fiches. Inscrivez le vôtre.';
$language['categoryPage_meta_root'] = 'Annuaire de référencement SEO [name] : les sites de cette famille et leurs fiches. Inscrivez le vôtre.';
$language['categoryPage_more_children'] = 'et [n] autres';
$language['categoryPage_more_child'] = 'et [n] autre';
$language['categoryPage_empty'] = 'Aucun site n\'est encore référencé dans cette catégorie. Le vôtre sera le premier.';
$language['siteSearch_no_result'] = 'Aucun site ne correspond à cette recherche. Essayez un autre mot, ou parcourez les catégories.';
$language['categoryPage_empty_cta'] = 'Inscrire mon site';
$language['siteList_empty'] = 'Aucun site pour l\'instant.';
$language['categoryFinder_label'] = 'Adresse de votre site';
$language['categoryFinder_button'] = 'Trouver ma catégorie';
$language['categoryFinder_help'] = 'Nous lisons votre page d\'accueil et choisissons la catégorie qui lui correspond. Vous pourrez la changer dans les listes ci-dessous.';
$language['categoryFinder_loading'] = 'Lecture de votre site...';
$language['categoryFinder_found'] = 'Catégorie choisie. Si elle ne convient pas, cliquez sur une autre proposition :';
$language['categoryFinder_found_one'] = 'Catégorie choisie. Vous pouvez la changer dans les listes ci-dessous.';
$language['categoryFinder_none'] = 'Nous n\'avons pas trouvé de catégorie sûre pour ce site : choisissez-la dans les listes ci-dessous.';
$language['categoryFinder_unreachable'] = 'Impossible de lire ce site pour l\'instant. Vérifiez l\'adresse, ou choisissez la catégorie dans les listes ci-dessous.';
$language['categoryFinder_or'] = 'ou choisissez vous-même :';
$language['siret_category_text'] = 'Votre code d\'activité correspond à :';
$language['siret_category_use'] = 'Choisir cette catégorie';
$language['siret_category_done'] = 'Catégorie choisie :';
$language['siret_lookup_notfound'] = 'SIRET introuvable dans la base publique. Votre site sera accepté quand même, sans le badge.';
$language['siret_lookup_unavailable'] = 'La vérification est indisponible pour le moment. Vous pouvez continuer.';
$language['webmasterSubmitWebsite_area_served'] = 'Zone d\'intervention';
$language['webmasterSubmitWebsite_no_public_address'] = 'Pas d\'adresse ouverte au public';
$language['webmasterSubmitWebsite_no_public_address_tooltip'] = 'Cochez si vous travaillez en ligne ou chez vos clients : la note de votre fiche ne tiendra pas compte de l\'adresse, de la ville ni du téléphone.';
$language['webmasterSubmitWebsite_area_served_tooltip'] = 'Où vous travaillez : une ville, un département, une région, la France entière, ou en ligne.';
$language['webmasterSubmitWebsite_area_served_placeholder'] = 'Ex : Lyon et Villeurbanne, ou France entière';
$language['webmasterSubmitWebsite_price_range'] = 'Tarifs indicatifs';
$language['webmasterSubmitWebsite_price_range_tooltip'] = 'Un ordre de prix aide les clients à se décider, et les moteurs comme les IA reprennent volontiers ce genre d\'information.';
$language['webmasterSubmitWebsite_price_range_placeholder'] = 'Ex : à partir de 29 euros, devis gratuit';
$language['siteDetails_verified_company'] = 'Entreprise vérifiée';
$language['siteDetails_verified_company_tooltip'] = 'SIRET actif dans la base publique des entreprises (vérifié le %s).';
$language['siteDetails_provenance'] = 'Fiche rédigée par %1$s, vérifiée par l\'annuaire le %2$s.';
$language['siteDetails_provenance_updated'] = 'Dernière mise à jour : %s.';
$language['siteDetails_provenance_company'] = 'l\'entreprise';
$language['siteDetails_provenance_by_directory'] = 'Fiche rédigée et vérifiée par l\'annuaire le %s.';
$language['siteDetails_area_served'] = 'Zone d\'intervention';
$language['siteDetails_price_range'] = 'Tarifs indicatifs';
$language['siteDetails_siret'] = 'SIRET';
$language['webmasterSubmitWebsite_company_name'] = 'Nom de l\'entreprise ou de la marque';
$language['webmasterSubmitWebsite_company_name_tooltip'] = 'Le nom exact de votre entreprise, tel qu\'il apparaît sur votre site, votre fiche Google et vos factures. Google et les IA s\'en servent pour vous reconnaître d\'un site à l\'autre.';
$language['webmasterSubmitWebsite_company_name_placeholder'] = 'Ex : Mon Entreprise';
$language['Description of site must have maximum'] = 'La description du site doit faire au plus';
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

// Refonte 2026 : en-tête, accueil, pied de page
$language['includesHeader_skip'] = 'Aller au contenu';
$language['includes_breadcrumb'] = 'Fil d\'Ariane';
$language['includesHeader_brand_a'] = 'super';
$language['includesHeader_brand_b'] = 'arfooo';
$language['includesHeader_home_title'] = 'Accueil de l\'annuaire';
$language['includesHeader_theme'] = 'Passer en thème sombre ou clair';
$language['includesHeader_menu'] = 'Menu';
$language['includesHeader_lang_label'] = 'Langue';
$language['menuMenuheader_login'] = 'Se connecter';
$language['menuMenuheader_account'] = 'Mon espace';
$language['homeHero_lead'] = 'Chaque fiche est lue et validée par un modérateur avant de paraître. Les liens sont en dofollow pour tout le monde, et l\'inscription est gratuite.';
$language['homeHero_cta_submit'] = 'Inscrire mon site';
$language['homeHero_cta_browse'] = 'Parcourir les catégories';
$language['homeHero_fact_moderation'] = 'Validée par un humain';
$language['homeHero_fact_dofollow'] = 'Liens dofollow';
$language['homeHero_fact_edit'] = 'Fiche modifiable à vie';
$language['homeLadder_title'] = 'Plus la description est longue, plus vous avez de liens';
$language['homeLadder_sub'] = 'Des liens vers vos pages intérieures, en plus du lien vers votre accueil.';
$language['homeLadder_chars'] = 'caractères';
$language['homeLadder_minimum'] = 'le minimum';
$language['homeLadder_link_one'] = '1 lien profond';
$language['homeLadder_link_many'] = 'liens profonds';
$language['homeLadder_note'] = 'Description de %1$s à %2$s caractères. Logo, horaires et SIRET en option.';
$language['homeLatest_title'] = 'Dernières fiches validées';
$language['homeLatest_all'] = 'Toutes les nouveautés';
$language['homeLatest_checked'] = 'Vérifiée le';
$language['homeLatest_empty'] = 'Aucune fiche validée pour l\'instant. La vôtre peut être la première.';
$language['homeCategories_title'] = 'Parcourir l\'annuaire par catégorie';
$language['homeCategories_all'] = 'Toutes les catégories';
$language['homeMap_title'] = 'Parcourir l\'annuaire par région';
$language['homeMap_all'] = 'Régions et départements';
$language['franceMap_label'] = 'Carte de France';
$language['franceMap_hint'] = 'Choisissez une zone sur la carte';
$language['franceMap_count_none'] = 'aucun site';
$language['franceMap_count_one'] = '1 site';
$language['franceMap_count_many'] = '%s sites';

// Emplacements publicitaires vendus à durée fixe (components/SponsoredAds.php, page /advertise)
$language['sponsored_tag'] = 'Sponsorisé';
$language['sponsored_label'] = 'Publicité';
$language['sponsored_free'] = 'Votre publicité ici';
$language['sponsored_free_category'] = 'Sponsorisez cette catégorie';
$language['sponsored_free_from'] = 'à partir de %s';
$language['sponsored_footer_link'] = 'Publicité';
$language['adSlot_home'] = 'Page d\'accueil';
$language['adSlot_home_desc'] = 'Un encart sous les catégories, vu par les visiteurs de l\'accueil.';
$language['adSlot_category'] = 'Toutes les catégories';
$language['adSlot_category_desc'] = 'Un encart en haut de la liste des sites, dans chaque catégorie.';
$language['adSlot_site'] = 'Fiches des sites';
$language['adSlot_site_desc'] = 'Un encart sur la fiche de chaque site de l\'annuaire.';
$language['adSlot_categorySponsor'] = 'Sponsor d\'une catégorie';
$language['adSlot_categorySponsor_desc'] = 'Votre encart en tête de la catégorie de votre choix, seul sponsor de cette catégorie.';
$language['advertise_days_7'] = '1 semaine';
$language['advertise_days_30'] = '1 mois';
$language['advertise_days_90'] = '3 mois';
$language['advertise_title'] = 'Publicité';
$language['advertise_html_title'] = 'Publicité sur l\'annuaire : emplacements et prix';
$language['advertise_meta_description'] = 'Les emplacements publicitaires de l\'annuaire, leurs prix pour 1 semaine, 1 mois ou 3 mois, et leur disponibilité.';
$language['advertise_h1'] = 'Votre publicité sur l\'annuaire';
$language['advertise_lead'] = 'Un seul annonceur par emplacement. Vous choisissez la durée, vous payez en ligne, votre publicité part après relecture.';
$language['advertise_order'] = 'Réserver';
$language['advertise_busy'] = 'Réservé';
$language['advertise_free_on'] = 'Libre le %s';
$language['advertise_step1'] = 'Vous écrivez votre encart, ou vous envoyez votre bannière.';
$language['advertise_step2'] = 'Vous payez par carte ou par PayPal.';
$language['advertise_step3'] = 'Nous relisons. S\'il faut une retouche, vous corrigez votre publicité sans rien repayer. La durée achetée démarre à la mise en ligne.';
$language['advertise_order_html_title'] = 'Réserver un emplacement publicitaire';
$language['advertise_step_category'] = 'Catégorie';
$language['advertise_step_duration'] = 'Durée';
$language['advertise_step_ad'] = 'Votre publicité';
$language['advertise_step_method'] = 'Moyen de paiement';
$language['advertise_category_choose'] = 'Choisissez une catégorie';
$language['advertise_category_taken'] = 'déjà sponsorisée';
$language['advertise_format_text'] = 'Encart texte';
$language['advertise_format_image'] = 'Bannière image';
$language['advertise_field_title'] = 'Titre';
$language['advertise_field_text'] = 'Phrase d\'accroche';
$language['advertise_field_image'] = 'Bannière';
$language['advertise_field_image_help'] = 'PNG, JPG ou WebP, 1 Mo au plus. Une image plus grande que 970 x 250 pixels est réduite.';
$language['advertise_field_url'] = 'Adresse de destination';
$language['advertise_preview'] = 'Aperçu';
$language['advertise_consent'] = 'Je demande la diffusion de ma publicité dès sa validation. Une fois en ligne, je ne peux plus me rétracter. Si une retouche m\'est demandée, je corrige ma publicité sans rien repayer. Si elle est refusée pour de bon, je suis remboursé.';
$language['advertise_after'] = 'Le lien de votre publicité porte la mention « sponsored », demandée par les moteurs de recherche pour un lien payé.';
$language['advertise_back'] = 'Voir les emplacements';
$language['advertise_payment_item'] = 'publicité, %s, %s';
$language['advertise_error_choice'] = 'Choisissez une durée et un moyen de paiement.';
$language['advertise_error_busy'] = 'Cet emplacement vient d\'être réservé. Choisissez-en un autre, ou revenez quand il sera libre.';
$language['advertise_error_title'] = 'Donnez un titre à votre publicité, en 60 caractères au plus.';
$language['advertise_error_text'] = 'La phrase d\'accroche est limitée à 140 caractères.';
$language['advertise_error_url'] = 'L\'adresse de destination doit commencer par http:// ou https://.';
$language['advertise_error_category'] = 'Choisissez la catégorie à sponsoriser.';
$language['advertise_error_consent'] = 'Cochez la case d\'accord avant de payer.';
$language['advertise_error_gateway'] = 'Le service de paiement n\'a pas répondu. Aucun montant n\'a été prélevé. Réessayez dans quelques minutes.';
$language['advertise_error_cancelled'] = 'Paiement annulé. Aucun montant n\'a été prélevé.';
$language['advertise_error_image_missing'] = 'Joignez votre bannière.';
$language['advertise_error_image_big'] = 'La bannière dépasse 1 Mo.';
$language['advertise_error_image_upload'] = 'La bannière n\'a pas pu être enregistrée. Réessayez.';
$language['advertise_error_image_format'] = 'La bannière doit être une image PNG, JPG ou WebP.';
$language['advertise_error_image_small'] = 'La bannière est trop petite : 200 x 50 pixels au moins.';
$language['advertise_mine_title'] = 'Mes publicités';
$language['advertise_mine_empty'] = 'Vous n\'avez encore commandé aucune publicité.';
$language['advertise_paid'] = 'Paiement reçu. Votre publicité part en relecture : un e-mail vous préviendra de sa mise en ligne.';
$language['advertise_status_unpaid'] = 'Paiement non terminé';
$language['advertise_status_pending'] = 'En relecture';
$language['advertise_status_live'] = 'En ligne';
$language['advertise_status_refused'] = 'Refusée';
$language['advertise_status_expired'] = 'Terminée';
$language['advertise_status_cancelled'] = 'Retirée';
$language['advertise_until'] = 'jusqu\'au';
$language['advertise_refusal_reason'] = 'Raison du refus :';
$language['advertise_status_correction'] = 'À corriger';
$language['advertise_fix_reason'] = 'À corriger :';
$language['advertise_fix_button'] = 'Corriger ma publicité';
$language['advertise_edit_title'] = 'Corriger ma publicité';
$language['advertise_edit_lead'] = 'Votre emplacement vous reste réservé et vous n\'avez rien à repayer. Une fois corrigée, votre publicité repart en relecture.';
$language['advertise_edit_slot'] = 'Emplacement :';
$language['advertise_edit_submit'] = 'Renvoyer en relecture';
$language['advertise_fixed'] = 'Publicité corrigée. Elle repart en relecture : un e-mail vous préviendra de sa mise en ligne.';
$language['advertise_field_image_keep'] = 'Laissez ce champ vide pour garder votre bannière actuelle.';
$language['advertise_mail_admin_fixed_subject'] = 'Une publicité corrigée attend votre relecture';
$language['advertise_mail_admin_fixed_body'] = "Un annonceur vient de corriger sa publicité : %s\n\nPour la relire : %s";
$language['advertise_mail_admin_subject'] = 'Une publicité payée attend votre relecture';
$language['advertise_mail_admin_body'] = "Un annonceur vient de payer un emplacement publicitaire : %s\n\nPour la relire : %s";
$language['advertise_mail_admin_conflict'] = "Un annonceur vient de payer un emplacement publicitaire : %s\n\nAttention : son paiement est arrivé après la fin de la réservation, et une autre publicité occupe maintenant cet emplacement. Mettez-la en ligne à la fin de l'autre, ou remboursez-la.\n\nPour la relire : %s";
$language['advertise_promo_label'] = 'Promotion';
$language['advertise_promo_ends_on'] = 'Se termine le';
$language['advertise_promo_ends_in'] = 'Se termine dans';
$language['advertise_promo_units'] = 'j,h,min,s';
$language['advertise_struck_promo'] = 'Prix barré : le prix habituel, qui revient à la fin de la promotion.';
$language['advertise_struck_rate'] = 'Prix barré : la même durée payée au tarif d\'une semaine.';
$language['advertise_error_price'] = 'Les prix viennent de changer. Vérifiez le montant avant de payer.';
$language['advertise_payment_name'] = 'Emplacement publicitaire : %s, %s';
$language['advertise_payment_desc'] = 'Votre publicité est relue avant sa mise en ligne. La durée achetée démarre à ce moment. S\'il faut une retouche, vous la faites sans rien repayer.';
$language['menuMenuheader_admin'] = 'Administration';
$language['menuMenuheader_moderation'] = 'Modération';
$language['payment_loading_button'] = 'Un instant';
$language['payment_loading'] = 'Ouverture de la page de paiement sécurisée';
$language['payment_continue'] = 'Continuer';
$language['payment_item_title'] = 'Offre %s';
$language['homeRandom_title'] = 'Au hasard dans l\'annuaire';
$language['includesFooter_pitch'] = 'Annuaire de sites web classés par catégorie.';
$language['includesFooter_directory'] = 'Annuaire';
$language['includesFooter_follow'] = 'Suivre l\'annuaire sur les réseaux sociaux';
$language['includesFooter_webmasters'] = 'Webmasters';
$language['includesFooter_terms'] = 'Conditions d\'utilisation';
$language['includesFooter_legal'] = 'Mentions légales';
$language['includesFooter_about'] = 'À propos';
$language['llms_all_categories'] = 'Toutes les catégories';
$language['llms_news'] = 'Derniers sites ajoutés';
$language['llms_geo'] = 'Sites par localité (pays, régions, départements)';
$language['llms_top_rank'] = 'Sites classés par note de qualité, de 1 à 5 étoiles';
$language['llms_partners'] = 'Partenaires';
$language['llms_submit'] = 'Inscrire un site dans l\'annuaire';
$language['llms_about'] = 'À propos : qui édite l\'annuaire et comment les fiches sont relues';
$language['llms_contact'] = 'Contact';
$language['llms_legal'] = 'Mentions légales';
$language['llms_pages'] = 'Pages utiles';
$language['llms_latest'] = 'Dernières fiches publiées';
$language['llms_sitemap'] = 'Toutes les pages indexées :';
$language['siteCategory_neighbours'] = 'Rubriques voisines';
$language['categoryList_subcategories'] = 'Rubriques de cette catégorie';
$language['includesFooter_partners'] = 'Partenaires';
$language['includesFooter_guides'] = 'Guides';
$language['includesFooter_blog'] = 'Blog';
$language['includesFooter_articles'] = 'Articles invités';
$language['includesFooter_credit'] = 'Basé sur Arfooo, de Guillaume Hocine et Adrian Galewski.';

// Statistiques, badge, avis vérifiés, offres et paiement
$language['webmasterStats_html_title'] = 'Statistiques de ma fiche';
$language['webmasterStats_arbo'] = 'Statistiques';
$language['webmasterStats_kicker'] = 'Statistiques et badge';
$language['webmasterStats_see_listing'] = 'Voir la fiche';
$language['webmasterStats_not_validated'] = 'Votre fiche attend la validation. Les compteurs démarrent dès sa mise en ligne.';
$language['webmasterStats_last30'] = 'Les 30 derniers jours';
$language['webmasterStats_views'] = 'Vues de la fiche';
$language['webmasterStats_views_help'] = 'Visiteurs qui ont ouvert votre fiche, une fois par jour chacun. Les robots ne comptent pas.';
$language['webmasterStats_clicks'] = 'Clics vers votre site';
$language['webmasterStats_clicks_help'] = 'Visiteurs partis de l\'annuaire vers votre site.';
$language['webmasterStats_referrals'] = 'Visiteurs envoyés';
$language['webmasterStats_referrals_help'] = 'Visiteurs arrivés sur l\'annuaire depuis votre site, par le badge ou un autre lien.';
$language['webmasterStats_alltime'] = 'Depuis l\'inscription';
$language['webmasterStats_views_short'] = 'vues';
$language['webmasterStats_clicks_short'] = 'clics';
$language['webmasterStats_referrals_short'] = 'visiteurs envoyés';
$language['webmasterStats_12months'] = 'Mois par mois';
$language['webmasterStats_chart_label'] = 'Graphique des 12 derniers mois : vues, clics et visiteurs envoyés';
$language['webmasterStats_month'] = 'Mois';
$language['webmasterStats_months'] = 'janv.,févr.,mars,avr.,mai,juin,juil.,août,sept.,oct.,nov.,déc.';
$language['webmasterStats_badge_title'] = 'Votre badge';
$language['webmasterStats_badge_intro'] = 'Copiez ce code et collez-le dans le pied de page de votre site. Le badge mène vers votre fiche.';
$language['webmasterStats_badge_light'] = 'Pour un fond clair';
$language['webmasterStats_badge_dark'] = 'Pour un fond sombre';
$language['webmasterStats_copy'] = 'Copier le code';
$language['webmasterStats_copied'] = 'Code copié';
$language['webmasterStats_badge_why'] = 'Chaque visiteur qui clique sur le badge compte dans vos visiteurs envoyés et fait monter votre site dans le classement des sites qui nous envoient le plus de monde. Le badge reste facultatif.';
$language['webmasterStats_badge_after_validation'] = 'Le badge sera disponible dès que votre fiche sera validée.';
$language['badge_line1'] = 'Site validé sur';
$language['badge_line1_directory'] = 'Référencé sur';
$language['badge_line1_support'] = 'Je soutiens';
$language['sf_badge_style'] = 'Texte du badge';
$language['sf_badge_title'] = 'Notre badge sur votre accueil';
$language['sf_badge_optional'] = 'Facultatif';
$language['sf_badge_lead'] = 'Posez l\'un de ces badges sur la page d\'accueil de votre site : il montre que le site est bien à vous, et votre fiche passe en tête de la file de validation, juste après les offres payantes. L\'annuaire le cherche lui-même quand vous envoyez la fiche.';
$language['sf_badge_light'] = 'Version claire';
$language['sf_badge_dark'] = 'Version sombre';
$language['sf_badge_copy'] = 'Copier le code';
$language['sf_badge_copied'] = 'Code copié';
$language['sf_badge_check'] = 'Vérifier mon accueil';
$language['sf_badge_checking'] = 'Vérification...';
$language['sf_badge_found'] = 'Badge trouvé sur votre accueil : votre fiche passera en priorité.';
$language['sf_badge_missing'] = 'Badge pas encore trouvé sur votre accueil. Vous pouvez aussi envoyer la fiche sans lui.';
$language['sf_badge_blocked'] = 'Votre hébergeur bloque mon robot de vérification. Laissez le badge en place et envoyez votre fiche : je le vérifierai moi-même.';
$language['sf_badge_no_url'] = 'Indiquez d\'abord l\'adresse de votre site, en haut du formulaire.';
$language['webmasterManage_stats'] = 'Statistiques et badge';
$language['webmasterManage_change_password'] = 'Changer le mot de passe';
$language['webmasterManage_choose_password'] = 'Choisir un mot de passe';
$language['webmasterManage_stats_note'] = 'Chiffres des 30 derniers jours. Le détail mois par mois et le badge sont dans « Statistiques et badge ».';
$language['webmasterManage_empty'] = 'Vous n\'avez encore inscrit aucun site.';
$language['siteDetails_comments'] = 'Avis';
$language['siteDetails_write_comment'] = 'Laisser un avis';
$language['siteDetails_vote_btn'] = 'Laisser un avis';
$language['review_saved'] = 'Merci. Votre avis sera publié après relecture.';
$language['review_error_login'] = 'Connectez-vous pour laisser un avis.';
$language['review_error_owner'] = 'Vous ne pouvez pas donner un avis sur votre propre site.';
$language['review_error_done'] = 'Vous avez déjà laissé un avis sur ce site. Un seul avis par compte.';
$language['review_error_name'] = 'Indiquez un prénom ou un pseudo de 40 caractères au plus.';
$language['review_error_rating'] = 'Choisissez une note de 1 à 5 étoiles.';
$language['review_error_short'] = 'Votre avis est trop court : 40 caractères au moins. Dites ce que vous avez fait sur ce site et ce que vous en avez pensé.';
$language['review_error_long'] = 'Votre avis est trop long : 2 000 caractères au plus.';
$language['review_intro'] = 'Votre avis est lié à votre compte et relu avant publication. Un seul avis par site.';
$language['review_name'] = 'Prénom ou pseudo affiché';
$language['review_name_help'] = 'Votre adresse e-mail n\'est jamais affichée.';
$language['review_text'] = 'Votre avis';
$language['review_text_help'] = '40 caractères au moins. Racontez ce que vous y avez cherché, acheté ou lu.';
$language['review_login_needed'] = 'Pour laisser un avis, connectez-vous. Pas encore de compte ? Il se crée en une minute sur la même page.';
$language['review_login_why'] = 'Un compte par personne : c\'est ce qui bloque les faux avis.';
$language['review_verified'] = 'Avis vérifié';
$language['webmasterChooseSiteType_html_title'] = 'Inscrire mon site : offres gratuite et payantes';
$language['webmasterChooseSiteType_meta_description'] = 'Inscrivez votre site gratuitement, ou choisissez une offre payante pour une validation plus rapide et une meilleure place.';
$language['webmasterChooseSiteType_arbo'] = 'Offres';
$language['webmasterChooseSiteType_h1'] = 'Inscrire mon site';
$language['offer_lead'] = 'L\'inscription est gratuite. Les offres payantes font passer votre fiche plus vite et la placent mieux. Les liens, eux, sont les mêmes pour tout le monde.';
$language['offer_free_name'] = 'Gratuit';
$language['offer_validation'] = 'Validation sous %d h';
$language['offer_validation_days'] = 'Validation sous %d jours';
$language['offer_free_pitch'] = 'Une fiche complète, relue par un humain, avec les mêmes liens que les offres payantes.';
$language['offer_privilege_pitch'] = 'Votre fiche passe en priorité : validée sous %1$d h et placée devant les fiches gratuites.';
$language['offer_privilege_pitch_nodelay'] = 'Votre fiche passe en priorité et se place devant les fiches gratuites.';
$language['offer_vip_pitch'] = 'Tout %3$s, plus %2$d jours à la une sur l\'accueil et en tête de votre catégorie.';
$language['offer_vip_pitch_nofeature'] = 'Tout %3$s, avec l\'offre VIP.';
$language['offer_pro_pitch'] = 'L\'offre la plus complète : tout ce que comprend l\'offre VIP.';
$language['offer_free_cta'] = 'Inscrire gratuitement';
$language['offer_paid_cta'] = 'Choisir %s';
$language['offer_once'] = 'une seule fois';
$language['offer_most_chosen'] = 'Notre conseil';
$language['offer_included'] = 'Inclus';
$language['offer_not_included'] = 'Non inclus';
$language['offer_row_description'] = 'Description de %s à %s caractères';
$language['offer_row_description_max'] = 'Description jusqu\'à %s caractères';
$language['offer_row_links'] = 'Liens profonds selon la longueur : 1, 2 ou 3 à partir de %s caractères';
$language['offer_row_dofollow'] = 'Lien dofollow, aucun lien retour demandé';
$language['offer_row_lifetime'] = 'Fiche modifiable à vie';
$language['offer_row_stats'] = 'Statistiques et badge';
$language['offer_row_priority'] = 'Placée devant les fiches gratuites';
$language['offer_row_proofreading'] = 'Fautes corrigées par le modérateur';
$language['offer_row_featured'] = 'À la une pendant %d jours';
$language['offer_row_sensitive'] = 'Thèmes rencontre, tchat et voyance acceptés';
$language['offer_note_links_title'] = 'Pourquoi les liens ne sont pas payants ?';
$language['offer_note_links'] = 'Google demande de signaler les liens achetés. Ici vous payez la rapidité et la place, jamais le lien : votre lien garde la même valeur, quelle que soit l\'offre.';
$language['offer_note_refusal'] = 'Payer ne garantit pas l\'acceptation : la fiche doit respecter les conditions de l\'annuaire.';
$language['offer_note_payment'] = 'Paiement unique par carte bancaire ou PayPal, sur la page sécurisée de Stripe ou de PayPal. L\'annuaire ne voit jamais votre numéro de carte.';
$language['offer_featured_badge'] = 'À la une';
$language['homeFeatured_title'] = 'À la une';
$language['homeFeatured_how'] = 'Mettre mon site à la une';
$language['selectPaymentOptions_html_title'] = 'Payer mon offre';
$language['selectPaymentOptions_meta_description'] = 'Choisissez votre offre et votre moyen de paiement.';
$language['selectPaymentOptions_arbo'] = 'Paiement';
$language['selectPaymentOptions_h1'] = 'Payer mon offre';
$language['payment_item_name'] = 'offre %s';
$language['payment_error_gateway'] = 'Le service de paiement n\'a pas répondu. Aucun montant n\'a été prélevé. Réessayez dans quelques minutes.';
$language['payment_error_cancelled'] = 'Paiement annulé. Aucun montant n\'a été prélevé.';
$language['payment_error_unconfirmed'] = 'Le service n\'a pas confirmé le paiement. Si un montant a été prélevé, écrivez-nous depuis la page contact.';
$language['payment_error_choice'] = 'Choisissez une offre et un moyen de paiement.';
$language['payment_unused'] = 'Vous avez déjà payé une offre que vous n\'avez pas encore utilisée.';
$language['payment_unused_continue'] = 'Inscrire mon site avec cette offre';
$language['payment_none_available'] = 'Le paiement en ligne n\'est pas encore ouvert. Vous pouvez inscrire votre site gratuitement.';
$language['payment_step_offer'] = '1. Votre offre';
$language['payment_step_method'] = '2. Moyen de paiement';
$language['payment_choose_offer'] = 'Choisissez votre offre';
$language['payment_summary'] = 'Votre commande';
$language['payment_once'] = 'Paiement unique, sans abonnement';
$language['payment_pay_with'] = 'Payer avec';
$language['payment_secure'] = 'Paiement sécurisé : vos coordonnées bancaires ne passent jamais par l\'annuaire.';
$language['payment_compare'] = 'Comparer les offres';
$language['payment_method_card'] = 'Carte bancaire';
$language['payment_method_card_desc'] = 'Sur la page sécurisée de Stripe.';
$language['payment_method_paypal_desc'] = 'Avec votre compte PayPal, ou une carte sans compte.';
$language['payment_test_mode'] = 'Mode test : aucun vrai paiement';
$language['payment_after'] = 'Après le paiement, vous revenez ici pour remplir votre fiche.';
$language['payment_go'] = 'Payer et continuer';

$language['webmasterManage_h1'] = 'Mon espace';
$language['webmasterManage_arbo'] = 'Mon espace';
$language['webmasterManage_add_website'] = 'Inscrire un site';
$language['webmasterManage_go'] = 'Voir la fiche';

// Corrections, refus définitif, validation automatique
$language['webmasterManage_refused'] = 'Non retenue';
$language['webmasterManage_to_fix'] = 'À corriger';
$language['webmasterManage_fix_intro'] = 'Une modification et votre fiche peut être publiée :';
$language['webmasterManage_fix_cta'] = 'Corriger ma fiche';
$language['webmasterManage_refused_intro'] = 'Ce site ne peut pas être publié dans l\'annuaire :';
$language['offer_free_pitch_checked'] = 'Une fiche complète, vérifiée avant publication, avec les mêmes liens que les offres payantes.';
$language['homeHero_fact_checked'] = 'Fiches vérifiées avant publication';
$language['autoval_block_status'] = 'La fiche n\'est plus en attente.';
$language['autoval_block_disabled'] = 'La validation automatique est coupée pour cette offre.';
$language['autoval_block_unpaid'] = 'Paiement non confirmé.';
$language['autoval_block_banned'] = 'Le domaine figure dans la liste des sites refusés.';
$language['autoval_block_duplicate'] = 'Contenu signalé comme copié.';
$language['autoval_block_http'] = 'Le site répond avec une erreur HTTP %d.';
$language['autoval_block_pending'] = 'Une modification attend la modération.';
$language['autoval_block_quality'] = 'Contrôle de la description :';

$language['rss_news_title'] = '%s : les dernières fiches validées';
$language['rss_news_description'] = 'Les sites validés le plus récemment dans l\'annuaire.';

$language['Your site was submitted again.'] = 'Votre fiche est enregistrée. Elle revient chez le modérateur.';

// Remboursement et accord de non-remboursement
$language['offer_note_no_refund'] = 'Le paiement rémunère l\'examen de votre fiche par le modérateur : il reste acquis, même si la fiche est refusée. Si une correction vous est demandée, vous gardez votre offre et modifiez votre fiche jusqu\'à ce qu\'elle soit acceptée.';
$language['offer_note_refund'] = 'Payer ne garantit pas l\'acceptation. Si votre fiche est refusée définitivement, le paiement vous est remboursé.';
$language['payment_no_refund_consent'] = 'Je comprends que le paiement rémunère l\'examen de ma fiche et qu\'il n\'est pas remboursé si elle est refusée. Je demande que l\'examen commence tout de suite et je renonce à mon droit de rétractation une fois l\'examen effectué.';
$language['payment_error_consent'] = 'Cochez la case d\'accord avant de payer.';
// Accélérer la validation d'un site déjà proposé (components/SpeedUp.php)
$language['speedUp_h1'] = 'Validation en moins de %d h';
$language['speedUp_go'] = 'Payer';
$language['speedUp_done'] = 'C\'est réglé : votre site passe en tête de la file, avec une réponse en moins de %d h.';
$language['speedUp_unavailable'] = 'Ce lien ne sert plus : il a expiré, ou ce site n\'est plus en attente.';
$language['speedUp_already_validated'] = 'Bonne nouvelle : ce site est déjà validé.';
$language['speedUp_manage'] = 'Voir mes sites';
$language['refund_email_done'] = 'Votre paiement de %s vous est remboursé sur le moyen de paiement utilisé.';

$language['terms_refund_no'] = 'Le paiement n\'est pas remboursé, y compris si la fiche est refusée. Avant de payer, vous demandez que l\'examen commence tout de suite et vous renoncez à votre droit de rétractation une fois l\'examen effectué (article L221-28 du Code de la consommation).';
$language['terms_refund_yes'] = 'Si votre fiche payante est refusée définitivement, le paiement vous est remboursé sur le moyen de paiement utilisé.';

// Protection anti-spam des formulaires (remplace le captcha image)
$language['The anti-robot check is still running. Wait a few seconds, then send the form again.'] = 'La vérification anti-robot est encore en cours. Attendez quelques secondes, puis envoyez à nouveau le formulaire.';
$language['Disposable email addresses are not accepted. Please use your usual address.'] = 'Les adresses e-mail jetables ne sont pas acceptées. Utilisez votre adresse habituelle.';
$language['Your message could not be sent. Please try again later.'] = 'Votre message n\'a pas pu être envoyé : l\'annuaire n\'arrive pas à expédier ses e-mails en ce moment. Réessayez plus tard.';
$language['contact_saved_not_sent'] = 'Votre message n\'a pas pu partir par e-mail : l\'annuaire n\'arrive pas à expédier ses messages en ce moment. Une copie est gardée sur l\'annuaire pour son administrateur, et votre texte reste dans le formulaire si vous voulez réessayer plus tard.';
$language['javascript_config_email_not_acceptable'] = 'Cette adresse ne peut pas être utilisée : elle a déjà un compte, elle est bannie, ou c\'est une adresse jetable.';
$language['infoUseCondition_antispam_title'] = 'Protection contre les robots';
$language['infoUseCondition_antispam_text'] = 'Pour protéger ses formulaires contre les robots, ce site utilise Cloudflare Turnstile. Quand vous ouvrez un formulaire, Cloudflare reçoit des informations techniques sur votre navigateur, dont votre adresse IP, pour vérifier que vous n\'êtes pas un robot. Le détail figure dans';
$language['infoUseCondition_antispam_link'] = 'l\'avenant de confidentialité de Turnstile';

// Textes demandés par leur phrase anglaise (menus, flux RSS, photos, e-mail du mot de passe oublié)
$language['Members area management'] = 'Espace webmaster';
$language['Change password'] = 'Changer de mot de passe';
$language['Keywords'] = 'Mots-clés';
$language['Keywords, starting with'] = 'Mots-clés commençant par';
$language['Category'] = 'Catégorie';
$language['Site'] = 'Site';
$language['Alt text has been updated'] = 'Texte de remplacement enregistré';
$language['You can go in your administration for further informations.'] = ' Les détails sont dans l\'administration.';

// Textes des scripts (fenêtres de message, boutons, contrôles de saisie), servis par /javascript/config
$language['javascript_config_new_password_sent'] = 'Un e-mail vient de partir à votre adresse. Il contient un lien, valable une heure, pour choisir un nouveau mot de passe.';
$language['javascript_config_please_enter_your_name'] = 'Indiquez votre nom';
$language['javascript_config_button_ok'] = 'OK';
$language['javascript_config_button_cancel'] = 'Annuler';
$language['javascript_config_button_yes'] = 'Oui';
$language['javascript_config_changes_saved'] = 'Modifications enregistrées';
$language['javascript_config_change_saved'] = 'Modification enregistrée';
$language['javascript_config_confirm_delete'] = 'Confirmez-vous la suppression ?';
$language['javascript_config_please_enter_keyword'] = 'Saisissez un mot-clé';
$language['javascript_config_keyword_exists'] = 'Ce mot-clé existe déjà';

// Revendication d'une fiche ajoutée par l'annuaire (12/2026, components/SiteClaim.php)
$language['claim_banner_title'] = 'C\'est votre site ?';
$language['claim_banner_text'] = 'Cette fiche a été ajoutée par l\'annuaire. Revendiquez-la pour la modifier, ajouter vos coordonnées et obtenir un lien suivi vers votre site.';
$language['claim_banner_button'] = 'Revendiquer cette fiche';
$language['claim_badge'] = 'Fiche non revendiquée';
$language['claim_html_title'] = 'Revendiquer une fiche';
$language['claim_arbo'] = 'Revendiquer une fiche';
$language['claim_kicker'] = 'Revendiquer cette fiche';
$language['claim_intro'] = 'Prouvez que ce site est le vôtre avec l\'un des trois moyens ci-dessous. Le code affiché ne marche que pour cette fiche et pour votre compte. Une fois la preuve trouvée, la fiche passe sur votre compte et vous pouvez la modifier.';
$language['claim_meta_title'] = '1. Une balise dans votre page d\'accueil';
$language['claim_meta_text'] = 'Copiez cette ligne dans la partie &lt;head&gt; de votre page d\'accueil, mettez la page en ligne, puis cliquez sur Vérifier. Vous pourrez la retirer ensuite.';
$language['claim_file_title'] = '2. Un fichier à la racine de votre site';
$language['claim_file_text'] = 'Créez à la racine de votre site un fichier nommé %s qui contient le code ci-dessous, puis cliquez sur Vérifier.';
$language['claim_email_title'] = '3. Un e-mail à une adresse de votre domaine';
$language['claim_email_text'] = 'Donnez une adresse qui se termine par %s. Nous y envoyons un lien, valable 48 heures : cliquez dessus en restant connecté à ce compte.';
$language['claim_email_label'] = 'Adresse e-mail de votre domaine';
$language['claim_email_send'] = 'Recevoir le lien';
$language['claim_check'] = 'Vérifier';
$language['claim_help'] = 'Un souci, ou pas d\'accès à votre site ? Écrivez-nous par la page Contact en donnant l\'adresse de la fiche.';
$language['claim_r_notfound'] = 'La preuve n\'a pas été trouvée sur votre site. Vérifiez que la page ou le fichier est bien en ligne (un cache peut retarder la mise à jour de quelques minutes), puis réessayez.';
$language['claim_r_badEmail'] = 'Cette adresse ne convient pas : elle doit se terminer par %s.';
$language['claim_r_sent'] = 'Lien envoyé. Ouvrez l\'e-mail et cliquez sur le lien en restant connecté à ce compte. Pensez à regarder dans les indésirables.';
$language['claim_r_notSent'] = 'L\'e-mail n\'a pas pu partir. Réessayez dans quelques minutes, ou choisissez la balise ou le fichier.';
$language['claim_done'] = 'C\'est fait : cette fiche est maintenant sur votre compte, et son lien vers votre site est suivi.';
$language['claim_done_edit'] = 'Compléter ma fiche';
$language['claim_email_subject'] = 'Revendication de la fiche %s';
$language['claim_email_body'] = 'Quelqu\'un a demandé à revendiquer la fiche « %s » avec cette adresse. Si c\'est vous, cliquez sur le lien ci-dessous dans les %d heures, en restant connecté au compte qui a fait la demande.';
$language['claim_email_button'] = 'Confirmer que ce site est le mien';
$language['claim_email_ignore'] = 'Ce n\'est pas vous ? Ignorez ce message : rien ne change sans ce clic.';
$language['claim_admin_subject'] = 'Fiche revendiquée : %s';
$language['claim_admin_body'] = 'La fiche « %s » (%s) vient d\'être revendiquée par le compte %s, preuve : %s. Son lien est maintenant suivi.';
$language['claim_admin_link'] = 'Ouvrir l\'administration';
$language['claim_method_meta'] = 'balise dans la page d\'accueil';
$language['claim_method_file'] = 'fichier à la racine du site';
$language['claim_method_email'] = 'lien reçu à une adresse du domaine';

if ($languageName == 'English')
{
	foreach ($language as $key => $val)
	{
		if ($val == '')
			$language[$key] = $key;
	}
}
?>