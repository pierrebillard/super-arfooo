{include file='includes/header.tpl' page="setting" title="{'adminOffers_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftSettings.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; {'adminOffers_title'|lang}
</div>

<div class="title_h_1">
<h1>{'adminOffers_title'|lang}</h1>
</div>

{if $saved}<p class="text_green"><strong>{'adminOffers_saved'|lang}</strong></p>{/if}

<div class="column_in">
<p>{'adminOffers_intro'|lang}</p>
<p>{'adminOffers_client_text'|lang}</p>
</div>

<form action="{'/admin/setting/saveOffers'|url}" method="post">
<div class="column_in_table2">
<table class="table1 offers-table" cellspacing="1">
<thead>
<tr>
  <th>{'adminOffers_offer'|lang}</th>
  <th>{'adminOffers_price'|lang}</th>
  <th>{'adminOffers_promise'|lang}</th>
  <th>{'adminOffers_featured'|lang}</th>
  <th>{'adminOffers_auto'|lang}</th>
  <th>{'adminOffers_slot'|lang}</th>
  <th>{'adminOffers_sensitive'|lang}</th>
  <th>{'adminOffers_net'|lang}</th>
</tr>
</thead>
<tbody>
<tr class="line1">
  <td><strong>{'adminOffers_free'|lang}</strong></td>
  <td>0,00 {$currencySymbol}</td>
  <td><span class="offer-field"><input type="number" class="input_text_small" name="freeValidationHours" value="{$free.validationHours}" min="1" max="4320" /> h</span><br /><small>{'adminOffers_free_hours_hint'|lang}</small></td>
  <td>-</td>
  <td><label><input type="checkbox" name="freeAutoValidationEnabled" value="1"{if $free.autoValidationEnabled} checked="checked"{/if} /> {'adminOffers_on'|lang}</label></td>
  <td><span class="offer-field">{'adminOffers_between'|lang} <input type="number" class="input_text_small" name="freeAutoMinHours" value="{$free.autoMinHours}" min="0" max="4320" /> {'adminOffers_and'|lang} <input type="number" class="input_text_small" name="freeAutoMaxHours" value="{$free.autoMaxHours}" min="0" max="4320" /> h</span>
  <br /><small>{'adminOffers_free_slot_hint'|lang}</small>
  {if $free.slotTooLate}<br /><span class="text_red">{'adminOffers_slot_late'|lang}</span>{/if}</td>
  <td><label><input type="checkbox" name="freeSensitiveThemesAllowed" value="1"{if $free.sensitiveThemesAllowed} checked="checked"{/if} /> {'adminOffers_accepted'|lang}</label></td>
  <td>-</td>
</tr>
{foreach from=$packages value=p}
<tr class="line{cycle values='2,1'}">
  <td><strong>{$p.name}</strong></td>
  <td><span class="offer-field"><input type="text" inputmode="decimal" class="input_text_small" name="offer[{$p.packageId}][amount]" value="{$p.amount}" /> {$currencySymbol}</span></td>
  <td><span class="offer-field"><input type="number" class="input_text_small" name="offer[{$p.packageId}][validationHours]" value="{$p.validationHours}" min="1" max="720" /> h</span></td>
  <td><span class="offer-field"><input type="number" class="input_text_small" name="offer[{$p.packageId}][featuredDays]" value="{$p.featuredDays}" min="0" max="365" /> {'adminOffers_days'|lang}</span></td>
  <td><label><input type="checkbox" name="offer[{$p.packageId}][autoValidationEnabled]" value="1"{if $p.autoValidationEnabled == '1'} checked="checked"{/if} /> {'adminOffers_on'|lang}</label></td>
  <td><span class="offer-field">{'adminOffers_between'|lang} <input type="number" class="input_text_small" name="offer[{$p.packageId}][autoMinHours]" value="{$p.autoMinHours}" min="0" max="720" /> {'adminOffers_and'|lang} <input type="number" class="input_text_small" name="offer[{$p.packageId}][autoMaxHours]" value="{$p.autoMaxHours}" min="0" max="720" /> h</span>
  {if $p.slotTooLate}<br /><span class="text_red">{'adminOffers_slot_late'|lang}</span>{/if}</td>
  <td><label><input type="checkbox" name="offer[{$p.packageId}][sensitiveThemesAllowed]" value="1"{if $p.sensitiveThemesAllowed == '1'} checked="checked"{/if} /> {'adminOffers_accepted'|lang}</label></td>
  <td>{foreach from=$p.nets value=n}<span class="offer-net">{$n.name}{'punct_colon'|lang}<strong>{$n.net}&nbsp;{$currencySymbol}</strong><small>{'adminOffers_fee'|lang} {$n.fee}&nbsp;{$currencySymbol}{if $n.beforeTax}, {'adminOffers_before_tax'|lang}{/if}</small></span>{/foreach}</td>
</tr>
{/foreach}
</tbody>
</table>
</div>

<div class="column_in">
<p><small>{'adminOffers_sensitive_help'|lang}</small></p>
</div>

<div class="column_in">
<p><label><input type="checkbox" name="refundOnFinalRefusal" value="1"{if $refundOnFinalRefusal} checked="checked"{/if} /> <strong>{'adminOffers_refund'|lang}</strong></label><br />
<small>{'adminOffers_refund_help'|lang}</small></p>
{if $failedRefunds}<p class="text_red"><strong>{'adminOffers_refund_failed'|lang}</strong><br />
{foreach from=$failedRefunds value=fr}n° {$fr.paymentId}{'punct_colon'|lang}{$fr.processorId}, {$fr.amount} {$currencySymbol}, fiche {$fr.siteId}<br />{/foreach}</p>{/if}
</div>

<div class="column_in">
<p>{'adminOffers_fees_note'|lang} <a href="{'/admin/setting/paymentProcessor'|url}">{'menuLeftSettings_pay_proc'|lang}</a>.</p>
<p>{'adminOffers_checks'|lang}</p>
<p>{'adminOffers_cron'|lang} <code>*/10 * * * * php /chemin/vers/annuaire/cron/autovalidate.php</code></p>
<input type="submit" class="button" value="{'button_save'|lang}" />
</div>
</form>

{include file='includes/footer.tpl'}
