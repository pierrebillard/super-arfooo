{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/admin/javascript/setting/emailOnLoad.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/email'|url}">{'menuLeftSettings_email'|lang}</a> &gt; {$message.userText}{/capture}
{capture assign="pageTitle"}{'settingEditEmail_h1'|lang} {$message.userText}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingEditEmail_html_title'|lang} $message.userText" h1=$pageTitle}

{* Un message : description (messages créés par l'administrateur), objet (sauf le pied de la lettre), texte *}
{capture assign="tagRestoredText"}{'settingEditEmail_tag_restored'|lang}{/capture}
{capture assign="tagRequiredText"}{'settingEditEmail_tag_required'|lang}{/capture}
{if $tagRestored}<div class="column_in_bad_version">{$tagRestoredText|replace:'%s':$requiredTag}</div>{/if}
{if $requiredTag}<div class="column_in"><p>{$tagRequiredText|replace:'%s':$requiredTag}</p></div>{/if}
<div class="column_in_table2">
<form action="{'/admin/setting/saveEditMessage'|url}" method="post" id="newEmailForm">
<input type="hidden" name="messageId" value="{$message.messageId}" >
<table class="table2" cellspacing="1">
<col class="col5-1" /><col class="col5-2" />
<tbody>
{if $message.userDefined}
{capture assign="rowField"}<input type="text" class="input_text_large" name="userText" value="{$message.userText}" />{/capture}
{include file='includes/row.tpl' rowKey="settingEmail_name"}
{/if}
{if $message.messageId != "newsletterFooter" && $message.messageId != "webmasterContact"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="title" value="{$message.title}" />{/capture}
{include file='includes/row.tpl' rowKey="settingEditEmail_subject"}
{/if}
{capture assign="rowField"}{include file='setting/autocodes.tpl'}<textarea class="textarea_extra_large" name="description" cols="50" rows="5">{$message.description}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingEmail_text"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
