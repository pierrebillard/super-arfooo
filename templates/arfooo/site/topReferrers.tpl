{* Classement des sites qui envoient le plus de visiteurs à l'annuaire *}
{capture assign="metaDescription"}{'siteTopReferrers_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/topReferrers'|url}" class="link_showarbo">{'siteTopReferrers_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteTopReferrers_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'siteTopReferrers_html_title'|lang}" searchEngine=1 adPlace="overSitesList"}

{if $listIsEmpty}{include file="includes/listEmpty.tpl"}{else}{include file="site/item.tpl" sites=$topReferrerSites}{/if}

{include file="includes/footer.tpl"}
