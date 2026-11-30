{include file="includes/header.tpl" title="{'front404_html_title'|lang}" metaDescription="{'front404_meta_description'|lang}" bodyClass="page-wide" metaRobots="noindex, follow"}

<div class="notfound{if $appearance.appearance404Image} notfound--art{/if}">
  <div class="notfound-text">
    <p class="notfound-code">404</p>
    <h1>{'front404_h1'|lang}</h1>
    <p class="notfound-lead">{'front404_description'|lang}</p>
    <form class="notfound-search" action="{'/site/search'|url}" method="get" role="search">
      <label class="visually-hidden" for="notfound-q">{'front404_search_label'|lang}</label>
      <input type="search" id="notfound-q" name="phrase" placeholder="{'front404_search_placeholder'|lang}" />
      <button type="submit" class="button">{'front404_search_button'|lang}</button>
    </form>
    <p class="notfound-links"><a href="{$setting.siteRootUrl}">{'front404_home'|lang}</a> <a href="{'/category/showAll'|url}">{'front404_categories'|lang}</a></p>
  </div>
  {if $appearance.appearance404Image}<img class="appearance-404-art" src="{$appearance.appearance404Image}" alt="" />{/if}
</div>

{include file="includes/footer.tpl"}
