{* Une ligne « ce dossier accepte l'écriture » : oui en vert, non en rouge.
   Paramètres : dirKey (clé de langue de la ligne), dirWritable *}
<tr class="line{cycle name="writable" values='2,1'}">
	<td>{$dirKey|t}</td>
	<td>{if $dirWritable}<span class="text_green">{'Yes'|lang}</span>{else}<span class="text_red">{'No'|lang}</span>{/if}</td>
</tr>
