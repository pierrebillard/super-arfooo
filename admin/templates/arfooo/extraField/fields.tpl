{* Champs d'un champ supplémentaire, communs à la création (category/edit.tpl) et à la modification (extraField/edit.tpl).
   Paramètre fieldEdit : 1 en modification (valeurs posées par extraField/editOnLoad.js).
   Les lignes extraField_row_url et extraField_row_file n'apparaissent que pour ces deux types ; les options
   d'une liste s'ajoutent une à une ou en lot (une par ligne). *}
{assign var="info" value="/templates/$templateName/images/icone_info.gif"|resurl}
{capture assign="rowField"}<input type="text" class="input_text_large" name="name" value="" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_field_name"}
{capture assign="rowField"}<select name="type"{if $fieldEdit} id="categoriesSelect"{/if}>
		<option value="">{'categoryEdit_select_type_field'|lang}</option>
		<option value="text">{'categoryEdit_type_text'|lang}</option>
		<option value="textarea">{'categoryEdit_type_textarea'|lang}</option>
		<option value="radio">{'categoryEdit_type_radio'|lang}</option>
		<option value="checkbox">{'categoryEdit_type_check'|lang}</option>
		<option value="select">{'categoryEdit_type_select'|lang}</option>
		<option value="range">{'categoryEdit_type_range'|lang}</option>
		<option value="url">{'categoryEdit_type_url'|lang}</option>
		<option value="file">{'categoryEdit_type_file'|lang}</option>
	</select>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_select_type_field"}
{capture assign="rowField"}<input type="radio" name="required" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="required" value="0"{if !$fieldEdit} checked="checked"{/if} /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_mandatory_field"}
{capture assign="rowField"}<input type="text" class="input_text_medium" name="suffix" value="" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_suffix"}
<tr class="extraField_row_url" style="display:none;">
	<td>{'categoryEdit_anchor'|lang}</td>
	<td><input type="radio" name="config[anchor]" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="config[anchor]" value="0" checked="checked" /> {'Off'|lang}</td>
</tr>
<tr class="extraField_row_url" style="display:none;">
	<td>{'categoryEdit_nofollow'|lang}</td>
	<td><input type="radio" name="config[nofollow]" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="config[nofollow]" value="0" checked="checked" /> {'Off'|lang}</td>
</tr>
<tr class="extraField_row_file" style="display:none;">
	<td>{'categoryEdit_extensions'|lang} <img src="{$info}" alt="" class="aide" title="{'categoryEdit_extensions_desc'|lang}" /> </td>
	<td><input type="text" class="input_text_medium" name="config[extensions]" value="" /></td>
</tr>
<tr class="extraField_row_file" style="display:none;">
	<td>{'categoryEdit_maxSize'|lang} <img src="{$info}" alt="" class="aide" title="{'categoryEdit_maxSize_desc'|lang}" /> </td>
	<td><input type="text" class="input_text_medium" name="config[maxSize]" value="" /></td>
</tr>
{capture assign="rowLabel"}{'categoryEdit_field_description'|lang} <img src="{$info}" alt="" class="aide" title="{'categoryEdit_field_description_desc'|lang}" />{/capture}{capture assign="rowField"}<textarea class="textarea_large" name="description" cols="50" rows="5"{if $fieldEdit} id="categoryDescription"{/if}></textarea>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
<tr style="display:none;" id="batchModeControlDiv">
	<td>
	<input type="button" class="button" id="addNewFieldButton" value="{'categoryEdit_add_new_option'|lang}" />
	<a href="#" id="batchModeLink">{'categoryEdit_quick_add'|lang}</a> <img src="{$info}" alt="" class="aide" title="{'categoryEdit_quick_add_desc'|lang}" />
	</td>
	<td>
	<div style="display:none;" id="batchModeDiv">
	<textarea id="batchTextarea" class="textarea_large"></textarea><br/>
	<input type="button" class="button" id="addBatchButton" value="{'categoryEdit_button_add'|lang}" /><br/>
	</div>
	</td>
</tr>
<tr>
<td colspan="2">
<textarea style="display: none" id="extraFieldOptionTemplate">
{literal}
<tr class="extraField">
<td>{'categoryEdit_option'|lang}</td>
<td><input type="text" name="option[{1}]"> <input type="button" class="button" value="{'button_delete'|lang}"/></td>
</tr>
{/literal}
</textarea>
<input type="hidden" name="option[0]" value="">
<table style="margin: auto;width: 400px;" id="extraFieldTable">
</table>
</td>
</tr>
