{* Modification d'un partenaire. Admin_PartnerController::editAction *}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/partner'|url}">{'menuLeftIndex_manage_partners'|lang}</a> &gt; {if $form.name}{$form.name}{else}{'partner_image_only'|lang}{/if}{/capture}
{capture assign="h1"}{'partnerEdit_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'partnerEdit_h1'|lang}"}

{if $notice != ''}<div class="column_in_bad_version"><strong>{"partner_error_$notice"|t}</strong></div>{/if}

<div class="column_in_table">
{capture assign="formAction"}{"/admin/partner/saveEdit/$partnerId"|url}{/capture}
{include file='partner/form.tpl' formButton="{'button_save'|lang}"}
</div>
<div class="column_in"><p><a href="{'/admin/partner'|url}">{'partner_back'|lang}</a></p></div>

{include file='includes/footer.tpl'}
