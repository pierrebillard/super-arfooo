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

{* Messages de la page Contact gardés faute d'envoi (components/UnsentContactMessages.php) *}
{if $unsentContactCount}
<section class="dash-card dash-alert" aria-labelledby="dash-unsent-title">
<span class="dash-alert__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5.5" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m3.8 7 8.2 6 8.2-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg><b>{$unsentContactCount}</b></span>
<div class="dash-invite__body">
<h2 id="dash-unsent-title">{if $unsentContactCount == 1}{'mainIndex_unsent_one'|lang}{else}{$unsentContactCount} {'mainIndex_unsent_many'|lang}{/if}</h2>
<p>{'mainIndex_unsent_text'|lang}</p>
</div>
<a class="button dash-invite__button" href="{'/admin/main/contactMessages'|url}">{'mainIndex_unsent_button'|lang}</a>
</section>
{/if}

{* Annuaire neuf : ce qu'il reste à régler, chaque ligne cochée d'elle-même quand c'est fait (Admin_MainController::firstSteps) *}
{if $firstSteps}
<section class="dash-card dash-steps" aria-labelledby="dash-steps-title">
<div class="dash-steps__head">
<h2 id="dash-steps-title">{'mainIndex_steps_title'|lang}</h2>
<span class="dash-steps__count"><strong>{$firstStepsDone}</strong> {'mainIndex_steps_of'|lang} {$firstSteps|@count}</span>
</div>
<div class="dash-steps__bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{$firstStepsPercent}" aria-label="{'mainIndex_steps_title'|lang}"><span style="width: {$firstStepsPercent}%"></span></div>
<p class="dash-steps__intro">{'mainIndex_steps_intro'|lang}</p>
<ul class="dash-steps__list">
{foreach from=$firstSteps value=step}
{assign var="stepLabel" value="mainIndex_step_"|cat:$step.key}
{assign var="stepHint" value="mainIndex_step_hint_"|cat:$step.key}
<li class="dash-step{if $step.done} is-done{/if}">
<span class="dash-step__check" aria-hidden="true"></span>
<span class="dash-step__text"><a href="{$step.href}">{$stepLabel|t}</a><small>{$stepHint|t}</small></span>
<span class="dash-step__state">{if $step.done}<span class="sr-only">{'mainIndex_step_done'|lang}</span>{elseif $step.manual}<form action="{'/admin/main/firstSteps'|url}" method="post" class="inline-form"><input type="hidden" name="token" value="{$token}" /><input type="hidden" name="step" value="{$step.key}" /><button type="submit" class="dash-step__mark">{'mainIndex_step_mark_done'|lang}</button></form>{/if}</span>
</li>
{/foreach}
</ul>
<form action="{'/admin/main/firstSteps'|url}" method="post" class="dash-steps__hide">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="step" value="hide" />
<button type="submit" class="link-button">{'mainIndex_steps_hide'|lang}</button>
</form>
</section>
{/if}

{* Turnstile ne protège rien tant que ses deux clés manquent ou que sa case est décochée *}
{if $turnstileMissing}
<section class="dash-card dash-invite" aria-labelledby="dash-invite-title">
<span class="dash-invite__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 2.8 4.5 5.6v5.6c0 4.6 3.2 8.8 7.5 10 4.3-1.2 7.5-5.4 7.5-10V5.6z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m8.6 12.1 2.4 2.4 4.6-4.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
<div class="dash-invite__body">
<h2 id="dash-invite-title">{'mainIndex_turnstile_title'|lang}</h2>
<p>{'mainIndex_turnstile_text'|lang}</p>
</div>
<a class="button dash-invite__button" href="{'/admin/setting/antispam'|url}">{'mainIndex_turnstile_button'|lang}</a>
</section>
{/if}

{* Accueil : le projet, Super Webmaster, et le forum d'entraide pour toute question *}
<section class="dash-card dash-welcome">
<p>{'mainIndex_desc1'|lang}</p>
<p>{'mainIndex_desc2'|lang} <a href="{'includesFooter_legacy_link'|lang}" target="_blank" rel="noopener">super-webmaster.com</a>.</p>
<div class="dash-forum">
<span class="dash-forum__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h10A1.5 1.5 0 0 1 17 5.5v6a1.5 1.5 0 0 1-1.5 1.5H10l-3.5 3v-3h-1A1.5 1.5 0 0 1 4 11.5z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M19.5 9.5h.5A1.5 1.5 0 0 1 21.5 11v5a1.5 1.5 0 0 1-1.5 1.5h-.5V20l-3-2.5h-4A1.5 1.5 0 0 1 11 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
<p class="dash-forum__text"><strong>{'mainIndex_forum_title'|lang}</strong><br />{'mainIndex_forum_text'|lang}</p>
<a class="button dash-forum__button" href="{'adminForum_url'|lang}" target="_blank" rel="noopener">{'mainIndex_forum_button'|lang}</a>
</div>
</section>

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
