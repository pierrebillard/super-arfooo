{* Guide : un article publié (Annuaire > Guides dans l'administration). GuideController::showAction
   Le texte ($guideHtml) a été nettoyé à l'enregistrement ; il arrive échappé, comme toute variable. *}
{assign var="metaDescription" value=$guideDescription}
{assign var="ogType" value="article"}
{if $guide.image}{assign var="ogImage" value=$guide.image}{assign var="ogImageLarge" value=1}{/if}
{capture assign="headData"}{if $guide.dateIso}<meta property="article:published_time" content="{$guide.dateIso}" />
{/if}{if $guide.updatedIso}<meta property="article:modified_time" content="{$guide.updatedIso}" />
{/if}{/capture}
{capture assign="crumbs"}&gt; <a href="{'/guide'|url}" class="link_showarbo">{'guideIndex_arbo'|lang}</a> &gt; <span aria-current="page">{$guide.title}</span>{/capture}
{capture assign="h1"}{$guide.title}{/capture}
{include file="includes/pageTop.tpl" title=$guide.title}

<article class="column_in guide-article">
<div class="guide-wrap">
	<p class="guide-meta">
		{if $guide.dateText}{'guideShow_published'|lang} <time datetime="{$guide.dateIso}">{$guide.dateText}</time>{/if}
		{if $guide.updatedText}<span class="guide-meta-sep">·</span> {'guideShow_updated'|lang} <time datetime="{$guide.updatedIso}">{$guide.updatedText}</time>{/if}
		{if $guide.authorName}<span class="guide-meta-sep">·</span> {'guideShow_by'|lang} {$guide.authorName}{/if}
	</p>
	{if $guide.intro}<p class="guide-intro">{$guide.intro}</p>{/if}
	{if $guide.image}<img class="guide-cover" src="{$guide.image}" alt="{$guide.title}"{if $guide.imageWidth} width="{$guide.imageWidth}" height="{$guide.imageHeight}"{/if} decoding="async" fetchpriority="high" />{/if}
	<div class="guide-body">
{$guideHtml|htmlspecialchars_decode}
	</div>
</div>
</article>

{if $otherGuides}
<nav class="column_in guide-others" aria-labelledby="guide-others-title">
<div class="guide-wrap">
	<h2 id="guide-others-title">{'guideShow_others'|lang}</h2>
	<ul>
{foreach from=$otherGuides value=o}
		<li><a href="{$o.url}">{$o.title}</a></li>
{/foreach}
	</ul>
	<p><a href="{'/guide'|url}">{'guideShow_all'|lang}</a></p>
</div>
</nav>
{/if}

<script type="application/ld+json">
{$guideJsonLd|htmlspecialchars_decode}
</script>

{include file="includes/footer.tpl"}
