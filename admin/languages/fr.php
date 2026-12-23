<?php
/**
 * Super Arfooo - textes de l'administration, en français (Super Webmaster, licence Creative Commons BY 4.0).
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


/* Admin Texts */

// all
// Deux-points entre un libellé et sa valeur (espace avant en français, pas en anglais)
$language['punct_colon'] = ' : ';
$language['Management'] = 'Gestion';
$language['Do you really want to delete it?'] = 'Confirmez-vous la suppression ?';
$language['button_save'] = 'Enregistrer';
$language['button_delete'] = 'Supprimer';
$language['button_create'] = 'Créer';
$language['button_edit'] = 'Modifier';
$language['button_start'] = 'Commencer';
$language['button_pause'] = 'Pause';
$language['button_resume'] = 'Reprendre';
$language['button_stop'] = 'Arrêter';
$language['link_edit'] = 'Modifier';
$language['link_delete'] = 'Supprimer';
$language['link_save'] = 'Enregistrer';
$language['link_ban'] = 'Bannir';
$language['link_unban'] = 'Débannir';
$language['Website'] = 'Site';
$language['Websites'] = 'Sites';
$language['On'] = 'Oui';
$language['Off'] = 'Non';
$language['Yes'] = 'Oui';
$language['No'] = 'Non';
$language['The site was successfully submitted.'] = 'Le site a été enregistré.';
$language['HEADER - BANNER'] = 'EN-TÊTE ET BANNIÈRE';
$language['HORIZONTAL MENU'] = 'MENU HORIZONTAL';
$language['Left menu'] = 'Menu de gauche';
$language['Right menu'] = 'Menu de droite';
$language['Root'] = 'Racine';
$language['FOOTER'] = 'PIED DE PAGE';
$language['adCriteria_none'] = 'Aucune publicité';


//// --> template/templateName/ad/
// editCriteria.tpl
$language['adEditCriteria_html_title'] = 'Publicité : modifier un critère';
$language['adEditCriteria_h1'] = 'Publicité : modifier un critère';
$language['adEditCriteria_criteria_name'] = 'Nom du critère';
$language['adEditCriteria_form_title1'] = 'Code HTML et JavaScript';
$language['adEditCriteria_form_desc1'] = 'Le code fourni par votre régie publicitaire, avec le HTML qui l\'entoure si besoin.';

// in.tpl
$language['adIn_html_title'] = 'Publicité sur la page';
$language['adIn_h1'] = 'Publicité sur la page';
$language['adIn_h2'] = 'Emplacements de la page';
$language['adPageName_news'] = 'Nouveautés';
$language['adPageName_topHits'] = 'Les plus visités';
$language['adPageName_topNotes'] = 'Les mieux notés';
$language['adPageName_topRank'] = 'Top qualité';
$language['adPageName_topReferrers'] = 'Meilleurs référents';
$language['adPageName_search'] = 'Résultats de recherche';
$language['adPageName_contact'] = 'Contact';
$language['adPageName_error404'] = 'Introuvable (404)';
$language['adPageName_allcategories'] = 'Toutes les catégories';
$language['adIn_activate'] = 'Afficher de la publicité';

// index.tpl
$language['adIndex_html_title'] = 'Publicité';
$language['adIndex_h1'] = 'Publicité';
$language['adIndex_desc1'] = 'D\'ici, vous réglez la publicité de ces pages :';
$language['adIndex_desc2'] = 'accueil, nouveautés, mots-clés (liste des mots et liste des sites), classements, résultats de recherche.';
$language['adIndex_desc3'] = 'La publicité d\'une catégorie, d\'un site ou d\'un mot-clé se règle sur sa propre page.';
$language['adIndex_h2'] = 'Critères existants';
$language['adIndex_criteria_name'] = 'Nom du critère';
$language['adIndex_form_title1'] = 'Code HTML et JavaScript';
$language['adIndex_form_desc1'] = 'Le code fourni par votre régie publicitaire, avec le HTML qui l\'entoure si besoin.';
$language['adIndex_h2_create'] = 'Créer un critère';


//// --> template/templateName/ad/pages/
// all
$language['adPagesAll_activate_ad'] = 'Afficher de la publicité';

// index.tpl
$language['adPagesIndex_html_title'] = 'Publicité sur la page d\'accueil';
$language['adPagesIndex_h1'] = 'Publicité sur la page d\'accueil';
$language['adPagesIndex_h2'] = 'Emplacements de la page d\'accueil';
$language['adPagesIndex_directory_title'] = 'Titre de l\'annuaire';
$language['adPagesIndex_category'] = 'Catégorie';
$language['adPagesIndex_random_websites'] = 'Sites tirés au hasard';
$language['adPagesIndex_directory_description'] = 'Description de l\'annuaire';

// predefineCategory.tpl
$language['predefineCategory_html_title'] = 'Publicité par défaut dans les catégories';
$language['predefineCategory_h1'] = 'Publicité par défaut dans les catégories';
$language['predefineCategory_desc1'] = 'Ce réglage fixe la place de la publicité pour toutes les catégories à la fois.';
$language['predefineCategory_desc2'] = 'Mettez-le en service : la publicité s\'affichera dans toutes les catégories, y compris celles que vous créerez plus tard.';
$language['predefineCategory_desc3'] = 'Pour une catégorie à part, ouvrez-la : vous pourrez y déplacer la publicité ou la couper.';
$language['predefineCategory_desc4'] = 'Si ce réglage est en service pour les catégories et pour les sites, le couper dans une catégorie coupe aussi la publicité sur les fiches de tous ses sites.';
$language['predefineCategory_desc5'] = 'C\'est le moyen le plus rapide de retirer la publicité des thèmes que certaines régies refusent, comme les jeux d\'argent ou les sites pour adultes.';
$language['predefineCategory_category'] = 'Catégorie';
$language['predefineCategory_category_description'] = 'Texte de présentation de la catégorie, s\'il y en a un';

// predefineKeyword.tpl
$language['predefineKeyword_html_title'] = 'Publicité par défaut dans les mots-clés';
$language['predefineKeyword_h1'] = 'Publicité par défaut dans les mots-clés';
$language['predefineKeyword_websites_list'] = 'Liste des sites';
$language['predefineKeyword_desc1'] = 'Ce réglage fixe la place de la publicité pour tous les mots-clés à la fois, sur la liste des mots comme sur la liste des sites.';
$language['predefineKeyword_desc2'] = 'Mettez-le en service : la publicité s\'affichera pour tous les mots-clés, y compris ceux que vous créerez plus tard.';
$language['predefineKeyword_desc3'] = 'Pour un mot-clé à part, ouvrez-le : vous pourrez y déplacer la publicité ou la couper.';
$language['predefineKeyword_desc4'] = 'C\'est le moyen le plus rapide de retirer la publicité des thèmes que certaines régies refusent, comme les jeux d\'argent ou les sites pour adultes.';
$language['predefineKeyword_keywords'] = 'Mots-clés';
$language['predefineKeyword_words_list'] = 'Liste des mots';

// predefineSite.tpl
$language['predefineSite_html_title'] = 'Publicité par défaut sur les fiches des sites';
$language['predefineSite_h1'] = 'Publicité par défaut sur les fiches des sites';
$language['predefineSite_desc1'] = 'Ce réglage fixe la place de la publicité pour toutes les fiches à la fois.';
$language['predefineSite_desc2'] = 'Mettez-le en service : la publicité s\'affichera sur toutes les fiches, y compris celles des sites ajoutés plus tard.';
$language['predefineSite_desc3'] = 'Pour un site à part, ouvrez sa fiche : vous pourrez y déplacer la publicité ou la couper.';
$language['predefineSite_desc4'] = 'Si ce réglage est en service pour les catégories et pour les sites, le couper dans une catégorie coupe aussi la publicité sur les fiches de tous ses sites.';
$language['predefineSite_desc5'] = 'C\'est le moyen le plus rapide de retirer la publicité des thèmes que certaines régies refusent, comme les jeux d\'argent ou les sites pour adultes.';
$language['predefineSite_website_title'] = 'Titre du site';
$language['predefineSite_website_info'] = 'Présentation du site';
$language['predefineSite_website_rss'] = 'Flux RSS du site';
$language['predefineSite_google'] = 'Indicateurs du site';
$language['predefineSite_company'] = 'Coordonnées de l\'entreprise';
$language['predefineSite_category'] = 'Sites de la même catégorie';

// predefineTag.tpl
$language['predefineTag_html_title'] = 'Publicité par défaut sur les pages de tags';
$language['predefineTag_h1'] = 'Publicité par défaut sur les pages de tags';
$language['predefineTag_desc1'] = 'Ce réglage fixe la place de la publicité pour tous les tags à la fois.';
$language['predefineTag_desc2'] = 'Mettez-le en service : la publicité s\'affichera pour tous les tags, y compris ceux qui apparaîtront plus tard.';
$language['predefineTag_desc3'] = 'Pour un tag à part, ouvrez-le : vous pourrez y déplacer la publicité ou la couper.';
$language['predefineTag_desc4'] = 'C\'est le moyen le plus rapide de retirer la publicité des thèmes que certaines régies refusent, comme les jeux d\'argent ou les sites pour adultes.';
$language['predefineTag_tags'] = 'Tags';
$language['predefineTag_tag_name'] = 'Nom du tag';


//// --> template/templateName/campaign/
// filter.tpl
$language['campaignFilter_html_title'] = 'Suivre ses campagnes (e-mails et autres)';
$language['campaignFilter_arbo'] = 'Suivi des campagnes';
$language['campaignFilter_h1'] = 'Suivre ses campagnes (e-mails et autres)';
$language['campaignFilter_desc1'] = 'Les adresses de l\'annuaire acceptent déjà les paramètres de suivi (utm_source, gclid, fbclid...) : une page appelée avec eux s\'ouvre normalement.';
$language['campaignFilter_desc2'] = 'Vous n\'avez donc rien à déclarer ici. Cette page vient de l\'ancien Arfooo et sera retirée.';
$language['campaignFilter_desc3'] = 'Attention : l\'annuaire ajoute lui-même le point d\'interrogation.';
$language['campaignFilter_desc4'] = 'N\'écrivez donc jamais de point d\'interrogation au début d\'un filtre.';
$language['campaignFilter_desc5'] = 'Exemple :';
$language['campaignFilter_desc6'] = 'Filtre accepté : utm_source=newsletter&utm_medium=email&utm_campaign=newsletter777';
$language['campaignFilter_desc7'] = 'Filtre refusé : ?utm_source=newsletter&utm_medium=email&utm_campaign=newsletter777';
$language['campaignFilter_add_filters'] = 'Ajouter des filtres';
$language['campaignFilter_remove_filters'] = 'Supprimer des filtres';
$language['campaignFilter_filters'] = 'Filtres';
$language['campaignFilter_add'] = 'Ajouter';
$language['campaignFilter_remove'] = 'Supprimer';


//// --> template/templateName/category/
// edit.tpl
$language['categoryEdit_html_title'] = 'Modifier la catégorie';
$language['categoryEdit_h1'] = 'Modifier la catégorie';
$language['categoryEdit_parent_category'] = 'Catégorie parente';
$language['categoryEdit_category_name'] = 'Nom de la catégorie';
$language['categoryEdit_category_name_en'] = 'Nom anglais de la catégorie';
$language['categoryEdit_category_title'] = 'Titre de la page (balise title, facultatif)';
$language['categoryEdit_nav'] = 'Nom dans le fil d\'Ariane (facultatif)';
$language['categoryEdit_tag_h1'] = 'Titre affiché dans la page, balise &lt;h1&gt; (facultatif)';
$language['categoryEdit_meta'] = 'Description de la page (meta description, facultatif)';
$language['categoryEdit_possible_sub'] = 'Inscriptions permises dans cette catégorie';
$language['categoryEdit_forbidden'] = 'Catégorie masquée des listes';
$language['categoryEdit_forbidden_desc'] = 'Ses sites n\'apparaissent ni dans les classements, ni dans les nouveautés, ni dans la recherche, ni dans le tirage au hasard de l\'accueil.';
$language['categoryEdit_category_image'] = 'Image de la catégorie';
$language['categoryEdit_category_image_desc'] = 'L\'image affichée à côté du nom de la catégorie.';
$language['categoryEdit_text_description'] = 'Texte de présentation de la catégorie (facultatif)';
$language['categoryEdit_text_description_desc'] = 'Un texte propre à la catégorie donne aux moteurs de recherche autre chose qu\'une liste de liens. Il s\'affiche sous le titre ; ce que vous écrivez après une ligne [suite] s\'affiche sous la liste des sites.';
$language['categoryEdit_add_new_fields'] = 'Ajouter un champ';
$language['categoryEdit_field_name'] = 'Nom du champ';
$language['categoryEdit_select_type_field'] = 'Type du champ';
$language['categoryEdit_type_text'] = 'Texte court';
$language['categoryEdit_type_textarea'] = 'Texte long';
$language['categoryEdit_type_radio'] = 'Choix unique (boutons)';
$language['categoryEdit_type_check'] = 'Cases à cocher';
$language['categoryEdit_type_select'] = 'Liste déroulante';
$language['categoryEdit_type_range'] = 'Intervalle';
$language['categoryEdit_type_url'] = 'URL';
$language['categoryEdit_type_file'] = 'Fichier';
$language['categoryEdit_mandatory_field'] = 'Champ obligatoire';
$language['categoryEdit_suffix'] = 'Suffixe (facultatif)';
$language['categoryEdit_anchor'] = 'Texte du lien';
$language['categoryEdit_nofollow'] = 'Nofollow';
$language['categoryEdit_extensions'] = 'Types de fichier acceptés';
$language['categoryEdit_extensions_desc'] = 'Les extensions acceptées, séparées par des virgules. Exemple : odt, zip, txt, doc, xls, pdf';
$language['categoryEdit_maxSize'] = 'Poids maximum';
$language['categoryEdit_maxSize_desc'] = 'Poids maximum du fichier, en Ko';
$language['categoryEdit_field_description'] = 'Aide affichée pour ce champ (facultatif)';
$language['categoryEdit_field_description_desc'] = 'Elle apparaît quand la souris passe sur le pictogramme placé à côté du champ.';
$language['categoryEdit_add_new_option'] = 'Ajouter une option';
$language['categoryEdit_quick_add'] = 'Ajout rapide';
$language['categoryEdit_quick_add_desc'] = 'Pour saisir beaucoup d\'options d\'un coup : une option par ligne, puis le bouton Ajouter, avant de créer le champ.';
$language['categoryEdit_button_add'] = 'Ajouter';
$language['categoryEdit_option'] = 'Option';
$language['categoryEdit_button_create_field'] = 'Créer le champ';
$language['categoryEdit_organization'] = 'Ordre des champs et présence dans la recherche';
$language['categoryEdit_th_name'] = 'Nom';
$language['categoryEdit_th_type'] = 'Type';
$language['categoryEdit_th_desc'] = 'Description';
$language['categoryEdit_th_search'] = 'Dans la recherche avancée';
$language['categoryEdit_th_mandatory'] = 'Obligatoire';
$language['categoryEdit_th_management'] = 'Actions';

// index.tpl
$language['categoryIndex_html_title'] = 'Catégories et sites';
$language['categoryIndex_h1'] = 'Catégories et sites';
$language['categoryIndex_th_categories'] = 'Nom de la catégorie';
$language['categoryIndex_th_sub'] = 'Inscriptions permises';
$language['categoryIndex_th_management'] = 'Actions';
$language['categoryIndex_create_category'] = 'Créer une catégorie';
$language['categoryIndex_create_subcategory_in'] = 'Créer une sous-catégorie dans';
$language['categoryIndex_websites_in_category'] = 'Sites de la catégorie';
$language['categoryIndex_th_websites'] = 'Titre du site';
$language['categoryIndex_th_banned'] = 'Site banni';
$language['categoryIndex_th_backlink'] = 'Lien retour';
$language['categoryIndex_add_website_in'] = 'Ajouter un site dans';
$language['categoryIndex_general_information'] = 'Présentation du site';
$language['categoryIndex_website_language'] = 'Langue du site';
$language['categoryIndex_select_website_language'] = 'Choisissez la langue du site';
$language['categoryIndex_webmaster'] = 'Webmaster';
$language['categoryIndex_admin'] = 'Administrateur';
$language['categoryIndex_name'] = 'Nom';
$language['categoryIndex_email'] = 'Adresse e-mail';
$language['categoryIndex_website_title'] = 'Titre du site';
$language['categoryIndex_website_adress'] = 'Adresse du site';
$language['categoryIndex_button_metas'] = 'Remplir depuis le site';
$language['categoryIndex_rss_feed_title'] = 'Titre du flux RSS';
$language['categoryIndex_rss_feed_url'] = 'Adresse du flux RSS';
$language['categoryIndex_backlink_adress'] = 'Adresse de la page qui porte le lien retour';
$language['categoryIndex_website_description'] = 'Description';
$language['categoryIndex_website_description_html_text'] = 'Texte seul';
$language['categoryIndex_website_description_html_admin'] = 'HTML (administrateur)';
$language['categoryIndex_website_description_characters'] = 'caractères';
$language['categoryIndex_photos'] = 'Photos';
$language['categoryIndex_add_photos'] = 'Ajouter des photos';
$language['categoryIndex_new_fields'] = 'Champs supplémentaires';
$language['categoryIndex_keywords'] = 'Mots-clés';
$language['categoryIndex_keyword'] = 'Mot-clé';
$language['categoryIndex_select_keyword'] = 'Choisissez un mot-clé';
$language['categoryIndex_company_information'] = 'Coordonnées de l\'entreprise';
$language['categoryIndex_adress'] = 'Adresse';
$language['categoryIndex_postal_code'] = 'Code postal';
$language['categoryIndex_city'] = 'Ville';
$language['categoryIndex_country'] = 'Pays';
$language['categoryIndex_phone'] = 'Téléphone';
$language['categoryIndex_fax'] = 'Fax';
$language['categoryIndex_others_info'] = 'Autres réglages de la fiche';
$language['categoryIndex_priority'] = 'Rang de priorité';
$language['categoryIndex_checking'] = 'Contrôle du site en cours...';
$language['categoryIndex_advertisement_in'] = 'Publicité dans';
$language['categoryIndex_predefine_ad'] = 'Régler ici la place de la publicité';
$language['categoryIndex_predefine_ad_desc1'] = 'Si vous cochez cette option, les publicités sont mises en service d\'office.';
$language['categoryIndex_predefine_ad_desc2'] = 'Elles s\'affichent dans la catégorie et sur les fiches selon vos réglages.';
$language['categoryIndex_category_name'] = 'Nom de la catégorie';
$language['categoryIndex_category'] = 'Catégorie';
$language['categoryIndex_category_description'] = 'Texte de présentation de la catégorie, s\'il y en a un';
$language['categoryIndex_h2_predefine_in'] = 'Place de la publicité sur les fiches des sites de la catégorie';
$language['categoryIndex_predefine_position_ad'] = 'Régler ici la place de la publicité';
$language['categoryIndex_predefine_position_desc1'] = 'Si vous cochez cette option, les publicités sont mises en service d\'office.';
$language['categoryIndex_predefine_position_desc2'] = 'Un seul réglage vaut pour toutes les fiches de la catégorie. Pratique pour confier une catégorie particulière (sites pour adultes, casinos...) à une régie spécialisée.';
$language['categoryIndex_h2_predefine'] = 'Place de la publicité sur les fiches des sites';


//// --> template/templateName/comment/
// index.tpl
$language['commentIndex_html_title'] = 'Avis des visiteurs';
$language['commentIndex_h1'] = 'Avis des visiteurs';
$language['commentIndex_validated'] = 'Avis publiés';
$language['commentIndex_not_validated'] = 'Avis en attente';
$language['commentIndex_th_comment'] = 'Avis';
$language['commentIndex_th_website'] = 'Site';
$language['commentIndex_th_user'] = 'Auteur';
$language['commentIndex_th_date'] = 'Date';
$language['commentIndex_th_ip'] = 'Adresse IP';
$language['commentIndex_th_validated'] = 'Validé';
$language['commentIndex_th_management'] = 'Gestion';


//// --> template/templateName/extraField/
// edit.tpl
$language['extraFieldEdit_html_title'] = 'Modifier le champ supplémentaire';
$language['extraFieldEdit_h1'] = 'Modifier le champ supplémentaire';

// itemForm.tpl
$language['extraFieldItemForm_select_option'] = 'Choisissez une option';
$language['extraFieldItemForm_url'] = 'URL';
$language['extraFieldItemForm_anchor_text'] = 'Texte du lien';
$language['extraFieldItemForm_file'] = 'Fichier';
$language['extraFieldItemForm_file_title'] = 'Titre du fichier';


//// --> template/templateName/includes/
// footer.tpl & footerLogin.tpl
$language['includesFooter_powered'] = 'Propulsé par';
$language['includesFooter_by'] = 'de Pierre Billard';
$language['includesFooter_free'] = 'gratuit et open source, sous licence';
$language['includesFooter_license_url'] = 'https://creativecommons.org/licenses/by/4.0/deed.fr';
$language['includesFooter_forum'] = 'Forum des annuairistes';
$language['adminBrand_by'] = 'par';
$language['adminBrand_view_site'] = 'Voir l\'annuaire';
$language['adminBrand_forum'] = 'Forum d\'entraide';
$language['adminBrand_forum_title'] = 'Posez vos questions aux autres annuairistes sur le forum Super Arfooo';
$language['adminForum_url'] = 'https://forum.super-webmaster.com/';
$language['adminProduct_url'] = 'https://super-webmaster.com/annuaire/super-arfooo.php';
$language['adminGithub_url'] = 'https://github.com/pierrebillard/super-arfooo';
$language['includesFooter_generatedIn'] = 'Page générée en';
$language['includesFooter_queries'] = 'Requêtes';

// header.tpl
$language['includesHeader_language'] = 'fr';

// pageNavigation.tpl
$language['includesPageNavigation_pages'] = 'Pages';


//// --> template/templateName/keyword/
// edit.tpl
$language['keywordEdit_html_title'] = 'Modifier le mot-clé';
$language['keywordEdit_h1'] = 'Modifier le mot-clé';
$language['keywordEdit_name'] = 'Nom';
$language['keywordEdit_text_description'] = 'Texte de présentation du mot-clé (facultatif)';
$language['keywordEdit_text_description_desc'] = 'Un texte propre au mot-clé donne aux moteurs de recherche autre chose qu\'une liste de liens.';

// index.tpl
$language['keywordIndex_html_title'] = 'Mots-clés';
$language['keywordIndex_h1'] = 'Choisissez une lettre ou un chiffre pour voir ses mots-clés';
$language['keywordIndex_h2'] = 'Créer un mot-clé';

// letter.tpl
$language['keywordLetter_html_title'] = 'Mots-clés commençant par';
$language['keywordLetter_h2'] = 'Mots-clés commençant par';
$language['keywordLetter_th_name'] = 'Nom';
$language['keywordLetter_h2_ad'] = 'Publicité dans la liste des mots-clés commençant par';
$language['keywordLetter_keyword'] = 'Mot-clé';

// show.tpl
$language['keywordShow_html_title'] = 'Sites du mot-clé';
$language['keywordShow_meta_description'] = 'Sites du mot-clé';
$language['keywordShow_arbo'] = 'Sites du mot-clé';
$language['keywordShow_h1'] = 'Sites du mot-clé';
$language['keywordShow_th_banned'] = 'Site banni';
$language['keywordShow_h2_ad'] = 'Publicité sur la page du mot-clé';
$language['keywordShow_predefine_ad'] = 'Régler ici la place de la publicité';
$language['keywordShow_predefine_ad_desc1'] = 'Si vous cochez cette option, les publicités sont mises en service d\'office.';
$language['keywordShow_predefine_ad_desc2'] = 'Elles s\'affichent sur la page du mot-clé selon vos réglages.';


//// --> template/templateName/main/
// index.tpl
$language['admin404_html_title'] = 'Élément introuvable';
$language['admin404_h1'] = 'Cet élément n\'existe pas ou plus';
$language['admin404_desc'] = 'La catégorie, la fiche ou la page demandée a peut-être été supprimée, ou le lien est ancien.';
$language['admin404_back'] = 'Retour à l\'accueil de l\'administration';
$language['mainIndex_html_title'] = 'Tableau de bord';
$language['mainIndex_h1'] = 'Bienvenue sur Super Arfooo';
$language['mainIndex_desc1'] = 'Super Arfooo est Arfooo remis à niveau pour le PHP d\'aujourd\'hui. Il est gratuit et open source.';
$language['mainIndex_desc2'] = 'Il est maintenu par Super Webmaster, qui publie aussi des outils gratuits pour webmasters sur';
$language['mainIndex_forum_title'] = 'Sur le forum Super Arfooo, les annuairistes se rencontrent et s\'entraident.';
$language['mainIndex_forum_text'] = 'Posez vos questions, partagez vos astuces et suivez les nouvelles versions.';
$language['mainIndex_forum_button'] = 'Aller sur le forum';
$language['mainIndex_steps_title'] = 'Premiers pas';
$language['mainIndex_steps_of'] = 'sur';
$language['mainIndex_steps_intro'] = 'Votre annuaire est installé. Voici ce qu\'il reste à régler avant de l\'ouvrir aux webmasters. Chaque ligne se coche seule quand c\'est fait.';
$language['mainIndex_step_appearance'] = 'Choisir le nom affiché et l\'apparence';
$language['mainIndex_step_hint_appearance'] = 'Logo, couleurs et nom en haut des pages, dans Réglages > Apparence.';
$language['mainIndex_step_legal'] = 'Écrire les mentions légales';
$language['mainIndex_step_hint_legal'] = 'Réglages > Mentions légales. Un modèle à compléter vous attend.';
$language['mainIndex_step_description'] = 'Écrire la description de l\'annuaire';
$language['mainIndex_step_hint_description'] = 'Le texte d\'accueil : à qui s\'adresse l\'annuaire et quels sites il accepte.';
$language['mainIndex_step_email'] = 'Régler l\'envoi des e-mails';
$language['mainIndex_step_hint_email'] = 'Adresse d\'expédition ou serveur SMTP, puis un e-mail d\'essai.';
$language['mainIndex_step_categories'] = 'Ranger les catégories';
$language['mainIndex_step_hint_categories'] = 'Gardez celles qui vous servent, renommez-les, ajoutez les vôtres. Cliquez sur « C\'est fait » ensuite.';
$language['mainIndex_step_antispam'] = 'Ajouter les clés anti-robot';
$language['mainIndex_step_hint_antispam'] = 'Cloudflare Turnstile, gratuit, protège vos formulaires sans gêner vos visiteurs.';
$language['mainIndex_step_done'] = 'Fait';
$language['mainIndex_step_mark_done'] = 'C\'est fait';
$language['mainIndex_steps_hide'] = 'Masquer cette liste';
$language['mainIndex_turnstile_title'] = 'Protégez vos formulaires avec Cloudflare Turnstile';
$language['mainIndex_turnstile_text'] = 'Le champ piège arrête déjà les robots les plus simples. Turnstile arrête les autres, gratuitement et sans rien demander à vos visiteurs. Comptez dix minutes : un compte Cloudflare, deux clés à copier, un clic pour l\'activer.';
$language['mainIndex_turnstile_button'] = 'Ajouter les clés';
$language['mainIndex_unsent_one'] = '1 message de contact n\'a pas pu partir';
$language['mainIndex_unsent_many'] = 'messages de contact n\'ont pas pu partir';
$language['mainIndex_unsent_text'] = 'Votre annuaire n\'a pas réussi à vous les envoyer par e-mail. Une copie est gardée : lisez-les et répondez à leurs auteurs.';
$language['mainIndex_unsent_button'] = 'Lire les messages';
$language['mainIndex_th_stats'] = 'Statistiques';
$language['mainIndex_th_value'] = 'Valeur';
$language['mainIndex_referenced'] = 'Sites publiés';
$language['mainIndex_pending'] = 'Sites en attente';
$language['mainIndex_rejected'] = 'Sites refusés';
$language['mainIndex_banned'] = 'Sites bannis';
$language['mainIndex_keywords'] = 'Mots-clés';
$language['mainIndex_categories'] = 'Catégories';
$language['mainIndex_open'] = 'Annuaire ouvert depuis le';
$language['mainIndex_webmasters'] = 'Webmasters';
$language['mainIndex_version'] = 'Version de l\'annuaire';
$language['mainIndex_db'] = 'Taille de la base de données';
$language['mainIndex_reset_part'] = 'Opérations de maintenance';
$language['mainIndex_run'] = 'Lancer';
$language['mainIndex_reset_hits'] = 'Remettre les clics à zéro';
$language['mainIndex_reset_hits_desc'] = 'Efface les clics comptés vers les sites, donc le classement des plus visités.';
$language['mainIndex_reset_referrers'] = 'Remettre les référents à zéro';
$language['mainIndex_reset_referrers_desc'] = 'Efface le compte des visiteurs que chaque site a envoyés à l\'annuaire.';
$language['mainIndex_clear_cache'] = 'Vider le cache';
$language['mainIndex_clear_cache_desc'] = 'Efface les gabarits compilés et les requêtes gardées en cache.';
$language['mainIndex_clear_cache_pr'] = 'Vider le cache des scores de qualité et des informations';
$language['mainIndex_clear_cache_pr_desc'] = 'Permet de vider le cache des scores de qualité et des informations associées';
$language['mainIndex_recalc_quality'] = 'Recalculer les scores de qualité';
$language['mainIndex_recalc_quality_desc'] = 'Recalcule le score de qualité (1-10) de tous les sites validés, basé sur les visites (40%), notes (30%), referrers (20%) et commentaires (10%)';
$language['mainIndex_url'] = 'Recalculer les adresses des catégories';
$language['mainIndex_url_desc'] = 'À lancer après la création d\'une sous-catégorie si vos adresses reprennent les catégories parentes (exemple.com/categorie/sous-categorie/). Sinon l\'adresse de la nouvelle sous-catégorie reste courte (exemple.com/sous-categorie/).';
$language['mainIndex_reset_category_order'] = 'Ranger les catégories par ordre alphabétique';
$language['mainIndex_reset_category_order_desc'] = 'Range les catégories et leurs sous-catégories de A à Z.';

// logIn.tpl
$language['mainLogIn_html_title'] = 'Connexion à l\'administration';
$language['mainLogIn_login'] = 'Identifiant';
$language['mainLogIn_pass'] = 'Mot de passe';
$language['mainLogIn_button_login'] = 'Se connecter';
$language['mainLogIn_forgot_pass'] = 'Mot de passe oublié ?';
$language['mainLogIn_error'] = 'Identifiant ou mot de passe incorrect.';

// lostPassword.tpl
$language['lostPassword_html_title'] = 'Mot de passe oublié';
$language['lostPassword_desc'] = 'Saisissez l\'adresse e-mail de votre compte : nous y enverrons un lien pour choisir un nouveau mot de passe.';
$language['lostPassword_email'] = 'Adresse e-mail';
$language['lostPassword_button'] = 'Recevoir le lien';
$language['lostPassword_sent'] = 'Si cette adresse est celle d\'un compte, un e-mail vient de partir. Il contient un lien valable une heure pour choisir un nouveau mot de passe.';
$language['lostPassword_failed'] = 'L\'e-mail n\'a pas pu partir : l\'annuaire n\'arrive pas à expédier ses messages. Votre mot de passe n\'a pas changé.';
$language['lostPassword_back'] = 'Retour à la connexion';
$language['Choose a new password'] = 'Choisissez un nouveau mot de passe';
$language['A new password was requested for your account. Open this link to choose it:'] = 'Un nouveau mot de passe a été demandé pour votre compte. Ouvrez ce lien pour le choisir :';
$language['This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.'] = 'Ce lien sert une seule fois, pendant une heure. Si la demande ne vient pas de vous, ignorez cet e-mail : votre mot de passe ne change pas.';


//// --> template/templateName/memu/
// /menuheader/menuheader.tpl
$language['menuMenuHeader_directory'] = 'Annuaire';
$language['menuMenuHeader_settings'] = 'Réglages';
$language['menuMenuHeader_ad'] = 'Publicité';
$language['menuMenuHeader_users'] = 'Utilisateurs';
$language['menuMenuHeader_templates'] = 'Thèmes';
$language['menuMenuHeader_plugins'] = 'Plugins';
$language['menuMenuHeader_system'] = 'Système';

// /menuleft/login.tpl
$language['menuLeftLogIn_login'] = 'Connecté sous le compte';
$language['menuLeftLogIn_logout'] = 'Se déconnecter';

// /menuleft/menuleftAdsense.tpl
$language['menuLeftAd_criteria'] = 'Critères';
$language['menuLeftAd_manage_criteria'] = 'Critères';
$language['Manage criteria'] = 'Critères';
$language['Name of categorie'] = 'Nom de la catégorie';
$language['Delete Image'] = 'Supprimer l\'image';
$language['Do you really want to delete image?'] = 'Voulez-vous vraiment supprimer cette image ?';
$language['menuLeftAd_ad'] = 'Publicité';
$language['menuLeftAd_ad_index'] = 'Page d\'accueil';
$language['menuLeftAd_ad_news'] = 'Nouveautés';
$language['menuLeftAd_ad_top_hits'] = 'Les plus visités';
$language['menuLeftAd_ad_top_rating'] = 'Les mieux notés';
$language['menuLeftAd_ad_top_rank'] = 'Top qualité';
$language['menuLeftAd_ad_top_ref'] = 'Meilleurs référents';
$language['menuLeftAd_ad_search'] = 'Résultats de recherche';
$language['menuLeftAd_ad_contact'] = 'Page Contact';
$language['menuLeftAd_ad_404'] = 'Page introuvable (404)';
$language['menuLeftAd_ad_allcat'] = 'Publicité dans la page toutes les catégories';
$language['menuLeftAd_ad_predefine'] = 'Publicité par défaut';
$language['menuLeftAd_ad_predefine_cat'] = 'Catégories';
$language['menuLeftAd_ad_predefine_websites'] = 'Sites';
$language['menuLeftAd_ad_predefine_keywords'] = 'Mots-clés';
$language['menuLeftAd_ad_predefine_tags'] = 'Tags';

// /menuleft/menuleftIndex.tpl
$language['menuLeftIndex_site_cat'] = 'Sites et catégories';
$language['menuLeftIndex_pending'] = 'Sites en attente';
$language['menuLeftIndex_problem'] = 'Problèmes signalés';
$language['menuLeftIndex_error'] = 'Sites en erreur HTTP';
$language['menuLeftIndex_banned'] = 'Sites bannis';
$language['menuLeftIndex_search'] = 'Chercher un site';
$language['menuLeftIndex_keywords'] = 'Mots-clés';
$language['menuLeftIndex_manage_keywords'] = 'Gérer les mots-clés';
$language['menuLeftIndex_tags'] = 'Recherches fréquentes';
$language['menuLeftIndex_manage_tags'] = 'Gérer les tags';
$language['menuLeftIndex_referrers'] = 'Référents';
$language['menuLeftIndex_manage_referrers'] = 'Gérer les référents';
$language['menuLeftIndex_partners'] = 'Partenaires';
$language['menuLeftIndex_manage_partners'] = 'Gérer les partenaires';
$language['partnerIndex_h1'] = 'Partenaires';
$language['partnerEdit_h1'] = 'Modifier un partenaire';
$language['partnerIndex_desc'] = 'Un annuaire où vous inscrivez le vôtre demande souvent un lien retour : ajoutez-le ici, avec vos sites amis. Ils s\'affichent sur la page Partenaires de votre annuaire, reliée au pied de page. Sans partenaire visible, la page et le lien n\'existent pas.';
$language['partnerIndex_view'] = 'Voir la page Partenaires';
$language['partnerIndex_empty'] = 'Aucun partenaire pour l\'instant.';
$language['partnerIndex_add_h2'] = 'Ajouter un partenaire';
$language['partner_col_partner'] = 'Partenaire';
$language['partner_col_link'] = 'Lien';
$language['partner_col_position'] = 'Ordre';
$language['partner_col_state'] = 'État';
$language['partner_col_actions'] = 'Actions';
$language['partner_name'] = 'Texte du lien';
$language['partner_name_help'] = 'Facultatif si vous ajoutez une bannière. Le nom du site, ou le texte du lien exact que le partenaire vous demande.';
$language['partner_form_note'] = 'Remplissez au moins le texte du lien ou la bannière. Tout le reste est facultatif.';
$language['partner_url'] = 'Adresse';
$language['partner_url_help'] = 'Facultatif. Sans adresse, le partenaire s\'affiche sans lien.';
$language['partner_description'] = 'Présentation';
$language['partner_description_help'] = 'Facultatif, 300 caractères au plus. Une ou deux phrases sous le lien.';
$language['partner_image'] = 'Bannière';
$language['partner_image_help'] = 'Facultatif : une image (bouton 88x31, bannière 468x60...) fournie par le partenaire. Envoyez-la depuis votre ordinateur (JPG, PNG, GIF ou WebP, 5 Mo au plus ; un GIF animé reste animé), ou donnez son adresse si elle reste sur son site.';
$language['image_upload_label'] = 'ou envoyez une image :';
$language['partner_nofollow'] = 'Suivi du lien';
$language['partner_nofollow_label'] = 'Marquer le lien en nofollow';
$language['partner_nofollow_help'] = 'Laissez décoché pour un échange de liens : la plupart des annuaires vérifient que leur lien retour est suivi par les moteurs.';
$language['partner_active'] = 'Affichage';
$language['partner_active_label'] = 'Afficher sur la page Partenaires';
$language['partner_position'] = 'Ordre';
$language['partner_position_help'] = 'Le plus petit nombre passe en premier.';
$language['partner_button_add'] = 'Ajouter';
$language['partner_state_on'] = 'Visible';
$language['partner_state_off'] = 'Masqué';
$language['partner_hide'] = 'Masquer';
$language['partner_show'] = 'Afficher';
$language['partner_edit'] = 'Modifier';
$language['partner_delete'] = 'Retirer';
$language['partner_delete_confirm'] = 'Retirer ce partenaire de la liste ? Pour le cacher sans le perdre, utilisez plutôt « Masquer ».';
$language['partner_back'] = 'Retour à la liste des partenaires';
$language['partner_image_only'] = 'Bannière seule';
$language['partner_no_link'] = 'Sans lien';
$language['partner_notice_added'] = 'Partenaire ajouté.';
$language['partner_notice_saved'] = 'Partenaire enregistré.';
$language['partner_notice_deleted'] = 'Partenaire retiré.';
$language['partner_notice_display_saved'] = 'Emplacement des partenaires enregistré.';
$language['partner_display_title'] = 'Où afficher vos partenaires ?';
$language['partner_display_page'] = 'Sur une page dédiée (/partenaires.html), reliée au pied de page';
$language['partner_display_home'] = 'En bas de la page d\'accueil';
$language['partner_display_both'] = 'Les deux : en bas de l\'accueil et sur la page dédiée';
$language['partner_error_name'] = 'Le texte du lien fait 100 caractères au plus.';
$language['partner_error_empty'] = 'Donnez au moins un texte de lien ou une bannière : sinon, rien ne s\'afficherait sur la page Partenaires.';
$language['partner_error_url'] = 'L\'adresse du partenaire n\'est pas valable : laissez le champ vide, ou donnez une adresse complète. Exemple : https://www.exemple.fr/';
$language['partner_error_image_file'] = 'L\'image envoyée est refusée : il faut un fichier JPG, PNG, GIF ou WebP de 5 Mo au plus.';
$language['partner_error_image'] = 'L\'adresse de la bannière n\'est pas valable : laissez le champ vide ou donnez l\'adresse complète de l\'image.';
$language['partner_error_token'] = 'Le formulaire a expiré. Rechargez la page et recommencez.';
$language['menuLeftIndex_guides'] = 'Guides, blog et articles';
$language['menuLeftIndex_manage_guides'] = 'Gérer les guides';
$language['menuLeftIndex_manage_blog'] = 'Blog';
$language['menuLeftIndex_manage_articles'] = 'Articles invités';
$language['blogAdmin_h1'] = 'Blog';
$language['blogAdmin_add_h1'] = 'Nouveau billet';
$language['blogAdmin_edit_h1'] = 'Modifier un billet';
$language['blogAdmin_desc'] = 'Les nouvelles de l\'annuaire et les conseils de votre équipe : nouvelles rubriques, sites remarquables, coulisses. Chaque billet a sa page sur /blog/, rangée dans la liste du blog, reliée au pied de page et au menu, et ajoutée au plan du site. Rien ne s\'affiche tant qu\'aucun billet n\'est publié.';
$language['blogAdmin_add'] = 'Écrire un billet';
$language['blogAdmin_view'] = 'Voir le blog';
$language['blogAdmin_empty'] = 'Aucun billet pour l\'instant.';
$language['blogAdmin_col'] = 'Billet';
$language['blogAdmin_active_label'] = 'Publier ce billet';
$language['blogAdmin_button_add'] = 'Enregistrer le billet';
$language['blogAdmin_view_published'] = 'Voir le billet en ligne';
$language['blogAdmin_back'] = 'Retour à la liste des billets';
$language['articleAdmin_h1'] = 'Articles invités';
$language['articleAdmin_add_h1'] = 'Nouvel article invité';
$language['articleAdmin_edit_h1'] = 'Modifier un article invité';
$language['articleAdmin_desc'] = 'Les articles écrits par vos partenaires, par exemple ceux qu\'on vous commande sur une plateforme de netlinking. Chaque article a sa page sur /articles/, signée « Article invité · en partenariat avec » le nom du partenaire, rangée dans la liste des articles, reliée au pied de page et ajoutée au plan du site. Ses liens restent suivis par les moteurs. Collez le texte tel que vous l\'avez reçu, ajoutez ses images, puis donnez l\'adresse de la page à la plateforme.';
$language['articleAdmin_add'] = 'Publier un article invité';
$language['articleAdmin_view'] = 'Voir la page Articles';
$language['articleAdmin_empty'] = 'Aucun article invité pour l\'instant.';
$language['articleAdmin_col'] = 'Article';
$language['articleAdmin_active_label'] = 'Publier cet article';
$language['articleAdmin_button_add'] = 'Enregistrer l\'article';
$language['articleAdmin_view_published'] = 'Voir l\'article en ligne';
$language['articleAdmin_back'] = 'Retour à la liste des articles';
$language['guideAdmin_col_partner'] = 'Partenaire';
$language['guide_content_images'] = 'Images du texte';
$language['guide_content_image_label'] = 'Image';
$language['guide_content_images_help'] = 'Facultatif : jusqu\'à trois images (JPG, PNG, GIF ou WebP, 5 Mo au plus). Elles sont ajoutées à la fin du texte à l\'enregistrement ; déplacez-les ensuite avec l\'éditeur (couper, coller) et donnez à chacune un texte de remplacement (bouton Image).';
$language['guide_partner_name'] = 'Partenaire';
$language['guide_partner_name_help'] = 'Nom affiché sous le titre : « Article invité · en partenariat avec » ce nom. 100 caractères au plus.';
$language['guide_partner_url'] = 'Site du partenaire';
$language['guide_partner_url_help'] = 'Adresse de son site (https://...). Elle n\'est pas affichée : elle sert aux données lues par Google, qui présentent le partenaire comme auteur.';
$language['guide_internal_note'] = 'Note interne';
$language['guide_internal_note_help'] = 'Facultatif, jamais affiché sur le site : plateforme, numéro de commande, prix, date promise.';
$language['guide_error_partner_name'] = 'Le nom du partenaire est obligatoire pour un article invité.';
$language['guide_error_partner_url'] = 'L\'adresse du site du partenaire n\'est pas valable : donnez son adresse complète (https://...).';
$language['guideIndex_h1'] = 'Guides';
$language['guideAdd_h1'] = 'Nouveau guide';
$language['guideEdit_h1'] = 'Modifier un guide';
$language['guideIndex_desc'] = 'Publiez ici des articles utiles à vos visiteurs : comment choisir un artisan, préparer un déménagement, comparer des offres. Chaque guide a sa page, rangée dans la liste Guides, reliée au pied de page et ajoutée au plan du site. Un guide naît en brouillon : personne ne le voit tant que vous ne l\'avez pas publié.';
$language['guideIndex_add'] = 'Écrire un guide';
$language['guideIndex_view'] = 'Voir la page Guides';
$language['guideIndex_empty'] = 'Aucun guide pour l\'instant.';
$language['guide_col_guide'] = 'Guide';
$language['guide_col_state'] = 'État';
$language['guide_col_published'] = 'Publié le';
$language['guide_col_updated'] = 'Modifié le';
$language['guide_col_actions'] = 'Actions';
$language['guide_title'] = 'Titre';
$language['guide_title_help'] = 'Le titre de la page et de l\'onglet du navigateur, repris par les moteurs de recherche. 160 caractères au plus ; autour de 60, il s\'affiche en entier dans Google.';
$language['guide_slug'] = 'Adresse';
$language['guide_slug_help'] = 'Proposée d\'après le titre : minuscules sans accents, chiffres et tirets. Vous pouvez la raccourcir.';
$language['guide_slug_help_edit'] = 'Changer l\'adresse d\'un guide publié casse les liens qui pointent déjà vers lui : à éviter une fois le guide en ligne.';
$language['guide_intro'] = 'Chapô';
$language['guide_intro_help'] = 'Facultatif, 600 caractères au plus. Deux ou trois phrases en gras sous le titre, reprises dans la liste des guides.';
$language['guide_content'] = 'Texte';
$language['guide_content_help'] = 'Découpez le texte avec des intertitres (menu Format : Titre 2, puis Titre 3 pour une sous-partie). Scripts, vidéos intégrées et formulaires sont retirés à l\'enregistrement.';
$language['guide_meta'] = 'Description pour les moteurs';
$language['guide_meta_help'] = 'Facultatif, 300 caractères au plus (Google en montre environ 155). Vide : le début du chapô sert de description.';
$language['guide_image'] = 'Image';
$language['guide_image_help'] = 'Facultatif : une image envoyée depuis votre ordinateur (JPG et PNG sont convertis en WebP, plus légers), ou son adresse (https://... ou /uploads/...), affichée sous le chapô et montrée par les réseaux sociaux quand on partage le guide. Largeur conseillée : 1200 pixels.';
$language['guide_author'] = 'Auteur';
$language['guide_author_help'] = 'Facultatif : le nom affiché sous le titre. Vide : le guide est signé du nom de l\'annuaire.';
$language['guide_active'] = 'Publication';
$language['guide_active_label'] = 'Publier ce guide';
$language['guide_active_help'] = 'Décoché : brouillon, invisible des visiteurs et des moteurs.';
$language['guide_date'] = 'Date de publication';
$language['guide_date_help'] = 'Vide : le jour de la première publication. Affichée sur le guide.';
$language['guide_position'] = 'Ordre';
$language['guide_position_help'] = 'Le plus petit nombre passe en premier dans la liste ; à égalité, le plus récent d\'abord. Laissez 0 pour un classement par date.';
$language['guide_button_add'] = 'Enregistrer le guide';
$language['guide_state_on'] = 'Publié';
$language['guide_state_off'] = 'Brouillon';
$language['guide_publish'] = 'Publier';
$language['guide_unpublish'] = 'Repasser en brouillon';
$language['guide_edit'] = 'Modifier';
$language['guide_view'] = 'Voir';
$language['guide_view_published'] = 'Voir le guide en ligne';
$language['guide_delete'] = 'Supprimer';
$language['guide_delete_confirm'] = 'Supprimer cette page pour de bon ? Son texte sera perdu. Pour la retirer du site sans la perdre, repassez-la plutôt en brouillon.';
$language['guide_back'] = 'Retour à la liste des guides';
$language['guide_notice_added'] = 'Enregistré.';
$language['guide_notice_saved'] = 'Enregistré.';
$language['guide_notice_draft'] = 'C\'est encore un brouillon : cochez la case Publication pour le mettre en ligne.';
$language['guide_notice_published'] = 'Publié.';
$language['guide_notice_unpublished'] = 'Repassé en brouillon : plus visible sur le site.';
$language['guide_notice_deleted'] = 'Supprimé.';
$language['guide_error_title'] = 'Le titre est obligatoire (160 caractères au plus).';
$language['guide_error_slug'] = 'L\'adresse ne peut contenir que des lettres sans accents, des chiffres et des tirets.';
$language['guide_error_slug_taken'] = 'Une autre page (guide, billet ou article) a déjà cette adresse : choisissez-en une autre.';
$language['guide_error_content'] = 'Le texte est vide.';
$language['guide_error_image_file'] = 'L\'image envoyée est refusée : il faut un fichier JPG, PNG, GIF ou WebP de 5 Mo au plus.';
$language['guide_error_image'] = 'L\'adresse de l\'image n\'est pas valable : laissez le champ vide, ou donnez l\'adresse complète (https://...) ou un chemin sur l\'annuaire (/uploads/...).';
$language['guide_error_date'] = 'La date de publication n\'est pas valable.';
$language['guide_error_token'] = 'Le formulaire a expiré. Votre texte est conservé ci-dessous : enregistrez à nouveau.';
$language['menuLeftIndex_comments'] = 'Avis';
$language['menuLeftIndex_manage_comments'] = 'Gérer les avis';
$language['menuLeftIndex_contact'] = 'Contact';
$language['menuLeftIndex_contact_unsent'] = 'Messages non envoyés';
$language['contactUnsent_h1'] = 'Messages de contact non envoyés';
$language['contactUnsent_desc'] = 'Quand votre annuaire n\'arrive pas à vous envoyer un message de la page Contact par e-mail, il en garde une copie ici, du plus récent au plus ancien. Répondez à leurs auteurs par e-mail, puis effacez-les.';
$language['contactUnsent_mail_link'] = 'Vérifier l\'envoi des e-mails de l\'annuaire';
$language['contactUnsent_from'] = 'De';
$language['contactUnsent_no_title'] = 'Sans objet';
$language['contactUnsent_empty'] = 'Aucun message en attente : tous les messages de contact sont bien partis.';
$language['contactUnsent_clear'] = 'Tout effacer';
$language['contactUnsent_clear_confirm'] = 'Effacer tous ces messages ? Ils ne pourront pas être récupérés.';
$language['contactUnsent_cleared'] = 'Messages effacés.';
$language['menuLeftIndex_sitemap'] = 'Référencement';
$language['menuLeftIndex_generate_sitemap'] = 'Plan du site et moteurs';

// /menuleft/menuleftPlugins.tpl
$language['menuLeftPlugins_plugins'] = 'Plugins';
$language['menuLeftPlugins_manage_plugins'] = 'Gérer les plugins';

// /menuleft/menuleftSettings.tpl
$language['menuLeftSettings_settings'] = 'Réglages';
$language['menuLeftSettings_main_settings'] = 'Réglages généraux';
$language['menuLeftSettings_detail_page'] = 'Fiche d\'un site';
$language['menuLeftSettings_images_thumbs'] = 'Images, photos et captures';
$language['menuLeftSettings_submission'] = 'Inscription des sites';
$language['menuLeftSettings_html'] = 'HTML des descriptions';
$language['menuLeftSettings_emails'] = 'Envoi des e-mails';
$language['menuLeftSettings_stats'] = 'Statistiques';
$language['menuLeftSettings_searcher'] = 'Moteur de recherche';
$language['menuLeftSettings_cache'] = 'Cache et vitesse';
$language['menuLeftSettings_rss'] = 'Flux RSS';
$language['menuLeftSettings_text'] = 'Textes';
$language['menuLeftSettings_dir_desc'] = 'Description de l\'annuaire';
$language['menuLeftSettings_terms'] = 'Conditions d\'utilisation';
$language['menuLeftSettings_email'] = 'Modèles d\'e-mails';
$language['menuLeftSettings_pay_sys'] = 'Offres payantes';
$language['menuLeftSettings_pay_proc'] = 'Moyens de paiement';
$language['menuLeftSettings_manage_criteria'] = 'Contenu des offres';
$language['menuLeftSettings_campaign_tracking'] = 'Suivi des campagnes';
$language['menuLeftSettings_manage_filters'] = 'Gérer les filtres';

// /menuleft/menuleftSystem.tpl
$language['menuLeftSystem_version'] = 'Version';
$language['menuLeftSystem_check_updates'] = 'Vérifier les mises à jour';
$language['menuLeftSystem_data_php'] = 'Base de données et PHP';
$language['menuLeftSystem_optimize'] = 'Optimiser les tables';
$language['menuLeftSystem_save'] = 'Sauvegarder la base';
$language['menuLeftSystem_restore'] = 'Restaurer';
$language['menuLeftSystem_system'] = 'Système';
$language['menuLeftSystem_infos'] = 'État du serveur';
$language['menuLeftSystem_check'] = 'Contrôles et mises à jour';
$language['menuLeftSystem_update_thumbs'] = 'Refaire les captures des sites';
$language['menuLeftSystem_backlink'] = 'Vérifier les liens retour';


// /menuleft/menuleftTemplates.tpl
$language['menuLeftTemplates_templates'] = 'Thèmes';
$language['menuLeftTemplates_manage_templates'] = 'Gérer les thèmes';

// /menuleft/menuleftUsers.tpl
$language['menuLeftUsers_users'] = 'Utilisateurs';
$language['menuLeftUsers_change_pass'] = 'Changer de mot de passe';
$language['menuLeftUsers_admin'] = 'Administrateurs';
$language['menuLeftUsers_moderators'] = 'Modérateurs';
$language['menuLeftUsers_webmasters'] = 'Webmasters';
$language['menuLeftUsers_security'] = 'Sécurité';
$language['menuLeftUsers_ban_ip'] = 'Bannir des adresses IP';
$language['menuLeftUsers_ban_email'] = 'Bannir des adresses e-mail';
$language['menuLeftUsers_ban_website'] = 'Bannir des sites';
$language['menuLeftUsers_ban_tags'] = 'Bannir des tags';
$language['menuLeftUsers_newsletter'] = 'Newsletter';
$language['menuLeftUsers_send_newsletter'] = 'Envoyer la newsletter';
$language['menuLeftUsers_export_email'] = 'Exporter ou importer des adresses';


//// --> template/templateName/plugin/
// edit.tpl
$language['pluginEdit_html_title'] = 'Plugins';
$language['pluginEdit_h1'] = 'Détail du plugin';
$language['pluginEdit_h2'] = 'Fonctions du plugin';

// index.tpl
$language['pluginIndex_html_title'] = 'Plugins';
$language['pluginIndex_h1'] = 'Plugins installés';
$language['pluginIndex_th_name'] = 'Nom du plugin';


//// --> template/templateName/referrer/
// index.tpl
$language['referrerIndex_html_title'] = 'Sites référents';
$language['referrerIndex_h1'] = 'Sites référents';
$language['referrerIndex_desc1'] = 'Les sites qui envoient des visiteurs à l\'annuaire, avec leur compteur.';
$language['referrerIndex_th_name'] = 'Titre du site';
$language['referrerIndex_th_visitors'] = 'Visiteurs envoyés';
$language['referrerIndex_reset'] = 'Remettre à zéro';


//// --> template/templateName/setting/
// condition.tpl
$language['settingCondition_html_title'] = 'Conditions d\'utilisation';
$language['settingCondition_h1'] = 'Conditions d\'utilisation';
$language['settingCondition_desc'] = 'Le texte affiché sur la page Conditions d\'utilisation de votre annuaire.';
$language['settingCondition_terms'] = 'Conditions d\'utilisation';
$language['settingCondition_model_confirm'] = 'Remplacer le texte de l\'éditeur par le modèle ? Rien n\'est enregistré tant que vous ne cliquez pas sur « Enregistrer ».';
$language['settingCondition_model_button'] = 'Partir du modèle';
$language['settingCondition_model_help'] = 'Un modèle est fourni : il décrit ce que fait Super Arfooo (fiches, offres, données, cookies). Relisez-le et adaptez-le à votre annuaire, en particulier si vous ajoutez un outil de statistiques ou de publicité. Ce n\'est pas un avis juridique.';
$language['settingCondition_empty'] = 'Vos conditions d\'utilisation ne sont pas encore rédigées : la page publique l\'affiche à vos visiteurs. Partez du modèle ci-dessous, relisez-le et complétez-le.';
$language['settingCondition_saved'] = 'Texte enregistré.';
$language['menuLeftSettings_legal'] = 'Mentions légales';
$language['menuLeftSettings_about'] = 'À propos';
$language['settingAbout_html_title'] = 'À propos';
$language['settingAbout_h1'] = 'Page À propos';
$language['settingAbout_desc'] = 'Présentez qui est derrière l\'annuaire : l\'éditeur, son activité, la façon dont les fiches sont relues, ce que vous refusez, comment vous joindre. Google et les assistants d\'IA cherchent cette page pour savoir à qui ils ont affaire, et les visiteurs aussi.';
$language['settingAbout_text'] = 'Texte de la page';
$language['settingAbout_empty'] = 'La page n\'est pas encore rédigée : elle n\'existe pas et aucun lien n\'apparaît en pied de page. Elle s\'affiche dès que vous enregistrez un texte.';
$language['settingAbout_view'] = 'Voir la page';
$language['settingAbout_saved'] = 'Texte enregistré.';
$language['menuLeftSettings_contactPage'] = 'Page Contact';
$language['menuLeftSettings_partnerPage'] = 'Page Partenaires';
$language['settingPageText_contact_h1'] = 'Page Contact : encadré au-dessus du formulaire';
$language['settingPageText_partner_h1'] = 'Page Partenaires : texte sous la liste';
$language['settingPageText_contact_desc'] = 'Un encadré au-dessus du formulaire de contact : ce que vous proposez, sous quel délai vous répondez, ce qu\'il vaut mieux préciser dans le message. Laissez vide pour n\'afficher que le formulaire.';
$language['settingPageText_partner_desc'] = 'Un texte sous la liste des partenaires : les sites que vous acceptez, ce que vous attendez d\'un échange, comment le proposer. Laissez vide pour n\'afficher que la liste.';
$language['settingPageText_contact_closed'] = 'La page Contact est fermée (Configurations > Réglages) : le texte s\'affichera quand elle sera ouverte.';
$language['settingPageText_partner_closed'] = 'La page Partenaires n\'existe pas encore : elle apparaît dès qu\'un partenaire s\'affiche sur sa propre page (Annuaire > Partenaires). Le texte s\'y affichera.';
$language['settingPageText_text'] = 'Texte';
$language['settingPageText_saved'] = 'Texte enregistré.';
$language['settingPageText_view'] = 'Voir la page';
$language['settingIndex_share_image'] = 'Image de partage';
$language['settingIndex_share_image_desc'] = 'Adresse d\'une image de 1200 × 630 pixels, montrée quand une page est partagée sur Facebook, LinkedIn ou une messagerie. Vide : le logo. Annuaire en plusieurs langues : une autre image par langue dans Traductions, partie Réglages.';
$language['settingIndex_profiles'] = 'Profils officiels de l\'annuaire';
$language['settingIndex_profiles_desc'] = 'Une adresse par ligne : page Facebook, compte X, LinkedIn, fiche Google... Elles sont citées dans les données structurées de l\'accueil, ce qui aide Google et les IA à relier ces profils à votre annuaire.';
$language['settingIndex_empty_category_words'] = 'Catégorie vide gardée dans Google à partir de';
$language['settingIndex_empty_category_words_desc'] = 'Nombre de mots du texte de la catégorie (chapeau et texte du bas). Une catégorie sans site mais avec un vrai texte répond quand même à une recherche. 0 : une catégorie vide n\'est jamais indexée.';
$language['settingLegalNotice_html_title'] = 'Mentions légales';
$language['settingLegalNotice_h1'] = 'Mentions légales';
$language['settingLegalNotice_desc'] = 'Le texte de la page Mentions légales de votre annuaire : qui l\'édite, qui en est responsable, qui l\'héberge. En France, un site édité par une entreprise doit les afficher.';
$language['settingLegalNotice_text'] = 'Mentions légales';
$language['settingLegalNotice_model_help'] = 'Un modèle est fourni, avec l\'adresse de votre annuaire déjà remplie : remplacez chaque passage entre crochets par vos informations, puis enregistrez. Ce n\'est pas un avis juridique.';
$language['settingLegalNotice_model_button'] = 'Partir du modèle';
$language['settingLegalNotice_model_confirm'] = 'Remplacer le texte de l\'éditeur par le modèle ? Rien n\'est enregistré tant que vous ne cliquez pas sur « Enregistrer ».';
$language['settingLegalNotice_empty'] = 'Vos mentions légales ne sont pas encore rédigées : la page n\'existe pas et aucun lien n\'apparaît en pied de page. Elles s\'afficheront dès que vous aurez enregistré un texte.';
$language['settingLegalNotice_brackets'] = 'Il reste des passages entre crochets à remplacer dans le texte enregistré.';
$language['settingLegalNotice_view'] = 'Voir la page';
$language['settingLegalNotice_saved'] = 'Texte enregistré.';

// description.tpl
$language['settingDescription_html_title'] = 'Description de l\'annuaire';
$language['settingDescription_h1'] = 'Description de l\'annuaire';
$language['settingDescription_desc1'] = 'Présentez votre annuaire en quelques paragraphes.';
$language['settingDescription_desc2'] = 'Ce texte s\'affiche sur la page d\'accueil.';
$language['settingDescription_desc3'] = 'Un vrai texte donne aux moteurs de recherche autre chose qu\'une liste de liens.';
$language['settingDescription_title'] = 'Titre';
$language['settingDescription_desc'] = 'Description';

// editEmail.tpl
$language['settingEditEmail_html_title'] = 'Modifier un e-mail';
$language['settingEditEmail_h1'] = 'Modifier un e-mail';
$language['settingEditEmail_tag_required'] = 'Ce message doit garder la variable %s : c\'est elle qui devient le lien sur lequel le destinataire clique. Sans elle, le message ne servirait plus à rien.';
$language['settingEditEmail_tag_restored'] = 'Vos modifications sont enregistrées. La variable %s avait été effacée : elle a été remise en bas du message. Vous pouvez la déplacer, mais pas la supprimer.';
$language['settingEditEmail_description'] = 'Description';
$language['settingEditEmail_subject'] = 'Sujet';

// editPackage.tpl
$language['settingEditPackage_html_title'] = 'Offres payantes : modifier une offre';
$language['settingEditPackage_h1'] = 'Offres payantes : modifier une offre';
$language['settingEditPackage_criteria_name'] = 'Nom de l\'offre';
$language['settingEditPackage_criteria_image'] = 'Image de l\'offre (facultatif)';
$language['settingEditPackage_criteria_image_desc'] = 'Elle est affichée à côté des sites inscrits avec cette offre.';
$language['settingEditPackage_price'] = 'Prix';
$language['settingEditPackage_price_desc'] = 'Prix payé par le webmaster, en euros (1,50 ou 1.50).';
$language['settingEditPackage_priority'] = 'Priorité';
$language['settingEditPackage_priority_desc'] = 'Plus le rang est élevé, plus le site monte dans les listes.';
$language['settingEditPackage_characters_numb'] = 'Longueur maximale de la description';
$language['settingEditPackage_characters_numb_desc'] = 'En caractères, pour la description d\'un site inscrit avec cette offre.';
$language['settingEditPackage_characters_min_numb'] = 'Longueur minimale de la description';
$language['settingEditPackage_characters_min_numb_desc'] = 'En caractères : en dessous, la description est refusée.';
$language['settingEditPackage_keywords'] = 'Nombre de mots-clés';
$language['settingEditPackage_keywords_desc'] = 'Le nombre de mots-clés qu\'un site peut choisir avec cette offre.';
$language['settingEditPackage_backlink'] = 'Exiger un lien retour pour cette offre (seulement si « Exiger un lien retour » est aussi activé dans Réglages généraux)';
$language['settingEditPackage_html_enabled'] = 'Autoriser le HTML dans la description';
$language['settingEditPackage_html_allowed_tags'] = 'Balises HTML permises';
$language['settingEditPackage_html_allowed_css_properties'] = 'Propriétés CSS permises';
$language['settingEditPackage_criteria_description'] = 'Description de l\'offre';
$language['settingEditPackage_criteria_description_desc'] = 'Elle est affichée aux webmasters, pour qu\'ils sachent ce que l\'offre comprend.';

// editPaymentProcessor.tpl
$language['settingEditPaymentProcessor_html_title'] = 'Moyens de paiement : modifier';
$language['settingEditPaymentProcessor_h1'] = 'Moyens de paiement : modifier';
$language['settingEditPaymentProcessor_payment_method_name'] = 'Nom du moyen de paiement';
$language['settingEditPaymentProcessor_display_name'] = 'Nom dans l\'administration et la modération';
$language['settingEditPaymentProcessor_enabled'] = 'Activé';
$language['settingEditPaymentProcessor_currency'] = 'Devise';
$language['settingEditPaymentProcessor_test'] = 'Mode d\'essai';

// email.tpl
$language['settingEmail_html_title'] = 'E-mails envoyés par l\'annuaire';
$language['settingEmail_h1'] = 'E-mails envoyés par l\'annuaire';
$language['settingEmail_desc1'] = 'Chaque e-mail envoyé aux webmasters et à l\'administrateur se personnalise ici.';
$language['settingEmail_desc2'] = 'Vous pouvez aussi écrire des messages types : ils seront proposés dans la file d\'attente des sites, au moment de répondre à un webmaster.';
$language['settingEmail_desc3'] = 'L\'e-mail d\'essai part à l\'adresse de l\'administrateur.';
$language['settingEmail_th_email'] = 'E-mail';
$language['settingEmail_test'] = 'Envoyer un e-mail d\'essai';
$language['mail_title'] = 'Envoi des e-mails';
$language['mail_templates_title'] = 'Textes des e-mails';
$language['mail_intro'] = 'L\'annuaire envoie ses e-mails par la fonction mail() de votre hébergement, ou par un serveur SMTP : celui de votre boîte e-mail ou d\'un service d\'envoi. Choisissez le serveur SMTP si votre hébergement n\'envoie pas d\'e-mails, ou si vos messages arrivent en indésirables.';
$language['mail_state_ok'] = 'Dernier e-mail accepté par le serveur d\'envoi :';
$language['mail_state_ko'] = 'Le dernier e-mail n\'est pas parti :';
$language['mail_state_none'] = 'Aucun envoi enregistré pour le moment.';
$language['mail_reason'] = 'Raison :';
$language['mail_failures'] = 'e-mails refusés depuis le dernier envoi accepté';
$language['mail_transport'] = 'Mode d\'envoi';
$language['mail_transport_mail'] = 'Fonction mail() de l\'hébergement';
$language['mail_transport_smtp'] = 'Serveur SMTP';
$language['mail_host'] = 'Adresse du serveur SMTP';
$language['mail_host_help'] = 'Elle est donnée par votre hébergeur ou votre service d\'e-mails. Exemple : smtp.exemple.fr';
$language['mail_encryption'] = 'Chiffrement';
$language['mail_enc_tls'] = 'STARTTLS (port 587 le plus souvent)';
$language['mail_enc_ssl'] = 'SSL/TLS (port 465)';
$language['mail_enc_none'] = 'Aucun (déconseillé : le mot de passe circule en clair)';
$language['mail_port'] = 'Port';
$language['mail_user'] = 'Identifiant';
$language['mail_user_help'] = 'Souvent l\'adresse e-mail complète de la boîte.';
$language['mail_password'] = 'Mot de passe';
$language['mail_password_saved'] = 'Enregistré (laissez vide pour le garder)';
$language['mail_password_clear'] = 'Effacer le mot de passe enregistré';
$language['mail_password_help'] = 'Il n\'est jamais réaffiché.';
$language['mail_from'] = 'Adresse d\'expédition';
$language['mail_from_help'] = 'Laissez vide pour envoyer avec l\'adresse du compte administrateur :';
$language['mail_from_help2'] = 'Avec un serveur SMTP, indiquez l\'adresse de la boîte qui envoie.';
$language['mail_save_test'] = 'Enregistrer et envoyer un e-mail d\'essai';
$language['mail_saved'] = 'Réglages enregistrés.';
$language['mail_test_ok'] = 'E-mail accepté par le serveur d\'envoi. Il part pour';
$language['mail_test_ok_hint'] = 'S\'il n\'arrive pas dans les minutes qui viennent, regardez le dossier des indésirables.';
$language['mail_test_ko'] = 'L\'e-mail n\'est pas parti.';
$language['mail_test_nosite'] = 'L\'annuaire n\'a encore aucune fiche : l\'essai d\'un texte a besoin d\'une fiche pour remplir ses variables. Pour vérifier l\'envoi, utilisez le bouton « Enregistrer et envoyer un e-mail d\'essai » ci-dessous.';
$language['mail_test_subject'] = 'E-mail d\'essai de votre annuaire';
$language['mail_test_body'] = 'Cet e-mail confirme que votre annuaire sait envoyer des messages. Mode d\'envoi :';
$language['Do you really want send test email?'] = 'Envoyer un e-mail de test ?';
$language['settingEmail_add_email'] = 'Ajouter un message type';
$language['settingEmail_desc'] = 'Description';
$language['settingEmail_name'] = 'Nom du message (pour vous, dans les listes)';
$language['settingEmail_text'] = 'Texte de l\'e-mail';
$language['plugin_details'] = 'Détails';
$language['settingEmail_subject'] = 'Sujet';

// index.tpl
$language['settingIndex_html_title'] = 'Réglages de l\'annuaire';
$language['settingIndex_meta_description'] = 'Réglages de l\'annuaire';
$language['settingIndex_h1'] = 'Réglages généraux';
$language['settingIndex_tab_general'] = 'Général';
$language['settingIndex_save_all'] = 'Enregistre les réglages de tous les onglets.';
$language['settingIndex_saved'] = 'Réglages enregistrés.';
$language['settingIndex_welcome_title'] = 'Bienvenue dans votre annuaire.';
$language['settingIndex_welcome_text'] = 'Commencez par ces réglages : le nom de l\'annuaire, votre adresse e-mail, le nombre de sites par page. Passez d\'un onglet à l\'autre, puis cliquez sur « Enregistrer » en bas de page : tous les onglets partent d\'un coup. La suite des premiers pas vous attend sur le';
$language['settingIndex_welcome_link'] = 'tableau de bord.';
$language['settingIndex_explain'] = 'Aide';
$language['settingIndex_value'] = 'Valeur';
$language['settingIndex_select_language'] = 'Langue de l\'annuaire';
$language['settingIndex_active_languages'] = 'Langues de l\'annuaire';
$language['settingIndex_active_languages_desc'] = 'Cochez les langues dans lesquelles l\'annuaire s\'affiche. Une langue autre que la langue par défaut répond sous son propre préfixe d\'adresse (/en/ pour l\'anglais), avec un sélecteur de langue en haut des pages.';
$language['settingIndex_default_language'] = 'Langue par défaut';
$language['settingIndex_default_language_desc'] = 'Langue des adresses sans préfixe, de l\'administration, de la modération et des e-mails envoyés à l\'administrateur.';
$language['settingIndex_lists_by_language'] = 'Fiches montrées dans les listes';
$language['settingIndex_lists_all_languages'] = 'Toutes les langues';
$language['settingIndex_lists_page_language'] = 'Langue de la page seulement';
$language['settingIndex_lists_by_language_desc'] = 'Accueil, catégories et leurs compteurs, classements, lieux, recherche, mots-clés, flux et plan du site. Avec « Langue de la page seulement », chaque langue ne montre que les fiches inscrites dans cette langue : chaque page reste dans une seule langue, comme Google le recommande. Une fiche n\'existe de toute façon que dans sa langue.';
$language['settingIndex_dir_title'] = 'Titre de l\'annuaire';
$language['settingIndex_dir_title_desc'] = 'Il sert de balise title à la page d\'accueil.';
$language['settingIndex_dir_meta_desc'] = 'Description de l\'annuaire';
$language['settingIndex_dir_meta_desc_desc'] = 'Elle sert de balise meta description à la page d\'accueil.';
$language['settingIndex_admin_email'] = 'Adresse e-mail de l\'administrateur';
$language['settingIndex_dir_url'] = 'Adresse de l\'annuaire';
$language['settingIndex_date_format'] = 'Format des dates';
$language['settingIndex_unit_kb'] = 'Ko';
$language['settingIndex_sites_in_parent_too'] = 'Aussi dans les catégories qui la contiennent';
$language['settingIndex_sites_in_own_category'] = 'Seulement dans sa catégorie';
$language['settingIndex_date_mdy'] = '11/20/2026 (mois/jour/année, usage américain)';
$language['settingIndex_date_ymd'] = '2026-11-20 (année-mois-jour)';
$language['settingIndex_date_dmy_dot'] = '20.11.2026 (jour.mois.année)';
$language['settingIndex_date_dmy_slash'] = '20/11/2026 (jour/mois/année)';
$language['settingIndex_date_dmy_dash'] = '20-11-2026 (jour-mois-année)';
$language['settingIndex_url_rewrite'] = 'URLs optimisées pour les moteurs de recherche (SEO)';
$language['settingIndex_url_rewrite_mode'] = 'Format des URLs';
$language['settingIndex_url_rewrite_mode_standard'] = 'Standard';
$language['settingIndex_url_rewrite_mode_advanced'] = 'Avancé (avec catégories)';
$language['settingIndex_url_rewrite_mode_desc'] = 'Standard : les URLs ne contiennent que le titre du site, ex. : /nom-du-site-s1.html — Avancé : les URLs incluent toute l\'arborescence des catégories, ex. : /categorie/sous-categorie/nom-du-site-s1.html (meilleur référencement, mais URLs plus longues).';
$language['settingIndex_url_rewrite_parents'] = 'Inclure les catégories parentes dans les URLs';
$language['settingIndex_url_rewrite_parents_desc'] = 'Ne change que l\'adresse des catégories : Oui, une sous-catégorie reprend le nom de ses catégories parentes (exemple.com/maison/jardin/). Après la création d\'une sous-catégorie, lancez « Recalculer les adresses des catégories » sur l\'accueil de l\'administration. L\'adresse d\'une fiche contient toujours ses catégories.';
$language['settingIndex_sites_in_parent_categories'] = 'Où afficher un site dans les catégories';
$language['settingIndex_sites_in_parent_categories_desc'] = '« Seulement dans sa catégorie » : le site n\'apparaît que dans la catégorie choisie à l\'inscription. « Aussi dans les catégories qui la contiennent » : un site inscrit dans Maison > Jardin apparaît aussi dans Maison.';
$language['settingIndex_order_by'] = 'Ordre des sites dans les listes';
$language['settingIndex_order_by_date'] = 'Date de validation (les plus récentes d\'abord)';
$language['settingIndex_order_by_ref'] = 'Visiteurs envoyés à l\'annuaire';
$language['settingIndex_order_by_alph'] = 'Ordre alphabétique';
$language['settingIndex_domain'] = 'Nombre de fiches pour une même adresse exacte';
$language['settingIndex_domain_subpage'] = 'Nombre de fiches pour un même site (page d\'accueil comprise)';
$language['settingIndex_new_website'] = 'Nombre de jours pendant lesquels un site est signalé comme nouveau';
$language['settingIndex_number_char_page'] = 'Longueur de la description affichée dans les listes, en caractères';
$language['settingIndex_number_char_page_desc'] = 'La description complète n\'apparaît que sur la fiche du site.';
$language['settingIndex_vertical_menu'] = 'Afficher les catégories dans le menu de la colonne';
$language['settingIndex_display_news'] = 'Afficher la page Nouveautés';
$language['settingIndex_display_top_rank'] = 'Afficher la page Top qualité';
$language['settingIndex_display_geo'] = 'Afficher la page par localité';
$language['settingIndex_france_map_home'] = 'Afficher la carte de France sur l\'accueil';
$language['settingIndex_france_map_home_desc'] = 'Carte cliquable des régions, outre-mer compris, sous les catégories. Elle demande la page par localité.';

// Emplacements publicitaires vendus (Publicité > Emplacements vendus)
$language['menuLeftAd_sales'] = 'Emplacements vendus';
$language['menuLeftAd_sales_orders'] = 'Publicités commandées';
$language['menuLeftAd_sales_slots'] = 'Emplacements à vendre';
$language['adSlot_home'] = 'Page d\'accueil';
$language['adSlot_home_desc'] = 'Sous les catégories de l\'accueil.';
$language['adSlot_category'] = 'Toutes les catégories';
$language['adSlot_category_desc'] = 'En haut de la liste des sites de chaque catégorie.';
$language['adSlot_site'] = 'Fiches des sites';
$language['adSlot_site_desc'] = 'Sur la fiche de chaque site.';
$language['adSlot_categorySponsor'] = 'Sponsor d\'une catégorie';
$language['adSlot_categorySponsor_desc'] = 'En tête d\'une catégorie choisie par l\'annonceur. Un sponsor par catégorie, au même prix pour toutes.';
$language['advertise_days_7'] = '1 semaine';
$language['advertise_days_30'] = '1 mois';
$language['advertise_days_90'] = '3 mois';
$language['advertise_status_pending'] = 'À relire';
$language['advertise_status_correction'] = 'À corriger';
$language['advertise_status_live'] = 'En ligne';
$language['advertise_status_refused'] = 'Refusée';
$language['advertise_status_expired'] = 'Terminée';
$language['advertise_status_cancelled'] = 'Retirée';
$language['adSale_h1'] = 'Publicités commandées';
$language['adSale_h2_pending'] = 'À relire';
$language['adSale_h2_correction'] = 'En attente de correction';
$language['adSale_review_help'] = 'Une retouche à faire ? Demandez une correction : l\'annonceur modifie sa publicité, garde son emplacement et rien n\'est remboursé. Le refus avec remboursement est pour les cas sans issue, un contenu illégal par exemple.';
$language['adSale_h2_live'] = 'En ligne';
$language['adSale_h2_past'] = 'Historique';
$language['adSale_none_pending'] = 'Aucune publicité à relire.';
$language['adSale_none_live'] = 'Aucune publicité en ligne.';
$language['adSale_not_selling'] = 'Aucun emplacement n\'est ouvert à la vente. Pour en ouvrir un :';
$language['adSale_button_validate'] = 'Mettre en ligne';
$language['adSale_button_fix'] = 'Demander une correction';
$language['adSale_button_refuse'] = 'Refuser et rembourser';
$language['adSale_button_stop'] = 'Retirer';
$language['adSale_reason'] = 'Ce qu\'il faut corriger (envoyé à l\'annonceur)';
$language['adSale_reason_refuse'] = 'Raison du refus';
$language['adSale_confirm_refuse'] = 'Refuser cette publicité pour de bon ? Son paiement sera remboursé.';
$language['adSale_col_fix'] = 'Correction demandée';
$language['adSale_confirm_stop'] = 'Retirer cette publicité avant la fin ? Le remboursement reste à faire à la main.';
$language['adSale_col_slot'] = 'Emplacement';
$language['adSale_col_ad'] = 'Publicité';
$language['adSale_col_advertiser'] = 'Annonceur';
$language['adSale_col_until'] = 'Jusqu\'au';
$language['adSale_col_state'] = 'État';
$language['adSale_done_validated'] = 'Publicité mise en ligne. Sa durée démarre maintenant et l\'annonceur est prévenu.';
$language['adSale_done_correction'] = 'Correction demandée. L\'annonceur est prévenu et garde son emplacement ; rien n\'est remboursé.';
$language['adSale_done_refunded'] = 'Publicité refusée. Le paiement est remboursé et l\'annonceur a reçu la raison.';
$language['adSale_done_refund_failed'] = 'Publicité refusée, mais le remboursement automatique a échoué. Remboursez l\'annonceur depuis votre compte Stripe ou PayPal.';
$language['adSale_done_stopped'] = 'Publicité retirée.';
$language['adSale_done_busy'] = 'Pas mise en ligne : une autre publicité occupe déjà cet emplacement. Attendez la fin de celle-ci, ou retirez-la, puis mettez celle-ci en ligne.';
$language['adSale_mail_live_subject'] = 'Votre publicité est en ligne';
$language['adSale_mail_live_body'] = "Bonjour,\n\nVotre publicité vient d'être mise en ligne. Elle reste affichée jusqu'au %s.";
$language['adSale_mail_correction_subject'] = 'Votre publicité : une correction à faire';
$language['adSale_mail_correction_body'] = "Bonjour,\n\nAvant de mettre votre publicité en ligne, nous vous demandons une correction : %s\n\nVotre emplacement vous reste réservé et vous n'avez rien à repayer. Pour modifier votre publicité : %s";
$language['adSale_mail_refused_subject'] = 'Votre publicité n\'a pas été acceptée';
$language['adSale_mail_refused_body'] = "Bonjour,\n\nVotre publicité n'a pas été acceptée. Raison : %s\n\nVotre paiement est remboursé sur le moyen de paiement utilisé.";
$language['adSale_mail_refused_body_later'] = "Bonjour,\n\nVotre publicité n'a pas été acceptée. Raison : %s\n\nNous vous remboursons dans les prochains jours.";
$language['adSaleSlots_h1'] = 'Emplacements à vendre';
$language['adSaleSlots_intro'] = 'Cochez les emplacements à ouvrir et fixez vos prix. Un prix à 0 retire la durée de la vente. Une publicité payée attend votre relecture avant de s\'afficher, et son lien porte toujours rel="sponsored".';
$language['adSaleSlots_col_open'] = 'En vente';
$language['adSaleSlots_saved'] = 'Emplacements enregistrés.';
$language['adSaleSlots_not_installed'] = 'La base doit d\'abord être mise à jour : Système, puis Mise à jour de la base.';
$language['adSaleSlots_no_payment'] = 'Aucun moyen de paiement n\'est réglé : la page Publicité reste fermée.';
$language['adSaleSlots_payment_link'] = 'Régler Stripe ou PayPal';
$language['adSaleSlots_intro2'] = 'Prix dégressifs : quand 1 mois ou 3 mois coûte moins cher que la même durée au tarif d\'une semaine, la page Publicité barre ce tarif et affiche l\'économie.';
$language['adSalePromo_h2'] = 'Promotion';
$language['adSalePromo_intro'] = 'Une réduction sur tous les emplacements, jusqu\'à la date choisie. La page Publicité barre alors le prix habituel et affiche un compte à rebours. À la fin, les prix habituels reviennent seuls. Pour que ce compte à rebours reste vrai, la fin d\'une promotion en cours ne se repousse pas : vous pouvez seulement l\'avancer ou l\'arrêter. Sans promotion, laissez 0.';
$language['adSalePromo_percent'] = 'Réduction';
$language['adSalePromo_end'] = 'Fin de la promotion';
$language['adSalePromo_server_time'] = 'Heure du serveur :';
$language['adSalePromo_running'] = 'promotion en cours';
$language['adSalePromo_locked'] = 'La promotion est en cours : sa fin ne peut pas être repoussée. Le reste est enregistré.';
$language['adSalePromo_past'] = 'La date de fin est déjà passée : la promotion n\'a pas été modifiée.';
$language['settingIndex_display_allcat'] = 'Afficher la page de toutes les catégories';
$language['settingIndex_display_contact'] = 'Afficher la page Contact';
$language['settingIndex_number_website_cat'] = 'Sites par page dans une catégorie';
$language['settingIndex_number_website_key'] = 'Sites par page pour un mot-clé';
$language['settingIndex_number_website_search'] = 'Sites par page dans les résultats de recherche';
$language['settingIndex_number_website_top_rank'] = 'Sites affichés sur la page Top qualité';
$language['settingIndex_home_latest_count'] = 'Derniers sites validés sur l\'accueil';
$language['settingIndex_home_latest_count_desc'] = 'De 1 à 30. Choisissez un nombre qui remplit vos rangées : 10 pour deux rangées de 5 sur un grand écran.';
$language['settingIndex_number_website_news'] = 'Sites affichés sur la page Nouveautés';
$language['settingIndex_number_sub_cat'] = 'Sous-catégories affichées sous chaque catégorie';
$language['settingIndex_display_keywords'] = 'Afficher les mots-clés';
$language['settingIndex_number_keywords'] = 'Si oui, nombre de mots-clés par site';
$language['settingIndex_display_tags'] = 'Afficher les recherches fréquentes (nuage de tags)';
$language['settingIndex_display_before_tags'] = 'Nombre minimal de mots pour afficher le nuage';
$language['settingIndex_number_tags'] = 'Nombre de tags dans le nuage';
$language['settingIndex_number_random_website'] = 'Sites tirés au hasard sur la page d\'accueil';
$language['settingIndex_number_random_website_renew'] = 'Nombre de jours avant un nouveau tirage';
$language['settingIndex_button_renew_random'] = 'Refaire le tirage maintenant';
$language['settingIndex_top_ref_renew'] = 'Nombre de jours avant la remise à zéro du classement des référents';
$language['settingIndex_button_renew_ref'] = 'Remettre le classement à zéro maintenant';
$language['settingIndex_enable_gzip'] = 'Compresser les pages (Gzip)';
$language['settingIndex_compr_template'] = 'Compresser le HTML des gabarits';
$language['settingIndex_enbable_check_template'] = 'Vérifier à chaque page si un gabarit a changé';
$language['settingIndex_enbable_check_template_desc'] = 'À couper seulement quand vous ne modifiez plus vos gabarits : les pages sortent plus vite.';
$language['settingIndex_count_referrers'] = 'Compter les visiteurs envoyés par chaque site';
$language['settingIndex_count_referrers_desc'] = 'Utile seulement si vous affichez le classement des référents, ou si vous rangez les sites d\'après ce nombre.';
$language['settingIndex_cache_detail_page'] = 'Garder les fiches des sites en cache';
$language['settingIndex_cache_detail_page_life'] = 'Durée de ce cache, en secondes';
$language['settingIndex_error_handler_save_to_file'] = 'Noter les erreurs dans un fichier';
$language['settingIndex_error_handler_display_error'] = 'Afficher le détail des erreurs aux visiteurs (seulement pendant un dépannage)';
$language['settingIndex_h2_detail_page'] = 'Fiche d\'un site';
$language['settingIndex_display_rss_feed'] = 'Lire et afficher le flux RSS des sites';
$language['settingIndex_number_item_rss'] = 'Nombre d\'articles du flux à afficher';
$language['settingIndex_number_char_rss'] = 'Longueur de chaque article, en caractères';
$language['settingIndex_number_days_delete_rss_cache'] = 'Nombre de jours avant de relire le flux';
$language['settingIndex_display_company_info'] = 'Afficher les coordonnées de l\'entreprise (adresse, ville, téléphone...)';
$language['settingIndex_display_google_map'] = 'Plan de la fiche (OpenStreetMap, sans clé ni frais)';
$language['settingIndex_display_random_websites_detail_page'] = 'Afficher d\'autres sites de la même catégorie sur la fiche d\'un site';
$language['settingIndex_display_random_websites_detail_page_desc'] = 'Quelques fiches de la même catégorie, tirées au hasard. Une fiche seule dans sa catégorie n\'en affiche aucune. Ces liens aident les visiteurs et les moteurs à circuler dans l\'annuaire.';
$language['settingIndex_condition_common_keyword'] = 'Ne proposer que des sites qui partagent un mot-clé';
$language['settingIndex_number_random_websites_displayed_detail'] = 'Nombre de sites affichés';
$language['settingIndex_number_char_random_web'] = 'Longueur de leur description, en caractères';
$language['settingIndex_enable_comments'] = 'Autoriser les avis';
$language['settingIndex_h2_images_thumbs'] = 'Images, photos et captures';
$language['settingIndex_display_image_beside_cat'] = 'Afficher une image à côté des catégories';
$language['settingIndex_image_beside_web'] = 'Afficher une image à côté des sites';
$language['settingIndex_enable_ascreen'] = 'Utiliser l\'image ascreen.jpg des sites';
$language['settingIndex_enable_ascreen_desc'] = 'Quand un site fournit une image ascreen.jpg, elle est affichée en priorité. Sinon, le service de capture ci-dessous prend le relais.';
$language['settingIndex_url_generation_thumbs'] = 'Adresse du service de capture d\'écran';
$language['settingIndex_url_generation_thumbs_desc'] = 'Écrivez [url] à l\'endroit où le service attend l\'adresse du site. Exemple : http://www.yourservice.com/src/[url]@320x240';
$language['settingIndex_save_thumbs'] = 'Faire une capture d\'écran de chaque site';
$language['settingIndex_country_flag'] = 'Afficher le drapeau du pays';
$language['settingIndex_country_flag_desc'] = 'Il indique la langue du site.';
$language['settingIndex_enable_gallery_image'] = 'Autoriser les webmasters à envoyer des photos';
$language['settingIndex_images_uploaded'] = 'Afficher en priorité les photos envoyées par les webmasters';
$language['settingIndex_images_uploaded_desc'] = 'Quand un site a des photos, sa capture d\'écran n\'est pas affichée.';
$language['settingIndex_number_images_web'] = 'Nombre de photos par site';
$language['settingIndex_image_weight'] = 'Poids maximum d\'une photo';
$language['settingIndex_image_watermark'] = 'Filigrane sur les photos envoyées par les webmasters';
$language['settingIndex_image_watermark_on'] = 'Posé sur la grande photo, pour les photos envoyées après l\'activation, si une image de filigrane est enregistrée';
$language['settingIndex_dl_watermark'] = 'Envoyer l\'image du filigrane';
$language['settingIndex_where_watermark'] = 'Place du filigrane sur la photo';
$language['settingIndex_where_top_right'] = 'En haut à droite';
$language['settingIndex_where_top_left'] = 'En haut à gauche';
$language['settingIndex_where_bot_right'] = 'En bas à droite';
$language['settingIndex_where_bot_left'] = 'En bas à gauche';
$language['settingIndex_medium_image'] = 'Dimensions des images moyennes';
$language['settingIndex_small_image'] = 'Dimensions des petites images';
$language['settingIndex_micro_image'] = 'Dimensions des très petites images';
$language['settingIndex_width'] = 'Largeur';
$language['settingIndex_height'] = 'Hauteur';
$language['settingIndex_h2_website_registration'] = 'Inscription des sites';
$language['settingIndex_submission_available_type'] = 'Offres proposées à l\'inscription';
$language['settingIndex_sub_free'] = 'Gratuit';
$language['settingIndex_sub_premium'] = 'Payant';
$language['settingIndex_sub_both'] = 'Gratuit et payant';
$language['settingIndex_registration_mandatory'] = 'Un compte webmaster est exigé pour inscrire un site';
$language['settingIndex_dir_website_only'] = 'N\'accepter que des sites web';
$language['settingIndex_dir_website_only_desc'] = 'Sur Non, l\'adresse du site devient facultative : l\'annuaire peut alors recenser des campings, des artisans ou des personnes qui n\'ont pas de site.';
$language['settingIndex_registration_open_desc'] = 'Ouvrir les inscriptions de sites';
$language['settingIndex_validation_auto'] = 'Valider les sites sans passer par un modérateur';
$language['settingIndex_check_code_website'] = 'Refuser un site qui ne répond pas au moment de l\'inscription';
$language['settingIndex_check_code_website_desc'] = 'Vaut pour toutes les inscriptions, validées automatiquement ou par un modérateur. Seule une réponse HTTP 200 compte comme un site qui répond.';
$language['settingIndex_page_reader_url'] = 'Service de lecture des pages';
$language['settingIndex_page_reader_url_desc'] = 'Facultatif. Quand un site refuse le robot de l\'annuaire (pare-feu de WordPress.com, Cloudflare...), l\'annuaire demande sa page à ce service, qui l\'ouvre dans un vrai navigateur et renvoie son code HTML : le badge, le lien retour et la réponse du site sont alors vérifiés quand même. Adresse avec [url] à la place de la page, par exemple https://exemple.fr/page?cle=...&url=[url]. Vide : un site qui refuse le robot reste en attente, avec la mention « Vérification bloquée par l\'hébergeur du site ».';
$language['settingIndex_char_availalbe_each_web'] = 'Longueur maximale de la description d\'un site, en caractères';
$language['settingIndex_char_mandatory_each_web'] = 'Longueur minimale de la description d\'un site, en caractères';
$language['settingIndex_backlink_mandatory'] = 'Exiger un lien retour';
$language['settingIndex_backlink_html_code1'] = 'Proposer le premier code de lien retour';
$language['settingIndex_backlink_html_code1_text'] = 'Texte du lien du premier code';
$language['settingIndex_backlink_html_code1_text_desc'] = 'Laissez vide pour reprendre le titre de l\'annuaire.';
$language['settingIndex_backlink_html_code1_url'] = 'Adresse du lien du premier code';
$language['settingIndex_backlink_html_code1_url_desc'] = 'Laissez vide pour reprendre l\'adresse de l\'annuaire.';
$language['settingIndex_backlink_html_code2'] = 'Proposer le second code de lien retour';
$language['settingIndex_backlink_html_code2_text'] = 'Texte du lien du second code';
$language['settingIndex_website_protocols'] = 'Protocoles acceptés dans l\'adresse d\'un site';
$language['settingIndex_protocol_http'] = 'http';
$language['settingIndex_protocol_https'] = 'https';
$language['settingIndex_protocol_ftp'] = 'ftp';
$language['settingIndex_partnership'] = 'Cases « Ouvert aux partenariats », « Ouvert aux articles invités » et « Site bientôt à vendre »';
$language['settingIndex_partnership_desc'] = 'Les webmasters peuvent cocher ces cases sur leur fiche. Une fiche cochée affiche un bouton « Contacter le webmaster » (formulaire, sans montrer l\'adresse e-mail).';
$language['settingIndex_h2_html_settings'] = 'HTML dans les descriptions';
$language['settingIndex_site_description_html_enabled_for_admin'] = 'Autoriser le HTML pour l\'administrateur';
$language['settingIndex_available_html_tags_for_admin'] = 'Balises HTML permises à l\'administrateur';
$language['settingIndex_available_css_attributes_for_admin'] = 'Propriétés CSS permises à l\'administrateur';
$language['settingIndex_site_description_html_enabled_for_users'] = 'Autoriser le HTML pour les webmasters';
$language['settingIndex_available_html_tags_for_users'] = 'Balises HTML permises aux webmasters';
$language['settingIndex_available_css_attributes_for_users'] = 'Propriétés CSS permises aux webmasters';
$language['settingIndex_h2_google_info'] = 'Indicateurs de qualité';
$language['settingIndex_h2_swpagerank'] = 'PageRank Super Webmaster';
$language['settingIndex_swpagerank_enabled'] = 'Afficher le PageRank des sites sur leur fiche';
$language['settingIndex_swpagerank_help'] = 'Note sur 10 calculée par Super Webmaster sur les liens que reçoit chaque site. L\'annuaire envoie seulement le nom de domaine des fiches validées, au plus une fois par mois et par fiche ; rien sur les visiteurs. Réservé aux annuaires reliés à un compte Super Webmaster (Système > Clé de licence).';
$language['settingIndex_h2_indexnow'] = 'IndexNow';
$language['settingIndex_indexnow_enabled'] = 'Prévenir les moteurs IndexNow quand une fiche est publiée ou modifiée';
$language['settingIndex_indexnow_help'] = 'Bing, Yandex, Seznam et Naver suivent ce protocole ; Google ne s\'en sert pas. L\'annuaire envoie l\'adresse des fiches publiées ou modifiées, par lots, avec la tâche automatique. Rien ne part tant que l\'annuaire tourne sur une adresse locale.';
$language['seo_title'] = 'Plan du site et moteurs de recherche';
$language['seo_sitemap_h2'] = 'Plan du site (sitemap.xml)';
$language['seo_sitemap_sites'] = 'Fiches';
$language['seo_sitemap_categories'] = 'Catégories listées';
$language['seo_sitemap_files'] = 'Fichiers';
$language['seo_sitemap_help'] = 'Le plan du site se met à jour tout seul, avec au plus une heure de décalage. Déclarez cette adresse une fois dans la Search Console de Google et dans Bing Webmaster Tools, c\'est tout.';
$language['seo_sitemap_empty_help'] = 'Les catégories sans aucune fiche, même dans leurs sous-catégories, ne sont pas dans le plan et demandent aux moteurs de ne pas les indexer : une page vide n\'apporte rien et pèse sur l\'image de l\'annuaire.';
$language['seo_rebuild_button'] = 'Reconstruire le plan maintenant';
$language['seo_rebuilt'] = 'Le plan du site a été reconstruit.';
$language['seo_robots_help'] = 'Construit lui aussi automatiquement : il ferme aux moteurs l\'administration et les dossiers techniques, et indique l\'adresse du plan du site. Pour écrire le vôtre, posez un fichier robots.txt à la racine : il passera avant.';
$language['seo_robots_subfolder'] = 'L\'annuaire est installé dans un sous-dossier. Les moteurs ne lisent robots.txt qu\'à la racine du domaine : déclarez le plan du site directement dans la Search Console et dans Bing Webmaster Tools.';
$language['seo_indexnow_on'] = 'IndexNow est activé.';
$language['seo_indexnow_off'] = 'IndexNow est coupé.';
$language['seo_indexnow_key'] = 'Fichier de clé';
$language['seo_indexnow_local'] = 'L\'annuaire tourne sur une adresse locale : aucun envoi ne partira tant qu\'il n\'est pas sur son vrai domaine.';
$language['seo_indexnow_help'] = 'IndexNow prévient Bing, Yandex, Seznam et Naver dès qu\'une fiche est publiée ou modifiée.';
$language['seo_indexnow_settings_link'] = 'Régler IndexNow';
$language['selfUpdate_err_nozip'] = 'l\'extension PHP zip manque';
$language['selfUpdate_err_badzip'] = 'le paquet est illisible';
$language['selfUpdate_err_notwritable'] = 'écriture impossible sur le serveur';
$language['selfUpdate_err_checksum'] = 'le paquet reçu ne correspond pas à celui annoncé, rien n\'a été installé';
$language['selfUpdate_err_download'] = 'téléchargement interrompu, réessayez';
$language['selfUpdate_err_badsignature'] = 'signature invalide : le paquet n\'a pas été publié par Super Webmaster, rien n\'a été installé';
$language['selfUpdate_err_nokey'] = 'aucune clé de signature dans config/release-key.php';
$language['selfUpdate_err_nosodium'] = 'l\'extension PHP sodium manque';
$language['selfUpdate_err_invalid'] = 'le fichier de version est illisible';
$language['selfUpdate_err_unreachable'] = 'le serveur de Super Webmaster ne répond pas, réessayez plus tard';
$language['systemCheckSecurity_link'] = 'Voir la mise à jour';
$language['selfUpdate_title'] = 'Mise à jour en un clic';
$language['selfUpdate_button'] = 'Mettre à jour maintenant';
$language['selfUpdate_help'] = 'L\'annuaire sauvegarde la base et les fichiers qu\'il va remplacer, télécharge la nouvelle version, vérifie sa signature, puis met les fichiers et la base à jour. Vos réglages, vos images envoyées et vos sauvegardes ne sont pas touchés. En cas d\'échec pendant la copie, les fichiers d\'origine sont remis en place.';
$language['selfUpdate_confirm'] = 'Lancer la mise à jour ? Comptez une à deux minutes ; ne fermez pas la page.';
$language['selfUpdate_unavailable'] = 'La mise à jour en un clic n\'est pas possible sur ce serveur :';
$language['selfUpdate_manual'] = 'Méthode classique : sauvegardez la base, remplacez les fichiers par ceux de la nouvelle version (sauf config/db.php, uploads/ et save/), puis ouvrez Système > Mise à jour de la base.';
$language['selfUpdate_obstacle_nokey'] = 'aucune clé de signature dans config/release-key.php';
$language['selfUpdate_obstacle_nosodium'] = 'l\'extension PHP sodium manque (elle vérifie la signature)';
$language['selfUpdate_obstacle_nozip'] = 'l\'extension PHP zip manque';
$language['selfUpdate_obstacle_nodownload'] = 'le serveur n\'a le droit de rien télécharger (ni curl, ni allow_url_fopen)';
$language['selfUpdate_obstacle_notwritable'] = 'les dossiers cache/ ou save/ ne sont pas accessibles en écriture';
$language['selfUpdate_done'] = 'Mise à jour terminée. Vous utilisez maintenant la version';
$language['selfUpdate_failed'] = 'La mise à jour s\'est arrêtée. Le détail est ci-dessous ; votre annuaire est resté dans son état d\'avant, sauf indication contraire.';
$language['selfUpdate_back'] = 'Retour à la page Version';
$language['selfUpdate_step_token'] = 'Formulaire expiré, rechargez la page';
$language['selfUpdate_step_obstacle_nokey'] = 'Clé de signature absente';
$language['selfUpdate_step_obstacle_nosodium'] = 'Extension sodium absente';
$language['selfUpdate_step_obstacle_nozip'] = 'Extension zip absente';
$language['selfUpdate_step_obstacle_nodownload'] = 'Téléchargement impossible depuis ce serveur';
$language['selfUpdate_step_obstacle_notwritable'] = 'Dossiers cache/ ou save/ non accessibles en écriture';
$language['selfUpdate_step_manifest'] = 'Fichier de version lu et signature vérifiée';
$language['selfUpdate_step_newer'] = 'Version plus récente que la vôtre';
$language['selfUpdate_step_php'] = 'Version de PHP suffisante';
$language['selfUpdate_step_dbbackup'] = 'Sauvegarde de la base';
$language['selfUpdate_step_download'] = 'Téléchargement et contrôle du paquet';
$language['selfUpdate_step_extract'] = 'Décompression';
$language['selfUpdate_step_version'] = 'Contenu conforme à la version annoncée';
$language['selfUpdate_step_writable'] = 'Droits d\'écriture sur les fichiers à remplacer';
$language['selfUpdate_step_filesbackup'] = 'Sauvegarde des fichiers remplacés';
$language['selfUpdate_step_copy'] = 'Copie des nouveaux fichiers';
$language['selfUpdate_step_rollback'] = 'Retour aux fichiers d\'origine';
$language['selfUpdate_step_migrations'] = 'Mise à jour de la base';
$language['selfUpdate_step_done'] = 'Terminé';
$language['menuLeftSystem_account'] = 'Clé de licence';
$language['account_title'] = 'Clé de licence';
$language['account_intro'] = 'La clé de licence relie cet annuaire à votre compte Super Webmaster. Elle est gratuite et n\'expire pas. Avec elle :';
$language['account_benefit_pagerank'] = 'le PageRank sur 10 de chaque fiche, calculé par Super Webmaster sur les liens que reçoit le site ;';
$language['account_benefit_list'] = 'une place dans la liste des annuaires Super Arfooo, sur super-webmaster.com, avec un lien vers votre annuaire ;';
$language['account_benefit_shop'] = 'l\'achat de thèmes et de plugins depuis l\'administration.';
$language['account_how'] = 'Créez votre compte, ou connectez-vous, générez une clé de licence, puis collez-la ci-dessous.';
$language['account_open'] = 'Ouvrir mon compte Super Webmaster';
$language['account_key'] = 'Clé de licence';
$language['account_save'] = 'Enregistrer la clé';
$language['account_unlink'] = 'Retirer la clé';
$language['account_unlink_confirm'] = 'Retirer la clé de licence de cet annuaire ? Les mises à jour en un clic et le PageRank des fiches seront en pause jusqu\'à ce que vous la remettiez.';
$language['account_msg_empty'] = 'Le champ était vide : rien n\'a changé. Collez votre clé de licence, puis enregistrez. Pour retirer la clé de cet annuaire, utilisez le bouton « Retirer la clé ».';
$language['account_linked'] = 'Clé de licence enregistrée (clé';
$language['account_not_linked'] = 'Aucune clé de licence.';
$language['account_msg_linked'] = 'Clé de licence enregistrée : cet annuaire est relié à votre compte Super Webmaster.';
$language['account_msg_unlinked'] = 'Clé retirée. Les mises à jour en un clic et le PageRank des fiches sont en pause, et l\'annuaire sortira de la liste des annuaires Super Arfooo.';
$language['account_msg_invalid'] = 'Cette clé n\'a pas le bon format. Copiez-la à nouveau depuis votre compte, par exemple SA-ABCDE-FGHJK-MNPQR-STVWX-YZ234.';
$language['account_privacy'] = 'La clé identifie votre annuaire auprès de super-webmaster.com. Avec elle partent l\'adresse et la version de l\'annuaire (une fois par jour au plus, et à l\'installation, à une mise à jour ou à la reprise d\'un ancien Arfooo), ainsi que les noms de domaine des fiches publiées, pour calculer leur PageRank. Rien sur vos visiteurs.';
$language['account_benefit_updates'] = 'les mises à jour de Super Arfooo, en un clic depuis cette administration ;';
$language['account_msg_unknown'] = 'Super Webmaster ne connaît pas cette clé, ou elle a été révoquée. Elle n\'est pas enregistrée : vérifiez-la dans votre compte.';
$language['account_msg_used'] = 'Cette clé sert déjà un autre annuaire. Elle n\'est pas enregistrée : une clé sert un annuaire, une fois pour toutes. Générez-en une autre dans votre compte.';
$language['account_msg_offline'] = 'Clé enregistrée. Super Webmaster ne répond pas pour l\'instant : elle sera vérifiée à son prochain passage.';
$language['licence_missing'] = 'Cet annuaire n\'a pas de clé de licence. Il tourne normalement, mais sans les mises à jour en un clic, sans le PageRank des fiches et sans sa place dans la liste des annuaires Super Arfooo de super-webmaster.com. La clé est gratuite.';
$language['licence_refused'] = 'Super Webmaster ne reconnaît plus la clé de licence de cet annuaire : elle a été révoquée ou supprimée. Les mises à jour sont en pause.';
$language['licence_used'] = 'La clé de licence de cet annuaire sert déjà un autre annuaire. Les mises à jour sont en pause.';
$language['licence_open'] = 'Régler la clé de licence';
$language['selfUpdate_obstacle_nolicence'] = 'cet annuaire n\'a pas de clé de licence (gratuite, à enregistrer dans Système > Clé de licence)';
$language['selfUpdate_err_licence'] = 'Super Webmaster ne reconnaît pas la clé de licence de cet annuaire, rien n\'a été installé';
$language['selfUpdate_err_licenceused'] = 'la clé de licence de cet annuaire sert déjà un autre annuaire, rien n\'a été installé';
$language['menuLeftIndex_taxonomy'] = 'Catégories de départ';
$language['taxonomy_title'] = 'Catégories de départ et détection';
$language['taxonomy_error'] = 'L\'import a échoué :';
$language['taxonomy_done'] = 'Import terminé.';
$language['taxonomy_created'] = 'Créées';
$language['taxonomy_linked'] = 'Reliées';
$language['taxonomy_moved'] = 'Déplacées';
$language['taxonomy_completed'] = 'Complétées';
$language['taxonomy_saved'] = 'Réglage enregistré.';
$language['taxonomy_tree_h2'] = 'Arborescence fournie avec Super Arfooo';
$language['taxonomy_file'] = 'Le fichier contient';
$language['taxonomy_categories'] = 'catégories';
$language['taxonomy_families'] = 'familles';
$language['taxonomy_subs'] = 'sous-catégories';
$language['taxonomy_activities'] = 'activités';
$language['taxonomy_db'] = 'Votre annuaire compte';
$language['taxonomy_db_linked'] = 'dont reliées à l\'arborescence :';
$language['taxonomy_db_keywords'] = 'avec des mots de détection :';
$language['taxonomy_import_help'] = 'L\'import ajoute les catégories qui manquent. Il ne supprime rien et ne renomme rien : vos noms, vos adresses et vos textes restent tels quels. Une catégorie déjà présente reçoit seulement les mots de détection, les codes NAF et le nom anglais qui lui manquent. Vous pouvez relancer l\'import sans risque.';
$language['taxonomy_empty_help'] = 'Une catégorie sans aucune fiche n\'est pas dans le plan du site et demande aux moteurs de ne pas l\'indexer. Les nouvelles catégories n\'apparaissent donc dans Google qu\'une fois remplies.';
$language['taxonomy_match_by_name'] = 'Relier les catégories existantes qui portent le même nom au même niveau, au lieu d\'en créer une deuxième';
$language['taxonomy_import_button'] = 'Importer les catégories de départ';
$language['taxonomy_detection_h2'] = 'Détection de la catégorie';
$language['taxonomy_detection_help'] = 'Quand un webmaster saisit l\'adresse de son site, l\'annuaire lit sa page d\'accueil et choisit la catégorie dont les mots ressemblent le plus aux siens. Il propose aussi deux ou trois autres catégories proches. Si le webmaster donne un SIRET, son code d\'activité (NAF) vient confirmer ou corriger ce choix. Pour une catégorie que vous créez vous-même, ce sont son nom et ses mots de détection qui comptent.';
$language['taxonomy_detection_enabled'] = 'Proposer la catégorie d\'après l\'adresse du site';
$language['taxonomy_test_h2'] = 'Tester la détection sur un site';
$language['taxonomy_test_button'] = 'Tester';
$language['taxonomy_test_unreadable'] = 'Impossible de lire ce site : adresse erronée, site hors ligne ou qui refuse les robots.';
$language['taxonomy_test_none'] = 'Aucune catégorie ne ressort franchement : le webmaster choisira lui-même.';
$language['category_keywords'] = 'Mots de détection';
$language['category_keywords_help'] = 'Mots qui servent à reconnaître cette catégorie d\'après le texte d\'un site, séparés par des espaces : métiers, produits, synonymes.';
$language['category_naf'] = 'Codes NAF';
$language['category_naf_help'] = 'Codes d\'activité NAF 2025 séparés par des espaces (43.22G, 43.22 ou 43). Le SIRET d\'un site les fait correspondre à cette catégorie.';
$language['settingIndex_display_pagerank'] = 'Afficher le score de qualité';
$language['settingIndex_pagerank_mode1'] = 'Utiliser la méthode 1 pour générer le score de qualité';
$language['settingIndex_pagerank_mode2'] = 'Utiliser la méthode 2 pour générer le score de qualité';
$language['settingIndex_pagerank_mode2_url'] = 'Adresse du serveur distant pour générer le score avec la méthode 2 (URL)';
$language['settingIndex_pagerank_cache'] = 'Durée de vie du cache pour les scores de qualité (en jours)';
$language['settingIndex_h2_stats'] = 'Statistiques';
$language['settingIndex_display_stats'] = 'Afficher les statistiques de l\'annuaire';
$language['settingIndex_stats_on'] = 'Si oui, afficher';
$language['settingIndex_display_approved_websites'] = 'Le nombre de sites publiés';
$language['settingIndex_display_pending_websites'] = 'Le nombre de sites en attente';
$language['settingIndex_display_rejected_websites'] = 'Le nombre de sites refusés';
$language['settingIndex_count_from'] = 'à partir de';
$language['settingIndex_count_sites'] = 'sites';
$language['settingIndex_count_threshold_help'] = 'En dessous de ce nombre, la ligne reste masquée pour les visiteurs. Zéro n\'est jamais affiché.';
$language['settingIndex_count_webmasters'] = 'webmasters';
$language['settingIndex_waiting_zero_help'] = 'Masqué quand aucun site n\'attend.';
$language['settingIndex_display_ban_websites'] = 'Le nombre de sites bannis';
$language['settingIndex_display_numb_cat'] = 'Le nombre de catégories';
$language['settingIndex_display_numb_keyword'] = 'Le nombre de mots-clés';
$language['settingIndex_display_numb_webmasters'] = 'Le nombre de webmasters';
$language['settingIndex_h2_email'] = 'Envoi des e-mails';
$language['settingIndex_email_confirm'] = 'Demander la confirmation de l\'adresse e-mail';
$language['settingIndex_email_confirm_desc'] = 'Le webmaster confirme son compte, ou l\'inscription de son site, en cliquant sur le lien d\'un e-mail.';
$language['settingIndex_email_approved_website'] = 'Prévenir le webmaster quand son site est validé';
$language['settingIndex_email_banned_website'] = 'Prévenir le webmaster quand son site est banni';
$language['settingIndex_email_submit_website'] = 'Confirmer au webmaster que son site est bien reçu';
$language['settingIndex_email_submit_website_admin'] = 'Prévenir l\'administrateur de chaque site proposé';
$language['settingIndex_email_submit_comment_admin'] = 'Prévenir l\'administrateur de chaque nouvel avis';
$language['settingIndex_email_submit_error_admin'] = 'Prévenir l\'administrateur de chaque problème signalé sur une fiche';
$language['settingIndex_email_newsletter'] = 'Proposer l\'abonnement à la newsletter';
$language['settingIndex_h2_search_engine'] = 'Moteur de recherche';
$language['settingIndex_search_advanced'] = 'Afficher le lien Recherche avancée';
$language['settingIndex_search_like'] = 'Chercher par la méthode LIKE';
$language['settingIndex_search_like_desc'] = 'La méthode LIKE trouve aussi les mots d\'une seule lettre. Sans elle, la recherche FULL TEXT ignore les mots de moins de 4 lettres. Mieux vaut ne pas changer les longueurs minimale et maximale ci-dessous.';
$language['settingIndex_search_like_min'] = 'Longueur minimale d\'un mot cherché par LIKE';
$language['settingIndex_search_like_max'] = 'Longueur maximale d\'un mot cherché par LIKE';
$language['settingIndex_search_operator'] = 'Lien entre les mots cherchés';
$language['settingIndex_search_operator_and'] = 'Tous les mots (ET)';
$language['settingIndex_search_operator_or'] = 'Au moins un des mots (OU)';
$language['settingIndex_search_fields'] = 'Chercher dans';
$language['settingIndex_search_fields_title'] = 'Titre';
$language['settingIndex_search_fields_desc'] = 'Description';
$language['settingIndex_search_fields_url'] = 'URL';
$language['settingIndex_cache_optimization'] = 'Cache et vitesse';
$language['settingIndex_h2_rss_feeds'] = 'Flux RSS';
$language['settingIndex_rss_news'] = 'Proposer le flux RSS des nouveaux sites';
$language['settingIndex_rss_cat'] = 'Proposer un flux RSS par catégorie';
$language['settingIndex_rss_web'] = 'Proposer un flux RSS par site';

// package.tpl
$language['settingPackage_html_title'] = 'Offres payantes';
$language['settingPackage_h1'] = 'Offres payantes';
$language['settingPackage_kept_used'] = 'Cette offre n\'a pas été supprimée : des fiches l\'utilisent ou des webmasters l\'ont déjà payée. La supprimer leur ferait perdre ce qu\'ils ont acheté.';
$language['settingPackage_kept_builtin'] = 'Cette offre n\'a pas été supprimée : elle est fournie par Super Arfooo (Privilège, VIP ou Pro) et ne pourrait pas être recréée. Vous pouvez changer son nom, son prix et ce qu\'elle permet.';
$language['settingPackage_desc1'] = 'Ce que chaque offre permet dans la fiche : nombre de mots-clés, longueur et HTML de la description, image, priorité dans les listes. Le prix, le délai de validation et les jours à la une se règlent aussi dans « Offres et validation ».';
$language['settingPackage_desc2'] = 'Le paiement passe par PayPal ou par carte bancaire avec Stripe. Les clés de vos comptes se saisissent dans';
$language['settingPackage_h2'] = 'Offres existantes';
$language['settingPackage_th_name'] = 'Nom de l\'offre';
$language['settingPackage_h2_create'] = 'Créer une offre';

// paymentProcessor.tpl
$language['settingPaymentProcessor_html_title'] = 'Moyens de paiement';
$language['settingPaymentProcessor_h1'] = 'Moyens de paiement';
$language['settingPaymentProcessor_th_payment_method_name'] = 'Nom du moyen de paiement';
$language['settingPaymentProcessor_th_enabled'] = 'Activé';
$language['settingPaymentProcessor_mixed_currencies'] = 'Attention : vos moyens de paiement activés n\'encaissent pas dans la même devise. Les prix s\'affichent dans une seule devise (celle de PayPal) : réglez la même devise pour PayPal et pour Stripe, sinon un client pourrait payer dans une autre devise que celle affichée.';


//// --> template/templateName/site/
// banned.tpl
$language['siteBanned_html_title'] = 'Sites bannis';
$language['siteBanned_show_arbo'] = 'Sites bannis';
$language['siteBanned_h1'] = 'Sites bannis';
$language['siteBanned_desc1'] = 'Les sites que vous avez bannis de l\'annuaire.';
$language['siteBanned_desc2'] = 'D\'ici, vous pouvez rouvrir leur fiche ou les supprimer.';
$language['siteBanned_th_website_name'] = 'Titre du site';

// banSite.tpl
$language['siteBanSite_html_title'] = 'Bannir des sites';
$language['siteBanSite_h1'] = 'Bannir des sites';
$language['siteBanSite_desc1'] = 'Écrivez une adresse de site par ligne.';
$language['siteBanSite_desc2'] = 'L\'astérisque (*) remplace n\'importe quelle suite de caractères : il sert à bannir tous les sous-domaines d\'un site (blog, forum...).';
$language['siteBanSite_h2_unban'] = 'Lever le bannissement de sites';

// edit.tpl
$language['siteEdit_html_title'] = 'Modifier la fiche';
$language['siteEdit_h1'] = 'Modifier la fiche';
$language['siteEdit_cat'] = 'Catégories';
$language['siteEdit_additional_categories'] = 'Catégories supplémentaires';
$language['siteEdit_additional_categories_none'] = '- Aucune -';
$language['siteEdit_category_proposal'] = 'Catégories proposées par le webmaster';
$language['siteEdit_images'] = 'Photos';
$language['siteEdit_add_images'] = 'Ajouter des photos';
$language['siteEdit_add_an_image'] = 'Ajouter une photo';
$language['siteEdit_general_information'] = 'Présentation du site';
$language['siteEdit_language_site'] = 'Langue du site';
$language['siteEdit_select_language_site'] = 'Choisissez la langue du site';
$language['siteEdit_webmaster_email'] = 'Adresse e-mail du webmaster';
$language['siteEdit_webmaster_contact'] = 'Écrire au webmaster';
$language['siteEdit_webmaster_name'] = 'Nom du webmaster';
$language['siteEdit_unclaimed'] = 'Fiche ajoutée par l\'annuaire';
$language['siteEdit_unclaimed_no'] = 'Non';
$language['siteEdit_unclaimed_yes'] = 'Oui, non revendiquée';
$language['siteEdit_unclaimed_hint'] = 'Sans webmaster : lien en nofollow et bouton « Revendiquer cette fiche » pour le propriétaire du site.';
$language['siteEdit_website_title'] = 'Titre du site';
$language['siteEdit_website_url'] = 'Adresse du site';
$language['siteEdit_button_metas'] = 'Remplir depuis le site';
$language['siteEdit_display_website'] = 'Voir le site';
$language['siteEdit_rss_feed_title'] = 'Titre du flux RSS';
$language['siteEdit_rss_feed_url'] = 'Adresse du flux RSS';
$language['siteEdit_display_rss_feed'] = 'Voir le flux RSS';
$language['siteEdit_backlink_url'] = 'Adresse de la page qui porte le lien retour';
$language['siteEdit_website_desc'] = 'Description';
$language['siteEdit_website_html_text'] = 'Texte seul';
$language['siteEdit_website_html_user'] = 'HTML (webmaster)';
$language['siteEdit_website_html_admin'] = 'HTML (administrateur)';
$language['siteEdit_additional_fields'] = 'Champs supplémentaires';
$language['siteEdit_select_keywords'] = 'Choisissez les mots-clés';
$language['siteEdit_select_keyword'] = 'Choisissez un mot-clé';
$language['siteEdit_keyword'] = 'Mot-clé';
$language['siteEdit_keyword_proposal'] = 'Mots-clés proposés par le webmaster';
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
$language['siteEdit_delete_thumbs_customized'] = 'Supprimer l\'image envoyée';
$language['siteEdit_upload_another_thumbs'] = 'Envoyer une autre image';
$language['siteEdit_update_thumbs'] = 'Refaire la capture du site';
$language['siteEdit_delete_thumbs'] = 'Supprimer la capture et afficher l\'image ascreen.jpg du site';
$language['siteEdit_delete_ascreen'] = 'Supprimer l\'image ascreen.jpg et afficher la capture';
$language['siteEdit_checking_website'] = 'Contrôle du site en cours...';
$language['siteEdit_delete_image'] = 'Supprimer cette image ?';
$language['siteEdit_website_comments'] = 'Avis sur ce site';
$language['siteEdit_th_comments'] = 'Avis';
$language['siteEdit_th_users'] = 'Utilisateurs';
$language['siteEdit_th_date'] = 'Date';
$language['siteEdit_th_ip'] = 'Adresse IP';
$language['siteEdit_th_validated'] = 'Validé';
$language['siteEdit_ad_website_detail'] = 'Publicité sur la fiche du site';

// errorCode.tpl
$language['siteErrorCode_html_title'] = 'Sites en erreur HTTP';
$language['siteErrorCode_h1'] = 'Sites en erreur HTTP';
$language['siteErrorCode_status'] = 'Statut';
$language['task_status_active'] = 'en cours';
$language['task_status_pause'] = 'en pause';
$language['task_status_finish'] = 'terminée';
$language['siteErrorCode_progress'] = 'Progression';
$language['siteErrorCode_checked_sites'] = 'Sites contrôlés';
$language['siteErrorCode_desc1'] = 'Ce contrôle trouve les sites dont la réponse HTTP n\'est pas 200 : redirections (301, 302), pages introuvables (404), erreurs du serveur (500)...';
$language['siteErrorCode_desc2'] = 'Un site qui refuse seulement le robot de l\'annuaire (pare-feu, contrôle anti-robots) est relu par le service de lecture des pages, quand il est réglé dans Réglages, Inscription des sites : il n\'est alors pas compté en erreur. Les codes affichés datent du dernier contrôle : relancez-le après une mise à jour.';
$language['siteErrorCode_th_website_name'] = 'Titre du site';
$language['siteErrorCode_th_http'] = 'Code HTTP';

// search.tpl
$language['siteSearch_html_title'] = 'Chercher un site';
$language['siteSearch_arbo'] = 'Chercher un site';
$language['siteSearch_h1'] = 'Chercher un site';
$language['siteSearch_desc1'] = 'Saisissez le titre du site, ou un morceau de son adresse sans le http:// du début.';
$language['siteSearch_button_search'] = 'Rechercher';
$language['siteSearch_h2'] = 'Sites trouvés';
$language['siteSearch_th_website_name'] = 'Titre du site';
$language['siteSearch_th_url'] = 'URL';
$language['siteSearch_th_ban'] = 'Site banni';
$language['siteSearch_th_backlink'] = 'Lien retour';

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


//// --> template/templateName/siteProblem/
// index.tpl
$language['siteProblem_html_title'] = 'Problèmes signalés par les visiteurs';
$language['siteProblem_h1'] = 'Problèmes signalés par les visiteurs';
$language['siteProblem_desc1'] = 'Les fiches qu\'un visiteur a signalées, avec la nature du problème et son message.';
$language['siteProblem_th_website_name'] = 'Titre du site';
$language['siteProblem_th_problem_type'] = 'Nature du problème';
$language['siteProblem_th_problem_detail'] = 'Message du visiteur';
$language['siteProblem_bad_category'] = 'Mauvaise catégorie';
$language['siteProblem_spam'] = 'Spam';
$language['siteProblem_other'] = 'Autre problème';


//// --> template/templateName/system/
// backlink.tpl
$language['systemBacklink_html_title'] = 'Vérifier les liens retour';
$language['systemBacklink_h1'] = 'Vérifier les liens retour';
$language['systemBacklink_backlinks_checked'] = 'Liens retour vérifiés';
$language['systemBacklink_desc1'] = 'Ce contrôle regarde si les liens retour déclarés à l\'inscription sont toujours en place.';
$language['systemBacklink_desc2'] = 'Vous recevrez un e-mail quand il sera terminé.';

// checkSecurity.tpl
$language['systemCheckSecurity_desc1'] = 'Une nouvelle version de Super Arfooo est disponible.';
$language['systemCheckSecurity_desc2'] = 'Installez-la depuis la page Version : elle peut corriger des failles de sécurité.';
$language['systemCheckSecurity_install_dir'] = 'Attention : le dossier install/ est encore sur le serveur. Supprimez-le, il donne accès à la réinstallation de l\'annuaire.';


// index.tpl
$language['systemIndex_html_title'] = 'Vérifier les mises à jour';
$language['systemIndex_h1'] = 'Vérifier les mises à jour';
$language['systemIndex_desc'] = 'Vérifiez que votre version de Super Arfooo est à jour';
$language['systemIndex_desc1'] = 'Votre annuaire est à jour : vous avez la dernière version de Super Arfooo.';
$language['systemIndex_current'] = 'Version installée';
$language['systemIndex_last'] = 'Dernière version publiée';
$language['systemIndex_check_now'] = 'Vérifier maintenant';
$language['systemIndex_check_now_help'] = 'L\'annuaire regarde d\'habitude une fois par jour s\'il existe une nouvelle version. Ce bouton regarde tout de suite.';
$language['systemIndex_checked_ok'] = 'Vérifié à l\'instant auprès de super-webmaster.com.';
$language['systemIndex_checked_ko'] = 'Super Webmaster n\'a pas répondu. Réessayez dans quelques minutes : la dernière réponse connue reste affichée.';

// information.tpl
$language['systemInfo_html_title'] = 'État du serveur';
$language['systemInfo_h1'] = 'Fichiers et dossiers';
$language['systemInfo_install_dir'] = 'Le dossier install/ est encore sur le serveur';
$language['systemInfo_cache_dir'] = 'L\'annuaire peut écrire dans le dossier cache/';
$language['systemInfo_save_dir'] = 'L\'annuaire peut écrire dans le dossier save/';
$language['systemInfo_uploads_img_cat_dir'] = 'L\'annuaire peut écrire dans le dossier uploads/images_categories/';
$language['systemInfo_uploads_img_thumbs_dir'] = 'L\'annuaire peut écrire dans le dossier uploads/images_thumbs/';
$language['systemInfo_h2'] = 'Serveur';
$language['systemInfo_php_version'] = 'Version de PHP';
$language['systemInfo_mysql_version'] = 'Version de MySQL';
$language['systemInfo_template_version'] = 'Version de Template Lite';

// optimize.tpl
$language['systemOptimize_html_title'] = 'Optimiser les tables MySQL';
$language['systemOptimize_h1'] = 'Optimiser les tables MySQL';
$language['systemOptimize_desc1'] = 'Cette opération réorganise les tables de la base de données pour qu\'elles prennent moins de place.';
$language['systemOptimize_desc2'] = 'Elle ne supprime aucune donnée.';

// restore.tpl
$language['systemRestore_html_title'] = 'Restaurer la base de données';
$language['systemRestore_h1'] = 'Restaurer la base de données';
$language['systemRestore_desc1'] = 'Cette opération remet la base de données dans l\'état d\'une sauvegarde. Elle lit un fichier produit par Système > Sauvegarder, compressé ou non.';
$language['systemRestore_desc2'] = 'Choisissez votre fichier de sauvegarde avec le formulaire ci-dessous.';
$language['systemRestore_desc3'] = 'La restauration peut prendre plusieurs minutes. Ne fermez pas la page.';
$language['systemRestore_desc4'] = 'Les données de la sauvegarde remplacent toutes les données actuelles : rien n\'est fusionné.';
$language['systemRestore_desc5'] = 'Sur certains hébergements, PHP coupe les opérations trop longues et la restauration échoue. Passez alors par un autre moyen, SSH par exemple.';
$language['systemRestore_desc6'] = 'Faites une sauvegarde avant de commencer.';
$language['systemRestore_file_type'] = 'Type de fichier';
$language['systemRestore_file_gzip'] = 'Gzip';
$language['systemRestore_file_text'] = 'Texte';
$language['systemRestore_backup_file'] = 'Fichier de sauvegarde';
$language['systemRestore_button_restore'] = 'Restaurer';
$language['systemRestore_done'] = 'Restauration terminée, requêtes exécutées';
$language['systemRestore_error'] = 'La restauration s\'est arrêtée :';

// save.tpl
$language['systemSave_html_title'] = 'Sauvegarder la base de données';
$language['systemSave_h1'] = 'Sauvegarder la base de données';
$language['systemSave_desc1'] = 'Cette opération copie toute la base de données de l\'annuaire dans un fichier.';
$language['systemSave_desc2'] = 'Le fichier, en texte ou compressé (gzip), est rangé dans le dossier save/. Il sert ensuite à restaurer les tables et leur contenu.';
$language['systemSave_action'] = 'Action';
$language['systemSave_action_both'] = 'Ranger sur le serveur et télécharger';
$language['systemSave_action_dl'] = 'Télécharger';
$language['systemSave_action_store'] = 'Stocker';

// thumb.tpl
$language['systemThumb_html_title'] = 'Refaire les captures des sites';
$language['systemThumb_h1'] = 'Refaire les captures des sites';
$language['systemThumb_desc1'] = 'Cette opération refait la capture d\'écran de tous les sites de l\'annuaire.';


//// --> template/templateName/tag/
// banTag.tpl
$language['tagBan_html_title'] = 'Bannir des tags';
$language['tagBan_h1'] = 'Bannir des tags';
$language['tagBan_desc1'] = 'Écrivez un tag par ligne.';
$language['tagBan_desc2'] = 'L\'astérisque (*) remplace n\'importe quelle suite de caractères.';
$language['tagBan_tags'] = 'Tags';
$language['tagBan_button_ban_tags'] = 'Bannir';
$language['tagBan_button_unban_tags'] = 'Débannir';
$language['tagBan_remove_title'] = 'Lever le bannissement de tags';

// index.tpl
$language['tagIndex_html_title'] = 'Gérer les tags';
$language['tagIndex_th_tags'] = 'Tags';
$language['tagIndex_th_search_times'] = 'Nombre de recherches';
$language['tagIndex_th_banned'] = 'Banni';

// show.tpl
$language['tagShow_html_title'] = 'Publicité sur la page du tag';
$language['tagShow_h1'] = 'Publicité sur la page du tag';
$language['tagShow_predefine_ad'] = 'Régler ici la place de la publicité';


//// --> template/templateName/template/
// index.tpl
$language['templateIndex_html_title'] = 'Gérer les thèmes';
$language['templateIndex_h1'] = 'Gérer les thèmes';
$language['templateIndex_desc1'] = 'Choisissez le thème de votre annuaire : un clic sur « Utiliser ce thème » le met en ligne.';
$language['templateIndex_desc_appearance'] = 'Les couleurs, le logo et la police du thème en service se règlent ensuite dans';
$language['templateIndex_desc2'] = 'Pour ajouter un thème, déposez son dossier dans templates/. Il apparaît ici tout seul.';
$language['templateIndex_th_template_name'] = 'Nom du thème';
$language['templateIndex_preview'] = 'Aperçu';
$language['templateIndex_enabled'] = 'Activé';
$language['templateIndex_in_use'] = 'Thème de votre annuaire';
$language['templateIndex_to_appearance'] = 'Régler ses couleurs';
$language['templateIndex_use'] = 'Utiliser ce thème';
$language['templateIndex_applied'] = 'Thème en service :';
$language['templateIndex_base_name'] = 'Arfooo';
$language['templateIndex_base_desc'] = 'Le thème d\'origine de Super Arfooo, clair et sobre. Les autres thèmes en reprennent les pages et changent l\'habillage.';
$language['templateIndex_disabled'] = 'Désactivé';


//// --> template/templateName/user/
// administrator.tpl
$language['userAdministrator_html_title'] = 'Gérer les administrateurs';
$language['userAdministrator_h1'] = 'Gérer les administrateurs';
$language['userAdministrator_login'] = 'Identifiant';
$language['userAdministrator_h2'] = 'Ajouter un administrateur';
$language['userAdministrator_pass'] = 'Mot de passe';

// banEmail.tpl
$language['userBanEmail_html_title'] = 'Bannir des adresses e-mail';
$language['userBanEmail_h1'] = 'Bannir des adresses e-mail';
$language['userBanEmail_desc1'] = 'Écrivez une adresse e-mail par ligne.';
$language['userBanEmail_desc2'] = 'L\'astérisque (*) remplace n\'importe quelle suite de caractères.';
$language['userBanEmail_emails'] = 'Adresses e-mail';
$language['userBanEmail_unban_emails'] = 'Lever le bannissement d\'adresses e-mail';

// banIp.tpl
$language['userBanIp_html_title'] = 'Bannir des adresses IP';
$language['userBanIp_h1'] = 'Bannir des adresses IP';
$language['userBanIp_desc1'] = 'Écrivez une adresse IP par ligne.';
$language['userBanIp_desc2'] = 'L\'astérisque (*) remplace n\'importe quelle suite de caractères.';
$language['userBanIp_ip'] = 'Adresses IP';
$language['userBanIp_unban_ip'] = 'Lever le bannissement d\'adresses IP';

// editAdministrator.tpl
$language['userEditAdmin_html_title'] = 'Modifier l\'administrateur';
$language['userEditAdmin_h1'] = 'Modifier l\'administrateur';

// editModerator.tpl
$language['userEditModerator_html_title'] = 'Modifier le modérateur';
$language['userEditModerator_h1'] = 'Modifier le modérateur';
$language['userEditModerator_email'] = 'Adresse e-mail';

// editWebmaster.tpl
$language['userEditWebmaster_html_title'] = 'Modifier le webmaster';
$language['userEditWebmaster_h1'] = 'Modifier le webmaster';
$language['userEditWebmaster_th_url'] = 'URL';
$language['userEditWebmaster_th_status'] = 'Statut';
$language['userEditWebmaster_th_backlink'] = 'Lien retour';
$language['userEditWebmaster_approved'] = 'Validé';
$language['userEditWebmaster_pending'] = 'En attente';
$language['userEditWebmaster_banned'] = 'Banni';
$language['userEditWebmaster_email'] = 'Adresse e-mail';

// index.tpl
$language['userIndex_html_title'] = 'Changer de mot de passe';
$language['userIndex_meta_description'] = 'Choisissez un nouveau mot de passe pour votre compte d\'administrateur.';
$language['userIndex_arbo'] = 'Mot de passe';
$language['userIndex_h1'] = 'Changer de mot de passe';
$language['userIndex_new_pass'] = 'Nouveau mot de passe';
$language['userIndex_repeat_new_pass'] = 'Nouveau mot de passe, une seconde fois';
$language['userIndex_current_pass'] = 'Mot de passe actuel';
$language['userIndex_saved'] = 'Votre mot de passe est changé.';
$language['userIndex_wrong'] = 'Le mot de passe actuel ne correspond pas. Rien n\'a été changé.';
$language['userIndex_mismatch'] = 'Les deux saisies du nouveau mot de passe sont différentes. Rien n\'a été changé.';
$language['userIndex_empty'] = 'Indiquez un nouveau mot de passe.';

// moderator.tpl
$language['userModerator_html_title'] = 'Gérer les modérateurs';
$language['userModerator_h1'] = 'Gérer les modérateurs';
$language['userModerator_th_login'] = 'Adresse e-mail';
$language['userModerator_th_websites'] = 'Sites : validés | refusés | bannis';
$language['userModerator_h2'] = 'Ajouter un modérateur';
$language['userModerator_email'] = 'Adresse e-mail';
$language['userModerator_password'] = 'Mot de passe';

// newsletter.tpl
$language['userNewsletter_html_title'] = 'Newsletter';
$language['userNewsletter_h1'] = 'Newsletter';
$language['userNewsletter_desc1'] = 'D\'ici, vous écrivez à tous les webmasters ou aux abonnés de la newsletter.';
$language['userNewsletter_desc2'] = 'L\'envoi se fait en tâche de fond : vous pouvez continuer à travailler.';
$language['userNewsletter_desc3'] = 'Vous pouvez l\'arrêter et le reprendre quand vous voulez.';
$language['userNewsletter_desc4'] = 'Un e-mail vous préviendra quand tout sera parti.';
$language['userNewsletter_subject'] = 'Sujet';
$language['userNewsletter_message'] = 'Message';
$language['userNewsletter_email_number'] = 'Nombre d\'e-mails envoyés par minute';
$language['userNewsletter_newsletter_to'] = 'Destinataires';
$language['userNewsletter_subscribers'] = 'Abonnés à la newsletter';
$language['userNewsletter_all'] = 'Toutes les adresses';
$language['userNewsletter_test'] = 'Essai (envoyé à l\'administrateur seulement)';
$language['userNewsletter_csv_file_only'] = 'Adresses d\'un fichier CSV seulement';
$language['userNewsletter_newsletter_from'] = 'Adresse de l\'expéditeur';
$language['userNewsletter_email_sent'] = 'E-mails envoyés';

// newsletterEmail.tpl
$language['userNewsletterEmail_html_title'] = 'Adresses e-mail : importer et exporter';
$language['userNewsletterEmail_h1'] = 'Adresses e-mail : importer et exporter';
$language['userNewsletterEmail_desc1'] = 'Les adresses s\'importent et s\'exportent en fichier CSV.';
$language['userNewsletterEmail_h2_export'] = 'Exporter';
$language['userNewsletterEmail_dl_export'] = 'Télécharger le fichier CSV';
$language['userNewsletterEmail_h2_import'] = 'Importer';
$language['userNewsletterEmail_csv_file'] = 'Fichier';
$language['userNewsletterEmail_import_email'] = 'Importer';

// webmaster.tpl
$language['userWebmaster_html_title'] = 'Gérer les webmasters';
$language['userWebmaster_h1'] = 'Webmasters';
$language['userWebmaster_desc1'] = 'Le lien Modifier montre l\'état de chaque site du webmaster, et s\'il porte un lien retour.';
$language['userWebmaster_desc2'] = 'Vous pouvez aussi y modifier ou supprimer ses sites.';
$language['userWebmaster_desc3'] = 'Pour trouver un webmaster, saisissez son adresse e-mail ou un morceau de celle-ci.';
$language['userWebmaster_th_email'] = 'Adresse e-mail';
$language['userWebmaster_th_web'] = 'Nombre de sites';


/* Admin Texts END */

/*foreach ($language as $key => $val)
{
    $language[$key] = str_replace("'", "`",$val);
} */


// Liens profonds (deep links)
$language['menuLeftIndex_revisions'] = 'Modifications en attente';
$language['revisions_html_title'] = 'Modifications de fiches en attente';
$language['revisions_h1'] = 'modification(s) de fiches en attente';
$language['revisions_help'] = 'Ces fiches sont déjà publiées. Leur version actuelle reste en ligne tant que vous n\'avez pas accepté la modification.';
$language['revisions_sent_on'] = 'envoyée le';
$language['revisions_field'] = 'Champ';
$language['revisions_before'] = 'Version en ligne';
$language['revisions_after'] = 'Modification proposée';
$language['revisions_approve'] = 'Accepter et publier';
$language['revisions_reject'] = 'Refuser';
$language['revisions_none'] = 'Aucune modification en attente.';
$language['revision_field_categoryId'] = 'Catégorie';
$language['revision_field_siteTitle'] = 'Titre';
$language['revision_field_url'] = 'Adresse du site';
$language['revision_field_description'] = 'Description';
$language['revision_field_shortDescription'] = 'Présentation courte';
$language['revision_field_seoTitle'] = 'Titre pour les moteurs de recherche';
$language['revision_field_name'] = 'Nom de l\'entreprise';
$language['revision_field_rssTitle'] = 'Titre du flux RSS';
$language['revision_field_rssFeedOfSite'] = 'Flux RSS';
$language['revision_field_returnBond'] = 'Page du lien retour';
$language['revision_field_webmasterEmail'] = 'E-mail';
$language['revision_field_address'] = 'Adresse';
$language['revision_field_zipCode'] = 'Code postal';
$language['revision_field_city'] = 'Ville';
$language['revision_field_country'] = 'Pays';
$language['revision_field_phoneNumber'] = 'Téléphone';
$language['revision_field_whatsapp'] = 'WhatsApp';
$language['revision_field_openingHours'] = 'Horaires';
$language['revision_field_yearFounded'] = 'Année de création';
$language['revision_field_socialLinkedIn'] = 'LinkedIn';
$language['revision_field_socialFacebook'] = 'Facebook';
$language['revision_field_socialInstagram'] = 'Instagram';
$language['revision_field_socialTwitter'] = 'X / Twitter';
$language['revision_field_reviewsUrl'] = 'Page d\'avis';
$language['revision_field_legalUrl'] = 'Mentions légales';
$language['revision_field_privacyUrl'] = 'Confidentialité';
$language['revision_field_founderName'] = 'Fondateur';
$language['revision_field_founderRole'] = 'Fonction du fondateur';
$language['revision_field_siret'] = 'SIRET';
$language['revision_field_areaServed'] = 'Zone d\'intervention';
$language['revision_field_priceRange'] = 'Tarifs indicatifs';
$language['revision_field_logoSrc'] = 'Logo';
$language['revision_field_deepLink1Url'] = 'Lien profond 1';
$language['revision_field_deepLink1Anchor'] = 'Texte du lien 1';
$language['revision_field_deepLink2Url'] = 'Lien profond 2';
$language['revision_field_deepLink2Anchor'] = 'Texte du lien 2';
$language['revision_field_deepLink3Url'] = 'Lien profond 3';
$language['revision_field_deepLink3Anchor'] = 'Texte du lien 3';
$language['revision_field_geoCountryId'] = 'Pays (géolocalisation)';
$language['revision_field_geoRegionId'] = 'Région';
$language['revision_field_geoCityId'] = 'Ville (géolocalisation)';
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

// Paiement PayPal et Stripe, délai des offres
$language['pp_admin_test_paypal'] = 'Activé : PayPal Sandbox, aucun vrai paiement. Désactivé : vrais paiements.';
$language['pp_admin_test_stripe'] = 'Activé : seules les clés de test (sk_test_ ou rk_test_) fonctionnent. Désactivé : seules les clés réelles (sk_live_ ou rk_live_).';
$language['pp_admin_paypal_client_id'] = 'Client ID';
$language['pp_admin_paypal_secret'] = 'Secret';
$language['pp_admin_stripe_public'] = 'Clé publiable (pk_..., facultative : le paiement passe par la page de Stripe)';
$language['pp_admin_stripe_secret'] = 'Clé secrète ou restreinte (sk_... ou rk_...)';
$language['pp_admin_saved'] = 'Enregistrée : laissez vide pour la garder';
$language['pp_admin_clear'] = 'Effacer la clé enregistrée';
$language['pp_admin_secret_help'] = 'Jamais réaffichée après l\'enregistrement.';
$language['pp_admin_stripe_webhook'] = 'Secret du webhook (whsec_...)';
$language['pp_admin_stripe_webhook_help'] = 'Chez Stripe, créez un webhook pour l\'événement checkout.session.completed vers :';
$language['pp_admin_paypal_button'] = 'Bouton PayPal';
$language['pp_admin_paypal_button_help'] = 'Ajoute un bouton PayPal à côté du bouton Carte bancaire. Le client paie avec PayPal et l\'argent arrive sur votre compte Stripe. Activez d\'abord PayPal dans votre compte Stripe (Paramètres > Moyens de paiement). Sans effet avec Managed Payments, ou si le moyen de paiement PayPal de l\'annuaire est déjà activé.';
$language['pp_admin_stripe_tax'] = 'TVA des paiements par carte';
$language['pp_admin_stripe_tax_help'] = 'Managed Payments : Stripe devient le vendeur, sa page de paiement affiche « Vendu via Link », et il calcule, collecte, déclare et reverse la taxe lui-même dans plus de 80 pays, dont toute l\'Union européenne, le Royaume-Uni et les États-Unis. Vous n\'y avez aucune déclaration à faire. Activez-le d\'abord dans votre compte Stripe (Paramètres > Managed Payments). Stripe prend 3,5 % par vente en plus de ses frais habituels et traite lui-même les demandes de remboursement des clients. Stripe Tax : Stripe calcule la taxe du pays de l\'acheteur et la note sur chaque paiement, mais c\'est vous qui la déclarez et la reversez. Activez Stripe Tax dans votre compte Stripe et ajoutez-y vos inscriptions fiscales (l\'OSS de l\'Union européenne, par exemple) : sans elles, Stripe ne collecte rien.';
$language['pp_admin_tax_none'] = 'non calculée';
$language['pp_admin_tax_managed'] = 'Managed Payments : Stripe vend et déclare à votre place';
$language['pp_admin_tax_stripe_tax'] = 'Stripe Tax : Stripe calcule, vous déclarez';
$language['pp_admin_tax_behavior'] = 'Prix des offres';
$language['pp_admin_tax_inclusive'] = 'taxe comprise';
$language['pp_admin_tax_exclusive'] = 'taxe en plus';
$language['siteWaiting_deadline'] = 'À valider avant';

// Corrections, refus définitif, offres et validation automatique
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
$language['adminOffers_title'] = 'Offres et validation';
$language['adminOffers_saved'] = 'Réglages enregistrés. Les fiches en attente reprennent un créneau selon ces réglages.';
$language['adminOffers_intro'] = 'Pour chaque offre : le prix, le délai de validation affiché aux webmasters, la durée de mise en avant et, si vous le voulez, un créneau de validation automatique compté à partir de la soumission (ou du renvoi après correction). L\'heure exacte est tirée au hasard dans le créneau.';
$language['adminOffers_offer'] = 'Offre';
$language['adminOffers_price'] = 'Prix';
$language['adminOffers_promise'] = 'Délai affiché';
$language['adminOffers_featured'] = 'À la une';
$language['adminOffers_auto'] = 'Validation automatique';
$language['adminOffers_slot'] = 'Créneau';
$language['adminOffers_sensitive'] = 'Rencontre, tchat, voyance';
$language['adminOffers_accepted'] = 'Acceptés';
$language['adminOffers_sensitive_help'] = 'Colonne « Rencontre, tchat, voyance » : cochez les offres qui acceptent les sites de ces thèmes. La page publique des offres l\'indique sur chaque carte. Si toutes les offres les acceptent, la ligne disparaît des cartes : il n\'y a plus rien à comparer.';
$language['adminOffers_net'] = 'Perçu après frais';
$language['adminOffers_free'] = 'Gratuit';
$language['adminOffers_on'] = 'Activée';
$language['adminOffers_between'] = 'entre';
$language['adminOffers_and'] = 'et';
$language['adminOffers_days'] = 'jours';
$language['adminOffers_fee'] = 'frais';
$language['adminOffers_before_tax'] = 'avant TVA';
$language['adminOffers_free_hours_hint'] = '1 jour = 24 h ; 60 jours = 1 440 h (180 jours au plus).';
$language['adminOffers_free_slot_hint'] = 'Jusqu\'à 4 320 h (180 jours). De 50 à 60 jours : 1 200 et 1 440 h. Créneau divisé par deux pour un site qui affiche le badge de l\'annuaire.';
$language['adminOffers_slot_late'] = 'Le créneau dépasse le délai affiché.';
$language['adminOffers_fees_note'] = 'Frais indicatifs, à vérifier sur votre contrat et modifiables pour chaque moyen de paiement dans';
$language['adminOffers_checks'] = 'Une fiche n\'est validée automatiquement que si tous les contrôles passent : paiement confirmé, domaine non refusé, pas de contenu copié signalé, site qui répond, aucune alerte sur la description, aucune modification en attente. Sinon elle reste dans votre liste, avec la raison.';
$language['adminOffers_cron'] = 'Sur le serveur, ajoutez cette tâche planifiée (sans elle, la validation se fait au passage des visiteurs, au plus toutes les 10 minutes) :';
$language['pp_admin_fees'] = 'Frais du service';
$language['pp_admin_fees_help'] = 'Pourcentage et montant fixe par paiement, selon votre contrat. Sert au calcul du montant perçu dans « Offres et validation ».';

// Relecture des fiches validées automatiquement, remboursement
$language['autoReview_title'] = 'Validées automatiquement, à relire';
$language['autoReview_intro'] = 'Ces fiches ont été publiées par la validation automatique. Relisez-les : si une fiche pose problème, modifiez-la ou changez son statut. Cochez ensuite celles que vous avez relues.';
$language['autoReview_site'] = 'Site';
$language['autoReview_validated_on'] = 'Validée le';
$language['autoReview_see'] = 'Voir la fiche';
$language['autoReview_mark'] = 'Marquer comme relues';
$language['autoReview_empty'] = 'Aucune fiche à relire.';
$language['autoReview_done'] = 'Fiches marquées comme relues';
$language['adminOffers_refund'] = 'Rembourser une fiche payante refusée définitivement';
$language['adminOffers_refund_help'] = 'Désactivé : le paiement reste acquis, et le webmaster l\'accepte en cochant une case avant de payer. Activé : le remboursement part automatiquement chez PayPal ou Stripe au moment du refus définitif.';
$language['adminOffers_client_text'] = 'Côté public, le site affiche « Validation sous X h » et « Validée par un humain ». Les fiches validées automatiquement arrivent dans « Validées automatiquement, à relire » : relisez-les.';

$language['adminOffers_refund_failed'] = 'Remboursements refusés par le service : à faire à la main depuis le tableau de bord PayPal ou Stripe';

// Apparence
$language['appearance_title'] = 'Apparence';
$language['appearance_section_themes'] = 'Préréglages';
$language['appearance_themes_intro'] = 'Choisissez un point de départ. Un préréglage change les couleurs, la police, les arrondis, l\'en-tête et le mode d\'affichage ; votre logo, votre nom, vos illustrations et vos styles personnalisés ne bougent pas. Tout se retouche ensuite plus bas. Le thème lui-même (Classique, Marché, Minuit) se choisit dans la page Thèmes.';
$language['appearance_apply'] = 'Appliquer';
$language['appearance_current'] = 'Préréglage actuel';
$language['appearance_theme_applied'] = 'Préréglage appliqué.';
$language['appearance_section_tweaks'] = 'Retouches';
$language['appearance_header'] = 'En-tête';
$language['appearance_header_light'] = 'Clair';
$language['appearance_header_ink'] = 'Bande sombre';
$language['appearance_header_accent'] = 'Couleur d\'accent';
$language['appearance_header_help'] = 'La bande sombre et la couleur d\'accent donnent plus de caractère au haut des pages.';
$language['appearance_mode'] = 'Mode d\'affichage';
$language['appearance_mode_theme'] = 'Celui du thème (Minuit s\'ouvre en sombre, les autres en clair)';
$language['appearance_mode_light'] = 'Clair';
$language['appearance_mode_dark'] = 'Sombre';
$language['appearance_mode_auto'] = 'Comme l\'appareil du visiteur';
$language['appearance_mode_help'] = 'C\'est le mode à la première visite. Le visiteur peut toujours changer avec le bouton lune ou soleil, et son choix est retenu.';
$language['appearance_theme_classique_name'] = 'Classique';
$language['appearance_theme_classique_desc'] = 'Retour aux couleurs, à la police et au mode de votre thème, sans rien imposer. Pratique pour repartir de zéro.';
$language['appearance_theme_maitre_fou_name'] = 'Maître Fou';
$language['appearance_theme_maitre_fou_desc'] = 'Rouge laqué, bande noire comme une ceinture de kung-fu, angles nets, et le vieux maître en illustration d\'accueil.';
$language['appearance_theme_ardoise_name'] = 'Ardoise';
$language['appearance_theme_ardoise_desc'] = 'Gris bleutés, bleu franc, en-tête sombre et angles nets. Pour un annuaire professionnel ou entre entreprises.';
$language['appearance_theme_atelier_name'] = 'Atelier';
$language['appearance_theme_atelier_desc'] = 'Tons sable, ocre brûlé, police humaniste, coins arrondis. Pour l\'artisanat, les commerces de quartier, le fait main.';
$language['appearance_theme_lagon_name'] = 'Lagon';
$language['appearance_theme_lagon_desc'] = 'Bleu lagon jusque dans l\'en-tête, coins doux, ton détendu. Pour le tourisme, les loisirs, la famille.';
$language['appearance_theme_nuit_name'] = 'Nuit';
$language['appearance_theme_nuit_desc'] = 'S\'ouvre en mode sombre, accent ambre. Pour la tech, le jeu vidéo et les sites qu\'on visite le soir.';
$language['appearance_saved'] = 'Apparence enregistrée.';
$language['appearance_see_site'] = 'Voir le site';
$language['appearance_intro'] = 'Donnez à votre annuaire sa propre identité, sans toucher au code. Un champ laissé vide garde l\'apparence du thème. Ces réglages restent en place quand vous changez de thème dans la page Thèmes. Appliquer un préréglage, plus haut, remplace en revanche la couleur, la police, les coins, l\'en-tête et le mode ; logo, nom, illustrations et styles personnalisés restent.';
$language['appearance_section_colors'] = 'Couleurs et style';
$language['appearance_accent'] = 'Couleur d\'accent';
$language['appearance_accent_dark'] = 'Couleur d\'accent en thème sombre';
$language['appearance_custom_color'] = 'Personnaliser';
$language['appearance_accent_help'] = 'Boutons, liens et éléments mis en avant. Le texte des boutons passe en blanc ou en noir selon ce qui se lit le mieux.';
$language['appearance_accent_dark_help'] = 'Laissez décoché pour une version éclaircie de la couleur d\'accent, calculée automatiquement.';
$language['appearance_font'] = 'Police';
$language['appearance_font_theme'] = 'Celle du thème';
$language['appearance_font_rounded'] = 'Arrondie';
$language['appearance_font_serif'] = 'Avec empattements (classique)';
$language['appearance_font_humanist'] = 'Humaniste';
$language['appearance_font_mono'] = 'Machine à écrire';
$language['appearance_font_help'] = 'Polices déjà présentes sur les appareils des visiteurs : aucun chargement extérieur, rien n\'est envoyé à Google.';
$language['appearance_radius'] = 'Coins';
$language['appearance_radius_default'] = 'Arrondis (thème)';
$language['appearance_radius_square'] = 'Presque carrés';
$language['appearance_radius_round'] = 'Très arrondis';
$language['appearance_section_identity'] = 'Identité';
$language['appearance_brand'] = 'Nom affiché';
$language['appearance_brand_help'] = 'Deux parties : la première en normal, la seconde en gras, à côté du logo. Vide : « super arfooo ». Pensez à y mettre le nom de votre annuaire.';
$language['appearance_logo'] = 'Logo';
$language['appearance_logo_help'] = 'Remplace la rosette. Format conseillé : carré ou horizontal, fond transparent (PNG ou WebP).';
$language['appearance_favicon'] = 'Icône du site (favicon)';
$language['appearance_favicon_help'] = 'La petite image de l\'onglet du navigateur, des favoris et des résultats de Google. Envoyez une image carrée d\'au moins 192 pixels de côté, sur fond transparent si possible. Vide : la rosette.';
$language['appearance_hero'] = 'Illustration de l\'accueil';
$language['appearance_hero_help'] = 'Prend la place de l\'échelle des liens profonds en haut de l\'accueil. Idéal pour une mascotte.';
$language['appearance_empty'] = 'Image de l\'accueil tant qu\'aucun site n\'est publié';
$language['appearance_404'] = 'Illustration « page introuvable »';
$language['appearance_image_help'] = 'PNG, JPEG, WebP ou GIF, 3 Mo au plus. L\'image est réduite et réencodée automatiquement.';
$language['appearance_remove'] = 'Retirer cette image';
$language['appearance_section_masthead'] = 'Bannière du haut de page';
$language['appearance_masthead_intro'] = 'Une grande image à vos couleurs, affichée en haut des pages quel que soit le thème : votre mascotte, votre ville, votre univers. Elle mène à l\'accueil et s\'adapte toute seule aux téléphones.';
$language['appearance_masthead_image'] = 'Image de la bannière';
$language['appearance_masthead_image_help'] = 'Une image large et basse, par exemple 1 600 × 400 pixels. PNG, JPEG, WebP ou GIF, 3 Mo au plus. Elle est réencodée, et une copie plus légère est servie aux petits écrans.';
$language['appearance_masthead_small'] = 'Version pour téléphone';
$language['appearance_masthead_small_help'] = 'Facultative. Si votre bannière contient du texte, il devient illisible une fois réduit : envoyez ici une image plus haute, par exemple 800 × 400 pixels. Elle remplace la bannière sur les écrans de moins de 640 pixels de large.';
$language['appearance_masthead_fit'] = 'Présentation';
$language['appearance_masthead_fit_cover'] = 'Bande sur toute la largeur';
$language['appearance_masthead_fit_whole'] = 'Image entière';
$language['appearance_masthead_fit_help'] = 'La bande remplit la fenêtre d\'un bord à l\'autre et recadre l\'image quand elle deviendrait trop haute ou trop basse. L\'image entière n\'est jamais coupée ni agrandie : sur un grand écran, la bande prolonge la couleur de ses bords.';
$language['appearance_masthead_focus'] = 'Partie à garder';
$language['appearance_masthead_focus_center'] = 'Le centre';
$language['appearance_masthead_focus_left'] = 'La gauche';
$language['appearance_masthead_focus_right'] = 'La droite';
$language['appearance_masthead_focus_top'] = 'Le haut';
$language['appearance_masthead_focus_bottom'] = 'Le bas';
$language['appearance_masthead_focus_help'] = 'Sert à la bande sur toute la largeur : c\'est la partie de l\'image qui reste visible quand elle est recadrée.';
$language['appearance_masthead_place'] = 'Emplacement';
$language['appearance_masthead_place_top'] = 'Tout en haut, au-dessus du menu';
$language['appearance_masthead_place_under'] = 'Sous le menu';
$language['appearance_masthead_scope'] = 'Pages';
$language['appearance_masthead_scope_all'] = 'Toutes les pages';
$language['appearance_masthead_scope_home'] = 'L\'accueil seulement';
$language['appearance_section_css'] = 'Styles personnalisés';
$language['appearance_css'] = 'CSS';
$language['appearance_css_help'] = 'Pour aller plus loin, en CSS. Les couleurs du thème sont disponibles en variables, par exemple var(--accent).';
$language['appearance_reset'] = 'Revenir à l\'apparence du thème (efface tous ces réglages)';
$language['appearance_reset_confirm'] = 'Revenir à l\'apparence du thème ? Votre logo, l\'icône du site, les illustrations et la bannière seront supprimés du serveur, ainsi que le nom affiché et votre CSS. Cette suppression est définitive.';
$language['appearance_themes_title'] = 'Thèmes.';
$language['appearance_themes_help'] = 'Un thème enfant ne contient que ce qu\'il change : un fichier theme.json qui nomme son thème parent, css/theme.css et les gabarits modifiés. Tout le reste vient du thème parent, il survit donc aux mises à jour.';
$language['appearance_error_upload'] = 'L\'image n\'a pas pu être enregistrée.';
$language['appearance_error_size'] = 'Image trop lourde : 3 Mo au plus.';
$language['appearance_error_format'] = 'Format non accepté : PNG, JPEG, WebP ou GIF.';

// Mises à jour
$language['dbUpdate_title'] = 'Mise à jour de la base';
$language['dbUpdate_intro'] = 'Après avoir envoyé les fichiers d\'une nouvelle version de Super Arfooo, cliquez ici pour mettre la base de données à niveau. Une sauvegarde complète est faite juste avant.';
$language['dbUpdate_applied'] = 'Mises à jour déjà appliquées';
$language['dbUpdate_pending'] = 'Mises à jour à appliquer';
$language['dbUpdate_button'] = 'Mettre à jour la base maintenant';
$language['dbUpdate_backup_help'] = 'La sauvegarde est enregistrée dans le dossier save/ de l\'annuaire. Elle se restaure depuis Système > Restaurer.';
$language['dbUpdate_uptodate'] = 'La base est à jour.';
$language['dbUpdate_done'] = 'Mise à jour terminée.';
$language['dbUpdate_error'] = 'La mise à jour s\'est arrêtée :';
$language['dbUpdate_backup'] = 'Sauvegarde faite avant la mise à jour';
$language['dbUpdate_bad_token'] = 'Formulaire expiré : rechargez la page et recommencez.';
$language['dbUpdate_backup_failed'] = 'La sauvegarde de la base a échoué (dossier save/ protégé en écriture, ou disque plein). La base n\'a pas été modifiée.';
$language['dbUpdate_without_backup'] = 'J\'ai fait ma propre sauvegarde : mettre la base à jour sans la sauvegarde automatique.';
$language['selfUpdate_step_removed'] = 'Fichiers disparus de cette version retirés';
$language['selfUpdate_step_dbpending'] = 'Les fichiers sont à jour, mais la base ne l\'est pas : terminez dans Système > Mise à jour de la base, qui reprend où elle s\'est arrêtée';
$language['dbUpdate_banner'] = 'La base de données doit être mise à jour';
$language['dbUpdate_banner_link'] = 'Mettre à jour maintenant';
$language['update_banner'] = 'Nouvelle version de Super Arfooo disponible :';
$language['update_banner_link'] = 'Voir les nouveautés et télécharger';
$language['update_banner_button'] = 'Mettre à jour maintenant';
$language['update_badge'] = 'Nouvelle version disponible';
$language['selfUpdate_progress'] = 'Mise à jour en cours. Ne fermez pas cette page : cela prend en général une à deux minutes.';

$language['update_check_label'] = 'Vérifier chaque jour si une nouvelle version de Super Arfooo est disponible';
$language['update_check_help'] = 'L\'annuaire lit le fichier de version publié sur super-webmaster.com (au plus une fois par jour). Avec une clé de licence, il envoie en même temps sa clé, son adresse et sa version. Les annonces ne s\'affichent que dans l\'administration.';

// Protection anti-spam : Cloudflare Turnstile invisible, champ piège, délai, e-mails jetables
$language['antispam_title'] = 'Protection anti-spam';
// Connexion avec Google et Facebook (1.5.0)
$language['social_title'] = 'Connexion avec Google et Facebook';
$language['social_intro'] = 'Vos webmasters créent leur compte et se connectent en un clic avec leur compte Google ou Facebook, sans mot de passe à retenir. L\'annuaire reçoit seulement leur nom et leur adresse e-mail, déjà confirmée par Google ou Facebook. Chaque bouton apparaît sur la page de connexion dès que son application est réglée ici. Les deux applications sont gratuites.';
$language['social_saved'] = 'Réglages enregistrés.';
$language['social_token'] = 'La page a expiré : rien n\'a été enregistré. Recommencez.';
$language['social_registration_off'] = 'L\'inscription des webmasters est fermée (Réglages généraux) : les boutons ne s\'afficheront pas tant qu\'elle reste fermée.';
$language['social_state_on'] = 'Actif';
$language['social_state_off'] = 'Pas encore réglé';
$language['social_copy_title'] = 'À recopier chez Google et Facebook';
$language['social_home'] = 'Page d\'accueil';
$language['social_domain'] = 'Domaine';
$language['social_privacy'] = 'Règles de confidentialité et conditions d\'utilisation';
$language['social_deletion'] = 'Instructions de suppression des données';
$language['social_icon'] = 'Icône';
$language['social_icon_help'] = 'Une image carrée du logo de l\'annuaire : 1024 × 1024 pixels pour Facebook, 120 × 120 pixels pour Google.';
$language['social_google_title'] = 'Google';
$language['social_google_step1'] = 'Ouvrez <a href="https://console.cloud.google.com/projectcreate" target="_blank" rel="noopener">console.cloud.google.com</a> avec un compte Google, et créez un projet au nom de l\'annuaire.';
$language['social_google_step2'] = 'Menu « Google Auth Platform », puis « Commencer » : nom de l\'application (le nom de l\'annuaire), adresse e-mail d\'assistance, audience « Externe », puis votre adresse e-mail de contact.';
$language['social_google_step3'] = '« Branding » (marque) : page d\'accueil, règles de confidentialité, conditions d\'utilisation et domaine autorisé, recopiés depuis le cadre ci-dessus. Sans validation de la marque, Google n\'affiche pas le nom de l\'annuaire aux visiteurs. Pour l\'obtenir, ajoutez le logo (carré, 120 × 120 pixels) et faites vérifier votre domaine dans la Search Console : la vérification prend de quelques minutes à trois jours ouvrés.';
$language['social_google_step4'] = '« Audience » : cliquez sur « Publier l\'application ». Tant qu\'elle reste en test, seuls les comptes ajoutés à la main peuvent se connecter.';
$language['social_google_step5'] = '« Clients », puis « Créer un client » : type « Application Web », et cette adresse dans « URI de redirection autorisés » :';
$language['social_google_step6'] = 'Recopiez ci-dessous l\'ID client et le code secret du client, puis enregistrez.';
$language['social_google_id'] = 'ID client';
$language['social_google_secret'] = 'Code secret du client';
$language['social_facebook_title'] = 'Facebook';
$language['social_facebook_step1'] = 'Ouvrez <a href="https://developers.facebook.com/apps/" target="_blank" rel="noopener">developers.facebook.com/apps</a> avec votre compte Facebook (inscrivez-vous comme développeur si Facebook le demande), puis « Créer une application ».';
$language['social_facebook_step2'] = 'Nom de l\'application : le nom de l\'annuaire. Cas d\'usage : « Authentifier et demander des données aux utilisateurs avec Facebook Login ». Pas de portefeuille business nécessaire.';
$language['social_facebook_step3'] = '« Cas d\'usage », « Personnaliser » : ajoutez l\'autorisation « email » (« public_profile » est déjà là), puis, dans les paramètres de Facebook Login, cette adresse dans « URI de redirection OAuth valides » :';
$language['social_facebook_step4'] = '« Paramètres de l\'application », « Général » : domaine, URL des règles de confidentialité, URL des conditions de service, URL des instructions de suppression des données, icône et catégorie, recopiés depuis le cadre ci-dessus. Enregistrez.';
$language['social_facebook_step5'] = 'Dans « Cas d\'usage », vérifiez que « email » et « public_profile » sont en « Accès avancé » (sinon, seuls les administrateurs de l\'application peuvent se connecter), puis publiez l\'application (bouton « Publier », mode « En ligne »).';
$language['social_facebook_step6'] = 'Recopiez ci-dessous l\'ID de l\'application et sa clé secrète (« Paramètres de l\'application », « Général »), puis enregistrez.';
$language['social_facebook_id'] = 'ID de l\'application';
$language['social_facebook_secret'] = 'Clé secrète';
$language['social_secret_saved'] = 'enregistrée, laissez vide pour la garder';
$language['social_secret_clear'] = 'Effacer la clé enregistrée (le bouton disparaît)';
$language['social_try'] = 'Essayer';
$language['social_try_help'] = 'Ouvre la connexion dans un nouvel onglet, comme un visiteur : déconnectez-vous d\'abord de l\'administration, ou utilisez une fenêtre privée.';
$language['social_save'] = 'Enregistrer';
$language['geoCountries_title'] = 'Pays couverts';
$language['geoCountries_intro'] = 'L\'annuaire est livré avec 40 pays. Choisissez ceux que le vôtre couvre : un pays non coché disparaît de la page par localité, du formulaire d\'inscription et du plan du site. Ses fiches restent dans l\'annuaire, dans leurs catégories.';
$language['geoCountries_count'] = 'pays couverts en ce moment.';
$language['geoCountries_presets'] = 'Choix prêts à l\'emploi';
$language['geoCountries_preset_france'] = 'La France seulement';
$language['geoCountries_preset_francophone'] = 'Les pays francophones';
$language['geoCountries_preset_anglophone'] = 'Les pays anglophones';
$language['geoCountries_preset_all'] = 'Les 40 pays';
$language['geoCountries_preset_europe_fr'] = 'France, Belgique, Suisse, Luxembourg, Monaco';
$language['geoCountries_presets_help'] = 'Un clic applique le choix tout de suite et remplace les cases cochées ci-dessous. Francophones : France, Belgique, Suisse, Luxembourg, Monaco, Canada, Maroc, Algérie, Tunisie, Sénégal, Côte d\'Ivoire, Cameroun, Madagascar. Anglophones : États-Unis, Royaume-Uni, Irlande, Canada, Australie, Nouvelle-Zélande, Afrique du Sud, Inde.';
$language['geoCountries_pick'] = 'Pays par pays';
$language['geoCountries_europe'] = 'Europe';
$language['geoCountries_america'] = 'Amériques';
$language['geoCountries_africa'] = 'Afrique';
$language['geoCountries_asia'] = 'Asie';
$language['geoCountries_oceania'] = 'Océanie';
$language['geoCountries_sites'] = 'fiches';
$language['geoCountries_enabled'] = 'Navigation par localité ouverte (page « par localité », lieu dans le formulaire d\'inscription)';
$language['geoCountries_restrict'] = 'N\'accepter que les sites des pays cochés';
$language['geoCountries_restrict_help'] = 'Le pays du site devient obligatoire dans le formulaire d\'inscription, avec seulement les pays cochés. Une extension de domaine, un indicatif téléphonique ou un nom de pays qui ne correspond pas devient une alerte pour le modérateur, et la fiche n\'est pas validée automatiquement. L\'adresse IP ne compte pas : les Français de l\'étranger peuvent s\'inscrire. Demande que la navigation par localité soit ouverte.';
$language['geoCountries_saved'] = 'Pays enregistrés.';
$language['geoCountries_see'] = 'Voir la page par localité';
$language['geoCountries_none'] = 'Cochez au moins un pays. Pour ne plus montrer aucun lieu, décochez plutôt « Navigation par localité ouverte ».';
$language['antispam_saved'] = 'Réglages enregistrés.';
$language['antispam_check_ok'] = 'Réglages enregistrés. Cloudflare accepte votre clé secrète : Turnstile protège maintenant vos formulaires. Regardez aussi l\'essai de la clé publique plus bas.';
$language['antispam_check_bad_secret'] = 'Cloudflare refuse cette clé secrète. Recopiez la clé secrète depuis la page Turnstile de Cloudflare (les « ... » de votre widget, puis « Modifier le widget »), puis enregistrez de nouveau. En attendant, Turnstile ne contrôle rien : seuls le champ piège et le délai protègent vos formulaires.';
$language['antispam_check_unreachable'] = 'Réglages enregistrés, mais Cloudflare n\'a pas répondu : la clé secrète n\'a pas pu être vérifiée. Enregistrez de nouveau dans quelques minutes. Si le problème dure, votre hébergeur bloque peut-être les connexions vers l\'extérieur : demandez-lui d\'autoriser challenges.cloudflare.com.';
$language['antispam_check_missing'] = 'Turnstile est coché, mais une clé manque : il reste inactif. Collez la clé de site et la clé secrète, puis enregistrez.';
$language['antispam_intro'] = 'Votre annuaire protège sept formulaires contre les robots : l\'inscription des webmasters, la proposition d\'un site sans compte, la page de contact, le contact d\'un webmaster, le signalement d\'un problème, le mot de passe oublié et l\'abonnement à la newsletter. Vos visiteurs n\'ont aucun code à recopier, aucune image à déchiffrer.';
$language['antispam_state_title'] = 'Ce qui protège vos formulaires aujourd\'hui';
$language['antispam_state_trap'] = 'Champ piège et délai minimal : actifs.';
$language['antispam_state_trap_desc'] = 'Toujours en service, rien à régler. Un robot qui remplit le champ caché, ou qui envoie le formulaire moins de 3 secondes après l\'avoir ouvert, est refusé.';
$language['antispam_state_turnstile_on'] = 'Cloudflare Turnstile : actif.';
$language['antispam_state_turnstile_on_desc'] = 'Chaque envoi est vérifié par Cloudflare, sans rien montrer au visiteur.';
$language['antispam_state_turnstile_off'] = 'Cloudflare Turnstile : pas encore activé.';
$language['antispam_state_turnstile_off_desc'] = 'Il arrête les robots que le champ piège ne voit pas. Suivez les 4 étapes ci-dessous : comptez dix minutes.';
$language['antispam_state_disposable_on'] = 'Adresses e-mail jetables : refusées.';
$language['antispam_state_disposable_on_desc'] = 'domaines bloqués.';
$language['antispam_state_disposable_off'] = 'Adresses e-mail jetables : acceptées (le refus est coupé plus bas).';
$language['antispam_turnstile_title'] = 'Cloudflare Turnstile (gratuit, recommandé)';
$language['antispam_turnstile_intro'] = 'Turnstile vérifie en arrière-plan que le visiteur est un humain. En mode invisible, il ne voit ni case à cocher ni image. Le service est gratuit, et votre nom de domaine reste où il est : vous n\'avez rien à changer chez votre hébergeur.';
$language['antispam_step1'] = '<strong>Créez un compte Cloudflare gratuit</strong> sur <a href="https://dash.cloudflare.com/sign-up" target="_blank" rel="noopener">dash.cloudflare.com/sign-up</a>. Une adresse e-mail et un mot de passe suffisent. Si Cloudflare vous propose d\'ajouter un domaine, passez cette étape.';
$language['antispam_step2'] = '<strong>Ouvrez la page Turnstile</strong> : <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank" rel="noopener">lien direct</a>, ou « Turnstile » dans le menu de gauche du tableau de bord. Cliquez sur <strong>Ajouter le widget manuellement</strong> (<em>Add widget</em> si Cloudflare s\'affiche en anglais).';
$language['antispam_step3'] = '<strong>Remplissez le formulaire de Cloudflare</strong> :';
$language['antispam_step3_name'] = '<em>Nom du widget</em> (<em>Widget name</em>) : le nom de votre annuaire, pour le retrouver ;';
$language['antispam_step3_host'] = '<em>Noms d\'hôte</em> (<em>Hostname Management</em>) : ajoutez le nom de domaine de votre annuaire, sans https:// :';
$language['antispam_step3_mode'] = '<em>Mode Widget</em> (<em>Widget Mode</em>) : choisissez <strong>Invisible</strong> ;';
$language['antispam_step3_rest'] = 'laissez le reste tel quel (pré-autorisation coupée), puis cliquez sur <strong>Créer</strong> (<em>Create</em>).';
$language['antispam_step4'] = '<strong>Copiez les deux clés</strong> que Cloudflare affiche : la <em>Clé de site</em> (<em>Site Key</em>) dans le premier champ ci-dessous, la <em>Clé secrète</em> (<em>Secret Key</em>) dans le second. Cochez « Activer Turnstile » et cliquez sur « Enregistrer ». L\'annuaire vérifie aussitôt la clé secrète auprès de Cloudflare, et un essai de la clé publique apparaît sous les champs.';
$language['antispam_enable'] = 'Turnstile';
$language['antispam_enable_label'] = 'Activer Turnstile sur les sept formulaires';
$language['antispam_site_key'] = 'Clé de site (Site Key, publique)';
$language['antispam_secret_key'] = 'Clé secrète (Secret Key)';
$language['antispam_secret_saved'] = 'Enregistrée (laissez vide pour la garder)';
$language['antispam_secret_clear'] = 'Effacer la clé enregistrée';
$language['antispam_secret_help'] = 'Elle n\'est jamais réaffichée. Ne la donnez à personne.';
$language['antispam_live_test'] = 'Essai de la clé publique';
$language['antispam_live_test_running'] = 'Essai en cours';
$language['antispam_live_test_ok'] = 'La clé publique fonctionne sur cette adresse.';
$language['antispam_live_test_ko'] = 'Cloudflare refuse la clé publique sur cette adresse. Vérifiez la clé de site, et que le nom de domaine de l\'annuaire est déclaré dans le widget (Hostname Management). Tant que ce n\'est pas corrigé, vos visiteurs ne peuvent plus envoyer de formulaire : décochez Turnstile en attendant.';
$language['antispam_privacy_note'] = 'Cloudflare demande aux sites qui utilisent le mode invisible de citer son avenant de confidentialité. Quand Turnstile est actif, un paragraphe le cite tout seul en bas de la page Conditions d\'utilisation de votre annuaire.';
$language['antispam_test_keys'] = 'Sur une copie d\'essai (localhost), prenez les clés de test de Cloudflare : Site Key 1x00000000000000000000BB et Secret Key 1x0000000000000000000000000000000AA. Elles laissent tout passer : ne les gardez jamais sur l\'annuaire en ligne.';
$language['antispam_disposable_title'] = 'Adresses e-mail jetables';
$language['antispam_disposable_intro'] = 'Une adresse jetable (yopmail.com, mailinator.com...) se crée en un clic et s\'efface quelques minutes plus tard. Les spammeurs s\'en servent pour s\'inscrire sans laisser de trace. L\'annuaire les refuse à l\'inscription des webmasters, à la proposition d\'un site et dans les formulaires de contact. La liste vient du projet public disposable-email-domains et se met à jour avec Super Arfooo.';
$language['antispam_disposable_enable'] = 'Adresses jetables';
$language['antispam_disposable_enable_label'] = 'Refuser les adresses e-mail jetables';
$language['antispam_domains'] = 'domaines';
$language['antispam_exceptions'] = 'Domaines à accepter quand même';
$language['antispam_exceptions_help'] = 'Un par ligne, par exemple monfournisseur.fr. Utile si un webmaster de bonne foi est refusé.';
$language['antispam_more_domains'] = 'Pour refuser un autre domaine, ajoutez *@domaine.fr dans';
$language['antispam_save'] = 'Enregistrer';

// Traductions (1.7.0) : page Traductions, formulaire de catégorie, langue des guides
$language['menuMenuHeader_translations'] = 'Traductions';
$language['menuLeftTranslations_title'] = 'Traductions';
$language['menuLeftTranslations_texts'] = 'Textes et contenus';
$language['menuLeftTranslations_languages'] = 'Langues actives (Réglages)';
$language['translation_title'] = 'Traductions';
$language['translation_intro'] = 'Choisissez une langue et une partie, puis modifiez les traductions directement dans la liste. Seules les lignes changées sont enregistrées. Une traduction vidée reprend le texte livré avec le script, ou à défaut le texte anglais.';
$language['translation_language'] = 'Langue';
$language['translation_part'] = 'Partie';
$language['translation_search'] = 'Rechercher';
$language['translation_only_missing'] = 'Seulement les textes à traduire';
$language['translation_show'] = 'Afficher';
$language['translation_overall'] = 'Traduit au total';
$language['translation_part_site'] = 'Site public';
$language['translation_part_admin'] = 'Administration';
$language['translation_part_moderation'] = 'Modération';
$language['translation_part_category'] = 'Catégories';
$language['translation_part_custommessage'] = 'Pages et e-mails';
$language['translation_part_setting'] = 'Réglages';
$language['translation_part_partner'] = 'Partenaires';
$language['translation_col_key'] = 'Clé ou contenu';
$language['translation_col_reference'] = 'Référence';
$language['translation_col_translation'] = 'Traduction';
$language['translation_col_status'] = 'État';
$language['translation_status_db'] = 'Traduit ici';
$language['translation_status_file'] = 'Fichier de langue';
$language['translation_status_missing'] = 'À traduire';
$language['translation_rows'] = 'lignes';
$language['translation_page'] = 'Page';
$language['translation_save'] = 'Enregistrer les traductions de cette page';
$language['translation_empty'] = 'Aucune ligne ne correspond.';
$language['translation_default_content'] = 'Les contenus de la langue par défaut se modifient dans leurs propres pages : catégories, réglages, e-mails, partenaires. Choisissez une autre langue pour les traduire.';
$language['translation_not_active'] = 'Cette langue n\'est pas encore active sur le site public. Pour l\'activer, cochez-la dans Réglages, rubrique Langues de l\'annuaire, puis enregistrez.';
$language['translation_fallback_note'] = 'Cette langue n\'a pas de fichier de textes livré avec le script : tant qu\'un texte n\'est pas traduit ici, le site l\'affiche en anglais.';
$language['translation_urlname_note'] = 'Adresse libre traduite : lettres minuscules, chiffres et tirets. Si une autre catégorie la porte déjà dans cette langue, un chiffre est ajouté à la fin.';
$language['translation_lang_default'] = 'langue par défaut';
$language['translation_lang_active'] = 'active';
$language['translation_lang_inactive'] = 'inactive';
$language['translation_add_title'] = 'Ajouter une langue';
$language['translation_add_intro'] = 'Choisissez la langue (code de la norme ISO 639-1) et le nom à afficher dans le sélecteur de langue. Elle ne s\'affiche pas encore sur le site : traduisez d\'abord ses textes ici, puis activez-la dans Réglages, rubrique Langues de l\'annuaire. Une langue déjà ajoutée garde ses traductions : la choisir de nouveau change seulement son nom.';
$language['translation_add_code'] = 'Langue';
$language['translation_add_name'] = 'Nom affiché (facultatif)';
$language['translation_add_name_help'] = 'Le nom de la langue dans cette langue, par exemple Italiano. Laissé vide, le nom proposé dans la liste est repris.';
$language['translation_add_button'] = 'Ajouter la langue';
$language['translation_export_title'] = 'Exporter un pack de langue';
$language['translation_export_intro'] = 'Un fichier JSON avec toutes les traductions de la langue choisie : textes de l\'interface et contenus de l\'annuaire. Il se réimporte ici ou sur un autre annuaire Super Arfooo. Les catégories y sont repérées par leur numéro et par leur adresse libre.';
$language['translation_export_button'] = 'Télécharger le pack';
$language['translation_import_title'] = 'Importer un pack de langue';
$language['translation_import_intro'] = 'Envoyez un fichier exporté par cette page. Rien n\'est écrit avant votre confirmation : vous voyez d\'abord ce que le pack contient, partie par partie.';
$language['translation_import_file'] = 'Fichier du pack (.json)';
$language['translation_import_button'] = 'Lire le pack';
$language['translation_preview_title'] = 'Pack prêt à importer';
$language['translation_preview_lang'] = 'langue';
$language['translation_preview_col_part'] = 'Partie';
$language['translation_preview_col_entries'] = 'Dans le pack';
$language['translation_preview_col_new'] = 'Nouvelles';
$language['translation_preview_col_same'] = 'Déjà identiques';
$language['translation_preview_col_conflicts'] = 'Différentes de l\'existant';
$language['translation_preview_col_unknown'] = 'Sans correspondance';
$language['translation_preview_note'] = 'Sans la case ci-dessous, seules les traductions manquantes sont ajoutées. Sans correspondance : catégorie, page ou partenaire absent de cet annuaire, ou contenu de la langue par défaut.';
$language['translation_preview_overwrite'] = 'Remplacer aussi les traductions déjà faites qui diffèrent du pack';
$language['translation_preview_apply'] = 'Importer';
$language['translation_preview_cancel'] = 'Abandonner';
$language['translation_notice_saved'] = 'Traductions enregistrées :';
$language['translation_notice_pack_imported'] = 'Pack importé. Traductions écrites :';
$language['translation_notice_token'] = 'Formulaire expiré. Rechargez la page, puis recommencez.';
$language['translation_notice_bad_code'] = 'Ce code de langue n\'existe pas dans la norme ISO 639-1.';
$language['translation_notice_shipped'] = 'Cette langue est déjà livrée avec le script : elle se coche directement dans Réglages.';
$language['translation_notice_language_added'] = 'Langue ajoutée. Traduisez ses textes ci-dessous, puis activez-la dans Réglages quand elle est prête.';
$language['translation_notice_language_renamed'] = 'Nom de la langue enregistré.';
$language['translation_notice_pack_ready'] = 'Pack lu sans erreur. Vérifiez l\'aperçu en bas de page, puis confirmez l\'import.';
$language['translation_notice_pack_cancelled'] = 'Import abandonné : rien n\'a été écrit.';
$language['translation_notice_pack_expired'] = 'Le pack envoyé n\'est plus disponible. Envoyez-le de nouveau.';
$language['translation_notice_pack_error_upload'] = 'Aucun fichier reçu. Choisissez le fichier du pack, puis recommencez.';
$language['translation_notice_pack_error_size'] = 'Fichier trop lourd : 20 Mo au plus.';
$language['translation_notice_pack_error_json'] = 'Ce fichier n\'est pas un JSON lisible.';
$language['translation_notice_pack_error_format'] = 'Ce fichier n\'est pas un pack de langue Super Arfooo.';
$language['translation_notice_pack_error_version'] = 'Version de pack inconnue : ce fichier vient sans doute d\'une version plus récente du script.';
$language['translation_notice_pack_error_code'] = 'Le code de langue du pack n\'est pas valable.';
$language['translation_notice_pack_error_structure'] = 'Le contenu du pack est mal formé : une partie, un champ ou un texte n\'est pas valable. Rien n\'a été écrit.';
$language['translation_notice_pack_error_empty'] = 'Ce pack ne contient aucune traduction.';
$language['translation_field_name'] = 'nom';
$language['translation_field_urlName'] = 'adresse libre';
$language['translation_field_title'] = 'titre';
$language['translation_field_description'] = 'texte';
$language['translation_field_metaDescription'] = 'description pour les moteurs';
$language['translation_field_headerDescription'] = 'titre H1';
$language['translation_field_navigationName'] = 'nom court de navigation';
$language['translation_field_userText'] = 'note pour l\'administrateur';
$language['translation_field_value'] = 'valeur';
$language['translation_setting_siteTitle'] = 'Titre de l\'annuaire';
$language['translation_setting_siteDescription'] = 'Description de l\'annuaire';
$language['translation_setting_directoryProfiles'] = 'Profils officiels de l\'annuaire';
$language['translation_setting_defaultShareImage'] = 'Image de partage (adresse)';
$language['categoryEdit_translations'] = 'Traductions';
$language['categoryEdit_translations_help'] = 'Un champ vide reprend le texte de la langue par défaut (pour le nom : le nom anglais s\'il existe). L\'adresse libre traduite sert sous le préfixe de la langue ; la même chose se fait pour toutes les catégories dans Traductions.';
$language['categoryEdit_url_name'] = 'Adresse libre';
$language['categoryEdit_url_name_help'] = 'Partie de l\'adresse de la page de la catégorie. Vide à la création : tirée du nom. La changer casse les liens déjà posés vers l\'ancienne adresse.';
$language['guide_language'] = 'Langue de la page';
$language['guide_language_help'] = 'La page n\'existe qu\'à l\'adresse de sa langue (sous son préfixe, /en/ pour l\'anglais) et dans la liste de cette langue.';
$language['guide_translation_of'] = 'Traduction de';
$language['guide_translation_of_none'] = 'Aucune : page d\'origine';
$language['guide_translation_of_help'] = 'Choisissez la page dont celle-ci est la traduction : les deux pages se citent l\'une l\'autre pour les moteurs de recherche (hreflang).';
$language['guide_error_translation'] = 'La page d\'origine choisie n\'existe pas ou n\'est pas de la même sorte.';
$language['guide_error_translation_language'] = 'Une traduction doit être dans une autre langue que sa page d\'origine.';

$language['paymentLog_h2'] = 'Erreurs de paiement';
$language['paymentLog_intro'] = 'Les paiements qui ont échoué à cause d\'un problème technique ces 90 derniers jours, avec la cause et ce qu\'il faut faire. Un client qui renonce ou dont la banque refuse la carte n\'apparaît pas ici.';
$language['paymentLog_none'] = 'Aucune erreur notée.';
$language['paymentLog_th_when'] = 'Dernière fois';
$language['paymentLog_th_method'] = 'Moyen de paiement';
$language['paymentLog_th_problem'] = 'Problème';
$language['paymentLog_th_advice'] = 'Que faire';
$language['paymentLog_times'] = 'fois';
$language['paymentLog_step_start'] = 'Départ vers la page de paiement';
$language['paymentLog_step_button'] = 'Bouton PayPal';
$language['paymentLog_step_return'] = 'Retour du client';
$language['paymentLog_step_webhook'] = 'Notification de Stripe';
$language['paymentLog_step_refund'] = 'Remboursement';
$language['paymentLog_cause_unreachable'] = 'Le service de paiement ne répond pas';
$language['paymentLog_advice_unreachable'] = 'Souvent passager. Si l\'erreur revient, demandez à votre hébergeur si le serveur peut joindre api.stripe.com et api-m.paypal.com.';
$language['paymentLog_cause_service'] = 'Panne ou surcharge chez le service de paiement';
$language['paymentLog_advice_service'] = 'Rien à changer dans l\'annuaire. Regardez status.stripe.com ou paypal-status.com, puis refaites un essai.';
$language['paymentLog_cause_credentials'] = 'Clé ou identifiants refusés';
$language['paymentLog_advice_credentials'] = 'Copiez de nouveau la clé secrète depuis votre compte Stripe ou PayPal, et vérifiez que le mode test est réglé comme la clé.';
$language['paymentLog_cause_permission'] = 'La clé n\'a pas tous les droits nécessaires';
$language['paymentLog_advice_permission'] = 'Dans Stripe, donnez à la clé restreinte l\'écriture sur Checkout Sessions et sur Refunds, ou créez une clé qui les a.';
$language['paymentLog_cause_request'] = 'Demande de paiement refusée';
$language['paymentLog_advice_request'] = 'Lisez le message technique : devise, montant ou option non acceptés par le compte. Corrigez le réglage du moyen de paiement, puis refaites un essai.';
$language['paymentLog_cause_paypal'] = 'Bouton PayPal refusé par Stripe';
$language['paymentLog_advice_paypal'] = 'Le client a eu la page de Stripe habituelle à la place. Activez PayPal dans Stripe (Paramètres > Moyens de paiement) ou désactivez le bouton PayPal dans l\'annuaire.';
$language['paymentLog_cause_unconfirmed'] = 'Client revenu sans paiement confirmé';
$language['paymentLog_advice_unconfirmed'] = 'Cherchez ce paiement dans Stripe ou PayPal. S\'il est encaissé, la commande est à valider à la main ; sinon, rien à faire.';
$language['paymentLog_cause_mismatch'] = 'Montant ou devise différents de la commande';
$language['paymentLog_advice_mismatch'] = 'L\'argent est encaissé mais la commande reste non payée. Comparez les deux montants dans Stripe, puis validez la commande ou remboursez le client.';
$language['paymentLog_cause_signature'] = 'Notification de Stripe refusée : signature fausse';
$language['paymentLog_advice_signature'] = 'Copiez de nouveau le secret de signature depuis Stripe (Développeurs > Webhooks) dans le réglage de Stripe. Sans lui, un client qui ferme la page après avoir payé n\'a pas sa commande.';
$language['paymentLog_cause_refund'] = 'Remboursement non accepté';
$language['paymentLog_advice_refund'] = 'Faites le remboursement depuis votre compte Stripe ou PayPal, puis prévenez le client.';
$language['paymentLog_key_h2'] = 'Suivi par un autre outil';
$language['paymentLog_key_intro'] = 'Un outil de suivi peut lire ces erreurs en JSON, avec une clé envoyée dans l\'en-tête X-Arfooo-Key. La clé ne donne accès à rien d\'autre. Adresse à lire :';
$language['paymentLog_key_new'] = 'Copiez cette clé maintenant, elle ne sera plus affichée :';
$language['paymentLog_key_on'] = 'La lecture est ouverte avec une clé.';
$language['paymentLog_key_off'] = 'La lecture est fermée : aucune clé.';
$language['paymentLog_key_create'] = 'Créer une clé';
$language['paymentLog_key_replace'] = 'Remplacer la clé';
$language['paymentLog_key_remove'] = 'Supprimer la clé';

if ($languageName == 'English')
{
    foreach ($language as $key => $val)
    {
        if ($val == '')
            $language[$key] = $key;
    }
}

?>