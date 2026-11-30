{capture assign="headData"}{include file='includes/headFormTool.tpl'}{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/moderator'|url}">{'menuLeftUsers_moderators'|lang}</a>{/capture}
{capture assign="h1"}{'userModerator_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userModerator_html_title'|lang}"}

{* Modérateurs, avec leurs fiches validées | refusées | bannies *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="userModerator_th_login userModerator_th_websites Management"}
{foreach from=$moderators value=moderator}
<tr class="line{cycle values='1,2'}">
	<td>{$moderator.email}</td>
	<td>{$moderator.validatedCount} | {$moderator.refusedCount} | {$moderator.bannedCount}</td>
	<td><a href="{"/admin/user/editModerator/$moderator.userId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/user/delete/$moderator.userId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

<div class="title_h_2">
<h2>{'userModerator_h2'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/user/saveNewUser'|url}" method="post">
<input type="hidden" name="role" value="moderator"/>
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="login" value="" />{/capture}
{include file='includes/row.tpl' rowKey="userModerator_email"}
{capture assign="rowField"}<input type="password" class="input_text_medium" name="password" value="" />{/capture}
{include file='includes/row.tpl' rowKey="userModerator_password"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
