{capture assign="headData"}
{include file='includes/headTask.tpl'}
<script type="text/javascript" src="{'/admin/javascript/site/errorCodeOnLoad.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/site/errorCode'|url}">{'menuLeftIndex_error'|lang}</a>{/capture}
{capture assign="h1"}{'siteErrorCode_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'siteErrorCode_html_title'|lang}"}

{* Contrôle de la réponse de tous les sites, en tâche de fond (jquery.backgroundTask.js) *}
<div class="column_in">
{include file='includes/taskProgress.tpl' taskCountKey="siteErrorCode_checked_sites" taskBarWidth="100%"}
<form id="backgroundTaskControlForm">
{'siteErrorCode_desc1'|lang}<br />{'siteErrorCode_desc2'|lang}<br /><br />
{include file='includes/taskButtons.tpl'}
</form>
</div>

{* Fiches dont le site ne répond pas par un code 200 *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="siteErrorCode_th_website_name siteErrorCode_th_http Management"}
{foreach from=$sites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$editLink}" title="{$site.siteTitle}">{$site.siteTitle}</a></td>
	<td><span class="text_red">{$site.httpCode}</span></td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
