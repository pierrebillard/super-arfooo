{* Menu de gauche : bloc du compte connecté, puis les sections de $menuSections (components/AdminMenu.php) *}
<div id="menuleft_login">
{include file='menu/menuleft/login.tpl'}
</div>
{foreach from=$menuSections value=section}
<div class="menuleft">
<ul>
<li class="header">{$section.title}</li>
{foreach from=$section.links value=link}
<li><a href="{$link.href}"{if $link.title} title="{$link.title}"{/if}>{$link.label}{if $link.count} <span class="menu-count{if $link.muted} menu-count--muted{/if}">{$link.count}</span>{/if}</a></li>
{/foreach}
<li class="text_last"></li>
</ul>
</div>
{/foreach}
