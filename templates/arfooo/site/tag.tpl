{* Sites trouvés pour un tag (recherche fréquente des visiteurs) *}
{assign var="pageTitle" value=$searchTag.tag}

{* Description de la page : le début de la description du premier site *}
{if !empty($searchedSites)}
	{assign var="metaDescription" value=$searchedSites[0].description|htmlspecialchars_decode|strip_tags|regex_replace:"#\r?\n#":""|utf8_substr:0:100|htmlspecialchars}
{else}
	{assign var="metaDescription" value=$pageTitle}
{/if}
{if $pageNavigation.currentPage > 1}
	{assign var="pageTitle" value=$pageTitle|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
	{assign var="metaDescription" value=$metaDescription|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
{/if}

{capture assign="crumbs"}&gt;
<a href="{$searchTag|objurl:'tag'}" class="link_showarbo">{$searchTag.tag}</a>{/capture}
{capture assign="h1"}{$searchTag.tag}{/capture}
{include file="includes/pageTop.tpl" title=$pageTitle adPlace="overSitesList"}

{include file="site/item.tpl" sites=$searchedSites}

{include file="includes/footer.tpl"}
