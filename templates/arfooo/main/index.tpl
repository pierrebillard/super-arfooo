{include file="includes/header.tpl" title=$setting.siteTitle|htmlspecialchars includeSearchEngine=true homeHero=true bodyClass="page-home"}

{displayAd place="overCategories"}

{if !empty($featuredSites)}
<section class="home-section home-featured" aria-labelledby="featured-title">
  <div class="section-head">
    <h2 id="featured-title">{'homeFeatured_title'|lang}</h2>
    <a class="section-link" href="{'/webmaster/chooseSiteType'|url}">{'homeFeatured_how'|lang}</a>
  </div>
  <ul class="latest-grid">
{foreach from=$featuredSites value=site name=featuredRows}
    <li class="latest-card latest-card-featured">
      <span class="latest-thumb"><img src="{$site.imageSrc}" alt="" width="640" height="480"{if $templatelite.foreach.featuredRows.iteration > 1} loading="lazy"{/if} /></span>
      <div class="latest-body">
        <span class="latest-cat"><span class="featured-chip">{'offer_featured_badge'|lang}</span>{if $site.categoryLabel} {$site.categoryLabel}{/if}</span>
        <h3 class="latest-title"><a href="{$site|objurl:'siteDetails'}">{$site.siteTitle}</a></h3>
{if $site.summary}
        <p class="latest-desc">{$site.summary}</p>
{/if}
      </div>
    </li>
{/foreach}
  </ul>
</section>
{/if}

<section class="home-section" aria-labelledby="latest-title">
  <div class="section-head">
    <h2 id="latest-title">{'homeLatest_title'|lang}</h2>
{if !empty($setting.newsEnabled) && !empty($latestSites)}
    <a class="section-link" href="{'/site/news'|url}">{'homeLatest_all'|lang}</a>
{/if}
  </div>
{if !empty($latestSites)}
  <ul class="latest-grid">
{foreach from=$latestSites value=site name=latestRows}
    <li class="latest-card">
      <span class="latest-thumb"><img src="{$site.imageSrc}" alt="" width="640" height="480"{if $templatelite.foreach.latestRows.iteration > 1} loading="lazy"{/if} /></span>
      <div class="latest-body">
{if $site.categoryLabel}
        <span class="latest-cat">{$site.categoryLabel}</span>
{/if}
        <h3 class="latest-title"><a href="{$site|objurl:'siteDetails'}">{$site.siteTitle}</a></h3>
{if $site.summary}
        <p class="latest-desc">{$site.summary}</p>
{/if}
{if $site.checkedDateText}
        <p class="latest-meta"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{'homeLatest_checked'|lang} <time datetime="{$site.checkedDateIso}">{$site.checkedDateText}</time></p>
{/if}
      </div>
    </li>
{/foreach}
  </ul>
{else}
  <div class="latest-empty">
    {if $appearance.appearanceEmptyImage}<img class="appearance-empty-art" src="{$appearance.appearanceEmptyImage}" alt="" />{/if}
    <p>{'homeLatest_empty'|lang}</p>
    <a class="btn btn-primary" href="{submitSiteUrl}">{'homeHero_cta_submit'|lang}</a>
  </div>
{/if}
</section>

<section class="home-section" id="categories" aria-labelledby="categories-title">
  <div class="section-head">
    <h2 id="categories-title">{'homeCategories_title'|lang}</h2>
{if !empty($setting.allCategoriesPageEnabled)}
    <a class="section-link" href="{'/category/showAll'|url}">{'homeCategories_all'|lang}</a>
{/if}
  </div>
{"/category/list"|action}
</section>

{if !empty($franceMap)}
<section class="home-section" id="carte" aria-labelledby="map-title">
  <div class="section-head">
    <h2 id="map-title">{'homeMap_title'|lang}</h2>
    <a class="section-link" href="{'/geo/country/fr'|url}">{'homeMap_all'|lang}</a>
  </div>
{include file="geo/franceMap.tpl"}
</section>
{/if}

{sponsored slot="home"}

{displayAd place="underCategories"}

<section class="home-about" aria-labelledby="about-title">
  <h2 id="about-title">{$setting.siteTitle|htmlspecialchars}</h2>
  <div class="home-about-text">
{$directoryDescription.description|htmlspecialchars_decode|nl2br}
  </div>
</section>

{include file="partner/homeBlock.tpl"}

{displayAd place="underRandomSites"}

{displayAd place="underIntroductionText"}

{if !empty($homeJsonLd)}
<script type="application/ld+json">
{$homeJsonLd|htmlspecialchars_decode}
</script>
{/if}

{include file="includes/footer.tpl"}
