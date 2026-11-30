{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.form.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/tag/indexOnLoad.js"}
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/tag'|url}">{'menuLeftIndex_manage_tags'|lang}</a>{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'tagIndex_html_title'|lang}" noTitle=1}

{* Tags (recherches enregistrées), les plus recherchés d'abord ; le nombre de recherches se corrige sur place *}
<div class="column_in_table">
{include file="includes/pageNavigation.tpl"}
{include file='includes/listTop.tpl' listHeads="tagIndex_th_tags tagIndex_th_search_times tagIndex_th_banned Management"}
{foreach from=$tags value=tag}
<tr class="line{cycle values='1,2'}" tagId="{$tag.tagId}">
	<td><a href="{"/admin/tag/show/$tag.tagId"|url}">{$tag.tag}</a></td>
	<td><form action="{"/admin/tag/saveTag/$tag.tagId"|url}" method="post" id="tagForm{$tag.tagId}"><input type="text" name="searchTimes" value="{$tag.searchTimes}" class="input_text_small" /> <a href="" class="link_green" execute="save">{'link_save'|lang}</a></form></td>
	<td>{if $tag.banned}<span class="text_red">{'Yes'|lang}</span>{else}<span class="text_green">{'No'|lang}</span>{/if}</td>
	<td><a href="{"/admin/tag/ban/$tag.tagId"|url}" class="link_red">{if $tag.banned}{'link_unban'|lang}{else}{'link_ban'|lang}{/if}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/tag/delete/$tag.tagId"|url}" class="link_red">{'link_delete'|lang}</a>
	</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
