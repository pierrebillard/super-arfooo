{* Publicités vendues : à relire, en attente de correction, en ligne, puis l'historique.
   $pending, $correction, $live et $past viennent de Admin_AdSaleController::indexAction. *}
{capture assign="crumbs"}<a href="{'/admin/adSale'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/adSale'|url}">{'menuLeftAd_sales_orders'|lang}</a>{/capture}
{capture assign="h1"}{'adSale_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'adSale_h1'|lang}"}

{if $done == 'validated'}<div class="column_in_good_version"><strong>{'adSale_done_validated'|lang}</strong></div>
{elseif $done == 'correction'}<div class="column_in_good_version"><strong>{'adSale_done_correction'|lang}</strong></div>
{elseif $done == 'refunded'}<div class="column_in_good_version"><strong>{'adSale_done_refunded'|lang}</strong></div>
{elseif $done == 'refund_failed'}<div class="column_in_bad_version"><strong>{'adSale_done_refund_failed'|lang}</strong></div>
{elseif $done == 'stopped'}<div class="column_in_good_version"><strong>{'adSale_done_stopped'|lang}</strong></div>
{elseif $done == 'busy'}<div class="column_in_bad_version"><strong>{'adSale_done_busy'|lang}</strong></div>{/if}

{if !$selling}
<div class="column_in">
{'adSale_not_selling'|lang} <a href="{'/admin/adSale/slots'|url}">{'menuLeftAd_sales_slots'|lang}</a>
</div>
{/if}

{* À relire *}
<div class="title_h_2">
<h2>{'adSale_h2_pending'|lang}</h2>
</div>
{if !$pending}
<div class="column_in">{'adSale_none_pending'|lang}</div>
{else}
<div class="column_in">{'adSale_review_help'|lang}</div>
{/if}
{foreach from=$pending value=ad}
<div class="column_in booking-review">
  <div class="booking-preview">
{if $ad.image}
    <img src="{$ad.image}" alt="{$ad.title}" />
{else}
    <strong>{$ad.title}</strong>
    {if $ad.text}<span>{$ad.text}</span>{/if}
{/if}
    <a href="{$ad.url}" target="_blank" rel="noopener nofollow">{$ad.url}</a>
  </div>
  <p class="booking-meta">{$ad.slot} · {$ad.duration} · {$ad.price} · {$ad.email}{if $ad.image} · {$ad.title}{/if}</p>
  <form action="{'/admin/adSale/validate'|url}" method="post" class="booking-form">
    <input type="hidden" name="bookingId" value="{$ad.id}" />
    <input type="submit" class="button" value="{'adSale_button_validate'|lang}" />
  </form>
  <form action="{'/admin/adSale/correction'|url}" method="post" class="booking-form">
    <input type="hidden" name="bookingId" value="{$ad.id}" />
    <input type="text" class="input_text_large" name="reason" maxlength="250" placeholder="{'adSale_reason'|lang}" required />
    <input type="submit" class="button" value="{'adSale_button_fix'|lang}" />
    <input type="submit" class="booking-refuse" value="{'adSale_button_refuse'|lang}" formaction="{'/admin/adSale/refuse'|url}" onclick="return confirm('{'adSale_confirm_refuse'|lang}');" />
  </form>
</div>
{/foreach}

{* En attente de correction : l'annonceur a reçu la demande, son emplacement lui reste *}
{if $correction}
<div class="title_h_2">
<h2>{'adSale_h2_correction'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="adSale_col_slot adSale_col_ad adSale_col_advertiser adSale_col_fix Management"}
{foreach from=$correction value=ad}
<tr class="line{cycle values='1,2'}">
	<td>{$ad.slot}</td>
	<td><a href="{$ad.url}" target="_blank" rel="noopener nofollow">{$ad.title}</a></td>
	<td>{$ad.email}</td>
	<td>{$ad.reason}</td>
	<td><form action="{'/admin/adSale/refuse'|url}" method="post" class="booking-form" onsubmit="return confirm('{'adSale_confirm_refuse'|lang}');">
		<input type="hidden" name="bookingId" value="{$ad.id}" />
		<input type="text" name="reason" maxlength="250" placeholder="{'adSale_reason_refuse'|lang}" required />
		<input type="submit" class="booking-refuse" value="{'adSale_button_refuse'|lang}" />
	</form></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{/if}

{* En ligne *}
<div class="title_h_2">
<h2>{'adSale_h2_live'|lang}</h2>
</div>
{if !$live}
<div class="column_in">{'adSale_none_live'|lang}</div>
{else}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="adSale_col_slot adSale_col_ad adSale_col_advertiser adSale_col_until Management"}
{foreach from=$live value=ad}
<tr class="line{cycle values='1,2'}">
	<td>{$ad.slot}</td>
	<td><a href="{$ad.url}" target="_blank" rel="noopener nofollow">{$ad.title}</a></td>
	<td>{$ad.email}</td>
	<td>{$ad.until}</td>
	<td><form action="{'/admin/adSale/stop'|url}" method="post" onsubmit="return confirm('{'adSale_confirm_stop'|lang}');">
		<input type="hidden" name="bookingId" value="{$ad.id}" />
		<input type="submit" class="button" value="{'adSale_button_stop'|lang}" />
	</form></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{/if}

{* Historique *}
{if $past}
<div class="title_h_2">
<h2>{'adSale_h2_past'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="adSale_col_slot adSale_col_ad adSale_col_advertiser adSale_col_state"}
{foreach from=$past value=ad}
<tr class="line{cycle values='1,2'}">
	<td>{$ad.slot}</td>
	<td>{$ad.title}</td>
	<td>{$ad.email}</td>
	<td>{$ad.statusText}{if $ad.reason}{'punct_colon'|lang}{$ad.reason}{/if}</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{/if}

{include file='includes/footer.tpl'}
