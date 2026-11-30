{* Mots-clés qui commencent par une lettre, groupés par leurs deux premières lettres et rangés sur trois colonnes *}
{capture assign="pageTitle"}{'Keywords'|lang} - {$letter}{/capture}
{capture assign="metaDescription"}{'keywordShow_meta_description'|lang} {$letter}{/capture}
{capture assign="crumbs"}
&gt; <a href="{"/keyword/show/$letter"|url}" class="link_showarbo">{'keywordShow_arbo'|lang} {$letter}</a>{/capture}
{capture assign="h1"}{'keywordShow_h1'|lang} {$letter}{/capture}
{include file="includes/pageTop.tpl" title=$pageTitle searchEngine=1 adPlace="overSitesList"}

{* Accès direct à chaque groupe *}
<div id="menuin">
<ul>
{foreach from=$keywordGroups key=groupPrefix value=keywordGroup}
<li><a href="#{$groupPrefix}" title="{'Keywords, starting with'|lang} {$groupPrefix}">{$groupPrefix}</a></li>
{/foreach}
</ul>
</div>

{foreach from=$keywordGroups key=groupPrefix value=keywordGroup}
{assign var="keywordsCount" value=$keywordGroup.keywords|@count}
<div class="title_h_2_out">
<div class="title_h_2" id="{$groupPrefix}">
<h2>{$groupPrefix}</h2>
</div>
</div>

<div class="column_in">
{* Colonne 0 : mots-clés 0, 3, 6... ; colonne 1 : 1, 4, 7... ; colonne 2 : 2, 5, 8... *}
{for start=0 stop=3 step=1 value=column}
	<div class="menucategories"><ul>
	{if $column < $keywordsCount}
	{for start=$column stop=$keywordsCount step=3 value=i}
		{assign var="keyword" value=$keywordGroup.keywords[$i]}
		<li class="keyword"><a href="{$keyword|objurl:'keyword'}" title="{$keyword.keyword}">{$keyword.keyword}</a>
			<span class="text_numbers">({$keyword.count})</span>
		</li>
	{/for}
	{/if}
	</ul></div>
{/for}
</div>
{/foreach}

{include file="includes/footer.tpl"}
