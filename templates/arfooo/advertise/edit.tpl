{* Correction d'une publicité demandée à la relecture : l'annonceur la modifie sans repasser par le paiement,
   son emplacement lui reste. Variables : AdvertiseController::editAction. *}
{capture assign="crumbs"}&gt;
<a href="{'/advertise/mine'|url}" class="link_showarbo">{'advertise_mine_title'|lang}</a> &gt;
{'advertise_edit_title'|lang}{/capture}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{'advertise_edit_title'|lang}"}

<div class="pay-page booking-order">

<h1>{'advertise_edit_title'|lang}</h1>
<p class="booking-lead">{'advertise_edit_lead'|lang}</p>
<p class="booking-order-meta">{'advertise_edit_slot'|lang} {$slotName}</p>

<p class="pay-alert pay-alert-info"><strong>{'advertise_fix_reason'|lang}</strong> {$asked}</p>

{if $error}
<p class="pay-alert" role="alert">{$errorText}</p>
{/if}

<form action="{'/advertise/update'|url}" method="post" enctype="multipart/form-data" class="pay-form" id="bookingForm">
<input type="hidden" name="bookingId" value="{$bookingId}">

{include file="advertise/fields.tpl"}

<button type="submit" class="btn btn-primary">{'advertise_edit_submit'|lang}</button>
</form>

</div>

{include file="includes/footer.tpl"}
