{capture assign="headData"}
{include file='ad/pages/head.tpl'}
<script>
setting.adPage = "{$adPage}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/ad/in/predefineTag'|url}">{'menuLeftAd_ad_predefine_tags'|lang}</a>{/capture}
{capture assign="h1"}{'predefineTag_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'predefineTag_html_title'|lang}"}

<div class="column_in">
{'predefineTag_desc1'|lang}<br />
{'predefineTag_desc2'|lang}<br />
{'predefineTag_desc3'|lang}<br /><br />
{'predefineTag_desc4'|lang}
</div>

{* Publicités par défaut des pages d'un tag *}
<form id="editAdsForm">
<div class="title_h_1">
<h1>{'predefineTag_h1'|lang}</h1>
</div>
{include file='ad/general.tpl'}
<div class="title_h_2">
<h2>{'predefineTag_h1'|lang}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {'predefineTag_tags'|lang}{/capture}
{capture assign="slotsTitle"}{'predefineTag_tag_name'|lang}{/capture}
{capture assign="adsMiddle"}{include file='ad/listSlots.tpl' slotsCount=$setting.sitesPerPageInSearch}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
