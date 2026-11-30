{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/site/banned'|url}">{'siteBanned_show_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteBanned_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'siteBanned_html_title'|lang}"}

<div class="column_in">
{'siteBanned_desc1'|lang}<br />
{'siteBanned_desc2'|lang}
</div>

{* Fiches refusées définitivement *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="siteBanned_th_website_name Management"}
{foreach from=$sites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line1">
	<td><a href="{$editLink}">{$site.siteTitle}</a></td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{include file="includes/pageNavigation.tpl"}

{include file='includes/footer.tpl'}
