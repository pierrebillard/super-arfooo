{* Liste de fiches ($sites) suivie de la pagination. Le lien « Visiter le site » compte le clic
   (javascript/site/visitSite.js, qui lit l'adresse de comptage sur data-visit-url). *}
{assign var="sitePosition" value=0}
{if !empty($sites)}
<script type="text/javascript" src="{'/javascript/site/visitSite.js'|resurl}"></script>
<ul class="site-list" data-visit-url="{'/site/visit'|url}">
{/if}
{foreach from=$sites value=site}
<li class="site-row{if !empty($site.isFeatured)} site-row-featured{/if}">
{if $setting.sitesImages}
<a class="site-row-thumb" href="{$site|objurl:'siteDetails'}" tabindex="-1" aria-hidden="true">
{* width/height : proportion des captures (640 × 480), la feuille de style fixe la taille affichée. La première
   vignette de la liste se charge tout de suite : c'est souvent la plus grande image visible à l'ouverture *}
<img src="{$site.imageSrc}"{$site.imageSrc|thumbSrcset} alt="" class="website_image" width="640" height="480"{if $sitePosition > 0} loading="lazy"{/if} />
</a>
{/if}

<div class="site-row-body">
<h2 class="site-row-title">
<a href="{$site|objurl:'siteDetails'}">{$site.siteTitle}</a>
{if !empty($site.isFeatured)}<span class="site-badge site-badge-featured">{'offer_featured_badge'|lang}</span>{/if}
{if !empty($site.isNew)}<span class="site-badge site-badge-new">{'siteItem_new_website'|lang}</span>{/if}
{if $site.packageImageSrc}
<img src="{"/uploads/images_packages/$site.packageImageSrc"|resurl}" alt="{$site.packageName}" class="package_image" />
{/if}
</h2>

{if $site.url}
<p class="site-row-domain">
{if $setting.countryFlagsEnabled && $site.countryCode}<img src="{"/templates/$assetTemplateName/images/flags/$site.countryCode"|resurl}.png" alt="{$site.countryCode}" class="flag_image" width="18" height="12" />{/if}
{if isset($display.highlightKeywords)}{$site.url|domain|highlight:$display.highlightKeywords}{else}{$site.url|domain}{/if}
</p>
{/if}

<p class="site-row-desc">
{if isset($display.highlightKeywords)}
{$site.description|htmlspecialchars_decode|strip_tags|truncate:$setting.numberOfCharactersForItemDescription|highlight:$display.highlightKeywords}
{else}
{$site.description|htmlspecialchars_decode|strip_tags|truncate:$setting.numberOfCharactersForItemDescription}
{/if}
</p>

{if $setting.keywordsEnabled && isset($site.keywords)}
<p class="site-row-meta">
<span class="text_characters_boldgras">{'siteItem_keywords'|lang}{'punct_colon'|lang}</span>
{foreach from=$site.keywords value=keyword key=keywordId}
<a href="{"site/keyword/$keywordId/%s/1"|url:$keyword}" class="link_black_grey">{$keyword}</a>
{/foreach}
</p>
{/if}

<p class="site-row-meta">
{if isset($display.pageRankImgInListItem)}
<span class="quality-badge-inline quality-{$site.pageRank}">{'siteItem_pagerank'|lang} {$site.pageRank}/5</span>
{/if}
{if isset($display.referrersCountInListItem)}
<span>{'siteItem_number_visitors_sent'|lang}{'punct_colon'|lang}{$site.referrerTimes}</span>
{/if}
{if isset($display.hitsCountInListItem)}
<span>{'siteItem_hits'|lang}{'punct_colon'|lang}{$site.visitsCount}</span>
{/if}
{if isset($display.notesCountInListItem)}
<span>{'siteItem_rate'|lang}{'punct_colon'|lang}{$site.votesAverage}{'siteItem_5'|lang} {'siteItem_for'|lang} {$site.votesCount} {'siteItem__rate'|lang}</span>
{/if}
<a href="{$site|objurl:'siteDetails'}" class="site-row-more">{'siteItem_details'|lang}<span class="visually-hidden">{'punct_colon'|lang}{$site.siteTitle}</span></a>
{if $site.url}
<a href="{$site.url}" class="site-row-visit" target="_blank" rel="noopener{if $site.unclaimed == '1'} nofollow{/if}" onclick="return visitSite({$site.siteId})">{'siteDetails_visit_site'|lang}</a>
{/if}
</p>
</div>
</li>
{math equation="x + 1" x=$sitePosition assign="sitePosition"}
{displayAd place="sitePosition$sitePosition"}
{/foreach}
{if !empty($sites)}</ul>{/if}

{include file="includes/pageNavigation.tpl"}
