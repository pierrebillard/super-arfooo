<?php
/**
 * Super Arfooo - textes des pages publiques, en anglais (Super Webmaster, licence Creative Commons BY 4.0).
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
$languageName = 'English';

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
$language['punct_colon'] = ': ';
$language['show_arbo_directory'] = 'Directory';
$language['page'] = 'page';


//// --> template/templateName/category/

// showAll.tpl
$language['categoryShowAll_html_title'] = 'All directory categories';
$language['categoryShowAll_meta_description'] = 'The full list of categories and subcategories in the directory, with the number of sites in each.';
$language['categoryShowAll_categories'] = 'Categories';
$language['categoryShowAll_h1'] = 'All categories';


//// --> template/templateName/comment/
// popup.tpl
$language['commentPopup_rating'] = 'Rating';
$language['commentPopup_button_send'] = 'Send my review';
$language['commentPopup_button_cancel'] = 'Cancel';


//// --> template/templateName/contact/
// contactPopup.tpl
$language['contactPopup_send_message'] = 'Write to this site\'s webmaster';
$language['contactPopup_mandatory_fields'] = 'Required fields';
$language['contactPopup_your_email'] = 'Your email address';
$language['contactPopup_object'] = 'Subject';
$language['contactPopup_message'] = 'Message';
$language['contactPopup_button_send'] = 'Send';
$language['contactPopup_button_cancel'] = 'Cancel';

// index.tpl
$language['contactIndex_html_title'] = 'Contact the directory';
$language['contactIndex_meta_description'] = 'A question about the directory or a listing? Write to us using this form.';
$language['contactIndex_contact'] = 'Contact';
$language['contactIndex_form'] = 'Write to us';
$language['contactIndex_email'] = 'Your email address';
$language['contactIndex_subject'] = 'Subject';
$language['contactIndex_message'] = 'Message';
$language['contactIndex_button_send'] = 'Send';

// problemPopup.tpl
$language['problemPopup_title'] = 'Report a problem with this listing';
$language['problemPopup_mandatory_fields'] = 'Required fields';
$language['problemPopup_problem_type'] = 'Type of problem';
$language['problemPopup_select_choice'] = 'Choose from the list';
$language['problemPopup_spam'] = 'Spam';
$language['problemPopup_bad_category'] = 'Listed in the wrong category';
$language['problemPopup_others'] = 'Something else';
$language['problemPopup_message'] = 'Message';
$language['problemPopup_description_why'] = 'Tell us what is wrong. Only our moderators will read your message.';
$language['problemPopup_button_send'] = 'Send';
$language['problemPopup_button_cancel'] = 'Cancel';


//// --> template/templateName/extraField/
// itemForm.tpl
$language['extraFieldItemForm_select_option'] = 'Choose an option';
$language['extraFieldItemForm_url'] = 'URL';
$language['extraFieldItemForm_anchor'] = 'Link text';
$language['extraFieldItemForm_file'] = 'File';
$language['extraFieldItemForm_file_title'] = 'File title';
$language['extraFieldItemForm_see_file'] = 'View file';
$language['extraFieldItemForm_delete_file'] = 'Delete file';

// search.tpl
$language['extraFieldSearch_all_categories'] = 'All categories';
$language['extraFieldSearch_select_option'] = 'Choose an option';
$language['extraFieldSearch_from'] = 'From';
$language['extraFieldSearch_to'] = 'to';


//// --> template/templateName/front/
// 404.tpl
$language['front404_html_title'] = 'Page not found';
$language['front404_meta_description'] = 'This page does not exist, or no longer does.';
$language['front404_h1'] = 'This page does not exist, or no longer does';
$language['front404_description'] = 'The link may be old, or the listing was removed from the directory. Search for what you need, or start again from the home page.';
$language['front404_search_label'] = 'Search the directory';
$language['front404_search_placeholder'] = 'A site, a trade, a town...';
$language['front404_search_button'] = 'Search';
$language['front404_home'] = 'Back to the home page';
$language['front404_categories'] = 'See all categories';


//// --> template/templateName/includes/
// header.tpl
$language['includesHeader_language'] = 'en';
$language['includesHeader_languages'] = 'Choose a language';

// footer.tpl
$language['includesFooter_powered'] = 'Powered by';
$language['includesFooter_product_url'] = 'https://super-webmaster.com/super-arfooo.php';
$language['includesFooter_by'] = 'by Pierre Billard';
$language['includesFooter_free'] = 'free and open source, licensed under';
$language['includesFooter_license_url'] = 'https://creativecommons.org/licenses/by/4.0/';
$language['includesFooter_forum'] = 'Directory owners forum';
$language['includesFooter_forum_url'] = 'https://forum.super-webmaster.com/';
$language['includesFooter_product_name'] = 'Super Arfooo';
$language['includesFooter_product_title'] = 'Super Arfooo, a free directory script';
$language['includesFooter_modernized'] = ', a script under the Creative Commons BY 4.0 licence, by';
$language['includesFooter_legacy_url'] = 'https://super-webmaster.com/';
$language['includesFooter_legacy_name'] = 'Super Webmaster';
$language['includesFooter_legacy_title'] = 'Super Webmaster, who maintains Super Arfooo';
$language['includesFooter_date'] = (string) date('Y');
$language['includesFooter_newsletter'] = 'Newsletter';
$language['includesFooter_contact'] = 'Contact';
$language['includesFooter_generatedIn'] = 'Page generated in';
$language['includesFooter_queries'] = 'SQL queries';

// pageNavigation.tpl
$language['includesPageNavigation_page'] = 'page';
$language['includesPageNavigation_from'] = 'of';


//// --> template/templateName/info/
// useCondition.tpl
$language['infoUseCondition_html_title'] = 'Terms of use';
$language['infoUseCondition_meta_description'] = 'The rules for submitting a site to the directory and for using it.';
$language['infoUseCondition_arbo'] = 'Terms of use';
$language['infoUseCondition_h1'] = 'Terms of use';
$language['infoLegalNotice_html_title'] = 'Legal notice';
$language['infoLegalNotice_meta_description'] = 'Legal notice of the directory: who publishes it, who is responsible for it, where it is hosted and whom to write to with a question.';
$language['infoLegalNotice_arbo'] = 'Legal notice';
$language['infoLegalNotice_h1'] = 'Legal notice';
$language['infoAbout_html_title'] = 'About this directory';
$language['infoAbout_meta_description'] = 'Who publishes this directory, and how websites are chosen and reviewed before they appear.';
$language['infoAbout_arbo'] = 'About';
$language['infoAbout_h1'] = 'About this directory';
$language['partnerIndex_html_title'] = 'Partners';
$language['partnerIndex_meta_description'] = 'The partner websites and directories of this directory, with a direct link to each one and a few words about what you will find there.';
$language['partnerIndex_arbo'] = 'Partners';
$language['partnerIndex_h1'] = 'Partners';
$language['homePartners_title'] = 'Our partners';
$language['homePartners_all'] = 'All partners';
$language['partnerIndex_intro'] = 'The websites and directories we exchange links with.';
$language['guideSection_html_title'] = 'Practical guides';
$language['guideSection_meta_description'] = 'The directory guides: practical advice to choose a professional and prepare your plans.';
$language['guideSection_arbo'] = 'Guides';
$language['guideSection_h1'] = 'Practical guides';
$language['guideSection_intro'] = 'Advice written by the directory team, to choose a professional and prepare your plans.';
$language['guideSection_read'] = 'Read the guide';
$language['guideSection_others'] = 'More guides';
$language['guideSection_all'] = 'All guides';
$language['blogSection_html_title'] = 'Blog';
$language['blogSection_meta_description'] = 'The directory blog: news, advice and behind the scenes, written by the team.';
$language['blogSection_arbo'] = 'Blog';
$language['blogSection_h1'] = 'Blog';
$language['blogSection_intro'] = 'News from the directory and advice from the team.';
$language['blogSection_read'] = 'Read the post';
$language['blogSection_others'] = 'More posts';
$language['blogSection_all'] = 'The whole blog';
$language['articleSection_html_title'] = 'Guest articles';
$language['articleSection_meta_description'] = 'Guest articles of the directory, written by its partners.';
$language['articleSection_arbo'] = 'Articles';
$language['articleSection_h1'] = 'Guest articles';
$language['articleSection_intro'] = 'Articles written by partners of the directory. Each one carries the name of its author.';
$language['articleSection_read'] = 'Read the article';
$language['articleSection_others'] = 'More articles';
$language['articleSection_all'] = 'All articles';
$language['articleShow_partner'] = 'Guest article · in partnership with';
$language['guideShow_published'] = 'Published on';
$language['guideShow_updated'] = 'updated on';
$language['guideShow_by'] = 'by';
$language['guide_months'] = 'January,February,March,April,May,June,July,August,September,October,November,December';
$language['guide_date_pattern'] = '%2$s %1$d, %3$d';


//// --> template/templateName/javascript/
// config.tpl
$language['javascriptConfig_you_have_already_chosen_this_keyword_Select_another_one'] = 'This keyword is already selected. Pick another one.';
$language['javascriptConfig_loading'] = 'Loading...';
$language['javascriptConfig_the_comment_was_saved'] = 'Review saved';
$language['javascriptConfig_the_comment_was_deleted'] = 'Review deleted';
$language['javascriptConfig_the_IP_was_banned'] = 'IP address banned';
$language['javascriptConfig_the_tag_was_saved'] = 'Tag saved';
$language['javascriptConfig_delete'] = 'Delete';
$language['javascriptConfig_edit'] = 'Edit';
$language['javascriptConfig_file'] = 'File';
$language['javascriptConfig_of'] = 'of';
$language['javascriptConfig_available_photos_uploaded'] = 'photos';
$language['javascriptConfig_popup_loading_title'] = 'Loading';
$language['javascriptConfig_popup_loading_content'] = 'Loading...';
$language['javascript_config_email_format'] = 'This email address is not valid. Example: name@domain.com';
$language['javascript_config_email_was_used_earlier'] = 'An account already uses this address';
$language['javascript_config_please_enter_password'] = 'Enter your password';
$language['javascript_config_please_confirm_your_password'] = 'Enter your password a second time';
$language['javascript_config_passwords_are_not_equal'] = 'The two passwords do not match';
$language['javascript_config_please_enter_your_email'] = 'Enter your email address';
$language['javascript_config_validation_message'] = 'Notice';
$language['javascript_config_your_message_was_saved'] = 'Your message has been saved';
$language['javascript_config_your_message_was_sent'] = 'Your message has been sent';
$language['javascript_config_new_file_has_been_uploaded_sucessfully'] = 'Photo added';
$language['javascript_config_uploading'] = 'Uploading...';
$language['javascript_config_server_error'] = 'Server error. Please try again.';
$language['javascript_config_task_not_started'] = 'The task could not start: the directory cannot call itself. Check the directory address in Settings.';
$language['javascript_config_desc_min_words_before'] = 'The description must have at least';
$language['javascript_config_desc_min_words_after'] = 'words to meet SEO/E-E-A-T quality standards.';
$language['Description must have at least'] = 'The description must have at least';
$language['words to meet SEO/E-E-A-T quality standards.'] = 'words to meet SEO/E-E-A-T quality standards.';
$language['This site\' HTTP response code is not 200. The site is not accepted.'] = 'This site does not respond correctly, so we cannot accept it for now.';
$language['You haven\'t credit for this action'] = 'No payment is available for this offer. Go back to the previous step to pay for it.';


//// --> template/templateName/keyword/
// show.tpl
$language['keywordShow_html_title'] = 'Keywords starting with';
$language['keywordShow_meta_description'] = 'Directory keywords starting with';
$language['keywordShow_arbo'] = 'Keywords starting with';
$language['keywordShow_h1'] = 'Keywords starting with';


//// --> template/templateName/menu/
// menuheader/menuheader.tpl
$language['menuMenuheader_directory'] = 'Directory';
$language['menuMenuheader_news'] = 'News';
$language['menuMenuheader_top_rank'] = 'Top quality';
$language['menuMenuheader_categories'] = 'Categories';
$language['menuMenuheader_submit_website'] = 'List my site';

// menuheader/searchEngine.tpl
$language['menuSearchEngine_what'] = 'What';
$language['menuSearchEngine_where'] = 'Where';
$language['menuSearchEngine_type_keyword'] = 'A site, a trade, a keyword';
$language['menuSearchEngine_adress'] = 'Address, city, postcode or country';
$language['menuSearchEngine_search_button'] = 'Search';
$language['menuSearchEngine_advanced_search'] = 'Advanced search';

// menuleft/categories.tpl
$language['menuleftCategories_categories'] = 'Categories';

// menuleft/keywords.tpl
$language['menuleftKeywords_keywords'] = 'Keywords';


// menuleft/statistics.tpl
$language['menuleftStatistics_stats'] = 'Statistics';
$language['menuleftStatistics_approved_links'] = 'Published sites';
$language['menuleftStatistics_pending_links'] = 'Awaiting review';
$language['menuleftStatistics_rejected_links'] = 'Rejected sites';
$language['menuleftStatistics_banned_links'] = 'Banned sites';
$language['menuleftStatistics_categories'] = 'Categories';
$language['menuleftStatistics_keywords'] = 'Keywords';
$language['menuleftStatistics_webmasters'] = 'Webmasters';

// menuright/menuright.tpl
$language['menuright_members_area'] = 'Webmaster area';
$language['menuright_management'] = 'Management';
$language['menuright_change_password'] = 'Change password';
$language['menuright_logout'] = 'Log out';

// includes/heroPanel.tpl
$language['heroPanel_title'] = 'The directory in figures';

// components/EmailShield.php (adresses des pages publiques)
$language['emailShield_reveal'] = 'Click to show the email';

// menuright/tagCloud.tpl
$language['menurightTagCloud_tag_cloud'] = 'Popular searches';


//// --> template/templateName/newsletter/
// confirmNewsletterEmailAdd.tpl
$language['confirmNewsletterEmailAdd_html_title'] = 'Newsletter subscription confirmed';
$language['confirmNewsletterEmailAdd_meta_description'] = 'Your subscription to the directory newsletter is confirmed.';
$language['confirmNewsletterEmailAdd_h1'] = 'Subscription confirmed';
$language['confirmNewsletterEmailAdd_description'] = 'Thank you. You will receive our next newsletters at this address.';

// confirmNewsletterEmailDel.tpl
$language['confirmNewsletterEmailDel_html_title'] = 'Newsletter unsubscription confirmed';
$language['confirmNewsletterEmailDel_meta_description'] = 'Your address has been removed from the directory newsletter.';
$language['confirmNewsletterEmailDel_h1'] = 'Unsubscription confirmed';
$language['confirmNewsletterEmailDel_description'] = 'Done: you will no longer receive our newsletter.';

// index.tpl
$language['newsletterIndex_html_title'] = 'Directory newsletter';
$language['newsletterIndex_meta_description'] = 'Get the directory\'s news by email, or remove your address from the list.';
$language['newsletterIndex_arbo'] = 'Newsletter';
$language['newsletterIndex_h1'] = 'Get the newsletter';
$language['newsletterIndex_email'] = 'Your email address';
$language['newsletterIndex_button_subscribe'] = 'Subscribe';
$language['newsletterIndex_button_unsubscribe'] = 'Unsubscribe';
$language['Your email was added. Check your inbox to confirm it'] = 'One more step: open the email we just sent you and click the link to confirm your subscription.';
$language['This email was added earlier'] = 'This address is already subscribed to the newsletter';
$language['Check your inbox and click on remove link'] = 'To unsubscribe, open the email we just sent you and click the confirmation link.';
$language['newsletter_add_not_sent'] = 'The confirmation email could not be sent: the directory cannot send its emails right now. Your subscription is therefore not saved. Please try again later.';
$language['newsletter_del_not_sent'] = 'The confirmation email could not be sent: the directory cannot send its emails right now. Your address is still subscribed to the newsletter. Please try again later.';
$language['This email do not exists in our db'] = 'This address is not subscribed to the newsletter';


//// --> template/templateName/payment/


// selectPaymentOptions.tpl


//// --> template/templateName/photo/
// edit.tpl
$language['photoEdit_title'] = 'Describe the photo';
$language['photoEdit_name_alt'] = 'Alternative text';
$language['photoEdit_save_button'] = 'Save';
$language['photoEdit_cancel_button'] = 'Cancel';


//// --> template/templateName/site/
// category.tpl
$language['siteCategory_rss'] = 'RSS';

// details.tpl
$language['siteDetails_backlink'] = 'Backlink';
$language['siteDetails_hits'] = 'Clicks';
$language['siteDetails_rate'] = 'Rating';
$language['siteDetails__rate'] = 'vote(s)';
$language['siteDetails_for'] = 'based on';
$language['siteDetails_validation_date'] = 'Approved on';
$language['siteDetails_report_problem'] = 'Report a problem with this listing';
$language['siteDetails_contact_webmaster'] = 'Write to the webmaster';
$language['siteDetails_google_infos'] = 'Quality indicators';
$language['siteDetails_pagerank'] = 'Quality score';
$language['siteDetails_rss_feed'] = 'Latest posts from the site';
$language['siteDetails_company_information'] = 'Company details';
$language['siteDetails_adress'] = 'Address';
$language['siteDetails_phone_number'] = 'Phone';
$language['siteDetails_whatsapp']       = 'WhatsApp';
$language['siteDetails_opening_hours']  = 'Opening hours';
$language['siteDetails_year_founded']   = 'Founded';
$language['siteDetails_social_networks']= 'Social networks';
$language['siteDetails_reviews_url']    = 'Customer reviews';
$language['siteDetails_see_reviews']    = 'See reviews';
$language['siteDetails_legal_links']    = 'Legal information';
$language['siteDetails_legal_url']      = 'Legal notices';
$language['siteDetails_privacy_url']    = 'Privacy policy';
$language['siteDetails_wrote_on'] = 'wrote on';
$language['siteDetails_related_sites'] = 'Related sites';
$language['siteDetails_visit_site'] = 'Visit site';
$language['siteDetails_description_label'] = 'Description';
$language['siteDetails_info_section'] = 'Information';
$language['siteDetails_gallery'] = 'Gallery';
$language['siteDetails_keywords_label'] = 'Keywords';
$language['siteDetails_extra_fields_label'] = 'Additional information';
$language['siteDetails_quality_score'] = 'Quality score';
$language['swPageRank_label'] = 'PageRank';
$language['swPageRank_by'] = 'computed by Super Webmaster';
$language['swPageRank_title'] = 'Popularity score out of 10, based on the links the site receives';
$language['siteDetails_score_breakdown'] = 'Score breakdown';
$language['siteDetails_score_not_yet'] = 'Not yet evaluated';
// Score categories
$language['score_cat_technical']  = 'Technical SEO';
$language['score_cat_content']    = 'Content';
$language['score_cat_geo']        = 'GEO / Local SEO';
$language['score_cat_eeat']       = 'E-E-A-T / Enrichment';
$language['score_cat_engagement'] = 'Engagement';
// Score criteria — Technical
$language['score_https']   = 'HTTPS (secure site)';
$language['score_http200'] = 'Accessible page (HTTP 200)';
$language['score_http200_pending'] = 'Accessible page (not checked yet)';
// Score criteria — Content
$language['score_title']       = 'Optimized title (≥ 10 chars)';
$language['score_description'] = 'Description of 1,300 characters or more';
// Score criteria — GEO / NAP
$language['score_country'] = 'Country set';
$language['score_region']  = 'Region set';
$language['score_city']    = 'City set';
$language['score_address'] = 'Physical address';
$language['score_phone']   = 'Phone number';
// Score criteria — E-E-A-T
$language['score_photos']       = 'Logo or photos';
$language['score_extra_fields'] = 'Extra fields filled';
$language['score_backlink_url']         = 'Backlink URL provided';
$language['score_social_presence']     = 'Social media presence';
$language['score_legal_transparency']  = 'Legal notices / terms provided';
// Score criteria — Engagement
$language['score_backlink_verified'] = 'Verified backlink';
$language['score_ratings']           = 'Average visitor rating (0–5 pts)';
$language['score_visits']            = 'At least one visit recorded';

// item.tpl
$language['siteItem_details'] = 'View listing';
$language['siteItem_new_website'] = 'New';
$language['siteItem_keywords'] = 'Keywords';
$language['siteItem_number_visitors_sent'] = 'Visitors this site sent us';
$language['siteItem_pagerank'] = 'Quality score';
$language['siteItem_hits'] = 'Clicks';
$language['siteItem_rate'] = 'Rating';
$language['siteItem_5'] = '/5';
$language['siteItem__rate'] = 'vote(s)';
$language['siteItem_for'] = 'based on';


// news.tpl
$language['siteNews_html_title'] = 'Latest sites added to the directory';
$language['siteNews_meta_description'] = 'The sites our moderators have just approved, newest first.';
$language['siteNews_arbo'] = 'New sites';
$language['siteNews_h1'] = 'Latest sites added';
$language['siteNews_rss'] = 'RSS feed of the latest sites added';


// search.tpl
$language['siteSearch_html_title'] = 'Search results';
$language['siteSearch_arbo'] = 'Search results';
$language['siteSearch_h1'] = 'Search results';


// topHits.tpl
$language['siteTopHits_html_title'] = 'Most visited sites';
$language['siteTopHits_meta_description'] = 'The directory sites that get the most clicks from our visitors.';
$language['siteTopHits_arbo'] = 'Most visited';
$language['siteTopHits_h1'] = 'Most visited sites';

// topNotes.tpl
$language['siteTopNotes_html_title'] = 'Top-rated sites';
$language['siteTopNotes_meta_description'] = 'The directory sites ranked by the ratings visitors gave them.';
$language['siteTopNotes_arbo'] = 'Top rated';
$language['siteTopNotes_h1'] = 'Top-rated sites';

// topRank.tpl
$language['siteTopRank_html_title'] = 'Websites ranked by quality score';
$language['siteTopRank_meta_description'] = 'The websites of the directory ranked by quality score, from 1 to 5 stars: a complete listing and a well-kept site come first.';
$language['siteTopRank_arbo'] = 'Quality ranking';
$language['siteTopRank_h1'] = 'Websites ranked by quality score';
$language['siteTopRank_whit_pagerank'] = 'Sites with quality score';
$language['siteTopRank_info_notice'] = 'The quality score, from 1 to 5 stars, is worked out on 100 points for each site: secure and reachable site (20 points), title, descriptions and links to inner pages (25), full contact details (25), photos, social networks, legal notice and named owner (15), then a verified backlink, visitor ratings and visits (15). A site with no address open to the public is scored without the contact details part. Pick a score to see the sites that earned it.';
$language['siteTopRank_tab_quality'] = 'Top Quality';
$language['siteTopRank_tab_hits'] = 'Top Hits';

// topReferrers.tpl
$language['siteTopReferrers_html_title'] = 'Sites sending us the most visitors';
$language['siteTopReferrers_meta_description'] = 'The sites that send the most visitors to the directory.';
$language['siteTopReferrers_arbo'] = 'Top referrers';
$language['siteTopReferrers_h1'] = 'Sites sending us the most visitors';


//// --> template/templateName/webmaster/
// changePassword.tpl
$language['webmasterChangePassword_html_title'] = 'Change your password';
$language['webmasterChangePassword_meta_description'] = 'Choose a new password for your webmaster area.';
$language['webmasterChangePassword_arbo'] = 'Password';
$language['webmasterChangePassword_h1'] = 'Change your password';
$language['webmasterChangePassword_new_pass'] = 'New password';
$language['webmasterChangePassword_repeat_pass'] = 'New password, a second time';
$language['webmasterChangePassword_button'] = 'Save';
$language['webmasterChangePassword_current_pass'] = 'Current password';
$language['webmasterChangePassword_saved'] = 'Your password has been changed. You will need to log in again on your other devices.';
$language['webmasterChangePassword_wrong'] = 'The current password is not correct. Nothing was changed.';
$language['webmasterChangePassword_mismatch'] = 'The two entries of the new password do not match. Nothing was changed.';
$language['webmasterChangePassword_empty'] = 'Enter a new password.';
$language['webmasterChangePassword_short'] = 'This password is too short: at least 10 characters. Nothing was changed.';
$language['webmasterChoosePassword_h1'] = 'Choose a password';
$language['webmasterChoosePassword_intro'] = 'Your account was opened with Google or Facebook. With a password, you can also log in with your e-mail address.';

// chooseSiteType.tpl

// confirmSiteEmail.tpl
$language['webmasterConfirmSiteEmail_html_title'] = 'Email address confirmed';
$language['webmasterConfirmSiteEmail_meta_description'] = 'Thank you, your email address is confirmed.';
$language['webmasterConfirmSiteEmail_h1'] = 'Email address confirmed';
$language['webmasterConfirmSiteEmail_desc'] = 'Thank you, your email address is confirmed.';

// confirmUserEmail.tpl
$language['webmasterConfirmUserEmail_html_title'] = 'Account confirmed';
$language['webmasterConfirmUserEmail_meta_description'] = 'Your webmaster account is confirmed. You can log in.';
$language['webmasterConfirmUserEmail_h1'] = 'Your account is confirmed';
$language['webmasterConfirmUserEmail_desc'] = 'Thank you, your email address is confirmed';
$language['webmasterConfirmUserEmail_desc2'] = 'You can now log in and submit your sites';


// loading.tpl
$language['webmasterLoading_html_title'] = 'Checking your payment';
$language['webmasterLoading_meta_description'] = 'We are checking your payment with the provider.';
$language['webmasterLoading_h1'] = 'We are checking your payment';
$language['webmasterLoading_desc'] = 'Check in progress';
$language['webmasterLoading_desc2'] = 'This takes a few seconds, thank you for waiting';
$language['webmasterLoading_desc3'] = 'The submission form will open as soon as the payment is confirmed';

// logIn.tpl
$language['webmasterLogIn_html_title'] = 'Log in to the webmaster area';
$language['webmasterLogIn_meta_description'] = 'Log in to manage your sites, or create an account to submit one.';
$language['webmasterLogIn_arbo'] = 'Log in';
$language['webmasterLogIn_h1'] = 'Already registered? Log in';
$language['webmasterLogIn_desc'] = 'With the email address and password of your account.';
$language['webmasterLogIn_wrong'] = 'Wrong email address or password';
$language['webmasterLogIn_email'] = 'Email address';
$language['webmasterLogIn_pass'] = 'Password';
$language['webmasterLogIn_remember'] = 'Stay logged in';
$language['webmasterLogIn_forgot_pass'] = 'Forgot your password?';
$language['webmasterLogIn_button_login'] = 'Log in';
$language['webmasterLogIn_new_create'] = 'No account yet? Create one';
$language['webmasterLogIn_desc2'] = 'An account lets you submit your sites and follow their review.';
$language['webmasterLogIn_repeat_pass'] = 'Password, a second time';
$language['webmasterLogIn_subscribe_news'] = 'Get the directory newsletter';
$language['webmasterLogIn_button_registration'] = 'Create my account';
// Sign-in with Google or Facebook (1.5.0)
$language['social_intro'] = 'The quickest way, no password to remember:';
$language['social_google'] = 'Continue with Google';
$language['social_facebook'] = 'Continue with Facebook';
$language['social_note'] = 'The directory only receives your name and your email address. Nothing is posted to your account.';
$language['social_or_email'] = 'or with your email address';
$language['social_msg_expired'] = 'The sign-in request has expired. Please click the button again.';
$language['social_msg_cancelled'] = 'Sign-in cancelled. You can try again, or use your email address.';
$language['social_msg_unreachable'] = 'The sign-in service is not responding. Try again in a few minutes, or use your email address.';
$language['social_msg_refused'] = 'Sign-in did not go through. Please use your email address and a password.';
$language['social_msg_no_email'] = 'Your account did not share an email address with us (account opened with a phone number, or sharing declined). Please create your account with your email address.';
$language['social_msg_email_unverified'] = 'Your email address is not confirmed with Google. Please create your account with your email address.';
$language['social_msg_staff'] = 'This address belongs to a directory team account: please sign in through the admin area.';
$language['social_msg_other_account'] = 'This email address is already linked to another account of the same service. Please sign in with your email address and password.';
$language['social_msg_exists'] = 'An account already exists with this email address. Sign in with your password (or "Forgot your password?"), then link Facebook from "My sites".';
$language['social_msg_created'] = 'Your account is created. To come back, use the same button. If you also want a password, set one with "Forgot your password?" on the sign-in page.';
$language['social_msg_linked'] = 'Done: you can now sign in with this button.';
$language['social_msg_linked_elsewhere'] = 'This account is already linked to another directory account.';
$language['social_linked'] = 'linked';
$language['social_link_google'] = 'Link my Google account';
$language['social_link_facebook'] = 'Link my Facebook account';
$language['infoUseCondition_social_title'] = 'Signing in with Google or Facebook';
$language['infoUseCondition_social_text'] = 'If you sign in with Google or Facebook, the directory receives your name, your email address and your account ID from that service. It keeps the email address and the ID, to recognise you next time, and posts nothing to your account. Your Google or Facebook password is never sent to it.';
$language['infoUseCondition_social_link'] = 'Delete this data';
$language['infoDataDeletion_html_title'] = 'Deleting your data';
$language['infoDataDeletion_meta_description'] = 'How to delete your directory account and the data received from Google or Facebook.';
$language['infoDataDeletion_arbo'] = 'Deleting your data';
$language['infoDataDeletion_h1'] = 'Delete your data';
$language['infoDataDeletion_account_title'] = 'Delete your account';
$language['infoDataDeletion_account_text'] = 'Write to us from the contact page, with your account\'s email address, and ask for its deletion. The account is deleted with what it holds: your email address, the ID received from Google or Facebook and your password. Your listings can stay in the directory without an account or be removed: tell us which you prefer.';
$language['infoDataDeletion_contact'] = 'Write to the directory';
$language['infoDataDeletion_unlink_title'] = 'Only remove the link with Google or Facebook';
$language['infoDataDeletion_unlink_text'] = 'You can remove the directory\'s access from your own account: in your Google Account, under third-party apps and services; on Facebook, in the settings, under "Apps and websites". Your directory account stays open: sign in with your email address and a password, set with "Forgot your password?".';

// lostPassword.tpl
$language['webmasterLostPass_lost_pass'] = 'Lost password';
$language['webmasterLostPass_desc'] = 'Enter the email address of your account.';
$language['webmasterLostPass_desc2'] = 'We will send you a link to choose a new password.';
$language['webmasterReset_h1'] = 'Choose a new password';
$language['webmasterReset_intro'] = 'Choose your new password: at least 10 characters.';
$language['webmasterReset_button'] = 'Save this password';
$language['webmasterReset_short'] = 'This password is too short: at least 10 characters are needed.';
$language['webmasterReset_mismatch'] = 'The two entries are different. Nothing was changed.';
$language['webmasterReset_done'] = 'Your password is changed. You can log in.';
$language['webmasterReset_login'] = 'Log in';
$language['webmasterReset_expired'] = 'This link is no longer valid: it works once, for one hour.';
$language['webmasterReset_again'] = 'Ask for a new link from the login page';
$language['Choose a new password'] = 'Choose a new password';
$language['A new password was requested for your account. Open this link to choose it:'] = 'A new password was requested for your account. Open this link to choose it:';
$language['This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.'] = 'This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.';
$language['The email could not be sent. Please try again later.'] = 'The email could not be sent: the directory cannot send its messages right now. Please try again later.';
$language['webmasterLostPass_mandatory'] = 'Required fields';
$language['webmasterLostPass_your_email'] = 'Your email address';
$language['webmasterLostPass_button_send'] = 'Get a new password';
$language['webmasterLostPass_button_cancel'] = 'Cancel';
$language['We haven\'t this email in database'] = 'No account uses this email address';

// manage.tpl
$language['webmasterManage_html_title'] = 'My sites';
$language['webmasterManage_meta_description'] = 'Your listings, their status and their figures.';
$language['webmasterManage_logout'] = 'Log out';
$language['webmasterManage_validated'] = 'Live';
$language['webmasterManage_pending'] = 'Pending';
$language['webmasterManage_free'] = 'Free';
$language['webmasterManage_edit'] = 'Edit';
$language['webmasterManage_delete_website?'] = 'Delete this site and its listing? This cannot be undone.';
$language['webmasterManage_delete'] = 'Delete';

// submitDisabled.tpl
$language['webmasterSubmitDisabled_html_title'] = 'Submissions closed for now';
$language['webmasterSubmitDisabled_meta_description'] = 'The directory is not accepting new sites for now.';
$language['webmasterSubmitDisabled_arbo'] = 'Submissions closed';
$language['webmasterSubmitDisabled_h1'] = 'Submissions are closed for now';
$language['webmasterSubmitDisabled_desc'] = 'We are not accepting new sites at the moment. Please come back a little later.';

// submitWebsite.tpl
$language['webmasterSubmitWebsite_html_title'] = 'Submit a site to the directory';
$language['webmasterSubmitWebsite_meta_description'] = 'Submit your site in a few steps: category, description, contact details and backlink.';
$language['webmasterSubmitWebsite_arbo'] = 'My sites';
$language['webmasterSubmitWebsite_arbo2'] = 'Submit or edit a site';
$language['webmasterSubmitWebsite_step'] = 'Step';
$language['webmasterSubmitWebsite_select_categorie'] = 'Choose your site\'s category';
$language['webmasterSubmitWebsite_suggest_cat'] = 'Suggest a missing category';
$language['webmasterSubmitWebsite_select_other_category'] = 'This category is too broad. Choose one of its subcategories to continue.';
$language['webmasterSubmitWebsite_general_information'] = 'About the site';
$language['webmasterSubmitWebsite_mandatory_fields'] = 'Required fields';
$language['webmasterSubmitWebsite_language_site'] = 'Website language';
$language['webmasterSubmitWebsite_select_language_site'] = 'Choose the site\'s language';
$language['webmasterSubmitWebsite_webmaster_email'] = 'Your email address';
$language['webmasterSubmitWebsite_webmaster_email_tooltip'] = 'An address you check: we write to it about your site.';
$language['webmasterSubmitWebsite_website_title'] = 'Website title';
$language['webmasterSubmitWebsite_website_title_tooltip'] = 'This title becomes the text of the link to your site.';
$language['webmasterSubmitWebsite_website_url'] = 'Site address';
$language['register_ok_logged_in'] = 'Your account has been created and you are now logged in.';
$language['webmasterSubmitWebsite_button_metas'] = 'Fill in from the site';
$language['webmasterSubmitWebsite_metas_loading'] = 'Reading the site...';
$language['webmasterSubmitWebsite_metas_done'] = 'Title and description taken from the site: check them and complete the description.';
$language['webmasterSubmitWebsite_metas_none'] = 'The title and description of this site could not be read: please fill them in yourself.';
$language['webmasterSubmitWebsite_website_url_tooltip'] = 'Example: https://www.example.com/';
$language['webmasterSubmitWebsite_site_country'] = 'Site country';
$language['webmasterSubmitWebsite_site_country_tooltip'] = 'The country where your business is based or, for a blog, the country of its author. This directory only accepts sites from the countries in the list.';
$language['country_error_required'] = 'Choose the site country.';
$language['country_error_not_accepted'] = 'This directory only accepts sites from these countries: %s.';
$language['webmasterSubmitWebsite_rss_feed_title'] = 'RSS feed title';
$language['webmasterSubmitWebsite_rss_feed_title_tooltip'] = 'This title becomes the text of the link to your feed.';
$language['webmasterSubmitWebsite_rss_feed_url'] = 'RSS feed address';
$language['webmasterSubmitWebsite_rss_feed_url_tooltip'] = 'Example: https://www.example.com/rss.xml';
$language['title_chars_count']          = 'chars';
$language['webmasterSubmitWebsite_characters'] = 'chars';
$language['sd_quality_too_short'] = 'Too short';
$language['sd_quality_short']     = 'Short';
$language['sd_quality_optimal']   = 'Ideal for rich snippets ✓';
$language['sd_quality_long']      = 'Approaching the limit';
$language['title_px_count']             = 'est. px';
$language['title_quality_too_short']    = 'Title too short';
$language['title_quality_short']        = 'Short title';
$language['title_quality_optimal']      = 'Optimal SEO ' . date('Y') . ' title ✓';
$language['title_quality_border']       = 'Google limit';
$language['title_quality_truncated']    = 'Truncated by Google';
$language['title_quality_tooltip']      = 'Google shows ~600px max. Ideal: 380–580px (50–60 chars). Counter measures actual character width (SEO ' . date('Y') . ').';
$language['webmasterSubmitWebsite_website_desc'] = 'Description';
$language['webmasterSubmitWebsite_website_desc_tooltip'] = 'Talk about what you really do: services, area, methods, figures. A text written for this directory, not copied from your site. The counter below the field shows how many characters you have left.';
$language['webmasterSubmitWebsite_characters_left'] = 'characters';
$language['webmasterSubmitWebsite_words_count'] = 'words';
$language['wc_quality_too_short'] = 'Too short: 800 characters minimum';
$language['wc_quality_insufficient'] = 'Accepted';
$language['wc_quality_acceptable'] = 'Deep links unlocked';
$language['wc_quality_optimal'] = 'Complete: 3 deep links';
$language['wc_quality_too_verbose'] = 'Too long: 6,000 characters maximum';
$language['wc_quality_tooltip'] = 'At 1,300 characters you unlock 1 link to an inner page of your site, 2 links at 1,600 and 3 links at 2,000. What matters most: precise facts about your business, written for this directory and not copied.';
$language['webmasterSubmitWebsite_add_photo'] = 'Photos';
$language['webmasterSubmitWebsite_add_photo_button'] = 'Add a photo';
$language['webmasterSubmitWebsite_search_partnership'] = 'Open to partnerships';
$language['webmasterSubmitWebsite_search_partnership_tooltip'] = 'Tick if you are happy to be contacted about a partnership. A "Contact the webmaster" button appears on your listing, without showing your email address.';
$language['webmasterSubmitWebsite_company_info'] = 'Information about your company (address, phone, opening hours): shown on your listing, with a map if the directory has turned it on';
$language['webmasterSubmitWebsite_adress'] = 'Address';
$language['webmasterSubmitWebsite_postal_code'] = 'Postcode';
$language['webmasterSubmitWebsite_city'] = 'City';
$language['webmasterSubmitWebsite_country'] = 'Country';
$language['webmasterSubmitWebsite_phone'] = 'Phone';
$language['webmasterSubmitWebsite_adress_tooltip']              = 'Full physical address of your business — improves local SEO (NAP).';
$language['webmasterSubmitWebsite_phone_tooltip']               = 'Phone number with country code (e.g. +44 7911 123456)';
$language['webmasterSubmitWebsite_whatsapp']                    = 'WhatsApp';
$language['webmasterSubmitWebsite_whatsapp_tooltip']            = 'WhatsApp number with country code (e.g. +447911123456) — instant contact signal for visitors.';
$language['webmasterSubmitWebsite_opening_hours']               = 'Opening hours';
$language['webmasterSubmitWebsite_opening_hours_placeholder']   = 'Mon-Fri 9am-6pm, Sat 9am-12pm';
$language['webmasterSubmitWebsite_year_founded']                = 'Year founded';
$language['webmasterSubmitWebsite_year_founded_tooltip']        = 'Year your site or business was founded — a trust and authority signal.';
$language['webmasterSubmitWebsite_year_founded_placeholder']    = 'e.g. 2015';
$language['webmasterSubmitWebsite_social_networks']             = 'Social networks';
$language['webmasterSubmitWebsite_social_networks_tooltip']     = 'Add your official profiles (LinkedIn, Facebook, Instagram, X/Twitter). Strong E-E-A-T signal for Google.';
$language['webmasterSubmitWebsite_reviews_url']                 = 'Customer reviews link';
$language['webmasterSubmitWebsite_reviews_url_tooltip']         = 'URL of your Google Business, Trustpilot or other review platform. Strengthens your listing credibility.';
$language['webmasterSubmitWebsite_legal_url']                   = 'Legal notices (URL)';
$language['webmasterSubmitWebsite_legal_url_tooltip']           = 'URL of your legal notices page. An important transparency signal for your quality score.';
$language['webmasterSubmitWebsite_privacy_url']                 = 'Privacy policy (URL)';
$language['webmasterSubmitWebsite_privacy_url_tooltip']         = 'URL of your privacy policy / GDPR page. Required for sites that collect personal data.';

// Short presentation (shortDescription)
$language['webmasterSubmitWebsite_short_desc']             = 'Short presentation';
$language['webmasterSubmitWebsite_short_desc_tooltip'] = 'In 1 to 3 sentences, 120 to 300 characters: your website name, what it does, where and for whom, with a precise fact (year founded, city, figure). This is the passage Google and AI tools pick up first. Superlatives like "the best" prove nothing: a fact works better.';
$language['webmasterSubmitWebsite_short_desc_placeholder'] = 'In one sentence: what your site offers, and to whom.';

// Founder / key person
$language['webmasterSubmitWebsite_founder_name']             = 'Founder / Key person';
$language['webmasterSubmitWebsite_founder_name_tooltip']     = 'Name of the founder, CEO or main contact. A strong authoritativeness signal for Google E-E-A-T.';
$language['webmasterSubmitWebsite_founder_name_placeholder'] = 'E.g.: Marie Dupont';
$language['webmasterSubmitWebsite_founder_role']             = 'Role / Position';
$language['webmasterSubmitWebsite_founder_role_select']      = 'Select a role';

// Role options
$language['founder_role_founder']   = 'Founder';
$language['founder_role_cofounder'] = 'Co-founder';
$language['founder_role_ceo']       = 'CEO';
$language['founder_role_president'] = 'President';
$language['founder_role_director']  = 'Managing Director';
$language['founder_role_cto']       = 'CTO – Chief Technical Officer';
$language['founder_role_cmo']       = 'CMO – Chief Marketing Officer';
$language['founder_role_coo']       = 'COO – Chief Operating Officer';
$language['founder_role_manager']   = 'Manager';
$language['founder_role_partner']   = 'Partner';

// Day names — opening hours widget
$language['oh_monday']    = 'Monday';
$language['oh_tuesday']   = 'Tuesday';
$language['oh_wednesday'] = 'Wednesday';
$language['oh_thursday']  = 'Thursday';
$language['oh_friday']    = 'Friday';
$language['oh_saturday']  = 'Saturday';
$language['oh_sunday']    = 'Sunday';
$language['oh_closed']    = 'Closed';
$language['oh_copy_all']  = 'Copy to all open days';
$language['webmasterSubmitWebsite_opening_hours_tooltip'] = 'Set your hours day by day. Unchecked days appear as "Closed".';

// Details page
$language['siteDetails_short_description'] = 'About';
$language['siteMap_show'] = 'Show the map';
$language['siteMap_note_city'] = 'Approximate location: city centre';
$language['siteMap_open'] = 'Enlarge the map';
$language['siteMap_iframe_title'] = 'Location map';
$language['webmasterSubmitWebsite_guest_posts'] = 'Open to guest posts';
$language['webmasterSubmitWebsite_guest_posts_tooltip'] = 'Tick if you accept articles written by other sites, or are happy to write for them.';
$language['webmasterSubmitWebsite_for_sale'] = 'Website for sale soon';
$language['webmasterSubmitWebsite_for_sale_tooltip'] = 'Optional. Tick if you plan to sell this website: interested buyers will be able to write to you.';
$language['siteDetails_open_partnership'] = 'Open to partnerships';
$language['siteDetails_open_guest_posts'] = 'Open to guest posts';
$language['siteDetails_for_sale'] = 'Website for sale soon';
$language['siteDetails_founder']           = 'Founder / Key person';

// E-E-A-T score
$language['score_short_description'] = 'Short presentation of 120 characters or more';
$language['score_description_long'] = 'Description of 2,000 characters or more';
$language['score_deep_links'] = 'At least one link to an inner page';
$language['score_founder_info']      = 'Founder / key person listed';

$language['webmasterSubmitWebsite_select_keywords'] = 'Choose your keywords';
$language['webmasterSubmitWebsite_keyword'] = 'Keyword';
$language['webmasterSubmitWebsite_select_your_keyword'] = 'Choose a keyword';
$language['webmasterSubmitWebsite_suggest_keywords'] = 'Suggest missing keywords';
$language['webmasterSubmitWebsite_backlink'] = 'Backlink';
$language['webmasterSubmitWebsite_backlink_desc'] = 'A backlink to this directory is recommended — it builds mutual trust and improves your ranking in your category (SEO ' . date('Y') . ')';
$language['webmasterSubmitWebsite_desc2'] = 'By placing this link in a relevant editorial context on your site, you send an additional quality signal to search engines';
$language['webmasterSubmitWebsite_desc3'] = 'The backlink must already be present on your site before submitting your listing';
$language['webmasterSubmitWebsite_desc4'] = 'Enter the URL of the page on your site where the backlink is placed';
$language['webmasterSubmitWebsite_backlink_url'] = 'Page on your site containing the backlink (URL)';
$language['webmasterSubmitWebsite_backlink_html1'] = 'HTML code — link to homepage';
$language['webmasterSubmitWebsite_backlink_html2'] = 'HTML code — link to your category';
$language['webmasterSubmitWebsite_backlink_check_btn']     = 'Check backlink';
$language['webmasterSubmitWebsite_backlink_checking']      = 'Checking…';
$language['webmasterSubmitWebsite_backlink_check_found']   = 'Backlink detected ✓';
$language['webmasterSubmitWebsite_backlink_check_missing'] = 'Backlink not found ✗';
$language['webmasterSubmitWebsite_backlink_check_invalid'] = 'Enter a valid URL (http://…)';
$language['webmasterSubmitWebsite_backlink_check_error']   = 'Connection error';
$language['webmasterSubmitWebsite_backlink_html1_tooltip'] = 'Link to the directory homepage. Copy this HTML code to your site. The title attribute improves semantic relevance for search engines (SEO ' . date('Y') . ').';
$language['webmasterSubmitWebsite_backlink_html2_tooltip'] = 'Contextual link to your site\'s category in the directory. The categorized anchor text strengthens thematic and local relevance (SEO / GEO). Copy this code into an editorial page on your site for maximum impact.';
$language['Form submission failed. Please try again.'] = 'Form submission failed. Please correct the errors and try again.';
$language['Security check failed. Please refresh the page and try again.'] = 'Security check failed. Please refresh the page (F5) and try again.';
$language['webmasterSubmitWebsite_submit_website'] = 'Last step: sending';
$language['webmasterSubmitWebsite_subscribe_newsletter'] = 'Get the directory newsletter';
$language['webmasterSubmitWebsite_terms_use_desc'] = 'By clicking "Submit my site", you accept the terms of use.';
$language['webmasterSubmitWebsite_read_terms'] = 'Read the terms of use';
$language['webmasterSubmitWebsite_checking'] = 'Checking your site...';
$language['webmasterSubmitWebsite_button_submit'] = 'Submit my site';

// Formulaire d'inscription d'un site : disposition par rubriques (webmaster/submitWebsite.tpl)
$language['submitForm_h1_new'] = 'Submit my site';
$language['submitForm_h1_edit'] = 'Edit my listing';
$language['submitForm_lead'] = 'Give the address of your site: we read its category, title and description from it. Only the fields marked with an asterisk are required, the rest can wait.';
$language['submitForm_site_title'] = 'Your site';
$language['submitForm_category_title'] = 'Category';
$language['submitForm_category_manual'] = 'Choose the category from the lists';
$language['submitForm_category_current'] = 'Current category:';
$language['submitForm_category_change'] = 'Change category';
$language['submitForm_button_save'] = 'Save changes';
$language['submitForm_main_title'] = 'Your listing';
$language['submitForm_more_title'] = 'For a fuller listing';
$language['submitForm_more_lead'] = 'Nothing required here. A complete listing inspires more trust and ranks higher in the directory.';
$language['submitForm_more_later'] = 'You can come back to it after sending, from your account.';
$language['submitForm_more_identity'] = 'Name, logo and photos';
$language['submitForm_more_identity_hint'] = 'What the visitor sees first.';
$language['submitForm_more_links'] = 'Links to your inner pages';
$language['submitForm_more_links_hint'] = 'One to three links, unlocked by the length of the description.';
$language['submitForm_more_company'] = 'Company and contact';
$language['submitForm_more_company_hint'] = 'Address, phone, opening hours, social networks.';
$language['submitForm_more_place'] = 'Location';
$language['submitForm_more_place_hint'] = 'To appear in the pages by country, region and city.';
$language['submitForm_more_keywords'] = 'Keywords';
$language['submitForm_more_keywords_hint'] = 'To be found by topic.';
$language['submitForm_more_options'] = 'RSS feed and partnerships';
$language['submitForm_more_options_hint'] = 'Your latest news, your openness to exchanges.';
$language['submitForm_more_backlink'] = 'Return link';
$language['submitForm_more_backlink_hint'] = 'A link to the directory from your site, checked in one click.';
$language['submitForm_filled_one'] = 'filled in';
$language['submitForm_filled_many'] = 'filled in';
$language['submitForm_missing'] = 'Still to fill in:';
$language['submitForm_ready'] = 'The essentials are filled in, you can send.';
$language['submitForm_draft_restored'] = 'Your entry from %s is back. Only the logo and photos need to be added again.';
$language['submitForm_draft_clear'] = 'Clear everything';


$language['This site is not allowed to be offered more times.'] = 'This site has already been submitted to the directory.';
$language['Description of site must have minimum'] = 'The description must be at least';
$language['characters length.'] = 'characters long.';
$language['The registration was successful! You can login now.'] = 'Your account is created. You can log in.';
$language['The registration was successful! You must confirm your email. Check your inbox.'] = 'Your account is almost ready. Open the email we just sent you and click the link: you can then log in and submit a site.';
$language['register_email_not_sent'] = 'Your account was not created: the email that confirms your address could not be sent, because the directory cannot send its emails right now. Please try again later.';
$language['The site was successfully submitted.'] = 'Your site has been received. A moderator will review it.';
$language['This field is required'] = 'This field is required';
$language['The site was successfully submitted. You must confirm your email. Check your inbox.'] = 'Your site has been received. To finish, open the email we just sent you and click the confirmation link.';
$language['site_email_not_sent'] = 'Your site has been received and a moderator will review it. However, the email that confirms your address could not be sent: the directory cannot send its emails right now.';
 
/* =========================================
   GEO-REFERENCING / LOCAL SEO
   ========================================= */

// Navigation & Index
$language['geo_navigation_title'] = 'Geographic Directory';
$language['geo_index_title'] = 'Directory by Geographic Location';
$language['geo_index_meta'] = 'Browse our directory by country, region and city. Local listing and geographic SEO.';
$language['geo_index_h1'] = 'Browse by Location';
$language['geo_index_intro'] = 'Find websites organised by geographic location. Select a country to discover sites listed in your area.';

// Continents
$language['geo_continent_europe'] = 'Europe';
$language['geo_continent_america'] = 'Americas';
$language['geo_continent_north_america'] = 'North America';
$language['geo_continent_south_america'] = 'South America';
$language['geo_continent_africa'] = 'Africa';
$language['geo_continent_asia'] = 'Asia';
$language['geo_continent_oceania'] = 'Oceania';

// Country page
$language['geo_country_title'] = 'Websites in';
$language['geo_country_title_in'] = 'Websites %s';
$language['geo_country_meta_in'] = 'The websites %s listed in the directory, each with its description and a direct link, also sorted by region.';
$language['geo_country_meta'] = 'Directory of websites listed by region in';
$language['geo_regions_title'] = 'Regions & Departments';
$language['geo_view_sites'] = 'View sites';

// Region page
$language['geo_region_meta'] = 'Directory of websites listed in';
$language['geo_departments_title'] = 'Departments';
$language['geo_cities_title'] = 'Main Cities';

// City page
$language['geo_city_meta'] = 'Websites listed in';

// Common
$language['geo_sites_count'] = 'sites';
$language['geo_sites_in'] = 'Sites listed in';
$language['geo_no_sites'] = 'No website has been listed in this geographic area yet.';
$language['geo_no_sites_city'] = 'No website has been listed in this city yet. Be the first to submit yours!';

// Submit form
$language['webmasterSubmitWebsite_geo_location'] = 'Geographic Location';
$language['webmasterSubmitWebsite_geo_hint'] = 'Optional: indicate the location of your activity to improve the local SEO of your website.';
$language['webmasterSubmitWebsite_geo_country'] = 'Country';
$language['webmasterSubmitWebsite_geo_select_country'] = '-- Select a country --';
$language['webmasterSubmitWebsite_geo_region'] = 'Region / Department';
$language['webmasterSubmitWebsite_geo_select_region'] = '-- Select a region --';
$language['webmasterSubmitWebsite_geo_city'] = 'City';
$language['webmasterSubmitWebsite_geo_select_city'] = '-- Select a city (optional) --';

// Site details
$language['siteDetails_geo_location'] = 'Location';
$language['siteDetails_geo_country'] = 'Country';
$language['siteDetails_geo_region'] = 'Region';
$language['siteDetails_geo_department'] = 'Department';
$language['siteDetails_geo_city'] = 'City';

// Menu
$language['menuMenuheader_geo'] = 'By Location';
$language['menuMenuheader_guides'] = 'Guides';
$language['menuMenuheader_blog'] = 'Blog';

// Search filter
$language['searchGeo_all_countries'] = 'All countries';
$language['searchGeo_all_regions']   = 'All regions';

/* END Front Sites Texts */
	
/*foreach ($language as $key => $val)
{
	$language[$key] = str_replace("'", "`",$val);
} */


// Liens profonds (deep links)
$language['revision_pending_saved'] = 'Your edit has been saved. Your current listing stays online until the directory approves it.';
$language['revision_pending_notice'] = 'An edit of this listing is waiting for approval. The form shows your latest version; the current version stays online meanwhile.';
$language['revision_pending_badge'] = 'edit pending';
$language['webmasterSubmitWebsite_logo'] = 'Logo';
$language['webmasterSubmitWebsite_logo_tooltip'] = 'Your company logo. It appears on your listing, in lists and when the listing is shared on social networks.';
$language['webmasterSubmitWebsite_logo_help'] = 'PNG, JPG or WebP, 2 MB maximum, at least 32 pixels wide. It will be resized automatically.';
$language['webmasterSubmitWebsite_logo_delete'] = 'Delete the current logo';
$language['logo_error_too_big'] = 'The logo is larger than 2 MB. Save it smaller and try again.';
$language['logo_error_upload'] = 'The logo could not be uploaded. Please try again.';
$language['logo_error_format'] = 'This file is not a valid PNG, JPG or WebP image.';
$language['logo_error_too_small'] = 'The logo is too small: 32 pixels minimum.';
$language['webmasterSubmitWebsite_siret'] = 'SIRET (optional)';
$language['webmasterSubmitWebsite_siret_tooltip'] = 'If your company is registered in France, enter its SIRET: we fill in the address for you and your listing gets the "Verified company" badge. Without a SIRET, your website is accepted as usual.';
$language['webmasterSubmitWebsite_siret_placeholder'] = '14 digits';
$language['webmasterSubmitWebsite_siret_button'] = 'Look up';
$language['siret_error_format'] = 'This SIRET is not valid: it must have 14 digits. Correct it or leave the field empty.';
$language['siret_lookup_ok'] = 'Company found and active. Empty fields have been filled in.';
$language['siret_lookup_closed'] = 'This SIRET belongs to a closed establishment. Please check the number.';
$language['categoryPage_title_pattern'] = '[name]: SEO website directory';
$language['categoryPage_h1_pattern'] = '[name] directory';
$language['categoryPage_meta_children'] = '[name] SEO website directory: [children]. Submit your website in the right section.';
$language['categoryPage_meta_leaf'] = '[name] SEO website directory ([parent]): websites in this field and their listings. Submit yours.';
$language['categoryPage_meta_root'] = '[name] SEO website directory: websites in this family and their listings. Submit yours.';
$language['categoryPage_more_children'] = 'and [n] more';
$language['categoryPage_more_child'] = 'and [n] more';
$language['categoryPage_empty'] = 'No website is listed in this category yet. Yours will be the first.';
$language['siteSearch_no_result'] = 'No website matches this search. Try another word, or browse the categories.';
$language['categoryPage_empty_cta'] = 'Submit my website';
$language['siteList_empty'] = 'No website here yet.';
$language['categoryFinder_label'] = 'Your website address';
$language['categoryFinder_button'] = 'Find my category';
$language['categoryFinder_help'] = 'We read your home page and pick the matching category. You can still change it in the lists below.';
$language['categoryFinder_loading'] = 'Reading your website...';
$language['categoryFinder_found'] = 'Category selected. If it does not fit, click another suggestion:';
$language['categoryFinder_found_one'] = 'Category selected. You can change it in the lists below.';
$language['categoryFinder_none'] = 'We could not find a reliable category for this website: please pick it in the lists below.';
$language['categoryFinder_unreachable'] = 'This website cannot be read right now. Check the address, or pick the category in the lists below.';
$language['categoryFinder_or'] = 'or choose it yourself:';
$language['siret_category_text'] = 'Your business activity code matches:';
$language['siret_category_use'] = 'Use this category';
$language['siret_category_done'] = 'Category selected:';
$language['siret_lookup_notfound'] = 'SIRET not found in the public database. Your website will still be accepted, without the badge.';
$language['siret_lookup_unavailable'] = 'Verification is unavailable right now. You can continue.';
$language['webmasterSubmitWebsite_area_served'] = 'Service area';
$language['webmasterSubmitWebsite_no_public_address'] = 'No address open to the public';
$language['webmasterSubmitWebsite_no_public_address_tooltip'] = 'Tick this if you work online or at your clients\' premises: your listing\'s score will not take the address, city or phone number into account.';
$language['webmasterSubmitWebsite_area_served_tooltip'] = 'Where you work: a city, a county, a region, the whole country, or online.';
$language['webmasterSubmitWebsite_area_served_placeholder'] = 'E.g. Lyon area, or all of France';
$language['webmasterSubmitWebsite_price_range'] = 'Indicative prices';
$language['webmasterSubmitWebsite_price_range_tooltip'] = 'A price range helps customers decide, and search engines and AI tools readily pick up this kind of information.';
$language['webmasterSubmitWebsite_price_range_placeholder'] = 'E.g. from 29 euros, free quote';
$language['siteDetails_verified_company'] = 'Verified company';
$language['siteDetails_verified_company_tooltip'] = 'Active SIRET in the public company database (checked on %s).';
$language['siteDetails_provenance'] = 'Listing written by %1$s, checked by the directory on %2$s.';
$language['siteDetails_provenance_updated'] = 'Last updated: %s.';
$language['siteDetails_provenance_company'] = 'the company';
$language['siteDetails_provenance_by_directory'] = 'Listing written and checked by the directory on %s.';
$language['siteDetails_area_served'] = 'Service area';
$language['siteDetails_price_range'] = 'Indicative prices';
$language['siteDetails_siret'] = 'SIRET';
$language['webmasterSubmitWebsite_company_name'] = 'Company or brand name';
$language['webmasterSubmitWebsite_company_name_tooltip'] = 'The exact name of your business, as it appears on your website, your Google profile and your invoices. Google and AI tools use it to recognise you from one site to another.';
$language['webmasterSubmitWebsite_company_name_placeholder'] = 'E.g. My Company';
$language['Description of site must have maximum'] = 'Description of site must have maximum';
$language['deepLink_error_url_missing'] = 'You filled in a deep link text without its address.';
$language['deepLink_error_invalid_url'] = 'Invalid deep link address:';
$language['deepLink_error_other_domain'] = 'A deep link must point to a page of your own website (same domain as the site address).';
$language['link_error_not_web'] = 'One of the links of the listing is not a full web address: backlink, RSS feed, social networks, reviews, legal or privacy page. Each link must start with http:// or https://.';
$language['login_locked'] = 'Too many sign-in attempts. You can try again in';
$language['login_locked_minutes'] = 'min.';
$language['deepLink_error_homepage'] = 'A deep link must point to an inner page of your website, not to its homepage.';
$language['deepLink_error_anchor_missing'] = 'Please fill in the text of each deep link.';
$language['deepLink_error_anchor_too_long'] = 'A deep link text must have maximum';
$language['deepLink_error_too_many'] = 'Your description allows %1$d deep link(s), you filled in %2$d. Lengthen the description or remove a link.';
$language['deepLink_section_title'] = 'Links to your inner pages';
$language['deepLink_section_help'] = 'A 1,300-character description unlocks 1 link to an inner page of your website, 1,600 characters unlock 2, and 2,000 characters or more unlock 3.';
$language['deepLink_url_label'] = 'Page address';
$language['deepLink_anchor_label'] = 'Link text';
$language['deepLink_url_placeholder'] = 'https://www.example.com/a-page';
$language['deepLink_anchor_placeholder'] = 'E.g. our delivery rates';
$language['deepLink_locked'] = '%d more description characters to unlock this link.';
$language['deepLink_unlocked'] = 'Link unlocked.';
$language['siteDetails_deep_links_label'] = 'Pages to explore';

// 2026 redesign: header, home, footer
$language['includesHeader_skip'] = 'Skip to content';
$language['includes_breadcrumb'] = 'Breadcrumb';
$language['includesHeader_brand_a'] = 'super';
$language['includesHeader_brand_b'] = 'arfooo';
$language['includesHeader_home_title'] = 'Directory home';
$language['includesHeader_theme'] = 'Switch dark or light theme';
$language['includesHeader_menu'] = 'Menu';
$language['includesHeader_lang_label'] = 'Language';
$language['menuMenuheader_login'] = 'Log in';
$language['menuMenuheader_account'] = 'My account';
$language['homeHero_lead'] = 'Every listing is read and approved by a moderator before it goes live. Links are dofollow for everyone, and listing your site is free.';
$language['homeHero_cta_submit'] = 'List my site';
$language['homeHero_cta_browse'] = 'Browse categories';
$language['homeHero_fact_moderation'] = 'Checked by a human';
$language['homeHero_fact_dofollow'] = 'Dofollow links';
$language['homeHero_fact_edit'] = 'Edit your listing for life';
$language['homeLadder_title'] = 'The longer your description, the more links you get';
$language['homeLadder_sub'] = 'Links to your inner pages, on top of the link to your homepage.';
$language['homeLadder_chars'] = 'characters';
$language['homeLadder_minimum'] = 'the minimum';
$language['homeLadder_link_one'] = '1 deep link';
$language['homeLadder_link_many'] = 'deep links';
$language['homeLadder_note'] = 'Description from %1$s to %2$s characters. Logo, opening hours and company number are optional.';
$language['homeLatest_title'] = 'Latest approved listings';
$language['homeLatest_all'] = 'All new listings';
$language['homeLatest_checked'] = 'Checked on';
$language['homeLatest_empty'] = 'No approved listing yet. Yours could be the first.';
$language['homeCategories_title'] = 'Browse the directory by category';
$language['homeCategories_all'] = 'All categories';
$language['homeMap_title'] = 'Browse the directory by region';
$language['homeMap_all'] = 'Regions and departments';
$language['franceMap_label'] = 'Map of France';
$language['franceMap_hint'] = 'Pick an area on the map';
$language['franceMap_count_none'] = 'no sites';
$language['franceMap_count_one'] = '1 site';
$language['franceMap_count_many'] = '%s sites';

// Ad slots sold for a fixed period (components/SponsoredAds.php, /advertise page)
$language['sponsored_tag'] = 'Sponsored';
$language['sponsored_label'] = 'Advertisement';
$language['sponsored_free'] = 'Your ad here';
$language['sponsored_free_category'] = 'Sponsor this category';
$language['sponsored_free_from'] = 'from %s';
$language['sponsored_footer_link'] = 'Advertise';
$language['adSlot_home'] = 'Home page';
$language['adSlot_home_desc'] = 'A card below the categories, seen by visitors of the home page.';
$language['adSlot_category'] = 'All categories';
$language['adSlot_category_desc'] = 'A card above the list of sites, in every category.';
$language['adSlot_site'] = 'Site listings';
$language['adSlot_site_desc'] = 'A card on the listing of every site in the directory.';
$language['adSlot_categorySponsor'] = 'Category sponsor';
$language['adSlot_categorySponsor_desc'] = 'Your card at the top of the category you choose, as its only sponsor.';
$language['advertise_days_7'] = '1 week';
$language['advertise_days_30'] = '1 month';
$language['advertise_days_90'] = '3 months';
$language['advertise_title'] = 'Advertise';
$language['advertise_html_title'] = 'Advertise on the directory: slots and prices';
$language['advertise_meta_description'] = 'The ad slots of the directory, their prices for 1 week, 1 month or 3 months, and their availability.';
$language['advertise_h1'] = 'Your ad on the directory';
$language['advertise_lead'] = 'One advertiser per slot. You pick the period, pay online, and your ad goes live after review.';
$language['advertise_order'] = 'Book';
$language['advertise_busy'] = 'Booked';
$language['advertise_free_on'] = 'Free on %s';
$language['advertise_step1'] = 'You write your card, or upload your banner.';
$language['advertise_step2'] = 'You pay by card or with PayPal.';
$language['advertise_step3'] = 'We review it. If a change is needed, you edit your ad at no extra cost. The period you bought starts when the ad goes live.';
$language['advertise_order_html_title'] = 'Book an ad slot';
$language['advertise_step_category'] = 'Category';
$language['advertise_step_duration'] = 'Period';
$language['advertise_step_ad'] = 'Your ad';
$language['advertise_step_method'] = 'Payment method';
$language['advertise_category_choose'] = 'Choose a category';
$language['advertise_category_taken'] = 'already sponsored';
$language['advertise_format_text'] = 'Text card';
$language['advertise_format_image'] = 'Image banner';
$language['advertise_field_title'] = 'Title';
$language['advertise_field_text'] = 'Tagline';
$language['advertise_field_image'] = 'Banner';
$language['advertise_field_image_help'] = 'PNG, JPG or WebP, 1 MB at most. An image larger than 970 x 250 pixels is scaled down.';
$language['advertise_field_url'] = 'Destination address';
$language['advertise_preview'] = 'Preview';
$language['advertise_consent'] = 'I ask for my ad to run as soon as it is approved. Once it is live, I can no longer withdraw. If a change is requested, I edit my ad at no extra cost. If it is refused for good, I am refunded.';
$language['advertise_after'] = 'The link of your ad carries the "sponsored" attribute, which search engines require for a paid link.';
$language['advertise_back'] = 'See the slots';
$language['advertise_payment_item'] = 'ad, %s, %s';
$language['advertise_error_choice'] = 'Choose a period and a payment method.';
$language['advertise_error_busy'] = 'This slot has just been booked. Choose another one, or come back when it is free.';
$language['advertise_error_title'] = 'Give your ad a title, 60 characters at most.';
$language['advertise_error_text'] = 'The tagline is limited to 140 characters.';
$language['advertise_error_url'] = 'The destination address must start with http:// or https://.';
$language['advertise_error_category'] = 'Choose the category to sponsor.';
$language['advertise_error_consent'] = 'Tick the agreement box before paying.';
$language['advertise_error_gateway'] = 'The payment service did not answer. Nothing was charged. Try again in a few minutes.';
$language['advertise_error_cancelled'] = 'Payment cancelled. Nothing was charged.';
$language['advertise_error_image_missing'] = 'Attach your banner.';
$language['advertise_error_image_big'] = 'The banner is larger than 1 MB.';
$language['advertise_error_image_upload'] = 'The banner could not be saved. Try again.';
$language['advertise_error_image_format'] = 'The banner must be a PNG, JPG or WebP image.';
$language['advertise_error_image_small'] = 'The banner is too small: 200 x 50 pixels at least.';
$language['advertise_mine_title'] = 'My ads';
$language['advertise_mine_empty'] = 'You have not ordered any ad yet.';
$language['advertise_paid'] = 'Payment received. Your ad is now under review: an e-mail will tell you when it goes live.';
$language['advertise_status_unpaid'] = 'Payment not completed';
$language['advertise_status_pending'] = 'Under review';
$language['advertise_status_live'] = 'Live';
$language['advertise_status_refused'] = 'Refused';
$language['advertise_status_expired'] = 'Ended';
$language['advertise_status_cancelled'] = 'Removed';
$language['advertise_until'] = 'until';
$language['advertise_refusal_reason'] = 'Reason for refusal:';
$language['advertise_status_correction'] = 'Change requested';
$language['advertise_fix_reason'] = 'To change:';
$language['advertise_fix_button'] = 'Edit my ad';
$language['advertise_edit_title'] = 'Edit my ad';
$language['advertise_edit_lead'] = 'Your slot stays booked for you and there is nothing more to pay. Once edited, your ad goes back to review.';
$language['advertise_edit_slot'] = 'Slot:';
$language['advertise_edit_submit'] = 'Send back for review';
$language['advertise_fixed'] = 'Ad edited. It goes back to review: an e-mail will tell you when it is live.';
$language['advertise_field_image_keep'] = 'Leave this field empty to keep your current banner.';
$language['advertise_mail_admin_fixed_subject'] = 'An edited ad is waiting for your review';
$language['advertise_mail_admin_fixed_body'] = "An advertiser has just edited their ad: %s\n\nReview it here: %s";
$language['advertise_mail_admin_subject'] = 'A paid ad is waiting for your review';
$language['advertise_mail_admin_body'] = "An advertiser has just paid for an ad slot: %s\n\nReview it here: %s";
$language['advertise_mail_admin_conflict'] = "An advertiser has just paid for an ad slot: %s\n\nWarning: the payment arrived after the reservation ended, and another ad now uses this slot. Publish it when the other one ends, or refund it.\n\nReview it here: %s";
$language['advertise_promo_label'] = 'Sale';
$language['advertise_promo_ends_on'] = 'Ends on';
$language['advertise_promo_ends_in'] = 'Ends in';
$language['advertise_promo_units'] = 'd,h,min,s';
$language['advertise_struck_promo'] = 'Crossed-out price: the usual price, back when the sale ends.';
$language['advertise_struck_rate'] = 'Crossed-out price: the same period paid at the one-week rate.';
$language['advertise_error_price'] = 'Prices have just changed. Check the amount before paying.';
$language['advertise_payment_name'] = 'Ad slot: %s, %s';
$language['advertise_payment_desc'] = 'Your ad is reviewed before it goes live. The period you bought starts then. If a change is needed, you make it at no extra cost.';
$language['menuMenuheader_admin'] = 'Administration';
$language['menuMenuheader_moderation'] = 'Moderation';
$language['payment_loading_button'] = 'One moment';
$language['payment_loading'] = 'Opening the secure payment page';
$language['payment_continue'] = 'Continue';
$language['payment_item_title'] = '%s offer';
$language['homeRandom_title'] = 'Picked at random';
$language['includesFooter_pitch'] = 'Web directory, with websites sorted by category.';
$language['includesFooter_directory'] = 'Directory';
$language['includesFooter_follow'] = 'Follow the directory on social media';
$language['includesFooter_webmasters'] = 'Webmasters';
$language['includesFooter_terms'] = 'Terms of use';
$language['includesFooter_legal'] = 'Legal notice';
$language['includesFooter_about'] = 'About';
$language['llms_all_categories'] = 'All categories';
$language['llms_news'] = 'Latest websites added';
$language['llms_geo'] = 'Websites by location (countries, regions, departments)';
$language['llms_top_rank'] = 'Websites ranked by quality score, from 1 to 5 stars';
$language['llms_partners'] = 'Partners';
$language['llms_submit'] = 'Submit a website to the directory';
$language['llms_about'] = 'About: who publishes the directory and how listings are reviewed';
$language['llms_contact'] = 'Contact';
$language['llms_legal'] = 'Legal notice';
$language['llms_pages'] = 'Useful pages';
$language['llms_latest'] = 'Latest published listings';
$language['llms_sitemap'] = 'All indexed pages:';
$language['siteCategory_neighbours'] = 'Related categories';
$language['categoryList_subcategories'] = 'Subcategories';
$language['includesFooter_partners'] = 'Partners';
$language['includesFooter_guides'] = 'Guides';
$language['includesFooter_blog'] = 'Blog';
$language['includesFooter_articles'] = 'Guest articles';
$language['includesFooter_credit'] = 'Based on Arfooo, by Guillaume Hocine and Adrian Galewski.';

// Statistics, badge, verified reviews, plans and payment
$language['webmasterStats_html_title'] = 'My listing statistics';
$language['webmasterStats_arbo'] = 'Statistics';
$language['webmasterStats_kicker'] = 'Statistics and badge';
$language['webmasterStats_see_listing'] = 'See the listing';
$language['webmasterStats_not_validated'] = 'Your listing is waiting for review. The counters start as soon as it goes live.';
$language['webmasterStats_last30'] = 'Last 30 days';
$language['webmasterStats_views'] = 'Listing views';
$language['webmasterStats_views_help'] = 'Visitors who opened your listing, once a day each. Bots are not counted.';
$language['webmasterStats_clicks'] = 'Clicks to your site';
$language['webmasterStats_clicks_help'] = 'Visitors who left the directory for your site.';
$language['webmasterStats_referrals'] = 'Visitors sent';
$language['webmasterStats_referrals_help'] = 'Visitors who reached the directory from your site, through the badge or another link.';
$language['webmasterStats_alltime'] = 'Since listing';
$language['webmasterStats_views_short'] = 'views';
$language['webmasterStats_clicks_short'] = 'clicks';
$language['webmasterStats_referrals_short'] = 'visitors sent';
$language['webmasterStats_12months'] = 'Month by month';
$language['webmasterStats_chart_label'] = 'Chart of the last 12 months: views, clicks and visitors sent';
$language['webmasterStats_month'] = 'Month';
$language['webmasterStats_months'] = 'Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec';
$language['webmasterStats_badge_title'] = 'Your badge';
$language['webmasterStats_badge_intro'] = 'Copy this code and paste it into your site\'s footer. The badge links to your listing.';
$language['webmasterStats_badge_light'] = 'For a light background';
$language['webmasterStats_badge_dark'] = 'For a dark background';
$language['webmasterStats_copy'] = 'Copy the code';
$language['webmasterStats_copied'] = 'Code copied';
$language['webmasterStats_badge_why'] = 'Every visitor who clicks the badge counts in your visitors sent and moves your site up the ranking of sites that send us the most people. The badge is optional.';
$language['webmasterStats_badge_after_validation'] = 'The badge will be available as soon as your listing is approved.';
$language['badge_line1'] = 'Listed and checked on';
$language['badge_line1_directory'] = 'Listed on';
$language['badge_line1_support'] = 'I support';
$language['sf_badge_style'] = 'Badge text';
$language['sf_badge_title'] = 'Our badge on your home page';
$language['sf_badge_optional'] = 'Optional';
$language['sf_badge_lead'] = 'Place one of these badges on your site\'s home page: it shows the site is yours, and your listing moves to the front of the review queue, right after paid offers. The directory looks for it itself when you send the listing.';
$language['sf_badge_light'] = 'Light version';
$language['sf_badge_dark'] = 'Dark version';
$language['sf_badge_copy'] = 'Copy the code';
$language['sf_badge_copied'] = 'Code copied';
$language['sf_badge_check'] = 'Check my home page';
$language['sf_badge_checking'] = 'Checking...';
$language['sf_badge_found'] = 'Badge found on your home page: your listing will be reviewed first.';
$language['sf_badge_missing'] = 'Badge not found on your home page yet. You can also send the listing without it.';
$language['sf_badge_blocked'] = 'Your host blocks my verification robot. Keep the badge in place and send your listing: I will check it myself.';
$language['sf_badge_no_url'] = 'First enter your site\'s address, at the top of the form.';
$language['webmasterManage_stats'] = 'Statistics and badge';
$language['webmasterManage_change_password'] = 'Change password';
$language['webmasterManage_choose_password'] = 'Choose a password';
$language['webmasterManage_stats_note'] = 'Figures for the last 30 days. Month-by-month detail and the badge are under "Statistics and badge".';
$language['webmasterManage_empty'] = 'You have not listed any site yet.';
$language['siteDetails_comments'] = 'Reviews';
$language['siteDetails_write_comment'] = 'Write a review';
$language['siteDetails_vote_btn'] = 'Write a review';
$language['review_saved'] = 'Thank you. Your review will be published after it has been read.';
$language['review_error_login'] = 'Log in to write a review.';
$language['review_error_owner'] = 'You cannot review your own site.';
$language['review_error_done'] = 'You have already reviewed this site. One review per account.';
$language['review_error_name'] = 'Enter a first name or nickname of 40 characters at most.';
$language['review_error_rating'] = 'Choose a rating from 1 to 5 stars.';
$language['review_error_short'] = 'Your review is too short: 40 characters at least. Say what you did on this site and what you thought of it.';
$language['review_error_long'] = 'Your review is too long: 2,000 characters at most.';
$language['review_intro'] = 'Your review is tied to your account and read before it goes live. One review per site.';
$language['review_name'] = 'First name or nickname shown';
$language['review_name_help'] = 'Your email address is never shown.';
$language['review_text'] = 'Your review';
$language['review_text_help'] = '40 characters at least. Tell what you looked for, bought or read there.';
$language['review_login_needed'] = 'To write a review, log in. No account yet? You can create one in a minute on the same page.';
$language['review_login_why'] = 'One account per person: that is what stops fake reviews.';
$language['review_verified'] = 'Verified review';
$language['webmasterChooseSiteType_html_title'] = 'List my site: free and paid plans';
$language['webmasterChooseSiteType_meta_description'] = 'List your site for free, or choose a paid plan for a faster review and a better position in the directory.';
$language['webmasterChooseSiteType_arbo'] = 'Plans';
$language['webmasterChooseSiteType_h1'] = 'List my site';
$language['offer_lead'] = 'Listing is free. Paid plans get your listing reviewed faster and placed higher. Links are the same for everyone.';
$language['offer_free_name'] = 'Free';
$language['offer_validation'] = 'Reviewed within %d h';
$language['offer_validation_days'] = 'Reviewed within %d days';
$language['offer_free_pitch'] = 'A complete listing, read by a human, with the same links as the paid plans.';
$language['offer_privilege_pitch'] = 'Your listing goes first: reviewed within %1$d hours and placed ahead of free listings.';
$language['offer_privilege_pitch_nodelay'] = 'Your listing goes first and is placed ahead of free listings.';
$language['offer_vip_pitch'] = 'Everything in %3$s, plus %2$d days featured on the home page and at the top of your category.';
$language['offer_vip_pitch_nofeature'] = 'Everything in %3$s, with the VIP plan.';
$language['offer_pro_pitch'] = 'The most complete offer: everything in VIP.';
$language['offer_free_cta'] = 'List for free';
$language['offer_paid_cta'] = 'Choose %s';
$language['offer_once'] = 'one-off';
$language['offer_most_chosen'] = 'Our pick';
$language['offer_included'] = 'Included';
$language['offer_not_included'] = 'Not included';
$language['offer_row_description'] = 'Description of %s to %s characters';
$language['offer_row_description_max'] = 'Description of up to %s characters';
$language['offer_row_links'] = 'Deep links by length: 1, 2 or 3 from %s characters';
$language['offer_row_dofollow'] = 'Dofollow link, no backlink required';
$language['offer_row_lifetime'] = 'Listing editable for life';
$language['offer_row_stats'] = 'Statistics and badge';
$language['offer_row_priority'] = 'Placed ahead of free listings';
$language['offer_row_proofreading'] = 'Typos corrected by the moderator';
$language['offer_row_featured'] = 'Featured for %d days';
$language['offer_row_sensitive'] = 'Dating, chat and psychic sites accepted';
$language['offer_note_links_title'] = 'Why aren\'t links paid for?';
$language['offer_note_links'] = 'Google asks for paid links to be flagged. Here you pay for speed and position, never for the link: your link keeps the same value whatever the plan.';
$language['offer_note_refusal'] = 'Paying does not guarantee acceptance: the listing must follow the directory\'s terms.';
$language['offer_note_payment'] = 'One-off payment by card or PayPal, on the secure page of Stripe or PayPal. The directory never sees your card number.';
$language['offer_featured_badge'] = 'Featured';
$language['homeFeatured_title'] = 'Featured';
$language['homeFeatured_how'] = 'Feature my site';
$language['selectPaymentOptions_html_title'] = 'Pay for my plan';
$language['selectPaymentOptions_meta_description'] = 'Choose your plan and payment method.';
$language['selectPaymentOptions_arbo'] = 'Payment';
$language['selectPaymentOptions_h1'] = 'Pay for my plan';
$language['payment_item_name'] = '%s plan';
$language['payment_error_gateway'] = 'The payment service did not respond. Nothing was charged. Please try again in a few minutes.';
$language['payment_error_cancelled'] = 'Payment cancelled. Nothing was charged.';
$language['payment_error_unconfirmed'] = 'The service did not confirm the payment. If you were charged, write to us from the contact page.';
$language['payment_error_choice'] = 'Choose a plan and a payment method.';
$language['payment_unused'] = 'You have already paid for a plan you have not used yet.';
$language['payment_unused_continue'] = 'List my site with this plan';
$language['payment_none_available'] = 'Online payment is not open yet. You can list your site for free.';
$language['payment_step_offer'] = '1. Your plan';
$language['payment_step_method'] = '2. Payment method';
$language['payment_choose_offer'] = 'Choose your plan';
$language['payment_summary'] = 'Your order';
$language['payment_once'] = 'One-off payment, no subscription';
$language['payment_pay_with'] = 'Pay with';
$language['payment_secure'] = 'Secure payment: your bank details never go through the directory.';
$language['payment_compare'] = 'Compare plans';
$language['payment_method_card'] = 'Card';
$language['payment_method_card_desc'] = 'On Stripe\'s secure page.';
$language['payment_method_paypal_desc'] = 'With your PayPal account, or a card without an account.';
$language['payment_test_mode'] = 'Test mode: no real payment';
$language['payment_after'] = 'After paying, you come back here to fill in your listing.';
$language['payment_go'] = 'Pay and continue';

$language['webmasterManage_h1'] = 'My account';
$language['webmasterManage_arbo'] = 'My account';
$language['webmasterManage_add_website'] = 'List a site';
$language['webmasterManage_go'] = 'See the listing';

// Corrections, final refusal, automatic approval
$language['webmasterManage_refused'] = 'Not accepted';
$language['webmasterManage_to_fix'] = 'To correct';
$language['webmasterManage_fix_intro'] = 'One change and your listing can go live:';
$language['webmasterManage_fix_cta'] = 'Correct my listing';
$language['webmasterManage_refused_intro'] = 'This site cannot be published in the directory:';
$language['offer_free_pitch_checked'] = 'A complete listing, checked before publication, with the same links as the paid plans.';
$language['homeHero_fact_checked'] = 'Listings checked before publication';
$language['autoval_block_status'] = 'The listing is no longer waiting.';
$language['autoval_block_disabled'] = 'Automatic approval is off for this plan.';
$language['autoval_block_unpaid'] = 'Payment not confirmed.';
$language['autoval_block_banned'] = 'The domain is on the refused sites list.';
$language['autoval_block_duplicate'] = 'Content flagged as copied.';
$language['autoval_block_http'] = 'The site answers with HTTP error %d.';
$language['autoval_block_pending'] = 'A change is waiting for moderation.';
$language['autoval_block_quality'] = 'Description check:';

$language['rss_news_title'] = '%s: latest approved listings';
$language['rss_news_description'] = 'The sites most recently approved in the directory.';

// Refund and no-refund agreement
$language['offer_note_no_refund'] = 'The payment covers the review of your listing by the moderator: it is kept even if the listing is refused. If a correction is requested, you keep your plan and edit your listing until it is accepted.';
$language['offer_note_refund'] = 'Paying does not guarantee acceptance. If your listing is refused for good, your payment is refunded.';
$language['payment_no_refund_consent'] = 'I understand that the payment covers the review of my listing and is not refunded if the listing is refused. I ask for the review to start right away and waive my right of withdrawal once the review is done.';
$language['payment_error_consent'] = 'Tick the agreement box before paying.';
// Speed up the approval of a site already submitted (components/SpeedUp.php)
$language['speedUp_h1'] = 'Approval in under %d hours';
$language['speedUp_go'] = 'Pay';
$language['speedUp_done'] = 'Done: your site moves to the front of the queue, with an answer in under %d hours.';
$language['speedUp_unavailable'] = 'This link no longer works: it has expired, or this site is no longer waiting.';
$language['speedUp_already_validated'] = 'Good news: this site is already approved.';
$language['speedUp_manage'] = 'See my sites';
$language['refund_email_done'] = 'Your payment of %s is refunded to the payment method you used.';

$language['terms_refund_no'] = 'The payment is not refunded, including if the listing is refused. Before paying, you ask for the review to start right away and waive your right of withdrawal once the review is done (article L221-28 of the French Consumer Code).';
$language['terms_refund_yes'] = 'If your paid listing is refused for good, your payment is refunded to the payment method you used.';

// Anti-spam protection of the forms (replaces the image captcha)
$language['The anti-robot check is still running. Wait a few seconds, then send the form again.'] = 'The anti-robot check is still running. Wait a few seconds, then send the form again.';
$language['Disposable email addresses are not accepted. Please use your usual address.'] = 'Disposable email addresses are not accepted. Please use your usual address.';
$language['Your message could not be sent. Please try again later.'] = 'Your message could not be sent: the directory cannot send its emails right now. Please try again later.';
$language['contact_saved_not_sent'] = 'Your message could not be sent by email: the directory cannot send its emails right now. A copy is kept on the directory for its administrator, and your text stays in the form if you want to try again later.';
$language['javascript_config_email_not_acceptable'] = 'This address cannot be used: it already has an account, it is banned, or it is a disposable address.';
$language['infoUseCondition_antispam_title'] = 'Protection against bots';
$language['infoUseCondition_antispam_text'] = 'To protect its forms against bots, this site uses Cloudflare Turnstile. When you open a form, Cloudflare receives technical information about your browser, including your IP address, to check that you are not a bot. Details are in the';
$language['infoUseCondition_antispam_link'] = 'Turnstile Privacy Addendum';

// Textes demandés par leur phrase anglaise (menus, flux RSS, photos, e-mail du mot de passe oublié)
$language['Members area management'] = 'Webmaster area';
$language['Change password'] = 'Change password';
$language['Keywords'] = 'Keywords';
$language['Keywords, starting with'] = 'Keywords starting with';
$language['Category'] = 'Category';
$language['Site'] = 'Site';
$language['Alt text has been updated'] = 'Alternative text saved';
$language['You can go in your administration for further informations.'] = ' Details are in the administration.';

// Textes des scripts (fenêtres de message, boutons, contrôles de saisie), servis par /javascript/config
$language['javascript_config_new_password_sent'] = 'An email has just been sent to your address. It contains a link, valid for one hour, to choose a new password.';
$language['javascript_config_please_enter_your_name'] = 'Enter your name';
$language['javascript_config_button_ok'] = 'OK';
$language['javascript_config_button_cancel'] = 'Cancel';
$language['javascript_config_button_yes'] = 'Yes';
$language['javascript_config_changes_saved'] = 'Changes saved';
$language['javascript_config_change_saved'] = 'Change saved';
$language['javascript_config_confirm_delete'] = 'Do you confirm the deletion?';
$language['javascript_config_please_enter_keyword'] = 'Enter a keyword';
$language['javascript_config_keyword_exists'] = 'This keyword already exists';

// Claiming a listing added by the directory (12/2026, components/SiteClaim.php)
$language['claim_banner_title'] = 'Is this your website?';
$language['claim_banner_text'] = 'This listing was added by the directory. Claim it to edit it, add your details and get a followed link to your website.';
$language['claim_banner_button'] = 'Claim this listing';
$language['claim_badge'] = 'Unclaimed listing';
$language['claim_html_title'] = 'Claim a listing';
$language['claim_arbo'] = 'Claim a listing';
$language['claim_kicker'] = 'Claim this listing';
$language['claim_intro'] = 'Prove that this website is yours with one of the three methods below. The code shown only works for this listing and your account. Once the proof is found, the listing moves to your account and you can edit it.';
$language['claim_meta_title'] = '1. A tag on your home page';
$language['claim_meta_text'] = 'Copy this line into the &lt;head&gt; section of your home page, publish the page, then click Check. You can remove it afterwards.';
$language['claim_file_title'] = '2. A file at the root of your website';
$language['claim_file_text'] = 'Create a file named %s at the root of your website containing the code below, then click Check.';
$language['claim_email_title'] = '3. An email to an address on your domain';
$language['claim_email_text'] = 'Enter an address ending in %s. We send it a link, valid for 48 hours: click it while logged in to this account.';
$language['claim_email_label'] = 'Email address on your domain';
$language['claim_email_send'] = 'Send me the link';
$language['claim_check'] = 'Check';
$language['claim_help'] = 'A problem, or no access to your website? Write to us through the Contact page with the address of the listing.';
$language['claim_r_notfound'] = 'The proof was not found on your website. Check that the page or file is online (a cache can delay the update by a few minutes), then try again.';
$language['claim_r_badEmail'] = 'This address cannot be used: it must end in %s.';
$language['claim_r_sent'] = 'Link sent. Open the email and click the link while logged in to this account. Check your spam folder too.';
$language['claim_r_notSent'] = 'The email could not be sent. Try again in a few minutes, or use the tag or the file.';
$language['claim_done'] = 'Done: this listing is now on your account, and its link to your website is followed.';
$language['claim_done_edit'] = 'Complete my listing';
$language['claim_email_subject'] = 'Claim of the listing %s';
$language['claim_email_body'] = 'Someone asked to claim the listing "%s" with this address. If it was you, click the link below within %d hours while logged in to the account that made the request.';
$language['claim_email_button'] = 'Confirm that this website is mine';
$language['claim_email_ignore'] = 'Not you? Ignore this message: nothing changes without this click.';
$language['claim_admin_subject'] = 'Listing claimed: %s';
$language['claim_admin_body'] = 'The listing "%s" (%s) has just been claimed by the account %s, proof: %s. Its link is now followed.';
$language['claim_admin_link'] = 'Open the administration';
$language['claim_method_meta'] = 'tag on the home page';
$language['claim_method_file'] = 'file at the root of the website';
$language['claim_method_email'] = 'link received at an address on the domain';

if ($languageName == 'English')
{
	foreach ($language as $key => $val)
	{
		if ($val == '')
			$language[$key] = $key;
	}
}
?>