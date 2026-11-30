{* Espace webmaster : connexion à gauche, création de compte à droite (javascript/webmaster/loginOnLoad.js).
   La création de compte part en arrière-plan ; le lien « mot de passe oublié » ouvre une fenêtre. *}
{capture assign="headData"}{include file="includes/headForm.tpl" formScript="webmaster/loginOnLoad.js" formPopup=1}{/capture}
{capture assign="metaDescription"}{'webmasterLogIn_meta_description'|lang}{/capture}
{* Page de connexion : rien à indexer *}
{assign var="metaRobots" value="noindex, follow"}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/login'|url}" class="link_showarbo">{'webmasterLogIn_arbo'|lang}</a>{/capture}
{assign var="bodyClass" value="page-wide"}
{include file="includes/pageTop.tpl" title="{'webmasterLogIn_html_title'|lang}"}

<div class="auth-grid">

<section class="auth-card">
<form id="webmasterLoginForm" action="{'/webmaster/login'|url}" method="post">
<div class="title_h">
<h1>{'webmasterLogIn_h1'|lang}</h1>
</div>
<fieldset class="column_in">
{capture assign="rowField"}{'webmasterLogIn_desc'|lang} {if !empty($loginLockedMinutes)}<br/><b>{'login_locked'|lang} {$loginLockedMinutes} {'login_locked_minutes'|lang}</b>{elseif !empty($loginError)}<br/><b>{'webmasterLogIn_wrong'|lang}</b>{/if}{/capture}
{include file="includes/formRow.tpl"}

{capture assign="rowField"}<input type="email" class="input_text_large" name="email" id="loginEmail" value="" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLogIn_email" rowFor="loginEmail" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="password" id="loginPassword" value="" autocomplete="current-password" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLogIn_pass" rowFor="loginPassword" rowStar=1}

{capture assign="rowField"}<label class="check-inline"><input type="checkbox" name="rememberMe" value="1" /> {'webmasterLogIn_remember'|lang}</label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="{'/webmaster/lostPassword'|url}" title="{'webmasterLogIn_forgot_pass'|lang}" class="link_small_underline" id="lostPasswordLink">{'webmasterLogIn_forgot_pass'|lang}</a>{/capture}
{include file="includes/formRow.tpl"}

{capture assign="rowField"}<input type="submit" class="button" value="{'webmasterLogIn_button_login'|lang}" />{/capture}
{include file="includes/formRow.tpl"}
</fieldset>
</form>
</section>

<section class="auth-card auth-card--new">
<form action="{'/webmaster/register'|url}" method="post" id="registerForm">
<div class="title_h">
<h2 class="login-second-title">{'webmasterLogIn_new_create'|lang}</h2>
</div>
{* #registerLayer se replie une fois le compte créé *}
<fieldset class="column_in" id="registerLayer">
{capture assign="rowField"}{'webmasterLogIn_desc2'|lang}{/capture}
{include file="includes/formRow.tpl"}

{capture assign="rowField"}<input type="email" class="input_text_large" name="email" id="registerEmail" value="" autocomplete="email" />
<span id="indicatorWhetherEmailIsBusy" class="text_red"></span>{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLogIn_email" rowFor="registerEmail" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="password" id="registerPassword" value="" autocomplete="new-password" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLogIn_pass" rowFor="registerPassword" rowStar=1}

{capture assign="rowField"}<input type="password" class="input_text_large" name="passwordConfirmation" id="registerPasswordAgain" value="" autocomplete="new-password" />{/capture}
{include file="includes/formRow.tpl" rowKey="webmasterLogIn_repeat_pass" rowFor="registerPasswordAgain" rowStar=1}

{if $setting.newsletterEnabled}
{capture assign="rowField"}<label class="check-inline"><input type="checkbox" name="newsletterEnabled" value="1" /> {'webmasterLogIn_subscribe_news'|lang}</label>{/capture}
{include file="includes/formRow.tpl"}
{/if}

<div class="antiSpam"></div>

{capture assign="rowField"}<input type="submit" class="button" value="{'webmasterLogIn_button_registration'|lang}" />{/capture}
{include file="includes/formRow.tpl"}
</fieldset>
</form>
</section>

</div>

{include file="includes/footer.tpl"}
