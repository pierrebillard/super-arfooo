{* Connexion avec Google et Facebook (1.5.0) : adresses à recopier, pas-à-pas, identifiants des deux applications *}
{include file='includes/header.tpl' page="setting" title="{'social_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftSettings.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; {'social_title'|lang}
</div>

<div class="title_h_1">
<h1>{'social_title'|lang}</h1>
</div>

{if $result == 'saved'}<div class="column_in_good_version"><strong>{'social_saved'|lang}</strong></div>
{elseif $result == 'token'}<div class="column_in_bad_version"><strong>{'social_token'|lang}</strong></div>{/if}
{if !$registrationEnabled}<div class="column_in_bad_version"><strong>{'social_registration_off'|lang}</strong></div>{/if}

<div class="column_in">
<p>{'social_intro'|lang}</p>
</div>

<ul class="antispam-state">
  <li class="{if $providers.google.active}is-on{else}is-off{/if}"><strong>{'social_google_title'|lang}{'punct_colon'|lang}</strong> {if $providers.google.active}{'social_state_on'|lang}{else}{'social_state_off'|lang}{/if}</li>
  <li class="{if $providers.facebook.active}is-on{else}is-off{/if}"><strong>{'social_facebook_title'|lang}{'punct_colon'|lang}</strong> {if $providers.facebook.active}{'social_state_on'|lang}{else}{'social_state_off'|lang}{/if}</li>
</ul>

<div class="title_h_2">
<h2>{'social_copy_title'|lang}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr><td>{'social_home'|lang}</td><td><code class="antispam-copy">{$homeUrl}</code></td></tr>
<tr><td>{'social_domain'|lang}</td><td><code class="antispam-copy">{$domain}</code></td></tr>
<tr><td>{'social_privacy'|lang}</td><td><code class="antispam-copy">{$privacyUrl}</code></td></tr>
<tr><td>{'social_deletion'|lang}</td><td><code class="antispam-copy">{$deletionUrl}</code></td></tr>
<tr><td>{'social_icon'|lang}</td><td>{if $iconUrl}<a href="{$iconUrl}" target="_blank" rel="noopener">{$iconUrl}</a><br />{/if}<small>{'social_icon_help'|lang}</small></td></tr>
</tbody>
</table>
</div>

<form action="{'/admin/setting/saveSocialLogin'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />

<div class="title_h_2" id="google">
<h2>{'social_google_title'|lang}</h2>
</div>
<div class="column_in">
<ol class="antispam-steps">
  <li>{'social_google_step1'|lang}</li>
  <li>{'social_google_step2'|lang}</li>
  <li>{'social_google_step3'|lang}</li>
  <li>{'social_google_step4'|lang}</li>
  <li>{'social_google_step5'|lang} <code class="antispam-copy">{$providers.google.redirectUri}</code></li>
  <li>{'social_google_step6'|lang}</li>
</ol>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'social_google_id'|lang}</td>
  <td><input type="text" class="input_text_large" name="googleClientId" value="{$providers.google.id}" autocomplete="off" spellcheck="false" placeholder="123456789012-abc.apps.googleusercontent.com" /></td>
</tr>
<tr>
  <td>{'social_google_secret'|lang}</td>
  <td><input type="password" class="input_text_large" name="googleClientSecret" value="" autocomplete="new-password" spellcheck="false" placeholder="{if $providers.google.hasSecret}{'social_secret_saved'|lang}{else}GOCSPX-...{/if}" />
  {if $providers.google.hasSecret}<br /><label><input type="checkbox" name="clear_googleClientSecret" value="1" /> {'social_secret_clear'|lang}</label>{/if}</td>
</tr>
{if $providers.google.active}
<tr><td></td><td><a href="{$providers.google.tryUrl}" target="_blank" rel="noopener">{'social_try'|lang}</a> <small>{'social_try_help'|lang}</small></td></tr>
{/if}
<tr><td></td><td><input type="submit" class="button" value="{'social_save'|lang}" /></td></tr>
</tbody>
</table>
</div>

<div class="title_h_2" id="facebook">
<h2>{'social_facebook_title'|lang}</h2>
</div>
<div class="column_in">
<ol class="antispam-steps">
  <li>{'social_facebook_step1'|lang}</li>
  <li>{'social_facebook_step2'|lang}</li>
  <li>{'social_facebook_step3'|lang} <code class="antispam-copy">{$providers.facebook.redirectUri}</code></li>
  <li>{'social_facebook_step4'|lang}</li>
  <li>{'social_facebook_step5'|lang}</li>
  <li>{'social_facebook_step6'|lang}</li>
</ol>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'social_facebook_id'|lang}</td>
  <td><input type="text" class="input_text_large" name="facebookAppId" value="{$providers.facebook.id}" autocomplete="off" spellcheck="false" inputmode="numeric" placeholder="1234567890123456" /></td>
</tr>
<tr>
  <td>{'social_facebook_secret'|lang}</td>
  <td><input type="password" class="input_text_large" name="facebookAppSecret" value="" autocomplete="new-password" spellcheck="false" placeholder="{if $providers.facebook.hasSecret}{'social_secret_saved'|lang}{else}0123456789abcdef...{/if}" />
  {if $providers.facebook.hasSecret}<br /><label><input type="checkbox" name="clear_facebookAppSecret" value="1" /> {'social_secret_clear'|lang}</label>{/if}</td>
</tr>
{if $providers.facebook.active}
<tr><td></td><td><a href="{$providers.facebook.tryUrl}" target="_blank" rel="noopener">{'social_try'|lang}</a> <small>{'social_try_help'|lang}</small></td></tr>
{/if}
<tr><td></td><td><input type="submit" class="button" value="{'social_save'|lang}" /></td></tr>
</tbody>
</table>
</div>

</form>

{include file='includes/footer.tpl'}
