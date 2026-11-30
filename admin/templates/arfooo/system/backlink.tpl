{capture assign="headData"}
{include file='includes/headTask.tpl'}
<script type="text/javascript" src="{'/admin/javascript/system/backlinkOnLoad.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system/backlink'|url}">{'menuLeftSystem_backlink'|lang}</a>{/capture}
{capture assign="h1"}{'systemBacklink_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemBacklink_html_title'|lang}"}

{* Contrôle des liens retour de toutes les fiches, en tâche de fond *}
<div class="column_in">
{include file='includes/taskProgress.tpl' taskCountKey="systemBacklink_backlinks_checked" taskBarWidth="100%"}
{'systemBacklink_desc1'|lang}<br />
{'systemBacklink_desc2'|lang}<br /><br />
<form id="backgroundTaskControlForm">
{include file='includes/taskButtons.tpl'}
</form>
</div>

{* Fiches dont le lien retour n'a pas été trouvé *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="siteErrorCode_th_website_name Management"}
{foreach from=$sites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$editLink}" title="{$site.siteTitle}">{$site.siteTitle}</a></td>
	<td><a href="{$editLink}" title="{$site.siteTitle}" class="link_green">{'button_edit'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
