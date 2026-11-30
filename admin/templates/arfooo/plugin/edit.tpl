{capture assign="crumbs"}<a href="{'/admin/plugin'|url}">{'menuMenuHeader_plugins'|lang}</a> &gt; <a href="{'/admin/plugin'|url}">{'menuLeftPlugins_manage_plugins'|lang}</a>{/capture}
{capture assign="h1"}{'pluginEdit_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="plugin" menu="plugins" title="{'pluginEdit_html_title'|lang}"}

{* Présentation du plugin, puis ses pages d'administration *}
<div class="column_in">
{$pluginDescription|nl2br}
</div>

<div class="title_h_2">
<h2>{'pluginEdit_h2'|lang}</h2>
</div>
<div class="column_in">
{foreach from=$pluginFunctions item=function}
<p>
<b><a href="{$function.action|url}">{$function.action}</a></b><br/>
{$function.description}
</p>
{/foreach}
</div>

{include file='includes/footer.tpl'}
