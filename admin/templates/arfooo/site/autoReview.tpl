{include file='includes/header.tpl' page="index" title="{'autoReview_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftIndex.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; {'autoReview_title'|lang}
</div>

<div class="title_h_1">
<h1>{'autoReview_title'|lang}</h1>
</div>

{if $reviewed}<p class="text_green"><strong>{'autoReview_done'|lang}{'punct_colon'|lang}{$reviewed}</strong></p>{/if}

<div class="column_in">
<p>{'autoReview_intro'|lang}</p>
</div>

{if $sites}
<form action="{'/admin/site/markReviewed'|url}" method="post">
<div class="column_in_table2">
<table class="table1" cellspacing="1">
<thead>
<tr>
  <th></th>
  <th>{'autoReview_site'|lang}</th>
  <th>{'autoReview_validated_on'|lang}</th>
  <th>{'Management'|lang}</th>
</tr>
</thead>
<tbody>
{foreach from=$sites value=site}
<tr class="line{cycle values='1,2'}">
  <td><input type="checkbox" name="siteIds[]" value="{$site.siteId}" /></td>
  <td><strong>{$site.siteTitle}</strong><br /><a href="{$site.url}" target="_blank" rel="noopener">{$site.url}</a></td>
  <td>{$site.verifiedDate|strtotime|date:'d/m/Y H:i'}</td>
  <td><a href="{$site|objurl:'siteDetails'}" target="_blank">{'autoReview_see'|lang}</a> | <a href="{"/admin/site/edit/$site.siteId"|url}" class="link_green">{'link_edit'|lang}</a></td>
</tr>
{/foreach}
</tbody>
</table>
</div>
<div class="column_in">
<input type="submit" class="button" value="{'autoReview_mark'|lang}" />
</div>
</form>
{else}
<div class="column_in"><p>{'autoReview_empty'|lang}</p></div>
{/if}

{include file='includes/footer.tpl'}
