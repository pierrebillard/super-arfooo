{* Texte libre d'une page publique (SettingController::pageTextAction) : encadré de la page Contact ou texte de la
   page Partenaires. Même éditeur que la page À propos ; vide = la page reste comme avant. *}
{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/tiny_mce/basic_config.js'|resurl}"></script>
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'description');</script>
{/capture}
{if $page == 'contact'}
{capture assign="pageTextName"}{'menuLeftSettings_contactPage'|lang}{/capture}
{capture assign="pageTextH1"}{'settingPageText_contact_h1'|lang}{/capture}
{capture assign="pageTextDesc"}{'settingPageText_contact_desc'|lang}{/capture}
{capture assign="pageTextClosed"}{'settingPageText_contact_closed'|lang}{/capture}
{else}
{capture assign="pageTextName"}{'menuLeftSettings_partnerPage'|lang}{/capture}
{capture assign="pageTextH1"}{'settingPageText_partner_h1'|lang}{/capture}
{capture assign="pageTextDesc"}{'settingPageText_partner_desc'|lang}{/capture}
{capture assign="pageTextClosed"}{'settingPageText_partner_closed'|lang}{/capture}
{/if}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/pageText/'|cat:$page|url}">{$pageTextName}</a>{/capture}
{capture assign="h1"}{$pageTextH1}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title=$pageTextName}

{if $saved}<div class="column_in_good_version">{'settingPageText_saved'|lang}{if !$textEmpty && $pageOpen} <a href="{$publicUrl|url}" target="_blank">{'settingPageText_view'|lang}</a>{/if}</div>{/if}
{if !$pageOpen}<div class="column_in_bad_version">{$pageTextClosed}</div>{/if}
<div class="column_in">
<p>{$pageTextDesc}</p>
</div>

<div class="column_in_table">
<form action="{'/admin/setting/saveEditMessage'|url}" method="post">
<input type="hidden" name="messageId" value="{$messageId}" >
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="description">{if $message}{$message.description}{/if}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingPageText_text"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
