{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/ad/jquery.adEditor.js /admin/javascript/tag/showOnLoad.js"}
<script type="text/javascript">
setting.adPage = "tag{$tag.tagId}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/tag'|url}">{'menuLeftIndex_manage_tags'|lang}</a> &gt; {$tag.tag}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'tagShow_html_title'|lang} $tag.tag" noTitle=1}

{* Publicités de la page de ce tag ; affichées une fois les réglages chargés *}
<form id="editAdsForm" style="visibility:hidden">
<div class="title_h_2">
<h1>{'tagShow_h1'|lang} {$tag.tag}</h1>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3" /><col class="col4" />
<tbody>
{capture assign="rowField"}<input type="radio" name="predefine" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="predefine" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="tagShow_predefine_ad"}
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>
<div class="title_h_2">
<h2>{'tagShow_h1'|lang} {$tag.tag}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {$tag.tag}{/capture}
{capture assign="adsMiddle"}{include file='ad/listSlots.tpl' slotsTitle=$tag.tag slotsCount=$setting.sitesPerPageInSearch}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
