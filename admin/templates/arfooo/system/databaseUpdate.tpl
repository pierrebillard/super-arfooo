{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; {'dbUpdate_title'|lang}{/capture}
{capture assign="h1"}{'dbUpdate_title'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'dbUpdate_title'|lang}"}

{* Résultat de la mise à jour qui vient d'être lancée, et sauvegarde faite avant *}
{if $result}
	{if $result.error}
	<div class="column_in_bad_version"><strong>{'dbUpdate_error'|lang}</strong> {$result.error}</div>
	{else}
	<div class="column_in_good_version"><strong>{'dbUpdate_done'|lang}</strong> ({$appliedNowCount})</div>
	{/if}
	{if $result.backup}<p>{'dbUpdate_backup'|lang}{'punct_colon'|lang}save/{$result.backup}</p>{/if}
{/if}

<div class="column_in">
<p>{'dbUpdate_intro'|lang}</p>
<p>{'dbUpdate_applied'|lang}{'punct_colon'|lang}<strong>{$appliedCount}</strong></p>
</div>

{* Mises à jour de la base en attente, appliquées d'un seul bouton *}
{if $pending}
<div class="column_in">
<p><strong>{'dbUpdate_pending'|lang} ({$pendingCount})</strong></p>
<ul>{foreach from=$pending value=name}<li>{$name}</li>{/foreach}</ul>
<form action="{'/admin/system/databaseUpdate'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
{if $result && $result.backupFailed}
<p><label class="inline-check"><input type="checkbox" name="withoutBackup" value="1" /> {'dbUpdate_without_backup'|lang}</label></p>
{/if}
<input type="submit" class="button" value="{'dbUpdate_button'|lang}" />
</form>
<p><small>{'dbUpdate_backup_help'|lang}</small></p>
</div>
{else}
<div class="column_in_good_version">{'dbUpdate_uptodate'|lang}</div>
{/if}

{include file='includes/footer.tpl'}
