{* Guides, blog ou articles invités : liste d'une sorte (publier ou repasser en brouillon, modifier, voir, supprimer).
   Admin_GuideController::indexAction ; $labels : textes de la sorte, $listUrl, $addUrl, $sectionUrl : ses adresses *}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{$listUrl}">{$labels.menu}</a>{/capture}
{capture assign="h1"}{$labels.h1}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title=$labels.h1}

{if $notice == 'published' || $notice == 'unpublished' || $notice == 'deleted'}
<div class="column_in_good_version"><strong>{"guide_notice_$notice"|t}</strong></div>
{elseif $notice != ''}
<div class="column_in_bad_version"><strong>{"guide_error_$notice"|t}</strong></div>
{/if}

<div class="column_in">
<p>{$labels.desc}</p>
<p><a class="button" href="{$addUrl}">{$labels.add}</a>{if $guides} &nbsp; <a href="{$sectionUrl}" target="_blank">{$labels.view}</a>{/if}</p>
</div>

{if $guides}
<div class="column_in_table2">
{if $kind == 'article'}{include file='includes/listTop.tpl' listHeads="articleAdmin_col guideAdmin_col_partner guide_col_state guide_col_published guide_col_updated guide_col_actions"}
{elseif $kind == 'blog'}{include file='includes/listTop.tpl' listHeads="blogAdmin_col guide_col_state guide_col_published guide_col_updated guide_col_actions"}
{else}{include file='includes/listTop.tpl' listHeads="guide_col_guide guide_col_state guide_col_published guide_col_updated guide_col_actions"}{/if}
{foreach from=$guides value=g}
<tr class="line{cycle values='1,2'}">
	<td><a href="{"/admin/guide/edit/$g.guideId"|url}"><strong>{$g.title}</strong></a><br /><small>/{$g.slug}</small>{if $showLanguages} <small class="guide-lang" title="{'guide_language'|lang}">{$g.language}</small>{/if}</td>
	{if $kind == 'article'}<td>{$g.partnerName}{if $g.internalNote}<br /><small>{$g.internalNote}</small>{/if}</td>{/if}
	<td>
		<form action="{"/admin/guide/toggle/$g.guideId"|url}" method="post" class="inline-form">
		<input type="hidden" name="token" value="{$token}" />
		{if $g.active}<span class="partner-state partner-state-on">{'guide_state_on'|lang}</span>{else}<span class="partner-state partner-state-off">{'guide_state_off'|lang}</span>{/if}
		<button type="submit" class="link-button">{if $g.active}{'guide_unpublish'|lang}{else}{'guide_publish'|lang}{/if}</button>
		</form>
	</td>
	<td>{if $g.publishDay}{$g.publishDay}{else}-{/if}</td>
	<td>{$g.updateDay}</td>
	<td>
		<a href="{"/admin/guide/edit/$g.guideId"|url}">{'guide_edit'|lang}</a>
		{if $g.active} &nbsp;<a href="{$g.url}" target="_blank">{'guide_view'|lang}</a>{/if}
		<form action="{"/admin/guide/delete/$g.guideId"|url}" method="post" class="inline-form" data-confirm="{'guide_delete_confirm'|lang}" onsubmit="return confirm(this.getAttribute('data-confirm'));">
		<input type="hidden" name="token" value="{$token}" />
		<button type="submit" class="link-button link-danger">{'guide_delete'|lang}</button>
		</form>
	</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{else}
<div class="column_in"><p><strong>{$labels.empty}</strong></p></div>
{/if}

{include file='includes/footer.tpl'}
