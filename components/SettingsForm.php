<?php
/**
 * Super Arfooo - formulaire des réglages généraux (Configurations), décrit en données
 *
 * Écrit en novembre 2026 : remplace les quelque 120 lignes de tableau écrites une à une dans
 * admin/templates/arfooo/setting/index.tpl, qui les affiche maintenant avec une seule boucle.
 * Les valeurs sont remplies par le navigateur (admin/javascript/setting/indexOnLoad.js) à partir de settingJSON.
 * Les libellés sont des clés de langue de l'administration, traduites à l'affichage.
 */
class SettingsForm
{
    /** Sections : [ancre, titre, lignes] ; la première n'a ni ancre ni titre */
    private static function definition()
    {
        // Formats de date proposés ; un format personnalisé déjà réglé (annuaire repris) est ajouté, jamais écrasé
        $dates = array('d-m-Y' => 'settingIndex_date_dmy_dash', 'd/m/Y' => 'settingIndex_date_dmy_slash', 'd.m.Y' => 'settingIndex_date_dmy_dot',
                       'Y-m-d' => 'settingIndex_date_ymd', 'm/d/Y' => 'settingIndex_date_mdy');
        $current = (string) Config::get('dateFormat');
        if ($current !== '' && !isset($dates[$current])) {
            $dates[$current] = $current;
        }
        return array(
            array('', '', array(
                // Langues de l'annuaire (1.7.0) : langues actives, puis langue par défaut (sans préfixe d'adresse)
                self::row('settingIndex_active_languages', array(self::activeLanguages('languages')), array('tip' => 'settingIndex_active_languages_desc')),
                self::row('settingIndex_default_language', array(self::languages('language')), array('tip' => 'settingIndex_default_language_desc')),
                // Listes publiques limitées aux fiches de la langue de la page (1.8.2, Lang::listsByLanguage)
                self::row('settingIndex_lists_by_language', array(self::choice('siteListsByLanguage', array('0' => 'settingIndex_lists_all_languages', '1' => 'settingIndex_lists_page_language'))), array('tip' => 'settingIndex_lists_by_language_desc')),
                self::row('settingIndex_dir_title', array(self::text('siteTitle', 'large')), array('tip' => 'settingIndex_dir_title_desc')),
                self::row('settingIndex_dir_meta_desc', array(self::text('siteDescription', 'large')), array('tip' => 'settingIndex_dir_meta_desc_desc')),
                self::row('settingIndex_share_image', array(self::text('defaultShareImage', 'large')), array('tip' => 'settingIndex_share_image_desc')),
                self::row('settingIndex_profiles', array(self::textarea('directoryProfiles')), array('tip' => 'settingIndex_profiles_desc')),
                self::row('settingIndex_empty_category_words', array(self::text('emptyCategoryIndexMinWords')), array('tip' => 'settingIndex_empty_category_words_desc')),
                self::row('settingIndex_admin_email', array(self::text('adminEmail', 'large'))),
                self::row('settingIndex_dir_url', array(self::text('siteRootUrl', 'large'))),
                self::row('settingIndex_date_format', array(self::select('dateFormat', $dates))),
                self::row('settingIndex_url_rewrite', array(self::yesNo('urlRewriting'))),
                self::row('settingIndex_url_rewrite_mode', array(self::choice('advancedUrlRewritingEnabled', array('0' => 'settingIndex_url_rewrite_mode_standard', '1' => 'settingIndex_url_rewrite_mode_advanced'))), array('tip' => 'settingIndex_url_rewrite_mode_desc')),
                self::row('settingIndex_url_rewrite_parents', array(self::yesNo('advancedUrlRewritingParentsEnabled')), array('tip' => 'settingIndex_url_rewrite_parents_desc')),
                self::row('settingIndex_sites_in_parent_categories', array(self::choice('sitesInParentCategoriesEnabled', array('0' => 'settingIndex_sites_in_own_category', '1' => 'settingIndex_sites_in_parent_too'))), array('tip' => 'settingIndex_sites_in_parent_categories_desc')),
                self::row('settingIndex_order_by', array(self::select('sitesSortyBy', array('creationDate' => 'settingIndex_order_by_date', 'referrerTimes' => 'settingIndex_order_by_ref', 'siteTitle' => 'settingIndex_order_by_alph')))),
                self::row('settingIndex_domain', array(self::text('maxCategoriesCountPerSite'))),
                self::row('settingIndex_domain_subpage', array(self::text('maxSubpagesCountPerSite'))),
                self::row('settingIndex_new_website', array(self::text('siteNoveltyPeriod'))),
                self::row('settingIndex_number_char_page', array(self::text('numberOfCharactersForItemDescription')), array('tip' => 'settingIndex_number_char_page_desc')),
                self::row('settingIndex_vertical_menu', array(self::yesNo('categoriesInLeftMenuEnabled'))),
                self::row('settingIndex_display_news', array(self::yesNo('newsEnabled'))),
                self::row('settingIndex_display_top_rank', array(self::yesNo('topRankEnabled'))),
                self::row('settingIndex_display_geo', array(self::yesNo('geoEnabled'))),
                self::row('settingIndex_france_map_home', array(self::yesNo('franceMapOnHome')), array('tip' => 'settingIndex_france_map_home_desc')),
                self::row('settingIndex_display_allcat', array(self::yesNo('allCategoriesPageEnabled'))),
                self::row('settingIndex_display_contact', array(self::yesNo('contactPageEnabled'))),
                self::row('settingIndex_number_website_cat', array(self::text('sitesPerPageInCategory'))),
                self::row('settingIndex_number_website_key', array(self::text('sitesPerPageInKeywords'))),
                self::row('settingIndex_number_website_search', array(self::text('sitesPerPageInSearch'))),
                self::row('settingIndex_number_website_top_rank', array(self::text('maxTopRankCount'))),
                self::row('settingIndex_home_latest_count', array(self::text('homeLatestCount')), array('tip' => 'settingIndex_home_latest_count_desc')),
                self::row('settingIndex_number_website_news', array(self::text('maxNewsCount'))),
                self::row('settingIndex_number_sub_cat', array(self::text('countOfSubcategoriesUnderCategory'))),
                self::row('settingIndex_display_keywords', array(self::yesNo('keywordsEnabled'))),
                self::row('settingIndex_number_keywords', array(self::text('maxKeywordsCountPerSite'))),
                self::row('settingIndex_display_tags', array(self::yesNo('tagCloudEnabled'))),
                self::row('settingIndex_display_before_tags', array(self::text('minNumberOfTagInTagCloud'))),
                self::row('settingIndex_number_tags', array(self::text('numberOfTagInTagCloud'))),
                self::row('settingIndex_top_ref_renew', array(self::text('deletionPeriodOfTopReferrers'), self::button('resetTopReferrersButton', 'settingIndex_button_renew_ref'))),
            )),
            array('detail', 'settingIndex_h2_detail_page', array(
                self::row('settingIndex_display_rss_feed', array(self::yesNo('remoteRssParsingEnabled'))),
                self::row('settingIndex_number_item_rss', array(self::text('numberOfItemsForRssParsing'))),
                self::row('settingIndex_number_char_rss', array(self::text('numberOfCharactersForRssParsing'))),
                self::row('settingIndex_number_days_delete_rss_cache', array(self::text('magpieRssCacheMaxAgeDays'))),
                self::row('settingIndex_display_company_info', array(self::yesNo('companyInfoEnabled'))),
                self::row('settingIndex_display_google_map', array(self::yesNo('googleMapEnabled'))),
                self::row('settingIndex_display_random_websites_detail_page', array(self::yesNo('showRandomSitesInDetails')), array('tip' => 'settingIndex_display_random_websites_detail_page_desc')),
                self::row('settingIndex_condition_common_keyword', array(self::yesNo('similarSiteKeywordMatch'))),
                self::row('settingIndex_number_random_websites_displayed_detail', array(self::text('randomSitesInDetailsCount'))),
                self::row('settingIndex_number_char_random_web', array(self::text('randomSitesInDetailsDescriptionLength'))),
                self::row('settingIndex_enable_comments', array(self::yesNo('commentsEnabled'))),
            )),
            array('images', 'settingIndex_h2_images_thumbs', array(
                self::row('settingIndex_display_image_beside_cat', array(self::yesNo('categoriesImages'))),
                self::row('settingIndex_image_beside_web', array(self::yesNo('sitesImages'))),
                self::row('settingIndex_enable_ascreen', array(self::yesNo('ascreenEnabled')), array('tip' => 'settingIndex_enable_ascreen_desc')),
                self::row('settingIndex_save_thumbs', array(self::yesNo('cacheSiteImagesEnabled'))),
                self::row('settingIndex_country_flag', array(self::yesNo('countryFlagsEnabled')), array('tip' => 'settingIndex_country_flag_desc')),
                self::row('settingIndex_enable_gallery_image', array(self::yesNo('itemGalleryImagesEnabled'))),
                self::row('settingIndex_images_uploaded', array(self::yesNo('firstGalleryImageForThumbEnabled')), array('tip' => 'settingIndex_images_uploaded_desc')),
                self::row('settingIndex_number_images_web', array(self::text('itemGalleryImagesMaxCount'))),
                self::row('settingIndex_image_weight', array(self::text('itemGalleryImageMaxWeight'), self::unit(_t('settingIndex_unit_kb')))),
                self::row('settingIndex_image_watermark', array(self::yesNo('imageWatermarkEnabled')), array('label2' => 'settingIndex_image_watermark_on')),
                self::row('settingIndex_dl_watermark', array(self::file('imageWatermarkFile'))),
                self::row('settingIndex_where_watermark', array(self::select('imageWatermarkPosition', array('t,r' => 'settingIndex_where_top_right', 't,l' => 'settingIndex_where_top_left', 'b,r' => 'settingIndex_where_bot_right', 'b,l' => 'settingIndex_where_bot_left')))),
                self::row('settingIndex_medium_image', array(self::size('mediumThumb'))),
                self::row('settingIndex_small_image', array(self::size('smallThumb'))),
                self::row('settingIndex_micro_image', array(self::size('microThumb'))),
            )),
            array('inscription', 'settingIndex_h2_website_registration', array(
                self::row('settingIndex_submission_available_type', array(self::select('availableSiteTypes', array('basic' => 'settingIndex_sub_free', 'premium' => 'settingIndex_sub_premium', 'both' => 'settingIndex_sub_both')))),
                self::row('settingIndex_registration_mandatory', array(self::yesNo('registrationOfWebmastersEnabled'))),
                self::row('settingIndex_dir_website_only', array(self::yesNo('urlMandatory')), array('tip' => 'settingIndex_dir_website_only_desc')),
                self::row('settingIndex_registration_open_desc', array(self::yesNo('inscriptionsOfSitesEnabled')), array('tip' => 'settingIndex_registration_open_desc')),
                self::row('settingIndex_validation_auto', array(self::yesNo('automaticSiteValidation'))),
                self::row('settingIndex_check_code_website', array(self::yesNo('inscriptionCheckHttpResponseCode')), array('tip' => 'settingIndex_check_code_website_desc')),
                self::row('settingIndex_page_reader_url', array(self::text('pageReaderUrl', 'large')), array('tip' => 'settingIndex_page_reader_url_desc')),
                self::row('settingIndex_char_availalbe_each_web', array(self::text('siteDescriptionMaxLength'))),
                self::row('settingIndex_char_mandatory_each_web', array(self::text('minSiteDescriptionLength'))),
                self::row('settingIndex_backlink_mandatory', array(self::yesNo('backLinkMandatory'))),
                self::row('settingIndex_backlink_html_code1', array(self::yesNo('backLinkHtmlCode1Enabled'))),
                self::row('settingIndex_backlink_html_code1_text', array(self::text('backLinkHtmlCode1Text', 'large')), array('tip' => 'settingIndex_backlink_html_code1_text_desc')),
                self::row('settingIndex_backlink_html_code1_url', array(self::text('backLinkHtmlCode1Url', 'large')), array('tip' => 'settingIndex_backlink_html_code1_url_desc')),
                self::row('settingIndex_backlink_html_code2', array(self::yesNo('backLinkHtmlCode2Enabled'))),
                self::row('settingIndex_backlink_html_code2_text', array(self::text('backLinkHtmlCode2Text', 'large')), array('tip' => 'settingIndex_backlink_html_code1_text_desc')),
                self::row('settingIndex_website_protocols', array(self::checks('supportedUrlSchemes', array('http' => 'settingIndex_protocol_http', 'https' => 'settingIndex_protocol_https'), true))),
                self::row('settingIndex_partnership', array(self::yesNo('partnershipSearchingEnabled')), array('tip' => 'settingIndex_partnership_desc')),
            )),
            array('htmlConfig', 'settingIndex_h2_html_settings', array(
                self::row('settingIndex_site_description_html_enabled_for_admin', array(self::yesNo('siteDescriptionHtmlEnabledAdmin'))),
                self::row('settingIndex_available_html_tags_for_admin', array(self::textarea('siteDescriptionHtmlAllowedTagsAdmin'))),
                self::row('settingIndex_available_css_attributes_for_admin', array(self::textarea('siteDescriptionHtmlAllowedCssPropertiesAdmin'))),
                self::row('settingIndex_site_description_html_enabled_for_users', array(self::yesNo('siteDescriptionHtmlEnabled'))),
                self::row('settingIndex_available_html_tags_for_users', array(self::textarea('siteDescriptionHtmlAllowedTags'))),
                self::row('settingIndex_available_css_attributes_for_users', array(self::textarea('siteDescriptionHtmlAllowedCssProperties'))),
            )),
            array('swpagerank', 'settingIndex_h2_swpagerank', array(
                self::row('settingIndex_swpagerank_enabled', array(self::yesNo('swPageRankEnabled')), array('help' => 'settingIndex_swpagerank_help')),
            )),
            array('indexnow', 'settingIndex_h2_indexnow', array(
                self::row('settingIndex_indexnow_enabled', array(self::yesNo('indexNowEnabled')), array('help' => 'settingIndex_indexnow_help')),
            )),
            array('emails', 'settingIndex_h2_email', array(
                self::row('settingIndex_email_confirm', array(self::yesNo('emailConfirmationEnabled')), array('tip' => 'settingIndex_email_confirm_desc')),
                self::row('settingIndex_email_approved_website', array(self::yesNo('informWebmastersForAdminValidateDecision'))),
                self::row('settingIndex_email_banned_website', array(self::yesNo('informWebmastersForAdminBanDecision'))),
                self::row('settingIndex_email_submit_website', array(self::yesNo('informWebmastersForAdminDecisions'))),
                self::row('settingIndex_email_submit_website_admin', array(self::yesNo('sendEmailsOnInscriptionAndApproval'))),
                self::row('settingIndex_email_submit_comment_admin', array(self::yesNo('sendEmailsOnComment'))),
                self::row('settingIndex_email_submit_error_admin', array(self::yesNo('sendEmailsOnSiteProblem'))),
                self::row('settingIndex_email_newsletter', array(self::yesNo('newsletterEnabled'))),
            )),
            array('stats', 'settingIndex_h2_stats', array(
                self::row('settingIndex_display_stats', array(self::yesNo('statisticsEnabled')), array('label2' => 'settingIndex_stats_on')),
                self::row('settingIndex_display_approved_websites', array(self::yesNo('displayValidatedSitesCount'))),
                self::row('settingIndex_display_pending_websites', array(self::yesNo('displayWaitingSitesCount'), self::help('settingIndex_waiting_zero_help'))),
                self::row('settingIndex_display_rejected_websites', array(self::yesNo('displayRefusedSitesCount'), self::threshold('refusedSitesCountMin', 'settingIndex_count_sites'), self::help('settingIndex_count_threshold_help'))),
                self::row('settingIndex_display_ban_websites', array(self::yesNo('displayBannedSitesCount'), self::threshold('bannedSitesCountMin', 'settingIndex_count_sites'), self::help('settingIndex_count_threshold_help'))),
                self::row('settingIndex_display_numb_cat', array(self::yesNo('displayAllCategoriesCount'))),
                self::row('settingIndex_display_numb_keyword', array(self::yesNo('displayKeywordsCount'))),
                self::row('settingIndex_display_numb_webmasters', array(self::yesNo('displayWebmastersCount'), self::threshold('webmastersCountMin', 'settingIndex_count_webmasters'), self::help('settingIndex_count_threshold_help'))),
            )),
            array('searcher', 'settingIndex_h2_search_engine', array(
                self::row('settingIndex_search_advanced', array(self::yesNo('advancedSearchEnabled'))),
                self::row('settingIndex_search_like', array(self::yesNo('searchEngineLikeMethodEnabled')), array('tip' => 'settingIndex_search_like_desc')),
                self::row('settingIndex_search_like_min', array(self::text('searchEngineLikeMethodWordMinLength'))),
                self::row('settingIndex_search_like_max', array(self::text('searchEngineLikeMethodWordMaxLength'))),
                self::row('settingIndex_search_operator', array(self::choice('searchEngineWordDefaultOperator', array('AND' => 'settingIndex_search_operator_and', 'OR' => 'settingIndex_search_operator_or')))),
                self::row('settingIndex_search_fields', array(self::checks('searchEngineSearchIn', array('siteTitle' => 'settingIndex_search_fields_title', 'description' => 'settingIndex_search_fields_desc', 'url' => 'settingIndex_search_fields_url')))),
            )),
            array('cache', 'settingIndex_cache_optimization', array(
                self::row('settingIndex_enable_gzip', array(self::yesNo('httpGzipCompressionEnabled'))),
                self::row('settingIndex_compr_template', array(self::yesNo('templateWhiteSpaceFilterEnabled'))),
                self::row('settingIndex_enbable_check_template', array(self::yesNo('templateCompileCheckEnabled')), array('tip' => 'settingIndex_enbable_check_template_desc')),
                self::row('settingIndex_count_referrers', array(self::yesNo('referrersSavingEnabled')), array('tip' => 'settingIndex_count_referrers_desc')),
                self::row('settingIndex_cache_detail_page', array(self::yesNo('siteDetailsCacheEnabled'))),
                self::row('settingIndex_cache_detail_page_life', array(self::text('siteDetailsCacheLifeTime'))),
                self::row('settingIndex_error_handler_save_to_file', array(self::yesNo('errorHandlerSaveToFileEnabled'))),
                self::row('settingIndex_error_handler_display_error', array(self::yesNo('errorHandlerDisplayErrorEnabled'))),
            )),
            array('rss', 'settingIndex_h2_rss_feeds', array(
                self::row('settingIndex_rss_news', array(self::yesNo('rssNewsEnabled'))),
                self::row('settingIndex_rss_cat', array(self::yesNo('rssCategoriesEnabled'))),
                self::row('settingIndex_rss_web', array(self::yesNo('rssSitesEnabled'))),
            )),
        );
    }

    /**
     * Sections prêtes pour le gabarit : anchor, title, last (dernière section), rows ;
     * chaque ligne : label, tip, help, label2 (textes traduits) et fields (HTML des champs)
     */
    public static function sections()
    {
        $sections = array();
        foreach (self::definition() as $s) {
            $rows = array();
            foreach ($s[2] as $row) {
                $row = self::translateRow($row);
                $row['fields'] = implode(' ', array_map(array('SettingsForm', 'fieldHtml'), $row['pieces']));
                unset($row['pieces']);
                $rows[] = $row;
            }
            $sections[] = array('anchor' => $s[0], 'title' => $s[1] !== '' ? _t($s[1]) : '', 'rows' => $rows, 'last' => false);
        }
        if ($sections) {
            $sections[count($sections) - 1]['last'] = true;
        }
        return $sections;
    }

    /** HTML d'un champ (les valeurs sont posées ensuite par le navigateur) */
    private static function fieldHtml(array $p)
    {
        $e = function ($s) {
            return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
        };
        $name = $e($p['name']);
        switch ($p['type']) {
            case 'radio':
            case 'checks':
                $parts = array();
                foreach ($p['options'] as $o) {
                    $type = $p['type'] == 'radio' ? 'radio' : 'checkbox';
                    $field = $p['type'] == 'radio' ? $name : $name . '[]';
                    $parts[] = '<input type="' . $type . '" name="' . $field . '" value="' . $e($o['value']) . '" /> ' . $o['label'];
                }
                // Boutons radio serrés après l'espacement ; cases à cocher espacées des deux côtés, ou d'un simple blanc
                if ($p['type'] == 'radio') {
                    return implode(' &nbsp;&nbsp;', $parts);
                }
                return implode(empty($p['wide']) ? ' ' : ' &nbsp;&nbsp; ', $parts);
            case 'text':
                return '<input type="text" class="input_text_' . $e($p['size']) . '" name="' . $name . '" value="" />';
            case 'threshold':
                return '&nbsp;&nbsp; ' . $p['label'] . ' <input type="number" min="1" max="100000" class="input_text_small" name="'
                     . $name . '" value="" style="width:90px" /> ' . $p['unitLabel'];
            case 'size':
                return $p['widthLabel'] . ' <input type="text" class="input_text_small" name="' . $name . 'Width" value="" /> &nbsp; '
                     . $p['heightLabel'] . ' <input type="text" class="input_text_small" name="' . $name . 'Height" value="" />';
            case 'button':
                return '<input type="submit" class="button3" value="' . $e($p['label']) . '" name="' . $name . '" />';
            case 'file':
                return '<input type="file" class="input_text_medium" style="width:247px;" name="' . $name . '" />';
            case 'textarea':
                return '<textarea name="' . $name . '"></textarea>';
            case 'select':
                $html = '<select name="' . $name . '">';
                foreach ($p['options'] as $o) {
                    $html .= '<option' . ($o['attr'] !== '' ? ' label="' . $e($o['attr']) . '"' : '') . ' value="' . $e($o['value']) . '">' . $o['label'] . '</option>';
                }
                return $html . '</select>';
            case 'activeLanguages':
                // Langues actives d'abord, dans leur ordre (celui du sélecteur), puis les autres langues installées
                $order = array();
                foreach (Lang::active() as $code) {
                    if (isset(self::$languages[$code])) {
                        $order[$code] = self::$languages[$code];
                    }
                }
                $order += self::$languages;
                $parts = array();
                // Cases cochées dès le HTML (et non seulement par le JavaScript) : un formulaire enregistré sans script
                // ne désactive pas les langues
                $active = Lang::active();
                foreach ($order as $code => $label) {
                    $checked = in_array((string) $code, $active, true) ? ' checked="checked"' : '';
                    $parts[] = '<label><input type="checkbox" name="' . $name . '[]" value="' . $e($code) . '"' . $checked . ' /> ' . $e($label)
                             . ' <small>(' . $e($code) . ')</small></label>';
                }
                // Repère d'un formulaire complet : sans lui, aucune case cochée ne se distinguerait d'un envoi partiel
                return implode(' &nbsp;&nbsp; ', $parts) . '<input type="hidden" name="' . $name . 'Sent" value="1" />';
            case 'languages':
                $html = '<select name="' . $name . '">';
                $current = $name === 'language' ? Lang::default() : (string) Config::get($name, '');
                foreach (self::$languages as $code => $label) {
                    $html .= '<option label="' . $e($label) . '" value="' . $e($code) . '"' . ((string) $code === $current ? ' selected="selected"' : '') . '>' . $e($label) . "</option>\n";
                }
                return $html . '</select>';
            case 'help':
                return '<br /><small>' . $p['label'] . '</small>';
            case 'unit':
                return $e($p['unit']);
        }
        return '';
    }

    /** Langues installées (code => nom), fournies par le contrôleur avant sections() */
    private static $languages = array();

    public static function setLanguages(array $languages)
    {
        self::$languages = $languages;
    }

    private static function translateRow(array $row)
    {
        foreach (array('label', 'tip', 'help', 'label2') as $key) {
            $row[$key] = $row[$key] !== '' ? _t($row[$key]) : '';
        }
        foreach ($row['pieces'] as &$piece) {
            if ($piece['type'] == 'help' || $piece['type'] == 'unit') {
                if ($piece['type'] == 'help') {
                    $piece['label'] = _t($piece['label']);
                }
                continue;
            }
            foreach (array('label', 'unitLabel', 'widthLabel', 'heightLabel') as $key) {
                if (isset($piece[$key]) && $piece[$key] !== '') {
                    $piece[$key] = _t($piece[$key]);
                }
            }
            if (isset($piece['options'])) {
                foreach ($piece['options'] as &$option) {
                    $option['label'] = _t($option['label']);
                }
                unset($option);
            }
        }
        unset($piece);
        return $row;
    }

    /** Une ligne : libellé, champs, et en plus une infobulle (tip), une aide (help) ou un second libellé (label2) */
    private static function row($label, array $pieces, array $extra = array())
    {
        return $extra + array('label' => $label, 'tip' => '', 'help' => '', 'label2' => '', 'pieces' => $pieces);
    }

    /** Options : valeur => clé du libellé, et attribut label facultatif de chaque option */
    private static function options(array $options, array $attrs = array())
    {
        $out = array();
        $i = 0;
        foreach ($options as $value => $label) {
            $out[] = array('value' => (string) $value, 'label' => $label, 'attr' => isset($attrs[$i]) ? $attrs[$i] : '');
            $i++;
        }
        return $out;
    }

    private static function yesNo($name)
    {
        return self::choice($name, array('1' => 'On', '0' => 'Off'));
    }

    private static function choice($name, array $options)
    {
        return array('type' => 'radio', 'name' => $name, 'options' => self::options($options));
    }

    /** Cases à cocher (valeurs multiples) ; $wide : espacement plus large entre les cases */
    private static function checks($name, array $options, $wide = false)
    {
        return array('type' => 'checks', 'name' => $name, 'options' => self::options($options), 'wide' => $wide);
    }

    private static function text($name, $size = 'small')
    {
        return array('type' => 'text', 'name' => $name, 'size' => $size);
    }

    /** Seuil d'affichage d'un compteur (« à partir de 10 fiches ») */
    private static function threshold($name, $unitLabel)
    {
        return array('type' => 'threshold', 'name' => $name, 'label' => 'settingIndex_count_from', 'unitLabel' => $unitLabel);
    }

    /** Largeur et hauteur d'une réduction d'image : <prefixe>Width et <prefixe>Height */
    private static function size($prefix)
    {
        return array('type' => 'size', 'name' => $prefix, 'widthLabel' => 'settingIndex_width', 'heightLabel' => 'settingIndex_height');
    }

    /** Bouton d'action envoyé avec le formulaire (nouvelle sélection, remise à zéro) */
    private static function button($name, $label)
    {
        return array('type' => 'button', 'name' => $name, 'label' => $label);
    }

    private static function file($name)
    {
        return array('type' => 'file', 'name' => $name);
    }

    private static function textarea($name)
    {
        return array('type' => 'textarea', 'name' => $name);
    }

    private static function select($name, array $options, array $attrs = array())
    {
        return array('type' => 'select', 'name' => $name, 'options' => self::options($options, $attrs));
    }

    /** Liste des langues installées ($languageOptions du contrôleur) */
    private static function languages($name)
    {
        return array('type' => 'languages', 'name' => $name);
    }

    /** Cases des langues actives de l'annuaire (réglage « languages », codes séparés par des virgules) */
    private static function activeLanguages($name)
    {
        return array('type' => 'activeLanguages', 'name' => $name);
    }

    private static function help($label)
    {
        return array('type' => 'help', 'name' => '', 'label' => $label);
    }

    private static function unit($text)
    {
        return array('type' => 'unit', 'name' => '', 'unit' => $text);
    }
}
