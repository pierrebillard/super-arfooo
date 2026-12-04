{* Pagination : $pageNavigation.baseLink (suivi du numéro), totalPages, currentPage *}
{if !empty($pageNavigation.totalPages) && $pageNavigation.totalPages > 1}
{math equation="n + 1" n=$pageNavigation.totalPages assign="lastPagePlusOne"}
<div class="column_in_pagination">
{'includesPageNavigation_pages'|lang}{'punct_colon'|lang}
{for start=1 stop=$lastPagePlusOne step=1 value=number}
{if $number == $pageNavigation.currentPage}<b>{$number}</b>{else}<a href="{$pageNavigation.baseLink|cat:$number|url}">{$number}</a>{/if}
{/for}
</div>
{/if}
