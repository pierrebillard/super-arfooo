{* Guides : liste (publier ou repasser en brouillon, modifier, voir, supprimer). Admin_GuideController::indexAction *}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/guide'|url}">{'menuLeftIndex_manage_guides'|lang}</a>{/capture}
{capture assign="h1"}{'guideIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'guideIndex_h1'|lang}"}

{if $notice == 'published' || $notice == 'unpublished' || $notice == 'deleted'}
<div class="column_in_good_version"><strong>{"guide_notice_$notice"|t}</strong></div>
{elseif $notice != ''}
<div class="column_in_bad_version"><strong>{"guide_error_$notice"|t}</strong></div>
{/if}

<div class="column_in">
<p>{'guideIndex_desc'|lang}</p>
<p><a class="button" href="{'/admin/guide/add'|url}">{'guideIndex_add'|lang}</a>{if $guides} &nbsp; <a href="{'/guide'|url}" target="_blank">{'guideIndex_view'|lang}</a>{/if}</p>
</div>

{if $guides}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="guide_col_guide guide_col_state guide_col_published guide_col_updated guide_col_actions"}
{foreach from=$guides value=g}
<tr class="line{cycle values='1,2'}">
	<td><a href="{"/admin/guide/edit/$g.guideId"|url}"><strong>{$g.title}</strong></a><br /><small>/{$g.slug}</small></td>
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
<div class="column_in"><p><strong>{'guideIndex_empty'|lang}</strong></p></div>
{/if}

{include file='includes/footer.tpl'}
