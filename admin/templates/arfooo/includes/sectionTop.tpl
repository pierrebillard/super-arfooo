{* Début d'une section de formulaire : bandeau de titre, cadre, tableau à deux colonnes.
   secKey : clé de langue du titre. Facultatifs : secFirst=1 (première section de la page), secOut (classe du
   cadre, « column_in_subbmit_out » par défaut), secInner (classe d'un cadre intérieur), secTable (attributs du
   tableau), secCols (classes des deux colonnes, « col3,col4 » par défaut), secBodyId (identifiant du corps).
   Se ferme avec includes/sectionBottom.tpl, auquel on redonne secInner s'il a servi. *}
<div class="column_in_subbmit{if !empty($secFirst)}_first{/if}">
{$secKey|t}
</div>
<div class="{if !empty($secOut)}{$secOut}{else}column_in_subbmit_out{/if}">
{if !empty($secInner)}<div class="{$secInner}">
{/if}<table class="table2" cellspacing="1"{if !empty($secTable)} {$secTable}{/if}>
{if !empty($secCols)}{foreach from=$secCols|words value=secCol}<col class="{$secCol}"/>{/foreach}{else}<col class="col3"/><col class="col4"/>{/if}

<tbody{if !empty($secBodyId)} id="{$secBodyId}"{/if}>
{assign var="secFirst" value=""}{assign var="secOut" value=""}{assign var="secInner" value=""}{assign var="secTable" value=""}{assign var="secCols" value=""}{assign var="secBodyId" value=""}
