{* Classement des sites les mieux notés par les visiteurs *}
{capture assign="metaDescription"}{'siteTopNotes_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/topNotes'|url}" class="link_showarbo">{'siteTopNotes_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteTopNotes_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'siteTopNotes_html_title'|lang}" searchEngine=1 adPlace="overSitesList"}

{if $listIsEmpty}{include file="includes/listEmpty.tpl"}{else}{include file="site/item.tpl" sites=$topNoteSites}{/if}

{include file="includes/footer.tpl"}
