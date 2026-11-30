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

{include file='includes/footer.tpl'}
