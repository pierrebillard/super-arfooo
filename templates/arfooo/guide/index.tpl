{* Guides : liste des articles publiés (Annuaire > Guides dans l'administration). GuideController::indexAction *}
{capture assign="metaDescription"}{'guideIndex_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt; <a href="{'/guide'|url}" class="link_showarbo">{'guideIndex_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'guideIndex_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'guideIndex_html_title'|lang}"}

<div class="column_in guide-index">
<p class="guide-index-intro">{'guideIndex_intro'|lang}</p>
<ul class="guide-list">
{foreach from=$guides value=g}
	<li class="guide-card">
		{if $g.image}<img class="guide-card-image" src="{$g.image}" alt=""{if $g.imageWidth} width="{$g.imageWidth}" height="{$g.imageHeight}"{/if} loading="lazy" decoding="async" />{/if}
		<h2 class="guide-card-title"><a href="{$g.url}">{$g.title}</a></h2>
		{if $g.dateText}<p class="guide-meta"><time datetime="{$g.dateIso}">{$g.dateText}</time></p>{/if}
		{if $g.intro}<p class="guide-card-intro">{$g.intro}</p>{/if}
		<a href="{$g.url}" class="guide-card-more" aria-hidden="true" tabindex="-1">{'guideIndex_read'|lang}</a>
	</li>
{/foreach}
</ul>
</div>

{include file="includes/footer.tpl"}
