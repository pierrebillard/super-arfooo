{* Partenaires : liens échangés avec d'autres sites (Annuaire > Partenaires dans l'administration) *}
{capture assign="metaDescription"}{'partnerIndex_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt; <a href="{'/partner'|url}" class="link_showarbo">{'partnerIndex_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'partnerIndex_h1'|lang}{/capture}
{include file="includes/pageTop.tpl" title="{'partnerIndex_html_title'|lang}"}

<div class="column_in">
<p>{'partnerIndex_intro'|lang}</p>
<ul class="partner-list">
{foreach from=$partners value=p}
	<li class="partner-item">
		{* Chaque partie est facultative : sans adresse, ni lien ni rel ; sans texte, la bannière seule (PartnerController) *}
		{if $p.imageSrc}{if $p.url}<a href="{$p.url}"{if $p.nofollow} rel="nofollow"{/if} class="partner-banner"><img src="{$p.imageSrc}" alt="{$p.imageAlt}" loading="lazy" /></a>{else}<span class="partner-banner"><img src="{$p.imageSrc}" alt="{$p.imageAlt}" loading="lazy" /></span>{/if}{/if}
		{if $p.name}{if $p.url}<a href="{$p.url}"{if $p.nofollow} rel="nofollow"{/if} class="partner-name">{$p.name}</a>{else}<span class="partner-name">{$p.name}</span>{/if}{/if}
		{if $p.description}<p class="partner-desc">{$p.description}</p>{/if}
	</li>
{/foreach}
</ul>
</div>

{* Texte rédigé dans Réglages > Page Partenaires (rien tant qu'il est vide) *}
{if !empty($partnerPageHtml)}
<div class="column_in page-text">
{$partnerPageHtml|htmlspecialchars_decode}
</div>
{/if}

{include file="includes/footer.tpl"}
