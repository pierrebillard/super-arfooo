{* Classement des sites les plus visités depuis l'annuaire *}
{capture assign="metaDescription"}{'siteTopHits_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/topHits'|url}" class="link_showarbo">{'siteTopHits_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteTopHits_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'siteTopHits_html_title'|lang}" searchEngine=1 adPlace="overSitesList"}

{include file="site/item.tpl" sites=$topHitSites}

{include file="includes/footer.tpl"}
