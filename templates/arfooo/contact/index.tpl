{* Page « Contact » : message à l'administrateur de l'annuaire, envoyé en arrière-plan
   (javascript/contact/indexOnLoad.js) *}
{capture assign="headData"}{include file="includes/headForm.tpl" formScript="contact/indexOnLoad.js"}{/capture}
{capture assign="metaDescription"}{'contactIndex_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/contact'|url}" class="link_showarbo">{'contactIndex_contact'|lang}</a>{/capture}
{capture assign="h1"}{'contactIndex_form'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'contactIndex_html_title'|lang}"}

{* Encadré rédigé dans Réglages > Page Contact (rien tant qu'il est vide) *}
{if !empty($contactPageHtml)}
<div class="column_in page-text page-text-box">
{$contactPageHtml|htmlspecialchars_decode}
</div>
{/if}

<form action="{'/contact/sendMessageToAdmin'|url}" method="post" id="contactForm">
<fieldset class="column_in">
{capture assign="rowField"}{'webmasterSubmitWebsite_mandatory_fields'|lang}{/capture}
{include file="includes/formRow.tpl" rowStar=1}

{capture assign="rowField"}<input type="email" name="yourEmail" id="contactEmail" class="input_text_large" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="contactIndex_email" rowFor="contactEmail" rowStar=1}

{capture assign="rowField"}<input type="text" name="title" id="contactTitle" class="input_text_large" />{/capture}
{include file="includes/formRow.tpl" rowKey="contactIndex_subject" rowFor="contactTitle" rowStar=1}

{capture assign="rowField"}<textarea class="textarea_large" name="description" id="contactMessage" cols="50" rows="5"></textarea>{/capture}
{include file="includes/formRow.tpl" rowKey="contactIndex_message" rowFor="contactMessage" rowStar=1}

<div class="antiSpam"></div>

{capture assign="rowField"}<input type="submit" class="button" value="{'contactIndex_button_send'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>

{include file="includes/footer.tpl"}
