{* Formulaire d'un partenaire (ajout et modification) : $form, $token, $formAction, $formButton.
   Texte, adresse et présentation facultatifs : il faut seulement un texte ou une bannière (Admin_PartnerController::readForm) *}
<form action="{$formAction}" method="post" enctype="multipart/form-data">
<p class="partner-form-note">{'partner_form_note'|lang}</p>
<input type="hidden" name="token" value="{$token}" />
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_large" name="name" value="{$form.name}" maxlength="100" /><br /><small>{'partner_name_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="partner_name"}
{capture assign="rowField"}<input type="text" inputmode="url" class="input_text_large" name="url" value="{$form.url}" maxlength="255" placeholder="https://" /><br /><small>{'partner_url_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="partner_url"}
{capture assign="rowField"}<textarea class="textarea_large" name="description" rows="3" cols="50" maxlength="300">{$form.description}</textarea><br /><small>{'partner_description_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="partner_description"}
{capture assign="rowField"}<input type="text" inputmode="url" class="input_text_large" name="imageSrc" value="{$form.imageSrc}" maxlength="255" placeholder="https://" /><br /><label class="image-upload">{'image_upload_label'|lang} <input type="file" name="imageFile" accept="image/png,image/jpeg,image/gif,image/webp" /></label>{if $form.imageSrc}<br /><img class="image-upload-preview" src="{$form.imageSrc}" alt="" />{/if}<br /><small>{'partner_image_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="partner_image"}
{capture assign="rowField"}<label class="inline-check"><input type="checkbox" name="nofollow" value="1"{if $form.nofollow} checked="checked"{/if} /> {'partner_nofollow_label'|lang}</label><br /><small>{'partner_nofollow_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="partner_nofollow"}
{capture assign="rowField"}<label class="inline-check"><input type="checkbox" name="active" value="1"{if $form.active} checked="checked"{/if} /> {'partner_active_label'|lang}</label>{/capture}
{include file='includes/row.tpl' rowKey="partner_active"}
{capture assign="rowField"}<input type="number" class="input_text_small" name="position" value="{$form.position}" min="0" max="65535" step="1" /> <small>{'partner_position_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="partner_position"}
{capture assign="rowField"}<input type="submit" class="button" value="{$formButton}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
