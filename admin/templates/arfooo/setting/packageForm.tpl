{* Formulaire d'un forfait. Paramètre edit : 1 pour modifier $package (valeurs posées par editPackageOnLoad.js),
   0 pour en créer un nouveau. Infobulles : {'clé'|lang} des champs suivis de _desc. *}
{assign var="info" value="/templates/$templateName/images/icone_info.gif"|resurl}
<table class="table2" cellspacing="1">
<col class="col7-1"><col class="col7-2">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="name" value="" />{/capture}
{include file='includes/row.tpl' rowKey="settingEditPackage_criteria_name"}
{capture assign="rowLabel"}{'settingEditPackage_criteria_image'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_criteria_image_desc'|lang}" />{/capture}{capture assign="rowField"}{if $edit && $package.imageSrc}<span id="removeImageLink"><a href="{"/admin/setting/deletePackageImage/$package.packageId"|url}" onclick="return $.confirmLinkClick('{'Do you really want to delete image?'|lang}', this.href);">{'Delete Image'|lang}</a><br /></span>
	<img src="{$package.imageSrc}" alt="" width="30" height="30"/><br/>{/if}
	<input type="file" class="input_text_small" style="width:155px;" name="uploadImage" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'settingEditPackage_price'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_price_desc'|lang}" />{/capture}{capture assign="rowField"}<input type="text" class="input_text_small" name="amount" value="" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'settingEditPackage_priority'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_priority_desc'|lang}" />{/capture}{capture assign="rowField"}<select name="priority" class="select-categoriesandgames">{html_options options=$priorities selected=0}</select>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'settingEditPackage_characters_numb'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_characters_numb_desc'|lang}" />{/capture}{capture assign="rowField"}<input type="text" class="input_text_small" name="siteDescriptionMaxLength" value="" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'settingEditPackage_characters_min_numb'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_characters_min_numb_desc'|lang}" />{/capture}{capture assign="rowField"}<input type="text" class="input_text_small" name="siteDescriptionMinLength" value="" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'settingEditPackage_keywords'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_keywords_desc'|lang}" />{/capture}{capture assign="rowField"}<input type="text" class="input_text_small" name="maxKeywordsCountPerSite" value="" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="radio" name="backLinkMandatory" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="backLinkMandatory" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="settingEditPackage_backlink"}
{capture assign="rowField"}<input type="radio" name="siteDescriptionHtmlEnabled" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="siteDescriptionHtmlEnabled" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="settingEditPackage_html_enabled"}
{capture assign="rowField"}<textarea class="textarea_large" name="siteDescriptionHtmlAllowedTags" cols="30" rows="5"></textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingEditPackage_html_allowed_tags"}
{capture assign="rowField"}<textarea class="textarea_large" name="siteDescriptionHtmlAllowedCssProperties" cols="30" rows="5"></textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingEditPackage_html_allowed_css_properties"}
{capture assign="rowLabel"}{'settingEditPackage_criteria_description'|lang} <img src="{$info}" alt="" class="aide" title="{'settingEditPackage_criteria_description_desc'|lang}" />{/capture}{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="packageDescription">{if $edit}{$package.description}{/if}</textarea>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{if $edit} <input type="button" name="delete" class="button" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/setting/deletePackage/$package.packageId"|url}');" />{/if}{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
