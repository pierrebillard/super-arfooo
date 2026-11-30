{capture assign="headData"}
{include file='includes/headTask.tpl'}
{include file='includes/headScripts.tpl' scripts="/javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js /admin/javascript/user/newsletterOnLoad.js"}
{/capture}
{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/newsletter'|url}">{'menuLeftUsers_send_newsletter'|lang}</a>{/capture}
{capture assign="h1"}{'userNewsletter_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userNewsletter_html_title'|lang}"}

<div class="column_in">
{'userNewsletter_desc1'|lang}<br />
{'userNewsletter_desc2'|lang}<br />
{'userNewsletter_desc3'|lang}<br />
{'userNewsletter_desc4'|lang}
</div>

{* Envoi de la lettre d'information en tâche de fond : destinataires, cadence, adresse d'expédition *}
<div class="title_h_2">
<h2>{'userNewsletter_h1'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/task/init'|url}" method="POST" enctype="multipart/form-data" id="backgroundTaskControlForm">
<input type="hidden" name="taskId" value="newsletter" />
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="subject" value="" />{/capture}
{include file='includes/row.tpl' rowKey="userNewsletter_subject"}
{capture assign="rowField"}<textarea class="textarea_extra_large" name="text" cols="50" rows="5" id="emailText"></textarea>{/capture}
{include file='includes/row.tpl' rowKey="userNewsletter_message"}
{capture assign="rowField"}<input type="text" class="input_text_small" name="mailsPerMinute" value="20" />{/capture}
{include file='includes/row.tpl' rowKey="userNewsletter_email_number"}
{capture assign="rowField"}<input type="radio" name="newsletterType" value="subscribers" checked="checked"/> {'userNewsletter_subscribers'|lang} ({$statistic.subscribersEmailsCount}) <br/>
		<input type="radio" name="newsletterType" value="all"/> {'userNewsletter_all'|lang} ({$statistic.allCount}) <br/>
		<input type="radio" name="newsletterType" value="admin"/> {'userNewsletter_test'|lang} <br/>
		<input type="radio" name="newsletterType" value="csv"/> {'userNewsletter_csv_file_only'|lang}
		<span id="csvUploadPanel"></span>
		<input type="file" name="csvFile" value="" /><br />
{/capture}
{include file='includes/row.tpl' rowKey="userNewsletter_newsletter_to"}
{capture assign="rowField"}<input type="text" name="fromEmail" value="{$adminEmail}" />{/capture}
{include file='includes/row.tpl' rowKey="userNewsletter_newsletter_from"}
{capture assign="rowField"}
	{include file='includes/taskProgress.tpl' taskCountKey="userNewsletter_email_sent" taskBarWidth="250px"}
	{include file='includes/taskButtons.tpl'}
{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
