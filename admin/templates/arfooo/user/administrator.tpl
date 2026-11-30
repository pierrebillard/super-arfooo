{capture assign="headData"}{include file='includes/headFormTool.tpl'}{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/administrator'|url}">{'menuLeftUsers_admin'|lang}</a>{/capture}
{capture assign="h1"}{'userAdministrator_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userAdministrator_html_title'|lang}"}

{* Comptes administrateurs (le premier compte ne se supprime pas) *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="userAdministrator_login Management"}
{foreach from=$admins value=admin}
<tr class="line{cycle values='1,2'}">
	<td>{$admin.login}</td>
	<td><a href="{"/admin/user/editAdministrator/$admin.userId"|url}" class="link_green">{'link_edit'|lang}</a> |
		{if $admin.userId != 1}<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/user/delete/$admin.userId"|url}" class="link_red">{'link_delete'|lang}</a>{/if}</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

<div class="title_h_2">
<h2>{'userAdministrator_h2'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/user/saveNewUser'|url}" method="post">
<input type="hidden" name="role" value="administrator"/>
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="login" value="" />{/capture}
{include file='includes/row.tpl' rowKey="userAdministrator_login"}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="password" value="" />{/capture}
{include file='includes/row.tpl' rowKey="userAdministrator_pass"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
