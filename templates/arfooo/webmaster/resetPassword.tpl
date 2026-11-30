{* Page ouverte par le lien « mot de passe oublié » reçu par e-mail : choix du nouveau mot de passe.
   $resetState : form (lien valable), expired (lien périmé ou déjà utilisé), done (mot de passe enregistré). *}
{assign var="metaRobots" value="noindex, nofollow"}
{capture assign="metaDescription"}{'webmasterReset_h1'|lang}{/capture}
{capture assign="crumbs"}&gt; {'webmasterReset_h1'|lang}{/capture}
{capture assign="h1"}{'webmasterReset_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'webmasterReset_h1'|lang}"}

{if $resetState == 'done'}
<div class="column_in">
<p role="status"><b>{'webmasterReset_done'|lang}</b></p>
<p><a href="{$resetLoginUrl}" class="button">{'webmasterReset_login'|lang}</a></p>
</div>
{elseif $resetState == 'expired'}
<div class="column_in">
<p role="status"><b>{'webmasterReset_expired'|lang}</b></p>
<p><a href="{'/webmaster/login'|url}">{'webmasterReset_again'|lang}</a></p>
</div>
{else}
<form id="resetPasswordForm" method="post" action="{'/webmaster/saveResetPassword'|url}">
<input type="hidden" name="token" value="{$resetToken}" />
<fieldset class="column_in">
{capture assign="rowField"}{'webmasterReset_intro'|lang}{if $resetMessage}<br/><b role="status">{$resetMessage}</b>{/if}{/capture}
{include file="includes/formRow.tpl" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="newPassword" id="newPassword" value="" autocomplete="new-password" minlength="{$resetMinLength}" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_new_pass" rowFor="newPassword" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="repeatedNewPassword" id="repeatedNewPassword" value="" autocomplete="new-password" minlength="{$resetMinLength}" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_repeat_pass" rowFor="repeatedNewPassword" rowStar=1}

{capture assign="rowField"}<input type="submit" class="button" value="{'webmasterReset_button'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>
{/if}

{include file="includes/footer.tpl"}
