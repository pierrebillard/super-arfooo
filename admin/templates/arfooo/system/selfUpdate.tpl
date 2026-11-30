{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; {'selfUpdate_title'|lang}{/capture}
{capture assign="h1"}{'selfUpdate_title'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'selfUpdate_title'|lang}"}

{if $ok}
<div class="column_in_good_version">{'selfUpdate_done'|lang} <strong>{$newVersion}</strong>.</div>
{else}
<div class="column_in_bad_version">{'selfUpdate_failed'|lang}</div>
{/if}

{* Journal de la mise à jour en un clic : une ligne par étape, réussie ou non *}
<div class="column_in">
<ol class="self-update-log">
{foreach from=$log item=row}
<li class="{if $row.ok}is-ok{else}is-ko{/if}"><span class="self-update-mark" aria-hidden="true">{if $row.ok}✓{else}✗{/if}</span> {$row.label}{if $row.detail} <small>({$row.detail})</small>{/if}</li>
{/foreach}
</ol>
<p><a href="{'/admin/system'|url}" class="link_green">{'selfUpdate_back'|lang}</a></p>
</div>

{include file='includes/footer.tpl'}
