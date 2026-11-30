{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /admin/javascript/ad/jquery.adEditor.js /javascript/jquery/jquery-validate/jquery.validate.js /javascript/jquery/jquery.form.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/keyword/indexOnLoad.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<script type="text/javascript">
tinyMCE.execCommand('mceAddControl', false, 'keywordDescription');
setting.adPage = "letter{$selectedLetter}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/keyword'|url}">{'menuLeftIndex_manage_keywords'|lang}</a>{/capture}
{capture assign="h1"}{'keywordIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'keywordLetter_html_title'|lang} $selectedLetter"}

{include file='keyword/letters.tpl'}

{* Mots-clés de l'initiale, regroupés par leurs premières lettres *}
<div class="title_h_2">
<h2>{'keywordLetter_h2'|lang} {$selectedLetter}</h2>
</div>
<div class="menukeyword">
<ul>
{foreach from=$keywordGroups key=groupPrefix value=keywordGroup}
<li><a href="#{$groupPrefix|ucfirst}" title="{$groupPrefix|ucfirst}">{$groupPrefix|ucfirst}</a></li>
{/foreach}
</ul>
</div>

{foreach from=$keywordGroups key=groupPrefix value=keywordGroup}
<div class="title_h_2">
<h2><a name="{$groupPrefix|ucfirst}">{$groupPrefix|ucfirst}</a></h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="keywordLetter_th_name Management"}
{foreach from=$keywordGroup.keywords value=keyword}
<tr class="line{cycle values='1,2'}">
	<td><a href="{"/admin/keyword/show/$keyword.keywordId"|url}" title="{$keyword.keyword}">{$keyword.keyword}</a></td>
	<td><a href="{"/admin/keyword/edit/$keyword.keywordId"|url}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/keyword/delete/$keyword.keywordId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>
{/foreach}

{include file='keyword/newForm.tpl'}

{* Publicités de la page de cette initiale *}
<form id="editAdsForm">
<div class="title_h_1">
<h2>{'keywordLetter_h2_ad'|lang} {$selectedLetter}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>
<div class="title_h_2">
<h2>{'keywordLetter_h2_ad'|lang} {$selectedLetter}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {'keywordLetter_keyword'|lang}{/capture}
{capture assign="slotsTitle"}{'keywordLetter_h2'|lang} {$selectedLetter}{/capture}
{capture assign="slotsText"}{'keywordLetter_keyword'|lang}{/capture}
{capture assign="adsMiddle"}{include file='ad/listSlots.tpl'}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
