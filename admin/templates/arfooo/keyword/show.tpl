{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/ad/jquery.adEditor.js /admin/javascript/keyword/showOnLoad.js"}
<script type="text/javascript">
setting.adPage = "keyword{$keyword.keywordId}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/keyword'|url}">{'menuLeftIndex_manage_keywords'|lang}</a>{/capture}
{capture assign="h1"}{'keywordShow_h1'|lang} {$keyword.keyword}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'keywordShow_html_title'|lang} $keyword.keyword"}

{* Fiches rattachées à ce mot-clé *}
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="keywordLetter_th_name keywordShow_th_banned Management"}
{foreach from=$keywordSites value=site}
{assign var="editLink" value="/admin/site/edit/$site.siteId"|url}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$editLink}" title="{$site.siteTitle}">{$site.siteTitle}</a></td>
	<td>{if $site.status == 'banned'}<span class="text_red">{'Yes'|lang}</span>{else}<span class="text_green">{'No'|lang}</span>{/if}</td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a> |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/site/delete/$site.siteId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{* Publicités de la page de ce mot-clé ; affichées une fois les réglages chargés *}
<form id="editAdsForm" style="visibility:hidden">
<div class="title_h_2">
<h2>{'keywordShow_h2_ad'|lang} {$keyword.keyword}</h2>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowLabel"}{'keywordShow_predefine_ad'|lang} <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{'keywordShow_predefine_ad_desc1'|lang} {'keywordShow_predefine_ad_desc2'|lang}" />{/capture}{capture assign="rowField"}<input type="radio" name="predefine" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="predefine" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>
<div class="title_h_2">
<h2>{'keywordShow_h2_ad'|lang} {$keyword.keyword}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {$keyword.keyword}{/capture}
{capture assign="slotsTitle"}{'keywordLetter_keyword'|lang}{/capture}
{capture assign="adsMiddle"}{include file='ad/listSlots.tpl' slotsCount=$setting.sitesPerPageInKeywords}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
