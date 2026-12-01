{* Toutes les catégories : une ligne par catégorie, précédée de ses catégories parentes *}
{capture assign="metaDescription"}{'categoryShowAll_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/category/showAll'|url}" class="link_showarbo">{'categoryShowAll_categories'|lang}</a>{/capture}
{capture assign="h1"}{'categoryShowAll_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'categoryShowAll_html_title'|lang}" searchEngine=1}

{* Une famille (catégorie de premier niveau) = un intertitre H2, puis ses sous-catégories, chacune précédée de ses
   catégories parentes sous la famille. La liste arrive dans l'ordre de l'arbre (NavigationTree) : chaque famille
   est suivie de toute sa descendance. Avant la 1.4.0, une seule longue liste sans intertitre. *}
<div class="column_in all-categories">
{assign var="familyOpen" value=0}
{foreach from=$allCategories value=category}
{if empty($category.parents)}
{if $familyOpen}</ul>{/if}
<h2 class="all-categories-family"><a href="{$category|objurl:'category'}">{$category.name}</a> <span class="text_numbers">({$category.validatedSitesCount})</span></h2>
<ul class="all-categories-list">
{assign var="familyOpen" value=1}
{else}
	<li>{foreach from=$category.parents value=parent name=parentPath}{if $templatelite.foreach.parentPath.iteration > 1}<a href="{$parent|objurl:'category'}" class="link_black_grey_bold">{$parent.name}</a> &gt; {/if}{/foreach}<a href="{$category|objurl:'category'}" class="link_black_grey_bold">{$category.name}</a> <span class="text_numbers">({$category.validatedSitesCount})</span></li>
{/if}
{/foreach}
{if $familyOpen}</ul>{/if}
</div>

{include file="includes/footer.tpl"}
