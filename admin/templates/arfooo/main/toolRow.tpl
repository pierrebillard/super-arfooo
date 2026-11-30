{* Une opération de maintenance du tableau de bord : nom, infobulle, bouton.
   Paramètres : toolName (nom du bouton lu par clearAction), toolKey (clé de langue ; l'infobulle est sous toolKey_desc) *}
{assign var="toolDescKey" value=$toolKey|cat:"_desc"}
<tr class="line{cycle values='1,2'}">
	<td><strong>{$toolKey|t}</strong> <img src="{"/templates/$templateName/images/icone_info.gif"|resurl}" alt="" class="aide" title="{$toolDescKey|t}" /></td>
	<td><input class="button" type="submit" name="{$toolName}" value="{'mainIndex_run'|lang}" /></td>
</tr>
