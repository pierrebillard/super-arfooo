{* Emplacements à vendre : ouverture et prix pour 1 semaine, 1 mois et 3 mois.
   $slots vient de Admin_AdSaleController::slotsAction. Un prix à 0 retire la durée de la vente. *}
{capture assign="crumbs"}<a href="{'/admin/adSale'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/adSale/slots'|url}">{'menuLeftAd_sales_slots'|lang}</a>{/capture}
{capture assign="h1"}{'adSaleSlots_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'adSaleSlots_h1'|lang}"}

{if $saved}<div class="column_in_good_version"><strong>{'adSaleSlots_saved'|lang}</strong></div>{/if}
{if !$installed}
<div class="column_in_bad_version"><strong>{'adSaleSlots_not_installed'|lang}</strong></div>
{elseif !$paymentReady}
<div class="column_in_bad_version"><strong>{'adSaleSlots_no_payment'|lang}</strong> <a href="{'/admin/setting/paymentProcessor'|url}">{'adSaleSlots_payment_link'|lang}</a></div>
{/if}

<div class="column_in">
{'adSaleSlots_intro'|lang}<br /><br />
{'adSaleSlots_intro2'|lang}
</div>

<form action="{'/admin/adSale/saveSlots'|url}" method="post">
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="adSale_col_slot adSaleSlots_col_open advertise_days_7 advertise_days_30 advertise_days_90"}
{foreach from=$slots value=slot}
<tr class="line{cycle values='1,2'}">
	<td><strong>{$slot.name}</strong><br />{$slot.desc}</td>
	<td><input type="checkbox" name="active[{$slot.code}]" value="1"{if $slot.active} checked="checked"{/if} /></td>
	<td><input type="text" class="input_text_small" size="7" name="price[{$slot.code}][7]" value="{$slot.price7}" /> {$currencySymbol}</td>
	<td><input type="text" class="input_text_small" size="7" name="price[{$slot.code}][30]" value="{$slot.price30}" /> {$currencySymbol}</td>
	<td><input type="text" class="input_text_small" size="7" name="price[{$slot.code}][90]" value="{$slot.price90}" /> {$currencySymbol}</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{* Promotion sur tous les emplacements, avec son compte à rebours sur la page Publicité *}
<div class="title_h_2">
<h2>{'adSalePromo_h2'|lang}</h2>
</div>
{if $promoState == 'locked'}<div class="column_in_bad_version"><strong>{'adSalePromo_locked'|lang}</strong></div>
{elseif $promoState == 'past'}<div class="column_in_bad_version"><strong>{'adSalePromo_past'|lang}</strong></div>{/if}
<div class="column_in">
{'adSalePromo_intro'|lang}
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_small" size="4" name="promoPercent" value="{$promoPercent}" /> %{/capture}
{include file='includes/row.tpl' rowKey="adSalePromo_percent"}
{capture assign="rowField"}<input type="datetime-local" name="promoEnd" value="{$promoEnd}" /> {'adSalePromo_server_time'|lang} {$serverNow}{if $promoRunning} · <strong>{'adSalePromo_running'|lang}</strong>{/if}{/capture}
{include file='includes/row.tpl' rowKey="adSalePromo_end"}
</tbody>
</table>
</div>

<div class="column_in">
<input type="submit" class="button" value="{'button_save'|lang}" />
</div>
</form>

{include file='includes/footer.tpl'}
