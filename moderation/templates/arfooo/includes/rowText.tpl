{* Ligne de formulaire à champ texte. Paramètres : rowKey (clé de langue du libellé), rowName ;
   facultatifs : rowSize (large par défaut), rowAttrs (attributs en plus), rowAfter (HTML après le champ).
   Ce moteur garde les paramètres d'une inclusion pour les suivantes : les facultatifs sont vidés en fin de ligne. *}
<tr>
	<td>{$rowKey|t}</td>
	<td><input type="text" class="input_text_{if !empty($rowSize)}{$rowSize}{else}large{/if}" name="{$rowName}" value=""{if !empty($rowAttrs)} {$rowAttrs}{/if} />{if !empty($rowAfter)} {$rowAfter}{/if}</td>
</tr>
{assign var="rowSize" value=""}{assign var="rowAttrs" value=""}{assign var="rowAfter" value=""}
