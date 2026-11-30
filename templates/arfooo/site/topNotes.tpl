{* Classement des sites les mieux notés par les visiteurs *}
{capture assign="metaDescription"}{'siteTopNotes_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/site/topNotes'|url}" class="link_showarbo">{'siteTopNotes_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'siteTopNotes_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'siteTopNotes_html_title'|lang}" searchEngine=1 adPlace="overSitesList"}

{include file="site/item.tpl" sites=$topNoteSites}

{include file="includes/footer.tpl"}
