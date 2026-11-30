{* Partenaires : liste (afficher ou masquer, modifier, retirer) puis formulaire d'ajout. Admin_PartnerController::indexAction *}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/partner'|url}">{'menuLeftIndex_manage_partners'|lang}</a>{/capture}
{capture assign="h1"}{'partnerIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'partnerIndex_h1'|lang}"}

{if $notice == 'added' || $notice == 'saved' || $notice == 'deleted' || $notice == 'display_saved'}
<div class="column_in_good_version"><strong>{"partner_notice_$notice"|t}</strong></div>
{elseif $notice != ''}
<div class="column_in_bad_version"><strong>{"partner_error_$notice"|t}</strong></div>
{/if}

<div class="column_in">
<p>{'partnerIndex_desc'|lang}</p>
{if $partners && $partnersDisplay != 'home'}<p><a href="{'/partner'|url}" target="_blank">{'partnerIndex_view'|lang}</a></p>{/if}
</div>

{* Où s'affichent les partenaires : page dédiée, bas de l'accueil, ou les deux (réglage partnersDisplay) *}
<div class="column_in">
<form action="{'/admin/partner/saveDisplay'|url}" method="post" class="partner-display">
<input type="hidden" name="token" value="{$token}" />
<p><strong>{'partner_display_title'|lang}</strong></p>
<label class="inline-check"><input type="radio" name="partnersDisplay" value="page"{if $partnersDisplay == 'page'} checked="checked"{/if} /> {'partner_display_page'|lang}</label><br />
<label class="inline-check"><input type="radio" name="partnersDisplay" value="home"{if $partnersDisplay == 'home'} checked="checked"{/if} /> {'partner_display_home'|lang}</label><br />
<label class="inline-check"><input type="radio" name="partnersDisplay" value="both"{if $partnersDisplay == 'both'} checked="checked"{/if} /> {'partner_display_both'|lang}</label>
<p><input type="submit" class="button" value="{'button_save'|lang}" /></p>
</form>
</div>

{if $partners}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="partner_col_partner partner_col_link partner_col_position partner_col_state partner_col_actions"}
{foreach from=$partners value=p}
<tr class="line{cycle values='1,2'}">
	<td>{if $p.imageSrc}<img class="partner-thumb" src="{$p.imageSrc}" alt="" loading="lazy" />{/if}{if $p.name}<strong>{$p.name}</strong>{else}<span class="partner-muted">{'partner_image_only'|lang}</span>{/if}{if $p.description}<br /><small>{$p.description|truncate:90}</small>{/if}</td>
	<td>{if $p.url}<a href="{$p.url}" target="_blank" rel="noopener">{$p.url|replace:'https://':''|replace:'http://':''|truncate:45}</a><br /><small>{if $p.nofollow}nofollow{else}dofollow{/if}</small>{else}<span class="partner-muted">{'partner_no_link'|lang}</span>{/if}</td>
	<td>{$p.position}</td>
	<td>
		<form action="{"/admin/partner/toggle/$p.partnerId"|url}" method="post" class="inline-form">
		<input type="hidden" name="token" value="{$token}" />
		{if $p.active}<span class="partner-state partner-state-on">{'partner_state_on'|lang}</span>{else}<span class="partner-state partner-state-off">{'partner_state_off'|lang}</span>{/if}
		<button type="submit" class="link-button">{if $p.active}{'partner_hide'|lang}{else}{'partner_show'|lang}{/if}</button>
		</form>
	</td>
	<td>
		<a href="{"/admin/partner/edit/$p.partnerId"|url}">{'partner_edit'|lang}</a>
		<form action="{"/admin/partner/delete/$p.partnerId"|url}" method="post" class="inline-form" data-confirm="{'partner_delete_confirm'|lang}" onsubmit="return confirm(this.getAttribute('data-confirm'));">
		<input type="hidden" name="token" value="{$token}" />
		<button type="submit" class="link-button link-danger">{'partner_delete'|lang}</button>
		</form>
	</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{else}
<div class="column_in"><p><strong>{'partnerIndex_empty'|lang}</strong></p></div>
{/if}

<div class="title_h_2">
<h2>{'partnerIndex_add_h2'|lang}</h2>
</div>
<div class="column_in_table">
{capture assign="formAction"}{'/admin/partner/saveNew'|url}{/capture}
{include file='partner/form.tpl' formButton="{'partner_button_add'|lang}"}
</div>

{include file='includes/footer.tpl'}
