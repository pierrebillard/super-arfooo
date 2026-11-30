{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/referrer'|url}">{'menuLeftIndex_manage_referrers'|lang}</a>{/capture}
{capture assign="h1"}{'referrerIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'referrerIndex_html_title'|lang}"}

<div class="column_in">
{'referrerIndex_desc1'|lang}
</div>

{* Fiches qui envoient des visiteurs à l'annuaire, avec remise à zéro du compteur de chacune *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="referrerIndex_th_name referrerIndex_th_visitors Management"}
{foreach from=$sites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$editLink}">{$site.siteTitle}</a></td>
	<td>{$site.referrerTimes}</td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a> | <a href="{"/admin/referrer/reset/$site.siteId"|url}" class="link_red">{'referrerIndex_reset'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}

{include file="includes/pageNavigation.tpl"}

</div>

{include file='includes/footer.tpl'}
