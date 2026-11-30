{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/campaign/filter'|url}">{'campaignFilter_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'campaignFilter_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'campaignFilter_html_title'|lang}"}

<div class="column_in">
{'campaignFilter_desc1'|lang}<br />
{'campaignFilter_desc2'|lang}<br /><br />
{'campaignFilter_desc3'|lang}<br />
{'campaignFilter_desc4'|lang}<br /><br />
<b>{'campaignFilter_desc5'|lang}</b><br />
{'campaignFilter_desc6'|lang}<br />
{'campaignFilter_desc7'|lang}
</div>

{* Paramètres d'adresse ignorés pour reconnaître une campagne : ajout (un par ligne) et retrait *}
<div class="title_h_2">
<h2>{'campaignFilter_add_filters'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/campaign/saveNewFilter'|url}" method="post">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<textarea class="textarea_large" name="filters" cols="50" rows="5"></textarea>{/capture}
{include file='includes/row.tpl' rowKey="campaignFilter_filters"}
{capture assign="rowField"}<input type="submit" class="button" value="{'campaignFilter_add'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

<div class="title_h_2">
<h2>{'campaignFilter_remove_filters'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/campaign/deleteFilter'|url}" method="post">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<select id="unban" name="filters[]" multiple="multiple" size="5" style="width: 250px">{html_options options=$filters}</select>{/capture}
{include file='includes/row.tpl' rowKey="campaignFilter_filters"}
{capture assign="rowField"}<input type="submit" class="button" value="{'campaignFilter_remove'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
