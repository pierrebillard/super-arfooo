{capture assign="crumbs"}<a href="{'/admin/system'|url}">{'menuMenuHeader_system'|lang}</a> &gt; {'account_title'|lang}{/capture}
{capture assign="h1"}{'account_title'|lang}{/capture}
{include file='includes/pageTop.tpl' page="system" menu="system" title="{'account_title'|lang}"}

{* Résultat du dernier envoi *}
{if $message == 'linked'}<div class="column_in_good_version">{'account_msg_linked'|lang}</div>{/if}
{if $message == 'unlinked'}<div class="column_in_good_version">{'account_msg_unlinked'|lang}</div>{/if}
{if $message == 'empty'}<div class="column_in_bad_version">{'account_msg_empty'|lang}</div>{/if}
{if $message == 'invalid'}<div class="column_in_bad_version">{'account_msg_invalid'|lang}</div>{/if}
{if $message == 'unknown'}<div class="column_in_bad_version">{'account_msg_unknown'|lang}</div>{/if}
{if $message == 'used'}<div class="column_in_bad_version">{'account_msg_used'|lang}</div>{/if}
{if $message == 'offline'}<div class="column_in_good_version">{'account_msg_offline'|lang}</div>{/if}

{* Clé de licence de l'annuaire, générée dans un compte Super Webmaster *}
<div class="column_in">
<p>{'account_intro'|lang}</p>
<ul>
<li>{'account_benefit_updates'|lang}</li>
<li>{'account_benefit_pagerank'|lang}</li>
<li>{'account_benefit_list'|lang}</li>
</ul>
<p><strong>{if $linked}{'account_linked'|lang} {$keyHint}).{else}{'account_not_linked'|lang}{/if}</strong></p>
<p>{'account_how'|lang}</p>
<p><a href="{$accountUrl}" target="_blank" rel="noopener" class="button">{'account_open'|lang}</a></p>
<form action="{'/admin/system/account'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
<p><label>{'account_key'|lang}<br /><input type="text" class="input_text_large" name="swAccountKey" value="" autocomplete="off" spellcheck="false" /></label></p>
<p><input type="submit" class="button" value="{'account_save'|lang}" />
{if $linked} &nbsp; <button type="submit" class="button" name="unlink" value="1" onclick="return confirm(this.getAttribute('data-confirm'));" data-confirm="{'account_unlink_confirm'|lang}">{'account_unlink'|lang}</button>{/if}</p>
</form>
<p><small>{'account_privacy'|lang}</small></p>
</div>

{include file='includes/footer.tpl'}
