{* Choix de l'offre avant de proposer un site : une carte par offre ($offers, préparées par le contrôleur),
   puis les notes sur les liens, le remboursement et le paiement *}
{capture assign="metaDescription"}{'webmasterChooseSiteType_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
{'webmasterChooseSiteType_arbo'|lang}{/capture}
{assign var="bodyClass" value="page-wide"}
{include file="includes/pageTop.tpl" title="{'webmasterChooseSiteType_html_title'|lang}"}

<div class="offers-page">

<header class="offers-head">
  <h1>{'webmasterChooseSiteType_h1'|lang}</h1>
  <p class="offers-lead">{'offer_lead'|lang}</p>
</header>

<div class="offers-grid offers-{$offerCount}">
{foreach from=$offers value=offer}
  <section class="offer-card{if $offer.highlight} offer-card-highlight{/if}" aria-labelledby="offer-{$offer.code}">
    {if $offer.highlight}<p class="offer-flag">{'offer_most_chosen'|lang}</p>{/if}
    <h2 class="offer-name" id="offer-{$offer.code}">{$offer.name}</h2>
    <p class="offer-price">{$offer.price}{if $offer.code != 'free'} <span>{'offer_once'|lang}</span>{/if}</p>
    <p class="offer-validation">{$offer.validation}</p>
    <p class="offer-pitch">{$offer.pitch}</p>
    <ul class="offer-features">
      {foreach from=$offer.features value=f}
      <li class="{if $f.ok}is-ok{else}is-no{/if}"><span class="visually-hidden">{if $f.ok}{'offer_included'|lang}{else}{'offer_not_included'|lang}{/if}{'punct_colon'|lang}</span>{$f.text}</li>
      {/foreach}
    </ul>
    <a class="btn {if $offer.highlight}btn-primary{else}btn-ghost{/if} offer-cta" href="{$offer.url}" rel="nofollow">{$offer.cta}</a>
  </section>
{/foreach}
</div>

<div class="offers-notes">
  <p><strong>{'offer_note_links_title'|lang}</strong> {'offer_note_links'|lang}</p>
  <p>{if $refundOnFinalRefusal}{'offer_note_refund'|lang}{else}{'offer_note_no_refund'|lang}{/if}</p>
  <p>{'offer_note_payment'|lang}</p>
</div>

</div>

{include file="includes/footer.tpl"}
