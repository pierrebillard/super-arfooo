{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; <a href="{'/admin/system/optimize'|url}">{'menuLeftSystem_optimize'|lang}</a>{/capture}
{capture assign="h1"}{'systemOptimize_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'systemOptimize_html_title'|lang}"}

{* Optimisation des tables de la base, lancée par le bouton *}
<div class="column_in">
{'systemOptimize_desc1'|lang}<br />
{'systemOptimize_desc2'|lang}<br /><br />
<form action="{'/admin/system/optimize'|url}" method="post">
<input class="button" type="submit" name="Start" value="{'button_start'|lang}" />
</form>
</div>

{include file='includes/footer.tpl'}
