{* Deux formulaires d'une liste d'interdits : ajout (un par ligne) et retrait (choix multiple).
   Paramètres : banLabelKey, banAddTitleKey, banRemoveTitleKey, banAddButtonKey, banRemoveButtonKey (clés de langue),
   banAddAction, banAddName, banRemoveAction, banRemoveName, banOptions (interdits existants : identifiant => texte) *}
<div class="title_h_2">
<h2>{$banAddTitleKey|t}</h2>
</div>
<div class="column_in_table2">
<form action="{$banAddAction|url}" method="post">
<table class="table2" cellspacing="1">
<tbody>
<tr>
	<td>{$banLabelKey|t}</td>
	<td><textarea class="textarea_large" name="{$banAddName}" cols="50" rows="5"></textarea></td>
</tr>
<tr>
	<td></td>
	<td><input type="submit" class="button" value="{$banAddButtonKey|t}" /></td>
</tr>
</tbody>
</table>
</form>
</div>

<div class="title_h_2">
<h2>{$banRemoveTitleKey|t}</h2>
</div>
<div class="column_in_table2">
<form action="{$banRemoveAction|url}" method="post">
<table class="table2" cellspacing="1">
<tbody>
<tr>
	<td>{$banLabelKey|t}</td>
	<td><select id="unban" name="{$banRemoveName}[]" multiple="multiple" size="5" style="width: 250px">
	{html_options options=$banOptions}
	</select></td>
</tr>
<tr>
	<td></td>
	<td><input type="submit" class="button" value="{$banRemoveButtonKey|t}" /></td>
</tr>
</tbody>
</table>
</form>
</div>
