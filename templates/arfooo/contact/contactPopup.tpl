{* Fenêtre « Écrire au webmaster » d'une fiche (javascript/contact/contactPopup.js).
   Un visiteur donne son adresse et passe le contrôle anti-robot ; l'administrateur et le modérateur
   écrivent sous l'adresse de leur compte. *}
{capture assign="visitor"}{if $session.role != "administrator" && $session.role != "moderator"}1{/if}{/capture}
{include file="includes/popupTop.tpl" popupKey="contactPopup_send_message" popupScript="contact/contactPopup.js" formId="contactPopupForm" formAction="/contact/sendMessageToUser" popupSpam=1}
<input type="hidden" name="siteId" value="{$item.siteId}" />
{if $visitor != ""}
{capture assign="rowField"}{'contactPopup_mandatory_fields'|lang}{/capture}
{include file="includes/formRow.tpl" rowStar=1}

{capture assign="rowField"}<input type="email" class="input_text_large" name="yourEmail" id="contactPopupEmail" value="" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="contactPopup_your_email" rowFor="contactPopupEmail" rowStar=1}
{else}
<input type="hidden" name="yourEmail" value="{$session.email}" />
{/if}

{capture assign="rowField"}<input type="text" class="input_text_large" name="title" id="contactPopupTitle" value="RE: {$item.siteTitle}" />{/capture}
{include file="includes/formRow.tpl" rowKey="contactPopup_object" rowFor="contactPopupTitle" rowStar=1}

{capture assign="rowField"}<textarea class="textarea_large" name="description" id="contactPopupMessage" cols="50" rows="5"></textarea>{/capture}
{include file="includes/formRow.tpl" rowKey="contactPopup_message" rowFor="contactPopupMessage" rowStar=1}

{if $visitor != ""}<div class="antiSpam"></div>{/if}

{include file="includes/popupBottom.tpl" sendKey="contactPopup_button_send" cancelKey="contactPopup_button_cancel"}
