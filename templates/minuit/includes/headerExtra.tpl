{* Thème Minuit : la recherche et le compte dans la barre du haut, puis le menu latéral fixe (grand écran).
   Sur un écran plus étroit, le menu latéral disparaît et le menu habituel de l'annuaire (#menutop2) reprend
   sa place, en ligne puis en tiroir (css/theme.css). *}
<form class="head-search" action="{'/site/search/'|url}" role="search">
  <input type="hidden" name="isNewSearch" value="true" />
  <label class="head-search-label" for="headSearchInput">{'menuSearchEngine_search_button'|lang}</label>
  <svg class="head-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.500 4.500"/></svg>
  <input class="head-search-input" id="headSearchInput" type="search" name="phrase" placeholder="{'menuSearchEngine_type_keyword'|lang}" autocomplete="off" />
  <button class="head-search-go" type="submit">{'menuSearchEngine_search_button'|lang}</button>
</form>
<a class="head-account" href="{if isset($session.role) && $session.role == "administrator"}{'/admin'|url}{elseif isset($session.role) && $session.role == "moderator"}{'/moderation'|url}{else}{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}{/if}">{if isset($session.role) && $session.role == "administrator"}{'menuMenuheader_admin'|lang}{elseif isset($session.role) && $session.role == "moderator"}{'menuMenuheader_moderation'|lang}{elseif isset($session.role) && $session.role == "webmaster"}{'menuMenuheader_account'|lang}{else}{'menuMenuheader_login'|lang}{/if}</a>

<nav class="rail" aria-label="{'includesHeader_menu'|lang}">
  <a class="rail-cta" href="{submitSiteUrl}">
    <span>{'menuMenuheader_submit_website'|lang}</span>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </a>
  <ul class="rail-links">
    <li><a class="rail-link" href="{$setting.siteHomeUrl}">
      <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 11.500 12 4l8 7.500"/><path d="M6.500 10v9.500h11V10"/></svg></span>
      {'menuMenuheader_directory'|lang}</a></li>
{if !empty($setting.newsEnabled)}
    <li><a class="rail-link" href="{'/site/news'|url}">
      <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8.500"/><path d="M12 7.500V12l3 2"/></svg></span>
      {'menuMenuheader_news'|lang}</a></li>
{/if}
{if !empty($setting.topRankEnabled)}
    <li><a class="rail-link" href="{'/site/topRank'|url}">
      <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3.500 2.600 5.300 5.900.850-4.250 4.150 1 5.850L12 16.900l-5.250 2.750 1-5.850L3.500 9.650l5.900-.850z"/></svg></span>
      {'menuMenuheader_top_rank'|lang}</a></li>
{/if}
{if !empty($setting.geoEnabled)}
    <li><a class="rail-link" href="{'/geo/index'|url}">
      <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6.500-5.600-6.500-10.500a6.500 6.500 0 0 1 13 0C18.500 15.400 12 21 12 21z"/><circle cx="12" cy="10.500" r="2.300"/></svg></span>
      {'menuMenuheader_geo'|lang}</a></li>
{/if}
{if !empty($hasGuides)}
    <li><a class="rail-link" href="{'/guide'|url}">
      <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.500c2.500-1 5.500-1 8 .5v13c-2.500-1.500-5.500-1.500-8-.5z"/><path d="M20 5.500c-2.500-1-5.500-1-8 .5v13c2.500-1.500 5.500-1.500 8-.5z"/></svg></span>
      {'menuMenuheader_guides'|lang}</a></li>
{/if}
{if !empty($hasBlog)}
    <li><a class="rail-link" href="{'/guide/blog'|url}">
      <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></span>
      {'menuMenuheader_blog'|lang}</a></li>
{/if}
  </ul>
  <div class="rail-cats">
    <p class="rail-title">{'menuleftCategories_categories'|lang}</p>
{"menu/displayMainCategories"|action}
  </div>
  <a class="rail-account" href="{if isset($session.role) && $session.role == "administrator"}{'/admin'|url}{elseif isset($session.role) && $session.role == "moderator"}{'/moderation'|url}{else}{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}{/if}">
    <span class="rail-pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.500 20.500c1.200-3.600 4-5.500 7.500-5.500s6.300 1.900 7.500 5.500"/></svg></span>
    {if isset($session.role) && $session.role == "administrator"}{'menuMenuheader_admin'|lang}{elseif isset($session.role) && $session.role == "moderator"}{'menuMenuheader_moderation'|lang}{elseif isset($session.role) && $session.role == "webmaster"}{'menuMenuheader_account'|lang}{else}{'menuMenuheader_login'|lang}{/if}
  </a>
</nav>
