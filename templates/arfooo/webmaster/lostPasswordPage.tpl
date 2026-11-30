{* Page « Mot de passe oublié », quand son adresse est ouverte directement (sinon le même formulaire s'ouvre en
   fenêtre sur la page de connexion : lostPassword.tpl). Envoi en arrière-plan : javascript/webmaster/lostPasswordPage.js *}
{capture assign="headData"}{include file="includes/headForm.tpl" formScript="webmaster/lostPasswordPage.js"}{/capture}
{assign var="metaRobots" value="noindex, follow"}
{capture assign="metaDescription"}{'webmasterLostPass_desc'|lang} {'webmasterLostPass_desc2'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/login'|url}" class="link_showarbo">{'webmasterLogIn_arbo'|lang}</a> &gt; {'webmasterLostPass_lost_pass'|lang}{/capture}
{capture assign="h1"}{'webmasterLostPass_lost_pass'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'webmasterLostPass_lost_pass'|lang}"}

<form action="{'/webmaster/sendLostPassword'|url}" method="post" id="lostPasswordPageForm">
<fieldset class="column_in">
{capture assign="rowField"}{'webmasterLostPass_desc'|lang} {'webmasterLostPass_desc2'|lang}{/capture}
{include file="includes/formRow.tpl"}

{capture assign="rowField"}<input type="email" class="input_text_large" name="email" id="lostPasswordEmail" value="" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLostPass_your_email" rowFor="lostPasswordEmail" rowStar=1}

<div class="antiSpam"></div>

{capture assign="rowField"}<input type="submit" class="button" value="{'webmasterLostPass_button_send'|lang}" /> &nbsp; <a href="{'/webmaster/login'|url}">{'webmasterLogIn_arbo'|lang}</a>{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>

{include file="includes/footer.tpl"}
