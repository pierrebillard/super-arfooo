{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/paymentProcessor'|url}">{'menuLeftSettings_pay_proc'|lang}</a> &gt; {$paymentProcessor.processorId}{/capture}
{capture assign="h1"}{'settingEditPaymentProcessor_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingEditPaymentProcessor_html_title'|lang}"}

{* PayPal ou Stripe : nom affiché, activation, devise, mode d'essai, frais, clés (les clés secrètes ne sont jamais réaffichées) *}
{assign var="isPayPal" value=0}{if $paymentProcessor.processorId == "PayPal"}{assign var="isPayPal" value=1}{/if}
<div class="column_in_table2">
<form action="{"/admin/setting/savePaymentProcessor/$paymentProcessor.processorId"|url}" method="post">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}{$paymentProcessor.processorId}{/capture}
{include file='includes/row.tpl' rowKey="settingEditPaymentProcessor_payment_method_name"}
{capture assign="rowField"}<input type="text" class="input_text_medium" name="displayName" value="{$paymentProcessor.displayName}" />{/capture}
{include file='includes/row.tpl' rowKey="settingEditPaymentProcessor_display_name"}
{capture assign="rowField"}<input type="radio" name="active" value="1" {if $paymentProcessor.active}checked="checked"{/if} /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="active" value="0" {if !$paymentProcessor.active}checked="checked"{/if} /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="settingEditPaymentProcessor_enabled"}
{capture assign="rowField"}<input type="text" class="input_text_small" name="currency" value="{$paymentProcessor.currency}" maxlength="3" />{/capture}
{include file='includes/row.tpl' rowKey="settingEditPaymentProcessor_currency"}
{capture assign="rowField"}<input type="radio" name="testMode" value="1" {if $paymentProcessor.testMode}checked="checked"{/if} /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="testMode" value="0" {if !$paymentProcessor.testMode}checked="checked"{/if} /> {'Off'|lang}
	<br /><small>{if $isPayPal}{'pp_admin_test_paypal'|lang}{else}{'pp_admin_test_stripe'|lang}{/if}</small>{/capture}
{include file='includes/row.tpl' rowKey="settingEditPaymentProcessor_test"}
{capture assign="rowField"}<input type="text" class="input_text_small" name="feePercent" value="{$paymentProcessor.feePercent}" /> % + <input type="text" class="input_text_small" name="feeFixed" value="{$paymentProcessor.feeFixed}" /> {$paymentProcessor.currency}
	<br /><small>{'pp_admin_fees_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="pp_admin_fees"}
{capture assign="rowLabel"}{if $isPayPal}{'pp_admin_paypal_client_id'|lang}{else}{'pp_admin_stripe_public'|lang}{/if}{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="publicKey" value="{$paymentProcessor.publicKey}" autocomplete="off" spellcheck="false" />{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}{if $isPayPal}{'pp_admin_paypal_secret'|lang}{else}{'pp_admin_stripe_secret'|lang}{/if}{/capture}{capture assign="rowField"}<input type="password" class="input_text_large" name="secretKey" value="" autocomplete="new-password" spellcheck="false" placeholder="{if $hasSecretKey}{'pp_admin_saved'|lang}{/if}" />
	{if $hasSecretKey}<br /><label><input type="checkbox" name="clear_secretKey" value="1" /> {'pp_admin_clear'|lang}</label>{/if}
	<br /><small>{'pp_admin_secret_help'|lang}</small>{/capture}
{include file='includes/row.tpl'}
{if !$isPayPal}
{capture assign="rowField"}<input type="password" class="input_text_large" name="webhookSecret" value="" autocomplete="new-password" spellcheck="false" placeholder="{if $hasWebhookSecret}{'pp_admin_saved'|lang}{/if}" />
	{if $hasWebhookSecret}<br /><label><input type="checkbox" name="clear_webhookSecret" value="1" /> {'pp_admin_clear'|lang}</label>{/if}
	<br /><small>{'pp_admin_stripe_webhook_help'|lang} <code>{$stripeWebhookUrl}</code></small>{/capture}
{include file='includes/row.tpl' rowKey="pp_admin_stripe_webhook"}
{capture assign="rowField"}<input type="radio" name="paypalButton" value="1" {if $paymentProcessor.paypalButton == '1'}checked="checked"{/if} /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="paypalButton" value="0" {if $paymentProcessor.paypalButton != '1'}checked="checked"{/if} /> {'Off'|lang}
	<br /><small>{'pp_admin_paypal_button_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="pp_admin_paypal_button"}
{capture assign="rowField"}<label><input type="radio" name="taxMode" value="none" {if $paymentProcessor.managedPayments != '1' && $paymentProcessor.automaticTax != '1'}checked="checked"{/if} /> {'pp_admin_tax_none'|lang}</label>
	<br /><label><input type="radio" name="taxMode" value="managed" {if $paymentProcessor.managedPayments == '1'}checked="checked"{/if} /> {'pp_admin_tax_managed'|lang}</label>
	<br /><label><input type="radio" name="taxMode" value="stripe_tax" {if $paymentProcessor.managedPayments != '1' && $paymentProcessor.automaticTax == '1'}checked="checked"{/if} /> {'pp_admin_tax_stripe_tax'|lang}</label>
	<br /><small>{'pp_admin_stripe_tax_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="pp_admin_stripe_tax"}
{capture assign="rowField"}<label><input type="radio" name="taxBehavior" value="inclusive" {if $paymentProcessor.taxBehavior != 'exclusive'}checked="checked"{/if} /> {'pp_admin_tax_inclusive'|lang}</label> &nbsp;&nbsp;<label><input type="radio" name="taxBehavior" value="exclusive" {if $paymentProcessor.taxBehavior == 'exclusive'}checked="checked"{/if} /> {'pp_admin_tax_exclusive'|lang}</label>{/capture}
{include file='includes/row.tpl' rowKey="pp_admin_tax_behavior"}
{/if}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
