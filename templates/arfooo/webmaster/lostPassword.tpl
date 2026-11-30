{* Fenêtre « Mot de passe oublié » de la page de connexion (javascript/webmaster/lostPasswordPopup.js) *}
{include file="includes/popupTop.tpl" popupKey="webmasterLostPass_lost_pass" popupScript="webmaster/lostPasswordPopup.js" formId="lostPasswordPopupForm" formAction="/webmaster/sendLostPassword" popupSpam=1}
{capture assign="rowIntro"}{'webmasterLostPass_desc'|lang}
{'webmasterLostPass_desc2'|lang}{/capture}
{capture assign="rowField"}{'webmasterLostPass_mandatory'|lang}{/capture}
{include file="includes/formRow.tpl" rowStar=1}

{capture assign="rowField"}<input type="email" class="input_text_large" name="email" id="lostPasswordEmail" value="" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLostPass_your_email" rowFor="lostPasswordEmail" rowStar=1}

<div class="antiSpam"></div>

{include file="includes/popupBottom.tpl" sendKey="webmasterLostPass_button_send" cancelKey="webmasterLostPass_button_cancel"}
