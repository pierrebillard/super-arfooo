{capture assign="headData"}
<link href="{"/templates/$templateName/css/upload.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery.js /javascript/jquery/jquery.autoFill.js /javascript/jquery/jquery.fileUploader.js /javascript/jquery/jquery.charCounter.js /admin/javascript/ad/jquery.adEditor.js /javascript/jquery/jquery.livequery.js /javascript/jquery/jquery-validate/jquery.validate.js"}
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.keywordSelector.js /javascript/jquery/jquery.form.js /javascript/jquery/jquery.adminFormTool.js /javascript/jquery/jquery.itemEditor.js /javascript/jquery/jquery.popup.js /javascript/jquery/jquery.ajaxUpload.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js /admin/javascript/comment/CommentEditor.js /admin/javascript/site/editOnLoad.js"}
<script type="text/javascript">
// <![CDATA[
// Pas de limite de longueur ni de mots-clés pour l'administrateur ; valeurs de la fiche posées par itemEditor
setting.siteDescriptionMaxLength = 0;
setting.siteDescriptionMinLength = 0;
setting.maxKeywordsCountPerSite = 1000;
setting.siteId = {$siteId};
setting.item = {$siteJson|htmlspecialchars_decode};
setting.adPage = "site{$siteId}";
setting.websiteDataUrl = "/admin/site/getWebsiteData";
setting.webmasterDataUrl = "/admin/site/getWebmasterData";
// ]]>
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/category'|url}">{'menuLeftIndex_site_cat'|lang}</a> &gt; <a href="{'/admin/category'|url}" class="link_bold">{'Root'|lang}</a>
{foreach from=$site.categoryParentsData value=category}
&gt; <a href="{"/admin/category/index/$category.categoryId/"|url}" class="link_bold"> {$category.name} </a>
{/foreach}
&gt; <a href="{"/admin/site/edit/$site.siteId"|url}" class="link_bold">{$site.siteTitle}</a>{/capture}
{capture assign="h1"}{'siteEdit_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'siteEdit_html_title'|lang}"}

<form action="{"/admin/site/saveSite"|url}" method="post" id="itemForm">
<div class="column_in_table2">
<input type="hidden" name="siteId" value="{$siteId}"/>

{* Catégories *}
{include file='includes/sectionTop.tpl' secKey="siteEdit_cat" secFirst=1 secOut="column_in_subbmit_out1" secCols="col5-1,col5-2"}
{capture assign="rowField"}<select name="categoryId">
		<option value=''></option>
		{html_options options=$selectCategories}
	</select>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_cat"}
{capture assign="rowField"}
	<select name="additionalCategoryIds[]" size="5" multiple="multiple">
	<option value="">{'siteEdit_additional_categories_none'|lang}</option>
	{html_options options=$selectCategories}
	</select>
{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_additional_categories"}
{include file='includes/rowText.tpl' rowKey="siteEdit_category_proposal" rowName="proposalForCategory"}
{include file='includes/sectionBottom.tpl'}

{* Photos et miniature *}
{include file='includes/sectionTop.tpl' secKey="siteEdit_images" secOut="column_in_subbmit_out1" secTable='style="width:100%"'}
{if $setting.itemGalleryImagesEnabled}
{capture assign="rowField"}<div id="fileUploadPanel" class="fileUploader">
		<input type="button" id="uploadGalleryImageButton" class="button" value="{'siteEdit_add_an_image'|lang}"/><br/><br/>
		</div>
{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_add_images"}
{/if}
{capture assign="rowField"}
	<div class="column_in_edit_image">
	{if $displayRemoveImage}<span id="removeImageLink"><a href="{"/admin/site/deleteSiteImage/$site.siteId"|url}" onclick="return $.confirmLinkClick('{'siteEdit_delete_image'|lang}', this.href);">{'siteEdit_delete_thumbs_customized'|lang}</a><br /></span>{/if}
	<img src="{$site.imageSrc}" alt="" class="website_image" id="siteThumb"/><br style='clear:both;'/>
	<input type="button" id="uploadThumbButton" class="button" value="{'siteEdit_upload_another_thumbs'|lang}"/>
	</div>
{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_thumbs"}
{capture assign="rowField"} <a href="{"/admin/site/setThumb/$site.siteId/refresh"|url}">{'siteEdit_update_thumbs'|lang}</a><br/>
		<a href="{"/admin/site/setThumb/$site.siteId/delnormal"|url}">{'siteEdit_delete_thumbs'|lang}</a><br/>
		<a href="{"/admin/site/setThumb/$site.siteId/delascreen"|url}">{'siteEdit_delete_ascreen'|lang}</a>
{/capture}
{include file='includes/row.tpl'}
{include file='includes/sectionBottom.tpl'}

{* Informations générales *}
<div class="column_in_subbmit">
{'siteEdit_general_information'|lang}
</div>
<div class="column_in_subbmit_out">
<div class="column_in_table3">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody>
{if $setting.countryFlagsEnabled}
{capture assign="rowField"}<select name="countryCode" class="" id="countryCode">
		<option value=''>{'siteEdit_select_language_site'|lang}</option>
		{html_options options=$countryFlags}
		</select>
		<img src="" alt="" id="countryFlagImage" style="display:none;" />
{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_language_site"}
{/if}
{capture assign="rowField"}<select name="webmasterId">
		{html_options options=$webmasters selected=$site.webmasterId}
		</select>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_webmaster_email"}
{capture assign="rowField"}<select name="unclaimed">
		<option value="0"{if $site.unclaimed != '1'} selected="selected"{/if}>{'siteEdit_unclaimed_no'|t}</option>
		<option value="1"{if $site.unclaimed == '1'} selected="selected"{/if}>{'siteEdit_unclaimed_yes'|t}</option>
		</select><br /><small>{'siteEdit_unclaimed_hint'|t}</small>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_unclaimed"}
{include file='includes/rowText.tpl' rowKey="siteEdit_webmaster_name" rowName="webmasterName"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="webmasterEmail" value="" />(<a href="{"/contact/contactPopup/$site.siteId"|url}" class="dialog link_green" id="contactAdvertiserLink">{'siteEdit_webmaster_contact'|lang}</a>){/capture}
{include file='includes/row.tpl' rowKey="siteEdit_webmaster_email"}
{include file='includes/rowText.tpl' rowKey="siteEdit_website_title" rowName="siteTitle"}
{capture assign="rowField"}<input type="text" class="input_text_metas" name="url" value="http://" /> <input type="button" class="button" value="{'siteEdit_button_metas'|lang}" id="metaTagButton"/> (<a href="{$site.url}" class="link_green" target="_blank">{'siteEdit_display_website'|lang}</a>){/capture}
{include file='includes/row.tpl' rowKey="siteEdit_website_url"}
{include file='includes/rowText.tpl' rowKey="siteEdit_rss_feed_title" rowName="rssTitle"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="rssFeedOfSite" value="" /> {if $site.rssFeedOfSite}(<a href="{$site.rssFeedOfSite}" class="link_green" target="_blank">{'siteEdit_display_rss_feed'|lang}</a>){/if}{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_rss_feed_url"}
{include file='includes/rowText.tpl' rowKey="siteEdit_backlink_url" rowName="returnBond"}
{capture assign="rowField"}
		{if $setting.siteDescriptionHtmlEnabledAdmin}
		<input type="radio" name="descriptionDisplayMethod" value="text"> {'siteEdit_website_html_text'|lang}
		<input type="radio" name="descriptionDisplayMethod" value="html"> {'siteEdit_website_html_user'|lang}
		<input type="radio" name="descriptionDisplayMethod" value="htmlAdmin"> {'siteEdit_website_html_admin'|lang}<br />
		{/if}
		<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="itemDescription"></textarea><br/>
		<span id="descriptionCharsLeftCounter"></span> {'categoryIndex_website_description_characters'|lang}
{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_website_desc"}
{capture assign="rowAfter"}<br /><small>{'siteEdit_seo_title_help'|lang}</small>{/capture}
{include file='includes/rowText.tpl' rowKey="siteEdit_seo_title" rowName="seoTitle" rowAttrs='maxlength="150"'}
{include file='includes/rowText.tpl' rowKey="siteEdit_company_name" rowName="name" rowAttrs='maxlength="150"'}
{include file='includes/rowText.tpl' rowKey="siteEdit_siret" rowName="siret" rowSize="medium" rowAttrs='maxlength="17"'}
{include file='includes/rowText.tpl' rowKey="siteEdit_area_served" rowName="areaServed" rowAttrs='maxlength="255"'}
{capture assign="rowField"}<label class="inline-check"><input type="checkbox" name="noPublicAddress" value="1"/> {'siteEdit_no_public_address_label'|lang}</label>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_no_public_address"}
{include file='includes/rowText.tpl' rowKey="siteEdit_price_range" rowName="priceRange" rowAttrs='maxlength="150"'}
{capture assign="rowField"}<textarea class="input_text_large" name="shortDescription" rows="2" maxlength="300" style="resize:vertical"></textarea>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_short_desc"}
{* Liens profonds : adresse et texte du lien *}
{for start=1 stop=4 step=1 value=n}
{capture assign="rowLabel"}{'deepLink_section_title'|lang} {$n}{/capture}{capture assign="rowField"}
		<input type="text" class="input_text_large" name="deepLink{$n}Url" value="" placeholder="{'deepLink_url_label'|lang}" /><br/>
		<input type="text" class="input_text_large" name="deepLink{$n}Anchor" value="" maxlength="80" placeholder="{'deepLink_anchor_label'|lang}" />
{/capture}
{include file='includes/row.tpl'}
{/for}
</tbody>
</table>
</div>

{* Champs supplémentaires de la catégorie, chargés par itemEditor *}
<div class="column_in_subbmit">
{'siteEdit_additional_fields'|lang}
</div>
<div class="column_in_subbmit_out">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody id="itemFormExtraFields">

</tbody>
</table>
</div>

{* Mots-clés : le modèle de ligne est recopié par keywordSelector *}
<div class="column_in_subbmit">
{'siteEdit_select_keywords'|lang}
</div>
<div class="column_in_subbmit_out">
<table class="table2" cellspacing="1" id="keywordsSelectTable">
<col class="col3"/><col class="col4"/>
<textarea style="display:none;" id="keywordRowTemplate">
<tr>
	<td>{'siteEdit_keyword'|lang} {literal}{0}{/literal}</td>
	<td><select name="keywords[]">
		<option value=""> {'siteEdit_select_keyword'|lang} </option>
		{foreach from=$allKeywordsList value=keyword key=keywordId}
		<option value="{$keywordId}" >{$keyword} </option>
		{/foreach}
	</select></td>
</tr>
</textarea>
</table>
</div>

<div class="column_in_subbmit_out">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
{include file='includes/rowText.tpl' rowKey="siteEdit_keyword_proposal" rowName="proposalForKeywords"}
</table>
</div>

{if $setting.companyInfoEnabled}
{* Coordonnées de l'entreprise *}
<div class="column_in_subbmit">
{'siteEdit_company_info'|lang}
</div>
<div class="column_in_subbmit_out">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_large" name="address" value="" /> {if $setting.googleMapEnabled && !empty($site.city)}(<a href="{"/admin/site/showMap/$site.siteId"|url}" class="link_green" target="_blank" rel="noopener">{'siteEdit_display_google_maps'|lang}</a>){/if}{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_adress"}
{include file='includes/rowText.tpl' rowKey="siteEdit_postal_code" rowName="zipCode"}
{include file='includes/rowText.tpl' rowKey="siteEdit_city" rowName="city"}
{include file='includes/rowText.tpl' rowKey="siteEdit_country" rowName="country"}
{include file='includes/rowText.tpl' rowKey="siteEdit_phone" rowName="phoneNumber"}
{include file='includes/rowText.tpl' rowKey="siteEdit_fax" rowName="faxNumber"}
</tbody>
</table>
</div>
{/if}

{* Compteurs, état, priorité, cases d'ouverture, paiement *}
<div class="column_in_subbmit">
{'siteEdit_other_settings'|lang}
</div>
<div class="column_in_subbmit_out">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody>
{include file='includes/rowText.tpl' rowKey="siteEdit_hits_numbers" rowName="visitsCount" rowSize="small"}
{include file='includes/rowText.tpl' rowKey="siteEdit_rating_number" rowName="votesCount" rowSize="small" rowAttrs='readonly="readonly"'}
{include file='includes/rowText.tpl' rowKey="siteEdit_rating_average" rowName="votesAverage" rowSize="small" rowAttrs='readonly="readonly"'}
{include file='includes/rowText.tpl' rowKey="siteEdit_visitors_sent" rowName="referrerTimes" rowSize="small"}
{capture assign="rowField"}<select name="problemExists">
		{html_options options=$yesNoOptions}
		</select>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_website_problem"}
{capture assign="rowField"}<select name="status">
		<option value="validated"> {'siteEdit_websiste_approved'|lang} </option>
		<option value="waiting" selected="selected"> {'siteEdit_websiste_pending'|lang} </option>
		<option value="banned"> {'siteEdit_websiste_banned'|lang} </option>
		</select>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_websiste_status"}
{capture assign="rowField"}<select name="priority" class="select-categoriesandgames">
		{html_options options=$priorites}
		</select>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_website_priority"}
{if $setting.partnershipSearchingEnabled}
{capture assign="rowField"}<input type="checkbox" name="searchPartnership" value="1"/>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_search_partner"}
{capture assign="rowField"}<input type="checkbox" name="openToGuestPosts" value="1"/>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_guest_posts"}
{capture assign="rowField"}<input type="checkbox" name="forSaleSoon" value="1"/>{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_for_sale"}
{/if}
{capture assign="rowField"}
{if $site.siteType == "basic"}
{'siteEdit_payment_free'|lang}
{else}
{'siteEdit_payment_premium'|lang} - {$package.name} - {$site.paymentProcessorName} <br/>
{'siteEdit_payment_status'|lang}{'punct_colon'|lang}{if $site.paymentStatus == "pending"}{'siteEdit_payment_status_pending'|lang}{elseif $site.paymentStatus == "denied"}{'siteEdit_payment_status_denied'|lang}{else}{'siteEdit_payment_status_paid'|lang}{/if}
{/if}
{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_website_payment_detail"}
{capture assign="rowField"}{$site.ip}{/capture}
{include file='includes/row.tpl' rowKey="siteEdit_webmaster_IP"}
{capture assign="rowField"}
	<div id="siteLoader" style="display:none;"> {'siteEdit_checking_website'|lang} <img src="{"/templates/$templateName/images/loader.gif"|resurl}" /></div>
	<input type="submit" class="button" value="{'button_save'|lang}" /> <input type="button" class="button" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/site/delete/$siteId/1"|url}');" />
{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</div>
</div>

</div>
</form>

{* Avis des visiteurs sur cette fiche (CommentEditor.js) *}
<div class="title_h_2">
<h2>{'siteEdit_website_comments'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="siteEdit_th_comments siteEdit_th_users siteEdit_th_date siteEdit_th_ip siteEdit_th_validated Management"}
{foreach from=$comments value=comment}
<form id="commentForm{$comment.commentId}">
<tr class="line{cycle values='1,2'}" id="commentForm{$comment.commentId}">
	<td><textarea class="textarea_large" name="text" cols="50" rows="5">{$comment.text}</textarea></td>
	<td><input type="text" class="input_text_small" name="pseudo" value="{$comment.pseudo}" /></td>
	<td><input type="text" class="input_text_small" name="date" value="{$comment.date}" /></td>
	<td>{$comment.remoteIp}</td>
	<td>{if $comment.validated}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
	<td>{include file='comment/actions.tpl'}</td>
</tr>
</form>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{* Publicités de la page de cette fiche (jquery.adEditor.js) *}
<form id="editAdsForm">
<div class="title_h_2">
<h2>{'siteEdit_ad_website_detail'|lang}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>

<div class="title_h_2">
<h2>{'siteEdit_ad_website_detail'|lang}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} {foreach from=$site.categoryParentsData value=category} &gt; {$category.name} {/foreach} &gt; {$site.siteTitle}{/capture}
{capture assign="adsMiddle"}{include file='ad/siteSlots.tpl' slotsTitle=$site.siteTitle}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
