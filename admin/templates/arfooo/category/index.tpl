{capture assign="headData"}
<link href="{"/templates/$templateName/css/upload.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery.js /javascript/jquery/jquery.fileUploader.js /javascript/jquery/jquery.charCounter.js /javascript/jquery/jquery.autoFill.js /javascript/jquery/jquery.livequery.js /javascript/jquery/jquery.tablednd.js /javascript/jquery/jquery-validate/jquery.validate.js"}
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.keywordSelector.js /javascript/jquery/jquery.form.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/ad/jquery.adEditor.js /javascript/jquery/jquery.popup.js /javascript/jquery/jquery.itemEditor.js /admin/javascript/category/indexOnLoad.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.ajaxUpload.js'|resurl}"></script>
<script type="text/javascript">
// Pas de limite de longueur ni de mots-clés pour l'administrateur
setting.siteDescriptionMaxLength = 0;
setting.maxKeywordsCountPerSite = 1000;
setting.categoryId = {$parentCategoryId};
setting.adPage = "category{$parentCategoryId}";
setting.adPage2 = "siteCustomCategory{$parentCategoryId}";
tinyMCE.execCommand('mceAddControl', false, 'categoryDescription');
{if $setting.siteDescriptionHtmlEnabled}
tinyMCE.execCommand('mceAddControl', false, 'itemDescription');
{/if}
{if !empty($tempId)}
setting.tempId = "{$tempId}";
{/if}
</script>
{/capture}
{capture assign="categoryPath"}<a href="{'/admin/category'|url}" class="link_bold">{'Root'|lang}</a>
{foreach from=$categoryParentsData value=category} &gt; <a href="{"/admin/category/index/$category.categoryId/"|url}" class="link_bold">{$category.name}</a>
{/foreach}{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/category'|url}">{'menuLeftIndex_site_cat'|lang}</a> &gt; {$categoryPath}{/capture}
{capture assign="h1"}{'categoryIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'categoryIndex_html_title'|lang}"}

{* Chemin de la catégorie et saut direct vers une autre *}
<div class="column_in">
{$categoryPath}
<br /><br />
<select name="parentCategoryId" id="categoriesSelect">
<option value="0">{'Root'|lang}</option>
{html_options options=$categoriesSelect selected=$parentCategoryId}
</select>
</div>

{* Sous-catégories (ordre modifiable par glisser-déposer) *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="categoryIndex_th_categories categoryIndex_th_sub categoryIndex_th_management" listTable='id="categoriesTable"'}
{foreach from=$categories value=category}
<tr class="line{cycle values='1,2'}" id="categoriesTable-row-{$category.categoryId}">
	<td><a href="{"/admin/category/index/$category.categoryId"|url}">
		<img src="{"/uploads/images_categories/$category.imageSrc"|resurl}" alt="" class="categories" /> {$category.name}</a>&nbsp;&nbsp; ({$category.validatedSitesCount})</td>
	<td>{if $category.possibleTender}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
	<td><a href="{"/admin/category/edit/$category.categoryId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/category/delete/$category.categoryId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{* Nouvelle catégorie, ou sous-catégorie de la catégorie affichée *}
<div class="title_h_2">
<h2>{if empty($currentCategory)}{'categoryIndex_create_category'|lang}{else}{'categoryIndex_create_subcategory_in'|lang} {$currentCategory.name}{/if}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/category/saveCategory'|url}" method="post" enctype="multipart/form-data">
<input type="hidden" name="parentCategoryId" value="{$parentCategoryId}" />
<table class="table2" cellspacing="1">
<tbody>
{include file='category/fields.tpl' catEdit=0}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_create'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{if $parentCategoryId}

{* Fiches publiées de la catégorie *}
<div class="title_h_2">
<h2>{'categoryIndex_websites_in_category'|lang} {$currentCategory.name}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="categoryIndex_th_websites categoryIndex_th_banned categoryIndex_th_backlink categoryIndex_th_management"}
{foreach from=$sites value=site}
<tr class="line{cycle values='1,2'}">
	<td><a href="{"/admin/site/edit/$site.siteId"|url}" title="{$site.siteTitle}">{$site.siteTitle}</a></td>
	<td>{if $site.status == 'banned'}<span class="text_red">{'Yes'|lang}</span>{else}<span class="text_green">{'No'|lang}</span>{/if}</td>
	<td>{if $site.returnBond == ''}<span class="text_red">{'No'|lang}</span>{else}<span class="text_green">{'Yes'|lang}</span>{/if}</td>
	<td><a href="{"/admin/site/edit/$site.siteId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/site/delete/$site.siteId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}

{include file="includes/pageNavigation.tpl"}

</div>

{* Nouvelle fiche, publiée directement dans cette catégorie *}
<div class="title_h_2">
<h2>{'categoryIndex_add_website_in'|lang} {$currentCategory.name}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/site/saveSite'|url}" method="post" enctype="multipart/form-data" id="itemForm">
<input type="hidden" name="categoryId" value="{$parentCategoryId}" />
<input type="hidden" name="forceCategoryDuplicate" value="0" />
<input type="hidden" name="forcePossibleTender" value="0" />
<input type="hidden" name="status" value="validated" />
<input type="hidden" name="tempId" value="{$tempId}"/>

{include file='includes/sectionTop.tpl' secKey="categoryIndex_general_information" secFirst=1}
{if $setting.countryFlagsEnabled}
{capture assign="rowField"}<select name="countryCode" class="" id="countryCode">
		<option value=''>{'categoryIndex_select_website_language'|lang}</option>
		{html_options options=$countryFlags}
		</select>
		<img src="" alt="" id="countryFlagImage" style="display:none;" />
{/capture}
{include file='includes/row.tpl' rowKey="categoryIndex_website_language"}
{/if}
{capture assign="rowField"}<select name="webmasterId">
		<option value="0">{'categoryIndex_admin'|lang}</option>
		{html_options options=$webmasters}
		</select>{/capture}
{include file='includes/row.tpl' rowKey="categoryIndex_webmaster"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_name" rowName="webmasterName"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_email" rowName="webmasterEmail"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_website_title" rowName="siteTitle"}
{capture assign="rowField"}<input type="text" class="input_text_metas" name="url" value="http://" /> <input type="button" class="button" value="{'categoryIndex_button_metas'|lang}" name="metaTagButton"/>{/capture}
{include file='includes/row.tpl' rowKey="categoryIndex_website_adress"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_rss_feed_title" rowName="rssTitle"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_rss_feed_url" rowName="rssFeedOfSite"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_backlink_adress" rowName="returnBond"}
{capture assign="rowField"}
	{if $setting.siteDescriptionHtmlEnabledAdmin}
		<input type="radio" name="descriptionDisplayMethod" value="text"> {'categoryIndex_website_description_html_text'|lang}
		<input type="radio" name="descriptionDisplayMethod" value="htmlAdmin" checked="checked"> {'categoryIndex_website_description_html_admin'|lang}<br />
	{/if}
	<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="itemDescription"></textarea><br/>
	<span id="descriptionCharsLeftCounter"></span> {'categoryIndex_website_description_characters'|lang}
{/capture}
{include file='includes/row.tpl' rowKey="categoryIndex_website_description"}
{include file='includes/sectionBottom.tpl'}

{if $setting.itemGalleryImagesEnabled}
{include file='includes/sectionTop.tpl' secKey="categoryIndex_photos" secOut="column_in_subbmit_out1"}
{capture assign="rowField"}<div id="fileUploadPanel" class="fileUploader">
		<input type="button" id="uploadGalleryImageButton" class="button" value="Add gallery image"/><br/><br/>
		</div>
{/capture}
{include file='includes/row.tpl' rowKey="categoryIndex_add_photos"}
{include file='includes/sectionBottom.tpl'}
{/if}

{* Champs supplémentaires de la catégorie, chargés par itemEditor *}
{include file='includes/sectionTop.tpl' secKey="categoryIndex_new_fields" secBodyId="itemFormExtraFields"}

{include file='includes/sectionBottom.tpl'}

{* Mots-clés : le modèle de ligne est recopié par keywordSelector *}
<div class="column_in_subbmit">
{'categoryIndex_keywords'|lang}
</div>
<div class="column_in_subbmit_out">
<table class="table2" cellspacing="1" id="keywordsSelectTable">
<col class="col3" /><col class="col4" />
<textarea style="display:none;" id="keywordRowTemplate">
<tr>
	<td>{'categoryIndex_keyword'|lang} {literal}{0}{/literal}</td>
	<td><select name="keywords[]">
		<option value=""> {'categoryIndex_select_keyword'|lang} </option>
		{foreach from=$allKeywordsList value=keyword key=keywordId}
		<option value="{$keywordId}" >{$keyword} </option>
		{/foreach}
	</select></td>
</tr>
</textarea>
</table>
</div>

{if $setting.companyInfoEnabled}
{include file='includes/sectionTop.tpl' secKey="categoryIndex_company_information"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_adress" rowName="address"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_postal_code" rowName="zipCode"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_city" rowName="city"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_country" rowName="country"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_phone" rowName="phoneNumber"}
{include file='includes/rowText.tpl' rowKey="categoryIndex_fax" rowName="faxNumber"}
{include file='includes/sectionBottom.tpl'}
{/if}

{include file='includes/sectionTop.tpl' secKey="categoryIndex_others_info"}
{capture assign="rowField"}<select name="priority">
		{html_options options=$priorites}
		</select>{/capture}
{include file='includes/row.tpl' rowKey="categoryIndex_priority"}
{capture assign="rowLabel"}&nbsp;{/capture}{capture assign="rowField"}<div id="siteLoader" style="display:none;"> {'categoryIndex_checking'|lang} <img src="{"/templates/$templateName/images/loader.gif"|resurl}"></div>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}&nbsp;{/capture}{capture assign="rowField"}<input type="submit" class="button" value="{'button_create'|lang}" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{include file='includes/sectionBottom.tpl'}
</form>
</div>

{* Publicités de la page de cette catégorie (jquery.adEditor.js) *}
<form id="editAdsForm">
<div class="title_h_2">
<h2>{'categoryIndex_advertisement_in'|lang} {$currentCategory.name}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowLabel"}{'categoryIndex_predefine_ad'|lang} <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{'categoryIndex_predefine_ad_desc1'|lang} {'categoryIndex_predefine_ad_desc2'|lang}" />{/capture}{capture assign="rowField"}<input type="radio" name="predefine" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="predefine" value="0" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>

<div class="title_h_2">
<h2>{'categoryIndex_advertisement_in'|lang} {$currentCategory.name}</h2>
</div>
{capture assign="adsMiddle"}
<div class="ads_show_arbo">
{'Root'|lang} &gt; {$currentCategory.name}
</div>
{include file='ad/slot.tpl' slot="overSubcategories"}
<div class="ads_title_out">
<div class="ads_title">
{'categoryIndex_category_name'|lang}
</div>
</div>
<div class="ads_column_in">
{'categoryIndex_category'|lang} 1 {'categoryIndex_category'|lang} 2<br />
{'categoryIndex_category'|lang} 3 {'categoryIndex_category'|lang} 4
</div>
{include file='ad/slot.tpl' slot="overDescription"}
<div class="ads_column_in">
<i>{'categoryIndex_category_description'|lang}</i>
</div>
{include file='ad/slot.tpl' slot="overSitesList"}
{include file='ad/positions.tpl' posCount=9 posGreyFirst=1}
{/capture}
{include file='ad/frame.tpl'}
</form>

{* Publicités des pages des fiches de cette catégorie *}
<form id="editAdsForm2">
<div class="title_h_2">
<h2>{'categoryIndex_h2_predefine_in'|lang} {$currentCategory.name}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowLabel"}{'categoryIndex_predefine_position_ad'|lang} <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{'categoryIndex_predefine_position_desc1'|lang} {'categoryIndex_predefine_position_desc2'|lang}" />{/capture}{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowNoColon=1}
</tbody>
</table>
</div>
<div class="title_h_2">
<h2>{'categoryIndex_h2_predefine'|lang}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {'Website'|lang}{/capture}
{capture assign="slotsTitle"}{'predefineSite_website_title'|lang}{/capture}
{capture assign="adsMiddle"}{include file='ad/siteSlots.tpl'}{/capture}
{include file='ad/frame.tpl'}
</form>

{/if}

{include file='includes/footer.tpl'}
