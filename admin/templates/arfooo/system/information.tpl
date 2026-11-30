{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system/information'|url}">{'menuLeftSystem_infos'|lang}</a>{/capture}
{capture assign="h1"}{'systemInfo_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemInfo_html_title'|lang}"}

{* Dossiers : install/ doit avoir disparu, les autres doivent accepter l'écriture *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="settingIndex_explain settingIndex_value" listCols="col1-1 col2-2"}
<tr class="line1">
	<td>{'systemInfo_install_dir'|lang}</td>
	<td>{if $installDirExists}<span class="text_red">{'Yes'|lang}</span>{else}<span class="text_green">{'No'|lang}</span>{/if}</td>
</tr>
{include file='system/writableRow.tpl' dirKey="systemInfo_cache_dir" dirWritable=$cacheDirWritable}
{include file='system/writableRow.tpl' dirKey="systemInfo_save_dir" dirWritable=$saveDirWritable}
{include file='system/writableRow.tpl' dirKey="systemInfo_uploads_img_cat_dir" dirWritable=$imagesCategoriesDirWritable}
{include file='system/writableRow.tpl' dirKey="systemInfo_uploads_img_thumbs_dir" dirWritable=$imagesThumbsDirWritable}
{include file='includes/listBottom.tpl'}
</div>

{* Versions du serveur *}
<div class="title_h_2">
<h2>{'systemInfo_h2'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="settingIndex_explain settingIndex_value" listCols="col1-1 col2-2"}
<tr class="line1">
	<td>{'systemInfo_php_version'|lang}</td>
	<td><span class="text_green">{$phpVersion}</span></td>
</tr>
<tr class="line2">
	<td>{'systemInfo_mysql_version'|lang}</td>
	<td><span class="text_green">{$databaseVersion}</span></td>
</tr>
<tr class="line1">
	<td>{'systemInfo_template_version'|lang}</td>
	<td><span class="text_green">2.10</span></td>
</tr>
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
