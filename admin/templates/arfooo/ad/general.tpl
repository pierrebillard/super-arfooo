{* Interrupteur « Activer la publicité » d'une page (champ general, sur Non au départ ; réglé par jquery.adEditor.js) *}
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody>
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>
