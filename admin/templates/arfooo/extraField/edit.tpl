{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery.js /javascript/jquery/jquery.autoFill.js /javascript/jquery/jquery-validate/jquery.validate.js /javascript/jquery/jquery.tablednd.js"}
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/extraField/optionRows.js /admin/javascript/extraField/editOnLoad.js"}
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
<script>
setting.extraField = {$extraFieldJson|htmlspecialchars_decode};
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/category'|url}">{'menuLeftIndex_site_cat'|lang}</a>{/capture}
{capture assign="h1"}{'extraFieldEdit_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'extraFieldEdit_html_title'|lang}"}

{* Modification d'un champ supplémentaire ; retour à la page d'où l'on vient (returnUrl) *}
<div class="column_in_table2">
<form action="{'/admin/extraField/saveField'|url}" method="post" id="editExtraFieldForm">
<input type="hidden" name="fieldId" value=""/>
<input type="hidden" name="returnUrl" value="{$returnUrl}"/>
<table class="table2" cellspacing="1">
<col class="col7-1" /><col class="col7-2" />
{include file='extraField/fields.tpl' fieldEdit=1}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_edit'|lang}" />
		<input type="button" name="delete" class="button2" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/extraField/delete/$extraField.fieldId"|url}');" />
{/capture}
{include file='includes/row.tpl'}
</table>
</form>
</div>

{include file='includes/footer.tpl'}
