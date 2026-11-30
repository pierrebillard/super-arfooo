{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/jquery-ui.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.adminFormTool.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/site/search'|url}">{'menuLeftIndex_search'|lang}</a>{/capture}
{capture assign="h1"}{'siteSearch_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'siteSearch_html_title'|lang}"}

{* Recherche d'une fiche par son adresse *}
<div class="column_in">
<form action="{'/admin/site/search'|url}" method="post">
{'siteSearch_desc1'|lang}<br /><br />
<input type="text" class="input_text_medium" name="searchedUrl" value="" /> <input type="submit" class="button" value="{'siteSearch_button_search'|lang}" />
</form>
</div>

<div class="title_h_2">
<h2>{'siteSearch_h2'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="siteSearch_th_website_name siteSearch_th_url siteSearch_th_ban siteSearch_th_backlink Management"}
{foreach from=$sites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$editLink}" title="{$site.siteTitle}">{$site.siteTitle}</a></td>
	<td><a href="{$editLink}" title="{$site.siteTitle}">{$site.url}</a></td>
	<td>{if $site.status == 'banned'}<span class="text_red">{'Yes'|lang}</span>{else}<span class="text_green">{'No'|lang}</span>{/if}</td>
	<td>{if $site.returnBond == ''}<span class="text_red">{'No'|lang}</span>{else}<span class="text_green">{'Yes'|lang}</span>{/if}</td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/site/delete/$site.siteId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
