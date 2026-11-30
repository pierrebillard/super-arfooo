{* Début des pages de l'administration : en-tête HTML, bandeau de la marque, menu du haut, alertes de sécurité.
   Paramètres : title, page (entrée courante du menu du haut), headData (balises en plus dans <head>) *}
<!DOCTYPE html>
<html lang="{'includesHeader_language'|lang}">
<head>
<title>{$title}</title>
{* Icône de l'annuaire (Apparence > Icône du site), comme sur les pages publiques *}
{if $appearance.appearanceFavicon}<link rel="icon" href="{$appearance.appearanceFavicon}" type="image/png" />
{else}<link rel="icon" href="{'/templates/arfooo/images/favicon.svg'|resurl}" type="image/svg+xml" />
{/if}
<meta name="description" content="{$title}" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="{'/admin/templates/arfooo/stylecss/style.css'|resurl}" rel="stylesheet" type="text/css" />
{if isset($headData)}{$headData}{/if}
{if $sessionLifeTime}
<script>
/* La session reste ouverte tant que la page l'est : une visite discrète toutes les demi-durées de session */
window.setInterval(function () {ldelim}
    fetch("{$setting.siteRootUrl}", {ldelim}method: "POST", credentials: "same-origin"{rdelim});
{rdelim}, 500 * {$sessionLifeTime});
</script>
{/if}
</head>
<body class="lang-{'includesHeader_language'|lang}">
<div id="principal">

<div id="top1" class="admin-brand">
  <a class="admin-brand__home" href="{'/admin/main/index'|url}"><svg class="admin-brand__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><g transform="translate(20 20)"><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/><circle r="4.2" fill="#0f172a"/></g></svg><span class="admin-brand__name">{$scriptInfo.project}</span><span class="admin-brand__version">{$scriptInfo.current}</span></a>
  {* Aide entre annuairistes : le forum, à la place de « par Super Webmaster » *}
  <a class="admin-brand__forum" href="{'adminForum_url'|lang}" target="_blank" rel="noopener" title="{'adminBrand_forum_title'|lang}"><svg viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.5A1.5 1.5 0 0 1 4.5 3h11A1.5 1.5 0 0 1 17 4.5v7a1.5 1.5 0 0 1-1.5 1.5H9l-3.6 3v-3H4.5A1.5 1.5 0 0 1 3 11.5z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg><span>{'adminBrand_forum'|lang}</span></a>
  <a class="admin-brand__site" href="{$setting.siteRootUrl}" target="_blank" rel="noopener">{'adminBrand_view_site'|lang}</a>
</div>

<div id="top2">
{include file='menu/menuheader/menuheader.tpl'}
</div>

{* Alertes de sécurité : bandeau sous le menu, au lieu de recouvrir le logo *}
{"admin/system/checkSecurity"|action}

<div id="main1">
<div id="main2">
