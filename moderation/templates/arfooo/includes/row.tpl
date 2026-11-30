{* Ligne de formulaire : un libellé et un champ. Préparer le champ avec {capture assign="rowField"}.
   Libellé : rowKey (clé de langue), ou rowLabel (texte préparé par {capture}) ; aucun des deux : cellule vide.
   Libellé sans deux-points, comme dans les réglages (rowNoColon gardé pour les anciens gabarits).
   Ce moteur garde les paramètres d'une inclusion pour les suivantes : ils sont vidés en fin de ligne. *}
<tr>
	<td>{if !empty($rowKey)}{$rowKey|t}{elseif !empty($rowLabel)}{$rowLabel}{/if}</td>
	<td>{$rowField}</td>
</tr>
{assign var="rowKey" value=""}{assign var="rowLabel" value=""}{assign var="rowNoColon" value=""}{assign var="rowField" value=""}
