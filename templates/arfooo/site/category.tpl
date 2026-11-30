{* Page d'une catégorie : sous-catégories, description, sites de la catégorie *}
{capture assign="headData"}
<script type="text/javascript">
setting.categoryId = {$category.categoryId};
</script>
{/capture}

{* Titre et description de la page : ceux saisis dans l'administration, sinon les modèles de la langue *}
{if $category.title}
	{assign var="pageTitle" value=$category.title}
{else}
	{assign var="pageTitle" value=$categorySeoTitle}
{/if}
{if $category.metaDescription}
	{assign var="metaDescription" value=$category.metaDescription}
{elseif $categoryIntro}
	{assign var="metaDescription" value=$categoryIntro|htmlspecialchars_decode|strip_tags|regex_replace:"#\r?\n#":" "|utf8_substr:0:160|htmlspecialchars}
{else}
	{assign var="metaDescription" value=$categorySeoMeta}
{/if}
{if $pageNavigation.currentPage > 1}
	{assign var="pageTitle" value=$pageTitle|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
	{assign var="metaDescription" value=$metaDescription|cat:" - {'page'|lang} "|cat:$pageNavigation.currentPage}
{/if}

{capture assign="crumbs"}{foreach from=$categoryParentsData value=categoryParent}
&gt; <a href="{$categoryParent|objurl:'category'}" class="link_showarbo"> {if !empty($categoryParent.navigationName)}{$categoryParent.navigationName}{else}{$categoryParent.name}{/if} </a>
{/foreach}{/capture}
{capture assign="h1"}{if !empty($category.headerDescription)}{$category.headerDescription}{else}{$categorySeoH1}{/if}{/capture}
{capture assign="titleExtra"}{if $setting.rssCategoriesEnabled && isset($display.categoryRssHref)}
<a href="{$display.categoryRssHref}" ><img src="{"/templates/$assetTemplateName/images/rss.gif"|resurl}" class="rss_image" alt="{'siteCategory_rss'|lang} {$category.name}" /></a>
{/if}{/capture}
{include file="includes/pageTop.tpl" title=$pageTitle searchEngine=1 adPlace="overSubcategories"}
{* Fil d'Ariane en données structurées (SiteController::buildCategoryJsonLd) *}
{if !empty($categoryJsonLd)}
<script type="application/ld+json">
{$categoryJsonLd|htmlspecialchars_decode}
</script>
{/if}

{* Texte de la catégorie (administration) : le chapeau sous le titre, et ce qui suit une ligne [suite] sous les sites *}
{if !empty($categoryIntro)}
{displayAd place="overDescription"}
<div class="column_in category-intro">
{$categoryIntro|htmlspecialchars_decode|nl2br}
</div>
{/if}

{"category/list"|action}

{sponsored slot="categorySponsor" category=$category.categoryId}
{sponsored slot="category"}
{displayAd place="overSitesList"}

{include file="site/item.tpl" sites=$sitesInCategory}

{* Catégorie sans site : invitation à inscrire le premier *}
{if !$categoryHasSites && $pageNavigation.currentPage <= 1}
<div class="category-empty">
<p>{'categoryPage_empty'|lang}</p>
<a href="{'/webmaster/submitWebsite'|url}" class="btn btn-primary">{'categoryPage_empty_cta'|lang}</a>
</div>
{/if}

{if !empty($categoryOutro) && $pageNavigation.currentPage <= 1}
<div class="column_in category-outro">
{$categoryOutro|htmlspecialchars_decode|nl2br}
</div>
{/if}

{* Rubriques de la même famille (SiteController::categoryAction) *}
{if !empty($categoryNeighbours)}
<nav class="category-neighbours" aria-labelledby="category-neighbours-title">
<h2 id="category-neighbours-title">{'siteCategory_neighbours'|lang}</h2>
<ul>
{foreach from=$categoryNeighbours item=n}<li><a href="{$n.url}">{$n.name}</a></li>{/foreach}
</ul>
</nav>
{/if}

{include file="includes/footer.tpl"}
