{include file="includes/header.tpl" title="{'webmasterStats_html_title'|lang}" metaDescription="{'webmasterStats_html_title'|lang}" metaRobots="noindex, nofollow" bodyClass="page-wide"}

<nav class="show_arbo" aria-label="{'includes_breadcrumb'|lang}">
<a href="{$setting.siteHomeUrl}" class="link_showarbo">{'show_arbo_directory'|lang}</a> &gt;
<a href="{'/webmaster/manage'|url}" class="link_showarbo">{'webmasterManage_arbo'|lang}</a> &gt;
{'webmasterStats_arbo'|lang}
</nav>

<div class="wm-page">

<header class="wm-head">
  <p class="wm-kicker">{'webmasterStats_kicker'|lang}</p>
  <h1>{$site.siteTitle}</h1>
  <p class="wm-head-links">
    {if $isValidated}<a href="{$detailsUrl}">{'webmasterStats_see_listing'|lang}</a> ·{/if}
    <a href="{"/webmaster/editSite/$site.siteId"|url}">{'webmasterManage_edit'|lang}</a>
    {if $featured} · <span class="wm-tag wm-tag-featured">{'offer_featured_badge'|lang}</span>{/if}
  </p>
</header>

{if !$isValidated}
<p class="wm-note">{'webmasterStats_not_validated'|lang}</p>
{/if}

<section class="wm-kpis" aria-label="{'webmasterStats_last30'|lang}">
  <h2 class="wm-h2">{'webmasterStats_last30'|lang}</h2>
  <div class="wm-kpi-grid">
    <div class="wm-kpi">
      <span class="wm-kpi-num">{$stats30.views}</span>
      <span class="wm-kpi-label"><i class="wm-dot wm-dot-views"></i>{'webmasterStats_views'|lang}</span>
      <span class="wm-kpi-help">{'webmasterStats_views_help'|lang}</span>
    </div>
    <div class="wm-kpi">
      <span class="wm-kpi-num">{$stats30.clicks}</span>
      <span class="wm-kpi-label"><i class="wm-dot wm-dot-clicks"></i>{'webmasterStats_clicks'|lang}</span>
      <span class="wm-kpi-help">{'webmasterStats_clicks_help'|lang}</span>
    </div>
    <div class="wm-kpi">
      <span class="wm-kpi-num">{$stats30.referrals}</span>
      <span class="wm-kpi-label"><i class="wm-dot wm-dot-referrals"></i>{'webmasterStats_referrals'|lang}</span>
      <span class="wm-kpi-help">{'webmasterStats_referrals_help'|lang}</span>
    </div>
  </div>
  <p class="wm-alltime">{'webmasterStats_alltime'|lang}{'punct_colon'|lang}{'webmasterStats_views'|lang} {$statsAll.views} · {'webmasterStats_clicks'|lang} {$statsAll.clicks} · {'webmasterStats_referrals'|lang} {$statsAll.referrals}</p>
</section>

<section class="wm-months">
  <h2 class="wm-h2">{'webmasterStats_12months'|lang}</h2>
  <div class="wm-chart" role="img" aria-label="{'webmasterStats_chart_label'|lang}">
    {foreach from=$months value=m}
    <div class="wm-chart-col" title="{$m.label}{'punct_colon'|lang}{$m.views} / {$m.clicks} / {$m.referrals}">
      <div class="wm-chart-bars">
        <span class="wm-bar wm-bar-views" style="height: {$m.viewsPct}%"></span>
        <span class="wm-bar wm-bar-clicks" style="height: {$m.clicksPct}%"></span>
        <span class="wm-bar wm-bar-referrals" style="height: {$m.referralsPct}%"></span>
      </div>
      <span class="wm-chart-label">{$m.short}</span>
    </div>
    {/foreach}
  </div>
  <p class="wm-legend">
    <span><i class="wm-dot wm-dot-views"></i>{'webmasterStats_views'|lang}</span>
    <span><i class="wm-dot wm-dot-clicks"></i>{'webmasterStats_clicks'|lang}</span>
    <span><i class="wm-dot wm-dot-referrals"></i>{'webmasterStats_referrals'|lang}</span>
  </p>

  <div class="wm-table-wrap">
  <table class="wm-table">
    <thead><tr><th scope="col">{'webmasterStats_month'|lang}</th><th scope="col">{'webmasterStats_views'|lang}</th><th scope="col">{'webmasterStats_clicks'|lang}</th><th scope="col">{'webmasterStats_referrals'|lang}</th></tr></thead>
    <tbody>
    {foreach from=$months value=m}
      <tr><th scope="row">{$m.label}</th><td>{$m.views}</td><td>{$m.clicks}</td><td>{$m.referrals}</td></tr>
    {/foreach}
    </tbody>
  </table>
  </div>
</section>

<section class="wm-badge" id="badge">
  <h2 class="wm-h2">{'webmasterStats_badge_title'|lang}</h2>
  {if $isValidated}
  <p>{'webmasterStats_badge_intro'|lang}</p>
  <div class="wm-badge-grid">
    <div class="wm-badge-item">
      <div class="wm-badge-preview wm-badge-preview-light"><img src="{$badgeUrl}" width="200" height="44" alt=""></div>
      <label for="badgeCodeLight">{'webmasterStats_badge_light'|lang}</label>
      <textarea id="badgeCodeLight" class="wm-code" rows="3" readonly>{$badgeCode}</textarea>
      <button type="button" class="btn btn-ghost wm-copy" data-done="{'webmasterStats_copied'|lang}" data-target="badgeCodeLight">{'webmasterStats_copy'|lang}</button>
    </div>
    <div class="wm-badge-item">
      <div class="wm-badge-preview wm-badge-preview-dark"><img src="{$badgeUrl}?theme=dark" width="200" height="44" alt=""></div>
      <label for="badgeCodeDark">{'webmasterStats_badge_dark'|lang}</label>
      <textarea id="badgeCodeDark" class="wm-code" rows="3" readonly>{$badgeCodeDark}</textarea>
      <button type="button" class="btn btn-ghost wm-copy" data-done="{'webmasterStats_copied'|lang}" data-target="badgeCodeDark">{'webmasterStats_copy'|lang}</button>
    </div>
  </div>
  <p class="wm-help">{'webmasterStats_badge_why'|lang}</p>
  {else}
  <p class="wm-note">{'webmasterStats_badge_after_validation'|lang}</p>
  {/if}
</section>

</div>

<script>
{literal}
(function () {
  var buttons = document.querySelectorAll('.wm-copy');
  for (var i = 0; i < buttons.length; i++) {
    buttons[i].addEventListener('click', function () {
      var btn = this, field = document.getElementById(btn.getAttribute('data-target'));
      var label = btn.textContent;
      var done = function () { btn.textContent = btn.getAttribute('data-done') || '✓'; setTimeout(function () { btn.textContent = label; }, 1800); };
      field.select();
      if (navigator.clipboard) {
        navigator.clipboard.writeText(field.value).then(done, function () { document.execCommand('copy'); done(); });
      } else {
        document.execCommand('copy'); done();
      }
    });
  }
}());
{/literal}
</script>

{include file="includes/footer.tpl"}
