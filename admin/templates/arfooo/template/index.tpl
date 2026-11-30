{capture assign="crumbs"}<a href="{'/admin/template'|url}">{'menuMenuHeader_templates'|lang}</a> &gt; <a href="{'/admin/template'|url}">{'menuLeftTemplates_manage_templates'|lang}</a>{/capture}
{capture assign="h1"}{'templateIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="template" menu="templates" title="{'templateIndex_html_title'|lang}"}

<div class="column_in">
{'templateIndex_desc1'|lang}<br />
{'templateIndex_desc2'|lang}
</div>

{* Thèmes installés (dossiers de templates/) : aperçu, et choix de celui de l'annuaire *}
<div class="column_in_table2">
<form action="{'/admin/template/update'|url}" method="post" id="templateForm">
{include file='includes/listTop.tpl' listHeads="templateIndex_th_template_name Management"}
{foreach from=$themesList value=theme}
{assign var="name" value=$theme.folder}
<tr class="line{cycle values='1,2'}">
	<td><strong>{$theme.name}</strong>{if $theme.name != $name} <small>({$name})</small>{/if}{if $theme.description}<br /><small>{$theme.description}</small>{/if}</td>
	<td><a href="{"/admin/template/preview/$name"|url}">{'templateIndex_preview'|lang}</a> |
		<input type="radio" class="checkbox" name="templateName" value="{$name}" style="border:0px;"{if $name == $setting.templateName} checked="checked"{/if} />
		{if $name == $setting.templateName}
		<span class="text_green">{'templateIndex_enabled'|lang}</span>
		{else}
		<span class="text_red">{'templateIndex_disabled'|lang}</span>
		{/if}
	</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}

<div class="column_in_center">
<input type="submit" class="button" value="{'button_save'|lang}" />
</div>

</form>
</div>

{include file='includes/footer.tpl'}
