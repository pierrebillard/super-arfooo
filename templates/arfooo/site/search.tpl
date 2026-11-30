{* Résultats d'une recherche : mots cherchés et lieu, puis les sites trouvés *}
{capture assign="searched"}{if !empty($searchValues.phrase)}{$searchValues.phrase}{/if}{if !empty($searchValues.where)}{if !empty($searchValues.phrase)}, {/if}{$searchValues.where}{/if}{/capture}
{capture assign="pageTitle"}{'siteSearch_html_title'|lang}{if $searched != ""} {$searched}{/if}{if $pageNavigation.currentPage > 1} - {'page'|lang} {$pageNavigation.currentPage}{/if}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/search/1'|url}" class="link_showarbo">{'siteSearch_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteSearch_h1'|lang}{if $searched != ""} {$searched}{/if}{/capture}
{include file="includes/pageTop.tpl" title=$pageTitle searchEngine=1 adPlace="overSitesList"}

{* Recherche sans résultat : le dire, au lieu d'une page qui ne montre que son titre *}
{if !empty($searchValues) && empty($searchedSites)}
<div class="category-empty">
<p>{'siteSearch_no_result'|lang}</p>
</div>
{/if}
{include file="site/item.tpl" sites=$searchedSites}

{include file="includes/footer.tpl"}
