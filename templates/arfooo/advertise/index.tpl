{* Page « Publicité » : les emplacements à vendre, leurs prix et leur disponibilité.
   $cards vient de AdvertiseController::indexAction (un emplacement par carte). *}
{capture assign="metaDescription"}{'advertise_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/advertise'|url}" class="link_showarbo">{'advertise_title'|lang}</a>{/capture}
{assign var="bodyClass" value="page-wide"}
{include file="includes/pageTop.tpl" title="{'advertise_html_title'|lang}"}

<div class="booking-page">

<h1>{'advertise_h1'|lang}</h1>
<p class="booking-lead">{'advertise_lead'|lang}</p>

{include file="advertise/promo.tpl"}

<div class="booking-grid">
{foreach from=$cards value=card}
  <article class="booking-card{if $card.busy} is-busy{/if}">
    <div class="booking-sketch">{include file="advertise/sketch.tpl" sketch=$card.code}</div>
    <h2>{$card.name}</h2>
    <p class="booking-card-desc">{$card.desc}</p>
    <ul class="booking-prices">
{foreach from=$card.options value=option}
      <li><span>{$option.label}{if $option.saving} <em class="booking-saving">-{$option.saving} %</em>{/if}</span>
        <span class="booking-price">{if $option.struck}<s>{$option.struck}</s> {/if}<strong>{$option.price}</strong></span></li>
{/foreach}
    </ul>
{if $card.busy}
    <p class="booking-state">{$card.state}</p>
{else}
    <a class="btn btn-primary" href="{$card.path|url}" rel="nofollow">{'advertise_order'|lang}</a>
{/if}
  </article>
{/foreach}
</div>

{if $struckNote == 'promo'}<p class="booking-note">{'advertise_struck_promo'|lang}</p>
{elseif $struckNote == 'rate'}<p class="booking-note">{'advertise_struck_rate'|lang}</p>{/if}

<ol class="booking-steps">
  <li>{'advertise_step1'|lang}</li>
  <li>{'advertise_step2'|lang}</li>
  <li>{'advertise_step3'|lang}</li>
</ol>

</div>

{include file="includes/footer.tpl"}
