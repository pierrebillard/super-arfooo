{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/jquery-ui.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.adminFormTool.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/ad'|url}" title="{'Manage criteria'|lang}">{'menuLeftAd_manage_criteria'|lang}</a>{/capture}
{capture assign="h1"}{'adEditCriteria_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'adEditCriteria_html_title'|lang}"}

{* Nom et code HTML d'une publicité *}
<div class="column_in_table2">
<form action="{"/admin/ad/saveAdCriteriaEdit/$adCriteria.adCriterionId"|url}" method="post">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_medium" name="name" value="{$adCriteria.name}" />{/capture}
{include file='includes/row.tpl' rowKey="adEditCriteria_criteria_name"}
{capture assign="rowLabel"}{'adEditCriteria_form_title1'|lang} <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{'adEditCriteria_form_desc1'|lang}" />{/capture}{capture assign="rowField"}<textarea class="textarea_large" name="htmlContent" cols="50" rows="5">{$adCriteria.htmlContent}</textarea>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" /> <input type="button" class="button" value="{'button_delete'|lang}" id="deleteButton" onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', '{"/admin/ad/deleteCriteria/$adCriteria.adCriterionId"|url}');" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
