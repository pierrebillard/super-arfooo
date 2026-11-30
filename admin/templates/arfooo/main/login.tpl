{capture assign="title"}{'mainLogIn_html_title'|lang}{/capture}
{include file='includes/loginTop.tpl'}

{* Connexion de l'administrateur : identifiant et mot de passe, message si le dernier essai a échoué *}
<div class="column_in_table_login">
{if !empty($loginError)}
<div class="login_error" role="alert">
<strong>{if !empty($loginLockedMinutes)}{'login_locked'|lang} {$loginLockedMinutes} {'login_locked_minutes'|lang}{else}{'mainLogIn_error'|lang}{/if}</strong>
</div>
{/if}
<form action="{'/admin/main/login'|url}" method="post">
<table class="table_login" cellspacing="1">
<col class="collogin1" /><col class="collogin2" /><col class="collogin3" />
<tbody>
{capture assign="rowField"}<span class="text_login">{'mainLogIn_login'|lang}</span><br /><input type="text" class="input_text_login" name="login" value="" id="loginInput" autofocus /></td>
	<td>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowField"}<span class="text_login">{'mainLogIn_pass'|lang}</span><br /><input type="password" class="input_text_login" name="password" value="" /></td>
	<td>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowField"}<input type="submit" class="input_button_login" value="{'mainLogIn_button_login'|lang}" /> <a href="{'/admin/main/lostPassword'|url}" rel="nofollow" class="link_pass_forg">{'mainLogIn_forgot_pass'|lang}</a></td>
	<td>{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footerLogin.tpl'}
