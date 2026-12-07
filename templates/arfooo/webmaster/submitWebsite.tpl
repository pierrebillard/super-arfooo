{* Formulaire d'inscription d'un site, et de modification d'une fiche par son webmaster ($edit).
   D'abord le site et sa catégorie, puis l'essentiel de la fiche (adresse, titre, description), puis le facultatif
   replié par rubriques (identité, liens, entreprise, lieu, mots-clés, options, lien retour), enfin l'envoi, dont
   le bouton reste à l'écran. Tout ce qui suit la catégorie reste masqué tant qu'aucune n'est choisie
   (#newItemStepsDiv, jquery.itemEditor.js). Les lignes passent par includes/formRow.tpl ; les rubriques et le
   rappel de ce qui manque sont tenus par javascript/webmaster/submitSections.js.
   Scripts : jquery.itemEditor.js (remplissage, validation, envoi), et un script par outil de la page
   (catégorie, compteurs, photos, mots-clés, lien retour, horaires, lieu). *}
{capture assign="headData"}
<link href="{"/templates/$assetTemplateName/css/upload.css"|resurl}" rel="stylesheet" />
<link href="{"/templates/$assetTemplateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" />
<script src="{'/javascript/config'|url}"></script>
<script src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery-validate/jquery.validate.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.form.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.formTool.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.antiSpam.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.popup.js'|resurl}"></script>
<script src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.charCounter.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.ajaxUpload.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.fileUploader.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.keywordSelector.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.itemEditor.js'|resurl}"></script>
<script src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script src="{'/javascript/tiny_mce/basic_config.js'|resurl}"></script>
<script src="{'/javascript/webmaster/submitWebsiteOnLoad.js'|resurl}"></script>
<script src="{'/javascript/webmaster/categorySelect.js'|resurl}"></script>
<script src="{'/javascript/webmaster/categoryFinder.js'|resurl}"></script>
<script src="{'/javascript/webmaster/wordCounter.js'|resurl}"></script>
<script src="{'/javascript/webmaster/titleCounter.js'|resurl}"></script>
<script src="{'/javascript/webmaster/backlinkChecker.js'|resurl}"></script>
<script src="{'/javascript/webmaster/homeBadge.js'|resurl}"></script>
<script src="{'/javascript/webmaster/openingHours.js'|resurl}"></script>
<script src="{'/javascript/webmaster/submitSections.js'|resurl}"></script>
<script src="{'/javascript/webmaster/submitDraft.js'|resurl}"></script>
{if $setting.geoEnabled}
<script>window.siteRootUrl = "{$setting.siteRootUrl}";</script>
<script src="{'/javascript/geo/geoCascading.js'|resurl}"></script>
{/if}
<script>
{* Ce que les scripts doivent savoir de la page : fiche à modifier ou nouvelle inscription, limites de l'offre choisie *}
{if !empty($edit)}
setting.edit = true;
setting.item = {$itemJson|htmlspecialchars_decode};
setting.itemId = setting.item.itemId;
{else}
setting.tempId = "{$tempId}";
{/if}
setting.newUser = {if empty($session.login)}true{else}false{/if};
{if !empty($package)}
setting.siteDescriptionMaxLength = {$package.siteDescriptionMaxLength};
setting.siteDescriptionMinLength = {$package.siteDescriptionMinLength};
setting.maxKeywordsCountPerSite = {$package.maxKeywordsCountPerSite};
{/if}
{if isset($siteId)}
setting.siteId = {$siteId};
{/if}
setting.backLinkCodeDataUrl = "{'/webmaster/getBackLinkData'|url}";
setting.backlinkCheckUrl = "{'/webmaster/checkBacklink'|url}";
setting.homeBadgeCheckUrl = "{'/webmaster/checkHomeBadge'|url}";
{* Description en HTML : selon l'offre choisie, sinon selon le réglage de l'annuaire *}
{if ($setting.siteDescriptionHtmlEnabled && empty($package)) || (!empty($package) && $package.siteDescriptionHtmlEnabled)}
tinyMCE.execCommand('mceAddControl', false, 'itemDescription');
{/if}
{* Un formulaire long ne doit pas perdre la session du webmaster : un appel au serveur à mi-durée.
   La réponse est un script : elle est demandée comme du texte, pour ne pas être exécutée (elle remettrait
   « setting » à neuf et la page perdrait ses propres réglages). *}
{if $setting.registrationOfWebmastersEnabled && $sessionLifeTime}
{literal}window.setInterval(function () {
    $.ajax({ url: AppRouter.getRewrittedUrl('/javascript/config'), type: 'POST', dataType: 'text', global: false });
}, 500 * {/literal}{$sessionLifeTime});
{/if}
</script>
{/capture}

{* Page sans colonne latérale : rien ne distrait de la saisie *}
{assign var="bodyClass" value="page-wide"}
{capture assign="metaDescription"}{'webmasterSubmitWebsite_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
{if $setting.registrationOfWebmastersEnabled}<a href="{'/webmaster/manage'|url}" class="link_showarbo">{'webmasterSubmitWebsite_arbo'|lang}</a> &gt; {/if}
<a href="{'/webmaster/submitWebsite'|url}" class="link_showarbo">{'webmasterSubmitWebsite_arbo2'|lang}</a>{/capture}
{capture assign="h1"}{if !empty($edit)}{'submitForm_h1_edit'|lang}{else}{'submitForm_h1_new'|lang}{/if}{/capture}
{include file="includes/pageTop.tpl" title="{'webmasterSubmitWebsite_html_title'|lang}"}

<form action="{'/webmaster/saveNewWebsite'|url}" method="post" id="itemForm" class="submit-form"
      data-filled-one="{'submitForm_filled_one'|lang}" data-filled-many="{'submitForm_filled_many'|lang}"
      data-draft-restored="{'submitForm_draft_restored'|lang}" data-draft-clear="{'submitForm_draft_clear'|lang}">
<input type="hidden" name="siteType" value="{$siteType}"/>

{* Protection anti-spam (champ piège, délai, Turnstile) : javascript/jquery/jquery.antiSpam.js, sans compte seulement *}
{if empty($session.role) || $session.role != "webmaster"}<div class="antiSpam"></div>{/if}

{if empty($edit)}<p class="sf-lead">{'submitForm_lead'|lang}</p>{/if}

{* ---- Le site et sa catégorie : trouvée d'après l'adresse du site, ou choisie dans les listes *}
<section class="sf-block sf-block--site">
<h2 class="sf-title">{if !empty($edit) || $setting.categoryDetectionEnabled == '0'}{'submitForm_category_title'|lang}{else}{'submitForm_site_title'|lang}{/if}</h2>
<fieldset class="column_in">
<input type="hidden" name="preview" value="0"/>
{if !empty($edit)}
<input type="hidden" name="siteId" value=""/>
{if !empty($pendingRevision)}<div class="pending-notice" role="status">{'revision_pending_notice'|lang}</div>{/if}
{else}
<input type="hidden" name="tempId" value="{$tempId}"/>
{/if}

{if empty($edit) && $setting.categoryDetectionEnabled != '0'}
    <div class="category-finder" id="categoryFinder"
         data-loading="{'categoryFinder_loading'|lang}" data-found="{'categoryFinder_found'|lang}" data-found-one="{'categoryFinder_found_one'|lang}"
         data-none="{'categoryFinder_none'|lang}" data-unreachable="{'categoryFinder_unreachable'|lang}">
        <label for="categoryFinderUrl" class="category-finder-label">{'categoryFinder_label'|lang}</label>
        <div class="category-finder-row">
            <input type="url" id="categoryFinderUrl" class="input_text_large" inputmode="url" autocomplete="url" placeholder="https://www.example.com" />
            <button type="button" class="button" id="categoryFinderButton">{'categoryFinder_button'|lang}</button>
        </div>
        <p class="category-finder-help">{'categoryFinder_help'|lang}</p>
        <div id="categoryFinderResult" class="category-finder-result" role="status" aria-live="polite"></div>
    </div>
{/if}
{* Les listes restent visibles : on y voit les catégories et les sous-catégories de l'annuaire, et la catégorie
   trouvée d'après l'adresse du site s'y sélectionne. Repliées seulement à la modification d'une fiche. *}
{if !empty($edit) && !empty($categoryPathLabel)}<p class="sf-current">{'submitForm_category_current'|lang} <strong>{$categoryPathLabel}</strong></p>{/if}
<details class="sf-manual" id="sfManualCategory"{if empty($edit) || empty($categoryPathLabel)} open{/if}>
<summary>{if !empty($edit) && !empty($categoryPathLabel)}{'submitForm_category_change'|lang}{else}{'submitForm_category_manual'|lang}{/if}</summary>
{* Listes en cascade (javascript/webmaster/categorySelect.js) ; le champ caché reçoit la catégorie retenue *}
<p class="form">
<label class="infos_select_category" id="categorySelectsWrapper">
<select name="categoryId1" id="categoryId1" size="15">
{foreach from=$rootCategories item=cat}
<option value="{$cat.id}">{$cat.name}</option>
{/foreach}
</select>
<input type="text" name="categoryId" id="categoryIdHidden" value="" style="display:none"/>
</label>
</p>
<script>window.categorySelectApiUrl = "{'/category/getChildsOptionList'|url}";</script>

<div class="form">
<label class="title">{'webmasterSubmitWebsite_suggest_cat'|lang}</label>
<label class="infos"><input type="text" class="input_text_large" name="proposalForCategory" value="" /></label>
</div>
</details>
</fieldset>
</section>

<span id="selectOtherCategoryDiv" style="display:none;">
<b>{'webmasterSubmitWebsite_select_other_category'|lang}</b>
</span>

<div id="newItemStepsDiv" style="display:none;">

{* ---- L'essentiel : ce qu'il faut pour que la fiche existe *}
<section class="sf-block">
<h2 class="sf-title">{'submitForm_main_title'|lang}</h2>
<p class="sf-note"><span class="text_color_mandatory">*</span> {'webmasterSubmitWebsite_mandatory_fields'|lang}</p>
<fieldset class="column_in">
{* Le bouton relit le titre et la description du site à son adresse *}
{capture assign="rowField"}<input type="text" class="input_text_metas" name="url" inputmode="url" autocomplete="url" value="{if !empty($item.url)}{$item.url|escape:'htmlall'}{/if}" placeholder="https://www.example.com" /> <input type="button" class="button" value="{'webmasterSubmitWebsite_button_metas'|lang}" id="metaTagButton" data-loading="{'webmasterSubmitWebsite_metas_loading'|lang}" data-done="{'webmasterSubmitWebsite_metas_done'|lang}" data-none="{'webmasterSubmitWebsite_metas_none'|lang}" /><span class="metas-status" id="metaTagStatus" role="status" aria-live="polite"></span>{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_website_url" rowStar=$setting.urlMandatory rowTip="webmasterSubmitWebsite_website_url_tooltip"}

{* Annuaire qui n'accepte que certains pays (Configurations > Pays couverts, components/CountryCheck.php) : le pays du site
   est demandé ici, parmi les pays couverts, et non dans la rubrique « Lieu » repliée plus bas *}
{if $setting.geoEnabled && $setting.restrictCountries}
{capture assign="rowField"}
<select name="geoCountryId" id="geoCountrySelect" class="input_text_medium">
    <option value="">{'webmasterSubmitWebsite_geo_select_country'|lang}</option>
    {foreach from=$geoCountries item=gc}
    <option value="{$gc.countryId}" {if isset($item) && $item.geoCountryId == $gc.countryId}selected="selected"{/if}>{$gc.name}</option>
    {/foreach}
</select>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_site_country" rowStar=1 rowTip="webmasterSubmitWebsite_site_country_tooltip" rowFor="geoCountrySelect"}
{/if}

{capture assign="rowField"}
<input type="text" class="input_text_large" name="siteTitle" id="itemTitle" value="" />
<div class="seo-counter-section">
  <span id="titleCharsCounter">0</span> {'title_chars_count'|lang} &nbsp;|&nbsp; ~<span id="titlePxCounter">0</span> {'title_px_count'|lang}
  <div id="titleQualityBar" data-l0="{'title_quality_too_short'|lang}" data-l1="{'title_quality_short'|lang}" data-l2="{'title_quality_optimal'|lang}" data-l3="{'title_quality_border'|lang}" data-l4="{'title_quality_truncated'|lang}"><div id="titleQualityFill"></div></div>
  <span id="titleQualityLabel" data-tooltip="{'title_quality_tooltip'|lang}"></span>
</div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_website_title" rowStar=1 rowTip="webmasterSubmitWebsite_website_title_tooltip"}

{if $setting.countryFlagsEnabled}
{capture assign="rowField"}<select name="countryCode" class="" id="countryCode">
<option value=''>{'webmasterSubmitWebsite_select_language_site'|lang}</option>
{html_options options=$countryFlags}
</select>
<img src="" alt="" id="countryFlagImage" style="display:none;" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_language_site" rowStar=1}
{/if}

{* Sans compte webmaster, l'adresse de contact se donne ici *}
{if !$setting.registrationOfWebmastersEnabled}
{capture assign="rowField"}<input type="email" class="input_text_large" name="webmasterEmail" id="sfWebmasterEmail" value="" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_webmaster_email" rowFor="sfWebmasterEmail" rowStar=1 rowTip="webmasterSubmitWebsite_webmaster_email_tooltip"}
{/if}

{capture assign="rowField"}
<div class="infos_textarea"><textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="itemDescription"></textarea></div>
<div class="seo-counter-section">
  <span id="descriptionWordsCounter">0</span> {'webmasterSubmitWebsite_words_count'|lang} &nbsp;|&nbsp; <span id="descriptionCharsLeftCounter"></span> {'webmasterSubmitWebsite_characters_left'|lang}
  <div id="descriptionQualityBar" data-l0="{'wc_quality_too_short'|lang}" data-l1="{'wc_quality_insufficient'|lang}" data-l2="{'wc_quality_acceptable'|lang}" data-l3="{'wc_quality_optimal'|lang}" data-l4="{'wc_quality_too_verbose'|lang}"><div id="descriptionQualityFill"></div></div>
  <span id="descriptionQualityLabel" data-tooltip="{'wc_quality_tooltip'|lang}"></span>
</div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_website_desc" rowStar=1 rowTip="webmasterSubmitWebsite_website_desc_tooltip"}

{capture assign="rowField"}
<textarea class="input_text_large" name="shortDescription" id="shortDescInput" rows="2" maxlength="300" placeholder="{'webmasterSubmitWebsite_short_desc_placeholder'|lang}" style="resize:vertical"></textarea>
<div class="seo-counter-section">
  <span id="sdCharCount">0</span>/300 {'webmasterSubmitWebsite_characters'|lang}
  <div id="sdQualityBar" data-l0="" data-l1="{'sd_quality_too_short'|lang}" data-l2="{'sd_quality_short'|lang}" data-l3="{'sd_quality_optimal'|lang}" data-l4="{'sd_quality_long'|lang}">
    <div id="sdQualityFill"></div>
  </div>
  <span id="sdQualityLabel"></span>
</div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_short_desc" rowTip="webmasterSubmitWebsite_short_desc_tooltip"}

{* Champs supplémentaires de la catégorie choisie (extraField/itemForm.tpl), posés ici par jquery.itemEditor.js *}
<div id="itemFormExtraFields">
</div>
</fieldset>
</section>

{* ---- Badge de l'annuaire sur l'accueil du site, facultatif, proposé à l'inscription gratuite (1.4.3). L'annuaire
        le cherche lui-même à l'envoi : trouvé, la fiche passe en tête de la file de validation des fiches gratuites. *}
{if $siteType == 'basic' && empty($edit)}
<section class="sf-block sf-badge" id="sfBadge"
    data-checking="{'sf_badge_checking'|lang}" data-found="{'sf_badge_found'|lang}" data-missing="{'sf_badge_missing'|lang}" data-blocked="{'sf_badge_blocked'|lang}"
    data-no-url="{'sf_badge_no_url'|lang}" data-copied="{'sf_badge_copied'|lang}">
<h2 class="sf-title">{'sf_badge_title'|lang} <span class="sf-badge-optional">{'sf_badge_optional'|lang}</span></h2>
<p class="sf-note">{'sf_badge_lead'|lang}</p>
{* Deux textes au choix ; les boutons radio, placés avant les deux jeux de badges, affichent le jeu choisi (CSS seul) *}
<p class="sf-badge-style-label" id="sfBadgeStyleLabel">{'sf_badge_style'|lang}</p>
<input type="radio" name="sfBadgeStyle" id="sfBadgeStyleListed" class="sf-badge-style-input" value="listed" checked="checked" aria-labelledby="sfBadgeStyleLabel sfBadgeStyleListedText" />
<label for="sfBadgeStyleListed" class="sf-badge-style-choice" id="sfBadgeStyleListedText"><span aria-hidden="true">&#10003;</span> {'badge_line1_directory'|lang}</label>
<input type="radio" name="sfBadgeStyle" id="sfBadgeStyleSupport" class="sf-badge-style-input" value="support" aria-labelledby="sfBadgeStyleLabel sfBadgeStyleSupportText" />
<label for="sfBadgeStyleSupport" class="sf-badge-style-choice" id="sfBadgeStyleSupportText"><span aria-hidden="true">&#9829;</span> {'badge_line1_support'|lang}</label>
<div class="sf-badge-grid sf-badge-set-listed">
  <div class="sf-badge-item">
    <div class="sf-badge-preview sf-badge-preview-light"><img src="{'/badge.svg'|url}" width="200" height="44" alt="" /></div>
    <label for="sfBadgeLight">{'sf_badge_light'|lang}</label>
    <textarea id="sfBadgeLight" class="textarea_return" rows="3" readonly>&lt;a href="{$setting.siteRootUrl|htmlspecialchars}" title="{$brandName}"&gt;&lt;img src="{$setting.siteRootUrl|htmlspecialchars}badge.svg" width="200" height="44" alt="{'badge_line1_directory'|lang} {$brandName}" /&gt;&lt;/a&gt;</textarea>
    <button type="button" class="button sf-badge-copy" data-target="sfBadgeLight">{'sf_badge_copy'|lang}</button>
  </div>
  <div class="sf-badge-item">
    <div class="sf-badge-preview sf-badge-preview-dark"><img src="{'/badge.svg'|url}?theme=dark" width="200" height="44" alt="" /></div>
    <label for="sfBadgeDark">{'sf_badge_dark'|lang}</label>
    <textarea id="sfBadgeDark" class="textarea_return" rows="3" readonly>&lt;a href="{$setting.siteRootUrl|htmlspecialchars}" title="{$brandName}"&gt;&lt;img src="{$setting.siteRootUrl|htmlspecialchars}badge.svg?theme=dark" width="200" height="44" alt="{'badge_line1_directory'|lang} {$brandName}" /&gt;&lt;/a&gt;</textarea>
    <button type="button" class="button sf-badge-copy" data-target="sfBadgeDark">{'sf_badge_copy'|lang}</button>
  </div>
</div>
<div class="sf-badge-grid sf-badge-set-support">
  <div class="sf-badge-item">
    <div class="sf-badge-preview sf-badge-preview-light"><img src="{'/badge-support.svg'|url}" width="200" height="44" alt="" /></div>
    <label for="sfBadgeSupportLight">{'sf_badge_light'|lang}</label>
    <textarea id="sfBadgeSupportLight" class="textarea_return" rows="3" readonly>&lt;a href="{$setting.siteRootUrl|htmlspecialchars}" title="{$brandName}"&gt;&lt;img src="{$setting.siteRootUrl|htmlspecialchars}badge-support.svg" width="200" height="44" alt="{'badge_line1_support'|lang} {$brandName}" /&gt;&lt;/a&gt;</textarea>
    <button type="button" class="button sf-badge-copy" data-target="sfBadgeSupportLight">{'sf_badge_copy'|lang}</button>
  </div>
  <div class="sf-badge-item">
    <div class="sf-badge-preview sf-badge-preview-dark"><img src="{'/badge-support.svg'|url}?theme=dark" width="200" height="44" alt="" /></div>
    <label for="sfBadgeSupportDark">{'sf_badge_dark'|lang}</label>
    <textarea id="sfBadgeSupportDark" class="textarea_return" rows="3" readonly>&lt;a href="{$setting.siteRootUrl|htmlspecialchars}" title="{$brandName}"&gt;&lt;img src="{$setting.siteRootUrl|htmlspecialchars}badge-support.svg?theme=dark" width="200" height="44" alt="{'badge_line1_support'|lang} {$brandName}" /&gt;&lt;/a&gt;</textarea>
    <button type="button" class="button sf-badge-copy" data-target="sfBadgeSupportDark">{'sf_badge_copy'|lang}</button>
  </div>
</div>
<p class="sf-badge-check"><button type="button" class="button" id="sfBadgeCheck">{'sf_badge_check'|lang}</button>
<span id="sfBadgeResult" class="sf-badge-result" role="status" aria-live="polite"></span></p>
</section>
{/if}

{* ---- Le facultatif, replié par rubriques : chacune dit ce qu'elle apporte et combien de champs y sont remplis *}
<section class="sf-block sf-block--more">
<h2 class="sf-title">{'submitForm_more_title'|lang}</h2>
<p class="sf-note">{'submitForm_more_lead'|lang}{if $setting.registrationOfWebmastersEnabled} {'submitForm_more_later'|lang}{/if}</p>

<details class="sf-more">
<summary><span class="sf-more-name">{'submitForm_more_identity'|lang}</span><span class="sf-more-hint">{'submitForm_more_identity_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
{capture assign="rowField"}<input type="text" class="input_text_large" name="name" value="" maxlength="150" autocomplete="organization" placeholder="{'webmasterSubmitWebsite_company_name_placeholder'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_company_name" rowTip="webmasterSubmitWebsite_company_name_tooltip"}

{capture assign="rowField"}
<div class="logo-field">
    <img id="logoPreview" class="logo-preview" src="" alt="" hidden />
    <div>
        <input type="file" name="logo" id="logoInput" accept="image/png,image/jpeg,image/webp,.png,.jpg,.jpeg,.webp" />
        <div class="logo-help">{'webmasterSubmitWebsite_logo_help'|lang}</div>
        <label class="logo-delete" id="logoDeleteLabel" hidden><input type="checkbox" name="deleteLogo" value="1" /> {'webmasterSubmitWebsite_logo_delete'|lang}</label>
    </div>
</div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_logo" rowTip="webmasterSubmitWebsite_logo_tooltip"}

{if $setting.itemGalleryImagesEnabled}
{capture assign="rowField"}
<div id="fileUploadPanel" class="fileUploader">
<input type="button" id="uploadGalleryImageButton" class="button" value="{'webmasterSubmitWebsite_add_photo_button'|lang}"><br/>
</div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_add_photo"}
{/if}
</fieldset>
</details>

<details class="sf-more">
<summary><span class="sf-more-name">{'submitForm_more_links'|lang}</span><span class="sf-more-hint">{'submitForm_more_links_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
{* Liens profonds : chacun se débloque quand la description atteint la longueur de data-min *}
{capture assign="rowField"}
  <p class="deeplinks-help">{'deepLink_section_help'|lang}</p>
  <div id="deepLinks" data-locked="{'deepLink_locked'|lang}" data-unlocked="{'deepLink_unlocked'|lang}">
    <div class="deeplink-row" data-min="1300">
      <span class="deeplink-num">1</span>
      <input type="url" class="input_text_large" name="deepLink1Url" value="" placeholder="{'deepLink_url_placeholder'|lang}" aria-label="{'deepLink_url_label'|lang} 1" />
      <input type="text" class="input_text_large" name="deepLink1Anchor" value="" maxlength="80" placeholder="{'deepLink_anchor_placeholder'|lang}" aria-label="{'deepLink_anchor_label'|lang} 1" />
      <span class="deeplink-status"></span>
    </div>
    <div class="deeplink-row" data-min="1600">
      <span class="deeplink-num">2</span>
      <input type="url" class="input_text_large" name="deepLink2Url" value="" placeholder="{'deepLink_url_placeholder'|lang}" aria-label="{'deepLink_url_label'|lang} 2" />
      <input type="text" class="input_text_large" name="deepLink2Anchor" value="" maxlength="80" placeholder="{'deepLink_anchor_placeholder'|lang}" aria-label="{'deepLink_anchor_label'|lang} 2" />
      <span class="deeplink-status"></span>
    </div>
    <div class="deeplink-row" data-min="2000">
      <span class="deeplink-num">3</span>
      <input type="url" class="input_text_large" name="deepLink3Url" value="" placeholder="{'deepLink_url_placeholder'|lang}" aria-label="{'deepLink_url_label'|lang} 3" />
      <input type="text" class="input_text_large" name="deepLink3Anchor" value="" maxlength="80" placeholder="{'deepLink_anchor_placeholder'|lang}" aria-label="{'deepLink_anchor_label'|lang} 3" />
      <span class="deeplink-status"></span>
    </div>
  </div>
{/capture}
{include file="includes/formRow.tpl" rowKey="deepLink_section_title" rowTip="deepLink_section_help" rowClass="deeplinks-form"}
</fieldset>
</details>

{* Entreprise : identité, adresse, contact, liens *}
{if $setting.companyInfoEnabled || $setting.googleMapEnabled}
<details class="sf-more">
<summary><span class="sf-more-name">{'submitForm_more_company'|lang}</span><span class="sf-more-hint">{'submitForm_more_company_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
{* Le bouton cherche l'entreprise dans le registre et remplit les champs encore vides *}
{capture assign="rowField"}
<input type="text" class="input_text_medium" name="siret" id="siretInput" value="" inputmode="numeric" maxlength="17" placeholder="{'webmasterSubmitWebsite_siret_placeholder'|lang}" />
<input type="button" class="button" id="siretLookupButton" value="{'webmasterSubmitWebsite_siret_button'|lang}" />
<div id="siretLookupStatus" class="siret-status" role="status" aria-live="polite" data-category-text="{'siret_category_text'|lang}" data-category-use="{'siret_category_use'|lang}" data-category-done="{'siret_category_done'|lang}"></div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_siret" rowTip="webmasterSubmitWebsite_siret_tooltip"}

{* Pas d'adresse ouverte au public : la rubrique GEO ne compte plus dans le score (components/SitePublicAddress.php) *}
{capture assign="rowField"}<input type="checkbox" name="noPublicAddress" id="noPublicAddress" value="1">{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_no_public_address" rowFor="noPublicAddress" rowTip="webmasterSubmitWebsite_no_public_address_tooltip"}

{capture assign="rowField"}<input type="text" class="input_text_large" name="address" id="sfAddress" value="" autocomplete="street-address" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_adress" rowFor="sfAddress" rowTip="webmasterSubmitWebsite_adress_tooltip"}

{capture assign="rowField"}<input type="text" class="input_text_small" name="zipCode" id="sfZipCode" value="" autocomplete="postal-code" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_postal_code" rowFor="sfZipCode" rowClass="sf-half"}

{capture assign="rowField"}<input type="text" class="input_text_medium" name="city" id="sfCity" value="" autocomplete="address-level2" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_city" rowFor="sfCity" rowClass="sf-half"}

{capture assign="rowField"}<input type="text" class="input_text_medium" name="country" id="sfCountry" value="" autocomplete="country-name" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_country" rowFor="sfCountry" rowClass="sf-half"}

{capture assign="rowField"}<input type="tel" class="input_text_medium" name="phoneNumber" id="sfPhone" value="" autocomplete="tel" placeholder="+33 6 12 34 56 78" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_phone" rowFor="sfPhone" rowClass="sf-half" rowTip="webmasterSubmitWebsite_phone_tooltip"}

{capture assign="rowField"}<input type="tel" class="input_text_medium" name="whatsapp" id="sfWhatsapp" value="" placeholder="+33612345678" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_whatsapp" rowFor="sfWhatsapp" rowClass="sf-half" rowTip="webmasterSubmitWebsite_whatsapp_tooltip"}

{* Horaires : tableau dessiné par javascript/webmaster/openingHours.js *}
{capture assign="rowField"}
<div id="oh-widget-container"></div>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_opening_hours" rowTip="webmasterSubmitWebsite_opening_hours_tooltip"}

{capture assign="rowField"}<input type="number" class="input_text_small" name="yearFounded" value="" min="1800" max="{$currentYear}" placeholder="{'webmasterSubmitWebsite_year_founded_placeholder'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_year_founded" rowClass="sf-half" rowTip="webmasterSubmitWebsite_year_founded_tooltip"}

{capture assign="rowField"}<input type="text" class="input_text_large" name="areaServed" value="" maxlength="255" placeholder="{'webmasterSubmitWebsite_area_served_placeholder'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_area_served" rowTip="webmasterSubmitWebsite_area_served_tooltip"}

{capture assign="rowField"}<input type="text" class="input_text_large" name="priceRange" value="" maxlength="150" placeholder="{'webmasterSubmitWebsite_price_range_placeholder'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_price_range" rowTip="webmasterSubmitWebsite_price_range_tooltip"}

{capture assign="rowField"}
<input type="url" class="input_text_large" name="socialLinkedIn" value="" placeholder="https://linkedin.com/company/…" style="margin-bottom:6px" />
<input type="url" class="input_text_large" name="socialFacebook" value="" placeholder="https://facebook.com/…" style="margin-bottom:6px" />
<input type="url" class="input_text_large" name="socialInstagram" value="" placeholder="https://instagram.com/…" style="margin-bottom:6px" />
<input type="url" class="input_text_large" name="socialTwitter" value="" placeholder="https://x.com/…" />
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_social_networks" rowTip="webmasterSubmitWebsite_social_networks_tooltip"}

{capture assign="rowField"}<input type="url" class="input_text_large" name="reviewsUrl" value="" placeholder="https://g.page/r/…" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_reviews_url" rowTip="webmasterSubmitWebsite_reviews_url_tooltip"}

{capture assign="rowField"}<input type="url" class="input_text_large" name="legalUrl" value="" placeholder="https://…/mentions-legales" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_legal_url" rowTip="webmasterSubmitWebsite_legal_url_tooltip"}

{capture assign="rowField"}<input type="url" class="input_text_large" name="privacyUrl" value="" placeholder="https://…/confidentialite" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_privacy_url" rowTip="webmasterSubmitWebsite_privacy_url_tooltip"}

{capture assign="rowField"}<input type="text" class="input_text_medium" name="founderName" value="" placeholder="{'webmasterSubmitWebsite_founder_name_placeholder'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_founder_name" rowClass="sf-half" rowTip="webmasterSubmitWebsite_founder_name_tooltip"}

{capture assign="rowField"}
<select name="founderRole" class="input_text_medium">
    <option value="">— {'webmasterSubmitWebsite_founder_role_select'|lang} —</option>
    <option value="founder">{'founder_role_founder'|lang}</option>
    <option value="cofounder">{'founder_role_cofounder'|lang}</option>
    <option value="ceo">{'founder_role_ceo'|lang}</option>
    <option value="president">{'founder_role_president'|lang}</option>
    <option value="director">{'founder_role_director'|lang}</option>
    <option value="cto">{'founder_role_cto'|lang}</option>
    <option value="cmo">{'founder_role_cmo'|lang}</option>
    <option value="coo">{'founder_role_coo'|lang}</option>
    <option value="manager">{'founder_role_manager'|lang}</option>
    <option value="partner">{'founder_role_partner'|lang}</option>
</select>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_founder_role" rowClass="sf-half"}
</fieldset>
</details>
{/if}

{* Lieu : pays, région, ville en cascade (javascript/geo/geoCascading.js) *}
{if $setting.geoEnabled}
<details class="sf-more">
<summary><span class="sf-more-name">{'submitForm_more_place'|lang}</span><span class="sf-more-hint">{'submitForm_more_place_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
<p class="geo-hint">{'webmasterSubmitWebsite_geo_hint'|lang}</p>
{if !$setting.companyInfoEnabled && !$setting.googleMapEnabled}
{capture assign="rowField"}<input type="checkbox" name="noPublicAddress" id="noPublicAddress" value="1">{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_no_public_address" rowFor="noPublicAddress" rowTip="webmasterSubmitWebsite_no_public_address_tooltip"}
{/if}

{if !$setting.restrictCountries}
{capture assign="rowField"}
<select name="geoCountryId" id="geoCountrySelect" class="input_text_medium">
    <option value="">{'webmasterSubmitWebsite_geo_select_country'|lang}</option>
    {foreach from=$geoCountries item=gc}
    <option value="{$gc.countryId}" {if isset($item) && $item.geoCountryId == $gc.countryId}selected="selected"{/if}>{$gc.nameLocal} ({$gc.code})</option>
    {/foreach}
</select>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_geo_country" rowClass="sf-half"}
{/if}

{capture assign="rowField"}
<select name="geoRegionId" id="geoRegionSelect" class="input_text_medium">
    <option value="">{'webmasterSubmitWebsite_geo_select_region'|lang}</option>
    {if isset($geoRegions)}
    {foreach from=$geoRegions item=gr}
    <option value="{$gr.regionId}" {if isset($item) && $item.geoRegionId == $gr.regionId}selected="selected"{/if}>{$gr.code} - {$gr.name} ({$gr.type})</option>
    {/foreach}
    {/if}
</select>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_geo_region" rowClass="sf-half"}

{capture assign="rowField"}
<select name="geoCityId" id="geoCitySelect" class="input_text_medium">
    <option value="">{'webmasterSubmitWebsite_geo_select_city'|lang}</option>
    {if isset($geoCities)}
    {foreach from=$geoCities item=gci}
    <option value="{$gci.cityId}" {if isset($item) && $item.geoCityId == $gci.cityId}selected="selected"{/if}>{$gci.name} {if $gci.zipCode}({$gci.zipCode}){/if}</option>
    {/foreach}
    {/if}
</select>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_geo_city"}
</fieldset>
</details>
{/if}

{* Mots-clés : jquery.keywordSelector.js ajoute une liste par mot-clé, d'après le modèle ({0} : rang de la liste) *}
{if $setting.keywordsEnabled}
<details class="sf-more">
<summary><span class="sf-more-name">{'submitForm_more_keywords'|lang}</span><span class="sf-more-hint">{'submitForm_more_keywords_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
<textarea style="display:none;" id="keywordRowTemplate">
&lt;div class="form"&gt;
&lt;label class="title"&gt;{'webmasterSubmitWebsite_keyword'|lang} {literal}{0}{/literal}&lt;/label&gt;
&lt;div class="infos"&gt;&lt;select name="keywords[]"&gt;
&lt;option value=""&gt; {'webmasterSubmitWebsite_select_your_keyword'|lang} &lt;/option&gt;
{foreach from=$allKeywordsList key=keywordId value=keyword}
&lt;option value="{$keywordId}"&gt;{$keyword} &lt;/option&gt;
{/foreach}
&lt;/select&gt;&lt;/div&gt;
&lt;/div&gt;
</textarea>

<div id="keywordsSelectTable">
</div>

{capture assign="rowField"}<input type="text" class="input_text_large" name="proposalForKeywords" value="" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_suggest_keywords"}
</fieldset>
</details>
{/if}

<details class="sf-more">
<summary><span class="sf-more-name">{'submitForm_more_options'|lang}</span><span class="sf-more-hint">{'submitForm_more_options_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
{capture assign="rowField"}<input type="text" class="input_text_large" name="rssTitle" value="" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_rss_feed_title" rowClass="sf-half" rowTip="webmasterSubmitWebsite_rss_feed_title_tooltip"}

{capture assign="rowField"}<input type="text" class="input_text_large" name="rssFeedOfSite" value="" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_rss_feed_url" rowClass="sf-half" rowTip="webmasterSubmitWebsite_rss_feed_url_tooltip"}

{* Ouvertures affichées sur la fiche : partenariats, articles invités, site bientôt à vendre *}
{if $setting.partnershipSearchingEnabled}
{capture assign="rowField"}<input type="checkbox" name="searchPartnership" id="searchPartnership" value="1">{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_search_partnership" rowFor="searchPartnership" rowTip="webmasterSubmitWebsite_search_partnership_tooltip"}
{capture assign="rowField"}<input type="checkbox" name="openToGuestPosts" id="openToGuestPosts" value="1">{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_guest_posts" rowFor="openToGuestPosts" rowTip="webmasterSubmitWebsite_guest_posts_tooltip"}
{capture assign="rowField"}<input type="checkbox" name="forSaleSoon" id="forSaleSoon" value="1">{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_for_sale" rowFor="forSaleSoon" rowTip="webmasterSubmitWebsite_for_sale_tooltip"}
{/if}
</fieldset>
</details>

{* Lien retour : l'adresse de la page qui le porte, contrôlée à la demande, et les codes à copier.
   Rubrique ouverte d'office quand l'annuaire ou l'offre l'exige. *}
<details class="sf-more" id="sfBacklink"{if $setting.backLinkMandatory || (!empty($package) && $package.backLinkMandatory)} open{/if}>
<summary><span class="sf-more-name">{'submitForm_more_backlink'|lang}</span><span class="sf-more-hint">{'submitForm_more_backlink_hint'|lang}</span><span class="sf-more-count"></span></summary>
<fieldset class="column_in">
{capture assign="rowField"}{'webmasterSubmitWebsite_backlink_desc'|lang}.<br />
{'webmasterSubmitWebsite_desc2'|lang}.<br />
{'webmasterSubmitWebsite_desc3'|lang}.<br />
{'webmasterSubmitWebsite_desc4'|lang}{/capture}
{include file="includes/formRow.tpl" rowBlank=1}

{capture assign="rowField"}
<input type="text" class="input_text_large" name="returnBond" id="returnBond" value="" />
<button type="button" id="backlinkCheckBtn" class="button blcheck-btn"
    data-lbl-check="{'webmasterSubmitWebsite_backlink_check_btn'|lang}"
    data-lbl-loading="{'webmasterSubmitWebsite_backlink_checking'|lang}"
    data-lbl-found="{'webmasterSubmitWebsite_backlink_check_found'|lang}"
    data-lbl-missing="{'webmasterSubmitWebsite_backlink_check_missing'|lang}"
    data-lbl-invalid="{'webmasterSubmitWebsite_backlink_check_invalid'|lang}"
    data-lbl-error="{'webmasterSubmitWebsite_backlink_check_error'|lang}">{'webmasterSubmitWebsite_backlink_check_btn'|lang}</button>
<span id="backlinkCheckResult" class="blcheck-result"></span>
{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_backlink_url"}

{if $setting.backLinkHtmlCode1Enabled}
{* Premier code : un lien vers l'annuaire, avec l'adresse et le texte choisis par l'administrateur *}
{capture assign="backLinkUrl"}{if $setting.backLinkHtmlCode1Url}{$setting.backLinkHtmlCode1Url|htmlspecialchars}{else}{$setting.siteRootUrl|htmlspecialchars}{/if}{/capture}
{capture assign="backLinkText"}{if $setting.backLinkHtmlCode1Text}{$setting.backLinkHtmlCode1Text|htmlspecialchars}{else}{$setting.siteTitle|htmlspecialchars}{/if}{/capture}
{capture assign="rowField"}<textarea class="textarea_return" name="backLinkCode1" cols="50" rows="3">&lt;a href="{$backLinkUrl}" title="{$backLinkText}"&gt;{$backLinkText}&lt;/a&gt;</textarea>{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_backlink_html1" rowTip="webmasterSubmitWebsite_backlink_html1_tooltip"}
{/if}

{if $setting.backLinkHtmlCode2Enabled}
{capture assign="rowField"}<textarea class="textarea_return" name="backLinkCode2" cols="50" rows="3" id="backLinkCode2"></textarea>{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterSubmitWebsite_backlink_html2" rowTip="webmasterSubmitWebsite_backlink_html2_tooltip"}
{/if}
</fieldset>
</details>
</section>

{* ---- Envoi : lettre d'information, conditions, puis la barre du bouton, qui reste en bas de l'écran tant que
        le formulaire y est (elle est posée à la racine de #newItemStepsDiv pour pouvoir le suivre) *}
<section class="sf-send">
{if $setting.newsletterEnabled}
<label class="sf-check"><input type="checkbox" name="newsletterActive" value="1" /> <span>{'webmasterSubmitWebsite_subscribe_newsletter'|lang}</span></label>
{/if}
{if empty($edit)}<p class="sf-terms">{'webmasterSubmitWebsite_terms_use_desc'|lang} <a href="{'/info/useCondition'|url}" class="link_small_underline" target="_blank">{'webmasterSubmitWebsite_read_terms'|lang}</a></p>{/if}
</section>

<div class="sf-submit">
<p class="sf-missing" id="sfMissing" role="status" aria-live="polite" data-missing="{'submitForm_missing'|lang}" data-ready="{'submitForm_ready'|lang}"></p>
{* #siteLoader s'affiche pendant que le serveur contrôle le site *}
<div id="siteLoader" style="display:none;">{'webmasterSubmitWebsite_checking'|lang} <img src="{"/templates/$assetTemplateName/images/loader.gif"|resurl}" alt="" /></div>
<input type="submit" class="button" value="{if !empty($edit)}{'submitForm_button_save'|lang}{else}{'webmasterSubmitWebsite_button_submit'|lang}{/if}" />
</div>

</div>
</form>
<script>
if(window.categorySelectInit) categorySelectInit(jQuery, window.categorySelectApiUrl);
if(window.categoryFinderInit) categoryFinderInit(jQuery);
if(window.arfoooTooltipInit) arfoooTooltipInit();
if(window.wordCounterInit) wordCounterInit(jQuery);
if(window.titleCounterInit) titleCounterInit(jQuery);
if(window.backlinkCheckerInit) backlinkCheckerInit(jQuery, setting.backlinkCheckUrl);
if(window.homeBadgeInit) homeBadgeInit(jQuery);
if(window.submitSectionsInit) submitSectionsInit(jQuery);
if(window.submitDraftInit) submitDraftInit(jQuery);

{* Opening hours widget — variables déclarées hors literal, appel dans literal *}
var _ohDays    = {$ohDaysJson|htmlspecialchars_decode};
var _ohClosed  = {$ohClosedJson|htmlspecialchars_decode};
var _ohCopyAll = {$ohCopyAllJson|htmlspecialchars_decode};
{literal}
if(window.openingHoursInit) {
    openingHoursInit(jQuery, _ohDays, _ohClosed, _ohCopyAll);
}
{/literal}

{* Liens profonds : déblocage selon la longueur de la description (texte sans balises) *}
{literal}
(function($){
    var $box = $('#deepLinks');
    if (!$box.length) return;
    var lockedTpl = $box.attr('data-locked') || '%d';
    var unlockedTxt = $box.attr('data-unlocked') || '';
    var $desc = $('#itemDescription');

    function descLength() {
        var div = document.createElement('div');
        div.innerHTML = $desc.val() || '';
        var text = (div.textContent || div.innerText || '').replace(/^\s+|\s+$/g, '');
        return text.length;
    }

    function update() {
        var len = descLength();
        $box.find('.deeplink-row').each(function(){
            var $row = $(this);
            var min = parseInt($row.attr('data-min'), 10);
            var open = len >= min;
            var $inputs = $row.find('input');
            var hasValue = $inputs.filter(function(){ return $(this).val() !== ''; }).length > 0;
            $row.toggleClass('deeplink-locked', !open);
            // Un lien déjà rempli reste modifiable (le serveur refusera s'il y en a trop)
            $inputs.prop('disabled', !open && !hasValue);
            $row.find('.deeplink-status').text(open ? unlockedTxt : lockedTpl.replace('%d', min - len));
        });
    }

    $desc.on('input keyup paste change', update);
    // Les champs sont remplis après le chargement (modification d'une fiche)
    window.setTimeout(update, 300);
    window.setInterval(update, 1000);
    update();
})(jQuery);
{/literal}

{* Logo : aperçu immédiat, logo existant en modification *}
{literal}
(function($){
    var $input = $('#logoInput');
    var $preview = $('#logoPreview');
    var $deleteLabel = $('#logoDeleteLabel');
    if (!$input.length) return;

    var item = window.setting && setting.item ? setting.item : null;
    if (item && item.logoSrc) {
        $preview.attr('src', setting.siteRootUrl + '/uploads/logos/' + item.logoSrc).prop('hidden', false);
        $deleteLabel.prop('hidden', false);
    }
    $input.on('change', function(){
        var file = this.files && this.files[0];
        if (!file) return;
        if (window.URL && URL.createObjectURL) {
            $preview.attr('src', URL.createObjectURL(file)).prop('hidden', false);
        }
    });
})(jQuery);

// SIRET : recherche dans l'API publique et pré-remplissage des champs vides
(function($){
    var $input = $('#siretInput');
    var $button = $('#siretLookupButton');
    var $status = $('#siretLookupStatus');
    if (!$input.length) return;
    var lastLookup = '';

    function fillIfEmpty(name, value) {
        var $field = $('#itemForm [name="' + name + '"]');
        if (value && $field.length && $.trim($field.val()) === '') {
            $field.val(value).trigger('change');
        }
    }

    function lookup() {
        var siret = $input.val().replace(/\D/g, '');
        if (siret.length !== 14 || siret === lastLookup) return;
        lastLookup = siret;
        $status.removeClass('ok warn').text('…');
        $.post(AppRouter.getRewrittedUrl('/webmaster/siretLookup'), { siret: siret }, null, 'json')
            .done(function(r){
                $status.text(r.message || '');
                if (r.status === 'ok' || r.status === 'closed') {
                    $status.addClass(r.status === 'ok' ? 'ok' : 'warn');
                    var c = r.company || {};
                    fillIfEmpty('name', c.name);
                    fillIfEmpty('address', c.address);
                    fillIfEmpty('zipCode', c.zipCode);
                    fillIfEmpty('city', c.city);
                    fillIfEmpty('yearFounded', c.yearFounded);
                    fillIfEmpty('country', 'France');
                    if (r.category && r.category.path && window.categorySelectPath) {
                        var current = $('#categoryIdHidden').val();
                        if (String(current) !== String(r.category.id)) {
                            var $line = $('<span class="siret-category"></span>').text($status.data('categoryText') + ' ' + r.category.label + ' ');
                            var $use = $('<button type="button" class="button-link"></button>').text($status.data('categoryUse'));
                            $use.on('click', function(){
                                window.categorySelectPath(r.category.path, { noScroll: true });
                                $line.text($status.data('categoryDone') + ' ' + r.category.label);
                            });
                            $status.append(' ', $line.append($use));
                        }
                    }
                } else {
                    $status.addClass('warn');
                }
            })
            .fail(function(){ $status.text(''); lastLookup = ''; });
    }

    $button.on('click', function(){ lastLookup = ''; lookup(); });
    $input.on('change blur', lookup);
})(jQuery);
{/literal}

{* shortDescription char counter — même logique lerp que wordCounter.js *}
{literal}
(function($){
    var $ta    = $('#shortDescInput');
    var $cnt   = $('#sdCharCount');
    var $bar   = $('#sdQualityBar');
    var $fill  = $('#sdQualityFill');
    var $label = $('#sdQualityLabel');
    if (!$ta.length) return;

    var labels = [
        $bar.attr('data-l0') || '',
        $bar.attr('data-l1') || 'Trop court',
        $bar.attr('data-l2') || 'Court',
        $bar.attr('data-l3') || 'Idéal \u2713',
        $bar.attr('data-l4') || 'Approche la limite'
    ];

    // Color stops keyed on char count (scale 0 → 300)
    var stops = [
        { c: 0,   r: 220, g: 38,  b: 38  },  // rouge  — vide
        { c: 60,  r: 249, g: 115, b: 22  },  // orange — trop court
        { c: 120, r: 34,  g: 197, b: 94  },  // vert   — idéal (critère du score)
        { c: 280, r: 34,  g: 197, b: 94  },  // vert   — toujours idéal
        { c: 300, r: 249, g: 115, b: 22  }   // orange — à la limite
    ];

    function lerp(a, b, t) { return Math.round(a + t * (b - a)); }
    function toRgb(s)      { return 'rgb(' + s.r + ',' + s.g + ',' + s.b + ')'; }

    function getColor(n) {
        if (n <= 0) return toRgb(stops[0]);
        for (var i = 0; i < stops.length - 1; i++) {
            if (n >= stops[i].c && n < stops[i + 1].c) {
                var t = (n - stops[i].c) / (stops[i + 1].c - stops[i].c);
                return toRgb({ r: lerp(stops[i].r, stops[i+1].r, t),
                                g: lerp(stops[i].g, stops[i+1].g, t),
                                b: lerp(stops[i].b, stops[i+1].b, t) });
            }
        }
        return toRgb(stops[stops.length - 1]);
    }

    function getLabel(n) {
        if (n === 0)   return labels[0];
        if (n < 60)    return labels[1];
        if (n < 120)   return labels[2];
        if (n < 290)   return labels[3];
        return labels[4];
    }

    function update() {
        var n     = $ta.val().length;
        var color = getColor(n);
        var pct   = Math.min(100, Math.round(n / 300 * 100));
        $cnt.text(n).css('color', color);
        $fill.css({ width: pct + '%', 'background-color': color });
        $label.text(getLabel(n)).css('color', color);
    }

    $ta.on('input keyup paste', update);
    update();
}(jQuery));
{/literal}
</script>

{include file="includes/footer.tpl"}
