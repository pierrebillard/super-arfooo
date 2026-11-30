{* Fenêtre de modification d'une photo du formulaire de fiche : son texte de remplacement
   (javascript/photo/edit.js). tempId désigne le formulaire en cours quand la fiche n'est pas encore enregistrée. *}
{include file="includes/popupTop.tpl" popupKey="photoEdit_title" popupScript="photo/edit.js" formId="photoPopupForm" formAction="/photo/saveEdit"}
<input type="hidden" name="photoId" value="{$photo.photoId}" />
<input type="hidden" name="tempId" value="{$tempId}" />

{capture assign="rowField"}<input type="text" class="input_text_large" name="altText" id="photoAltText" value="{$photo.altText}" />{/capture}
{include file="includes/formRow.tpl" rowKey="photoEdit_name_alt" rowFor="photoAltText"}

{include file="includes/popupBottom.tpl" sendKey="photoEdit_save_button" cancelKey="photoEdit_cancel_button"}
