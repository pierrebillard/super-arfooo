{include file='includes/header.tpl' page="setting" title="{'appearance_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftSettings.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; {'appearance_title'|lang}
</div>

<div class="title_h_1">
<h1>{'appearance_title'|lang}</h1>
</div>

{if $themeApplied}<div class="column_in_good_version"><strong>{'appearance_theme_applied'|lang}</strong> <a href="{$setting.siteRootUrl}" target="_blank" rel="noopener">{'appearance_see_site'|lang}</a></div>
{elseif $saved}<div class="column_in_good_version"><strong>{'appearance_saved'|lang}</strong> <a href="{$setting.siteRootUrl}" target="_blank" rel="noopener">{'appearance_see_site'|lang}</a></div>{/if}
{if $uploadError}<div class="column_in_bad_version"><strong>{$uploadError}</strong></div>{/if}

<form action="{'/admin/setting/saveAppearance'|url}" method="post" enctype="multipart/form-data">

<div class="title_h_2">
<h2>{'appearance_section_themes'|lang}</h2>
</div>
<p class="appearance-lead">{'appearance_themes_intro'|lang}</p>

<div class="theme-grid">
{foreach from=$themes value=t}
<div class="theme-card{if $t.current} is-current{/if}">
  <div class="theme-preview" aria-hidden="true" style="--tp-paper:{$t.p.paper};--tp-paper2:{$t.p.paper2};--tp-ink:{$t.p.ink};--tp-ink2:{$t.p.ink2};--tp-line:{$t.p.line};--tp-accent:{$t.p.accent};--tp-cta:{$t.p.cta};--tp-on:{$t.p.onAccent};--tp-hbg:{$t.p.headerBg};--tp-hink:{$t.p.headerInk};--tp-hline:{$t.p.headerLine};--tp-font:{$t.p.font};--tp-r:{$t.p.radius}px">
    <div class="tp-header">
      <span class="tp-mark"></span><span class="tp-brand">{$t.name}</span>
      <span class="tp-nav"></span><span class="tp-nav"></span>
      <span class="tp-cta"></span>
    </div>
    <div class="tp-body">
      <div class="tp-text">
        <div class="tp-title">Aa</div>
        <div class="tp-line"></div>
        <div class="tp-line tp-short"></div>
        <div class="tp-actions"><span class="tp-btn"></span><span class="tp-ghost"></span></div>
      </div>
      {if $t.p.hero}<img class="tp-hero" src="{$t.heroUrl}" alt="" />{/if}
    </div>
    <div class="tp-cards"><span></span><span></span><span></span></div>
  </div>
  <div class="theme-meta">
    <h3>{$t.name}</h3>
    <p>{$t.desc}</p>
  </div>
  {if $t.current}
  <span class="theme-current">{'appearance_current'|lang}</span>
  {else}
  <button type="submit" class="button theme-apply" name="applyTheme" value="{$t.id}">{'appearance_apply'|lang}</button>
  {/if}
</div>
{/foreach}
</div>
</form>

<form action="{'/admin/setting/saveAppearance'|url}" method="post" enctype="multipart/form-data">

<div class="title_h_2">
<h2>{'appearance_section_tweaks'|lang}</h2>
</div>
<p class="appearance-lead">{'appearance_intro'|lang}</p>

<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'appearance_accent'|lang}</td>
  <td><label class="inline-check"><input type="checkbox" name="useAccent" value="1"{if $appearance.appearanceAccent} checked="checked"{/if} /> {'appearance_custom_color'|lang}</label>
  <input type="color" name="appearanceAccent" value="{if $appearance.appearanceAccent}{$appearance.appearanceAccent}{else}#dc3626{/if}" />
  <br /><small>{'appearance_accent_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_accent_dark'|lang}</td>
  <td><label class="inline-check"><input type="checkbox" name="useAccentDark" value="1"{if $appearance.appearanceAccentDark} checked="checked"{/if} /> {'appearance_custom_color'|lang}</label>
  <input type="color" name="appearanceAccentDark" value="{if $appearance.appearanceAccentDark}{$appearance.appearanceAccentDark}{else}#ff6b57{/if}" />
  <br /><small>{'appearance_accent_dark_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_header'|lang}</td>
  <td><div class="choice-row">
    <label class="choice"><input type="radio" name="appearanceHeader" value="light"{if $headerStyle == 'light'} checked="checked"{/if} /> <span class="choice-swatch choice-swatch--light"></span> {'appearance_header_light'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceHeader" value="ink"{if $headerStyle == 'ink'} checked="checked"{/if} /> <span class="choice-swatch choice-swatch--ink"></span> {'appearance_header_ink'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceHeader" value="accent"{if $headerStyle == 'accent'} checked="checked"{/if} /> <span class="choice-swatch choice-swatch--accent"></span> {'appearance_header_accent'|lang}</label>
  </div>
  <small>{'appearance_header_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_mode'|lang}</td>
  <td><div class="choice-row">
    <label class="choice"><input type="radio" name="appearanceMode" value=""{if $modeValue == ''} checked="checked"{/if} /> {'appearance_mode_theme'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceMode" value="light"{if $modeValue == 'light'} checked="checked"{/if} /> {'appearance_mode_light'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceMode" value="dark"{if $modeValue == 'dark'} checked="checked"{/if} /> {'appearance_mode_dark'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceMode" value="auto"{if $modeValue == 'auto'} checked="checked"{/if} /> {'appearance_mode_auto'|lang}</label>
  </div>
  <small>{'appearance_mode_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_font'|lang}</td>
  <td><select name="appearanceFont">
    <option value="">{'appearance_font_theme'|lang}</option>
    <option value="rounded"{if $appearance.appearanceFont == 'rounded'} selected="selected"{/if}>{'appearance_font_rounded'|lang}</option>
    <option value="serif"{if $appearance.appearanceFont == 'serif'} selected="selected"{/if}>{'appearance_font_serif'|lang}</option>
    <option value="humanist"{if $appearance.appearanceFont == 'humanist'} selected="selected"{/if}>{'appearance_font_humanist'|lang}</option>
    <option value="mono"{if $appearance.appearanceFont == 'mono'} selected="selected"{/if}>{'appearance_font_mono'|lang}</option>
  </select><br /><small>{'appearance_font_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_radius'|lang}</td>
  <td><select name="appearanceRadius">
    <option value="">{'appearance_radius_default'|lang}</option>
    <option value="square"{if $appearance.appearanceRadius == 'square'} selected="selected"{/if}>{'appearance_radius_square'|lang}</option>
    <option value="round"{if $appearance.appearanceRadius == 'round'} selected="selected"{/if}>{'appearance_radius_round'|lang}</option>
  </select></td>
</tr>
</tbody>
</table>
</div>

<div class="title_h_2">
<h2>{'appearance_section_identity'|lang}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'appearance_brand'|lang}</td>
  <td><input type="text" class="input_text_medium" name="appearanceBrandA" value="{$appearance.appearanceBrandA}" maxlength="40" placeholder="super" />
  <input type="text" class="input_text_medium" name="appearanceBrandB" value="{$appearance.appearanceBrandB}" maxlength="40" placeholder="arfooo" />
  <br /><small>{'appearance_brand_help'|lang}</small></td>
</tr>
{foreach from=$appearanceImages key=k value=src}
<tr>
  <td>{if $k == 'appearanceLogo'}{'appearance_logo'|lang}{elseif $k == 'appearanceFavicon'}{'appearance_favicon'|lang}{elseif $k == 'appearanceHeroImage'}{'appearance_hero'|lang}{elseif $k == 'appearanceEmptyImage'}{'appearance_empty'|lang}{else}{'appearance_404'|lang}{/if}</td>
  <td>{if $src}<img src="{$src}" alt="" class="appearance-thumb" />
  <label class="inline-check"><input type="checkbox" name="remove_{$k}" value="1" /> {'appearance_remove'|lang}</label><br />{/if}
  <input type="file" name="{$k}" accept="image/png,image/jpeg,image/webp,image/gif" />
  <br /><small>{if $k == 'appearanceLogo'}{'appearance_logo_help'|lang}{elseif $k == 'appearanceFavicon'}{'appearance_favicon_help'|lang}{elseif $k == 'appearanceHeroImage'}{'appearance_hero_help'|lang}{else}{'appearance_image_help'|lang}{/if}</small></td>
</tr>
{/foreach}
</tbody>
</table>
</div>

<div class="title_h_2">
<h2 id="masthead">{'appearance_section_masthead'|lang}</h2>
</div>
<p class="appearance-lead">{'appearance_masthead_intro'|lang}</p>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{foreach from=$mastheadImages key=k value=src}
<tr>
  <td>{if $k == 'appearanceMastheadImage'}{'appearance_masthead_image'|lang}{else}{'appearance_masthead_small'|lang}{/if}</td>
  <td>{if $src}<img src="{$src}" alt="" class="appearance-thumb appearance-thumb--wide" />
  <label class="inline-check"><input type="checkbox" name="remove_{$k}" value="1" /> {'appearance_remove'|lang}</label><br />{/if}
  <input type="file" name="{$k}" accept="image/png,image/jpeg,image/webp,image/gif" />
  <br /><small>{if $k == 'appearanceMastheadImage'}{'appearance_masthead_image_help'|lang}{else}{'appearance_masthead_small_help'|lang}{/if}</small></td>
</tr>
{/foreach}
<tr>
  <td>{'appearance_masthead_fit'|lang}</td>
  <td><div class="choice-row">
    <label class="choice"><input type="radio" name="appearanceMastheadFit" value="cover"{if $masthead.fit == 'cover'} checked="checked"{/if} /> {'appearance_masthead_fit_cover'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceMastheadFit" value="whole"{if $masthead.fit == 'whole'} checked="checked"{/if} /> {'appearance_masthead_fit_whole'|lang}</label>
  </div>
  <small>{'appearance_masthead_fit_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_masthead_focus'|lang}</td>
  <td><select name="appearanceMastheadFocus">
    <option value="center"{if $masthead.focus == 'center'} selected="selected"{/if}>{'appearance_masthead_focus_center'|lang}</option>
    <option value="left"{if $masthead.focus == 'left'} selected="selected"{/if}>{'appearance_masthead_focus_left'|lang}</option>
    <option value="right"{if $masthead.focus == 'right'} selected="selected"{/if}>{'appearance_masthead_focus_right'|lang}</option>
    <option value="top"{if $masthead.focus == 'top'} selected="selected"{/if}>{'appearance_masthead_focus_top'|lang}</option>
    <option value="bottom"{if $masthead.focus == 'bottom'} selected="selected"{/if}>{'appearance_masthead_focus_bottom'|lang}</option>
  </select><br /><small>{'appearance_masthead_focus_help'|lang}</small></td>
</tr>
<tr>
  <td>{'appearance_masthead_place'|lang}</td>
  <td><div class="choice-row">
    <label class="choice"><input type="radio" name="appearanceMastheadPlace" value="top"{if $masthead.place == 'top'} checked="checked"{/if} /> {'appearance_masthead_place_top'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceMastheadPlace" value="under"{if $masthead.place == 'under'} checked="checked"{/if} /> {'appearance_masthead_place_under'|lang}</label>
  </div></td>
</tr>
<tr>
  <td>{'appearance_masthead_scope'|lang}</td>
  <td><div class="choice-row">
    <label class="choice"><input type="radio" name="appearanceMastheadScope" value="all"{if $masthead.scope == 'all'} checked="checked"{/if} /> {'appearance_masthead_scope_all'|lang}</label>
    <label class="choice"><input type="radio" name="appearanceMastheadScope" value="home"{if $masthead.scope == 'home'} checked="checked"{/if} /> {'appearance_masthead_scope_home'|lang}</label>
  </div></td>
</tr>
</tbody>
</table>
</div>

<div class="title_h_2">
<h2>{'appearance_section_css'|lang}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
<tr>
  <td>{'appearance_css'|lang}</td>
  <td><textarea name="appearanceCustomCss" rows="10" cols="70" spellcheck="false" class="code-area">{$appearance.appearanceCustomCss}</textarea>
  <br /><small>{'appearance_css_help'|lang}</small></td>
</tr>
</tbody>
</table>
</div>

<div class="form-actions">
  <input type="submit" class="button" value="{'button_save'|lang}" />
  <label class="inline-check"><input type="checkbox" name="resetAppearance" value="1" id="resetAppearance" data-confirm="{'appearance_reset_confirm'|lang}" /> {'appearance_reset'|lang}</label>
  {* Remise à zéro : effacée seulement après confirmation (le serveur exige resetConfirmed=1, posé ci-dessous) *}
  <input type="hidden" name="resetConfirmed" value="0" />
</div>
</form>
<script>
{literal}
(function () {
    var box = document.getElementById('resetAppearance');
    if (!box || !box.form) { return; }
    box.form.addEventListener('submit', function (e) {
        var confirmed = this.querySelector('input[name="resetConfirmed"]');
        if (!box.checked) { confirmed.value = '0'; return; }
        if (window.confirm(box.getAttribute('data-confirm'))) {
            confirmed.value = '1';
        } else {
            confirmed.value = '0';
            e.preventDefault();
        }
    });
}());
{/literal}
</script>

<div class="column_in">
<p><strong>{'appearance_themes_title'|lang}</strong> {'appearance_themes_help'|lang}</p>
</div>

{include file='includes/footer.tpl'}
