{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/tiny_mce/basic_config.js'|resurl}"></script>
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'description');</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/description'|url}">{'menuLeftSettings_dir_desc'|lang}</a>{/capture}
{capture assign="h1"}{'settingDescription_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingDescription_html_title'|lang}"}
{if $saved}<div class="column_in_good_version">{'settingCondition_saved'|lang}</div>{/if}

<div class="column_in">
{'settingDescription_desc1'|lang}<br />
{'settingDescription_desc2'|lang}<br />
{'settingDescription_desc3'|lang}
</div>

{* Présentation de l'annuaire (accueil) : titre et texte du message directoryDescription *}
<div class="column_in_table">
<form action="{'/admin/setting/saveEditMessage'|url}" method="post">
<input type="hidden" name="messageId" value="{$message.messageId}" >
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_large" name="title" value="{$message.title}" />{/capture}
{include file='includes/row.tpl' rowKey="settingDescription_title"}
{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="description">{$message.description}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingDescription_desc"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
