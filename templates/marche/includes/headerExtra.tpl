{* Thème Marché : l'en-tête. Première ligne : le bouton d'inscription, la recherche, puis des liens à pictogramme
   (nouveautés, top qualité, par localité, compte). Seconde ligne : les catégories principales.
   Le menu habituel de l'annuaire (#menutop2) ne sert plus que de tiroir sur téléphone (css/theme.css). *}
<a class="head-cta" href="{submitSiteUrl}">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
  <span>{'menuMenuheader_submit_website'|lang}</span>
</a>
<form class="head-search" action="{'/site/search/'|url}" role="search">
  <input type="hidden" name="isNewSearch" value="true" />
  <label class="head-search-label" for="headSearchInput">{'menuSearchEngine_search_button'|lang}</label>
  <input class="head-search-input" id="headSearchInput" type="search" name="phrase" placeholder="{'menuSearchEngine_type_keyword'|lang}" autocomplete="off" />
  <input class="head-search-input head-search-where" type="text" name="where" placeholder="{'menuSearchEngine_adress'|lang}" aria-label="{'menuSearchEngine_where'|lang}" />
  <button class="head-search-go" type="submit" aria-label="{'menuSearchEngine_search_button'|lang}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg>
  </button>
</form>
<div class="head-links">
{if !empty($setting.newsEnabled)}
  <a class="head-link" href="{'/site/news'|url}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg>
    <span>{'menuMenuheader_news'|lang}</span>
  </a>
{/if}
{if !empty($setting.topRankEnabled)}
  <a class="head-link" href="{'/site/topRank'|url}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3.5 2.6 5.300 5.900.850-4.250 4.150 1 5.850L12 16.900l-5.250 2.750 1-5.850L3.500 9.650l5.900-.850z"/></svg>
    <span>{'menuMenuheader_top_rank'|lang}</span>
  </a>
{/if}
{if !empty($setting.geoEnabled)}
  <a class="head-link" href="{'/geo/index'|url}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6.500-5.600-6.500-10.500a6.500 6.500 0 0 1 13 0C18.500 15.400 12 21 12 21z"/><circle cx="12" cy="10.500" r="2.300"/></svg>
    <span>{'menuMenuheader_geo'|lang}</span>
  </a>
{/if}
{if !empty($hasGuides)}
  <a class="head-link" href="{'/guide'|url}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5c2.500-1 5.500-1 8 .5v13c-2.500-1.500-5.500-1.500-8-.5z"/><path d="M20 5.500c-2.500-1-5.500-1-8 .5v13c2.500-1.500 5.500-1.500 8-.5z"/></svg>
    <span>{'menuMenuheader_guides'|lang}</span>
  </a>
{/if}
{if !empty($hasBlog)}
  <a class="head-link" href="{'/guide/blog'|url}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
    <span>{'menuMenuheader_blog'|lang}</span>
  </a>
{/if}
  <a class="head-link" href="{if isset($session.role) && $session.role == "administrator"}{'/admin'|url}{elseif isset($session.role) && $session.role == "moderator"}{'/moderation'|url}{else}{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}{/if}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.500 20.500c1.200-3.600 4-5.500 7.500-5.500s6.300 1.900 7.500 5.500"/></svg>
    <span>{if isset($session.role) && $session.role == "administrator"}{'menuMenuheader_admin'|lang}{elseif isset($session.role) && $session.role == "moderator"}{'menuMenuheader_moderation'|lang}{elseif isset($session.role) && $session.role == "webmaster"}{'menuMenuheader_account'|lang}{else}{'menuMenuheader_login'|lang}{/if}</span>
  </a>
</div>
<nav class="head-cats" aria-label="{'menuleftCategories_categories'|lang}">
{"menu/displayMainCategories"|action}
</nav>
