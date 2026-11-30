{* Paiement d'une offre : choix de l'offre, du moyen de paiement, puis départ vers le prestataire.
   $error porte le retour d'un paiement refusé ou abandonné ; $unusedPayment, un paiement déjà fait et pas encore utilisé. *}
{capture assign="metaDescription"}{'selectPaymentOptions_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/chooseSiteType'|url}" class="link_showarbo">{'webmasterChooseSiteType_arbo'|lang}</a> &gt;
{'selectPaymentOptions_arbo'|lang}{/capture}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{'selectPaymentOptions_html_title'|lang}"}

<div class="pay-page">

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
<form action="{'/payment/start'|url}" method="post" class="pay-form">

<fieldset class="pay-step">
  <legend>{'payment_step_offer'|lang}</legend>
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

<fieldset class="pay-step">
  <legend>{'payment_step_method'|lang}</legend>
  <div class="pay-choices pay-choices-methods">
  {foreach from=$processors value=pr}
    <label class="pay-choice">
      <input type="radio" name="processorId" value="{$pr.processorId}"{if $pr.checked} checked{/if} required>
      <span class="pay-choice-body">
        <span class="pay-choice-name">{$pr.label}</span>
        <span class="pay-choice-desc">{$pr.desc}</span>
        {if $pr.testMode}<span class="pay-test">{'payment_test_mode'|lang}</span>{/if}
      </span>
    </label>
  {/foreach}
  </div>
</fieldset>

{if !$refundOnFinalRefusal}
<label class="pay-consent">
  <input type="checkbox" name="noRefundAccepted" value="1" required>
  <span>{'payment_no_refund_consent'|lang}</span>
</label>
{/if}
<p class="pay-help">{'payment_after'|lang}</p>
<button type="submit" class="btn btn-primary pay-submit" data-loading="{'payment_loading_button'|lang}">{'payment_go'|lang}</button>
</form>
{/if}

</div>

{include file="includes/payWait.tpl"}
{include file="includes/footer.tpl"}
