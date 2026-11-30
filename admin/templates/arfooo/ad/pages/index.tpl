{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/ad/jquery.adEditor.js /admin/javascript/ad/inOnLoad.js"}
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
<script>
setting.adPage = "{$adPage}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/ad/in/index'|url}">{'menuLeftAd_ad_index'|lang}</a>{/capture}
{capture assign="h1"}{'adPagesIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'adPagesIndex_html_title'|lang}"}

{* Publicités de la page d'accueil *}
<form id="editAdsForm">
<div class="column_in_table2">
<table class="table2" cellspacing="1">
<col class="col3"/><col class="col4"/>
<tbody>
{capture assign="rowField"}<input type="radio" name="general" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="general" value="0" checked="checked"/> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="adPagesAll_activate_ad"}
</tbody>
</table>
</div>

<div class="title_h_2">
<h2>{'adPagesIndex_h2'|lang}</h2>
</div>
{capture assign="adsMiddle"}
<div class="ads_column_in_select2">
<select name="overCategories">
{html_options options=$adCriterias}
</select>
</div>
<div class="ads_title_out">
<div class="ads_title">
{'adPagesIndex_directory_title'|lang}
</div>
</div>
<div class="ads_column_in">
{'adPagesIndex_category'|lang} 1 {'adPagesIndex_category'|lang} 2<br />
{'adPagesIndex_category'|lang} 3 {'adPagesIndex_category'|lang} 4
</div>
{include file='ad/slot.tpl' slot="underCategories"}
<div class="ads_column_in">
{'adPagesIndex_random_websites'|lang}
</div>
{include file='ad/slot.tpl' slot="underRandomSites"}
<div class="ads_column_in">
{'adPagesIndex_directory_description'|lang}
</div>
{include file='ad/slot.tpl' slot="underIntroductionText"}
{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
