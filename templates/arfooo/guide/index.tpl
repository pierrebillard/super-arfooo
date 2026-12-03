{* Liste des pages publiées d'une sorte : guides (/guides.html), blog (/blog/) ou articles invités (/articles/).
   Pages écrites dans Annuaire > Guides, Blog, Articles invités. GuideController::showList ; $section : textes de la sorte *}
{assign var="metaDescription" value=$section.meta_description}
{capture assign="crumbs"}&gt; <a href="{$sectionUrl}" class="link_showarbo">{$section.arbo}</a>{/capture}
{capture assign="h1"}{$section.h1}{/capture}
{include file="includes/pageTop.tpl" title=$section.html_title}

<div class="column_in guide-index guide-index-{$kind}">
<p class="guide-index-intro">{$section.intro}</p>
<ul class="guide-list">
{foreach from=$guides value=g}
	<li class="guide-card">
		{if $g.image}<img class="guide-card-image" src="{$g.image}" alt=""{if $g.imageWidth} width="{$g.imageWidth}" height="{$g.imageHeight}"{/if} loading="lazy" decoding="async" />{/if}
		<h2 class="guide-card-title"><a href="{$g.url}">{$g.title}</a></h2>
		{if $g.dateText}<p class="guide-meta"><time datetime="{$g.dateIso}">{$g.dateText}</time></p>{/if}
		{if $g.intro}<p class="guide-card-intro">{$g.intro}</p>{/if}
		<a href="{$g.url}" class="guide-card-more" aria-hidden="true" tabindex="-1">{$section.read}</a>
	</li>
{/foreach}
</ul>
</div>

{include file="includes/footer.tpl"}
