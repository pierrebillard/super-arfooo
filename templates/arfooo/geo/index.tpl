{capture assign="headData"}
{/capture}

{include file="includes/header.tpl" title=$title metaDescription=$metaDescription includeSearchEngine=true}

<nav class="show_arbo" aria-label="{'includes_breadcrumb'|lang}">
<a href="{$setting.siteRootUrl}" class="link_showarbo">{'show_arbo_directory'|lang}</a> &gt;
<a href="{'/geo/index'|url}" class="link_showarbo">{'geo_navigation_title'|lang}</a>
</nav>

<div class="title_h_1">
<h1>{'geo_index_h1'|lang}</h1>
</div>

<div class="geo-intro column_in">
<p>{'geo_index_intro'|lang}</p>
</div>

{* Les 4 premiers drapeaux, en haut de la page, se chargent tout de suite ; les autres à la demande *}
{assign var="flagRank" value=0}
{foreach from=$countriesByContinent key=continent item=countries}
<div class="geo-continent-section">
<div class="title_h">
<h2>
{assign var="continentKey" value=$continent|lower}
{if $continentKey == 'europe'}{'geo_continent_europe'|lang}
{elseif $continentKey == 'america'}{'geo_continent_america'|lang}
{elseif $continentKey == 'north_america'}{'geo_continent_north_america'|lang}
{elseif $continentKey == 'south_america'}{'geo_continent_south_america'|lang}
{elseif $continentKey == 'africa'}{'geo_continent_africa'|lang}
{elseif $continentKey == 'asia'}{'geo_continent_asia'|lang}
{elseif $continentKey == 'oceania'}{'geo_continent_oceania'|lang}
{else}{$continent}{/if}
</h2>
</div>

<div class="geo-countries-grid column_in">
{foreach from=$countries item=gc}
{assign var="gcCode" value=$gc.code|lower}
{assign var="gcId" value=$gc.countryId}
{math equation="x + 1" x=$flagRank assign="flagRank"}
<a href="{'/geo/country/'|cat:$gcCode|url}" class="geo-country-card" title="{$gc.nameLocal}">
    <span class="geo-country-flag">
        <img src="https://flagcdn.com/w80/{$gcCode}.png"
             srcset="https://flagcdn.com/w160/{$gcCode}.png 2x"
             width="64" height="43"
             alt="{$gc.nameLocal}"
             class="geo-flag-img"
             {if $flagRank > 4}loading="lazy"{/if}
             onerror="this.parentElement.innerHTML='<span class=geo-flag-fallback>{$gc.code}</span>'">
    </span>
    <span class="geo-country-name" data-code="{$gc.code}">{$gc.nameLocal}</span>
    <span class="geo-country-count">
        {if isset($countryCounts[$gcId])}{$countryCounts[$gcId]}{else}0{/if}
        {'geo_sites_count'|lang}
    </span>
</a>
{/foreach}
</div>
</div>
{/foreach}

<script>
{literal}
(function() {
  // Noms de pays localisés via l'API native Intl.DisplayNames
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
