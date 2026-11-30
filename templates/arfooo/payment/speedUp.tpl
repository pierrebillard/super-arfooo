{* Accélérer la validation d'un site gratuit déjà proposé (lien signé de l'accusé de réception).
   $state : offer (offre à payer), done (fiche passée en offre payante), unavailable (lien expiré, fiche validée ou refusée,
   paiement en ligne fermé). *}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{$speedUpTitle}"}

<div class="pay-page">

<h1>{$speedUpTitle}</h1>

{if $error}
<p class="pay-alert{if $error == 'cancelled'} pay-alert-info{/if}" role="alert">{$errorText}</p>
{/if}

{if $state == 'done'}
<div class="pay-alert pay-alert-ok">
  <p>{$doneText}</p>
</div>
<p><strong>{$siteTitle}</strong><br />{$siteUrl}</p>

{elseif $state == 'offer'}
<p><strong>{$siteTitle}</strong><br />{$siteUrl}</p>

<form action="{'/payment/speedUpStart'|url}" method="post" class="pay-form">
<input type="hidden" name="token" value="{$token}">

<fieldset class="pay-step">
  <legend>{'payment_step_offer'|lang}</legend>
  <div class="pay-choices">
    <div class="pay-choice">
      <span class="pay-choice-body">
        <span class="pay-choice-name">{$offerName}</span>
        <span class="pay-choice-price">{$offerPrice}</span>
      </span>
    </div>
  </div>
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
        {if $pr.testMode == '1'}<span class="pay-test">{'payment_test_mode'|lang}</span>{/if}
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
<button type="submit" class="btn btn-primary pay-submit" data-loading="{'payment_loading_button'|lang}">{'speedUp_go'|lang} {$offerPrice}</button>
</form>

{else}
<p class="pay-alert pay-alert-info">{if $siteValidated}{'speedUp_already_validated'|lang}{else}{'speedUp_unavailable'|lang}{/if}</p>
<p><a class="btn btn-ghost" href="{'/webmaster/manage'|url}">{'speedUp_manage'|lang}</a></p>
{/if}

</div>

{include file="includes/payWait.tpl"}
{include file="includes/footer.tpl"}
