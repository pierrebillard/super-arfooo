{* Une fiche de la file d'attente ($site) : case à cocher, miniature, détail, raison de la décision et
   e-mail au webmaster (message par défaut ou personnalisé). Scripts : moderation/javascript/site/waitingOnLoad.js *}
<div class="column_in_waiting_site_{cycle values='grey,blue'}" id="siteItem{$site.siteId}">
<div class="column_in_waiting_site_checkbox">
<input type="checkbox" class="checkbox" name="siteIds[]" value="{$site.siteId}" />
</div>
<div class="column_in_waiting_site_image">
<img alt="{$site.siteTitle}" src="{$site.imageSrc}" class="website_image" />
{if $setting.countryFlagsEnabled && $site.countryCode}
<img src="{"/templates/arfooo/images/flags/$site.countryCode"|resurl}.png" alt="{$site.countryCode}" class="flag_image" />
{/if}
</div>
<div class="column_in_waiting_site_text">
{* Date, titre, offre payante et délai promis *}
{$site.creationDate} - <strong>{$site.siteTitle}</strong>{if $site.siteType == 'premium' && $site.packageName} - <strong>{$site.packageName}</strong>{/if}{if $site.validationDeadlineText} ({'siteWaiting_deadline'|lang} : <span{if $site.validationLate} style="color:#cf3e1c"{/if}>{$site.validationDeadlineText}</span>){/if}
<br />
<a href="{$site.url}" title="{$site.siteTitle}" class="link_url_direct" target="_blank">{$site.url}</a> [ <a href="{"/moderation/site/edit/$site.siteId"|url}" class="link_edit_site" >{'siteWaiting_edit_website'|lang}</a> ]
<br />
{'siteWaiting_description'|lang} : {$site.description}
<br />
{if $site.qualityNotes}
<div class="quality-alert">
<strong>{'quality_alert_title'|lang}</strong>
<ul>{foreach from=$site.qualityNotes value=note}<li>{$note}</li>{/foreach}</ul>
</div>
{/if}
{if $site.autoValidateText}<br /><em>{'siteWaiting_auto_at'|lang} {$site.autoValidateText}</em>{/if}
{if $site.autoValidationBlocked}<br /><strong>{'siteWaiting_auto_blocked'|lang}</strong> {$site.autoValidationBlocked}{/if}
<div class="decision-reason">
<label for="reason{$site.siteId}"><strong>{'siteWaiting_reason'|lang}</strong></label><br />
<textarea class="textarea_extra_large" id="reason{$site.siteId}" name="reason[{$site.siteId}]" cols="50" rows="3" placeholder="{'siteWaiting_reason_placeholder'|lang}"></textarea>
</div>

{'siteWaiting_rss_feed'|lang} : {$site.rssTitle} <a href="{$site.rssFeedOfSite}" >{$site.rssFeedOfSite}</a>
<br />
{if $setting.keywordsEnabled}
{'siteWaiting_keywords'|lang} : {foreach from=$site.keywords value=keyword name=loop}{if $templatelite.foreach.loop.iteration > 1}, {/if}{$keyword.keyword}{/foreach}
<br />
{/if}
{'siteWaiting_cat'|lang} : <b>{'Root'|lang}</b> &gt; {foreach from=$site.categoryParentsData value=category} <b>{$category.name}</b> &gt; {/foreach} <b>{$site.siteTitle}</b>
<br />
{'siteWaiting_suggest_cat'|lang} : {$site.proposalForCategory}
<br />
{if $setting.keywordsEnabled}
{'siteWaiting_suggest_key'|lang} : {$site.proposalForKeywords}
<br />
{/if}
{if $site.returnBond}
{'siteWaiting_backlink'|lang} : <a href="{$site.returnBond}" class="link_url_return" >{$site.returnBond}</a>
<br />
{/if}
{* Offre et paiement *}
{'siteWaiting_payment_detail'|lang} :
{if $site.siteType == "basic"}
{'siteWaiting_payment_free'|lang}
{else}
{'siteWaiting_payment_premium'|lang} -  {$site.packageName} - {$site.paymentProcessorName}<br/>
{'siteWaiting_payment_status'|lang} : {if $site.paymentStatus == "pending"}{'siteWaiting_payment_pending'|lang}{elseif $site.paymentStatus == "denied"}{'siteWaiting_payment_denied'|lang}{else}{'siteWaiting_payment_paid'|lang}{/if}
{/if}
<br />
{if $setting.emailConfirmationEnabled && !$setting.registrationOfWebmastersEnabled}
{'siteWaiting_email_confirmed'|lang} :
{if $site.emailConfirmed} {'Yes'|lang} {else} {'No'|lang} {/if}
<br />
{/if}
<br />
<b>{'siteWaiting_select_email'|lang}:</b>
<br />
<input type="radio" name="emailType[{$site.siteId}]" value="default" checked="checked" siteid="{$site.siteId}" /> {'siteWaiting_email_default'|lang} &nbsp;&nbsp;<input type="radio" name="emailType[{$site.siteId}]" value="custom" siteid="{$site.siteId}"/> {'siteWaiting_email_custo'|lang}
<br />
<table class="table3" cellspacing="1" style="display:none" id="messageTable[{$site.siteId}]">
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
	{* Variables remplacées à l'envoi, ajoutées au texte par waitingOnLoad.js *}
	{foreach from=$messageCodeRows value=codes}
	{foreach from=$codes value=code}<input type="button" class="button autocode" value="[{$code}]" /> {/foreach}<br/>
	{/foreach}
	<textarea class="textarea_extra_large" name="description[{$site.siteId}]" cols="50" rows="5"></textarea>
{/capture}
{include file='includes/row.tpl' rowKey="siteWaiting_message"}
</tbody>
</table>

</div>
</div>
