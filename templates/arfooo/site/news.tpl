{* Nouveautés : les derniers sites publiés *}
{capture assign="metaDescription"}{'siteNews_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/news'|url}" class="link_showarbo">{'siteNews_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteNews_h1'|lang}{/capture}
{capture assign="titleExtra"}{if $setting.rssNewsEnabled}
<a href="{'/rss/news'|url}" title="{'siteNews_rss'|lang}"><img src="{"/templates/$assetTemplateName/images/rss.gif"|resurl}" class="rss_image" alt="{'siteNews_rss'|lang}" /></a>
{/if}{/capture}
{include file="includes/pageTop.tpl" title="{'siteNews_html_title'|lang}" searchEngine=1 adPlace="overSitesList"}

{if $listIsEmpty}{include file="includes/listEmpty.tpl"}{else}{include file="site/item.tpl" sites=$newSites}{/if}

{include file="includes/footer.tpl"}
