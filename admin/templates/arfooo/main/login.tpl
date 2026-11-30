{capture assign="title"}{'mainLogIn_html_title'|lang}{/capture}
{include file='includes/loginTop.tpl'}

{* Connexion de l'administrateur : identifiant et mot de passe, message si le dernier essai a échoué.
   Carte centrée, champs sur toute sa largeur (styles « login-form » de stylecss/style.css) *}
<div class="column_in_table_login login-card">
{if !empty($loginError)}
<div class="login_error" role="alert">
<strong>{if !empty($loginLockedMinutes)}{'login_locked'|lang} {$loginLockedMinutes} {'login_locked_minutes'|lang}{else}{'mainLogIn_error'|lang}{/if}</strong>
</div>
{/if}
<form action="{'/admin/main/login'|url}" method="post" class="login-form">
<label class="text_login" for="loginInput">{'mainLogIn_login'|lang}</label>
<input type="text" class="input_text_login" name="login" value="" id="loginInput" autocomplete="username" autofocus />
<label class="text_login" for="passwordInput">{'mainLogIn_pass'|lang}</label>
<input type="password" class="input_text_login" name="password" value="" id="passwordInput" autocomplete="current-password" />
<input type="submit" class="input_button_login" value="{'mainLogIn_button_login'|lang}" />
<p class="login-form__more"><a href="{'/admin/main/lostPassword'|url}" rel="nofollow" class="link_pass_forg">{'mainLogIn_forgot_pass'|lang}</a></p>
</form>
</div>

{include file='includes/footerLogin.tpl'}
