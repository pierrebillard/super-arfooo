{capture assign="h1"}{'siteProblem_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'siteProblem_html_title'|lang}"}

<div class="column_in">
{'siteProblem_desc1'|lang}
</div>

{* Fiches marquées « problème » *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="siteProblem_th_website_name Management"}
{foreach from=$sites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line1">
	<td><a href="{$editLink}">{$site.siteTitle}</a></td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
