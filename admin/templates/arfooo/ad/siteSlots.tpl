{* Emplacements de la page d'une fiche. Paramètres : slotsArbo (fil d'Ariane de la maquette), slotsTitle (titre) *}
<div class="ads_show_arbo">
{$slotsArbo}
</div>
{include file='ad/slot.tpl' slot="overInformationOfWebsite"}
<div class="ads_title_out">
<div class="ads_title">
{$slotsTitle}
</div>
</div>
<div class="ads_column_in">
{'predefineSite_website_info'|lang}
</div>
{include file='ad/slot.tpl' slot="underInformationOfWebsite"}
<div class="ads_column_in">
{'predefineSite_website_rss'|lang}
</div>
{include file='ad/slot.tpl' slot="underInformationFluxRss"}
<div class="ads_column_in">
{'predefineSite_google'|lang}
</div>
{include file='ad/slot.tpl' slot="underInformationGoogle"}
<div class="ads_column_in">
{'predefineSite_company'|lang}
</div>
{include file='ad/slot.tpl' slot="underInformationCompany"}
<div class="ads_column_in">
{'predefineSite_category'|lang}
</div>
{include file='ad/slot.tpl' slot="underThematicCloseWebsite"}
