{* Fenêtre « Signaler un problème » d'une fiche (javascript/contact/problemPopup.js) : le type du problème
   est obligatoire, le message facultatif. *}
{include file="includes/popupTop.tpl" popupKey="problemPopup_title" popupScript="contact/problemPopup.js" formId="problemPopupForm" formAction="/contact/saveItemProblem" popupSpam=1}
<input type="hidden" name="siteId" value="{$item.siteId}" />
<p class="popup-required-note"><span class="text_color_mandatory">*</span> {'problemPopup_mandatory_fields'|lang}</p>

{capture assign="rowField"}
<select name="type" id="problemPopupType">
<option value="">{'problemPopup_select_choice'|lang}</option>
<option value="spam">{'problemPopup_spam'|lang}</option>
<option value="badCategory">{'problemPopup_bad_category'|lang}</option>
<option value="other">{'problemPopup_others'|lang}</option>
</select>
{/capture}
{include file="includes/formRow.tpl" rowKey="problemPopup_problem_type" rowFor="problemPopupType" rowStar=1}

{capture assign="rowField"}<textarea class="textarea_large" name="description" id="problemPopupMessage" cols="50" rows="5"></textarea>{/capture}
{include file="includes/formRow.tpl" rowKey="problemPopup_message" rowFor="problemPopupMessage"}

{capture assign="rowField"}{'problemPopup_description_why'|lang}{/capture}
{include file="includes/formRow.tpl" rowBlank=1}

<div class="antiSpam"></div>

{include file="includes/popupBottom.tpl" sendKey="problemPopup_button_send" cancelKey="problemPopup_button_cancel"}
