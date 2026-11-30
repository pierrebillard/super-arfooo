{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system'|url}">{'menuLeftSystem_check_updates'|lang}</a>{/capture}
{capture assign="h1"}{'systemIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemIndex_html_title'|lang}"}

{* Clé de licence : absente, ou refusée par Super Webmaster à son dernier passage *}
{if !$licenceLinked}
<div class="column_in_bad_version">{'licence_missing'|lang} <a href="{'/admin/system/account'|url}">{'licence_open'|lang}</a></div>
{/if}
{if $licenceLinked && $licenceState == 401}
<div class="column_in_bad_version">{'licence_refused'|lang} <a href="{'/admin/system/account'|url}">{'licence_open'|lang}</a></div>
{/if}
{if $licenceLinked && $licenceState == 409}
<div class="column_in_bad_version">{'licence_used'|lang} <a href="{'/admin/system/account'|url}">{'licence_open'|lang}</a></div>
{/if}

{* Nouvelle version : annonce, puis mise à jour en un clic ou raisons qui l'empêchent *}
{if $newVersionAvailable}
{include file='system/updateBanner.tpl' onSystemPage=1}
<div class="column_in self-update" id="maj">
<h2>{'selfUpdate_title'|lang}</h2>
{if $canSelfUpdate}
<p>{'selfUpdate_help'|lang}</p>
<form action="{'/admin/system/selfUpdate'|url}" method="post" onsubmit="if(!confirm(this.getAttribute('data-confirm')))return false;this.querySelector('[type=submit]').disabled=true;document.getElementById('self-update-progress').hidden=false;" data-confirm="{'selfUpdate_confirm'|lang}">
<input type="hidden" name="token" value="{$token}" />
<input type="submit" class="button" value="{'selfUpdate_button'|lang} ({$latestUpdate.version})" />
</form>
{* Pendant la mise à jour (une à deux minutes), la page attend la réponse : barre en mouvement pour qu'on ne croie pas à une panne *}
<div id="self-update-progress" class="self-update-progress" role="status" hidden>
<p>{'selfUpdate_progress'|lang}</p>
<div class="self-update-bar"><span></span></div>
</div>
{else}
<p>{'selfUpdate_unavailable'|lang}</p>
<ul>
{foreach from=$updateObstacles item=obstacle}
{assign var="obstacleKey" value="selfUpdate_obstacle_"|cat:$obstacle}
<li>{$obstacleKey|t}</li>
{/foreach}
</ul>
<p><small>{'selfUpdate_manual'|lang}</small></p>
{/if}
</div>
{else}
<div class="column_in_good_version">
{'systemIndex_desc1'|lang}
</div>
{/if}

<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<strong>{$currentVersion}</strong>{/capture}
{include file='includes/row.tpl' rowKey="systemIndex_current"}
{capture assign="rowField"}<strong>{$lastVersion}</strong>{/capture}
{include file='includes/row.tpl' rowKey="systemIndex_last"}
</tbody>
</table>
</div>

{* Relecture immédiate du fichier de version (sinon une fois par jour au plus) *}
{if $updateCheckEnabled}
<div class="column_in check-now">
<form action="{'/admin/system/checkNow'|url}" method="post" class="inline-form" onsubmit="this.querySelector('button').disabled=true;">
<input type="hidden" name="token" value="{$token}" />
<button type="submit" class="button check-now__button">{'systemIndex_check_now'|lang}</button>
</form>
{if $checkedNow == 'ok'}<span class="check-now__result is-ok" role="status">{'systemIndex_checked_ok'|lang}</span>
{elseif $checkedNow == 'ko'}<span class="check-now__result is-ko" role="status">{'systemIndex_checked_ko'|lang}</span>
{else}<small class="check-now__help">{'systemIndex_check_now_help'|lang}</small>{/if}
</div>
{/if}

{if $pendingMigrationsCount}{include file='system/migrationBanner.tpl'}{/if}

{* Recherche automatique des nouvelles versions *}
<div class="column_in">
<form action="{'/admin/system/saveUpdateCheck'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
<label><input type="checkbox" name="updateCheckEnabled" value="1"{if $updateCheckEnabled} checked="checked"{/if} /> {'update_check_label'|lang}</label>
<input type="submit" class="button" value="{'button_save'|lang}" />
<br /><small>{'update_check_help'|lang}</small>
</form>
</div>

{include file='includes/footer.tpl'}
