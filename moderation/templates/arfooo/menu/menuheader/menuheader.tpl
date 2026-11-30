{* Menu du haut (components/AdminMenu.php) ; sur téléphone, il se replie derrière la case « menu-toggle » *}
{assign var="topItems" value='moderation'|topmenu:$page}
<div id="menutop">
<input type="checkbox" id="menu-toggle" class="menu-toggle-checkbox" />
<label for="menu-toggle" class="menu-toggle-label" aria-label="Menu">
  <span class="hamburger-icon"></span>
</label>
<ul>
{foreach from=$topItems value=item}
<li{if $item.current} class="current"{/if}><a href="{$item.href}">{$item.label}</a></li>
{/foreach}
</ul>
</div>
