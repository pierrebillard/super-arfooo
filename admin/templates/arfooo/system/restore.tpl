{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system/restore'|url}">{'menuLeftSystem_restore'|lang}</a>{/capture}
{capture assign="h1"}{'systemRestore_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemRestore_html_title'|lang}"}

{* Résultat de la restauration qui vient d'être lancée *}
{if $restoreError}
<div class="column_in_bad_version"><strong>{'systemRestore_error'|lang}</strong> {$restoreError}</div>
{elseif $restoreDone}
<div class="column_in_good_version"><strong>{'systemRestore_done'|lang}</strong> ({$restoreQueries})</div>
{/if}

<div class="column_in">
{'systemRestore_desc1'|lang}<br />
{'systemRestore_desc2'|lang}<br /><br />
<strong>{'systemRestore_desc3'|lang}<br /><br />
{'systemRestore_desc4'|lang}
{'systemRestore_desc5'|lang}<br />
{'systemRestore_desc6'|lang}</strong>
</div>

{* Envoi d'un fichier de sauvegarde, qui remplace le contenu de la base *}
<div class="column_in_table2">
<form action="{'/admin/system/restore'|url}" method="post" enctype="multipart/form-data">
<input type="hidden" name="token" value="{$token}" />
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="file" class="input_text_medium" style="width:247px;" name="backupFile" />{/capture}
{include file='includes/row.tpl' rowKey="systemRestore_backup_file"}
{capture assign="rowField"}<input type="submit" class="button" value="{'systemRestore_button_restore'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
