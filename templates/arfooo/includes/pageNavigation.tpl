{* Pagination d'une liste, affichée dès qu'il y a deux pages : flèche précédente, onze numéros au plus
   (cinq avant la page courante, le reste après), nombre total de pages, flèche suivante.
   Attend $pageNavigation : baseLink (adresse d'une page, sans son numéro), currentPage, totalPages ;
   facultatif : title, repris dans l'infobulle de chaque numéro. *}
{if !empty($pageNavigation.totalPages) && $pageNavigation.totalPages > 1}
{assign var="navPage" value=$pageNavigation.currentPage}
{math equation="max(1, p - 5)" p=$navPage assign="navFirst"}
{math equation="min(f + 10, t) + 1" f=$navFirst t=$pageNavigation.totalPages assign="navEnd"}
{capture assign="navWord"}{'includesPageNavigation_page'|lang}{/capture}
<nav class="column_in_pagination pager" aria-label="{$navWord}">
{if $navPage > 1}
{math equation="p - 1" p=$navPage assign="navTarget"}
{assign var="navLink" value=$pageNavigation.baseLink|cat:$navTarget}
<a class="pager-arrow" rel="prev" href="{$navLink|url}" aria-label="{$navWord} {$navTarget}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></a>
{/if}

{for start=$navFirst stop=$navEnd step=1 value=navTarget}
{if $navTarget == $navPage}
<span class="pager-current" aria-current="page">{$navTarget}</span>
{else}
{assign var="navLink" value=$pageNavigation.baseLink|cat:$navTarget}
<a href="{$navLink|url}"{if !empty($pageNavigation.title)} title="{$pageNavigation.title} - {$navWord} {$navTarget}"{/if}>{$navTarget}</a>
{/if}
{/for}

<span class="pager-total">{'includesPageNavigation_from'|lang} {$pageNavigation.totalPages}</span>

{if $navPage < $pageNavigation.totalPages}
{math equation="p + 1" p=$navPage assign="navTarget"}
{assign var="navLink" value=$pageNavigation.baseLink|cat:$navTarget}
<a class="pager-arrow" rel="next" href="{$navLink|url}" aria-label="{$navWord} {$navTarget}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
{/if}
</nav>
{/if}
