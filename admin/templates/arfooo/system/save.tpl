{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system/save'|url}">{'menuLeftSystem_save'|lang}</a>{/capture}
{capture assign="h1"}{'systemSave_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemSave_html_title'|lang}"}

{if !empty($backupError)}<div class="column_in_bad_version"><strong>{$backupError}</strong></div>{/if}
<div class="column_in">
{'systemSave_desc1'|lang}<br />
{'systemSave_desc2'|lang}<br /><br />
<strong>{'systemRestore_desc3'|lang}</strong>
</div>

{* Sauvegarde de la base : fichier compressé ou texte, téléchargé, gardé dans save/ ou les deux *}
<div class="column_in_table2">
<form action="{'/admin/system/save'|url}" method="post">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="radio" name="fileType" value="gz" checked="checked" /> {'systemRestore_file_gzip'|lang} &nbsp;&nbsp;<input type="radio" name="fileType" value="sql" /> {'systemRestore_file_text'|lang}{/capture}
{include file='includes/row.tpl' rowKey="systemRestore_file_type"}
{capture assign="rowField"}<input type="radio" name="saveMethod" value="store|download" checked="checked" /> {'systemSave_action_both'|lang} &nbsp;&nbsp;<input type="radio" name="saveMethod" value="download" /> {'systemSave_action_dl'|lang} &nbsp;&nbsp;<input type="radio" name="saveMethod" value="store" /> {'systemSave_action_store'|lang}{/capture}
{include file='includes/row.tpl' rowKey="systemSave_action"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
