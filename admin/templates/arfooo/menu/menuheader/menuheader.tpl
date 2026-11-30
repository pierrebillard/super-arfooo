{* Menu du haut (components/AdminMenu.php) ; sur téléphone, il se replie derrière la case « menu-toggle » *}
{assign var="topItems" value='admin'|topmenu:$page}
<div id="menutop">
<input type="checkbox" id="menu-toggle" class="menu-toggle-checkbox" />
<label for="menu-toggle" class="menu-toggle-label" aria-label="Menu">
  <span class="hamburger-icon"></span>
</label>
<ul>
{foreach from=$topItems value=item}
<li{if $item.current} class="current"{/if}><a href="{$item.href}">{$item.label}{if $item.key == 'system' && !empty($updateBadge)}<span class="menu-badge" title="{'update_badge'|lang}"><span class="sr-only">{'update_badge'|lang}</span></span>{/if}</a></li>
{/foreach}
</ul>
</div>
