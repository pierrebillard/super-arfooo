{capture assign="h1"}{'mainChangePassword_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="main" menu="moderationUsers" title="{'mainChangePassword_html_title'|lang}"}

{* Mot de passe du modérateur connecté : l'actuel est demandé, le résultat du dernier envoi s'affiche en tête *}
<div class="column_in_table2">
<form id="changePasswordForm" method="post" action="{'/moderation/main/saveNewPassword'|url}">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{if $passwordMessage}
{capture assign="rowField"}<b role="status">{$passwordMessage}</b>{/capture}
{include file='includes/row.tpl'}
{/if}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="currentPassword" value="" autocomplete="current-password" required />{/capture}
{include file='includes/row.tpl' rowKey="mainChangePassword_current_pass"}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="newPassword" value="" autocomplete="new-password" required />{/capture}
{include file='includes/row.tpl' rowKey="mainChangePassword_new_pass"}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="repeatedNewPassword" value="" autocomplete="new-password" required />{/capture}
{include file='includes/row.tpl' rowKey="mainChangePassword_repeat_new_pass"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
