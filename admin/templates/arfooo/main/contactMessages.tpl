{* Messages de la page Contact que le serveur d'envoi a refusés : copie gardée par ContactController::keepUnsentMessage.
   Admin_MainController::contactMessagesAction. Les textes arrivent échappés (htmlspecialchars, TemplateLiteView) ;
   le message garde ses retours à la ligne par le style (white-space: pre-wrap) *}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; {'contactUnsent_h1'|lang}{/capture}
{capture assign="h1"}{'contactUnsent_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'contactUnsent_h1'|lang}"}

{if $cleared}<div class="column_in_good_version" role="status"><strong>{'contactUnsent_cleared'|lang}</strong></div>{/if}

<div class="column_in">
<p>{'contactUnsent_desc'|lang}</p>
<p><a href="{'/admin/setting/email'|url}#envoi">{'contactUnsent_mail_link'|lang}</a></p>
</div>

{if $messages}
<ol class="unsent-list">
{foreach from=$messages value=m}
<li class="unsent-item">
<div class="unsent-item__head">
<strong class="unsent-item__title">{if $m.title}{$m.title}{else}{'contactUnsent_no_title'|lang}{/if}</strong>
<span class="unsent-item__date">{$m.date}</span>
</div>
<p class="unsent-item__from">{'contactUnsent_from'|lang} {if $m.emailValid}<a href="mailto:{$m.email}">{$m.email}</a>{else}{$m.email}{/if}{if $m.ip} <small>({$m.ip})</small>{/if}</p>
<div class="unsent-item__message">{$m.message}</div>
</li>
{/foreach}
</ol>
<form action="{'/admin/main/clearContactMessages'|url}" method="post" class="unsent-clear" data-confirm="{'contactUnsent_clear_confirm'|lang}" onsubmit="return confirm(this.getAttribute('data-confirm'));">
<input type="hidden" name="token" value="{$token}" />
<button type="submit" class="button unsent-clear__button">{'contactUnsent_clear'|lang}</button>
</form>
{else}
<div class="column_in"><p><strong>{'contactUnsent_empty'|lang}</strong></p></div>
{/if}

{include file='includes/footer.tpl'}
