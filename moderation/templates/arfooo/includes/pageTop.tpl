{* Haut commun des pages de la modération : en-tête, menu de gauche, colonnes, fil d'Ariane, titre.
   Paramètres : page (entrée du menu du haut), menu (moderationIndex ou moderationUsers, voir components/AdminMenu.php), title,
   à préparer avec {capture} : h1 (titre affiché, title par défaut) et crumbs (liens du fil d'Ariane) ;
   facultatifs : headData (balises en plus dans l'en-tête), noTitle=1 (la page place elle-même son titre) *}
{include file='includes/header.tpl' page=$page title=$title}

<div id="left">
{assign var="menuSections" value=$menu|adminmenu}
{include file='menu/menuleft/sections.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

{if !empty($crumbs)}
<div id="show_arbo">
{$crumbs}
</div>
{/if}

{if empty($noTitle)}
<div class="title_h_1">
<h1>{if !empty($h1)}{$h1}{else}{$title}{/if}</h1>
</div>
{/if}
