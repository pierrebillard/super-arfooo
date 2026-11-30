{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|url}"></script>
<script type="text/javascript" src="{'/moderation/javascript/site/jquery.waitingSitesUpdater.js'|resurl}"></script>
<script type="text/javascript" src="{'/moderation/javascript/site/waitingOnLoad.js'|resurl}"></script>
<script type="text/javascript">
var emailMessages = {$emailMessagesJSON|htmlspecialchars_decode};
{if !empty($skipAutoRefresh)}
setting.skipAutoRefresh = true;
{/if}
</script>
{/capture}
{include file='includes/pageTop.tpl' page="site" menu="moderationIndex" title="{'siteWaiting_html_title'|lang}" noTitle=1}

<div class="title_h_2">
<h2><span id="countOfWaitingSites">{$totalCount}</span> {'sites in wait'|lang}</h2>
</div>

{if $missingReason}<p class="quality-alert"><strong>{'siteWaiting_missing_reason'|lang}</strong> ({$missingReason})</p>{/if}
{if $correctionCount}<p>{'siteWaiting_corrections_pending'|lang} : <strong>{$correctionCount}</strong></p>{/if}

{* Fiches en attente : une décision pour toutes les fiches cochées *}
<form action="{'/moderation/site/updateSiteState'|url}" method="post" id="waitingSitesForm">
<div id="holderOfWaitingSites">
{include file='site/item.tpl'}

{include file="includes/pageNavigation.tpl"}

</div>
<div class="column_in_waiting_site_button">
<select name="status" >
<option value="validated" selected="selected"> {'siteWaiting_validate'|lang} </option>
<option value="correction" > {'siteWaiting_correction'|lang} </option>
<option value="banned" > {'siteWaiting_refuse_final'|lang} </option>
</select>
<input type="button" class="button" value="{'siteWaiting_button_check'|lang}" id="selectAllButton" />
<input type="submit" class="button" value="{'siteWaiting_button_ok'|lang}" />
</div>

</form>

{include file='includes/footer.tpl'}
