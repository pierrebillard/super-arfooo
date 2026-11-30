{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/setting/emailOnLoad.js"}
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/email'|url}">{'menuLeftSettings_email'|lang}</a>{/capture}
{capture assign="h1"}{'settingEmail_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingEmail_html_title'|lang}"}

<div class="column_in">
{'settingEmail_desc1'|lang}<br />
{'settingEmail_desc2'|lang}<br />
{'settingEmail_desc3'|lang}<br />
</div>

{* Envoi des e-mails : mode d'envoi (fonction mail() ou serveur SMTP), résultat des derniers envois, e-mail d'essai *}
<div class="title_h_2" id="envoi">
<h2>{'mail_title'|lang}</h2>
</div>
{if $mailTest == 'ok'}<div class="column_in_good_version"><strong>{'mail_test_ok'|lang} {$adminEmail}.</strong> {'mail_test_ok_hint'|lang}</div>
{elseif $mailTest == 'ko'}<div class="column_in_bad_version"><strong>{'mail_test_ko'|lang}</strong> {'mail_reason'|lang} {$mailLastReason}</div>
{elseif $mailTest == 'nosite'}<div class="column_in_bad_version"><strong>{'mail_test_nosite'|lang}</strong></div>
{elseif $mailSaved}<div class="column_in_good_version"><strong>{'mail_saved'|lang}</strong></div>{/if}
<div class="column_in">
<p>{'mail_intro'|lang}</p>
<p>{if $mailLastFailure}<strong>{'mail_state_ko'|lang} {$mailLastFailure}.</strong> {'mail_reason'|lang} {$mailLastReason}{if $mailFailures > 1} ({$mailFailures} {'mail_failures'|lang}){/if}
{elseif $mailLastSuccess}{'mail_state_ok'|lang} {$mailLastSuccess}.
{else}{'mail_state_none'|lang}{/if}</p>
</div>
<div class="column_in_table2">
<form action="{'/admin/setting/saveMail'|url}" method="post" id="mailForm">
<table class="table2" cellspacing="1">
<col class="col5-1" /><col class="col5-2" />
<tbody>
{capture assign="rowField"}<label><input type="radio" name="mailTransport" value="mail"{if $mailTransport != 'smtp'} checked="checked"{/if} /> {'mail_transport_mail'|lang}</label><br />
	<label><input type="radio" name="mailTransport" value="smtp"{if $mailTransport == 'smtp'} checked="checked"{/if} /> {'mail_transport_smtp'|lang}</label>{/capture}
{include file='includes/row.tpl' rowKey="mail_transport"}
{capture assign="rowLabel"}<label for="smtpHost">{'mail_host'|lang}</label>{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="smtpHost" id="smtpHost" value="{$smtpHost}" spellcheck="false" autocomplete="off" /><br /><small>{'mail_host_help'|lang}</small>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}<label for="smtpEncryption">{'mail_encryption'|lang}</label>{/capture}{capture assign="rowField"}<select name="smtpEncryption" id="smtpEncryption">
	<option value="tls"{if $smtpEncryption == 'tls'} selected="selected"{/if}>{'mail_enc_tls'|lang}</option>
	<option value="ssl"{if $smtpEncryption == 'ssl'} selected="selected"{/if}>{'mail_enc_ssl'|lang}</option>
	<option value="none"{if $smtpEncryption == 'none'} selected="selected"{/if}>{'mail_enc_none'|lang}</option>
	</select>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}<label for="smtpPort">{'mail_port'|lang}</label>{/capture}{capture assign="rowField"}<input type="text" class="input_text_small" name="smtpPort" id="smtpPort" value="{$smtpPort}" inputmode="numeric" autocomplete="off" />{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}<label for="smtpUser">{'mail_user'|lang}</label>{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="smtpUser" id="smtpUser" value="{$smtpUser}" spellcheck="false" autocomplete="off" /><br /><small>{'mail_user_help'|lang}</small>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}<label for="smtpPassword">{'mail_password'|lang}</label>{/capture}{capture assign="rowField"}<input type="password" class="input_text_large" name="smtpPassword" id="smtpPassword" value="" autocomplete="new-password" spellcheck="false" placeholder="{if $hasSmtpPassword}{'mail_password_saved'|lang}{/if}" />
	{if $hasSmtpPassword}<br /><label><input type="checkbox" name="clear_smtpPassword" value="1" /> {'mail_password_clear'|lang}</label>{/if}
	<br /><small>{'mail_password_help'|lang}</small>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}<label for="mailFromAddress">{'mail_from'|lang}</label>{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="mailFromAddress" id="mailFromAddress" value="{$mailFromAddress}" spellcheck="false" autocomplete="off" /><br /><small>{'mail_from_help'|lang} {$adminEmail}. {'mail_from_help2'|lang}</small>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" /> <input type="submit" class="button" name="sendTest" value="{'mail_save_test'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

<div class="title_h_2">
<h2>{'mail_templates_title'|lang}</h2>
</div>
{* Messages et e-mails : modifier, s'envoyer un essai, supprimer ceux créés par l'administrateur *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="settingEmail_th_email Management" listCols="col1-1 col2-2"}
{foreach from=$emails value=email}
<tr class="line{cycle values='1,2'}">
	<td>{$email.userText}</td>
	<td><a href="{"/admin/setting/editEmail/$email.messageId"|url}" class="link_green">{'link_edit'|lang}</a>
	| <a onclick="return $.confirmLinkClick('{'Do you really want send test email?'|lang}', this.href)" href="{"/admin/setting/sendTestEmail/$email.messageId"|url}" class="link_green">{'settingEmail_test'|lang}</a>
	{if $email.userDefined}| <a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/setting/deleteEmail/$email.messageId"|url}" class="link_red">{'link_delete'|lang}</a>{/if}
	</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

<div class="title_h_2">
<h2>{'settingEmail_add_email'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/setting/saveNewEmail'|url}" method="post" id="newEmailForm">
<table class="table2" cellspacing="1">
<col class="col5-1" /><col class="col5-2" />
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="userText" value="" />{/capture}
{include file='includes/row.tpl' rowKey="settingEmail_name"}
{capture assign="rowField"}<input type="text" class="input_text_medium" name="title" value="" />{/capture}
{include file='includes/row.tpl' rowKey="settingEmail_subject"}
{capture assign="rowField"}{include file='setting/autocodes.tpl'}<textarea class="textarea_extra_large" name="description" cols="50" rows="5"></textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingEmail_text"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
