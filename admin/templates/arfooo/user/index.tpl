{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user'|url}">{'menuLeftUsers_change_pass'|lang}</a>{/capture}
{capture assign="h1"}{'userIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userIndex_html_title'|lang}"}

{* Mot de passe de l'administrateur connecté : l'actuel est demandé, le résultat du dernier envoi s'affiche en tête *}
<div class="column_in_table2">
<form action="{'/admin/user/saveNewAdminPassword'|url}" method="post">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{if $passwordMessage}
{capture assign="rowField"}<b role="status">{$passwordMessage}</b>{/capture}
{include file='includes/row.tpl'}
{/if}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="currentPassword" value="" autocomplete="current-password" required />{/capture}
{include file='includes/row.tpl' rowKey="userIndex_current_pass"}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="newPassword" value="" autocomplete="new-password" required />{/capture}
{include file='includes/row.tpl' rowKey="userIndex_new_pass"}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="repeatedNewPassword" value="" autocomplete="new-password" required />{/capture}
{include file='includes/row.tpl' rowKey="userIndex_repeat_new_pass"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
