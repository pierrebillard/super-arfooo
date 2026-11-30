{capture assign="headData"}
{include file='ad/pages/head.tpl'}
<script>
setting.adPage = "{$adPage}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/ad/in/predefineSite'|url}">{'menuLeftAd_ad_predefine_websites'|lang}</a>{/capture}
{capture assign="h1"}{'predefineSite_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'predefineSite_html_title'|lang}"}

<div class="column_in">
{'predefineSite_desc1'|lang}<br />
{'predefineSite_desc2'|lang}<br />
{'predefineSite_desc3'|lang}<br /><br />
{'predefineSite_desc4'|lang}<br /><br />
{'predefineSite_desc5'|lang}
</div>

{* Publicités par défaut des pages de fiche *}
<form id="editAdsForm">
<div class="title_h_1">
<h1>{'predefineSite_h1'|lang}</h1>
</div>
{include file='ad/general.tpl'}
<div class="title_h_2">
<h2>{'predefineSite_h1'|lang}</h2>
</div>
{capture assign="slotsArbo"}{'Root'|lang} &gt; {'Websites'|lang}{/capture}
{capture assign="slotsTitle"}{'predefineSite_website_title'|lang}{/capture}
{capture assign="adsMiddle"}{include file='ad/siteSlots.tpl'}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
