{* Mentions légales : le texte saisi par l'administrateur (Réglages > Mentions légales) *}
{capture assign="metaDescription"}{'infoLegalNotice_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt; <a href="{'/info/legalNotice'|url}" class="link_showarbo">{'infoLegalNotice_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'infoLegalNotice_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'infoLegalNotice_html_title'|lang}"}

<div class="column_in legal-notice">
{$legalNoticeHtml|htmlspecialchars_decode}
</div>

{include file="includes/footer.tpl"}
