{* Emplacements entre les fiches d'une liste : après la fiche 1, 2, ... Paramètres : posCount (nombre de fiches),
   posGreyFirst (1 : la première ligne est grisée). Le paramètre facultatif est vidé à la fin (ce moteur le garderait). *}
{math equation="n + 1" n=$posCount assign="posStop"}
{for start=1 stop=$posStop step=1 value=i}
<div class="ads_column_in{if !empty($posGreyFirst)}{cycle values='_grey,'}{else}{cycle values=',_grey'}{/if}">
{'Website'|lang} {$i}
</div>
{include file='ad/slot.tpl' slot="sitePosition$i"}
{/for}
{assign var="posGreyFirst" value=""}
