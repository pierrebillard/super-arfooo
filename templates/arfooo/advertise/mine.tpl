{* « Mes publicités » : les commandes de l'annonceur connecté et leur état.
   $rows vient de AdvertiseController::mineAction. *}
{capture assign="crumbs"}&gt;
<a href="{'/advertise'|url}" class="link_showarbo">{'advertise_title'|lang}</a> &gt;
{'advertise_mine_title'|lang}{/capture}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{'advertise_mine_title'|lang}"}

<div class="pay-page booking-mine">

<h1>{'advertise_mine_title'|lang}</h1>

{if $paid}
<p class="pay-alert pay-alert-ok">{'advertise_paid'|lang}</p>
{elseif $fixed}
<p class="pay-alert pay-alert-ok">{'advertise_fixed'|lang}</p>
{elseif $unconfirmed}
<p class="pay-alert" role="alert">{'payment_error_unconfirmed'|lang}</p>
{/if}

{if !$rows}
<p class="booking-lead">{'advertise_mine_empty'|lang}</p>
{else}
<ul class="booking-orders">
{foreach from=$rows value=row}
  <li class="booking-order-row">
    <div>
      <strong>{$row.title}</strong>
      <span class="booking-order-meta">{$row.name} · {$row.duration} · {$row.price}</span>
      <span class="booking-order-meta">{$row.url}</span>
{if $row.reason}
      <span class="booking-order-meta">{if $row.editPath}{'advertise_fix_reason'|lang}{else}{'advertise_refusal_reason'|lang}{/if} {$row.reason}</span>
{/if}
    </div>
    <span class="booking-status booking-status--{$row.status}">{$row.statusText}{if $row.until} {'advertise_until'|lang} {$row.until}{/if}</span>
{if $row.editPath}
    <a class="btn btn-primary booking-fix" href="{$row.editPath|url}">{'advertise_fix_button'|lang}</a>
{/if}
  </li>
{/foreach}
</ul>
{/if}

{if $canOrder}
<p><a class="btn btn-ghost" href="{'/advertise'|url}">{'advertise_back'|lang}</a></p>
{/if}

</div>

{include file="includes/footer.tpl"}
