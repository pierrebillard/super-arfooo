{capture assign="headData"}{include file='includes/headFormTool.tpl'}{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/moderator'|url}">{'menuLeftUsers_moderators'|lang}</a> &gt; {$moderator.email}{/capture}
{capture assign="h1"}{'userEditModerator_h1'|lang}{'punct_colon'|lang}{$moderator.email}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userEditModerator_html_title'|lang}"}

{* Adresse d'un modérateur *}
<div class="column_in_table2">
<form action="{"/admin/user/updateModerator/$moderator.userId"|url}" method="post">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="email" value="{$moderator.email}" />{/capture}
{include file='includes/row.tpl' rowKey="userEditModerator_email"}
{capture assign="rowField"}<input type="submit" name="save" class="button" value="{'button_save'|lang}" /> <input type="submit" name="delete" class="button" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/user/delete/$moderator.userId"|url}');" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
