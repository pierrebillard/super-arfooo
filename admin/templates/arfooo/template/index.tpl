{capture assign="crumbs"}<a href="{'/admin/template'|url}">{'menuMenuHeader_templates'|lang}</a> &gt; <a href="{'/admin/template'|url}">{'menuLeftTemplates_manage_templates'|lang}</a>{/capture}
{capture assign="h1"}{'templateIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="template" menu="templates" title="{'templateIndex_html_title'|lang}"}

{if $appliedName}<div class="column_in_good_version theme-applied" role="status"><strong>{'templateIndex_applied'|lang} {$appliedName}.</strong></div>{/if}

<div class="column_in">
<p>{'templateIndex_desc1'|lang} {'templateIndex_desc_appearance'|lang} <a href="{'/admin/setting/appearance'|url}">{'appearance_title'|lang}</a>.</p>
<p><small>{'templateIndex_desc2'|lang}</small></p>
</div>

{* Thèmes installés (dossiers de templates/), en cartes : vignette (fichier « preview » de theme.json, sinon un aplat
   aux couleurs du thème), aperçu, et un bouton par carte pour l'utiliser. Admin_TemplateController::indexAction *}
<ul class="theme-grid">
{foreach from=$themesList value=theme}
{assign var="name" value=$theme.folder}
<li class="theme-card{if $theme.active} is-active{/if}">
<div class="theme-card__thumb{if $theme.dark} is-dark{/if}" style="--theme-accent: {$theme.accent};">
{if $theme.preview}<img src="{$theme.preview}" alt="" loading="lazy" />{else}
<span class="theme-mock" aria-hidden="true"><span class="theme-mock__bar"><i></i><b></b></span><span class="theme-mock__title"></span><span class="theme-mock__cards"><i></i><i></i><i></i></span><span class="theme-mock__button"></span></span>
{/if}
{if $theme.active}<span class="theme-card__badge">{'templateIndex_enabled'|lang}</span>{/if}
</div>
<div class="theme-card__body">
<h2 class="theme-card__name">{$theme.name}{if $theme.name != $name} <small>({$name})</small>{/if}</h2>
{if $theme.description}<p class="theme-card__desc">{$theme.description}</p>{/if}
</div>
<div class="theme-card__actions">
{if $theme.active}
<span class="theme-card__current">{'templateIndex_in_use'|lang}</span>
<a href="{'/admin/setting/appearance'|url}">{'templateIndex_to_appearance'|lang}</a>
{else}
<form action="{'/admin/template/update'|url}" method="post" class="inline-form">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="templateName" value="{$name}" />
<button type="submit" class="button theme-card__use">{'templateIndex_use'|lang}</button>
</form>
<a href="{"/admin/template/preview/$name"|url}">{'templateIndex_preview'|lang}</a>
{/if}
</div>
</li>
{/foreach}
</ul>

{include file='includes/footer.tpl'}
