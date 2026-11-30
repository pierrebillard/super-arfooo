{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/tiny_mce/basic_config.js'|resurl}"></script>
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'description');</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/about'|url}">{'menuLeftSettings_about'|lang}</a>{/capture}
{capture assign="h1"}{'settingAbout_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingAbout_html_title'|lang}"}

{if $saved}<div class="column_in_good_version">{'settingAbout_saved'|lang}{if !$aboutEmpty} <a href="{'/info/about'|url}" target="_blank">{'settingAbout_view'|lang}</a>{/if}</div>{/if}
{if $aboutEmpty}<div class="column_in_bad_version">{'settingAbout_empty'|lang}</div>{/if}
<div class="column_in">
<p>{'settingAbout_desc'|lang}</p>
</div>

{* Page « À propos » : texte du message aboutPage, modifié avec l'éditeur ; vide = pas de page publique *}
<div class="column_in_table">
<form action="{'/admin/setting/saveEditMessage'|url}" method="post">
<input type="hidden" name="messageId" value="aboutPage" >
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="description">{if $message}{$message.description}{/if}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingAbout_text"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
