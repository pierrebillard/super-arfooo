{* Commande d'un emplacement publicitaire : durée, publicité (texte ou bannière), moyen de paiement.
   Variables : AdvertiseController::orderAction. La saisie revient dans $draft après une erreur. *}
{capture assign="crumbs"}&gt;
<a href="{'/advertise'|url}" class="link_showarbo">{'advertise_title'|lang}</a> &gt;
{$slotName}{/capture}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{'advertise_order_html_title'|lang}"}

<div class="pay-page booking-order">

<h1>{$slotName}</h1>
<p class="booking-lead">{$slotDesc}</p>

{if $error}
<p class="pay-alert{if $error == 'cancelled'} pay-alert-info{/if}" role="alert">{$errorText}</p>
{/if}

{if $busy}
<p class="pay-alert pay-alert-info">{'advertise_error_busy'|lang}</p>
<p><a class="btn btn-ghost" href="{'/advertise'|url}">{'advertise_back'|lang}</a></p>
{else}
<form action="{'/advertise/start'|url}" method="post" enctype="multipart/form-data" class="pay-form" id="bookingForm">
<input type="hidden" name="code" value="{$code}">
<input type="hidden" name="quote" value="{$quote}">

{include file="advertise/promo.tpl"}

{if $isSponsor}
<fieldset class="pay-step">
  <legend>{'advertise_step_category'|lang}</legend>
  <select name="categoryId" class="booking-select" required>
    <option value="">{'advertise_category_choose'|lang}</option>
{foreach from=$categoryList value=cat}
    <option value="{$cat.id}"{if $cat.selected} selected{/if}{if $cat.taken} disabled{/if}>{$cat.name}{if $cat.taken} ({'advertise_category_taken'|lang}){/if}</option>
{/foreach}
  </select>
</fieldset>
{/if}

<fieldset class="pay-step">
  <legend>{'advertise_step_duration'|lang}</legend>
  <div class="pay-choices booking-durations">
{foreach from=$durations value=duration}
    <label class="pay-choice">
      <input type="radio" name="days" value="{$duration.days}"{if $duration.checked} checked{/if} required>
      <span class="pay-choice-body">
        <span class="pay-choice-name">{$duration.label}{if $duration.saving} <em class="booking-saving">-{$duration.saving} %</em>{/if}</span>
        <span class="pay-choice-price">{if $duration.struck}<s>{$duration.struck}</s> {/if}{$duration.price}</span>
      </span>
    </label>
{/foreach}
  </div>
{if $struckNote == 'promo'}  <p class="booking-note">{'advertise_struck_promo'|lang}</p>
{elseif $struckNote == 'rate'}  <p class="booking-note">{'advertise_struck_rate'|lang}</p>{/if}
</fieldset>

{include file="advertise/fields.tpl"}

<fieldset class="pay-step">
  <legend>{'advertise_step_method'|lang}</legend>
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

<label class="pay-consent">
  <input type="checkbox" name="bookingConsent" value="1" required>
  <span>{'advertise_consent'|lang}</span>
</label>
<p class="pay-help">{'advertise_after'|lang}</p>
<button type="submit" class="btn btn-primary pay-submit" data-loading="{'payment_loading_button'|lang}">{'payment_go'|lang}</button>
</form>
{/if}

</div>

{include file="includes/payWait.tpl"}
{include file="includes/footer.tpl"}
