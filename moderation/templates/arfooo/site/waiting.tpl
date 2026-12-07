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
{if $correctionCount}<p>{'siteWaiting_corrections_pending'|lang}{'punct_colon'|lang}<strong>{$correctionCount}</strong></p>{/if}

{* Décision pour les fiches cochées : barre collée en haut de la liste ; chaque carte a aussi ses boutons directs *}
<form action="{'/moderation/site/updateSiteState'|url}" method="post" id="waitingSitesForm">
<div class="wq-bar" id="wqBar">
  <label class="wq-bar-all"><input type="checkbox" id="selectAllButton" /> {'siteWaiting_button_check'|lang}</label>
  <span class="wq-bar-count"><strong id="wqSelectedCount">0</strong> {'siteWaiting_selected'|lang}</span>
  <span class="wq-bar-spacer"></span>
  <label class="wq-bar-label" for="wqStatus">{'siteWaiting_bulk'|lang}</label>
  <select name="status" id="wqStatus">
  <option value="validated" selected="selected">{'siteWaiting_validate'|lang}</option>
  <option value="correction">{'siteWaiting_correction'|lang}</option>
  <option value="banned">{'siteWaiting_refuse_final'|lang}</option>
  <option value="badge">{'siteWaiting_badge_confirm'|lang}</option>
  </select>
  <input type="submit" class="button" value="{'siteWaiting_bulk_apply'|lang}" />
</div>
<div id="holderOfWaitingSites" class="wq-list">
{include file='site/item.tpl'}
</div>
{if !$sites}<p class="wq-empty" id="wqEmpty">{'siteWaiting_empty'|lang}</p>{/if}
{include file="includes/pageNavigation.tpl"}
</form>

{include file='includes/footer.tpl'}
