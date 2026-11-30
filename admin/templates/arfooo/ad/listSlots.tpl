{* Emplacements d'une page de liste (mot-clé, tag, nouveautés, tops...). À préparer avant, avec {capture} :
   slotsArbo (fil d'Ariane de la maquette) et slotsTitle (titre). Paramètres facultatifs : slotsText (texte sous
   le titre), slotsCount (nombre de fiches entre lesquelles placer une publicité) ; vidés à la fin. *}
<div class="ads_show_arbo">
{$slotsArbo}
</div>
{include file='ad/slot.tpl' slot="overSitesList"}
<div class="ads_title_out">
<div class="ads_title">
{$slotsTitle}
</div>
</div>
{if !empty($slotsText)}
<div class="ads_column_in">
{$slotsText}
</div>
{/if}
{if !empty($slotsCount)}
{include file='ad/positions.tpl' posCount=$slotsCount}
{/if}
{assign var="slotsText" value=""}{assign var="slotsCount" value=""}
