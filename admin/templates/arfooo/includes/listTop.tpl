{* Début d'un tableau de liste : ligne d'en-têtes puis début du corps.
   listHeads : clés de langue des colonnes, séparées par des espaces. Facultatifs : listTable (attributs du
   tableau), listCols (classes des colonnes). Se ferme avec includes/listBottom.tpl. *}
<table class="table1" cellspacing="1"{if !empty($listTable)} {$listTable}{/if}>
{if !empty($listCols)}{foreach from=$listCols|words value=listCol}<col class="{$listCol}" />{/foreach}
{/if}<thead>
<tr>
{foreach from=$listHeads|words value=listHead}	<th>{$listHead|t}</th>
{/foreach}</tr>
</thead>
<tbody>
{assign var="listTable" value=""}{assign var="listCols" value=""}{assign var="listHeads" value=""}
