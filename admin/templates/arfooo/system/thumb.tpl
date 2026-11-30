{capture assign="headData"}
{include file='includes/headTask.tpl'}
<script type="text/javascript" src="{'/admin/javascript/system/thumbOnLoad.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system/thumb'|url}">{'menuLeftSystem_update_thumbs'|lang}</a>{/capture}
{capture assign="h1"}{'systemThumb_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemThumb_html_title'|lang}"}

{* Mise à jour des vignettes de tous les sites, en tâche de fond *}
<div class="column_in">
{include file='includes/taskProgress.tpl' taskCountKey="siteErrorCode_checked_sites" taskBarWidth="100%"}
{'systemThumb_desc1'|lang}<br /><br />
<form id="backgroundTaskControlForm">
{include file='includes/taskButtons.tpl'}
</form>
</div>

{include file='includes/footer.tpl'}
