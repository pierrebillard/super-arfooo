<?php
/**
 * Super Arfooo - réglages de l'annuaire pour les scripts de la page (/javascript/config)
 *
 * Réécrit en novembre 2026. La réponse est un script, servi avec le type d'un script : les réglages utiles
 * (setting), les textes traduits (_t) et la fabrication d'une adresse de l'annuaire (AppRouter.getRewrittedUrl).
 * Les valeurs passent par JSON : un guillemet dans une traduction ne casse plus le script.
 */

class JavascriptController extends AppController
{
    /** Textes dont les scripts ont besoin : texte demandé par _t() => clé de langue */
    private static $phrases = array(
        "You have already added this keyword. Select another one." => "javascriptConfig_you_have_already_chosen_this_keyword_Select_another_one",
        "loading..." => "javascriptConfig_loading",
        "The comment was saved." => "javascriptConfig_the_comment_was_saved",
        "The comment was deleted." => "javascriptConfig_the_comment_was_deleted",
        "The IP was banned." => "javascriptConfig_the_IP_was_banned",
        "The tag was saved." => "javascriptConfig_the_tag_was_saved",
        "Delete" => "javascriptConfig_delete",
        "Edit" => "javascriptConfig_edit",
        "File" => "javascriptConfig_file",
        "of" => "javascriptConfig_of",
        "available photos uploaded" => "javascriptConfig_available_photos_uploaded",
        "Loading" => "javascriptConfig_popup_loading_title",
        "Loading..." => "javascriptConfig_popup_loading_content",
        "Your email must be in format - name@domain.com" => "javascript_config_email_format",
        "Email was used earlier" => "javascript_config_email_was_used_earlier",
        "Email cannot be used" => "javascript_config_email_not_acceptable",
        "Please enter password" => "javascript_config_please_enter_password",
        "Please confirm your password" => "javascript_config_please_confirm_your_password",
        "Passwords aren't equal" => "javascript_config_passwords_are_not_equal",
        "This field is required" => "This field is required",
        "Please enter your email" => "javascript_config_please_enter_your_email",
        "Validation message" => "javascript_config_validation_message",
        "Your message was saved" => "javascript_config_your_message_was_saved",
        "Your message was sent" => "javascript_config_your_message_was_sent",
        "New file has been uploaded sucessfully" => "javascript_config_new_file_has_been_uploaded_sucessfully",
        "Uploading..." => "javascript_config_uploading",
        "Server error. Please try again." => "javascript_config_server_error",
        "The task could not be started." => "javascript_config_task_not_started",
        "Description must have at least" => "javascript_config_desc_min_words_before",
        "words to meet SEO/E-E-A-T quality standards." => "javascript_config_desc_min_words_after",
        "New password was sent to your email" => "javascript_config_new_password_sent",
        "Please enter your name" => "javascript_config_please_enter_your_name",
        "Ok" => "javascript_config_button_ok",
        "Cancel" => "javascript_config_button_cancel",
        "Yes" => "javascript_config_button_yes",
        "Changes were saved" => "javascript_config_changes_saved",
        "Change was saved" => "javascript_config_change_saved",
        "Do you really want to delete it?" => "javascript_config_confirm_delete",
        "Please enter keyword" => "javascript_config_please_enter_keyword",
        "already present" => "javascript_config_keyword_exists",
    );

    /** Prépare les réglages et les textes pour le gabarit javascript/config.tpl */
    function configAction()
    {
        header('Content-Type: application/javascript; charset=utf-8');

        $lang = array();
        foreach (self::$phrases as $phrase => $key) {
            $lang[$phrase] = _t($key);
        }
        $values = array(
            "siteRootUrl" => rtrim((string) Config::get("siteRootUrl"), "/"),
            "urlRewriting" => (int) Config::get("urlRewriting"),
            "metaDataUrl" => AppRouter::getRewrittedUrl("/webmaster/getMetaData"),
            "siteDescriptionMaxLength" => (int) Config::get("siteDescriptionMaxLength"),
            "siteDescriptionMinLength" => (int) Config::get("minSiteDescriptionLength"),
            "minDescriptionWordCount" => (int) Config::get("minDescriptionWordCount"),
            "maxKeywordsCountPerSite" => (int) Config::get("maxKeywordsCountPerSite"),
            "itemGalleryImagesMaxCount" => (int) Config::get("itemGalleryImagesMaxCount"),
            "urlMandatory" => (int) Config::get("urlMandatory"),
            "backLinkMandatory" => (int) Config::get("backLinkMandatory"),
            "lang" => $lang,
        );
        // Annuaire en plusieurs langues : préfixe de la langue de la page (« /en »), ajouté par AppRouter.getRewrittedUrl
        if (Lang::isMultilingual()) {
            $values["languagePrefix"] = Lang::prefix();
        }
        $settings = JsonView::php2js($values);

        // Le même script pour tout le monde, qui ne change qu'avec un réglage ou une traduction : le navigateur
        // le garde dix minutes, puis demande seulement s'il a changé (réponse 304, sans le renvoyer).
        // Avant, il était redemandé en entier à chaque page.
        $etag = '"' . substr(md5($settings), 0, 16) . '"';
        header('Cache-Control: public, max-age=600');
        header('ETag: ' . $etag);
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim((string) $_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
            http_response_code(304);
            exit;
        }
        $this->set("scriptSettings", $settings);
    }
}
