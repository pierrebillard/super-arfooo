{* Conditions d'utilisation : le texte saisi par l'administrateur, puis la mention du contrôle anti-robot
   de Cloudflare quand il est en service *}
{capture assign="metaDescription"}{'infoUseCondition_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt; <a href="{'/info/useCondition'|url}" class="link_showarbo">{'infoUseCondition_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'infoUseCondition_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'infoUseCondition_html_title'|lang}"}

<div class="column_in">
{$directoryCondition.description|htmlspecialchars_decode|nl2br}
</div>
{if $turnstileActive}
<div class="column_in">
<h2>{'infoUseCondition_antispam_title'|lang}</h2>
<p>{'infoUseCondition_antispam_text'|lang} <a href="{$turnstilePrivacyUrl}" rel="noopener" target="_blank">{'infoUseCondition_antispam_link'|lang}</a>.</p>
</div>
{/if}
{if $socialActive}
<div class="column_in" id="connexion-sociale">
<h2>{'infoUseCondition_social_title'|lang}</h2>
<p>{'infoUseCondition_social_text'|lang} <a href="{'/info/dataDeletion'|url}">{'infoUseCondition_social_link'|lang}</a>.</p>
</div>
{/if}

{include file="includes/footer.tpl"}
