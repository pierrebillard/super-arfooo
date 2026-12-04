{capture assign="headData"}{include file='includes/headFormTool.tpl'}{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/webmaster'|url}">{'menuLeftUsers_webmasters'|lang}</a> &gt; {$webmaster.email}{/capture}
{capture assign="h1"}{'userEditWebmaster_h1'|lang}{'punct_colon'|lang}{$webmaster.email}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userEditWebmaster_html_title'|lang}"}

{* Fiches de ce webmaster *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="userEditWebmaster_th_url userEditWebmaster_th_status userEditWebmaster_th_backlink Management"}
{foreach from=$userSites value=site}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$site.url}" title="{$site.siteTitle}">{$site.url}</a></td>
	<td>{if $site.status == "validated"}<span class="text_green">{'userEditWebmaster_approved'|lang}</span>{elseif $site.status == "waiting"}<span class="text_red">{'userEditWebmaster_pending'|lang}</span>{elseif $site.status == "banned"}<span class="text_red">{'userEditWebmaster_banned'|lang}</span>{/if}</td>
	<td>{if $site.returnBond != ""}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
	<td><a href="{"/admin/site/edit/$site.siteId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/site/delete/$site.siteId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{* Adresse du webmaster (reportée sur ses fiches) *}
<div class="title_h_2">
<h2>{'userEditWebmaster_h1'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{"/admin/user/updateWebmaster/$webmaster.userId"|url}" method="post">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="email" value="{$webmaster.email}" />{/capture}
{include file='includes/row.tpl' rowKey="userEditWebmaster_email"}
{capture assign="rowField"}<input type="submit" name="save" class="button" value="{'button_save'|lang}" /> <input type="button" name="delete" class="button" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/user/delete/$webmaster.userId"|url}');" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
