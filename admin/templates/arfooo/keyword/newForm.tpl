{* Formulaire d'ajout d'un mot-clé (nom contrôlé par keyword/indexOnLoad.js, description dans l'éditeur) *}
<div class="title_h_2">
<h2>{'keywordIndex_h2'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/keyword/saveNew'|url}" method="post" id="newKeywordForm">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="keyword" value="" />{/capture}
{include file='includes/row.tpl' rowKey="keywordEdit_name"}
{capture assign="rowLabel"}{'keywordEdit_text_description'|lang} <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{'keywordEdit_text_description_desc'|lang}" />{/capture}{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="keywordDescription"></textarea>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_create'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>
