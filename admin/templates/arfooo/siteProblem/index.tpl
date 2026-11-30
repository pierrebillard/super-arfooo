{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/siteProblem'|url}">{'menuLeftIndex_problem'|lang}</a>{/capture}
{capture assign="h1"}{'siteProblem_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'siteProblem_html_title'|lang}"}

<div class="column_in">
{'siteProblem_desc1'|lang}
</div>

{* Signalements envoyés par les visiteurs : mauvaise catégorie, spam ou autre *}
<div class="column_in_table">
{include file='includes/listTop.tpl' listHeads="siteProblem_th_website_name siteProblem_th_problem_type siteProblem_th_problem_detail Management"}
{foreach from=$siteProblems value=problem}
{assign var="editLink" value="/admin/site/edit/$problem.siteId"|url}
<tr class="line1">
	<td><a href="{$editLink}">{$problem.siteTitle}</a></td>
	<td>{if $problem.type == "badCategory"}{'siteProblem_bad_category'|lang}{elseif $problem.type == "spam"}{'siteProblem_spam'|lang}{else}{'siteProblem_other'|lang}{/if}</td>
	<td><textarea class="textarea_large" name="text" cols="50" rows="5">{$problem.description}</textarea></td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a> | <a href="{"/admin/siteProblem/delete/$problem.problemId"|url}" class="link_red">{'link_delete'|lang}</a></td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>

{include file='includes/footer.tpl'}
