{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery.js /javascript/jquery/jquery.autoFill.js /javascript/jquery/jquery.tablednd.js /javascript/jquery/jquery-validate/jquery.validate.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/extraField/optionRows.js /admin/javascript/category/editOnLoad.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/jquery-ui.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
<script type="text/javascript">
setting.category = {$categoryJson|htmlspecialchars_decode};
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/category'|url}">{'menuLeftIndex_site_cat'|lang}</a>{/capture}
{capture assign="h1"}{'categoryEdit_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'categoryEdit_html_title'|lang}"}

{* La catégorie : parente, puis ses champs (valeurs posées par editOnLoad.js) *}
<div class="column_in_table2">
<form action="{"/admin/category/saveCategory"|url}" method="post" id="editCategoryForm" enctype="multipart/form-data">
<input type="hidden" name="categoryId" value="{$category.categoryId}"/>
<table class="table2" cellspacing="1">
<col class="col5-1" /><col class="col5-2" />
<tbody>
{capture assign="rowField"}<select name="parentCategoryId">
		<option value="0">{'Root'|lang}</option>
		{html_options options=$categoriesSelect}
		</select>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_parent_category"}
</tbody>
</table>
<table class="table2" cellspacing="1">
<col class="col7-1" /><col class="col7-2" />
<tbody>
{include file='category/fields.tpl' catEdit=1}
{* Traductions de la catégorie (1.7.0) : un bloc par langue active autre que celle par défaut *}
{if $categoryTranslations}
<tr><td colspan="2"><small>{'categoryEdit_translations_help'|lang}</small></td></tr>
{foreach from=$categoryTranslations value=t}
<tr class="category-lang-head"><th colspan="2">{'categoryEdit_translations'|lang}{'punct_colon'|lang}{$t.name} ({$t.code})</th></tr>
{capture assign="rowField"}<input type="text" class="input_text_large" name="tr[{$t.code}][name]" value="{$t.values.name}" lang="{$t.code}" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_category_name"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="tr[{$t.code}][urlName]" value="{$t.values.urlName}" spellcheck="false" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_url_name"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="tr[{$t.code}][title]" value="{$t.values.title}" lang="{$t.code}" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_category_title"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="tr[{$t.code}][navigationName]" value="{$t.values.navigationName}" lang="{$t.code}" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_nav"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="tr[{$t.code}][headerDescription]" value="{$t.values.headerDescription}" lang="{$t.code}" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_tag_h1"}
{capture assign="rowField"}<textarea name="tr[{$t.code}][metaDescription]" class="textarea_metas" lang="{$t.code}">{$t.values.metaDescription}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_meta"}
{capture assign="rowField"}<textarea class="textarea_extra_large" name="tr[{$t.code}][description]" cols="50" rows="5" lang="{$t.code}">{$t.values.description}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_text_description"}
{/foreach}
{/if}
{capture assign="rowField"}<input type="submit" name="edit" class="button2" value="{'button_edit'|lang}" /> <input type="button" name="delete" class="button2" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/category/delete/$category.categoryId"|url}');" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{* Nouveau champ supplémentaire pour les fiches de cette catégorie *}
<form action="{'/admin/extraField/saveField'|url}" method="post" id="newExtraFieldForm">
<div class="title_h_2">
<h2>{'categoryEdit_add_new_fields'|lang}</h2>
</div>
<div class="column_in_table2">
<input type="hidden" name="categoryId" value="{$category.categoryId}"/>
<table class="table2" cellspacing="1">
<col class="col7-1" /><col class="col7-2" />
<tbody>
{include file='extraField/fields.tpl' fieldEdit=0}
{capture assign="rowField"}<input type="submit" class="button" value="{'categoryEdit_button_create_field'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</div>
</form>

{* Champs existants (ordre modifiable par glisser-déposer) *}
<div class="title_h_2">
<h2>{'categoryEdit_organization'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="categoryEdit_th_name categoryEdit_th_type categoryEdit_th_desc categoryEdit_th_search categoryEdit_th_mandatory categoryEdit_th_management" listTable='id="extraFieldsTable"'}
{foreach from=$categoryExtraFields value=field}
<tr class="line{cycle values='1,2'}" id="extraFieldsTable-row-{$field.fieldId}">
	<td>{$field.name}</td>
	<td>{$field.type}</td>
	<td>{$field.description}</td>
	<td><input type="checkbox" name="inSearchEngine[{$field.fieldId}]"></td>
	<td>{if $field.required}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
	<td><a href="{"/admin/extraField/edit/$field.fieldId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/extraField/delete/$field.fieldId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{* Place de chaque champ dans le moteur de recherche de la catégorie (editOnLoad.js) *}
<form action="" method="post" id="searchEngineExtraFieldsForm">
<div class="column_in_table2">
<div id="searchEngineExtraFields" style="height: 200px; border-bottom:1px solid #aaa; overflow: hidden; position: relative;">
</div>
<div style="padding:10px; text-align:center">
<input type="submit" value="{'button_save'|lang}">
</div>
</div>
</form>

{include file='includes/footer.tpl'}
