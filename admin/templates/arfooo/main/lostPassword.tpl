{capture assign="title"}{'lostPassword_html_title'|lang}{/capture}
{include file='includes/loginTop.tpl'}

{* Mot de passe oublié : un lien de réinitialisation part à l'adresse d'un compte administrateur *}
<div class="column_in_table_login login-card">
{if !empty($resetState)}<div class="{if $resetState == 'failed'}login_error{else}login_ok{/if}" role="status"><strong>{if $resetState == 'failed'}{'lostPassword_failed'|lang}{else}{'lostPassword_sent'|lang}{/if}</strong></div>{/if}
<form action="{'/admin/main/lostPassword'|url}" method="post" class="login-form">
<p class="login-form__intro">{'lostPassword_desc'|lang}</p>
<label class="text_login" for="emailInput">{'lostPassword_email'|lang}</label>
<input type="email" class="input_text_login" name="email" value="" id="emailInput" autocomplete="email" />
<input type="submit" class="input_button_generate_login" value="{'lostPassword_button'|lang}" />
<p class="login-form__more"><a href="{'/admin/main/login'|url}" class="link_pass_forg">{'lostPassword_back'|lang}</a></p>
</form>
</div>

{include file='includes/footerLogin.tpl'}
