<?php
/**
 * Super Arfooo - textes de l'administration, en anglais (Super Webmaster, licence Creative Commons BY 4.0).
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


/* Admin Texts */

// all
// Deux-points entre un libellé et sa valeur (espace avant en français, pas en anglais)
$language['punct_colon'] = ': ';
$language['Management'] = 'Management';
$language['Do you really want to delete it?'] = 'Do you confirm the deletion?';
$language['button_save'] = 'Save';
$language['button_delete'] = 'Delete';
$language['button_create'] = 'Create';
$language['button_edit'] = 'Edit';
$language['button_start'] = 'Start';
$language['button_pause'] = 'Pause';
$language['button_resume'] = 'Resume';
$language['button_stop'] = 'Stop';
$language['link_edit'] = 'Edit';
$language['link_delete'] = 'Delete';
$language['link_save'] = 'Save';
$language['link_ban'] = 'Ban';
$language['link_unban'] = 'D�bannir';
$language['Website'] = 'Website';
$language['Websites'] = 'Websites';
$language['On'] = 'On';
$language['Off'] = 'Off';
$language['Yes'] = 'Yes';
$language['No'] = 'No';
$language['The site was successfully submitted.'] = 'The site has been saved.';
$language['HEADER - BANNER'] = 'HEADER AND BANNER';
$language['HORIZONTAL MENU'] = 'HORIZONTAL MENU';
$language['Left menu'] = 'Left menu';
$language['Right menu'] = 'Right menu';
$language['Root'] = 'Root';
$language['FOOTER'] = 'FOOTER';
$language['adCriteria_none'] = 'No ad';


//// --> template/templateName/ad/
// editCriteria.tpl
$language['adEditCriteria_html_title'] = 'Advertising: edit a criterion';
$language['adEditCriteria_h1'] = 'Advertising: edit a criterion';
$language['adEditCriteria_criteria_name'] = 'Criterion name';
$language['adEditCriteria_form_title1'] = 'HTML and JavaScript code';
$language['adEditCriteria_form_desc1'] = 'The code given by your ad network, with the HTML around it if needed.';

// in.tpl
$language['adIn_html_title'] = 'Advertising on the page';
$language['adIn_h1'] = 'Advertising on the page';
$language['adIn_h2'] = 'Slots on the page';
$language['adPageName_news'] = 'New sites';
$language['adPageName_topHits'] = 'Most visited';
$language['adPageName_topNotes'] = 'Top rated';
$language['adPageName_topRank'] = 'Top quality';
$language['adPageName_topReferrers'] = 'Top referrers';
$language['adPageName_search'] = 'Search results';
$language['adPageName_contact'] = 'Contact';
$language['adPageName_error404'] = 'Not found (404)';
$language['adPageName_allcategories'] = 'All categories';
$language['adIn_activate'] = 'Show advertising';

// index.tpl
$language['adIndex_html_title'] = 'Advertisement';
$language['adIndex_h1'] = 'Advertisement';
$language['adIndex_desc1'] = 'From here, you set the advertising of these pages:';
$language['adIndex_desc2'] = 'home, new sites, keywords (word list and site list), rankings, search results.';
$language['adIndex_desc3'] = 'The advertising of a category, a site or a keyword is set on its own page.';
$language['adIndex_h2'] = 'Existing criteria';
$language['adIndex_criteria_name'] = 'Criterion name';
$language['adIndex_form_title1'] = 'HTML and JavaScript code';
$language['adIndex_form_desc1'] = 'The code given by your ad network, with the HTML around it if needed.';
$language['adIndex_h2_create'] = 'Create a criterion';


//// --> template/templateName/ad/pages/
// all
$language['adPagesAll_activate_ad'] = 'Show advertising';

// index.tpl
$language['adPagesIndex_html_title'] = 'Advertising on the home page';
$language['adPagesIndex_h1'] = 'Advertising on the home page';
$language['adPagesIndex_h2'] = 'Home page slots';
$language['adPagesIndex_directory_title'] = 'Directory title';
$language['adPagesIndex_category'] = 'Category';
$language['adPagesIndex_random_websites'] = 'Randomly picked sites';
$language['adPagesIndex_directory_description'] = 'Directory description';

// predefineCategory.tpl
$language['predefineCategory_html_title'] = 'Default advertising in categories';
$language['predefineCategory_h1'] = 'Default advertising in categories';
$language['predefineCategory_desc1'] = 'This setting fixes the ad position for all categories at once.';
$language['predefineCategory_desc2'] = 'Switch it on: advertising will show in all categories, including those you create later.';
$language['predefineCategory_desc3'] = 'For a category that needs something else, open it: you can move the advertising there or turn it off.';
$language['predefineCategory_desc4'] = 'If this setting is on for categories and for sites, turning it off in one category also turns advertising off on the listings of all its sites.';
$language['predefineCategory_desc5'] = 'This is the quickest way to remove advertising from topics some ad networks refuse, such as gambling or adult sites.';
$language['predefineCategory_category'] = 'Category';
$language['predefineCategory_category_description'] = 'Introductory text of the category, if any';

// predefineKeyword.tpl
$language['predefineKeyword_html_title'] = 'Default advertising in keywords';
$language['predefineKeyword_h1'] = 'Default advertising in keywords';
$language['predefineKeyword_websites_list'] = 'Site list';
$language['predefineKeyword_desc1'] = 'This setting fixes the ad position for all keywords at once, on the word list as well as the site list.';
$language['predefineKeyword_desc2'] = 'Switch it on: advertising will show for all keywords, including those you create later.';
$language['predefineKeyword_desc3'] = 'For a keyword that needs something else, open it: you can move the advertising there or turn it off.';
$language['predefineKeyword_desc4'] = 'This is the quickest way to remove advertising from topics some ad networks refuse, such as gambling or adult sites.';
$language['predefineKeyword_keywords'] = 'Keywords';
$language['predefineKeyword_words_list'] = 'Word list';

// predefineSite.tpl
$language['predefineSite_html_title'] = 'Default advertising on site listings';
$language['predefineSite_h1'] = 'Default advertising on site listings';
$language['predefineSite_desc1'] = 'This setting fixes the ad position for all listings at once.';
$language['predefineSite_desc2'] = 'Switch it on: advertising will show on all listings, including those of sites added later.';
$language['predefineSite_desc3'] = 'For a site that needs something else, open its listing: you can move the advertising there or turn it off.';
$language['predefineSite_desc4'] = 'If this setting is on for categories and for sites, turning it off in one category also turns advertising off on the listings of all its sites.';
$language['predefineSite_desc5'] = 'This is the quickest way to remove advertising from topics some ad networks refuse, such as gambling or adult sites.';
$language['predefineSite_website_title'] = 'Site title';
$language['predefineSite_website_info'] = 'About the site';
$language['predefineSite_website_rss'] = 'Site RSS feed';
$language['predefineSite_google'] = 'Site quality indicators';
$language['predefineSite_company'] = 'Company details';
$language['predefineSite_category'] = 'Sites in the same category';

// predefineTag.tpl
$language['predefineTag_html_title'] = 'Default advertising on tag pages';
$language['predefineTag_h1'] = 'Default advertising on tag pages';
$language['predefineTag_desc1'] = 'This setting fixes the ad position for all tags at once.';
$language['predefineTag_desc2'] = 'Switch it on: advertising will show for all tags, including those that appear later.';
$language['predefineTag_desc3'] = 'For a tag that needs something else, open it: you can move the advertising there or turn it off.';
$language['predefineTag_desc4'] = 'This is the quickest way to remove advertising from topics some ad networks refuse, such as gambling or adult sites.';
$language['predefineTag_tags'] = 'Tags';
$language['predefineTag_tag_name'] = 'Tag name';


//// --> template/templateName/campaign/
// filter.tpl
$language['campaignFilter_html_title'] = 'Track your campaigns (emails and others)';
$language['campaignFilter_arbo'] = 'Campaign tracking';
$language['campaignFilter_h1'] = 'Track your campaigns (emails and others)';
$language['campaignFilter_desc1'] = 'The directory\'s addresses already accept tracking parameters (utm_source, gclid, fbclid...): a page called with them opens normally.';
$language['campaignFilter_desc2'] = 'So there is nothing to declare here. This page comes from the old Arfooo and will be removed.';
$language['campaignFilter_desc3'] = 'Careful: the directory adds the question mark itself.';
$language['campaignFilter_desc4'] = 'So never write a question mark at the start of a filter.';
$language['campaignFilter_desc5'] = 'Example:';
$language['campaignFilter_desc6'] = 'Accepted filter: utm_source=newsletter&utm_medium=email&utm_campaign=newsletter777';
$language['campaignFilter_desc7'] = 'Rejected filter: ?utm_source=newsletter&utm_medium=email&utm_campaign=newsletter777';
$language['campaignFilter_add_filters'] = 'Add filters';
$language['campaignFilter_remove_filters'] = 'Remove filters';
$language['campaignFilter_filters'] = 'Filters';
$language['campaignFilter_add'] = 'Add';
$language['campaignFilter_remove'] = 'Remove';


//// --> template/templateName/category/
// edit.tpl
$language['categoryEdit_html_title'] = 'Edit category';
$language['categoryEdit_h1'] = 'Edit category';
$language['categoryEdit_parent_category'] = 'Parent category';
$language['categoryEdit_category_name'] = 'Category name';
$language['categoryEdit_category_name_en'] = 'English category name';
$language['categoryEdit_category_title'] = 'Page title (title tag, optional)';
$language['categoryEdit_nav'] = 'Name in the breadcrumb (optional)';
$language['categoryEdit_tag_h1'] = 'Title shown on the page, &lt;h1&gt; tag (optional)';
$language['categoryEdit_meta'] = 'Page description (meta description, optional)';
$language['categoryEdit_possible_sub'] = 'Submissions allowed in this category';
$language['categoryEdit_forbidden'] = 'Category hidden from lists';
$language['categoryEdit_forbidden_desc'] = 'Its sites do not appear in rankings, new sites, search or the random pick on the home page.';
$language['categoryEdit_category_image'] = 'Category Image';
$language['categoryEdit_category_image_desc'] = 'The image shown beside the category name.';
$language['categoryEdit_text_description'] = 'Introductory text for the category (optional)';
$language['categoryEdit_text_description_desc'] = 'A text specific to the category gives search engines more than a list of links. It appears under the title; what you write after a [suite] line appears under the list of sites.';
$language['categoryEdit_add_new_fields'] = 'Add a field';
$language['categoryEdit_field_name'] = 'Field name';
$language['categoryEdit_select_type_field'] = 'Field type';
$language['categoryEdit_type_text'] = 'Short text';
$language['categoryEdit_type_textarea'] = 'Long text';
$language['categoryEdit_type_radio'] = 'Single choice (buttons)';
$language['categoryEdit_type_check'] = 'Checkboxes';
$language['categoryEdit_type_select'] = 'Drop-down list';
$language['categoryEdit_type_range'] = 'Range';
$language['categoryEdit_type_url'] = 'URL';
$language['categoryEdit_type_file'] = 'File';
$language['categoryEdit_mandatory_field'] = 'Required field';
$language['categoryEdit_suffix'] = 'Suffix (optional)';
$language['categoryEdit_anchor'] = 'Link text';
$language['categoryEdit_nofollow'] = 'Nofollow';
$language['categoryEdit_extensions'] = 'Accepted file types';
$language['categoryEdit_extensions_desc'] = 'Accepted extensions, separated by commas. Example: odt, pdf, txt, doc, xls, zip';
$language['categoryEdit_maxSize'] = 'Maximum size';
$language['categoryEdit_maxSize_desc'] = 'Maximum file size, in KB';
$language['categoryEdit_field_description'] = 'Help shown for this field (optional)';
$language['categoryEdit_field_description_desc'] = 'It appears when the mouse passes over the icon beside the field.';
$language['categoryEdit_add_new_option'] = 'Add an option';
$language['categoryEdit_quick_add'] = 'Quick Add';
$language['categoryEdit_quick_add_desc'] = 'To enter many options at once: one option per line, then the Add button, before creating the field.';
$language['categoryEdit_button_add'] = 'Add';
$language['categoryEdit_option'] = 'Option';
$language['categoryEdit_button_create_field'] = 'Create field';
$language['categoryEdit_organization'] = 'Field order and presence in search';
$language['categoryEdit_th_name'] = 'Name';
$language['categoryEdit_th_type'] = 'Type';
$language['categoryEdit_th_desc'] = 'Description';
$language['categoryEdit_th_search'] = 'In advanced search';
$language['categoryEdit_th_mandatory'] = 'Required';
$language['categoryEdit_th_management'] = 'Actions';

// index.tpl
$language['categoryIndex_html_title'] = 'Categories and sites';
$language['categoryIndex_h1'] = 'Categories and sites';
$language['categoryIndex_th_categories'] = 'Category name';
$language['categoryIndex_th_sub'] = 'Submissions allowed';
$language['categoryIndex_th_management'] = 'Actions';
$language['categoryIndex_create_category'] = 'Create a category';
$language['categoryIndex_create_subcategory_in'] = 'Create a subcategory in';
$language['categoryIndex_websites_in_category'] = 'Sites in the category';
$language['categoryIndex_th_websites'] = 'Site title';
$language['categoryIndex_th_banned'] = 'Site banned';
$language['categoryIndex_th_backlink'] = 'Backlink';
$language['categoryIndex_add_website_in'] = 'Add a site in';
$language['categoryIndex_general_information'] = 'About the site';
$language['categoryIndex_website_language'] = 'Website language';
$language['categoryIndex_select_website_language'] = 'Choose the site\'s language';
$language['categoryIndex_webmaster'] = 'Webmaster';
$language['categoryIndex_admin'] = 'Administrator';
$language['categoryIndex_name'] = 'Name';
$language['categoryIndex_email'] = 'Email address';
$language['categoryIndex_website_title'] = 'Website title';
$language['categoryIndex_website_adress'] = 'Site address';
$language['categoryIndex_button_metas'] = 'Fill in from the site';
$language['categoryIndex_rss_feed_title'] = 'RSS feed title';
$language['categoryIndex_rss_feed_url'] = 'RSS feed address';
$language['categoryIndex_backlink_adress'] = 'Address of the page carrying the backlink';
$language['categoryIndex_website_description'] = 'Description';
$language['categoryIndex_website_description_html_text'] = 'Plain text';
$language['categoryIndex_website_description_html_admin'] = 'HTML (administrator)';
$language['categoryIndex_website_description_characters'] = 'characters';
$language['categoryIndex_photos'] = 'Photos';
$language['categoryIndex_add_photos'] = 'Add photos';
$language['categoryIndex_new_fields'] = 'Additional fields';
$language['categoryIndex_keywords'] = 'Keywords';
$language['categoryIndex_keyword'] = 'Keyword';
$language['categoryIndex_select_keyword'] = 'Choose a keyword';
$language['categoryIndex_company_information'] = 'Company details';
$language['categoryIndex_adress'] = 'Address';
$language['categoryIndex_postal_code'] = 'Postcode';
$language['categoryIndex_city'] = 'City';
$language['categoryIndex_country'] = 'Country';
$language['categoryIndex_phone'] = 'Phone';
$language['categoryIndex_fax'] = 'Fax';
$language['categoryIndex_others_info'] = 'Other listing settings';
$language['categoryIndex_priority'] = 'Priority rank';
$language['categoryIndex_checking'] = 'Checking the site...';
$language['categoryIndex_advertisement_in'] = 'Advertisement in';
$language['categoryIndex_predefine_ad'] = 'Set the ad position here';
$language['categoryIndex_predefine_ad_desc1'] = 'If you tick this option, ads are switched on automatically.';
$language['categoryIndex_predefine_ad_desc2'] = 'They are shown in the category and on listings according to your settings.';
$language['categoryIndex_category_name'] = 'Category name';
$language['categoryIndex_category'] = 'Category';
$language['categoryIndex_category_description'] = 'Introductory text of the category, if any';
$language['categoryIndex_h2_predefine_in'] = 'Ad position on the listings of sites in the category';
$language['categoryIndex_predefine_position_ad'] = 'Set the ad position here';
$language['categoryIndex_predefine_position_desc1'] = 'If you tick this option, ads are switched on automatically.';
$language['categoryIndex_predefine_position_desc2'] = 'One setting applies to all listings in the category. Handy for giving a particular category (adult sites, casinos...) to a specialised ad network.';
$language['categoryIndex_h2_predefine'] = 'Ad position on site listings';


//// --> template/templateName/comment/
// index.tpl
$language['commentIndex_html_title'] = 'Visitor reviews';
$language['commentIndex_h1'] = 'Visitor reviews';
$language['commentIndex_validated'] = 'Published reviews';
$language['commentIndex_not_validated'] = 'Pending reviews';
$language['commentIndex_th_comment'] = 'Review';
$language['commentIndex_th_website'] = 'Website';
$language['commentIndex_th_user'] = 'Author';
$language['commentIndex_th_date'] = 'Date';
$language['commentIndex_th_ip'] = 'IP address';
$language['commentIndex_th_validated'] = 'Validated';
$language['commentIndex_th_management'] = 'Management';


//// --> template/templateName/extraField/
// edit.tpl
$language['extraFieldEdit_html_title'] = 'Edit an additional field';
$language['extraFieldEdit_h1'] = 'Edit an additional field';

// itemForm.tpl
$language['extraFieldItemForm_select_option'] = 'Choose an option';
$language['extraFieldItemForm_url'] = 'URL';
$language['extraFieldItemForm_anchor_text'] = 'Link text';
$language['extraFieldItemForm_file'] = 'File';
$language['extraFieldItemForm_file_title'] = 'File title';


//// --> template/templateName/includes/
// footer.tpl & footerLogin.tpl
$language['includesFooter_powered'] = 'Powered by';
$language['includesFooter_by'] = 'by Pierre Billard';
$language['includesFooter_free'] = 'free and open source, licensed under';
$language['includesFooter_license_url'] = 'https://creativecommons.org/licenses/by/4.0/';
$language['includesFooter_forum'] = 'Directory owners forum';
$language['adminBrand_by'] = 'by';
$language['adminBrand_view_site'] = 'View the directory';
$language['adminBrand_forum'] = 'Help forum';
$language['adminBrand_forum_title'] = 'Ask other directory owners your questions on the Super Arfooo forum';
$language['adminForum_url'] = 'https://forum.super-webmaster.com/';
$language['adminProduct_url'] = 'https://super-webmaster.com/annuaire/super-arfooo.php';
$language['adminGithub_url'] = 'https://github.com/pierrebillard/super-arfooo';
$language['includesFooter_generatedIn'] = 'Page generated in';
$language['includesFooter_queries'] = 'Queries';

// header.tpl
$language['includesHeader_language'] = 'en';

// pageNavigation.tpl
$language['includesPageNavigation_pages'] = 'Pages';


//// --> template/templateName/keyword/
// edit.tpl
$language['keywordEdit_html_title'] = 'Edit keyword';
$language['keywordEdit_h1'] = 'Edit keyword';
$language['keywordEdit_name'] = 'Name';
$language['keywordEdit_text_description'] = 'Introductory text for the keyword (optional)';
$language['keywordEdit_text_description_desc'] = 'A text specific to the keyword gives search engines more than a list of links.';

// index.tpl
$language['keywordIndex_html_title'] = 'Keywords';
$language['keywordIndex_h1'] = 'Choose a letter or a digit to see its keywords';
$language['keywordIndex_h2'] = 'Create a keyword';

// letter.tpl
$language['keywordLetter_html_title'] = 'Keywords starting with';
$language['keywordLetter_h2'] = 'Keywords starting with';
$language['keywordLetter_th_name'] = 'Name';
$language['keywordLetter_h2_ad'] = 'Advertising in the list of keywords starting with';
$language['keywordLetter_keyword'] = 'Keyword';

// show.tpl
$language['keywordShow_html_title'] = 'Sites for the keyword';
$language['keywordShow_meta_description'] = 'Sites for the keyword';
$language['keywordShow_arbo'] = 'Sites for the keyword';
$language['keywordShow_h1'] = 'Sites for the keyword';
$language['keywordShow_th_banned'] = 'Site banned';
$language['keywordShow_h2_ad'] = 'Advertising on the keyword page';
$language['keywordShow_predefine_ad'] = 'Set the ad position here';
$language['keywordShow_predefine_ad_desc1'] = 'If you tick this option, ads are switched on automatically.';
$language['keywordShow_predefine_ad_desc2'] = 'They are shown on the keyword page according to your settings.';


//// --> template/templateName/main/
// index.tpl
$language['admin404_html_title'] = 'Item not found';
$language['admin404_h1'] = 'This item does not exist or no longer exists';
$language['admin404_desc'] = 'The category, listing or page you asked for may have been deleted, or the link is out of date.';
$language['admin404_back'] = 'Back to the administration home';
$language['mainIndex_html_title'] = 'Dashboard';
$language['mainIndex_h1'] = 'Welcome to Super Arfooo';
$language['mainIndex_desc1'] = 'Super Arfooo is Arfooo brought up to date for today\'s PHP. It is free and open source.';
$language['mainIndex_desc2'] = 'It is maintained by Super Webmaster, who also publishes free tools for webmasters on';
$language['mainIndex_forum_title'] = 'On the Super Arfooo forum, directory owners meet and help each other.';
$language['mainIndex_forum_text'] = 'Ask your questions, share your tips and follow the new versions.';
$language['mainIndex_forum_button'] = 'Go to the forum';
$language['mainIndex_steps_title'] = 'First steps';
$language['mainIndex_steps_of'] = 'of';
$language['mainIndex_steps_intro'] = 'Your directory is installed. Here is what is left to set before you open it to webmasters. Each line ticks itself once it is done.';
$language['mainIndex_step_appearance'] = 'Choose the displayed name and the look';
$language['mainIndex_step_hint_appearance'] = 'Logo, colours and name at the top of the pages, in Settings > Appearance.';
$language['mainIndex_step_legal'] = 'Write the legal notice';
$language['mainIndex_step_hint_legal'] = 'Settings > Legal notice. A template to fill in is waiting for you.';
$language['mainIndex_step_description'] = 'Write the directory description';
$language['mainIndex_step_hint_description'] = 'The welcome text: who the directory is for and which sites it accepts.';
$language['mainIndex_step_email'] = 'Set up email sending';
$language['mainIndex_step_hint_email'] = 'Sender address or SMTP server, then a test email.';
$language['mainIndex_step_categories'] = 'Tidy up the categories';
$language['mainIndex_step_hint_categories'] = 'Keep the ones you need, rename them, add your own. Then click "Done".';
$language['mainIndex_step_antispam'] = 'Add the anti-bot keys';
$language['mainIndex_step_hint_antispam'] = 'Cloudflare Turnstile, free, protects your forms without bothering your visitors.';
$language['mainIndex_step_done'] = 'Done';
$language['mainIndex_step_mark_done'] = 'Done';
$language['mainIndex_steps_hide'] = 'Hide this list';
$language['mainIndex_turnstile_title'] = 'Protect your forms with Cloudflare Turnstile';
$language['mainIndex_turnstile_text'] = 'The trap field already stops the simplest bots. Turnstile stops the others, for free and without asking your visitors anything. Allow ten minutes: a Cloudflare account, two keys to copy, one click to turn it on.';
$language['mainIndex_turnstile_button'] = 'Add the keys';
$language['mainIndex_unsent_one'] = '1 contact message could not be sent';
$language['mainIndex_unsent_many'] = 'contact messages could not be sent';
$language['mainIndex_unsent_text'] = 'Your directory could not send them to you by email. A copy is kept: read them and reply to their authors.';
$language['mainIndex_unsent_button'] = 'Read the messages';
$language['mainIndex_th_stats'] = 'Statistics';
$language['mainIndex_th_value'] = 'Value';
$language['mainIndex_referenced'] = 'Published sites';
$language['mainIndex_pending'] = 'Pending sites';
$language['mainIndex_rejected'] = 'Rejected sites';
$language['mainIndex_banned'] = 'Banned sites';
$language['mainIndex_keywords'] = 'Keywords';
$language['mainIndex_categories'] = 'Categories';
$language['mainIndex_open'] = 'Directory open since';
$language['mainIndex_webmasters'] = 'Webmasters';
$language['mainIndex_version'] = 'Directory version';
$language['mainIndex_db'] = 'Database size';
$language['mainIndex_reset_part'] = 'Maintenance operations';
$language['mainIndex_run'] = 'Run';
$language['mainIndex_reset_hits'] = 'Reset clicks to zero';
$language['mainIndex_reset_hits_desc'] = 'Clears the clicks counted towards sites, and so the most visited ranking.';
$language['mainIndex_reset_referrers'] = 'Reset referrers to zero';
$language['mainIndex_reset_referrers_desc'] = 'Clears the count of visitors each site sent to the directory.';
$language['mainIndex_clear_cache'] = 'Clear Cache';
$language['mainIndex_clear_cache_desc'] = 'Clears compiled templates and cached queries.';
$language['mainIndex_clear_cache_pr'] = 'Clear quality scores and info cache';
$language['mainIndex_clear_cache_pr_desc'] = 'Empty the quality scores and site information cache';
$language['mainIndex_recalc_quality'] = 'Recalculate quality scores';
$language['mainIndex_recalc_quality_desc'] = 'Recalculate quality score (1-10) for all validated sites, based on visits (40%), ratings (30%), referrers (20%) and comments (10%)';
$language['mainIndex_url'] = 'Rebuild category addresses';
$language['mainIndex_url_desc'] = 'Run this after creating a subcategory if your addresses include parent categories (example.com/category/subcategory/). Otherwise the new subcategory keeps a short address (example.com/subcategory/).';
$language['mainIndex_reset_category_order'] = 'Sort categories alphabetically';
$language['mainIndex_reset_category_order_desc'] = 'Sorts categories and their subcategories from A to Z.';

// logIn.tpl
$language['mainLogIn_html_title'] = 'Log in to the administration';
$language['mainLogIn_login'] = 'Username';
$language['mainLogIn_pass'] = 'Password';
$language['mainLogIn_button_login'] = 'Log in';
$language['mainLogIn_forgot_pass'] = 'Forgot your password?';
$language['mainLogIn_error'] = 'Wrong username or password.';

// lostPassword.tpl
$language['lostPassword_html_title'] = 'Forgotten password';
$language['lostPassword_desc'] = 'Enter the email address of your account: we will send a link to choose a new password.';
$language['lostPassword_email'] = 'Email address';
$language['lostPassword_button'] = 'Get the link';
$language['lostPassword_sent'] = 'If this address belongs to an account, an email has just been sent. It contains a link, valid for one hour, to choose a new password.';
$language['lostPassword_failed'] = 'The email could not be sent: the directory cannot send its messages. Your password has not changed.';
$language['lostPassword_back'] = 'Back to sign in';
$language['Choose a new password'] = 'Choose a new password';
$language['A new password was requested for your account. Open this link to choose it:'] = 'A new password was requested for your account. Open this link to choose it:';
$language['This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.'] = 'This link works once, for one hour. If you did not ask for it, ignore this email: your password does not change.';


//// --> template/templateName/memu/
// /menuheader/menuheader.tpl
$language['menuMenuHeader_directory'] = 'Directory';
$language['menuMenuHeader_settings'] = 'Settings';
$language['menuMenuHeader_ad'] = 'Advertisement';
$language['menuMenuHeader_users'] = 'Users';
$language['menuMenuHeader_templates'] = 'Themes';
$language['menuMenuHeader_plugins'] = 'Plugins';
$language['menuMenuHeader_system'] = 'System';

// /menuleft/login.tpl
$language['menuLeftLogIn_login'] = 'Logged in as';
$language['menuLeftLogIn_logout'] = 'Log out';

// /menuleft/menuleftAdsense.tpl
$language['menuLeftAd_criteria'] = 'Criteria';
$language['menuLeftAd_manage_criteria'] = 'Criteria';
$language['menuLeftAd_ad'] = 'Advertisement';
$language['menuLeftAd_ad_index'] = 'Home page';
$language['menuLeftAd_ad_news'] = 'New sites';
$language['menuLeftAd_ad_top_hits'] = 'Most visited';
$language['menuLeftAd_ad_top_rating'] = 'Top rated';
$language['menuLeftAd_ad_top_rank'] = 'Top quality';
$language['menuLeftAd_ad_top_ref'] = 'Top referrers';
$language['menuLeftAd_ad_search'] = 'Search results';
$language['menuLeftAd_ad_contact'] = 'Contact page';
$language['menuLeftAd_ad_404'] = 'Page not found (404)';
$language['menuLeftAd_ad_allcat'] = 'Advertisement on the all categories page';
$language['menuLeftAd_ad_predefine'] = 'Default advertising';
$language['menuLeftAd_ad_predefine_cat'] = 'Categories';
$language['menuLeftAd_ad_predefine_websites'] = 'Websites';
$language['menuLeftAd_ad_predefine_keywords'] = 'Keywords';
$language['menuLeftAd_ad_predefine_tags'] = 'Tags';

// /menuleft/menuleftIndex.tpl
$language['menuLeftIndex_site_cat'] = 'Websites and categories';
$language['menuLeftIndex_pending'] = 'Pending sites';
$language['menuLeftIndex_problem'] = 'Reported problems';
$language['menuLeftIndex_error'] = 'Sites with HTTP errors';
$language['menuLeftIndex_banned'] = 'Banned sites';
$language['menuLeftIndex_search'] = 'Find a site';
$language['menuLeftIndex_keywords'] = 'Keywords';
$language['menuLeftIndex_manage_keywords'] = 'Manage keywords';
$language['menuLeftIndex_tags'] = 'Popular searches';
$language['menuLeftIndex_manage_tags'] = 'Manage tags';
$language['menuLeftIndex_referrers'] = 'Referrers';
$language['menuLeftIndex_manage_referrers'] = 'Manage referrers';
$language['menuLeftIndex_partners'] = 'Partners';
$language['menuLeftIndex_manage_partners'] = 'Manage partners';
$language['partnerIndex_h1'] = 'Partners';
$language['partnerEdit_h1'] = 'Edit a partner';
$language['partnerIndex_desc'] = 'A directory where you submit yours often asks for a link back: add it here, along with your friendly sites. They are shown on your directory\'s Partners page, linked from the footer. Without a visible partner, the page and the link do not exist.';
$language['partnerIndex_view'] = 'View the Partners page';
$language['partnerIndex_empty'] = 'No partners yet.';
$language['partnerIndex_add_h2'] = 'Add a partner';
$language['partner_col_partner'] = 'Partner';
$language['partner_col_link'] = 'Link';
$language['partner_col_position'] = 'Order';
$language['partner_col_state'] = 'Status';
$language['partner_col_actions'] = 'Actions';
$language['partner_name'] = 'Link text';
$language['partner_name_help'] = 'Optional if you add a banner. The site name, or the exact link text the partner asks you to use.';
$language['partner_form_note'] = 'Fill in at least the link text or the banner. Everything else is optional.';
$language['partner_url'] = 'Address';
$language['partner_url_help'] = 'Optional. Without an address, the partner is shown without a link.';
$language['partner_description'] = 'Description';
$language['partner_description_help'] = 'Optional, 300 characters at most. One or two sentences under the link.';
$language['partner_image'] = 'Banner';
$language['partner_image_help'] = 'Optional: an image (88x31 button, 468x60 banner...) provided by the partner. Upload it from your computer (JPG, PNG, GIF or WebP, 5 MB at most; an animated GIF stays animated), or give its address if it stays on their site.';
$language['image_upload_label'] = 'or upload an image:';
$language['partner_nofollow'] = 'Link following';
$language['partner_nofollow_label'] = 'Mark the link as nofollow';
$language['partner_nofollow_help'] = 'Leave unchecked for a link exchange: most directories check that their link back is followed by search engines.';
$language['partner_active'] = 'Display';
$language['partner_active_label'] = 'Show on the Partners page';
$language['partner_position'] = 'Order';
$language['partner_position_help'] = 'The smallest number comes first.';
$language['partner_button_add'] = 'Add';
$language['partner_state_on'] = 'Visible';
$language['partner_state_off'] = 'Hidden';
$language['partner_hide'] = 'Hide';
$language['partner_show'] = 'Show';
$language['partner_edit'] = 'Edit';
$language['partner_delete'] = 'Remove';
$language['partner_delete_confirm'] = 'Remove this partner from the list? To hide it without losing it, use "Hide" instead.';
$language['partner_back'] = 'Back to the partner list';
$language['partner_image_only'] = 'Banner only';
$language['partner_no_link'] = 'No link';
$language['partner_notice_added'] = 'Partner added.';
$language['partner_notice_saved'] = 'Partner saved.';
$language['partner_notice_deleted'] = 'Partner removed.';
$language['partner_notice_display_saved'] = 'Partner placement saved.';
$language['partner_display_title'] = 'Where should your partners appear?';
$language['partner_display_page'] = 'On a dedicated page (/partenaires.html), linked from the footer';
$language['partner_display_home'] = 'At the bottom of the home page';
$language['partner_display_both'] = 'Both: at the bottom of the home page and on the dedicated page';
$language['partner_error_name'] = 'The link text is 100 characters at most.';
$language['partner_error_empty'] = 'Give at least a link text or a banner: otherwise nothing would be shown on the Partners page.';
$language['partner_error_url'] = 'The partner address is not valid: leave the field empty, or give a full address. Example: https://www.example.com/';
$language['partner_error_image_file'] = 'The uploaded image was refused: it must be a JPG, PNG, GIF or WebP file of 5 MB at most.';
$language['partner_error_image'] = 'The banner address is not valid: leave the field empty or give the full image address.';
$language['partner_error_token'] = 'The form has expired. Reload the page and try again.';
$language['menuLeftIndex_guides'] = 'Guides, blog and articles';
$language['menuLeftIndex_manage_guides'] = 'Manage guides';
$language['menuLeftIndex_manage_blog'] = 'Blog';
$language['menuLeftIndex_manage_articles'] = 'Guest articles';
$language['blogAdmin_h1'] = 'Blog';
$language['blogAdmin_add_h1'] = 'New post';
$language['blogAdmin_edit_h1'] = 'Edit a post';
$language['blogAdmin_desc'] = 'News from the directory and advice from your team: new categories, remarkable websites, behind the scenes. Each post has its own page under /blog/, listed on the blog page, linked from the footer and the menu, and added to the sitemap. Nothing shows until a post is published.';
$language['blogAdmin_add'] = 'Write a post';
$language['blogAdmin_view'] = 'View the blog';
$language['blogAdmin_empty'] = 'No posts yet.';
$language['blogAdmin_col'] = 'Post';
$language['blogAdmin_active_label'] = 'Publish this post';
$language['blogAdmin_button_add'] = 'Save the post';
$language['blogAdmin_view_published'] = 'View the post online';
$language['blogAdmin_back'] = 'Back to the posts';
$language['articleAdmin_h1'] = 'Guest articles';
$language['articleAdmin_add_h1'] = 'New guest article';
$language['articleAdmin_edit_h1'] = 'Edit a guest article';
$language['articleAdmin_desc'] = 'Articles written by your partners, for example the ones ordered from you on a link-building platform. Each article has its own page under /articles/, signed "Guest article · in partnership with" the partner name, listed on the articles page, linked from the footer and added to the sitemap. Its links stay followed by search engines. Paste the text as you received it, add its images, then give the page address to the platform.';
$language['articleAdmin_add'] = 'Publish a guest article';
$language['articleAdmin_view'] = 'View the Articles page';
$language['articleAdmin_empty'] = 'No guest articles yet.';
$language['articleAdmin_col'] = 'Article';
$language['articleAdmin_active_label'] = 'Publish this article';
$language['articleAdmin_button_add'] = 'Save the article';
$language['articleAdmin_view_published'] = 'View the article online';
$language['articleAdmin_back'] = 'Back to the articles';
$language['guideAdmin_col_partner'] = 'Partner';
$language['guide_content_images'] = 'Images of the text';
$language['guide_content_image_label'] = 'Image';
$language['guide_content_images_help'] = 'Optional: up to three images (JPG, PNG, GIF or WebP, 5 MB max). They are added at the end of the text when you save; then move them with the editor (cut, paste) and give each one an alternative text (Image button).';
$language['guide_partner_name'] = 'Partner';
$language['guide_partner_name_help'] = 'Name shown under the title: "Guest article · in partnership with" this name. 100 characters max.';
$language['guide_partner_url'] = 'Partner website';
$language['guide_partner_url_help'] = 'Address of their website (https://...). It is not displayed: it feeds the data read by Google, which presents the partner as the author.';
$language['guide_internal_note'] = 'Internal note';
$language['guide_internal_note_help'] = 'Optional, never shown on the site: platform, order number, price, promised date.';
$language['guide_error_partner_name'] = 'The partner name is required for a guest article.';
$language['guide_error_partner_url'] = 'The partner website address is not valid: give its full address (https://...).';
$language['guideIndex_h1'] = 'Guides';
$language['guideAdd_h1'] = 'New guide';
$language['guideEdit_h1'] = 'Edit a guide';
$language['guideIndex_desc'] = 'Publish articles your visitors will find useful here: how to choose a tradesman, prepare a move, compare offers. Each guide has its own page, listed on the Guides page, linked from the footer and added to the sitemap. A new guide starts as a draft: nobody sees it until you publish it.';
$language['guideIndex_add'] = 'Write a guide';
$language['guideIndex_view'] = 'View the Guides page';
$language['guideIndex_empty'] = 'No guides yet.';
$language['guide_col_guide'] = 'Guide';
$language['guide_col_state'] = 'Status';
$language['guide_col_published'] = 'Published';
$language['guide_col_updated'] = 'Updated';
$language['guide_col_actions'] = 'Actions';
$language['guide_title'] = 'Title';
$language['guide_title_help'] = 'The title of the page and of the browser tab, used by search engines. 160 characters at most; around 60, Google shows it in full.';
$language['guide_slug'] = 'Address';
$language['guide_slug_help'] = 'Suggested from the title: lowercase letters without accents, digits and hyphens. You can shorten it.';
$language['guide_slug_help_edit'] = 'Changing the address of a published guide breaks the links that already point to it: avoid it once the guide is online.';
$language['guide_intro'] = 'Introduction';
$language['guide_intro_help'] = 'Optional, 600 characters at most. Two or three sentences in bold under the title, also shown in the guide list.';
$language['guide_content'] = 'Text';
$language['guide_content_help'] = 'Split the text with headings (Format menu: Heading 2, then Heading 3 for a subsection). Scripts, embedded videos and forms are removed when saving.';
$language['guide_meta'] = 'Description for search engines';
$language['guide_meta_help'] = 'Optional, 300 characters at most (Google shows about 155). Empty: the beginning of the introduction is used.';
$language['guide_image'] = 'Image';
$language['guide_image_help'] = 'Optional: an image uploaded from your computer (JPG and PNG are converted to WebP, which is lighter), or its address (https://... or /uploads/...), shown under the introduction and by social networks when the guide is shared. Suggested width: 1200 pixels.';
$language['guide_author'] = 'Author';
$language['guide_author_help'] = 'Optional: the name shown under the title. Empty: the guide is signed with the directory name.';
$language['guide_active'] = 'Publication';
$language['guide_active_label'] = 'Publish this guide';
$language['guide_active_help'] = 'Unchecked: draft, hidden from visitors and search engines.';
$language['guide_date'] = 'Publication date';
$language['guide_date_help'] = 'Empty: the day of the first publication. Shown on the guide.';
$language['guide_position'] = 'Order';
$language['guide_position_help'] = 'The smallest number comes first in the list; when equal, the most recent first. Leave 0 to sort by date.';
$language['guide_button_add'] = 'Save the guide';
$language['guide_state_on'] = 'Published';
$language['guide_state_off'] = 'Draft';
$language['guide_publish'] = 'Publish';
$language['guide_unpublish'] = 'Back to draft';
$language['guide_edit'] = 'Edit';
$language['guide_view'] = 'View';
$language['guide_view_published'] = 'View the guide online';
$language['guide_delete'] = 'Delete';
$language['guide_delete_confirm'] = 'Delete this page for good? Its text will be lost. To take it off the site without losing it, turn it back into a draft instead.';
$language['guide_back'] = 'Back to the guide list';
$language['guide_notice_added'] = 'Saved.';
$language['guide_notice_saved'] = 'Saved.';
$language['guide_notice_draft'] = 'It is still a draft: check the Publication box to put it online.';
$language['guide_notice_published'] = 'Published.';
$language['guide_notice_unpublished'] = 'Turned back into a draft: no longer visible on the site.';
$language['guide_notice_deleted'] = 'Deleted.';
$language['guide_error_title'] = 'The title is required (160 characters at most).';
$language['guide_error_slug'] = 'The address may only contain letters without accents, digits and hyphens.';
$language['guide_error_slug_taken'] = 'Another page (guide, post or article) already uses this address: choose another one.';
$language['guide_error_content'] = 'The text is empty.';
$language['guide_error_image_file'] = 'The uploaded image was refused: it must be a JPG, PNG, GIF or WebP file of 5 MB at most.';
$language['guide_error_image'] = 'The image address is not valid: leave the field empty, or give the full address (https://...) or a path on the directory (/uploads/...).';
$language['guide_error_date'] = 'The publication date is not valid.';
$language['guide_error_token'] = 'The form has expired. Your text is kept below: save again.';
$language['menuLeftIndex_comments'] = 'Reviews';
$language['menuLeftIndex_manage_comments'] = 'Manage reviews';
$language['menuLeftIndex_contact'] = 'Contact';
$language['menuLeftIndex_contact_unsent'] = 'Unsent messages';
$language['contactUnsent_h1'] = 'Unsent contact messages';
$language['contactUnsent_desc'] = 'When your directory cannot send you a message from the Contact page by email, it keeps a copy here, newest first. Reply to their authors by email, then delete them.';
$language['contactUnsent_mail_link'] = 'Check the directory\'s email sending';
$language['contactUnsent_from'] = 'From';
$language['contactUnsent_no_title'] = 'No subject';
$language['contactUnsent_empty'] = 'No message waiting: all contact messages were sent.';
$language['contactUnsent_clear'] = 'Delete all';
$language['contactUnsent_clear_confirm'] = 'Delete all these messages? They cannot be recovered.';
$language['contactUnsent_cleared'] = 'Messages deleted.';
$language['menuLeftIndex_sitemap'] = 'Search engines';
$language['menuLeftIndex_generate_sitemap'] = 'Sitemap and engines';

// /menuleft/menuleftPlugins.tpl
$language['menuLeftPlugins_plugins'] = 'Plugins';
$language['menuLeftPlugins_manage_plugins'] = 'Manage plugins';

// /menuleft/menuleftSettings.tpl
$language['menuLeftSettings_settings'] = 'Settings';
$language['menuLeftSettings_main_settings'] = 'General settings';
$language['menuLeftSettings_detail_page'] = 'Site listing';
$language['menuLeftSettings_images_thumbs'] = 'Images, photos and screenshots';
$language['menuLeftSettings_submission'] = 'Site submission';
$language['menuLeftSettings_html'] = 'HTML in descriptions';
$language['menuLeftSettings_emails'] = 'Sending emails';
$language['menuLeftSettings_stats'] = 'Statistics';
$language['menuLeftSettings_searcher'] = 'Search engine';
$language['menuLeftSettings_cache'] = 'Cache and speed';
$language['menuLeftSettings_rss'] = 'RSS feeds';
$language['menuLeftSettings_text'] = 'Texts';
$language['menuLeftSettings_dir_desc'] = 'Directory description';
$language['menuLeftSettings_terms'] = 'Terms of use';
$language['menuLeftSettings_email'] = 'Email templates';
$language['menuLeftSettings_pay_sys'] = 'Paid offers';
$language['menuLeftSettings_pay_proc'] = 'Payment methods';
$language['menuLeftSettings_manage_criteria'] = 'Offer contents';
$language['menuLeftSettings_campaign_tracking'] = 'Campaign tracking';
$language['menuLeftSettings_manage_filters'] = 'Manage filters';

// /menuleft/menuleftSystem.tpl
$language['menuLeftSystem_check_updates'] = 'Check for updates';
$language['menuLeftSystem_data_php'] = 'Database and PHP';
$language['menuLeftSystem_optimize'] = 'Optimize tables';
$language['menuLeftSystem_save'] = 'Back up the database';
$language['menuLeftSystem_restore'] = 'Restore';
$language['menuLeftSystem_system'] = 'System';
$language['menuLeftSystem_infos'] = 'Server status';
$language['menuLeftSystem_check'] = 'Checks and updates';
$language['menuLeftSystem_update_thumbs'] = 'Retake site screenshots';
$language['menuLeftSystem_version'] = 'Update thumbs';
$language['menuLeftSystem_backlink'] = 'Check backlinks';


// /menuleft/menuleftTemplates.tpl
$language['menuLeftTemplates_templates'] = 'Themes';
$language['menuLeftTemplates_manage_templates'] = 'Manage themes';

// /menuleft/menuleftUsers.tpl
$language['menuLeftUsers_users'] = 'Users';
$language['menuLeftUsers_change_pass'] = 'Change password';
$language['menuLeftUsers_admin'] = 'Administrators';
$language['menuLeftUsers_moderators'] = 'Moderators';
$language['menuLeftUsers_webmasters'] = 'Webmasters';
$language['menuLeftUsers_security'] = 'Security';
$language['menuLeftUsers_ban_ip'] = 'Ban IP addresses';
$language['menuLeftUsers_ban_email'] = 'Ban email addresses';
$language['menuLeftUsers_ban_website'] = 'Ban sites';
$language['menuLeftUsers_ban_tags'] = 'Ban tags';
$language['menuLeftUsers_newsletter'] = 'Mass mailer - Newsletter';
$language['menuLeftUsers_send_newsletter'] = 'Send the newsletter';
$language['menuLeftUsers_export_email'] = 'Export or import addresses';


//// --> template/templateName/plugin/
// edit.tpl
$language['pluginEdit_html_title'] = 'Plugins';
$language['pluginEdit_h1'] = 'Plugin details';
$language['pluginEdit_h2'] = 'Plugin functions';

// index.tpl
$language['pluginIndex_html_title'] = 'Plugins';
$language['pluginIndex_h1'] = 'Installed plugins';
$language['pluginIndex_th_name'] = 'Plugin name';


//// --> template/templateName/referrer/
// index.tpl
$language['referrerIndex_html_title'] = 'Referring sites';
$language['referrerIndex_h1'] = 'Referring sites';
$language['referrerIndex_desc1'] = 'The sites that send visitors to the directory, with their counter.';
$language['referrerIndex_th_name'] = 'Site title';
$language['referrerIndex_th_visitors'] = 'Visitors sent';
$language['referrerIndex_reset'] = 'Reset to zero';


//// --> template/templateName/setting/
// condition.tpl
$language['settingCondition_html_title'] = 'Terms of use';
$language['settingCondition_h1'] = 'Terms of use';
$language['settingCondition_desc'] = 'The text shown on your directory\'s Terms of use page.';
$language['settingCondition_terms'] = 'Terms of use';
$language['settingCondition_model_confirm'] = 'Replace the editor\'s text with the template? Nothing is saved until you click "Save".';
$language['settingCondition_model_button'] = 'Start from the template';
$language['settingCondition_model_help'] = 'A template is provided: it describes what Super Arfooo does (listings, offers, data, cookies). Read it and adapt it to your directory, especially if you add an analytics or advertising tool. It is not legal advice.';
$language['settingCondition_empty'] = 'Your terms of use have not been written yet: the public page tells your visitors so. Start from the template below, read it and complete it.';
$language['settingCondition_saved'] = 'Text saved.';
$language['menuLeftSettings_legal'] = 'Legal notice';
$language['menuLeftSettings_about'] = 'About';
$language['settingAbout_html_title'] = 'About';
$language['settingAbout_h1'] = 'About page';
$language['settingAbout_desc'] = 'Tell visitors who is behind the directory: the publisher, what it does, how listings are reviewed, what you refuse, how to reach you. Google and AI assistants look for this page to know who they are dealing with, and so do visitors.';
$language['settingAbout_text'] = 'Page text';
$language['settingAbout_empty'] = 'The page has not been written yet: it does not exist and no link appears in the footer. It appears as soon as you save a text.';
$language['settingAbout_view'] = 'View the page';
$language['settingAbout_saved'] = 'Text saved.';
$language['menuLeftSettings_contactPage'] = 'Contact page';
$language['menuLeftSettings_partnerPage'] = 'Partners page';
$language['settingPageText_contact_h1'] = 'Contact page: box above the form';
$language['settingPageText_partner_h1'] = 'Partners page: text below the list';
$language['settingPageText_contact_desc'] = 'A box above the contact form: what you offer, how quickly you reply, what to include in the message. Leave it empty to show the form alone.';
$language['settingPageText_partner_desc'] = 'A text below the list of partners: which websites you accept, what you expect from an exchange, how to suggest one. Leave it empty to show the list alone.';
$language['settingPageText_contact_closed'] = 'The contact page is closed (Configuration > Settings): the text will show once it is open.';
$language['settingPageText_partner_closed'] = 'The partners page does not exist yet: it appears as soon as a partner is shown on its own page (Directory > Partners). The text will show there.';
$language['settingPageText_text'] = 'Text';
$language['settingPageText_saved'] = 'Text saved.';
$language['settingPageText_view'] = 'View the page';
$language['settingIndex_share_image'] = 'Sharing image';
$language['settingIndex_share_image_desc'] = 'Address of a 1200 × 630 pixel image, shown when a page is shared on Facebook, LinkedIn or a messaging app. Empty: the logo. Directory in several languages: another image per language in Translations, Settings part.';
$language['settingIndex_profiles'] = 'Official profiles of the directory';
$language['settingIndex_profiles_desc'] = 'One address per line: Facebook page, X account, LinkedIn, Google Business Profile... They are listed in the structured data of the home page, which helps Google and AI tools link these profiles to your directory.';
$language['settingIndex_empty_category_words'] = 'Keep an empty category in Google from';
$language['settingIndex_empty_category_words_desc'] = 'Number of words in the category text (intro and bottom text). A category with no website but a real text still answers a search. 0: an empty category is never indexed.';
$language['settingLegalNotice_html_title'] = 'Legal notice';
$language['settingLegalNotice_h1'] = 'Legal notice';
$language['settingLegalNotice_desc'] = 'The text of your directory\'s Legal notice page: who publishes it, who is responsible for it, who hosts it. French law requires it for a site published by a company.';
$language['settingLegalNotice_text'] = 'Legal notice';
$language['settingLegalNotice_model_help'] = 'A template is provided, with your directory\'s address already filled in: replace each part in square brackets with your own details, then save. It is not legal advice.';
$language['settingLegalNotice_model_button'] = 'Start from the template';
$language['settingLegalNotice_model_confirm'] = 'Replace the editor\'s text with the template? Nothing is saved until you click "Save".';
$language['settingLegalNotice_empty'] = 'Your legal notice has not been written yet: the page does not exist and no link appears in the footer. They will appear as soon as you save a text.';
$language['settingLegalNotice_brackets'] = 'The saved text still has parts in square brackets to replace.';
$language['settingLegalNotice_view'] = 'View the page';
$language['settingLegalNotice_saved'] = 'Text saved.';

// description.tpl
$language['settingDescription_html_title'] = 'Directory description';
$language['settingDescription_h1'] = 'Directory description';
$language['settingDescription_desc1'] = 'Introduce your directory in a few paragraphs.';
$language['settingDescription_desc2'] = 'This text is shown on the home page.';
$language['settingDescription_desc3'] = 'A real text gives search engines more than a list of links.';
$language['settingDescription_title'] = 'Title';
$language['settingDescription_desc'] = 'Description';

// editEmail.tpl
$language['settingEditEmail_html_title'] = 'Edit an email';
$language['settingEditEmail_h1'] = 'Edit an email';
$language['settingEditEmail_tag_required'] = 'This message must keep the %s variable: it becomes the link the recipient clicks. Without it, the message would be useless.';
$language['settingEditEmail_tag_restored'] = 'Your changes are saved. The %s variable had been deleted: it was put back at the bottom of the message. You can move it, but not remove it.';
$language['settingEditEmail_description'] = 'Description';
$language['settingEditEmail_subject'] = 'Subject';

// editPackage.tpl
$language['settingEditPackage_html_title'] = 'Paid offers: edit an offer';
$language['settingEditPackage_h1'] = 'Paid offers: edit an offer';
$language['settingEditPackage_criteria_name'] = 'Offer name';
$language['settingEditPackage_criteria_image'] = 'Offer image (optional)';
$language['settingEditPackage_criteria_image_desc'] = 'It is shown beside the sites submitted with this offer.';
$language['settingEditPackage_price'] = 'Price';
$language['settingEditPackage_price_desc'] = 'Price paid by the webmaster (1.50).';
$language['settingEditPackage_priority'] = 'Priority';
$language['settingEditPackage_priority_desc'] = 'The higher the rank, the higher the site appears in lists.';
$language['settingEditPackage_characters_numb'] = 'Maximum description length';
$language['settingEditPackage_characters_numb_desc'] = 'In characters, for the description of a site submitted with this offer.';
$language['settingEditPackage_characters_min_numb'] = 'Minimum description length';
$language['settingEditPackage_characters_min_numb_desc'] = 'In characters: below this, the description is refused.';
$language['settingEditPackage_keywords'] = 'Number of keywords';
$language['settingEditPackage_keywords_desc'] = 'The number of keywords a site may choose with this offer.';
$language['settingEditPackage_backlink'] = 'Require a backlink for this offer (only if "Require a backlink" is also on in General settings)';
$language['settingEditPackage_html_enabled'] = 'Allow HTML in the description';
$language['settingEditPackage_html_allowed_tags'] = 'Allowed HTML tags';
$language['settingEditPackage_html_allowed_css_properties'] = 'Allowed CSS properties';
$language['settingEditPackage_criteria_description'] = 'Offer description';
$language['settingEditPackage_criteria_description_desc'] = 'It is shown to webmasters, so they know what the offer includes.';

// editPaymentProcessor.tpl
$language['settingEditPaymentProcessor_html_title'] = 'Payment methods: edit';
$language['settingEditPaymentProcessor_h1'] = 'Payment methods: edit';
$language['settingEditPaymentProcessor_payment_method_name'] = 'Payment method name';
$language['settingEditPaymentProcessor_display_name'] = 'Name in administration and moderation';
$language['settingEditPaymentProcessor_enabled'] = 'Enabled';
$language['settingEditPaymentProcessor_currency'] = 'Currency';
$language['settingEditPaymentProcessor_test'] = 'Test mode';

// email.tpl
$language['settingEmail_html_title'] = 'Emails sent by the directory';
$language['settingEmail_h1'] = 'Emails sent by the directory';
$language['settingEmail_desc1'] = 'Each email sent to webmasters and to the administrator can be customised here.';
$language['settingEmail_desc2'] = 'You can also write template messages: they will be offered in the pending sites queue, when replying to a webmaster.';
$language['settingEmail_desc3'] = 'The test email goes to the administrator\'s address.';
$language['settingEmail_th_email'] = 'Email';
$language['settingEmail_test'] = 'Send a test email';
$language['mail_title'] = 'Sending emails';
$language['mail_templates_title'] = 'Email texts';
$language['mail_intro'] = 'The directory sends its emails through your hosting\'s mail() function, or through an SMTP server: the one of your mailbox or of a sending service. Choose the SMTP server if your hosting does not send emails, or if your messages land in spam.';
$language['mail_state_ok'] = 'Last email accepted by the sending server:';
$language['mail_state_ko'] = 'The last email was not sent:';
$language['mail_state_none'] = 'No email recorded yet.';
$language['mail_reason'] = 'Reason:';
$language['mail_failures'] = 'emails refused since the last accepted one';
$language['mail_transport'] = 'Sending method';
$language['mail_transport_mail'] = 'Hosting mail() function';
$language['mail_transport_smtp'] = 'SMTP server';
$language['mail_host'] = 'SMTP server address';
$language['mail_host_help'] = 'Your host or your email service gives it. Example: smtp.example.com';
$language['mail_encryption'] = 'Encryption';
$language['mail_enc_tls'] = 'STARTTLS (usually port 587)';
$language['mail_enc_ssl'] = 'SSL/TLS (port 465)';
$language['mail_enc_none'] = 'None (not advised: the password travels unencrypted)';
$language['mail_port'] = 'Port';
$language['mail_user'] = 'Username';
$language['mail_user_help'] = 'Often the full email address of the mailbox.';
$language['mail_password'] = 'Password';
$language['mail_password_saved'] = 'Saved (leave empty to keep it)';
$language['mail_password_clear'] = 'Erase the saved password';
$language['mail_password_help'] = 'It is never shown again.';
$language['mail_from'] = 'Sender address';
$language['mail_from_help'] = 'Leave empty to send with the administrator account\'s address:';
$language['mail_from_help2'] = 'With an SMTP server, enter the address of the mailbox that sends.';
$language['mail_save_test'] = 'Save and send a test email';
$language['mail_saved'] = 'Settings saved.';
$language['mail_test_ok'] = 'Email accepted by the sending server. It is on its way to';
$language['mail_test_ok_hint'] = 'If it has not arrived within a few minutes, look in the spam folder.';
$language['mail_test_ko'] = 'The email was not sent.';
$language['mail_test_nosite'] = 'The directory has no listing yet: testing a text needs a listing to fill in its variables. To check sending, use the "Save and send a test email" button below.';
$language['mail_test_subject'] = 'Test email from your directory';
$language['mail_test_body'] = 'This email confirms that your directory can send messages. Sending method:';
$language['Do you really want send test email?'] = 'Send a test email?';
$language['settingEmail_add_email'] = 'Add a template message';
$language['settingEmail_desc'] = 'Description';
$language['settingEmail_name'] = 'Message name (for you, in the lists)';
$language['settingEmail_text'] = 'Email text';
$language['plugin_details'] = 'Details';
$language['settingEmail_subject'] = 'Subject';

// index.tpl
$language['settingIndex_html_title'] = 'Directory settings';
$language['settingIndex_meta_description'] = 'Directory settings';
$language['settingIndex_h1'] = 'General settings';
$language['settingIndex_tab_general'] = 'General';
$language['settingIndex_save_all'] = 'Saves the settings of every tab.';
$language['settingIndex_saved'] = 'Settings saved.';
$language['settingIndex_welcome_title'] = 'Welcome to your directory.';
$language['settingIndex_welcome_text'] = 'Start with these settings: the directory name, your email address, the number of sites per page. Move from one tab to the next, then click "Save" at the bottom of the page: all tabs are saved at once. The next first steps are waiting for you on the';
$language['settingIndex_welcome_link'] = 'dashboard.';
$language['settingIndex_explain'] = 'Help';
$language['settingIndex_value'] = 'Value';
$language['settingIndex_select_language'] = 'Directory language';
$language['settingIndex_active_languages'] = 'Directory languages';
$language['settingIndex_active_languages_desc'] = 'Tick the languages the directory is shown in. A language other than the default one answers under its own address prefix (/en/ for English), with a language switcher at the top of the pages.';
$language['settingIndex_default_language'] = 'Default language';
$language['settingIndex_default_language_desc'] = 'Language of the addresses without a prefix, of the administration, of the moderation and of the emails sent to the administrator.';
$language['settingIndex_lists_by_language'] = 'Listings shown in lists';
$language['settingIndex_lists_all_languages'] = 'All languages';
$language['settingIndex_lists_page_language'] = 'Page language only';
$language['settingIndex_lists_by_language_desc'] = 'Home page, categories and their counts, rankings, places, search, keywords, feeds and sitemap. With "Page language only", each language shows only the listings submitted in that language, so every page stays in a single language, as Google recommends. A listing only exists in its own language anyway.';
$language['settingIndex_dir_title'] = 'Directory title';
$language['settingIndex_dir_title_desc'] = 'It is used as the title tag of the home page.';
$language['settingIndex_dir_meta_desc'] = 'Directory description';
$language['settingIndex_dir_meta_desc_desc'] = 'It is used as the meta description tag of the home page.';
$language['settingIndex_admin_email'] = 'Administrator\'s email address';
$language['settingIndex_dir_url'] = 'Directory address';
$language['settingIndex_date_format'] = 'Date format';
$language['settingIndex_unit_kb'] = 'KB';
$language['settingIndex_sites_in_parent_too'] = 'Also in the categories that contain it';
$language['settingIndex_sites_in_own_category'] = 'Only in its own category';
$language['settingIndex_date_mdy'] = '11/20/2026 (month/day/year, US style)';
$language['settingIndex_date_ymd'] = '2026-11-20 (year-month-day)';
$language['settingIndex_date_dmy_dot'] = '20.11.2026 (day.month.year)';
$language['settingIndex_date_dmy_slash'] = '20/11/2026 (day/month/year)';
$language['settingIndex_date_dmy_dash'] = '20-11-2026 (day-month-year)';
$language['settingIndex_url_rewrite'] = 'Search engine friendly URLs (SEO)';
$language['settingIndex_url_rewrite_mode'] = 'URL format';
$language['settingIndex_url_rewrite_mode_standard'] = 'Standard';
$language['settingIndex_url_rewrite_mode_advanced'] = 'Advanced (with categories)';
$language['settingIndex_url_rewrite_mode_desc'] = 'Standard: URLs contain only the site title, e.g. /website-name-s1.html — Advanced: URLs include the full category path, e.g. /category/subcategory/website-name-s1.html (better SEO, but longer URLs).';
$language['settingIndex_url_rewrite_parents'] = 'Include parent categories in URLs';
$language['settingIndex_url_rewrite_parents_desc'] = 'Only changes category addresses: Yes, a subcategory includes the names of its parent categories (example.com/home/garden/). After creating a subcategory, run "Recalculate category addresses" on the admin homepage. A listing address always includes its categories.';
$language['settingIndex_sites_in_parent_categories'] = 'Where to show a site in categories';
$language['settingIndex_sites_in_parent_categories_desc'] = '"Only in its own category": the site appears only in the category chosen at submission. "Also in the categories that contain it": a site listed in Home > Garden also appears in Home.';
$language['settingIndex_order_by'] = 'Order of sites in lists';
$language['settingIndex_order_by_date'] = 'Validation date (newest first)';
$language['settingIndex_order_by_ref'] = 'Visitors sent to the directory';
$language['settingIndex_order_by_alph'] = 'Alphabetical order';
$language['settingIndex_domain'] = 'Number of listings for one exact address';
$language['settingIndex_domain_subpage'] = 'Number of listings for one site (homepage included)';
$language['settingIndex_new_website'] = 'Number of days a site is flagged as new';
$language['settingIndex_number_char_page'] = 'Length of the description shown in lists, in characters';
$language['settingIndex_number_char_page_desc'] = 'The full description only appears on the site\'s listing.';
$language['settingIndex_vertical_menu'] = 'Show categories in the side menu';
$language['settingIndex_display_news'] = 'Show the New sites page';
$language['settingIndex_display_top_rank'] = 'Show the Top quality page';
$language['settingIndex_display_geo'] = 'Display by location page';
$language['settingIndex_france_map_home'] = 'Show the map of France on the home page';
$language['settingIndex_france_map_home_desc'] = 'Clickable map of the regions, overseas included, below the categories. It needs the location page.';

// Sold ad slots (Advertising > Sold slots)
$language['menuLeftAd_sales'] = 'Sold slots';
$language['menuLeftAd_sales_orders'] = 'Ordered ads';
$language['menuLeftAd_sales_slots'] = 'Slots for sale';
$language['adSlot_home'] = 'Home page';
$language['adSlot_home_desc'] = 'Below the categories of the home page.';
$language['adSlot_category'] = 'All categories';
$language['adSlot_category_desc'] = 'Above the list of sites of every category.';
$language['adSlot_site'] = 'Site listings';
$language['adSlot_site_desc'] = 'On the listing of every site.';
$language['adSlot_categorySponsor'] = 'Category sponsor';
$language['adSlot_categorySponsor_desc'] = 'At the top of a category chosen by the advertiser. One sponsor per category, same price for all.';
$language['advertise_days_7'] = '1 week';
$language['advertise_days_30'] = '1 month';
$language['advertise_days_90'] = '3 months';
$language['advertise_status_pending'] = 'To review';
$language['advertise_status_correction'] = 'Change requested';
$language['advertise_status_live'] = 'Live';
$language['advertise_status_refused'] = 'Refused';
$language['advertise_status_expired'] = 'Ended';
$language['advertise_status_cancelled'] = 'Removed';
$language['adSale_h1'] = 'Ordered ads';
$language['adSale_h2_pending'] = 'To review';
$language['adSale_h2_correction'] = 'Waiting for a change';
$language['adSale_review_help'] = 'Something to fix? Ask for a change: the advertiser edits the ad, keeps the slot and nothing is refunded. Refusing with a refund is for dead ends, illegal content for instance.';
$language['adSale_h2_live'] = 'Live';
$language['adSale_h2_past'] = 'History';
$language['adSale_none_pending'] = 'No ad to review.';
$language['adSale_none_live'] = 'No ad is live.';
$language['adSale_not_selling'] = 'No slot is open for sale. To open one:';
$language['adSale_button_validate'] = 'Put online';
$language['adSale_button_fix'] = 'Ask for a change';
$language['adSale_button_refuse'] = 'Refuse and refund';
$language['adSale_button_stop'] = 'Remove';
$language['adSale_reason'] = 'What needs to change (sent to the advertiser)';
$language['adSale_reason_refuse'] = 'Reason for refusal';
$language['adSale_confirm_refuse'] = 'Refuse this ad for good? Its payment will be refunded.';
$language['adSale_col_fix'] = 'Change requested';
$language['adSale_confirm_stop'] = 'Remove this ad before its end? Any refund has to be made by hand.';
$language['adSale_col_slot'] = 'Slot';
$language['adSale_col_ad'] = 'Ad';
$language['adSale_col_advertiser'] = 'Advertiser';
$language['adSale_col_until'] = 'Until';
$language['adSale_col_state'] = 'State';
$language['adSale_done_validated'] = 'Ad put online. Its period starts now and the advertiser has been told.';
$language['adSale_done_correction'] = 'Change requested. The advertiser has been told and keeps the slot; nothing is refunded.';
$language['adSale_done_refunded'] = 'Ad refused. The payment is refunded and the advertiser received the reason.';
$language['adSale_done_refund_failed'] = 'Ad refused, but the automatic refund failed. Refund the advertiser from your Stripe or PayPal account.';
$language['adSale_done_stopped'] = 'Ad removed.';
$language['adSale_done_busy'] = 'Not published: another ad already uses this slot. Wait until it ends, or remove it, then publish this one.';
$language['adSale_mail_live_subject'] = 'Your ad is live';
$language['adSale_mail_live_body'] = "Hello,\n\nYour ad has just been put online. It stays displayed until %s.";
$language['adSale_mail_correction_subject'] = 'Your ad: a change is needed';
$language['adSale_mail_correction_body'] = "Hello,\n\nBefore putting your ad online, we ask you for a change: %s\n\nYour slot stays booked for you and there is nothing more to pay. To edit your ad: %s";
$language['adSale_mail_refused_subject'] = 'Your ad was not accepted';
$language['adSale_mail_refused_body'] = "Hello,\n\nYour ad was not accepted. Reason: %s\n\nYour payment is refunded to the payment method you used.";
$language['adSale_mail_refused_body_later'] = "Hello,\n\nYour ad was not accepted. Reason: %s\n\nWe will refund you in the coming days.";
$language['adSaleSlots_h1'] = 'Slots for sale';
$language['adSaleSlots_intro'] = 'Tick the slots to open and set your prices. A price of 0 takes the period off sale. A paid ad waits for your review before it is displayed, and its link always carries rel="sponsored".';
$language['adSaleSlots_col_open'] = 'For sale';
$language['adSaleSlots_saved'] = 'Slots saved.';
$language['adSaleSlots_not_installed'] = 'The database must be updated first: System, then Database update.';
$language['adSaleSlots_no_payment'] = 'No payment method is set up: the Advertise page stays closed.';
$language['adSaleSlots_payment_link'] = 'Set up Stripe or PayPal';
$language['adSaleSlots_intro2'] = 'Sliding prices: when 1 month or 3 months costs less than the same period at the one-week rate, the Advertise page crosses out that rate and shows the saving.';
$language['adSalePromo_h2'] = 'Sale';
$language['adSalePromo_intro'] = 'A discount on every slot, until the date you choose. The Advertise page then crosses out the usual price and shows a countdown. When it ends, the usual prices come back by themselves. To keep this countdown true, the end of a running sale cannot be pushed back: you can only bring it forward or stop it. Without a sale, leave 0.';
$language['adSalePromo_percent'] = 'Discount';
$language['adSalePromo_end'] = 'End of the sale';
$language['adSalePromo_server_time'] = 'Server time:';
$language['adSalePromo_running'] = 'sale running';
$language['adSalePromo_locked'] = 'The sale is running: its end cannot be pushed back. Everything else is saved.';
$language['adSalePromo_past'] = 'The end date is already past: the sale was not changed.';
$language['settingIndex_display_allcat'] = 'Show the All categories page';
$language['settingIndex_display_contact'] = 'Show the Contact page';
$language['settingIndex_number_website_cat'] = 'Sites per page in a category';
$language['settingIndex_number_website_key'] = 'Sites per page for a keyword';
$language['settingIndex_number_website_search'] = 'Sites per page in search results';
$language['settingIndex_number_website_top_rank'] = 'Sites shown on the Top quality page';
$language['settingIndex_home_latest_count'] = 'Latest approved sites on the home page';
$language['settingIndex_home_latest_count_desc'] = 'From 1 to 30. Pick a number that fills your rows: 10 for two rows of 5 on a large screen.';
$language['settingIndex_number_website_news'] = 'Sites shown on the New sites page';
$language['settingIndex_number_sub_cat'] = 'Subcategories shown under each category';
$language['settingIndex_display_keywords'] = 'Show keywords';
$language['settingIndex_number_keywords'] = 'If yes, number of keywords per site';
$language['settingIndex_display_tags'] = 'Show popular searches (tag cloud)';
$language['settingIndex_display_before_tags'] = 'Minimum number of words to show the cloud';
$language['settingIndex_number_tags'] = 'Number of tags in the cloud';
$language['settingIndex_number_random_website'] = 'Randomly picked sites on the home page';
$language['settingIndex_number_random_website_renew'] = 'Number of days before a new pick';
$language['settingIndex_button_renew_random'] = 'Pick again now';
$language['settingIndex_top_ref_renew'] = 'Number of days before the referrer ranking is reset';
$language['settingIndex_button_renew_ref'] = 'Reset the ranking now';
$language['settingIndex_enable_gzip'] = 'Compress pages (Gzip)';
$language['settingIndex_compr_template'] = 'Compress template HTML';
$language['settingIndex_enbable_check_template'] = 'Check on every page whether a template changed';
$language['settingIndex_enbable_check_template_desc'] = 'Turn this off only once you no longer edit your templates: pages are served faster.';
$language['settingIndex_count_referrers'] = 'Count the visitors each site sends';
$language['settingIndex_count_referrers_desc'] = 'Only useful if you show the referrer ranking, or order sites by that number.';
$language['settingIndex_cache_detail_page'] = 'Cache the site listings';
$language['settingIndex_cache_detail_page_life'] = 'Lifetime of this cache, in seconds';
$language['settingIndex_error_handler_save_to_file'] = 'Log errors to a file';
$language['settingIndex_error_handler_display_error'] = 'Show error details to visitors (turn on only while troubleshooting)';
$language['settingIndex_h2_detail_page'] = 'Site listing';
$language['settingIndex_display_rss_feed'] = 'Read and show the sites\' RSS feed';
$language['settingIndex_number_item_rss'] = 'Number of feed items to show';
$language['settingIndex_number_char_rss'] = 'Length of each item, in characters';
$language['settingIndex_number_days_delete_rss_cache'] = 'Number of days before reading the feed again';
$language['settingIndex_display_company_info'] = 'Show the company\'s details (address, city, phone...)';
$language['settingIndex_display_google_map'] = 'Listing map (OpenStreetMap, no key, no fees)';
$language['settingIndex_display_random_websites_detail_page'] = 'Show other sites from the same category on a listing';
$language['settingIndex_display_random_websites_detail_page_desc'] = 'A few listings from the same category, picked at random. A listing alone in its category shows none. These links help visitors and search engines move around the directory.';
$language['settingIndex_condition_common_keyword'] = 'Only suggest sites that share a keyword';
$language['settingIndex_number_random_websites_displayed_detail'] = 'Number of sites shown';
$language['settingIndex_number_char_random_web'] = 'Length of their description, in characters';
$language['settingIndex_enable_comments'] = 'Allow reviews';
$language['settingIndex_h2_images_thumbs'] = 'Images, photos and screenshots';
$language['settingIndex_display_image_beside_cat'] = 'Show an image beside categories';
$language['settingIndex_image_beside_web'] = 'Show an image beside sites';
$language['settingIndex_enable_ascreen'] = 'Use the sites\' ascreen.jpg image';
$language['settingIndex_enable_ascreen_desc'] = 'When a site provides an ascreen.jpg image, it is shown first. Otherwise the screenshot service below takes over.';
$language['settingIndex_url_generation_thumbs'] = 'Address of the screenshot service';
$language['settingIndex_url_generation_thumbs_desc'] = 'Write [url] where the service expects the site\'s address. Example: http://www.yourservice.com/src/[url]@320x240';
$language['settingIndex_save_thumbs'] = 'Take a screenshot of each site';
$language['settingIndex_country_flag'] = 'Show the country flag';
$language['settingIndex_country_flag_desc'] = 'It shows the site\'s language.';
$language['settingIndex_enable_gallery_image'] = 'Let webmasters send photos';
$language['settingIndex_images_uploaded'] = 'Show photos sent by webmasters first';
$language['settingIndex_images_uploaded_desc'] = 'When a site has photos, its screenshot is not shown.';
$language['settingIndex_number_images_web'] = 'Number of photos per site';
$language['settingIndex_image_weight'] = 'Maximum weight of a photo';
$language['settingIndex_image_watermark'] = 'Watermark on photos sent by webmasters';
$language['settingIndex_image_watermark_on'] = 'Added to the large photo, for photos sent after it is turned on, if a watermark image is saved';
$language['settingIndex_dl_watermark'] = 'Send the watermark image';
$language['settingIndex_where_watermark'] = 'Position of the watermark on the photo';
$language['settingIndex_where_top_right'] = 'Top right';
$language['settingIndex_where_top_left'] = 'Top left';
$language['settingIndex_where_bot_right'] = 'Bottom right';
$language['settingIndex_where_bot_left'] = 'Bottom left';
$language['settingIndex_medium_image'] = 'Medium image size';
$language['settingIndex_small_image'] = 'Small image size';
$language['settingIndex_micro_image'] = 'Tiny image size';
$language['settingIndex_width'] = 'Width';
$language['settingIndex_height'] = 'Height';
$language['settingIndex_h2_website_registration'] = 'Site submission';
$language['settingIndex_submission_available_type'] = 'Offers available at submission';
$language['settingIndex_sub_free'] = 'Free';
$language['settingIndex_sub_premium'] = 'Paid';
$language['settingIndex_sub_both'] = 'Free and paid';
$language['settingIndex_registration_mandatory'] = 'A webmaster account is required to submit a site';
$language['settingIndex_dir_website_only'] = 'Only accept websites';
$language['settingIndex_dir_website_only_desc'] = 'On No, the site address becomes optional: the directory can then list campsites, tradespeople or people who have no website.';
$language['settingIndex_registration_open_desc'] = 'Open site submissions';
$language['settingIndex_validation_auto'] = 'Approve sites without a moderator';
$language['settingIndex_check_code_website'] = 'Refuse a site that does not respond at submission';
$language['settingIndex_check_code_website_desc'] = 'Applies to every submission, validated automatically or by a moderator. Only an HTTP 200 response counts as a site that responds.';
$language['settingIndex_page_reader_url'] = 'Page reading service';
$language['settingIndex_page_reader_url_desc'] = 'Optional. When a site refuses the directory robot (WordPress.com firewall, Cloudflare...), the directory asks this service for the page; it opens it in a real browser and returns its HTML code, so the badge, the backlink and the site response are checked anyway. Address with [url] in place of the page, for example https://example.com/page?key=...&url=[url]. Empty: a site that refuses the robot stays waiting, marked "Check blocked by the site host".';
$language['settingIndex_char_availalbe_each_web'] = 'Maximum length of a site\'s description, in characters';
$language['settingIndex_char_mandatory_each_web'] = 'Minimum length of a site\'s description, in characters';
$language['settingIndex_backlink_mandatory'] = 'Require a backlink';
$language['settingIndex_backlink_html_code1'] = 'Offer the first backlink code';
$language['settingIndex_backlink_html_code1_text'] = 'Link text of the first code';
$language['settingIndex_backlink_html_code1_text_desc'] = 'Leave empty to use the directory title.';
$language['settingIndex_backlink_html_code1_url'] = 'Link address of the first code';
$language['settingIndex_backlink_html_code1_url_desc'] = 'Leave empty to use the directory address.';
$language['settingIndex_backlink_html_code2'] = 'Offer the second backlink code';
$language['settingIndex_backlink_html_code2_text'] = 'Link text of the second code';
$language['settingIndex_website_protocols'] = 'Protocols accepted in a site address';
$language['settingIndex_protocol_http'] = 'http';
$language['settingIndex_protocol_https'] = 'https';
$language['settingIndex_protocol_ftp'] = 'ftp';
$language['settingIndex_partnership'] = '"Open to partnerships", "Open to guest posts" and "Website for sale soon" boxes';
$language['settingIndex_partnership_desc'] = 'Webmasters can tick these boxes on their listing. A ticked listing shows a "Contact the webmaster" button (form, without showing the email address).';
$language['settingIndex_h2_html_settings'] = 'HTML in descriptions';
$language['settingIndex_site_description_html_enabled_for_admin'] = 'Allow HTML for the administrator';
$language['settingIndex_available_html_tags_for_admin'] = 'HTML tags allowed for the administrator';
$language['settingIndex_available_css_attributes_for_admin'] = 'CSS properties allowed for the administrator';
$language['settingIndex_site_description_html_enabled_for_users'] = 'Allow HTML for webmasters';
$language['settingIndex_available_html_tags_for_users'] = 'HTML tags allowed for webmasters';
$language['settingIndex_available_css_attributes_for_users'] = 'CSS properties allowed for webmasters';
$language['settingIndex_h2_google_info'] = 'Quality indicators';
$language['settingIndex_h2_swpagerank'] = 'Super Webmaster PageRank';
$language['settingIndex_swpagerank_enabled'] = 'Show each site\'s PageRank on its listing';
$language['settingIndex_swpagerank_help'] = 'Score out of 10 computed by Super Webmaster from the links each site receives. The directory only sends the domain name of validated listings, at most once a month per listing; nothing about visitors. Only for directories linked to a Super Webmaster account (System > Licence key).';
$language['settingIndex_h2_indexnow'] = 'IndexNow';
$language['settingIndex_indexnow_enabled'] = 'Notify IndexNow engines when a listing is published or changed';
$language['settingIndex_indexnow_help'] = 'Bing, Yandex, Seznam and Naver follow this protocol; Google does not use it. The directory sends the address of published or changed listings, in batches, with the automatic task. Nothing is sent while the directory runs on a local address.';
$language['seo_title'] = 'Sitemap and search engines';
$language['seo_sitemap_h2'] = 'Sitemap (sitemap.xml)';
$language['seo_sitemap_sites'] = 'Listings';
$language['seo_sitemap_categories'] = 'Categories listed';
$language['seo_sitemap_files'] = 'Files';
$language['seo_sitemap_help'] = 'The sitemap updates itself, at most one hour behind. Submit this address once in Google Search Console and Bing Webmaster Tools, and you are done.';
$language['seo_sitemap_empty_help'] = 'Categories without any listing, even in their subcategories, are left out of the sitemap and ask engines not to index them: an empty page brings nothing.';
$language['seo_rebuild_button'] = 'Rebuild the sitemap now';
$language['seo_rebuilt'] = 'The sitemap has been rebuilt.';
$language['seo_robots_help'] = 'Also built automatically: it keeps engines out of the admin and technical folders, and gives the sitemap address. To write your own, put a robots.txt file at the root: it will take precedence.';
$language['seo_robots_subfolder'] = 'The directory is installed in a subfolder. Engines only read robots.txt at the root of the domain: submit the sitemap directly in Search Console and Bing Webmaster Tools.';
$language['seo_indexnow_on'] = 'IndexNow is on.';
$language['seo_indexnow_off'] = 'IndexNow is off.';
$language['seo_indexnow_key'] = 'Key file';
$language['seo_indexnow_local'] = 'The directory runs on a local address: nothing will be sent until it is on its real domain.';
$language['seo_indexnow_help'] = 'IndexNow notifies Bing, Yandex, Seznam and Naver as soon as a listing is published or changed.';
$language['seo_indexnow_settings_link'] = 'IndexNow settings';
$language['selfUpdate_err_nozip'] = 'the PHP zip extension is missing';
$language['selfUpdate_err_badzip'] = 'the package cannot be read';
$language['selfUpdate_err_notwritable'] = 'cannot write on the server';
$language['selfUpdate_err_checksum'] = 'the package received does not match the announced one, nothing was installed';
$language['selfUpdate_err_download'] = 'download interrupted, try again';
$language['selfUpdate_err_badsignature'] = 'invalid signature: the package was not published by Super Webmaster, nothing was installed';
$language['selfUpdate_err_nokey'] = 'no signing key in config/release-key.php';
$language['selfUpdate_err_nosodium'] = 'the PHP sodium extension is missing';
$language['selfUpdate_err_invalid'] = 'the version file cannot be read';
$language['selfUpdate_err_unreachable'] = 'the Super Webmaster server does not answer, try again later';
$language['systemCheckSecurity_link'] = 'See the update';
$language['selfUpdate_title'] = 'One-click update';
$language['selfUpdate_button'] = 'Update now';
$language['selfUpdate_help'] = 'The directory backs up the database and the files it will replace, downloads the new version, checks its signature, then updates the files and the database. Your settings, uploaded images and backups are left alone. If the copy fails, the original files are put back.';
$language['selfUpdate_confirm'] = 'Start the update? It takes one or two minutes; do not close the page.';
$language['selfUpdate_unavailable'] = 'One-click update is not possible on this server:';
$language['selfUpdate_manual'] = 'Manual method: back up the database, replace the files with the new version (except config/db.php, uploads/ and save/), then open System > Database update.';
$language['selfUpdate_obstacle_nokey'] = 'no signing key in config/release-key.php';
$language['selfUpdate_obstacle_nosodium'] = 'the PHP sodium extension is missing (it checks the signature)';
$language['selfUpdate_obstacle_nozip'] = 'the PHP zip extension is missing';
$language['selfUpdate_obstacle_nodownload'] = 'the server is not allowed to download anything (no curl, no allow_url_fopen)';
$language['selfUpdate_obstacle_notwritable'] = 'the cache/ or save/ folders are not writable';
$language['selfUpdate_done'] = 'Update finished. You are now running version';
$language['selfUpdate_failed'] = 'The update stopped. Details below; your directory was left as it was unless stated otherwise.';
$language['selfUpdate_back'] = 'Back to the Version page';
$language['selfUpdate_step_token'] = 'Form expired, reload the page';
$language['selfUpdate_step_obstacle_nokey'] = 'Signing key missing';
$language['selfUpdate_step_obstacle_nosodium'] = 'sodium extension missing';
$language['selfUpdate_step_obstacle_nozip'] = 'zip extension missing';
$language['selfUpdate_step_obstacle_nodownload'] = 'Downloads not possible from this server';
$language['selfUpdate_step_obstacle_notwritable'] = 'cache/ or save/ folders not writable';
$language['selfUpdate_step_manifest'] = 'Version file read and signature checked';
$language['selfUpdate_step_newer'] = 'Newer than your version';
$language['selfUpdate_step_php'] = 'PHP version high enough';
$language['selfUpdate_step_dbbackup'] = 'Database backup';
$language['selfUpdate_step_download'] = 'Package download and check';
$language['selfUpdate_step_extract'] = 'Unpacking';
$language['selfUpdate_step_version'] = 'Content matches the announced version';
$language['selfUpdate_step_writable'] = 'Write access to the files to replace';
$language['selfUpdate_step_filesbackup'] = 'Backup of the replaced files';
$language['selfUpdate_step_copy'] = 'Copy of the new files';
$language['selfUpdate_step_rollback'] = 'Original files restored';
$language['selfUpdate_step_migrations'] = 'Database update';
$language['selfUpdate_step_done'] = 'Finished';
$language['menuLeftSystem_account'] = 'Licence key';
$language['account_title'] = 'Licence key';
$language['account_intro'] = 'The licence key links this directory to your Super Webmaster account. It is free and never expires. With it:';
$language['account_benefit_pagerank'] = 'a PageRank out of 10 for each listing, computed by Super Webmaster from the links the website receives;';
$language['account_benefit_list'] = 'a place in the list of Super Arfooo directories on super-webmaster.com, with a link to your directory;';
$language['account_benefit_shop'] = 'buying themes and plugins from the administration.';
$language['account_how'] = 'Create your account, or log in, generate a licence key, then paste it below.';
$language['account_open'] = 'Open my Super Webmaster account';
$language['account_key'] = 'Licence key';
$language['account_save'] = 'Save the key';
$language['account_unlink'] = 'Remove the key';
$language['account_unlink_confirm'] = 'Remove the licence key from this directory? One-click updates and listing PageRank will pause until you add it back.';
$language['account_msg_empty'] = 'The field was empty: nothing changed. Paste your licence key, then save. To remove the key from this directory, use the "Remove the key" button.';
$language['account_linked'] = 'Licence key saved (key';
$language['account_not_linked'] = 'No licence key.';
$language['account_msg_linked'] = 'Licence key saved: this directory is linked to your Super Webmaster account.';
$language['account_msg_unlinked'] = 'Key removed. One-click updates and the PageRank of the listings are paused, and the directory will leave the list of Super Arfooo directories.';
$language['account_msg_invalid'] = 'This key does not have the right format. Copy it again from your account, for example SA-ABCDE-FGHJK-MNPQR-STVWX-YZ234.';
$language['account_privacy'] = 'The key identifies your directory to super-webmaster.com. With it go the directory\'s address and version (at most once a day, and at installation, at an update or when taking over an old Arfooo), and the domain names of published listings, to compute their PageRank. Nothing about your visitors.';
$language['account_benefit_updates'] = 'Super Arfooo updates, in one click from this admin;';
$language['account_msg_unknown'] = 'Super Webmaster does not know this key, or it has been revoked. It is not saved: check it in your account.';
$language['account_msg_used'] = 'This key already serves another directory. It is not saved: a key serves one directory, once and for all. Generate another one in your account.';
$language['account_msg_offline'] = 'Key saved. Super Webmaster is not answering right now: the key will be checked on its next visit.';
$language['licence_missing'] = 'This directory has no licence key. It runs normally, but without one-click updates, without the PageRank of the listings and without its place in the list of Super Arfooo directories on super-webmaster.com. The key is free.';
$language['licence_refused'] = 'Super Webmaster no longer recognises the licence key of this directory: it has been revoked or deleted. Updates are paused.';
$language['licence_used'] = 'The licence key of this directory already serves another directory. Updates are paused.';
$language['licence_open'] = 'Set the licence key';
$language['selfUpdate_obstacle_nolicence'] = 'this directory has no licence key (free, to be saved in System > Licence key)';
$language['selfUpdate_err_licence'] = 'Super Webmaster does not recognise the licence key of this directory, nothing was installed';
$language['selfUpdate_err_licenceused'] = 'the licence key of this directory already serves another directory, nothing was installed';
$language['menuLeftIndex_taxonomy'] = 'Starter categories';
$language['taxonomy_title'] = 'Starter categories and detection';
$language['taxonomy_error'] = 'The import failed:';
$language['taxonomy_done'] = 'Import finished.';
$language['taxonomy_created'] = 'Created';
$language['taxonomy_linked'] = 'Linked';
$language['taxonomy_moved'] = 'Moved';
$language['taxonomy_completed'] = 'Completed';
$language['taxonomy_saved'] = 'Setting saved.';
$language['taxonomy_tree_h2'] = 'Category tree shipped with Super Arfooo';
$language['taxonomy_file'] = 'The file contains';
$language['taxonomy_categories'] = 'categories';
$language['taxonomy_families'] = 'families';
$language['taxonomy_subs'] = 'subcategories';
$language['taxonomy_activities'] = 'activities';
$language['taxonomy_db'] = 'Your directory has';
$language['taxonomy_db_linked'] = 'linked to the tree:';
$language['taxonomy_db_keywords'] = 'with detection words:';
$language['taxonomy_import_help'] = 'The import adds the missing categories. It deletes nothing and renames nothing: your names, addresses and texts stay as they are. An existing category only receives the detection words, NAF codes and English name it lacks. You can run the import again safely.';
$language['taxonomy_empty_help'] = 'A category with no listing is left out of the sitemap and asks search engines not to index it. New categories therefore appear in Google only once they hold listings.';
$language['taxonomy_match_by_name'] = 'Link existing categories that have the same name at the same level, instead of creating a second one';
$language['taxonomy_import_button'] = 'Import starter categories';
$language['taxonomy_detection_h2'] = 'Category detection';
$language['taxonomy_detection_help'] = 'When a webmaster enters the website address, the directory reads the home page and picks the category whose words are closest to it, with two or three close alternatives. If the webmaster gives a SIRET number, the business activity code (NAF) confirms or corrects that choice. For a category you create yourself, its name and detection words are what count.';
$language['taxonomy_detection_enabled'] = 'Suggest the category from the website address';
$language['taxonomy_test_h2'] = 'Test detection on a website';
$language['taxonomy_test_button'] = 'Test';
$language['taxonomy_test_unreadable'] = 'This website cannot be read: wrong address, site offline or blocking robots.';
$language['taxonomy_test_none'] = 'No category stands out clearly: the webmaster will choose.';
$language['category_keywords'] = 'Detection words';
$language['category_keywords_help'] = 'Words used to recognise this category from a website\'s text, separated by spaces: trades, products, synonyms.';
$language['category_naf'] = 'NAF codes';
$language['category_naf_help'] = 'NAF 2025 activity codes separated by spaces (43.22G, 43.22 or 43). A website\'s SIRET number matches them to this category.';
$language['settingIndex_display_pagerank'] = 'Display quality score';
$language['settingIndex_pagerank_mode1'] = 'Use Method 1 to generate the quality score';
$language['settingIndex_pagerank_mode2'] = 'Use Method 2 to generate the quality score';
$language['settingIndex_pagerank_mode2_url'] = 'Remote server address for quality score method 2 (URL)';
$language['settingIndex_pagerank_cache'] = 'Quality score cache lifetime (in days)';
$language['settingIndex_h2_stats'] = 'Statistics';
$language['settingIndex_display_stats'] = 'Show the directory statistics';
$language['settingIndex_stats_on'] = 'If yes, show';
$language['settingIndex_display_approved_websites'] = 'The number of published sites';
$language['settingIndex_display_pending_websites'] = 'The number of pending sites';
$language['settingIndex_display_rejected_websites'] = 'The number of rejected sites';
$language['settingIndex_count_from'] = 'from';
$language['settingIndex_count_sites'] = 'sites';
$language['settingIndex_count_threshold_help'] = 'Below this number, the line stays hidden from visitors. Zero is never shown.';
$language['settingIndex_count_webmasters'] = 'webmasters';
$language['settingIndex_waiting_zero_help'] = 'Hidden when no site is waiting.';
$language['settingIndex_display_ban_websites'] = 'The number of banned sites';
$language['settingIndex_display_numb_cat'] = 'The number of categories';
$language['settingIndex_display_numb_keyword'] = 'The number of keywords';
$language['settingIndex_display_numb_webmasters'] = 'The number of webmasters';
$language['settingIndex_h2_email'] = 'Sending emails';
$language['settingIndex_email_confirm'] = 'Ask for email address confirmation';
$language['settingIndex_email_confirm_desc'] = 'The webmaster confirms the account, or the site submission, by clicking a link in an email.';
$language['settingIndex_email_approved_website'] = 'Tell the webmaster when the site is approved';
$language['settingIndex_email_banned_website'] = 'Tell the webmaster when the site is banned';
$language['settingIndex_email_submit_website'] = 'Confirm to the webmaster that the site was received';
$language['settingIndex_email_submit_website_admin'] = 'Tell the administrator about each submitted site';
$language['settingIndex_email_submit_comment_admin'] = 'Tell the administrator about each new review';
$language['settingIndex_email_submit_error_admin'] = 'Tell the administrator about each problem reported on a listing';
$language['settingIndex_email_newsletter'] = 'Offer the newsletter subscription';
$language['settingIndex_h2_search_engine'] = 'Search engine';
$language['settingIndex_search_advanced'] = 'Show the Advanced search link';
$language['settingIndex_search_like'] = 'Search with the LIKE method';
$language['settingIndex_search_like_desc'] = 'The LIKE method also finds one-letter words. Without it, FULL TEXT search ignores words shorter than 4 letters. It is better not to change the minimum and maximum lengths below.';
$language['settingIndex_search_like_min'] = 'Minimum length of a word searched with LIKE';
$language['settingIndex_search_like_max'] = 'Maximum length of a word searched with LIKE';
$language['settingIndex_search_operator'] = 'Link between searched words';
$language['settingIndex_search_operator_and'] = 'All the words (AND)';
$language['settingIndex_search_operator_or'] = 'At least one of the words (OR)';
$language['settingIndex_search_fields'] = 'Search in';
$language['settingIndex_search_fields_title'] = 'Title';
$language['settingIndex_search_fields_desc'] = 'Description';
$language['settingIndex_search_fields_url'] = 'URL';
$language['settingIndex_cache_optimization'] = 'Cache and speed';
$language['settingIndex_h2_rss_feeds'] = 'RSS feeds';
$language['settingIndex_rss_news'] = 'Offer the RSS feed of new sites';
$language['settingIndex_rss_cat'] = 'Offer an RSS feed per category';
$language['settingIndex_rss_web'] = 'Offer an RSS feed per site';

// package.tpl
$language['settingPackage_html_title'] = 'Paid offers';
$language['settingPackage_h1'] = 'Paid offers';
$language['settingPackage_kept_used'] = 'This offer was not deleted: listings use it or webmasters have already paid for it. Deleting it would take away what they bought.';
$language['settingPackage_kept_builtin'] = 'This offer was not deleted: it ships with Super Arfooo (Privilege, VIP or Pro) and could not be recreated. You can change its name, price and what it allows.';
$language['settingPackage_desc1'] = 'What each offer allows in the listing: number of keywords, description length and HTML, image, priority in lists. The price, review time and featured days can also be set in "Offers and validation".';
$language['settingPackage_desc2'] = 'Payment goes through PayPal or by card with Stripe. Enter your account keys in';
$language['settingPackage_h2'] = 'Existing offers';
$language['settingPackage_th_name'] = 'Offer name';
$language['settingPackage_h2_create'] = 'Create an offer';

// paymentProcessor.tpl
$language['settingPaymentProcessor_html_title'] = 'Payment methods';
$language['settingPaymentProcessor_h1'] = 'Payment methods';
$language['settingPaymentProcessor_th_payment_method_name'] = 'Payment method name';
$language['settingPaymentProcessor_th_enabled'] = 'Enabled';
$language['settingPaymentProcessor_mixed_currencies'] = 'Warning: your enabled payment methods do not charge in the same currency. Prices are shown in a single currency (PayPal\'s): set the same currency for PayPal and Stripe, otherwise a customer could pay in a different currency from the one shown.';


//// --> template/templateName/site/
// banned.tpl
$language['siteBanned_html_title'] = 'Banned sites';
$language['siteBanned_show_arbo'] = 'Banned sites';
$language['siteBanned_h1'] = 'Banned sites';
$language['siteBanned_desc1'] = 'The sites you have banned from the directory.';
$language['siteBanned_desc2'] = 'From here, you can reopen their listing or delete them.';
$language['siteBanned_th_website_name'] = 'Site title';

// banSite.tpl
$language['siteBanSite_html_title'] = 'Ban sites';
$language['siteBanSite_h1'] = 'Ban sites';
$language['siteBanSite_desc1'] = 'Write one site address per line.';
$language['siteBanSite_desc2'] = 'The asterisk (*) stands for any run of characters: use it to ban all the subdomains of a site (blog, forum...).';
$language['siteBanSite_h2_unban'] = 'Unban sites';

// edit.tpl
$language['siteEdit_html_title'] = 'Edit listing';
$language['siteEdit_h1'] = 'Edit listing';
$language['siteEdit_cat'] = 'Categories';
$language['siteEdit_additional_categories'] = 'Additional categories';
$language['siteEdit_additional_categories_none'] = '- None -';
$language['siteEdit_category_proposal'] = 'Categories suggested by the webmaster';
$language['siteEdit_images'] = 'Photos';
$language['siteEdit_add_images'] = 'Add photos';
$language['siteEdit_add_an_image'] = 'Add a photo';
$language['siteEdit_general_information'] = 'About the site';
$language['siteEdit_language_site'] = 'Website language';
$language['siteEdit_select_language_site'] = 'Choose the site\'s language';
$language['siteEdit_webmaster_email'] = 'Webmaster\'s email address';
$language['siteEdit_webmaster_contact'] = 'Write to the webmaster';
$language['siteEdit_webmaster_name'] = 'Webmaster name';
$language['siteEdit_unclaimed'] = 'Listing added by the directory';
$language['siteEdit_unclaimed_no'] = 'No';
$language['siteEdit_unclaimed_yes'] = 'Yes, unclaimed';
$language['siteEdit_unclaimed_hint'] = 'No webmaster: nofollow link and a "Claim this listing" button for the website owner.';
$language['siteEdit_website_title'] = 'Website title';
$language['siteEdit_website_url'] = 'Site address';
$language['siteEdit_button_metas'] = 'Fill in from the site';
$language['siteEdit_display_website'] = 'View site';
$language['siteEdit_rss_feed_title'] = 'RSS feed title';
$language['siteEdit_rss_feed_url'] = 'RSS feed address';
$language['siteEdit_display_rss_feed'] = 'View RSS feed';
$language['siteEdit_backlink_url'] = 'Address of the page carrying the backlink';
$language['siteEdit_website_desc'] = 'Description';
$language['siteEdit_website_html_text'] = 'Plain text';
$language['siteEdit_website_html_user'] = 'HTML (webmaster)';
$language['siteEdit_website_html_admin'] = 'HTML (administrator)';
$language['siteEdit_additional_fields'] = 'Additional fields';
$language['siteEdit_select_keywords'] = 'Choose the keywords';
$language['siteEdit_select_keyword'] = 'Choose a keyword';
$language['siteEdit_keyword'] = 'Keyword';
$language['siteEdit_keyword_proposal'] = 'Keywords suggested by the webmaster';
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
$language['siteEdit_delete_thumbs_customized'] = 'Delete the uploaded image';
$language['siteEdit_upload_another_thumbs'] = 'Upload another image';
$language['siteEdit_update_thumbs'] = 'Take a new screenshot of the site';
$language['siteEdit_delete_thumbs'] = 'Delete the screenshot and show the site\'s ascreen.jpg image';
$language['siteEdit_delete_ascreen'] = 'Delete the ascreen.jpg image and show the screenshot';
$language['siteEdit_checking_website'] = 'Checking the site...';
$language['siteEdit_delete_image'] = 'Delete this image?';
$language['siteEdit_website_comments'] = 'Reviews of this site';
$language['siteEdit_th_comments'] = 'Reviews';
$language['siteEdit_th_users'] = 'Users';
$language['siteEdit_th_date'] = 'Date';
$language['siteEdit_th_ip'] = 'IP address';
$language['siteEdit_th_validated'] = 'Validated';
$language['siteEdit_ad_website_detail'] = 'Advertisement on the site\'s listing';

// errorCode.tpl
$language['siteErrorCode_html_title'] = 'Sites with HTTP errors';
$language['siteErrorCode_h1'] = 'Sites with HTTP errors';
$language['siteErrorCode_status'] = 'Status';
$language['task_status_active'] = 'running';
$language['task_status_pause'] = 'paused';
$language['task_status_finish'] = 'finished';
$language['siteErrorCode_progress'] = 'Progress';
$language['siteErrorCode_checked_sites'] = 'Sites checked';
$language['siteErrorCode_desc1'] = 'This check finds the sites whose HTTP response is not 200: redirects (301, 302), pages not found (404), server errors (500)...';
$language['siteErrorCode_desc2'] = 'A site that only refuses the directory\'s robot (firewall, anti-robot check) is read again by the page reading service, when it is set in Settings, Site submission: it is then not counted as an error. The codes shown come from the last check: run it again after an update.';
$language['siteErrorCode_th_website_name'] = 'Site title';
$language['siteErrorCode_th_http'] = 'HTTP code';

// search.tpl
$language['siteSearch_html_title'] = 'Find a site';
$language['siteSearch_arbo'] = 'Find a site';
$language['siteSearch_h1'] = 'Find a site';
$language['siteSearch_desc1'] = 'Enter the site title, or part of its address without the leading http://.';
$language['siteSearch_button_search'] = 'Search';
$language['siteSearch_h2'] = 'Sites found';
$language['siteSearch_th_website_name'] = 'Site title';
$language['siteSearch_th_url'] = 'URL';
$language['siteSearch_th_ban'] = 'Site banned';
$language['siteSearch_th_backlink'] = 'Backlink';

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


//// --> template/templateName/siteProblem/
// index.tpl
$language['siteProblem_html_title'] = 'Problems reported by visitors';
$language['siteProblem_h1'] = 'Problems reported by visitors';
$language['siteProblem_desc1'] = 'The listings a visitor has reported, with the type of problem and the message.';
$language['siteProblem_th_website_name'] = 'Site title';
$language['siteProblem_th_problem_type'] = 'Type of problem';
$language['siteProblem_th_problem_detail'] = 'Visitor\'s message';
$language['siteProblem_bad_category'] = 'Wrong category';
$language['siteProblem_spam'] = 'Spam';
$language['siteProblem_other'] = 'Other problem';


//// --> template/templateName/system/
// backlink.tpl
$language['systemBacklink_html_title'] = 'Check backlinks';
$language['systemBacklink_h1'] = 'Check backlinks';
$language['systemBacklink_backlinks_checked'] = 'Backlinks checked';
$language['systemBacklink_desc1'] = 'This check looks whether the backlinks declared at submission are still in place.';
$language['systemBacklink_desc2'] = 'You will receive an email when it is finished.';

// checkSecurity.tpl
$language['systemCheckSecurity_desc1'] = 'A new version of Super Arfooo is available.';
$language['systemCheckSecurity_desc2'] = 'Install it from the Version page: it may fix security issues.';
$language['systemCheckSecurity_install_dir'] = 'Warning: the install/ folder is still on the server. Delete it, as it gives access to reinstalling the directory.';


// index.tpl
$language['systemIndex_html_title'] = 'Check for updates';
$language['systemIndex_h1'] = 'Check for updates';
$language['systemIndex_desc'] = 'Check that your Super Arfooo version is up to date';
$language['systemIndex_desc1'] = 'Your directory is up to date: you have the latest version of Super Arfooo.';
$language['systemIndex_current'] = 'Installed version';
$language['systemIndex_last'] = 'Latest published version';
$language['systemIndex_check_now'] = 'Check now';
$language['systemIndex_check_now_help'] = 'The directory usually checks once a day whether a new version exists. This button checks right away.';
$language['systemIndex_checked_ok'] = 'Checked just now with super-webmaster.com.';
$language['systemIndex_checked_ko'] = 'Super Webmaster did not answer. Try again in a few minutes: the last known answer is still shown.';

// information.tpl
$language['systemInfo_html_title'] = 'Server status';
$language['systemInfo_h1'] = 'Files and folders';
$language['systemInfo_install_dir'] = 'The install/ folder is still on the server';
$language['systemInfo_cache_dir'] = 'The directory can write to the cache/ folder';
$language['systemInfo_save_dir'] = 'The directory can write to the save/ folder';
$language['systemInfo_uploads_img_cat_dir'] = 'The directory can write to the uploads/images_categories/ folder';
$language['systemInfo_uploads_img_thumbs_dir'] = 'The directory can write to the uploads/images_thumbs/ folder';
$language['systemInfo_h2'] = 'Server';
$language['systemInfo_php_version'] = 'PHP version';
$language['systemInfo_mysql_version'] = 'MySQL version';
$language['systemInfo_template_version'] = 'Template Lite version';

// optimize.tpl
$language['systemOptimize_html_title'] = 'Optimise MySQL tables';
$language['systemOptimize_h1'] = 'Optimise MySQL tables';
$language['systemOptimize_desc1'] = 'This operation reorganises the database tables so they take less space.';
$language['systemOptimize_desc2'] = 'It deletes no data.';

// restore.tpl
$language['systemRestore_html_title'] = 'Restore the database';
$language['systemRestore_h1'] = 'Restore the database';
$language['systemRestore_desc1'] = 'This operation puts the database back in the state of a backup. It reads a file produced by System > Back up, compressed or not.';
$language['systemRestore_desc2'] = 'Choose your backup file with the form below.';
$language['systemRestore_desc3'] = 'Restoring can take several minutes. Do not close the page.';
$language['systemRestore_desc4'] = 'The backup data replaces all current data: nothing is merged.';
$language['systemRestore_desc5'] = 'On some hosts, PHP stops operations that run too long and the restore fails. Use another way then, SSH for example.';
$language['systemRestore_desc6'] = 'Make a backup before you start.';
$language['systemRestore_file_type'] = 'File type';
$language['systemRestore_file_gzip'] = 'Gzip';
$language['systemRestore_file_text'] = 'Text';
$language['systemRestore_backup_file'] = 'Backup file';
$language['systemRestore_button_restore'] = 'Restore';
$language['systemRestore_done'] = 'Restore complete, queries run';
$language['systemRestore_error'] = 'The restore stopped:';

// save.tpl
$language['systemSave_html_title'] = 'Back up the database';
$language['systemSave_h1'] = 'Back up the database';
$language['systemSave_desc1'] = 'This operation copies the whole directory database into a file.';
$language['systemSave_desc2'] = 'The file, plain text or compressed (gzip), is stored in the save/ folder. It is then used to restore the tables and their content.';
$language['systemSave_action'] = 'Action';
$language['systemSave_action_both'] = 'Store on the server and download';
$language['systemSave_action_dl'] = 'Download';
$language['systemSave_action_store'] = 'Store';

// thumb.tpl
$language['systemThumb_html_title'] = 'Retake site screenshots';
$language['systemThumb_h1'] = 'Retake site screenshots';
$language['systemThumb_desc1'] = 'This operation retakes the screenshot of every site in the directory.';


//// --> template/templateName/tag/
// banTag.tpl
$language['tagBan_html_title'] = 'Ban tags';
$language['tagBan_h1'] = 'Ban tags';
$language['tagBan_desc1'] = 'Write one tag per line.';
$language['tagBan_desc2'] = 'The asterisk (*) stands for any run of characters.';
$language['tagBan_tags'] = 'Tags';
$language['tagBan_button_ban_tags'] = 'Ban';
$language['tagBan_button_unban_tags'] = 'Unban';
$language['tagBan_remove_title'] = 'Unban tags';

// index.tpl
$language['tagIndex_html_title'] = 'Manage tags';
$language['tagIndex_th_tags'] = 'Tags';
$language['tagIndex_th_search_times'] = 'Number of searches';
$language['tagIndex_th_banned'] = 'Banned';

// show.tpl
$language['tagShow_html_title'] = 'Advertising on the tag page';
$language['tagShow_h1'] = 'Advertising on the tag page';
$language['tagShow_predefine_ad'] = 'Set the ad position here';


//// --> template/templateName/template/
// index.tpl
$language['templateIndex_html_title'] = 'Manage themes';
$language['templateIndex_h1'] = 'Manage themes';
$language['templateIndex_desc1'] = 'Choose your directory\'s theme: one click on "Use this theme" puts it online.';
$language['templateIndex_desc_appearance'] = 'The colours, logo and font of the theme in use are then set in';
$language['templateIndex_desc2'] = 'To add a theme, put its folder in templates/. It shows up here by itself.';
$language['templateIndex_th_template_name'] = 'Theme name';
$language['templateIndex_preview'] = 'Preview';
$language['templateIndex_enabled'] = 'Enabled';
$language['templateIndex_in_use'] = 'Your directory\'s theme';
$language['templateIndex_to_appearance'] = 'Set its colours';
$language['templateIndex_use'] = 'Use this theme';
$language['templateIndex_applied'] = 'Theme in use:';
$language['templateIndex_base_name'] = 'Arfooo';
$language['templateIndex_base_desc'] = 'The original Super Arfooo theme, light and plain. The other themes reuse its pages and change the look.';
$language['templateIndex_disabled'] = 'Disabled';


//// --> template/templateName/user/
// administrator.tpl
$language['userAdministrator_html_title'] = 'Manage administrators';
$language['userAdministrator_h1'] = 'Manage administrators';
$language['userAdministrator_login'] = 'Login';
$language['userAdministrator_h2'] = 'Add an administrator';
$language['userAdministrator_pass'] = 'Password';

// banEmail.tpl
$language['userBanEmail_html_title'] = 'Ban email addresses';
$language['userBanEmail_h1'] = 'Ban email addresses';
$language['userBanEmail_desc1'] = 'Write one email address per line.';
$language['userBanEmail_desc2'] = 'The asterisk (*) stands for any run of characters.';
$language['userBanEmail_emails'] = 'Email addresses';
$language['userBanEmail_unban_emails'] = 'Unban email addresses';

// banIp.tpl
$language['userBanIp_html_title'] = 'Ban IP addresses';
$language['userBanIp_h1'] = 'Ban IP addresses';
$language['userBanIp_desc1'] = 'Write one IP address per line.';
$language['userBanIp_desc2'] = 'The asterisk (*) stands for any run of characters.';
$language['userBanIp_ip'] = 'IP addresses';
$language['userBanIp_unban_ip'] = 'Unban IP addresses';

// editAdministrator.tpl
$language['userEditAdmin_html_title'] = 'Edit an administrator';
$language['userEditAdmin_h1'] = 'Edit an administrator';

// editModerator.tpl
$language['userEditModerator_html_title'] = 'Edit a moderator';
$language['userEditModerator_h1'] = 'Edit a moderator';
$language['userEditModerator_email'] = 'Email address';

// editWebmaster.tpl
$language['userEditWebmaster_html_title'] = 'Edit a webmaster';
$language['userEditWebmaster_h1'] = 'Edit a webmaster';
$language['userEditWebmaster_th_url'] = 'URL';
$language['userEditWebmaster_th_status'] = 'Status';
$language['userEditWebmaster_th_backlink'] = 'Backlink';
$language['userEditWebmaster_approved'] = 'Approved';
$language['userEditWebmaster_pending'] = 'Pending';
$language['userEditWebmaster_banned'] = 'Banned';
$language['userEditWebmaster_email'] = 'Email address';

// index.tpl
$language['userIndex_html_title'] = 'Change your password';
$language['userIndex_meta_description'] = 'Choose a new password for your administrator account.';
$language['userIndex_arbo'] = 'Password';
$language['userIndex_h1'] = 'Change your password';
$language['userIndex_new_pass'] = 'New password';
$language['userIndex_repeat_new_pass'] = 'New password, a second time';
$language['userIndex_current_pass'] = 'Current password';
$language['userIndex_saved'] = 'Your password has been changed.';
$language['userIndex_wrong'] = 'The current password is not correct. Nothing was changed.';
$language['userIndex_mismatch'] = 'The two entries of the new password do not match. Nothing was changed.';
$language['userIndex_empty'] = 'Enter a new password.';

// moderator.tpl
$language['userModerator_html_title'] = 'Manage moderators';
$language['userModerator_h1'] = 'Manage moderators';
$language['userModerator_th_login'] = 'Email address';
$language['userModerator_th_websites'] = 'Sites: approved | rejected | banned';
$language['userModerator_h2'] = 'Add a moderator';
$language['userModerator_email'] = 'Email address';
$language['userModerator_password'] = 'Password';

// newsletter.tpl
$language['userNewsletter_html_title'] = 'Mass mailer - Newsletter';
$language['userNewsletter_h1'] = 'Mass mailer - Newsletter';
$language['userNewsletter_desc1'] = 'From here, you write to all webmasters or to the newsletter subscribers.';
$language['userNewsletter_desc2'] = 'Sending runs in the background: you can keep working.';
$language['userNewsletter_desc3'] = 'You can stop it and resume it whenever you want.';
$language['userNewsletter_desc4'] = 'An email will tell you when everything has been sent.';
$language['userNewsletter_subject'] = 'Subject';
$language['userNewsletter_message'] = 'Message';
$language['userNewsletter_email_number'] = 'Number of emails sent per minute';
$language['userNewsletter_newsletter_to'] = 'Recipients';
$language['userNewsletter_subscribers'] = 'Newsletter subscribers';
$language['userNewsletter_all'] = 'All addresses';
$language['userNewsletter_test'] = 'Test (sent to the administrator only)';
$language['userNewsletter_csv_file_only'] = 'Addresses from a CSV file only';
$language['userNewsletter_newsletter_from'] = 'Sender address';
$language['userNewsletter_email_sent'] = 'Emails sent';

// newsletterEmail.tpl
$language['userNewsletterEmail_html_title'] = 'Email addresses: import and export';
$language['userNewsletterEmail_h1'] = 'Email addresses: import and export';
$language['userNewsletterEmail_desc1'] = 'Addresses are imported and exported as CSV files.';
$language['userNewsletterEmail_h2_export'] = 'Export';
$language['userNewsletterEmail_dl_export'] = 'Download the CSV file';
$language['userNewsletterEmail_h2_import'] = 'Import';
$language['userNewsletterEmail_csv_file'] = 'CSV file';
$language['userNewsletterEmail_import_email'] = 'Import emails';

// webmaster.tpl
$language['userWebmaster_html_title'] = 'Manage webmasters';
$language['userWebmaster_h1'] = 'Webmasters';
$language['userWebmaster_desc1'] = 'The Edit link shows the status of each of the webmaster\'s sites, and whether it carries a backlink.';
$language['userWebmaster_desc2'] = 'You can also edit or delete the sites there.';
$language['userWebmaster_desc3'] = 'To find a webmaster, enter the email address or part of it.';
$language['userWebmaster_th_email'] = 'Email address';
$language['userWebmaster_th_web'] = 'Number of sites';


/* Admin Texts END */

/*foreach ($language as $key => $val)
{
    $language[$key] = str_replace("'", "`",$val);
} */


// Liens profonds (deep links)
$language['menuLeftIndex_revisions'] = 'Pending edits';
$language['revisions_html_title'] = 'Pending listing edits';
$language['revisions_h1'] = 'pending listing edit(s)';
$language['revisions_help'] = 'These listings are already published. Their current version stays online until you accept the edit.';
$language['revisions_sent_on'] = 'sent on';
$language['revisions_field'] = 'Field';
$language['revisions_before'] = 'Online version';
$language['revisions_after'] = 'Proposed edit';
$language['revisions_approve'] = 'Accept and publish';
$language['revisions_reject'] = 'Reject';
$language['revisions_none'] = 'No pending edits.';
$language['revision_field_categoryId'] = 'Category';
$language['revision_field_siteTitle'] = 'Title';
$language['revision_field_url'] = 'Website address';
$language['revision_field_description'] = 'Description';
$language['revision_field_shortDescription'] = 'Short presentation';
$language['revision_field_seoTitle'] = 'Title for search engines';
$language['revision_field_name'] = 'Company name';
$language['revision_field_rssTitle'] = 'RSS feed title';
$language['revision_field_rssFeedOfSite'] = 'RSS feed';
$language['revision_field_returnBond'] = 'Backlink page';
$language['revision_field_webmasterEmail'] = 'Email';
$language['revision_field_address'] = 'Address';
$language['revision_field_zipCode'] = 'Postal code';
$language['revision_field_city'] = 'City';
$language['revision_field_country'] = 'Country';
$language['revision_field_phoneNumber'] = 'Phone';
$language['revision_field_whatsapp'] = 'WhatsApp';
$language['revision_field_openingHours'] = 'Opening hours';
$language['revision_field_yearFounded'] = 'Year founded';
$language['revision_field_socialLinkedIn'] = 'LinkedIn';
$language['revision_field_socialFacebook'] = 'Facebook';
$language['revision_field_socialInstagram'] = 'Instagram';
$language['revision_field_socialTwitter'] = 'X / Twitter';
$language['revision_field_reviewsUrl'] = 'Reviews page';
$language['revision_field_legalUrl'] = 'Legal notice';
$language['revision_field_privacyUrl'] = 'Privacy policy';
$language['revision_field_founderName'] = 'Founder';
$language['revision_field_founderRole'] = 'Founder role';
$language['revision_field_siret'] = 'SIRET';
$language['revision_field_areaServed'] = 'Service area';
$language['revision_field_priceRange'] = 'Indicative prices';
$language['revision_field_logoSrc'] = 'Logo';
$language['revision_field_deepLink1Url'] = 'Deep link 1';
$language['revision_field_deepLink1Anchor'] = 'Link 1 text';
$language['revision_field_deepLink2Url'] = 'Deep link 2';
$language['revision_field_deepLink2Anchor'] = 'Link 2 text';
$language['revision_field_deepLink3Url'] = 'Deep link 3';
$language['revision_field_deepLink3Anchor'] = 'Link 3 text';
$language['revision_field_geoCountryId'] = 'Country (geolocation)';
$language['revision_field_geoRegionId'] = 'Region';
$language['revision_field_geoCityId'] = 'City (geolocation)';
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

// PayPal and Stripe payment, plan deadlines
$language['pp_admin_test_paypal'] = 'On: PayPal Sandbox, no real payment. Off: real payments.';
$language['pp_admin_test_stripe'] = 'On: only test keys (sk_test_ or rk_test_) work. Off: only live keys (sk_live_ or rk_live_).';
$language['pp_admin_paypal_client_id'] = 'Client ID';
$language['pp_admin_paypal_secret'] = 'Secret';
$language['pp_admin_stripe_public'] = 'Publishable key (pk_..., optional: payment goes through Stripe\'s page)';
$language['pp_admin_stripe_secret'] = 'Secret or restricted key (sk_... or rk_...)';
$language['pp_admin_saved'] = 'Saved: leave empty to keep it';
$language['pp_admin_clear'] = 'Delete the saved key';
$language['pp_admin_secret_help'] = 'Never shown again after saving.';
$language['pp_admin_stripe_webhook'] = 'Webhook secret (whsec_...)';
$language['pp_admin_stripe_webhook_help'] = 'In Stripe, create a webhook for the checkout.session.completed event pointing to:';
$language['pp_admin_paypal_button'] = 'PayPal button';
$language['pp_admin_paypal_button_help'] = 'Adds a PayPal button next to the Card button. The customer pays with PayPal and the money reaches your Stripe account. First turn on PayPal in your Stripe account (Settings > Payment methods). No effect with Managed Payments, or if the directory\'s own PayPal payment method is already on.';
$language['pp_admin_stripe_tax'] = 'Tax on card payments';
$language['pp_admin_stripe_tax_help'] = 'Managed Payments: Stripe becomes the seller, its checkout page shows "Sold through Link", and it calculates, collects, files and remits the tax itself in more than 80 countries, including the whole European Union, the United Kingdom and the United States. You have no tax return to file there. First turn it on in your Stripe account (Settings > Managed Payments). Stripe takes 3.5% per sale on top of its usual fees and handles customer refund requests itself. Stripe Tax: Stripe calculates the tax of the buyer\'s country and records it on each payment, but you file and remit it yourself. Turn on Stripe Tax in your Stripe account and add your tax registrations there (for example the EU OSS): without them, Stripe collects nothing.';
$language['pp_admin_tax_none'] = 'not calculated';
$language['pp_admin_tax_managed'] = 'Managed Payments: Stripe sells and files for you';
$language['pp_admin_tax_stripe_tax'] = 'Stripe Tax: Stripe calculates, you file';
$language['pp_admin_tax_behavior'] = 'Offer prices';
$language['pp_admin_tax_inclusive'] = 'tax included';
$language['pp_admin_tax_exclusive'] = 'tax added';
$language['siteWaiting_deadline'] = 'Review before';

// Corrections, final refusal, plans and automatic approval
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
$language['adminOffers_title'] = 'Plans and approval';
$language['adminOffers_saved'] = 'Settings saved. Waiting listings get a new slot based on these settings.';
$language['adminOffers_intro'] = 'For each plan: the price, the approval time shown to webmasters, the featured duration and, if you wish, an automatic approval slot counted from submission (or resubmission after a correction). The exact time is drawn at random within the slot.';
$language['adminOffers_offer'] = 'Plan';
$language['adminOffers_price'] = 'Price';
$language['adminOffers_promise'] = 'Time shown';
$language['adminOffers_featured'] = 'Featured';
$language['adminOffers_auto'] = 'Automatic approval';
$language['adminOffers_slot'] = 'Slot';
$language['adminOffers_sensitive'] = 'Dating, chat, psychic';
$language['adminOffers_accepted'] = 'Accepted';
$language['adminOffers_sensitive_help'] = '"Dating, chat, psychic" column: tick the offers that accept sites on these topics. The public offers page shows it on each card. If every offer accepts them, the line disappears from the cards: there is nothing left to compare.';
$language['adminOffers_net'] = 'Received after fees';
$language['adminOffers_free'] = 'Free';
$language['adminOffers_on'] = 'On';
$language['adminOffers_between'] = 'between';
$language['adminOffers_and'] = 'and';
$language['adminOffers_days'] = 'days';
$language['adminOffers_fee'] = 'fees';
$language['adminOffers_before_tax'] = 'before tax';
$language['adminOffers_free_hours_hint'] = '1 day = 24 h; 60 days = 1,440 h (180 days at most).';
$language['adminOffers_free_slot_hint'] = 'Up to 4,320 h (180 days). 50 to 60 days: 1,200 and 1,440 h. The slot is halved for a site that shows the directory badge.';
$language['adminOffers_slot_late'] = 'The slot goes beyond the time shown.';
$language['adminOffers_fees_note'] = 'Indicative fees, to check against your contract, editable for each payment method in';
$language['adminOffers_checks'] = 'A listing is approved automatically only if every check passes: payment confirmed, domain not refused, no copied content flagged, site responding, no description alert, no pending change. Otherwise it stays in your list, with the reason.';
$language['adminOffers_cron'] = 'On the server, add this scheduled task (without it, approval runs as visitors browse, at most every 10 minutes):';
$language['pp_admin_fees'] = 'Service fees';
$language['pp_admin_fees_help'] = 'Percentage and fixed amount per payment, according to your contract. Used to compute the amount received in "Plans and approval".';

// Review of automatically approved listings, refund
$language['autoReview_title'] = 'Approved automatically, to review';
$language['autoReview_intro'] = 'These listings were published by automatic approval. Review them: if a listing is a problem, edit it or change its status. Then tick the ones you have reviewed.';
$language['autoReview_site'] = 'Site';
$language['autoReview_validated_on'] = 'Approved on';
$language['autoReview_see'] = 'See the listing';
$language['autoReview_mark'] = 'Mark as reviewed';
$language['autoReview_empty'] = 'No listing to review.';
$language['autoReview_done'] = 'Listings marked as reviewed';
$language['adminOffers_refund'] = 'Refund a paid listing that is refused for good';
$language['adminOffers_refund_help'] = 'Off: the payment is kept, and the webmaster accepts this by ticking a box before paying. On: the refund is sent automatically through PayPal or Stripe at the time of the final refusal.';
$language['adminOffers_client_text'] = 'On the public site, the text reads "Reviewed within X h" and "Approved by a human". Listings approved automatically go to "Approved automatically, to review": review them.';

$language['adminOffers_refund_failed'] = 'Refunds refused by the service: do them by hand from the PayPal or Stripe dashboard';

// Appearance
$language['appearance_title'] = 'Appearance';
$language['appearance_section_themes'] = 'Presets';
$language['appearance_themes_intro'] = 'Pick a starting point. A preset changes the colours, font, corners, header and display mode; your logo, name, illustrations and custom styles stay as they are. Everything can then be adjusted below. The theme itself (Classic, Marché, Minuit) is chosen on the Themes page.';
$language['appearance_apply'] = 'Apply';
$language['appearance_current'] = 'Current preset';
$language['appearance_theme_applied'] = 'Preset applied.';
$language['appearance_section_tweaks'] = 'Adjustments';
$language['appearance_header'] = 'Header';
$language['appearance_header_light'] = 'Light';
$language['appearance_header_ink'] = 'Dark band';
$language['appearance_header_accent'] = 'Accent colour';
$language['appearance_header_help'] = 'The dark band and the accent colour give the top of the pages more character.';
$language['appearance_mode'] = 'Display mode';
$language['appearance_mode_theme'] = 'The theme\'s own (Minuit opens dark, the others light)';
$language['appearance_mode_light'] = 'Light';
$language['appearance_mode_dark'] = 'Dark';
$language['appearance_mode_auto'] = 'Follow the visitor\'s device';
$language['appearance_mode_help'] = 'This is the mode on the first visit. Visitors can always switch with the moon or sun button, and their choice is remembered.';
$language['appearance_theme_classique_name'] = 'Classic';
$language['appearance_theme_classique_desc'] = 'Back to your theme\'s own colours, font and mode, without imposing anything. Handy to start over.';
$language['appearance_theme_maitre_fou_name'] = 'Maître Fou';
$language['appearance_theme_maitre_fou_desc'] = 'Lacquer red, a black band like a kung fu belt, sharp corners, and the old master as the home illustration.';
$language['appearance_theme_ardoise_name'] = 'Slate';
$language['appearance_theme_ardoise_desc'] = 'Blue greys, plain blue, dark header and sharp corners. For a professional or business directory.';
$language['appearance_theme_atelier_name'] = 'Workshop';
$language['appearance_theme_atelier_desc'] = 'Sand tones, burnt ochre, humanist font, rounded corners. For crafts, local shops, handmade.';
$language['appearance_theme_lagon_name'] = 'Lagoon';
$language['appearance_theme_lagon_desc'] = 'Lagoon blue right up to the header, soft corners, a relaxed tone. For tourism, leisure, family.';
$language['appearance_theme_nuit_name'] = 'Night';
$language['appearance_theme_nuit_desc'] = 'Opens in dark mode, amber accent. For tech, video games and sites people visit in the evening.';
$language['appearance_saved'] = 'Appearance saved.';
$language['appearance_see_site'] = 'See the site';
$language['appearance_intro'] = 'Give your directory its own identity, without touching the code. A field left empty keeps the theme\'s look. These settings stay in place when you switch themes on the Themes page. Applying a preset above, however, replaces the colour, font, corners, header and mode; logo, name, illustrations and custom styles stay.';
$language['appearance_section_colors'] = 'Colours and style';
$language['appearance_accent'] = 'Accent colour';
$language['appearance_accent_dark'] = 'Accent colour in dark mode';
$language['appearance_custom_color'] = 'Customise';
$language['appearance_accent_help'] = 'Buttons, links and highlighted items. Button text switches to white or black, whichever reads best.';
$language['appearance_accent_dark_help'] = 'Leave unticked for a lighter version of the accent colour, computed automatically.';
$language['appearance_font'] = 'Font';
$language['appearance_font_theme'] = 'The theme\'s own';
$language['appearance_font_rounded'] = 'Rounded';
$language['appearance_font_serif'] = 'Serif (classic)';
$language['appearance_font_humanist'] = 'Humanist';
$language['appearance_font_mono'] = 'Typewriter';
$language['appearance_font_help'] = 'Fonts already on visitors\' devices: nothing loaded from outside, nothing sent to Google.';
$language['appearance_radius'] = 'Corners';
$language['appearance_radius_default'] = 'Rounded (theme)';
$language['appearance_radius_square'] = 'Almost square';
$language['appearance_radius_round'] = 'Very rounded';
$language['appearance_section_identity'] = 'Identity';
$language['appearance_brand'] = 'Displayed name';
$language['appearance_brand_help'] = 'Two parts: the first in regular, the second in bold, next to the logo. Empty: "super arfooo". Remember to put your directory\'s name here.';
$language['appearance_logo'] = 'Logo';
$language['appearance_logo_help'] = 'Replaces the rosette. Best: square or horizontal, transparent background (PNG or WebP).';
$language['appearance_favicon'] = 'Site icon (favicon)';
$language['appearance_favicon_help'] = 'The small image shown in the browser tab, in bookmarks and in Google results. Upload a square image at least 192 pixels wide, on a transparent background if you can. Empty: the rosette.';
$language['appearance_hero'] = 'Home page illustration';
$language['appearance_hero_help'] = 'Takes the place of the deep-link ladder at the top of the home page. Ideal for a mascot.';
$language['appearance_empty'] = 'Homepage image until a site is published';
$language['appearance_404'] = '"Page not found" illustration';
$language['appearance_image_help'] = 'PNG, JPEG, WebP or GIF, 3 MB at most. The image is resized and re-encoded automatically.';
$language['appearance_remove'] = 'Remove this image';
$language['appearance_section_masthead'] = 'Top-of-page image';
$language['appearance_masthead_intro'] = 'A large image in your own colours, shown at the top of the pages whatever the theme: your mascot, your town, your world. It links to the home page and adapts to phones by itself.';
$language['appearance_masthead_image'] = 'Image';
$language['appearance_masthead_image_help'] = 'A wide, low image, for example 1,600 × 400 pixels. PNG, JPEG, WebP or GIF, 3 MB at most. It is re-encoded, and a lighter copy is served to small screens.';
$language['appearance_masthead_small'] = 'Phone version';
$language['appearance_masthead_small_help'] = 'Optional. Text inside the image becomes unreadable once it shrinks: upload a taller image here, for example 800 × 400 pixels. It replaces the main image on screens narrower than 640 pixels.';
$language['appearance_masthead_fit'] = 'Layout';
$language['appearance_masthead_fit_cover'] = 'Full-width band';
$language['appearance_masthead_fit_whole'] = 'Whole image';
$language['appearance_masthead_fit_help'] = 'The band fills the window from edge to edge and crops the image when it would become too tall or too low. The whole image is never cropped or enlarged: on a large screen, the band extends the colour of its edges.';
$language['appearance_masthead_focus'] = 'Part to keep';
$language['appearance_masthead_focus_center'] = 'The centre';
$language['appearance_masthead_focus_left'] = 'The left';
$language['appearance_masthead_focus_right'] = 'The right';
$language['appearance_masthead_focus_top'] = 'The top';
$language['appearance_masthead_focus_bottom'] = 'The bottom';
$language['appearance_masthead_focus_help'] = 'Used by the full-width band: this is the part of the image that stays visible when it is cropped.';
$language['appearance_masthead_place'] = 'Position';
$language['appearance_masthead_place_top'] = 'At the very top, above the menu';
$language['appearance_masthead_place_under'] = 'Under the menu';
$language['appearance_masthead_scope'] = 'Pages';
$language['appearance_masthead_scope_all'] = 'All pages';
$language['appearance_masthead_scope_home'] = 'Home page only';
$language['appearance_section_css'] = 'Custom styles';
$language['appearance_css'] = 'CSS';
$language['appearance_css_help'] = 'To go further, in CSS. The theme colours are available as variables, for example var(--accent).';
$language['appearance_reset'] = 'Back to the theme\'s look (clears all these settings)';
$language['appearance_reset_confirm'] = 'Go back to the theme\'s look? Your logo, site icon, illustrations and banner will be deleted from the server, along with the displayed name and your CSS. This cannot be undone.';
$language['appearance_themes_title'] = 'Themes.';
$language['appearance_themes_help'] = 'A child theme only contains what it changes: a theme.json file naming its parent theme, css/theme.css and the modified templates. Everything else comes from the parent theme, so it survives updates.';
$language['appearance_error_upload'] = 'The image could not be saved.';
$language['appearance_error_size'] = 'Image too heavy: 3 MB at most.';
$language['appearance_error_format'] = 'Format not accepted: PNG, JPEG, WebP or GIF.';

// Mises à jour
$language['dbUpdate_title'] = 'Database update';
$language['dbUpdate_intro'] = 'After uploading the files of a new Super Arfooo version, click here to bring the database up to date. A full backup is made just before.';
$language['dbUpdate_applied'] = 'Updates already applied';
$language['dbUpdate_pending'] = 'Updates to apply';
$language['dbUpdate_button'] = 'Update the database now';
$language['dbUpdate_backup_help'] = 'The backup is saved in the directory\'s save/ folder. Restore it from System > Restore.';
$language['dbUpdate_uptodate'] = 'The database is up to date.';
$language['dbUpdate_done'] = 'Update complete.';
$language['dbUpdate_error'] = 'The update stopped:';
$language['dbUpdate_backup'] = 'Backup made before the update';
$language['dbUpdate_bad_token'] = 'Form expired: reload the page and try again.';
$language['dbUpdate_backup_failed'] = 'The database backup failed (save/ folder not writable, or disk full). The database was not changed.';
$language['dbUpdate_without_backup'] = 'I have made my own backup: update the database without the automatic backup.';
$language['selfUpdate_step_removed'] = 'Files dropped from this version removed';
$language['selfUpdate_step_dbpending'] = 'The files are up to date but the database is not: finish in System > Database update, which resumes where it stopped';
$language['dbUpdate_banner'] = 'The database needs an update';
$language['dbUpdate_banner_link'] = 'Update now';
$language['update_banner'] = 'New Super Arfooo version available:';
$language['update_banner_link'] = 'See what\'s new and download';
$language['update_banner_button'] = 'Update now';
$language['update_badge'] = 'New version available';
$language['selfUpdate_progress'] = 'Update in progress. Do not close this page: it usually takes one to two minutes.';

$language['update_check_label'] = 'Check daily whether a new Super Arfooo version is available';
$language['update_check_help'] = 'The directory reads the version file published on super-webmaster.com (at most once a day). With a licence key, it sends its key, its address and its version at the same time. Announcements only show in the administration.';

// Anti-spam protection: invisible Cloudflare Turnstile, honeypot, delay, disposable emails
$language['antispam_title'] = 'Anti-spam protection';
// Sign-in with Google and Facebook (1.5.0)
$language['social_title'] = 'Sign-in with Google and Facebook';
$language['social_intro'] = 'Your webmasters create their account and sign in with one click using their Google or Facebook account, with no password to remember. The directory only receives their name and their email address, already confirmed by Google or Facebook. Each button appears on the sign-in page as soon as its app is set up here. Both apps are free.';
$language['social_saved'] = 'Settings saved.';
$language['social_token'] = 'The page expired: nothing was saved. Please try again.';
$language['social_registration_off'] = 'Webmaster registration is closed (General settings): the buttons will not show while it stays closed.';
$language['social_state_on'] = 'Active';
$language['social_state_off'] = 'Not set up yet';
$language['social_copy_title'] = 'To copy into Google and Facebook';
$language['social_home'] = 'Home page';
$language['social_domain'] = 'Domain';
$language['social_privacy'] = 'Privacy policy and terms of service';
$language['social_deletion'] = 'Data deletion instructions';
$language['social_icon'] = 'Icon';
$language['social_icon_help'] = 'A square image of the directory\'s logo: 1024 × 1024 pixels for Facebook, 120 × 120 pixels for Google.';
$language['social_google_title'] = 'Google';
$language['social_google_step1'] = 'Open <a href="https://console.cloud.google.com/projectcreate" target="_blank" rel="noopener">console.cloud.google.com</a> with a Google account and create a project named after the directory.';
$language['social_google_step2'] = '"Google Auth Platform" menu, then "Get started": app name (the directory\'s name), support email, audience "External", then your contact email.';
$language['social_google_step3'] = '"Branding": home page, privacy policy, terms of service and authorized domain, copied from the box above. Without brand verification, Google does not show the directory\'s name to visitors. To get it, add the logo (square, 120 × 120 pixels) and verify your domain in Search Console: the check takes from a few minutes to three business days.';
$language['social_google_step4'] = '"Audience": click "Publish app". While it stays in testing, only accounts added by hand can sign in.';
$language['social_google_step5'] = '"Clients", then "Create client": type "Web application", and this address under "Authorized redirect URIs":';
$language['social_google_step6'] = 'Copy the client ID and client secret below, then save.';
$language['social_google_id'] = 'Client ID';
$language['social_google_secret'] = 'Client secret';
$language['social_facebook_title'] = 'Facebook';
$language['social_facebook_step1'] = 'Open <a href="https://developers.facebook.com/apps/" target="_blank" rel="noopener">developers.facebook.com/apps</a> with your Facebook account (register as a developer if Facebook asks), then "Create app".';
$language['social_facebook_step2'] = 'App name: the directory\'s name. Use case: "Authenticate and request data from users with Facebook Login". No business portfolio needed.';
$language['social_facebook_step3'] = '"Use cases", "Customize": add the "email" permission ("public_profile" is already there), then, in the Facebook Login settings, this address under "Valid OAuth Redirect URIs":';
$language['social_facebook_step4'] = '"App settings", "Basic": domain, privacy policy URL, terms of service URL, data deletion instructions URL, icon and category, copied from the box above. Save.';
$language['social_facebook_step5'] = 'In "Use cases", check that "email" and "public_profile" have "Advanced access" (otherwise only the app\'s admins can sign in), then publish the app ("Publish" button, "Live" mode).';
$language['social_facebook_step6'] = 'Copy the App ID and App secret below ("App settings", "Basic"), then save.';
$language['social_facebook_id'] = 'App ID';
$language['social_facebook_secret'] = 'App secret';
$language['social_secret_saved'] = 'saved, leave empty to keep it';
$language['social_secret_clear'] = 'Delete the saved secret (the button disappears)';
$language['social_try'] = 'Try it';
$language['social_try_help'] = 'Opens the sign-in in a new tab, like a visitor: sign out of the admin area first, or use a private window.';
$language['social_save'] = 'Save';
$language['geoCountries_title'] = 'Countries covered';
$language['geoCountries_intro'] = 'The directory ships with 40 countries. Choose the ones yours covers: an unchecked country disappears from the browse-by-location page, from the submission form and from the sitemap. Its listings stay in the directory, in their categories.';
$language['geoCountries_count'] = 'countries covered right now.';
$language['geoCountries_presets'] = 'Ready-made choices';
$language['geoCountries_preset_france'] = 'France only';
$language['geoCountries_preset_francophone'] = 'French-speaking countries';
$language['geoCountries_preset_anglophone'] = 'English-speaking countries';
$language['geoCountries_preset_all'] = 'All 40 countries';
$language['geoCountries_preset_europe_fr'] = 'France, Belgium, Switzerland, Luxembourg, Monaco';
$language['geoCountries_presets_help'] = 'One click applies the choice at once and replaces the boxes checked below. French-speaking: France, Belgium, Switzerland, Luxembourg, Monaco, Canada, Morocco, Algeria, Tunisia, Senegal, Ivory Coast, Cameroon, Madagascar. English-speaking: United States, United Kingdom, Ireland, Canada, Australia, New Zealand, South Africa, India.';
$language['geoCountries_pick'] = 'Country by country';
$language['geoCountries_europe'] = 'Europe';
$language['geoCountries_america'] = 'Americas';
$language['geoCountries_africa'] = 'Africa';
$language['geoCountries_asia'] = 'Asia';
$language['geoCountries_oceania'] = 'Oceania';
$language['geoCountries_sites'] = 'listings';
$language['geoCountries_enabled'] = 'Browse by location open (location page, place in the submission form)';
$language['geoCountries_restrict'] = 'Only accept sites from the checked countries';
$language['geoCountries_restrict_help'] = 'The site country becomes mandatory in the submission form, with only the checked countries. A domain extension, a calling code or a country name that does not match becomes an alert for the moderator, and the listing is not validated automatically. The IP address does not count: people living abroad can still submit. Requires browse by location to be open.';
$language['geoCountries_saved'] = 'Countries saved.';
$language['geoCountries_see'] = 'See the browse-by-location page';
$language['geoCountries_none'] = 'Check at least one country. To stop showing any place, uncheck the box Browse by location open instead.';
$language['antispam_saved'] = 'Settings saved.';
$language['antispam_check_ok'] = 'Settings saved. Cloudflare accepts your secret key: Turnstile now protects your forms. Also look at the site key test below.';
$language['antispam_check_bad_secret'] = 'Cloudflare rejects this secret key. Copy the Secret Key again from the Cloudflare Turnstile page (your widget, Settings button), then save again. Meanwhile Turnstile checks nothing: only the honeypot and the delay protect your forms.';
$language['antispam_check_unreachable'] = 'Settings saved, but Cloudflare did not answer: the secret key could not be checked. Save again in a few minutes. If it keeps happening, your host may block outgoing connections: ask it to allow challenges.cloudflare.com.';
$language['antispam_check_missing'] = 'Turnstile is ticked, but a key is missing: it stays off. Paste the Site Key and the Secret Key, then save.';
$language['antispam_intro'] = 'Your directory protects seven forms against bots: webmaster registration, submitting a site without an account, the contact page, contacting a webmaster, reporting a problem, forgotten password and newsletter subscription. Your visitors have no code to copy and no image to decipher.';
$language['antispam_state_title'] = 'What protects your forms today';
$language['antispam_state_trap'] = 'Honeypot field and minimum delay: on.';
$language['antispam_state_trap_desc'] = 'Always on, nothing to set. A bot that fills the hidden field, or sends the form less than 3 seconds after opening it, is rejected.';
$language['antispam_state_turnstile_on'] = 'Cloudflare Turnstile: on.';
$language['antispam_state_turnstile_on_desc'] = 'Every submission is checked by Cloudflare, with nothing shown to the visitor.';
$language['antispam_state_turnstile_off'] = 'Cloudflare Turnstile: not set up yet.';
$language['antispam_state_turnstile_off_desc'] = 'It stops the bots the honeypot misses. Follow the 4 steps below: it takes about ten minutes.';
$language['antispam_state_disposable_on'] = 'Disposable email addresses: rejected.';
$language['antispam_state_disposable_on_desc'] = 'domains blocked.';
$language['antispam_state_disposable_off'] = 'Disposable email addresses: accepted (blocking is turned off below).';
$language['antispam_turnstile_title'] = 'Cloudflare Turnstile (free, recommended)';
$language['antispam_turnstile_intro'] = 'Turnstile checks in the background that the visitor is a human. In invisible mode, there is no checkbox and no image. The service is free, and your domain name stays where it is: nothing to change at your host.';
$language['antispam_step1'] = '<strong>Create a free Cloudflare account</strong> at <a href="https://dash.cloudflare.com/sign-up" target="_blank" rel="noopener">dash.cloudflare.com/sign-up</a>. An email address and a password are enough. If Cloudflare offers to add a domain, skip that step.';
$language['antispam_step2'] = '<strong>Open the Turnstile page</strong>: <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank" rel="noopener">direct link</a>, or Turnstile in the left menu of the dashboard. Click <strong>Add widget</strong>.';
$language['antispam_step3'] = '<strong>Fill in the Cloudflare form</strong>:';
$language['antispam_step3_name'] = '<em>Widget name</em>: the name of your directory, to find it again;';
$language['antispam_step3_host'] = '<em>Hostname Management</em>: add the domain name of your directory, without https://:';
$language['antispam_step3_mode'] = '<em>Widget Mode</em>: choose <strong>Invisible</strong>;';
$language['antispam_step3_rest'] = 'leave the rest as it is (<em>Region</em>: Rest of World, <em>Pre-clearance</em>: No), then click <strong>Create</strong>.';
$language['antispam_step4'] = '<strong>Copy the two keys</strong> Cloudflare shows: the <em>Site Key</em> into the first field below, the <em>Secret Key</em> into the second. Tick Enable Turnstile and click Save. The directory checks the secret key with Cloudflare right away, and a test of the site key appears under the fields.';
$language['antispam_enable'] = 'Turnstile';
$language['antispam_enable_label'] = 'Turn on Turnstile for the seven forms';
$language['antispam_site_key'] = 'Site Key (public key)';
$language['antispam_secret_key'] = 'Secret Key';
$language['antispam_secret_saved'] = 'Saved (leave empty to keep it)';
$language['antispam_secret_clear'] = 'Delete the saved key';
$language['antispam_secret_help'] = 'It is never shown again. Do not share it.';
$language['antispam_live_test'] = 'Site key test';
$language['antispam_live_test_running'] = 'Testing';
$language['antispam_live_test_ok'] = 'The site key works on this address.';
$language['antispam_live_test_ko'] = 'Cloudflare rejects the site key on this address. Check the Site Key, and that the domain name of the directory is listed in the widget (Hostname Management). Until this is fixed, your visitors cannot send any form: untick Turnstile meanwhile.';
$language['antispam_privacy_note'] = 'Cloudflare asks sites using invisible mode to mention its privacy addendum. When Turnstile is on, a paragraph mentions it automatically at the bottom of the Terms of use page of your directory.';
$language['antispam_test_keys'] = 'On a test copy (localhost), use the Cloudflare test keys: Site Key 1x00000000000000000000BB and Secret Key 1x0000000000000000000000000000000AA. They let everything through: never keep them on the live directory.';
$language['antispam_disposable_title'] = 'Disposable email addresses';
$language['antispam_disposable_intro'] = 'A disposable address (yopmail.com, mailinator.com...) is created in one click and vanishes a few minutes later. Spammers use them to sign up without leaving a trace. The directory rejects them at webmaster sign-up, site submission and in the contact forms. The list comes from the public disposable-email-domains project and is updated with Super Arfooo.';
$language['antispam_disposable_enable'] = 'Disposable addresses';
$language['antispam_disposable_enable_label'] = 'Reject disposable email addresses';
$language['antispam_domains'] = 'domains';
$language['antispam_exceptions'] = 'Domains to accept anyway';
$language['antispam_exceptions_help'] = 'One per line, for example myprovider.com. Useful if a genuine webmaster is rejected.';
$language['antispam_more_domains'] = 'To reject another domain, add *@domain.com in';
$language['antispam_save'] = 'Save';

// Translations (1.7.0): Translations page, category form, guide language
$language['menuMenuHeader_translations'] = 'Translations';
$language['menuLeftTranslations_title'] = 'Translations';
$language['menuLeftTranslations_texts'] = 'Texts and content';
$language['menuLeftTranslations_languages'] = 'Active languages (Settings)';
$language['translation_title'] = 'Translations';
$language['translation_intro'] = 'Choose a language and a part, then edit the translations right in the list. Only changed lines are saved. An emptied translation goes back to the text shipped with the script, or else to the English text.';
$language['translation_language'] = 'Language';
$language['translation_part'] = 'Part';
$language['translation_search'] = 'Search';
$language['translation_only_missing'] = 'Only texts still to translate';
$language['translation_show'] = 'Show';
$language['translation_overall'] = 'Translated overall';
$language['translation_part_site'] = 'Public site';
$language['translation_part_admin'] = 'Administration';
$language['translation_part_moderation'] = 'Moderation';
$language['translation_part_category'] = 'Categories';
$language['translation_part_custommessage'] = 'Pages and emails';
$language['translation_part_setting'] = 'Settings';
$language['translation_part_partner'] = 'Partners';
$language['translation_col_key'] = 'Key or content';
$language['translation_col_reference'] = 'Reference';
$language['translation_col_translation'] = 'Translation';
$language['translation_col_status'] = 'Status';
$language['translation_status_db'] = 'Translated here';
$language['translation_status_file'] = 'Language file';
$language['translation_status_missing'] = 'To translate';
$language['translation_rows'] = 'lines';
$language['translation_page'] = 'Page';
$language['translation_save'] = 'Save the translations of this page';
$language['translation_empty'] = 'No line matches.';
$language['translation_default_content'] = 'Content in the default language is edited on its own pages: categories, settings, emails, partners. Choose another language to translate it.';
$language['translation_not_active'] = 'This language is not active on the public site yet. To turn it on, tick it in Settings, Directory languages, then save.';
$language['translation_fallback_note'] = 'This language has no text file shipped with the script: until a text is translated here, the site shows it in English.';
$language['translation_urlname_note'] = 'Translated free address: lowercase letters, digits and hyphens. If another category already uses it in this language, a number is added at the end.';
$language['translation_lang_default'] = 'default language';
$language['translation_lang_active'] = 'active';
$language['translation_lang_inactive'] = 'inactive';
$language['translation_add_title'] = 'Add a language';
$language['translation_add_intro'] = 'Choose the language (ISO 639-1 code) and the name shown in the language switcher. It does not appear on the site yet: translate its texts here first, then turn it on in Settings, Directory languages. A language added before keeps its translations: choosing it again only changes its name.';
$language['translation_add_code'] = 'Language';
$language['translation_add_name'] = 'Displayed name (optional)';
$language['translation_add_name_help'] = 'The name of the language in that language, for example Italiano. Left empty, the name from the list is used.';
$language['translation_add_button'] = 'Add the language';
$language['translation_export_title'] = 'Export a language pack';
$language['translation_export_intro'] = 'A JSON file with every translation of the chosen language: interface texts and directory content. It can be imported here again or on another Super Arfooo directory. Categories are identified by their number and by their free address.';
$language['translation_export_button'] = 'Download the pack';
$language['translation_import_title'] = 'Import a language pack';
$language['translation_import_intro'] = 'Send a file exported by this page. Nothing is written before you confirm: you first see what the pack holds, part by part.';
$language['translation_import_file'] = 'Pack file (.json)';
$language['translation_import_button'] = 'Read the pack';
$language['translation_preview_title'] = 'Pack ready to import';
$language['translation_preview_lang'] = 'language';
$language['translation_preview_col_part'] = 'Part';
$language['translation_preview_col_entries'] = 'In the pack';
$language['translation_preview_col_new'] = 'New';
$language['translation_preview_col_same'] = 'Already identical';
$language['translation_preview_col_conflicts'] = 'Different from existing';
$language['translation_preview_col_unknown'] = 'No match';
$language['translation_preview_note'] = 'Without the box below, only missing translations are added. No match: category, page or partner missing from this directory, or content in the default language.';
$language['translation_preview_overwrite'] = 'Also replace existing translations that differ from the pack';
$language['translation_preview_apply'] = 'Import';
$language['translation_preview_cancel'] = 'Cancel';
$language['translation_notice_saved'] = 'Translations saved:';
$language['translation_notice_pack_imported'] = 'Pack imported. Translations written:';
$language['translation_notice_token'] = 'Form expired. Reload the page, then try again.';
$language['translation_notice_bad_code'] = 'This language code does not exist in ISO 639-1.';
$language['translation_notice_shipped'] = 'This language already ships with the script: tick it directly in Settings.';
$language['translation_notice_language_added'] = 'Language added. Translate its texts below, then turn it on in Settings when it is ready.';
$language['translation_notice_language_renamed'] = 'Language name saved.';
$language['translation_notice_pack_ready'] = 'Pack read without error. Check the preview at the bottom of the page, then confirm the import.';
$language['translation_notice_pack_cancelled'] = 'Import cancelled: nothing was written.';
$language['translation_notice_pack_expired'] = 'The pack you sent is no longer available. Send it again.';
$language['translation_notice_pack_error_upload'] = 'No file received. Choose the pack file, then try again.';
$language['translation_notice_pack_error_size'] = 'File too large: 20 MB at most.';
$language['translation_notice_pack_error_json'] = 'This file is not readable JSON.';
$language['translation_notice_pack_error_format'] = 'This file is not a Super Arfooo language pack.';
$language['translation_notice_pack_error_version'] = 'Unknown pack version: this file probably comes from a newer version of the script.';
$language['translation_notice_pack_error_code'] = 'The language code of the pack is not valid.';
$language['translation_notice_pack_error_structure'] = 'The pack content is malformed: a part, a field or a text is not valid. Nothing was written.';
$language['translation_notice_pack_error_empty'] = 'This pack holds no translation.';
$language['translation_field_name'] = 'name';
$language['translation_field_urlName'] = 'free address';
$language['translation_field_title'] = 'title';
$language['translation_field_description'] = 'text';
$language['translation_field_metaDescription'] = 'description for search engines';
$language['translation_field_headerDescription'] = 'H1 title';
$language['translation_field_navigationName'] = 'short navigation name';
$language['translation_field_userText'] = 'note for the administrator';
$language['translation_field_value'] = 'value';
$language['translation_setting_siteTitle'] = 'Directory title';
$language['translation_setting_siteDescription'] = 'Directory description';
$language['translation_setting_directoryProfiles'] = 'Official profiles of the directory';
$language['translation_setting_defaultShareImage'] = 'Sharing image (address)';
$language['categoryEdit_translations'] = 'Translations';
$language['categoryEdit_translations_help'] = 'An empty field falls back to the default language text (for the name: the English name if there is one). The translated free address is used under the language prefix; the same can be done for every category in Translations.';
$language['categoryEdit_url_name'] = 'Free address';
$language['categoryEdit_url_name_help'] = 'Part of the address of the category page. Left empty when creating: taken from the name. Changing it breaks the links already pointing to the old address.';
$language['guide_language'] = 'Page language';
$language['guide_language_help'] = 'The page only exists at the address of its language (under its prefix, /en/ for English) and in the list of that language.';
$language['guide_translation_of'] = 'Translation of';
$language['guide_translation_of_none'] = 'None: original page';
$language['guide_translation_of_help'] = 'Choose the page this one translates: both pages point to each other for search engines (hreflang).';
$language['guide_error_translation'] = 'The chosen original page does not exist or is not of the same kind.';
$language['guide_error_translation_language'] = 'A translation must be in another language than its original page.';

$language['paymentLog_h2'] = 'Payment errors';
$language['paymentLog_intro'] = 'Payments that failed because of a technical problem in the last 90 days, with the cause and what to do. A customer who gives up, or whose bank declines the card, is not listed here.';
$language['paymentLog_none'] = 'No error recorded.';
$language['paymentLog_th_when'] = 'Last seen';
$language['paymentLog_th_method'] = 'Payment method';
$language['paymentLog_th_problem'] = 'Problem';
$language['paymentLog_th_advice'] = 'What to do';
$language['paymentLog_times'] = 'times';
$language['paymentLog_step_start'] = 'Going to the payment page';
$language['paymentLog_step_button'] = 'PayPal button';
$language['paymentLog_step_return'] = 'Customer coming back';
$language['paymentLog_step_webhook'] = 'Stripe notification';
$language['paymentLog_step_refund'] = 'Refund';
$language['paymentLog_cause_unreachable'] = 'The payment service does not answer';
$language['paymentLog_advice_unreachable'] = 'Often temporary. If the error comes back, ask your host whether the server can reach api.stripe.com and api-m.paypal.com.';
$language['paymentLog_cause_service'] = 'Outage or overload at the payment service';
$language['paymentLog_advice_service'] = 'Nothing to change in the directory. Check status.stripe.com or paypal-status.com, then try again.';
$language['paymentLog_cause_credentials'] = 'Key or credentials refused';
$language['paymentLog_advice_credentials'] = 'Copy the secret key again from your Stripe or PayPal account, and check that test mode matches the key.';
$language['paymentLog_cause_permission'] = 'The key lacks some rights';
$language['paymentLog_advice_permission'] = 'In Stripe, give the restricted key write access to Checkout Sessions and Refunds, or create a key that has it.';
$language['paymentLog_cause_request'] = 'Payment request refused';
$language['paymentLog_advice_request'] = 'Read the technical message: a currency, amount or option your account does not accept. Fix the payment method setting, then try again.';
$language['paymentLog_cause_paypal'] = 'PayPal button refused by Stripe';
$language['paymentLog_advice_paypal'] = 'The customer got the usual Stripe page instead. Turn on PayPal in Stripe (Settings > Payment methods) or turn off the PayPal button in the directory.';
$language['paymentLog_cause_unconfirmed'] = 'Customer came back without a confirmed payment';
$language['paymentLog_advice_unconfirmed'] = 'Look for this payment in Stripe or PayPal. If it was collected, approve the order by hand; otherwise there is nothing to do.';
$language['paymentLog_cause_mismatch'] = 'Amount or currency different from the order';
$language['paymentLog_advice_mismatch'] = 'The money was collected but the order is still unpaid. Compare both amounts in Stripe, then approve the order or refund the customer.';
$language['paymentLog_cause_signature'] = 'Stripe notification refused: wrong signature';
$language['paymentLog_advice_signature'] = 'Copy the signing secret again from Stripe (Developers > Webhooks) into the Stripe setting. Without it, a customer who closes the page after paying does not get the order.';
$language['paymentLog_cause_refund'] = 'Refund not accepted';
$language['paymentLog_advice_refund'] = 'Make the refund from your Stripe or PayPal account, then tell the customer.';
$language['paymentLog_key_h2'] = 'Monitoring by another tool';
$language['paymentLog_key_intro'] = 'A monitoring tool can read these errors as JSON, with a key sent in the X-Arfooo-Key header. The key opens nothing else. Address to read:';
$language['paymentLog_key_new'] = 'Copy this key now, it will not be shown again:';
$language['paymentLog_key_on'] = 'Reading is open with a key.';
$language['paymentLog_key_off'] = 'Reading is closed: no key.';
$language['paymentLog_key_create'] = 'Create a key';
$language['paymentLog_key_replace'] = 'Replace the key';
$language['paymentLog_key_remove'] = 'Delete the key';

if ($languageName == 'English')
{
    foreach ($language as $key => $val)
    {
        if ($val == '')
            $language[$key] = $key;
    }
}

?>