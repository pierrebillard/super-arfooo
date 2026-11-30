{capture assign="crumbs"}<a href="{'/admin/plugin'|url}">{'menuMenuHeader_plugins'|lang}</a> &gt; <a href="{'/admin/plugin'|url}">{'menuLeftPlugins_manage_plugins'|lang}</a>{/capture}
{capture assign="h1"}{'pluginIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="plugin" menu="plugins" title="{'pluginIndex_html_title'|lang}"}

{* Plugins installés (dossiers de plugins/) *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="pluginIndex_th_name Management" listCols="col1-1 col2-2"}
{foreach from=$plugins value=plugin}
<tr class="line{cycle values='1,2'}">
	<td>{$plugin}</td>
	<td><a href="{"/admin/plugin/edit/$plugin"|url}" class="link_green">{'plugin_details'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
