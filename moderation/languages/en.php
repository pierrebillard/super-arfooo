<?php
/**
 * Super Arfooo - textes de la modération, en anglais (Super Webmaster, licence Creative Commons BY 4.0).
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


/* Moderation Texts */

// all
// Deux-points entre un libellé et sa valeur (espace avant en français, pas en anglais)
$language['punct_colon'] = ': ';
$language['Management'] = 'Actions';
$language['button_save'] = 'Save';
$language['button_delete'] = 'Delete';
$language['link_edit'] = 'Edit';
$language['link_delete'] = 'Delete';
$language['On'] = 'On';
$language['Off'] = 'Off';
$language['Yes'] = 'Yes';
$language['No'] = 'No';
$language['The site was successfully submitted.'] = 'The site has been saved.';
$language['Root'] = 'Root';
$language['Do you really want to delete it?'] = 'Do you confirm the deletion?';


//// --> template/templateName/includes/
// footer.tpl & footerLogin.tpl
$language['includesFooter_powered'] = 'Powered by';
$language['includesFooter_by'] = 'by Pierre Billard';
$language['includesFooter_free'] = 'free and open source, licensed under';
$language['includesFooter_license_url'] = 'https://creativecommons.org/licenses/by/4.0/';
$language['includesFooter_forum'] = 'Directory owners forum';
$language['adminBrand_by'] = 'by';
$language['adminBrand_view_site'] = 'View the directory';
$language['adminBrand_area'] = 'Moderation';
$language['sites in wait'] = 'site(s) waiting';
$language['includesFooter_generatedIn'] = 'Page generated in';
$language['includesFooter_queries'] = 'SQL queries';   

// header.tpl
$language['includesHeader_language'] = 'en';

// pageNavigation.tpl
$language['includesPageNavigation_pages'] = 'Pages';


//// --> template/templateName/main/
// changePassword.tpl
$language['moderation404_html_title'] = 'Item not found';
$language['moderation404_h1'] = 'This item does not exist or no longer exists';
$language['moderation404_desc'] = 'The listing or page you asked for may have been deleted or already handled, or the link is out of date.';
$language['moderation404_back'] = 'Back to moderation';
$language['mainChangePassword_html_title'] = 'Change your password';
$language['mainChangePassword_meta_description'] = 'Choose a new password for your moderator account.';
$language['mainChangePassword_arbo'] = 'Password';
$language['mainChangePassword_h1'] = 'Change your password';
$language['mainChangePassword_new_pass'] = 'New password';
$language['mainChangePassword_repeat_new_pass'] = 'New password, a second time';
$language['mainChangePassword_current_pass'] = 'Current password';
$language['mainChangePassword_saved'] = 'Your password has been changed.';
$language['mainChangePassword_wrong'] = 'The current password is not correct. Nothing was changed.';
$language['mainChangePassword_mismatch'] = 'The two entries of the new password do not match. Nothing was changed.';
$language['mainChangePassword_empty'] = 'Enter a new password.';

// LogIn.tpl
$language['mainLogIn_html_title'] = 'Log in to moderation';
$language['mainLogIn_login'] = 'Email address';
$language['mainLogIn_pass'] = 'Password';
$language['mainLogIn_button_login'] = 'Log in';
$language['mainLogIn_forgot_pass'] = 'Forgot your password?';
$language['mainLogIn_error'] = 'Wrong email or password.';

// site/edit.tpl: image buttons
$language['siteEdit_add_an_image'] = 'Add an image';
$language['siteEdit_upload_another_thumbs'] = 'Upload another image';

// extraField/itemForm.tpl
$language['extraFieldItemForm_select_option'] = 'Select an option';
$language['extraFieldItemForm_url'] = 'URL';
$language['extraFieldItemForm_anchor_text'] = 'Anchor text';
$language['extraFieldItemForm_file'] = 'File';
$language['extraFieldItemForm_file_title'] = 'File Title';

// lostPassword.tpl
$language['lostPassword_html_title'] = 'Forgotten password';
$language['lostPassword_desc'] = 'Enter the email address of your account: we will send a link to choose a new password.';
$language['lostPassword_email'] = 'Email address';
$language['lostPassword_button'] = 'Get the link';
$language['lostPassword_sent'] = 'If this address belongs to an account, an email has just been sent. It contains a link, valid for one hour, to choose a new password.';
$language['lostPassword_failed'] = 'The email could not be sent: the directory cannot send its messages. Your password has not changed.';
$language['Choose a new password'] = 'Choose a new password';
$language['A new password was requested for your account. Open this link to choose it:'] = 'A new password was requested for your account. Open this link to choose it:';
$language['This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.'] = 'This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.';


//// --> template/templateName/memu/
// /menuheader/menuheader.tpl
$language['menuMenuHeader_directory'] = 'Directory';
$language['menuMenuHeader_users'] = 'Users';

// /menuleft/menuleftIndex.tpl
$language['menuLeftIndex_site_cat'] = 'Websites and categories';
$language['menuLeftIndex_pending'] = 'Pending websites';

// /menuleft/menuleftUsers.tpl
$language['menuLeftUsers_users'] = 'Users';
$language['menuLeftUsers_change_pass'] = 'Change password';

// /menuleft/login.tpl
$language['menuLeftLogIn_login'] = 'Logged in as';
$language['menuLeftLogIn_logout'] = 'Log out';


//// --> template/templateName/site/
// edit.tpl
$language['siteEdit_html_title'] = 'Edit listing';
$language['siteEdit_h1'] = 'Edit listing';
$language['siteEdit_cat'] = 'Categories';
$language['siteEdit_images'] = 'Photos';
$language['siteEdit_add_images'] = 'Add photos';
$language['siteEdit_general_information'] = 'About the site';
$language['siteEdit_language_site'] = 'Website language';
$language['siteEdit_select_language_site'] = 'Choose the site\'s language';
$language['siteEdit_webmaster_email'] = 'Webmaster\'s email address';
$language['siteEdit_webmaster_contact'] = 'Write to the webmaster';
$language['siteEdit_webmaster_name'] = 'Webmaster name';
$language['siteEdit_website_title'] = 'Website title';
$language['siteEdit_website_url'] = 'Site address';
$language['siteEdit_button_metas'] = 'Fill in from the site';
$language['siteEdit_display_website'] = 'View site';
$language['siteEdit_rss_feed_title'] = 'RSS feed title';
$language['siteEdit_rss_feed_url'] = 'RSS feed address';
$language['siteEdit_display_rss_feed'] = 'View RSS feed';
$language['siteEdit_backlink_url'] = 'Address of the page carrying the backlink';
$language['siteEdit_website_desc'] = 'Description';
$language['siteEdit_additional_fields'] = 'Additional fields';
$language['siteEdit_select_keywords'] = 'Choose the keywords';
$language['siteEdit_select_keyword'] = 'Choose a keyword';
$language['siteEdit_keyword'] = 'Keyword';
$language['siteEdit_company_info'] = 'Company information (address, phone, opening hours)';
$language['siteEdit_adress'] = 'Address';
$language['siteEdit_display_google_maps'] = 'Show on the map';
$language['siteEdit_postal_code'] = 'Postcode';
$language['siteEdit_city'] = 'City';
$language['siteEdit_country'] = 'Country';
$language['siteEdit_phone'] = 'Phone';
$language['siteEdit_fax'] = 'Fax';
$language['siteEdit_other_settings'] = 'Listing figures and settings';
$language['siteEdit_guest_posts'] = 'Open to guest posts';
$language['siteEdit_for_sale'] = 'Website for sale soon';
$language['siteEdit_search_partner'] = 'Open to partnerships';
$language['siteEdit_hits_numbers'] = 'Number of clicks';
$language['siteEdit_rating_number'] = 'Number of ratings';
$language['siteEdit_rating_average'] = 'Average rating';
$language['siteEdit_visitors_sent'] = 'Visitors this site sent us';
$language['siteEdit_website_problem'] = 'The website has a problem';
$language['siteEdit_websiste_status'] = 'Status';
$language['siteEdit_websiste_approved'] = 'Approved';
$language['siteEdit_websiste_pending'] = 'Pending';
$language['siteEdit_websiste_banned'] = 'Banned';
$language['siteEdit_website_priority'] = 'Priority';
$language['siteEdit_website_payment_detail'] = 'Detail';
$language['siteEdit_payment_free'] = 'Free';
$language['siteEdit_payment_premium'] = 'Paid offer';
$language['siteEdit_payment_status'] = 'Payment status';
$language['siteEdit_payment_status_pending'] = 'Pending';
$language['siteEdit_payment_status_denied'] = 'Denied';
$language['siteEdit_payment_status_paid'] = 'Paid';
$language['siteEdit_webmaster_IP'] = 'IP address';
$language['siteEdit_thumbs'] = 'Thumbnail';
$language['siteEdit_update_thumbs'] = 'Take a new screenshot of the site';
$language['siteEdit_delete_thumbs'] = 'Delete the screenshot and show the site\'s ascreen.jpg image';
$language['siteEdit_delete_ascreen'] = 'Delete the ascreen.jpg image and show the screenshot';
$language['siteEdit_checking_website'] = 'Checking the site...';
$language['siteEdit_delete_image'] = 'Delete this photo?';
$language['siteEdit_website_comments'] = 'Reviews of this site';
$language['siteEdit_th_comments'] = 'Reviews';
$language['siteEdit_th_users'] = 'Users';
$language['siteEdit_th_date'] = 'Date';
$language['siteEdit_th_ip'] = 'IP address';
$language['siteEdit_th_validated'] = 'Validated';
$language['siteEdit_ad_website_detail'] = 'Advertisement on the site\'s listing';

// waiting.tpl
$language['siteWaiting_html_title'] = 'Pending websites';
$language['siteWaiting_h1'] = 'Pending websites';
$language['siteWaiting_edit_website'] = 'Edit listing';
$language['siteWaiting_description'] = 'Description';
$language['siteWaiting_rss_feed'] = 'RSS feed';
$language['siteWaiting_keywords'] = 'Keywords';
$language['siteWaiting_cat'] = 'Category';
$language['siteWaiting_suggest_cat'] = 'Categories suggested by the webmaster';
$language['siteWaiting_suggest_key'] = 'Keywords suggested by the webmaster';
$language['siteWaiting_backlink'] = 'Backlink';
$language['siteWaiting_payment_detail'] = 'Details';
$language['siteWaiting_payment_free'] = 'Free';
$language['siteWaiting_payment_premium'] = 'Paid offer';
$language['siteWaiting_payment_status'] = 'Payment status';
$language['siteWaiting_payment_pending'] = 'Pending';
$language['siteWaiting_payment_denied'] = 'Denied';
$language['siteWaiting_payment_paid'] = 'Paid';
$language['siteWaiting_email_confirmed'] = 'Email address confirmed';
$language['siteWaiting_select_email'] = 'Message to send to the webmaster';
$language['siteWaiting_email_default'] = 'Default message';
$language['siteWaiting_email_custo'] = 'Custom message';
$language['siteWaiting_predefined_email'] = 'Template message';
$language['siteWaiting_select_customized_email'] = 'Choose a template message if needed';
$language['siteWaiting_subject'] = 'Subject';
$language['siteWaiting_message'] = 'Message';
$language['siteWaiting_validate'] = 'Approve';
$language['siteWaiting_button_check'] = 'Check all';
$language['siteWaiting_button_ok'] = 'OK';

/* Moderation Texts END */
	
/*foreach ($language as $key => $val)
{
	$language[$key] = str_replace("'", "`",$val);
} */


// Liens profonds (deep links)
$language['quality_alert_title'] = 'To check before validation';
$language['quality_note_copy_homepage'] = '%d %% of the description appears word for word on the submitted website (homepage or given page).';
$language['quality_note_copy_site'] = '%d %% of the description appears in listing no. %d of the directory.';
$language['quality_note_placeholder'] = 'The text contains an unfilled template, e.g. [Company name].';
$language['quality_note_assistant'] = 'The text contains an AI assistant phrase copied as is.';
$language['quality_note_markdown'] = 'The text contains leftover Markdown formatting (**, #, list dashes).';
$language['quality_note_emoji'] = 'The text contains emoji.';
$language['quality_note_cliches'] = 'The text piles up empty phrases (%d found).';
$language['quality_note_no_facts'] = 'The text contains no figures: no year, price or quantity.';
$language['quality_note_repetitive'] = 'The vocabulary is very repetitive.';
$language['quality_note_country_tld'] = 'Address in .%s: domain of a country the directory does not accept.';
$language['quality_note_country_phone'] = 'Phone number in %s: calling code of a country the directory does not accept.';
$language['quality_note_country_name'] = '"%s" appears in the title or the description: a country the directory does not accept.';
$language['siteEdit_siret'] = 'SIRET';
$language['siteEdit_area_served'] = 'Service area';
$language['siteEdit_no_public_address'] = 'Address open to the public';
$language['siteEdit_no_public_address_label'] = 'No address open to the public (online, or at the clients\' premises): the GEO section does not count in the score';
$language['siteEdit_price_range'] = 'Indicative prices';
$language['siret_error_format'] = 'This SIRET is not valid: it must have 14 digits.';
$language['siteEdit_seo_title'] = 'Title for search engines';
$language['siteEdit_seo_title_help'] = 'It replaces the listing title in the browser tab and in Google results. Leave empty to keep the listing title. 60 characters are enough.';
$language['siteEdit_company_name'] = 'Company name';
$language['siteEdit_short_desc'] = 'Short presentation (lead)';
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

// Paid plan deadlines
$language['siteWaiting_deadline'] = 'Review before';

// Corrections and final refusal
$language['siteWaiting_correction'] = 'Ask for a correction';
$language['siteWaiting_refuse_final'] = 'Final refusal';
$language['siteWaiting_reason'] = 'Reason sent to the webmaster (required for a correction or a final refusal)';
$language['siteWaiting_reason_placeholder'] = 'Example: the description copies your home page, please rewrite it in your own words.';
$language['siteWaiting_missing_reason'] = 'Listings not processed: write the reason before asking for a correction or refusing.';
$language['siteWaiting_corrections_pending'] = 'Listings waiting for the webmaster\'s correction';
$language['siteWaiting_auto_at'] = 'Automatic approval planned on';
$language['siteWaiting_auto_blocked'] = 'Automatic approval blocked:';
$language['siteWaiting_badge_blocked'] = 'Check blocked by the site host.';
$language['siteWaiting_badge_blocked_help'] = 'The site refuses the directory robot: its home page could not be read to look for the badge. Open it; if the badge is there, confirm it below, and the listing moves ahead of the free listings and is approved automatically sooner.';
$language['siteWaiting_badge_confirm'] = 'I checked the badge';
$language['siteWaiting_select'] = 'Select this listing';
$language['siteWaiting_received'] = 'received on';
$language['siteWaiting_offer'] = 'Offer';
$language['siteWaiting_open_site'] = 'Open the website';
$language['siteWaiting_read_more'] = 'Read the whole description';
$language['siteWaiting_read_less'] = 'Collapse the description';
$language['siteWaiting_reason_toggle'] = 'Reason and email to the webmaster';
$language['siteWaiting_need_reason'] = 'Write the reason first: the webmaster receives it with the correction request or the refusal.';
$language['siteWaiting_selected'] = 'selected';
$language['siteWaiting_bulk'] = 'For the selected listings:';
$language['siteWaiting_bulk_apply'] = 'Apply';
$language['siteWaiting_empty'] = 'No listing waiting. New submissions will appear here.';

if ($languageName == 'English')
{
	foreach ($language as $key => $val)
	{
		if ($val == '')       
			$language[$key] = $key;
	}
}
?>