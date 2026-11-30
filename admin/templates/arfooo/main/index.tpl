{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
{/capture}
{capture assign="h1"}{'mainIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'mainIndex_html_title'|lang}"}

{* Annonces : mises à jour de la base en attente, nouvelle version publiée *}
{if $pendingMigrationsCount}{include file='system/migrationBanner.tpl'}{/if}
{if $latestUpdate && $latestUpdate.isNewer}{include file='system/updateBanner.tpl'}{/if}

<div class="column_in">
{'mainIndex_desc1'|lang}<br /><br />
{'mainIndex_desc2'|lang} <a href="{'mainIndex_contactLink'|lang}" target="_blank" class="link_black_grey">{'mainIndex_desc3'|lang}</a><br /><br />
{'mainIndex_desc4'|lang}
</div>

{* Chiffres de l'annuaire, deux par ligne *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="mainIndex_th_stats mainIndex_th_value mainIndex_th_stats mainIndex_th_value" listCols="col1 col2 col1 col2"}
{capture assign="rowField"}<strong>{$validatedSitesCount}</strong></td>
	<td>{'mainIndex_pending'|lang}</td>
	<td><strong>{$waitingSitesCount}</strong>{/capture}
{include file='includes/row.tpl' rowKey="mainIndex_referenced"}
{capture assign="rowField"}<strong>{$refusedSitesCount}</strong></td>
	<td>{'mainIndex_banned'|lang}</td>
	<td><strong>{$bannedSitesCount}</strong>{/capture}
{include file='includes/row.tpl' rowKey="mainIndex_rejected"}
{capture assign="rowField"}<strong>{$categoriesCount}</strong></td>
	<td>{'mainIndex_webmasters'|lang}</td>
	<td><strong>{$webmastersCount}</strong>{/capture}
{include file='includes/row.tpl' rowKey="mainIndex_categories"}
{capture assign="rowField"}<strong>{$setting.directoryOpeningDate}</strong></td>
	<td>{'mainIndex_version'|lang}</td>
	<td><strong>{$directoryVersion}</strong>{/capture}
{include file='includes/row.tpl' rowKey="mainIndex_open"}
<tr>
	<td>{'mainIndex_db'|lang}</td>
	<td><strong>{$databaseSize}</strong></td>
	{if $setting.keywordsEnabled}
	<td>{'mainIndex_keywords'|lang}</td>
	<td><strong>{$keywordsCount}</strong></td>
	{else}
	<td></td>
	<td></td>
	{/if}
</tr>
{include file='includes/listBottom.tpl'}
</div>

{* Outils de maintenance : chaque bouton lance une opération de clearAction *}
<div class="column_in_table">
<form action="{'/admin/main/clear'|url}" method="post">
{include file='includes/listTop.tpl' listHeads="mainIndex_reset_part mainIndex_run"}
{include file='main/toolRow.tpl' toolName="topHits" toolKey="mainIndex_reset_hits"}
{include file='main/toolRow.tpl' toolName="topReferrers" toolKey="mainIndex_reset_referrers"}
{include file='main/toolRow.tpl' toolName="fileCache" toolKey="mainIndex_clear_cache"}
{include file='main/toolRow.tpl' toolName="recalcQuality" toolKey="mainIndex_recalc_quality"}
{include file='main/toolRow.tpl' toolName="createUrlNames" toolKey="mainIndex_url"}
{include file='main/toolRow.tpl' toolName="categoryOrder" toolKey="mainIndex_reset_category_order"}
{include file='includes/listBottom.tpl'}
</form>
</div>

{include file='includes/footer.tpl'}
