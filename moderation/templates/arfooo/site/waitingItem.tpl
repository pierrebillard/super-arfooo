{* Une fiche de la file d'attente ($site), en carte : en-tête (titre, adresse, date, offre, délai), vignette, détails,
   description repliable, décision directe (Valider, Demander une correction, Refuser) et raison ou e-mail au webmaster.
   Même gabarit que admin/templates/arfooo/site/waitingItem.tpl (seule l'adresse « Modifier la fiche » change) :
   la file de l'administration ajoute les fiches nouvelles avec celui de la modération (jquery.waitingSitesUpdater.js).
   Les noms des champs (siteIds[], reason[], emailType[], messageId[], subject[], description[]) ne changent pas.
   Scripts : moderation/javascript/site/waitingOnLoad.js *}
<article class="wq-card{if $site.validationLate} wq-card--late{/if}" id="siteItem{$site.siteId}">
<header class="wq-head">
  <label class="wq-check" title="{'siteWaiting_select'|lang}"><input type="checkbox" class="checkbox" name="siteIds[]" value="{$site.siteId}" /><span class="wq-sr">{'siteWaiting_select'|lang}</span></label>
  <div class="wq-title">
    <h2>{$site.siteTitle}</h2>
    <p class="wq-sub"><a href="{$site.url}" target="_blank" rel="noopener">{$site.url}</a> <span aria-hidden="true">·</span> {'siteWaiting_received'|lang} {$site.creationDate}</p>
  </div>
  <div class="wq-tags">
    {if $site.siteType == "premium"}<span class="wq-tag wq-tag--paid">{if $site.packageName}{$site.packageName}{else}{'siteWaiting_payment_premium'|lang}{/if}</span>{else}<span class="wq-tag">{'siteWaiting_payment_free'|lang}</span>{/if}
    {if $site.validationDeadlineText}<span class="wq-tag{if $site.validationLate} wq-tag--late{/if}">{'siteWaiting_deadline'|lang} {$site.validationDeadlineText}</span>{/if}
  </div>
</header>

<div class="wq-body">
  <div class="wq-thumb">
    <img alt="" src="{$site.imageSrc}" loading="lazy" />
    {if $setting.countryFlagsEnabled && $site.countryCode}<img src="{"/templates/arfooo/images/flags/$site.countryCode"|resurl}.png" alt="{$site.countryCode}" class="wq-flag" />{/if}
  </div>
  <div class="wq-main">
    <dl class="wq-meta">
      <dt>{'siteWaiting_cat'|lang}</dt>
      <dd>{foreach from=$site.categoryParentsData value=category name=path}{if $templatelite.foreach.path.iteration > 1} <span class="wq-sep" aria-hidden="true">›</span> {/if}{$category.name}{/foreach}</dd>
      {if $site.proposalForCategory}<dt>{'siteWaiting_suggest_cat'|lang}</dt><dd>{$site.proposalForCategory}</dd>{/if}
      {if $setting.keywordsEnabled && ($site.keywords || $site.proposalForKeywords)}
      <dt>{'siteWaiting_keywords'|lang}</dt>
      <dd>{foreach from=$site.keywords value=keyword name=kw}{if $templatelite.foreach.kw.iteration > 1}, {/if}{$keyword.keyword}{/foreach}{if $site.proposalForKeywords}{if $site.keywords} · {/if}<em>{'siteWaiting_suggest_key'|lang}{'punct_colon'|lang}{$site.proposalForKeywords}</em>{/if}</dd>
      {/if}
      {if $site.returnBond}<dt>{'siteWaiting_backlink'|lang}</dt><dd><a href="{$site.returnBond}" target="_blank" rel="noopener">{$site.returnBond}</a></dd>{/if}
      {if $site.rssFeedOfSite}<dt>{'siteWaiting_rss_feed'|lang}</dt><dd>{$site.rssTitle} <a href="{$site.rssFeedOfSite}" target="_blank" rel="noopener">{$site.rssFeedOfSite}</a></dd>{/if}
      {if $site.siteType != "basic"}
      <dt>{'siteWaiting_offer'|lang}</dt>
      <dd>{if $site.packageName}{$site.packageName}{else}{'siteWaiting_payment_premium'|lang}{/if}{if $site.paymentProcessorName} · {$site.paymentProcessorName}{/if} · {'siteWaiting_payment_status'|lang}{'punct_colon'|lang}
        {if $site.paymentStatus == "pending"}<span class="wq-pill wq-pill--warn">{'siteWaiting_payment_pending'|lang}</span>{elseif $site.paymentStatus == "denied"}<span class="wq-pill wq-pill--ko">{'siteWaiting_payment_denied'|lang}</span>{else}<span class="wq-pill wq-pill--ok">{'siteWaiting_payment_paid'|lang}</span>{/if}</dd>
      {/if}
      {if $setting.emailConfirmationEnabled && !$setting.registrationOfWebmastersEnabled}
      <dt>{'siteWaiting_email_confirmed'|lang}</dt><dd>{if $site.emailConfirmed}<span class="wq-pill wq-pill--ok">{'Yes'|lang}</span>{else}<span class="wq-pill wq-pill--warn">{'No'|lang}</span>{/if}</dd>
      {/if}
    </dl>

    {if $site.qualityNotes}
    <div class="quality-alert">
      <strong>{'quality_alert_title'|lang}</strong>
      <ul>{foreach from=$site.qualityNotes value=note}<li>{$note}</li>{/foreach}</ul>
    </div>
    {/if}

    <div class="wq-desc" data-wq-desc>{$site.description|htmlspecialchars_decode|strip_tags}</div>
    <button type="button" class="wq-more" data-wq-more hidden data-more="{'siteWaiting_read_more'|lang}" data-less="{'siteWaiting_read_less'|lang}">{'siteWaiting_read_more'|lang}</button>

    {if $site.autoValidateText}<p class="wq-note">{'siteWaiting_auto_at'|lang} {$site.autoValidateText}</p>{/if}
    {if $site.autoValidationBlocked}<p class="wq-note wq-note--warn"><strong>{'siteWaiting_auto_blocked'|lang}</strong> {$site.autoValidationBlocked}</p>{/if}
    {if $site.backlinkCheckBlocked && !$site.returnBond}<p class="wq-note wq-note--warn"><strong>{'siteWaiting_badge_blocked'|lang}</strong> {'siteWaiting_badge_blocked_help'|lang} <a href="{$site.backlinkCheckBlocked}" target="_blank" rel="noopener">{$site.backlinkCheckBlocked}</a></p>{/if}
  </div>
</div>

<footer class="wq-decide">
  <div class="wq-actions">
    <button type="button" class="wq-btn wq-btn--ok" data-wq-decide="validated">{'siteWaiting_validate'|lang}</button>
    <button type="button" class="wq-btn" data-wq-decide="correction">{'siteWaiting_correction'|lang}</button>
    <button type="button" class="wq-btn wq-btn--ko" data-wq-decide="banned">{'siteWaiting_refuse_final'|lang}</button>
    {if $site.backlinkCheckBlocked && !$site.returnBond}<button type="button" class="wq-btn" data-wq-decide="badge">{'siteWaiting_badge_confirm'|lang}</button>{/if}
    <a class="wq-link" href="{"/moderation/site/edit/$site.siteId"|url}">{'siteWaiting_edit_website'|lang}</a>
    <a class="wq-link" href="{$site.url}" target="_blank" rel="noopener">{'siteWaiting_open_site'|lang} ↗</a>
  </div>
  <details class="wq-reason">
    <summary>{'siteWaiting_reason_toggle'|lang}</summary>
    <label for="reason{$site.siteId}">{'siteWaiting_reason'|lang}</label>
    <textarea id="reason{$site.siteId}" name="reason[{$site.siteId}]" rows="3" placeholder="{'siteWaiting_reason_placeholder'|lang}"></textarea>
    <p class="wq-need" data-wq-need hidden>{'siteWaiting_need_reason'|lang}</p>
    <fieldset class="wq-email">
      <legend>{'siteWaiting_select_email'|lang}</legend>
      <label><input type="radio" name="emailType[{$site.siteId}]" value="default" checked="checked" siteid="{$site.siteId}" /> {'siteWaiting_email_default'|lang}</label>
      <label><input type="radio" name="emailType[{$site.siteId}]" value="custom" siteid="{$site.siteId}" /> {'siteWaiting_email_custo'|lang}</label>
    </fieldset>
    <table class="table3 wq-custom" cellspacing="1" style="display:none" id="messageTable[{$site.siteId}]">
    <tbody>
    {if !empty($emailMessages)}
    {capture assign="rowField"}<select name="messageId[{$site.siteId}]">
    	<option value="">{'siteWaiting_select_customized_email'|lang}</option>
    	{foreach from=$emailMessages value=email key=messageId}
    	<option value="{$messageId}">{$email.userText}</option>
    	{/foreach}
    	</select>{/capture}
    {include file='includes/row.tpl' rowKey="siteWaiting_predefined_email"}
    {/if}
    {capture assign="rowField"}<input type="text" class="input_text_large" name="subject[{$site.siteId}]" value="" />{/capture}
    {include file='includes/row.tpl' rowKey="siteWaiting_subject"}
    {capture assign="rowField"}
    	{* Variables remplacées à l'envoi, ajoutées au texte par waitingOnLoad.js (classe autocode) *}
    	{foreach from=$messageCodeRows value=codes}
    	{foreach from=$codes value=code}<input type="button" class="button autocode" value="[{$code}]" /> {/foreach}<br/>
    	{/foreach}
    	<textarea class="textarea_extra_large" name="description[{$site.siteId}]" cols="50" rows="5"></textarea>
    {/capture}
    {include file='includes/row.tpl' rowKey="siteWaiting_message"}
    </tbody>
    </table>
  </details>
</footer>
</article>
