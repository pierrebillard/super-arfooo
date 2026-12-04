{* Classement par note de qualité (1 à 5) : une note à la fois, choisie par les cinq boutons *}
{capture assign="metaDescription"}{'siteTopRank_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/topRank'|url}" class="link_showarbo">{'siteTopRank_arbo'|lang}</a>
{if $pageRank} &gt; <span>&#9733; {$pageRank}/5</span>{/if}{/capture}
{* Chaque note a sa page : son titre et son h1 le disent, sinon cinq pages portent le même titre *}
{capture assign="h1"}{'siteTopRank_h1'|lang}{if $pageRank}{'punct_colon'|lang}{$pageRank}/5{/if}{/capture}
{capture assign="pageTitle"}{'siteTopRank_html_title'|lang}{if $pageRank}{'punct_colon'|lang}{$pageRank}/5{/if}{/capture}
{include file="includes/pageTop.tpl" title=$pageTitle searchEngine=1 adPlace="overSitesList"}

<div class="quality-score-nav">
{for start=1 stop=6 step=1 value=i}
	<a href="{"/site/topRank/$i"|url}" title="{'siteTopRank_whit_pagerank'|lang} {$i}" class="quality-badge quality-{$i}{if $pageRank == $i} active{/if}">
		<span class="quality-stars">&#9733; {$i}</span>
		<span class="quality-label">{$i}/5</span>
	</a>
{/for}
</div>

{* Ce que mesure la note *}
<div class="quality-notice">
	<svg class="quality-notice-icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M10 9v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="10" cy="6.5" r="1" fill="currentColor"/></svg>
	<span class="quality-notice-text">{'siteTopRank_info_notice'|lang}</span>
</div>

{if $listIsEmpty}{include file="includes/listEmpty.tpl"}{else}{include file="site/item.tpl" sites=$topRankSites}{/if}

{include file="includes/footer.tpl"}
