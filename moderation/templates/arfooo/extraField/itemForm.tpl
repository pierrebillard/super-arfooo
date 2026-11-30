{* Champs supplémentaires d'une catégorie, insérés dans le formulaire d'une fiche par jquery.itemEditor.js.
   Nom des champs : extraField[<numéro>] ; les classes extraField_<type> servent au script et à la validation. *}
{foreach from=$extraFields value=extraField}
{assign var="fieldName" value="extraField[$extraField.fieldId]"}
{assign var="type" value=$extraField.type}
{assign var="need" value=""}{if $extraField.required}{assign var="need" value="required"}{/if}
<tr>
<td>{$extraField.name}
{if $extraField.required}<span class="text_color_mandatory">*</span>{/if}
</td>
<td>
{if $type == "textarea"}
<textarea name="{$fieldName}" class="extraField_textarea {$need}"></textarea>
{elseif $type == "text"}
<input type="text" name="{$fieldName}" class="extraField_text {$need}"/>
{elseif $type == "range"}
<input type="text" name="{$fieldName}" class="extraField_range {$need}" size="5"/>
{elseif $type == "select"}
<select name="{$fieldName}" class="extraField_select {$need}">
<option value="">{'extraFieldItemForm_select_option'|lang}</option>
{foreach from=$extraField.options value=option}
<option value="{$option.value}">{$option.label}</option>
{/foreach}
</select>
{elseif $type == "radio"}
{foreach from=$extraField.options value=option}
<input type="radio" name="{$fieldName}" value="{$option.value}" class="extraField_radio {$need}"/> {$option.label}
{/foreach}
{elseif $type == "checkbox"}
{* Cases par rangées de trois *}
{foreach from=$extraField.options value=option name=loop}
{if $templatelite.foreach.loop.iteration % 3 == 1}
{if $templatelite.foreach.loop.iteration != 1}
</p>
{/if}
<p class="form">
{/if}
<label class="infos_checkbox">
<input type="checkbox" name="{$fieldName}[]" value="{$option.value}" class="extraField_checkbox {$need}"/> {$option.label}
</label>
{/foreach}
</p>
{elseif $type == "url"}
{'extraFieldItemForm_url'|lang}<br />
<input type="text" name="{$fieldName}[url]" class="extraField_url_url {$need}" />
{if $extraField.config.anchor}
<br />
{'extraFieldItemForm_anchor_text'|lang}<br />
<input type="text" name="{$fieldName}[anchor]" class="extraField_url_anchor" />
{/if}
{elseif $type == "file"}
<span class="extraField_file_manage_area">
<input type="hidden" class="extraField_file_fileSrc {$need}" name="{$fieldName}[fileSrc]" />
<input type="hidden" class="extraField_file_fieldId" name="{$fieldName}[fileId]" value="{$extraField.fieldId}" />
{'extraFieldItemForm_file'|lang} ({$extraField.config.extensions})<br />
<input type="file" class="extraField_file_file" onchange="$(this).prevAll('.extraField_file_fileSrc').val('selected');" name="{$fieldName|replace:'[':'_'|replace:']':'_'}file" />
<br />
{'extraFieldItemForm_file_title'|lang}<br />
<input type="text" name="{$fieldName}[title]" class="extraField_file_title" />
<a href="" class="extraField_file_download_link" style="display:none;">See file</a>
<a href="" class="extraField_file_delete_link" style="display:none;">Delete</a>
</span>
<br />
{/if}
{if $extraField.suffix}
{$extraField.suffix}
{/if}
{if $extraField.description}
<img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" class="aide" title="{$extraField.description}">
{/if}
</td>
</tr>
{/foreach}
