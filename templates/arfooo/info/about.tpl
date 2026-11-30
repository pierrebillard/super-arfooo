{* À propos : le texte saisi par l'administrateur (Réglages > À propos) *}
{capture assign="metaDescription"}{'infoAbout_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt; <a href="{'/info/about'|url}" class="link_showarbo">{'infoAbout_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'infoAbout_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'infoAbout_html_title'|lang}"}

<div class="column_in legal-notice about-page">
{$aboutHtml|htmlspecialchars_decode}
</div>

{include file="includes/footer.tpl"}
