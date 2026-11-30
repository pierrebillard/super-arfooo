{* Champs supplémentaires de la catégorie choisie, insérés dans le formulaire d'inscription par jquery.itemEditor.js.
   Nom des champs : extraField[<numéro>] ; les classes extraField_<type> servent au script, à la validation et
   à la mise en forme. *}
{foreach from=$extraFields value=extraField}
{assign var="fieldName" value="extraField[$extraField.fieldId]"}
{assign var="fieldType" value=$extraField.type}
{assign var="fieldNeed" value=""}{if $extraField.required}{assign var="fieldNeed" value="required"}{/if}
{capture assign="rowField"}
{if $fieldType == "textarea"}
<textarea name="{$fieldName}" class="extraField_textarea {$fieldNeed}"></textarea>
{elseif $fieldType == "text"}
<input type="text" name="{$fieldName}" class="extraField_text {$fieldNeed}"/>
{elseif $fieldType == "range"}
<input type="text" name="{$fieldName}" class="extraField_range {$fieldNeed}" size="5"/>
{elseif $fieldType == "select"}
<select name="{$fieldName}" class="extraField_select {$fieldNeed}">
<option value="">{'extraFieldItemForm_select_option'|lang}</option>
{foreach from=$extraField.options value=option}
<option value="{$option.value}">{$option.label}</option>
{/foreach}
</select>
{elseif $fieldType == "radio"}
{foreach from=$extraField.options value=option}
<input type="radio" name="{$fieldName}" value="{$option.value}" class="extraField_radio {$fieldNeed}"/> {$option.label}
{/foreach}
{elseif $fieldType == "checkbox"}
{* Cases par rangées de trois *}
{foreach from=$extraField.options value=option name=boxes}
{if $templatelite.foreach.boxes.iteration % 3 == 1}
{if $templatelite.foreach.boxes.iteration != 1}
</p>
{/if}
<p class="form">
{/if}
<label class="infos_checkbox">
<input type="checkbox" name="{$fieldName}[]" value="{$option.value}" class="extraField_checkbox {$fieldNeed}"/> {$option.label}
</label>
{/foreach}
</p>
{elseif $fieldType == "url"}
{'extraFieldItemForm_url'|lang}<br />
<input type="text" name="{$fieldName}[url]" class="extraField_url_url {$fieldNeed}" />
{if $extraField.config.anchor}
<br />
{'extraFieldItemForm_anchor'|lang}<br />
<input type="text" name="{$fieldName}[anchor]" class="extraField_url_anchor" />
{/if}
{elseif $fieldType == "file"}
{* Le fichier choisi part avec le formulaire ; fileSrc dit au serveur s'il y en a un (jquery.itemEditor.js) *}
<span class="extraField_file_manage_area">
<input type="hidden" class="extraField_file_fileSrc {$fieldNeed}" name="{$fieldName}[fileSrc]" />
<input type="hidden" class="extraField_file_fieldId" name="{$fieldName}[fileId]" value="{$extraField.fieldId}" />
{'extraFieldItemForm_file'|lang} ({$extraField.config.extensions})<br />
<input type="file" class="extraField_file_file" onchange="$(this).prevAll('.extraField_file_fileSrc').val('selected');" name="{$fieldName|replace:'[':'_'|replace:']':'_'}file" />
<br />
{'extraFieldItemForm_file_title'|lang}<br />
<input type="text" name="{$fieldName}[title]" class="extraField_file_title" />
<a href="" class="extraField_file_download_link" style="display:none;">{'extraFieldItemForm_see_file'|lang}</a>
<a href="" class="extraField_file_delete_link" style="display:none;">{'extraFieldItemForm_delete_file'|lang}</a>
</span>
{/if}
{if $extraField.suffix}
{$extraField.suffix}
{/if}
{if $extraField.description}
<span class="field-info aide" data-tooltip="{$extraField.description}"></span>
{/if}
{/capture}
{include file="includes/formRow.tpl" rowLabel=$extraField.name rowStar=$extraField.required}
{/foreach}
