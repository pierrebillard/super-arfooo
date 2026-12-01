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

{* Connexion avec Google ou Facebook (1.5.0) : un bouton par application réglée dans l'administration *}
{if $socialMessageKey}<p class="auth-social-msg" role="alert">{$socialMessageKey|t}</p>{/if}
{if $socialProviders}
<section class="auth-social" aria-label="{'social_intro'|lang}">
<p class="auth-social-intro">{'social_intro'|lang}</p>
<div class="auth-social-buttons">
{foreach from=$socialProviders value=provider}
{if $provider == 'google'}
<a class="social-btn social-btn--google" href="{'/webmaster/socialLogin/google'|url}" rel="nofollow"><img src="{'/templates/arfooo/images/social/google-g.png'|resurl}" width="20" height="20" alt="" /><span>{'social_google'|lang}</span></a>
{else}
<a class="social-btn social-btn--facebook" href="{'/webmaster/socialLogin/facebook'|url}" rel="nofollow"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path fill="#fff" d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg><span>{'social_facebook'|lang}</span></a>
{/if}
{/foreach}
</div>
<p class="auth-social-note">{'social_note'|lang} <a href="{'/info/useCondition'|url}#connexion-sociale">{'infoUseCondition_social_title'|lang}</a></p>
<p class="auth-social-or"><span>{'social_or_email'|lang}</span></p>
</section>
{/if}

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
