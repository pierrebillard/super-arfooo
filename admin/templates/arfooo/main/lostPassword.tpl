{capture assign="title"}{'lostPassword_html_title'|lang}{/capture}
{include file='includes/loginTop.tpl'}

{* Mot de passe oublié : un lien de réinitialisation part à l'adresse d'un compte administrateur *}
{if !empty($resetState)}<div class="{if $resetState == 'failed'}column_in_bad_version{else}column_in_good_version{/if}" role="status"><strong>{if $resetState == 'failed'}{'lostPassword_failed'|lang}{else}{'lostPassword_sent'|lang}{/if}</strong></div>{/if}
<div class="column_in_table_login">
<form action="{'/admin/main/lostPassword'|url}" method="post">
<table class="table_login" cellspacing="1">
<col class="collogin1" /><col class="collogin2" /><col class="collogin3" />
<tbody>
{capture assign="rowField"}<div id="column_desc_generate_login">{'lostPassword_desc'|lang}</div></td>
	<td>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowField"}<span class="text_login">{'lostPassword_email'|lang}</span><br /><input type="text" class="input_text_login" name="email" value="" /></td>
	<td>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowField"}<input type="submit" class="input_button_generate_login" value="{'lostPassword_button'|lang}" /></td>
	<td>{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footerLogin.tpl'}
