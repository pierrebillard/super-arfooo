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
<a href="{'/geo/country/'|cat:$countryCodeLower|url}" class="link_showarbo">{$country.nameLocal}</a> &gt;

{if $parentRegion}
{assign var="parentSlug" value=$parentRegion.name|strtoascii}
{assign var="parentIdVal" value=$parentRegion.regionId}
{assign var="parentUrl" value='/geo/region/'|cat:$parentIdVal|cat:'/'|cat:$parentSlug}
<a href="{$parentUrl|url}" class="link_showarbo">{$parentRegion.name}</a> &gt;
{/if}

<a href="{$regionUrl|url}" class="link_showarbo">{$region.name}</a>
</nav>

<div class="title_h_1">
<h1>{$region.name}
{if $region.code} <span class="geo-region-code">({$region.code})</span>{/if}
</h1>
</div>

{if !empty($franceMap)}
<div class="geo-sub-section column_in">
<h2 class="geo-section-title">{'geo_departments_title'|lang}</h2>
{include file="geo/franceMap.tpl"}
</div>
{elseif $subRegions|@count > 0}
<div class="geo-sub-section column_in">
<h2 class="geo-section-title">{'geo_departments_title'|lang}</h2>
<div class="geo-departments-grid">
{foreach from=$subRegions item=sub}
    {assign var="subSlug" value=$sub.name|strtoascii}
    {assign var="subIdVal" value=$sub.regionId}
    {assign var="subUrl" value='/geo/region/'|cat:$subIdVal|cat:'/'|cat:$subSlug}
    <a href="{$subUrl|url}" class="geo-dept-card">
        <span class="geo-dept-code">{$sub.code}</span>
        <span class="geo-dept-name">{$sub.name}</span>
    </a>
{/foreach}
</div>
</div>
{/if}

{if $cities|@count > 0}
<div class="geo-cities-section column_in">
<h2 class="geo-section-title">{'geo_cities_title'|lang}</h2>
<div class="geo-cities-grid">
{foreach from=$cities item=c}
    {assign var="citySlug" value=$c.name|strtoascii}
    {assign var="cityIdVal" value=$c.cityId}
    {assign var="cityUrl" value='/geo/city/'|cat:$cityIdVal|cat:'/'|cat:$citySlug}
    <a href="{$cityUrl|url}" class="geo-city-link">
        {$c.name} {if $c.zipCode}<span class="geo-zipcode">({$c.zipCode})</span>{/if}
    </a>
{/foreach}
</div>
</div>
{/if}

{if $totalSites > 0}
<div class="title_h">
<h2>{'geo_sites_in'|lang} {$region.name} ({$totalSites})</h2>
</div>

{include file="site/item.tpl" sites=$sites}
{/if}

{if $totalSites == 0 && $cities|@count == 0 && $subRegions|@count == 0}
<div class="column_in">
<p class="geo-no-results">{'geo_no_sites'|lang}</p>
</div>
{/if}

{include file="includes/footer.tpl"}
