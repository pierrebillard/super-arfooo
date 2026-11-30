{capture assign="headData"}
{include file='ad/pages/head.tpl'}
<script>
setting.adPage = "{$adPage}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/ad/in/predefineCategory'|url}">{'menuLeftAd_ad_predefine_cat'|lang}</a>{/capture}
{capture assign="h1"}{'predefineCategory_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'predefineCategory_html_title'|lang}"}

<div class="column_in">
{'predefineCategory_desc1'|lang}<br />
{'predefineCategory_desc2'|lang}<br />
{'predefineCategory_desc3'|lang}<br /><br />
{'predefineCategory_desc4'|lang}<br /><br />
{'predefineCategory_desc5'|lang}
</div>

{* Publicités par défaut des pages de catégorie *}
<form id="editAdsForm">
<div class="title_h_1">
<h1>{'predefineCategory_h1'|lang}</h1>
</div>
{include file='ad/general.tpl'}

<div class="title_h_2">
<h2>{'predefineCategory_h1'|lang}</h2>
</div>
{capture assign="adsMiddle"}
<div class="ads_show_arbo">
{'Root'|lang} &gt; {'predefineCategory_category'|lang}
</div>
{include file='ad/slot.tpl' slot="overSubcategories"}
<div class="ads_title_out">
<div class="ads_title">
{'Name of categorie'|lang}
</div>
</div>
<div class="ads_column_in">
{'predefineCategory_category'|lang} 1 {'predefineCategory_category'|lang} 2<br />
{'predefineCategory_category'|lang} 3 {'predefineCategory_category'|lang} 4
</div>
{include file='ad/slot.tpl' slot="overDescription"}
<div class="ads_column_in">
<i>{'predefineCategory_category_description'|lang}</i>
</div>
{include file='ad/slot.tpl' slot="overSitesList"}
{include file='ad/positions.tpl' posCount=$setting.sitesPerPageInCategory}
{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
