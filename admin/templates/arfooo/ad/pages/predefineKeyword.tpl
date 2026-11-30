{capture assign="headData"}
{include file='ad/pages/head.tpl'}
<script>
setting.adPage = "{$adPage}";
setting.adPage2 = "{$adPage2}";
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/ad'|url}">{'menuMenuHeader_ad'|lang}</a> &gt; <a href="{'/admin/ad/in/predefineKeyword'|url}">{'menuLeftAd_ad_predefine_keywords'|lang}</a>{/capture}
{capture assign="h1"}{'predefineKeyword_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="ad" menu="ad" title="{'predefineKeyword_html_title'|lang}"}

<div class="column_in">
{'predefineKeyword_desc1'|lang}<br />
{'predefineKeyword_desc2'|lang}<br />
{'predefineKeyword_desc3'|lang}<br /><br />
{'predefineKeyword_desc4'|lang}
</div>

{capture assign="slotsArbo"}{'Root'|lang} &gt; {'predefineKeyword_keywords'|lang}{/capture}
{capture assign="slotsTitle"}{'predefineKeyword_keywords'|lang}{/capture}

{* Publicités par défaut des pages d'un mot-clé (liste de fiches) *}
<form id="editAdsForm">
<div class="title_h_1">
<h1>{'predefineKeyword_h1'|lang} - {'predefineKeyword_websites_list'|lang}</h1>
</div>
{include file='ad/general.tpl'}
<div class="title_h_2">
<h2>{'predefineKeyword_h1'|lang} - {'predefineKeyword_websites_list'|lang}</h2>
</div>
{capture assign="adsMiddle"}{include file='ad/listSlots.tpl' slotsCount=$setting.sitesPerPageInKeywords}{/capture}
{include file='ad/frame.tpl'}
</form>

{* Publicités par défaut des pages d'une initiale (liste de mots-clés) *}
<form id="editAdsForm2">
<div class="title_h_1">
<h1>{'predefineKeyword_h1'|lang} - {'predefineKeyword_words_list'|lang}</h1>
</div>
{include file='ad/general.tpl'}
<div class="title_h_2">
<h2>{'predefineKeyword_h1'|lang} - {'predefineKeyword_words_list'|lang}</h2>
</div>
{capture assign="slotsText"}{'predefineKeyword_words_list'|lang}{/capture}
{capture assign="adsMiddle"}{include file='ad/listSlots.tpl'}{/capture}
{include file='ad/frame.tpl'}
</form>

{include file='includes/footer.tpl'}
