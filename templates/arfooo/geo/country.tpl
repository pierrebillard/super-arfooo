{if $pageNavigation.currentPage > 1}
   {assign var="pageTitle" value=$title|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
{else}
   {assign var="pageTitle" value=$title}
{/if}

{include file="includes/header.tpl" title=$pageTitle metaDescription=$metaDescription includeSearchEngine=true}

{assign var="countryCodeLower" value=$country.code|lower}
<nav class="show_arbo" aria-label="{'includes_breadcrumb'|lang}">
<a href="{$setting.siteRootUrl}" class="link_showarbo">{'show_arbo_directory'|lang}</a> &gt;
<a href="{'/geo/index'|url}" class="link_showarbo">{'geo_navigation_title'|lang}</a> &gt;
<a href="{'/geo/country/'|cat:$countryCodeLower|url}" class="link_showarbo"><span class="geo-country-name" data-code="{$country.code}">{$country.nameLocal}</span></a>
</nav>

<div class="title_h_1">
<h1><span class="geo-country-name" data-code="{$country.code}">{$country.nameLocal}</span></h1>
</div>

{if !empty($franceMap)}
{* La liste des régions suit déjà, avec leurs départements : la carte s'affiche seule *}
{assign var="franceMapNoList" value="1"}
<div class="geo-map-section column_in">
{include file="geo/franceMap.tpl"}
</div>
{/if}

{if $regionsData|@count > 0}
<div class="geo-regions-section column_in">
<h2 class="geo-section-title">{'geo_regions_title'|lang}</h2>

<div class="geo-regions-grid">
{foreach from=$regionsData item=rd}
<div class="geo-region-card">
    <h3 class="geo-region-name">{$rd.region.name}</h3>
    <span class="geo-region-count">{$rd.siteCount} {'geo_sites_count'|lang}</span>

    {if $rd.departments|@count > 0}
    <div class="geo-departments-list">
    {foreach from=$rd.departments item=dept}
        {assign var="deptSlug" value=$dept.name|strtoascii}
        {assign var="deptId" value=$dept.regionId}
        {assign var="deptUrl" value='/geo/region/'|cat:$deptId|cat:'/'|cat:$deptSlug}
        <a href="{$deptUrl|url}" class="geo-dept-link" title="{$dept.name}">
            {$dept.code} - {$dept.name}
        </a>
    {/foreach}
    </div>
    {else}
    {assign var="regionSlug" value=$rd.region.name|strtoascii}
    {assign var="regionId" value=$rd.region.regionId}
    {assign var="regionUrl" value='/geo/region/'|cat:$regionId|cat:'/'|cat:$regionSlug}
    <a href="{$regionUrl|url}" class="geo-region-link">
        {'geo_view_sites'|lang} &rarr;
    </a>
    {/if}
</div>
{/foreach}
</div>
</div>
{/if}

{if $totalSites > 0}
<div class="title_h">
<h2>{'geo_sites_in'|lang} <span class="geo-country-name" data-code="{$country.code}">{$country.nameLocal}</span> ({$totalSites})</h2>
</div>

{include file="site/item.tpl" sites=$sites}
{/if}

<script>
{literal}
(function() {
  if (typeof Intl === 'undefined' || !Intl.DisplayNames) return;
  var lang = document.documentElement.lang || 'fr';
  var displayNames;
  try { displayNames = new Intl.DisplayNames([lang], { type: 'region' }); }
  catch(e) { return; }
  document.querySelectorAll('.geo-country-name[data-code]').forEach(function(el) {
    try {
      var name = displayNames.of(el.dataset.code.toUpperCase());
      if (name) el.textContent = name;
    } catch(e) {}
  });
}());
{/literal}
</script>

{include file="includes/footer.tpl"}
