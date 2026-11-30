{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<script>
tinyMCE.execCommand('mceAddControl', false, 'keywordDescription');
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/keyword'|url}">{'menuLeftIndex_manage_keywords'|lang}</a>{/capture}
{capture assign="h1"}{'keywordEdit_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'keywordEdit_html_title'|lang}"}

{* Nom et texte de présentation du mot-clé *}
<div class="column_in_table2">
<form action="{"/admin/keyword/saveEdit/$keywordId"|url}" method="post">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="keyword" value="{$keyword.keyword}" />{/capture}
{include file='includes/row.tpl' rowKey="keywordEdit_name"}
{capture assign="rowLabel"}{'keywordEdit_text_description'|lang} <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{'keywordEdit_text_description_desc'|lang}" />{/capture}{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="keywordDescription">{$keyword.description}</textarea>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="submit" class="button2" value="{'button_edit'|lang}" />
		<input type="button" class="button2" value="{'button_delete'|lang}" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/keyword/delete/$keywordId"|url}')" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
