{* Espace webmaster : changer son mot de passe. Le formulaire est envoyé par le navigateur, sans script ;
   $passwordMessage porte la réponse du serveur (mot de passe changé, ou raison du refus). *}
{capture assign="metaDescription"}{'webmasterChangePassword_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/changePassword'|url}" class="link_showarbo">{'webmasterChangePassword_arbo'|lang}</a>{/capture}
{capture assign="h1"}{if $passwordChosen}{'webmasterChangePassword_h1'|lang}{else}{'webmasterChoosePassword_h1'|lang}{/if}{/capture}
{include file="includes/pageTop.tpl" title="{'webmasterChangePassword_html_title'|lang}"}

<form id="changePasswordForm" method="post" action="{'/webmaster/saveNewPassword'|url}">
<fieldset class="column_in">
{if !$passwordChosen}
{capture assign="rowField"}<p>{'webmasterChoosePassword_intro'|lang}</p>{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
{/if}

{capture assign="rowField"}{'webmasterSubmitWebsite_mandatory_fields'|lang}{if $passwordMessage}<br/><b role="status">{$passwordMessage}</b>{/if}{/capture}
{include file="includes/formRow.tpl" rowStar=1}

{* Compte créé avec Google ou Facebook : son mot de passe actuel, aléatoire, n'a jamais été montré *}
{if $passwordChosen}
{capture assign="rowField"}<input type="password" class="input_text_large" name="currentPassword" id="currentPassword" value="" autocomplete="current-password" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_current_pass" rowFor="currentPassword" rowStar=1}
{/if}

{capture assign="rowField"}<input type="password" class="input_text_large" name="newPassword" id="newPassword" value="" autocomplete="new-password" minlength="{$passwordMinLength}" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_new_pass" rowFor="newPassword" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="repeatedNewPassword" id="repeatedNewPassword" value="" autocomplete="new-password" minlength="{$passwordMinLength}" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_repeat_pass" rowFor="repeatedNewPassword" rowStar=1}

{capture assign="rowField"}<input type="submit" class="button" value="{'webmasterChangePassword_button'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>

{include file="includes/footer.tpl"}
