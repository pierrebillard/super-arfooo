{include file='includes/header.tpl' page="setting" title="{'antispam_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftSettings.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; {'antispam_title'|lang}
</div>

<div class="title_h_1">
<h1>{'antispam_title'|lang}</h1>
</div>

{if $check == 'ok'}<div class="column_in_good_version"><strong>{'antispam_check_ok'|lang}</strong></div>
{elseif $check == 'bad_secret'}<div class="column_in_bad_version"><strong>{'antispam_check_bad_secret'|lang}</strong></div>
{elseif $check == 'unreachable'}<div class="column_in_bad_version"><strong>{'antispam_check_unreachable'|lang}</strong></div>
{elseif $check == 'missing'}<div class="column_in_bad_version"><strong>{'antispam_check_missing'|lang}</strong></div>
{elseif $saved}<div class="column_in_good_version"><strong>{'antispam_saved'|lang}</strong></div>{/if}

<div class="column_in">
<p>{'antispam_intro'|lang}</p>
</div>

<div class="title_h_2">
<h2>{'antispam_state_title'|lang}</h2>
</div>
<ul class="antispam-state">
  <li class="is-on"><strong>{'antispam_state_trap'|lang}</strong> {'antispam_state_trap_desc'|lang}</li>
  {if $turnstileActive}
  <li class="is-on"><strong>{'antispam_state_turnstile_on'|lang}</strong> {'antispam_state_turnstile_on_desc'|lang}</li>
  {else}
  <li class="is-off"><strong>{'antispam_state_turnstile_off'|lang}</strong> {'antispam_state_turnstile_off_desc'|lang}</li>
  {/if}
  {if $blockDisposable}
  <li class="is-on"><strong>{'antispam_state_disposable_on'|lang}</strong> {$disposableCount} {'antispam_state_disposable_on_desc'|lang}</li>
  {else}
  <li class="is-off"><strong>{'antispam_state_disposable_off'|lang}</strong></li>
  {/if}
</ul>

<form action="{'/admin/setting/saveAntispam'|url}" method="post">

<div class="title_h_2" id="turnstile">
<h2>{'antispam_turnstile_title'|lang}</h2>
</div>
<div class="column_in">
<p>{'antispam_turnstile_intro'|lang}</p>
<ol class="antispam-steps">
  <li>{'antispam_step1'|lang}</li>
  <li>{'antispam_step2'|lang}</li>
  <li>{'antispam_step3'|lang}
    <ul>
      <li>{'antispam_step3_name'|lang}</li>
      <li>{'antispam_step3_host'|lang} <code class="antispam-copy">{$host}</code></li>
      <li>{'antispam_step3_mode'|lang}</li>
      <li>{'antispam_step3_rest'|lang}</li>
    </ul>
  </li>
  <li>{'antispam_step4'|lang}</li>
</ol>
</div>

<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'antispam_enable'|lang}</td>
  <td><label><input type="checkbox" name="turnstileEnabled" value="1"{if $turnstileWanted} checked="checked"{/if} /> {'antispam_enable_label'|lang}</label></td>
</tr>
<tr>
  <td>{'antispam_site_key'|lang}</td>
  <td><input type="text" class="input_text_large" name="turnstileSiteKey" value="{$siteKey}" autocomplete="off" spellcheck="false" placeholder="0x4AAAAAAA..." /></td>
</tr>
<tr>
  <td>{'antispam_secret_key'|lang}</td>
  <td><input type="password" class="input_text_large" name="turnstileSecretKey" value="" autocomplete="new-password" spellcheck="false" placeholder="{if $hasSecretKey}{'antispam_secret_saved'|lang}{else}0x4AAAAAAA...{/if}" />
  {if $hasSecretKey}<br /><label><input type="checkbox" name="clear_turnstileSecretKey" value="1" /> {'antispam_secret_clear'|lang}</label>{/if}
  <br /><small>{'antispam_secret_help'|lang}</small></td>
</tr>
{if $turnstileActive}
<tr>
  <td>{'antispam_live_test'|lang}</td>
  <td><div id="antispam-test" data-sitekey="{$siteKey}"></div><p id="antispam-test-result" class="antispam-test-result" role="status" data-ok="{'antispam_live_test_ok'|lang}" data-ko="{'antispam_live_test_ko'|lang}">{'antispam_live_test_running'|lang}</p></td>
</tr>
{/if}
<tr>
  <td></td>
  <td><input type="submit" class="button" value="{'antispam_save'|lang}" /></td>
</tr>
</tbody>
</table>
</div>

<div class="column_in">
<p><small>{'antispam_privacy_note'|lang}</small></p>
<p><small>{'antispam_test_keys'|lang}</small></p>
</div>

<div class="title_h_2" id="disposable">
<h2>{'antispam_disposable_title'|lang}</h2>
</div>
<div class="column_in">
<p>{'antispam_disposable_intro'|lang}</p>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'antispam_disposable_enable'|lang}</td>
  <td><label><input type="checkbox" name="blockDisposableEmails" value="1"{if $blockDisposable} checked="checked"{/if} /> {'antispam_disposable_enable_label'|lang} ({$disposableCount} {'antispam_domains'|lang})</label></td>
</tr>
<tr>
  <td>{'antispam_exceptions'|lang}</td>
  <td><textarea class="textarea_large" name="disposableEmailExceptions" rows="4" cols="40" spellcheck="false">{$exceptions}</textarea>
  <br /><small>{'antispam_exceptions_help'|lang}</small></td>
</tr>
<tr>
  <td></td>
  <td><small>{'antispam_more_domains'|lang} <a href="{'/admin/user/banEmail'|url}">{'menuLeftUsers_ban_email'|lang}</a>.</small></td>
</tr>
<tr>
  <td></td>
  <td><input type="submit" class="button" value="{'antispam_save'|lang}" /></td>
</tr>
</tbody>
</table>
</div>

</form>

{if $turnstileActive}
<script>
{literal}
// Essai en direct de la clé publique sur cette adresse : Cloudflare refuse une clé fausse ou un nom de domaine non déclaré.
window.antispamTestReady = function () {
    var box = document.getElementById("antispam-test");
    var result = document.getElementById("antispam-test-result");
    turnstile.render(box, {
        sitekey: box.getAttribute("data-sitekey"),
        callback: function () { result.textContent = result.getAttribute("data-ok"); result.className = "antispam-test-result is-ok"; },
        "error-callback": function () { result.textContent = result.getAttribute("data-ko"); result.className = "antispam-test-result is-ko"; return true; }
    });
};
{/literal}
</script>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&amp;onload=antispamTestReady" async defer></script>
{/if}

{include file='includes/footer.tpl'}
