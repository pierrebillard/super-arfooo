{* Fiches de la file d'attente ($sites) : inclus par waiting.tpl, et rendu seul quand la file se rafraîchit
   (getWaitingSitesHtmlAction, appelée par jquery.waitingSitesUpdater.js) *}
{foreach from=$sites value=site}
{include file='site/waitingItem.tpl'}
{/foreach}
