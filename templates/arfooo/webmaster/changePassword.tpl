{* Espace webmaster : changer son mot de passe. Le formulaire est envoyé par le navigateur, sans script ;
   $passwordMessage porte la réponse du serveur (mot de passe changé, ou raison du refus). *}
{capture assign="metaDescription"}{'webmasterChangePassword_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/changePassword'|url}" class="link_showarbo">{'webmasterChangePassword_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'webmasterChangePassword_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'webmasterChangePassword_html_title'|lang}"}

<form id="changePasswordForm" method="post" action="{'/webmaster/saveNewPassword'|url}">
<fieldset class="column_in">
{capture assign="rowField"}{'webmasterSubmitWebsite_mandatory_fields'|lang}{if $passwordMessage}<br/><b role="status">{$passwordMessage}</b>{/if}{/capture}
{include file="includes/formRow.tpl" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="currentPassword" id="currentPassword" value="" autocomplete="current-password" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_current_pass" rowFor="currentPassword" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="newPassword" id="newPassword" value="" autocomplete="new-password" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_new_pass" rowFor="newPassword" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="repeatedNewPassword" id="repeatedNewPassword" value="" autocomplete="new-password" required />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterChangePassword_repeat_pass" rowFor="repeatedNewPassword" rowStar=1}

{capture assign="rowField"}<input type="submit" class="button" value="{'webmasterChangePassword_button'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>

{include file="includes/footer.tpl"}
