{* Suppression des données (1.5.0) : adresse donnée à Facebook comme « instructions de suppression des données » *}
{capture assign="metaDescription"}{'infoDataDeletion_meta_description'|lang}{/capture}
{assign var="metaRobots" value="noindex, follow"}
{capture assign="crumbs"}&gt; <a href="{'/info/dataDeletion'|url}" class="link_showarbo">{'infoDataDeletion_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'infoDataDeletion_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'infoDataDeletion_html_title'|lang}"}

<div class="column_in legal-notice">
<h2>{'infoDataDeletion_account_title'|lang}</h2>
<p>{'infoDataDeletion_account_text'|lang}</p>
<p><a class="button" href="{'/contact'|url}">{'infoDataDeletion_contact'|lang}</a></p>
<h2>{'infoDataDeletion_unlink_title'|lang}</h2>
<p>{'infoDataDeletion_unlink_text'|lang}</p>
</div>

{include file="includes/footer.tpl"}
