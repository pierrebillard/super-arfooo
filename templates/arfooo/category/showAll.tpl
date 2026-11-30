{* Toutes les catégories : une ligne par catégorie, précédée de ses catégories parentes *}
{capture assign="metaDescription"}{'categoryShowAll_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/category/showAll'|url}" class="link_showarbo">{'categoryShowAll_categories'|lang}</a>{/capture}
{capture assign="h1"}{'categoryShowAll_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'categoryShowAll_html_title'|lang}" searchEngine=1}

<div class="column_in">
{foreach from=$allCategories value=category}
	{foreach from=$category.parents value=parent}
	<a href="{$parent|objurl:'category'}" class="link_black_grey_bold">{$parent.name}</a> <span class="text_numbers">({$parent.validatedSitesCount})</span> &gt;
	{/foreach}
	<a href="{$category|objurl:'category'}" class="link_black_grey_bold">{$category.name}</a> <span class="text_numbers">({$category.validatedSitesCount})</span> <br />
{/foreach}
</div>

{include file="includes/footer.tpl"}
