{capture assign="headData"}{include file='includes/headFormTool.tpl'}{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/administrator'|url}">{'menuLeftUsers_admin'|lang}</a> &gt; {$administrator.email}{/capture}
{capture assign="h1"}{'userEditAdmin_h1'|lang}{'punct_colon'|lang}{$administrator.email}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userEditAdmin_html_title'|lang}"}

{* Identifiant et nouveau mot de passe d'un administrateur (mot de passe vide : inchangé) *}
<div class="column_in_table2">
<form action="{"/admin/user/save"|url}" method="post">
<input type="hidden" name="userId" value="{$administrator.userId}"/>
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="login" value="{$administrator.login}" />{/capture}
{include file='includes/row.tpl' rowKey="userAdministrator_login"}
{capture assign="rowField"}<input type="text" class="input_text_medium" name="password" value="" />{/capture}
{include file='includes/row.tpl' rowKey="userAdministrator_pass"}
{capture assign="rowField"}<input type="submit" name="save" class="button" value="{'button_save'|lang}" /> {if $administrator.userId != 1}<input type="submit" name="delete" class="button" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/user/delete/$administrator.userId"|url}');" />{/if}{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
