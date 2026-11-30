{* Sites d'un mot-clé *}
{assign var="pageTitle" value=$keyword.keyword}

{* Description de la page : celle du mot-clé, sinon le début de la description du premier site *}
{if $keyword.description || $keywordSites|@count > 0}
	{if $keyword.description}
		{assign var="metaDescription" value=$keyword.description}
	{else}
		{assign var="metaDescription" value=$keywordSites[0].description}
	{/if}
	{assign var="metaDescription" value=$metaDescription|htmlspecialchars_decode|strip_tags|regex_replace:"#\r?\n#":""|utf8_substr:0:100|htmlspecialchars}
{else}
	{assign var="metaDescription" value=$pageTitle}
{/if}
{if $pageNavigation.currentPage > 1}
	{assign var="pageTitle" value=$pageTitle|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
	{assign var="metaDescription" value=$metaDescription|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
{/if}

{capture assign="crumbs"}&gt;
<a href="{$keyword|objurl:'keyword'}" class="link_showarbo">{$keyword.keyword}</a>{/capture}
{capture assign="h1"}{$keyword.keyword}{/capture}
{include file="includes/pageTop.tpl" title=$pageTitle searchEngine=1 adPlace="overSitesList"}

{if !empty($keyword.description)}
<div class="column_in">{$keyword.description|htmlspecialchars_decode|nl2br}</div>
{/if}

{include file="site/item.tpl" sites=$keywordSites}

{include file="includes/footer.tpl"}
