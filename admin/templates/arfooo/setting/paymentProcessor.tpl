{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/paymentProcessor'|url}">{'menuLeftSettings_pay_proc'|lang}</a>{/capture}
{capture assign="h1"}{'settingPaymentProcessor_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingPaymentProcessor_html_title'|lang}"}

{if $mixedCurrencies}<div class="column_in_bad_version">{'settingPaymentProcessor_mixed_currencies'|lang}</div>{/if}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="settingPaymentProcessor_th_payment_method_name settingPaymentProcessor_th_enabled Management"}
{foreach from=$paymentProcessors value=processor}
<tr class="line{cycle values='1,2'}">
	<td>{$processor.processorId}</td>
	<td>{if $processor.active}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
	<td><a href="{"/admin/setting/editPaymentProcessor/$processor.processorId"|url}" class="link_green">{'link_edit'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

<h2>{'paymentLog_h2'|lang}</h2>
<p>{'paymentLog_intro'|lang}</p>
{if $paymentErrors}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="paymentLog_th_when paymentLog_th_method paymentLog_th_problem paymentLog_th_advice"}
{foreach from=$paymentErrors value=error}
<tr class="line{cycle values='1,2'}">
	<td>{$error.when}{if $error.occurrences > 1}<br /><small>{$error.occurrences} {'paymentLog_times'|lang}</small>{/if}</td>
	<td>{$error.processorId}<br /><small>{$error.stepText}</small></td>
	<td style="text-align:left"><strong>{$error.causeText}</strong>{if $error.message}<br /><small style="overflow-wrap:anywhere">{$error.message|escape}</small>{/if}</td>
	<td style="text-align:left">{$error.adviceText}</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{else}<p><span class="text_green">{'paymentLog_none'|lang}</span></p>{/if}

<h2 id="suivi">{'paymentLog_key_h2'|lang}</h2>
<p>{'paymentLog_key_intro'|lang} <code>{$readUrl}</code></p>
{if $newReadKey}<div class="column_in_good_version"><strong>{'paymentLog_key_new'|lang}</strong><br /><code id="paymentLogKey">{$newReadKey}</code></div>{/if}
<form action="{'/admin/setting/paymentLogKey'|url}" method="post">
	<input type="hidden" name="token" value="{$token}" />
	<p>{if $hasReadKey}{'paymentLog_key_on'|lang}{else}{'paymentLog_key_off'|lang}{/if}</p>
	<button type="submit" class="button" name="do" value="create">{if $hasReadKey}{'paymentLog_key_replace'|lang}{else}{'paymentLog_key_create'|lang}{/if}</button>
	{if $hasReadKey}<button type="submit" class="button" name="do" value="remove">{'paymentLog_key_remove'|lang}</button>{/if}
</form>

{include file='includes/footer.tpl'}
