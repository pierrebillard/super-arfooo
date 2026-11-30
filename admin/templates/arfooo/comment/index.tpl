{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/comment/CommentEditor.js /admin/javascript/comment/indexOnLoad.js"}
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/comment'|url}">{'menuLeftIndex_manage_comments'|lang}</a>{/capture}
{capture assign="h1"}{'commentIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'commentIndex_html_title'|lang}"}

{* Avis en attente ou validés (indexOnLoad.js recharge la page au changement) *}
<div class="column_in">
<select id="commentSelect">
<option value="0" {if $validatedComment == "0"}selected="selected"{/if}> {'commentIndex_not_validated'|lang} </option>
<option value="1" {if $validatedComment == "1"}selected="selected"{/if}> {'commentIndex_validated'|lang} </option>
</select>
</div>

<div class="title_h_2">
<h2>{'commentIndex_h1'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="commentIndex_th_comment commentIndex_th_website commentIndex_th_user commentIndex_th_date commentIndex_th_ip commentIndex_th_validated commentIndex_th_management"}
{foreach from=$comments value=comment}
<tr class="line{cycle values='1,2'}" id="commentForm{$comment.commentId}">
	<td><textarea class="textarea_large" name="text" cols="50" rows="5">{$comment.text}</textarea></td>
	<td><a href="{"/admin/site/edit/$comment.siteId"|url}" title="{$comment.siteTitle}">{$comment.siteTitle}</a></td>
	<td><input type="text" class="input_text_small" name="pseudo" value="{$comment.pseudo}" /></td>
	<td><input type="text" class="input_text_small" name="date" value="{$comment.date}" /></td>
	<td>{$comment.remoteIp}</td>
	<td>{if $comment.validated}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
	<td>{include file='comment/actions.tpl'}</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
{include file="includes/pageNavigation.tpl"}
</div>

{include file='includes/footer.tpl'}
