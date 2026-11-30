{* Boutons qui insèrent une variable dans le texte de l'e-mail (admin/javascript/setting/emailOnLoad.js) *}
{foreach from=$autocodeRows value=codes}
{foreach from=$codes value=code}<input type="button" class="button autocode" value="[{$code}]" /> {/foreach}<br/>
{/foreach}
