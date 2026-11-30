{include file='includes/header.tpl' page="index" title="{'revisions_html_title'|lang}" metaDescription="{'revisions_html_title'|lang}"}

<div id="left">

{include file='menu/menuleft/menuleftIndex.tpl'}

</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/site/revisions'|url}">{'menuLeftIndex_revisions'|lang}</a>
</div>

<div class="title_h_1">
<h1>{$revisions|@count} {'revisions_h1'|lang}</h1>
</div>

<div class="column_in">
{'revisions_help'|lang}
</div>

{foreach from=$revisions value=revision}
<div class="column_in revision-item">
<h2 class="revision-title">
<a href="{$revision.detailsUrl}" target="_blank">{$revision.siteTitle}</a>
<span class="revision-date">{'revisions_sent_on'|lang} {$revision.pendingSince}</span>
</h2>

{if $revision.qualityNotes}
<div class="quality-alert">
<strong>{'quality_alert_title'|lang}</strong>
<ul>{foreach from=$revision.qualityNotes value=note}<li>{$note}</li>{/foreach}</ul>
</div>
{/if}

<table class="table1 revision-diff" cellspacing="1">
<thead>
<tr><th>{'revisions_field'|lang}</th><th>{'revisions_before'|lang}</th><th>{'revisions_after'|lang}</th></tr>
</thead>
<tbody>
{foreach from=$revision.rows value=row}
<tr>
<td><strong>{$row.label}</strong></td>
<td class="revision-before">{$row.before}</td>
<td class="revision-after">{if isset($row.afterImage)}<img src="{$row.afterImage}" alt="" class="revision-logo" /><br/>{/if}{$row.after}</td>
</tr>
{/foreach}
</tbody>
</table>

<form action="{'/admin/site/reviewRevision'|url}" method="post" class="revision-actions">
<input type="hidden" name="siteId" value="{$revision.siteId}" />
<button type="submit" name="decision" value="approve" class="button">{'revisions_approve'|lang}</button>
<button type="submit" name="decision" value="reject" class="button revision-reject">{'revisions_reject'|lang}</button>
</form>
</div>
{foreachelse}
<div class="column_in">{'revisions_none'|lang}</div>
{/foreach}

{include file='includes/footer.tpl'}
