{* Paiement d'une offre : choix de l'offre, du moyen de paiement, puis départ vers le prestataire.
   $error porte le retour d'un paiement refusé ou abandonné ; $unusedPayment, un paiement déjà fait et pas encore utilisé. *}
{capture assign="metaDescription"}{'selectPaymentOptions_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/chooseSiteType'|url}" class="link_showarbo">{'webmasterChooseSiteType_arbo'|lang}</a> &gt;
{'selectPaymentOptions_arbo'|lang}{/capture}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{'selectPaymentOptions_html_title'|lang}"}

<div class="pay-page{if $processors} pay-page-wide{/if}">

<h1>{'selectPaymentOptions_h1'|lang}</h1>

{if $error}
<p class="pay-alert{if $error == 'cancelled'} pay-alert-info{/if}" role="alert">{$errorText}</p>
{/if}

{if $unusedPayment}
<div class="pay-alert pay-alert-ok">
  <p>{'payment_unused'|lang}</p>
  <a class="btn btn-primary" href="{'/webmaster/submitWebsite/premium'|url}">{'payment_unused_continue'|lang}</a>
</div>
{/if}

{if !$processors}
<p class="pay-alert pay-alert-info">{'payment_none_available'|lang}</p>
<p><a class="btn btn-ghost" href="{'/webmaster/submitWebsite/basic'|url}">{'offer_free_cta'|lang}</a></p>
{else}
<form action="{'/payment/start'|url}" method="post" class="pay-form pay-layout">

<fieldset class="pay-step">
  <legend>{'payment_choose_offer'|lang}</legend>
  <div class="pay-choices">
  {foreach from=$packages value=p}
    <label class="pay-choice">
      <input type="radio" name="packageId" value="{$p.packageId}"{if $p.checked} checked{/if} required>
      <span class="pay-choice-body">
        <span class="pay-choice-name">{$p.name}</span>
        <span class="pay-choice-price">{$p.priceLabel}</span>
        <span class="pay-choice-desc">{$p.pitch}</span>
      </span>
    </label>
  {/foreach}
  </div>
  <p class="pay-help"><a href="{'/webmaster/chooseSiteType'|url}">{'payment_compare'|lang}</a></p>
</fieldset>

<section class="pay-summary" aria-labelledby="paySummaryTitle">
  <h2 id="paySummaryTitle">{'payment_summary'|lang}</h2>
  <div aria-live="polite">
  {foreach from=$packages value=p}
  <div class="pay-summary-offer" data-offer="{$p.packageId}"{if !$p.checked} hidden{/if}>
    <p class="pay-summary-line"><span>{$p.name}</span> <strong>{$p.priceLabel}</strong></p>
    <p class="pay-summary-once">{'payment_once'|lang}</p>
    <ul class="pay-summary-list">
      {foreach from=$p.highlights value=line}
      <li>{$line}</li>
      {/foreach}
    </ul>
  </div>
  {/foreach}
  </div>
  {if !$refundOnFinalRefusal}
  <label class="pay-consent">
    <input type="checkbox" name="noRefundAccepted" value="1" required>
    <span>{'payment_no_refund_consent'|lang}</span>
  </label>
  {/if}
  {include file="includes/payButtons.tpl"}
  <p class="pay-help">{'payment_after'|lang}</p>
</section>
</form>
{literal}
<script>
(function () {
  var form = document.querySelector('.pay-layout');
  function show() {
    var checked = form.querySelector('input[name="packageId"]:checked');
    if (!checked) { return; }
    form.querySelectorAll('.pay-summary-offer').forEach(function (offer) {
      offer.hidden = offer.getAttribute('data-offer') !== checked.value;
    });
  }
  form.addEventListener('change', show);
  window.addEventListener('pageshow', show);
}());
</script>
{/literal}
{/if}

</div>

{include file="includes/payWait.tpl"}
{include file="includes/footer.tpl"}
