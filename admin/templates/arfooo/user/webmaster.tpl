{capture assign="headData"}{include file='includes/headFormTool.tpl'}{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/webmaster'|url}">{'menuLeftUsers_webmasters'|lang}</a>{/capture}
{capture assign="h1"}{$webmastersCount} {'userWebmaster_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userWebmaster_html_title'|lang}"}

{* Recherche d'un webmaster par son adresse *}
<div class="column_in">
{'userWebmaster_desc1'|lang}<br />
{'userWebmaster_desc2'|lang}<br />
<form action="{'/admin/user/webmaster'|url}" method="post">
{'userWebmaster_desc3'|lang}<br /><br />
<input type="text" class="input_text_medium" name="searchedEmail" value="{if !empty($searchedEmail)}{$searchedEmail}{/if}" /> <input type="submit" class="button" value="{'siteSearch_button_search'|lang}" />
</form>
</div>

{* Webmasters, ceux qui ont le plus de fiches d'abord *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="userWebmaster_th_email userWebmaster_th_web Management"}
{foreach from=$webmasters value=webmaster}
<tr class="line{cycle values='1,2'}">
	<td>{$webmaster.email}</td>
	<td>{$webmaster.sitesCount}</td>
	<td><a href="{"/admin/user/editWebmaster/$webmaster.userId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/user/deleteWebmaster/$webmaster.userId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
{include file="includes/pageNavigation.tpl"}
</div>

{include file='includes/footer.tpl'}
