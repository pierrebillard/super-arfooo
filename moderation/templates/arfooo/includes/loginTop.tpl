{* Haut des pages de connexion de la modération : en-tête HTML, marque, colonnes (fermées par footerLogin.tpl).
   À préparer avec {capture} : title ; facultatif : headData (scripts en plus dans l'en-tête) *}
<!DOCTYPE html>
<html lang="{'includesHeader_language'|lang}">
<head>
<title>{$title}</title>
{* Icône de l'annuaire (Apparence > Icône du site), comme sur les pages publiques *}
{if $appearance.appearanceFavicon}<link rel="icon" href="{$appearance.appearanceFavicon}" type="image/png" />
{else}<link rel="icon" href="{'/templates/arfooo/images/favicon.svg'|resurl}" type="image/svg+xml" />
{/if}
<meta name="description" content="{$title}" />
<meta name="robots" content="noindex, nofollow" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="{'/moderation/templates/arfooo/stylecss/style.css'|resurl}" rel="stylesheet" type="text/css" />
{if isset($headData)}{$headData}{/if}
</head>
<body id="login">
<div id="principal_login">

<div id="top_login">
<div class="admin-brand admin-brand--login"><svg class="admin-brand__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><g transform="translate(20 20)"><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/><circle r="4.2" fill="#0f172a"/></g></svg><span class="admin-brand__name">{$scriptInfo.project}</span><span class="admin-brand__version">{$scriptInfo.current}</span></div>
</div>

<div id="main1">
<div id="main2">

<div id="left_login">
</div>

<div id="right">
</div>

<div id="middle_login">
<div class="column">
