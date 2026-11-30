{if $pageNavigation.currentPage > 1}
   {assign var="pageTitle" value=$title|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
{else}
   {assign var="pageTitle" value=$title}
{/if}

{include file="includes/header.tpl" title=$pageTitle metaDescription=$metaDescription includeSearchEngine=true}

{assign var="countryCodeLower" value=$country.code|lower}
{assign var="regionSlug" value=$region.name|strtoascii}
{assign var="regionIdVal" value=$region.regionId}
{assign var="regionUrl" value='/geo/region/'|cat:$regionIdVal|cat:'/'|cat:$regionSlug}

<nav class="show_arbo" aria-label="{'includes_breadcrumb'|lang}">
<a href="{$setting.siteRootUrl}" class="link_showarbo">{'show_arbo_directory'|lang}</a> &gt;
<a href="{'/geo/index'|url}" class="link_showarbo">{'geo_navigation_title'|lang}</a> &gt;
<a href="{'/geo/country/'|cat:$countryCodeLower|url}" class="link_showarbo"><span class="geo-country-name" data-code="{$country.code}">{$country.nameLocal}</span></a> &gt;

{if $parentRegion}
{assign var="parentSlug" value=$parentRegion.name|strtoascii}
{assign var="parentIdVal" value=$parentRegion.regionId}
{assign var="parentUrl" value='/geo/region/'|cat:$parentIdVal|cat:'/'|cat:$parentSlug}
<a href="{$parentUrl|url}" class="link_showarbo">{$parentRegion.name}</a> &gt;
{/if}

<a href="{$regionUrl|url}" class="link_showarbo">{$region.name}</a> &gt;
<a href="#" class="link_showarbo">{$city.name}</a>
</nav>

<div class="title_h_1">
<h1>{$city.name}
{if $city.zipCode} <span class="geo-city-zip">({$city.zipCode})</span>{/if}
</h1>
</div>

<div class="geo-city-info column_in">
<p class="geo-breadcrumb-text">
    {$region.name}{if $parentRegion}, {$parentRegion.name}{/if}, <span class="geo-country-name" data-code="{$country.code}">{$country.nameLocal}</span>
</p>
</div>

{if $totalSites > 0}
<div class="title_h">
<h2>{'geo_sites_in'|lang} {$city.name} ({$totalSites})</h2>
</div>

{include file="site/item.tpl" sites=$sites}
{else}
<div class="column_in">
<p class="geo-no-results">{'geo_no_sites_city'|lang}</p>
</div>
{/if}

{literal}
<script type="application/ld+json">
{/literal}
{ldelim}
    "@context": "https://schema.org",
    "@type": "Place",
    "name": "{$city.name}",
    "address": {ldelim}
        "@type": "PostalAddress",
        "addressLocality": "{$city.name}",
        {if $city.zipCode}"postalCode": "{$city.zipCode}",{/if}
        "addressRegion": "{$region.name}",
        "addressCountry": "{$country.code}"
    {rdelim}
    {if $city.lat && $city.lng}
    ,"geo": {ldelim}
        "@type": "GeoCoordinates",
        "latitude": "{$city.lat}",
        "longitude": "{$city.lng}"
    {rdelim}
    {/if}
{rdelim}
{literal}
</script>
{/literal}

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
