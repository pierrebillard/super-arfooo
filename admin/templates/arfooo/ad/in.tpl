{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/ad/jquery.adEditor.js /admin/javascript/ad/inOnLoad.js"}
<script>
setting.adPage = "{$adPage}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; {$adPageDescription}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'adIn_html_title'|lang} $adPageDescription" noTitle=1}

{* Publicités d'une page standard (nouveautés, tops, recherche, contact...) ; affichées une fois les réglages chargés *}
<form id="editAdsForm" style="visibility:hidden">
<div class="title_h_1">
<h1>{'adIn_h1'|lang} {$adPageDescription}</h1>
</div>
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody>
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adIn_activate"}
</tbody>
</table>
</div>

<div class="title_h_2">
<h2>{'adIn_h2'|lang}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {$adPageDescription}{/capture}
{capture assign="adsMiddle"}
{if $itemsPerPage}
{include file='ad/listSlots.tpl' slotsTitle=$adPageDescription slotsCount=$itemsPerPage}
{else}
<div class="ads_show_arbo">
{$slotsArbo}
</div>
{/if}
{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
