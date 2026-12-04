{* En-tête de toutes les pages publiques : balises de la page, bandeau du haut, menus, début du contenu.
   Paramètre : title. Facultatifs, posés par la page : metaDescription (sinon le titre sert de description),
   metaRobots, ogType, ogImage, ogImageLarge, bodyClass, headData (balises en plus), includeSearchEngine
   (formulaire de recherche sous le bandeau), homeHero (bandeau de l'accueil).
   La bannière du haut de page (Apparence) se place au-dessus ou au-dessous de l'en-tête : includes/masthead.tpl.
   La page se termine par includes/footer.tpl. *}
{if $setting.referrersSavingEnabled}{saveReferrer}{/if}
{capture assign="pageDescription"}{if isset($metaDescription)}{$metaDescription}{else}{$title}{/if}{/capture}{capture assign="robotsValue"}{if isset($metaRobots)}{$metaRobots}{else}index, follow{/if}{/capture}
<!DOCTYPE html>
<html lang="{'includesHeader_language'|lang}">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>{$title|pagetitle}</title>
<meta name="description" content="{$pageDescription}" />
<meta name="robots" content="{$robotsValue}" />
<meta name="generator" content="Super Arfooo" />
<link rel="canonical" href="{$canonicalUrl}" />
{hreflangTags robots=$robotsValue}<meta property="og:type" content="{if isset($ogType)}{$ogType}{else}website{/if}" />
<meta property="og:site_name" content="{$brandName}" />
<meta property="og:locale" content="{$ogLocale}" />
{hreflangTags robots=$robotsValue og=1}<meta property="og:title" content="{$title|pagetitle}" />
<meta property="og:description" content="{$pageDescription}" />
<meta property="og:url" content="{$canonicalUrl}" />
{* Image de partage : celle de la page (fiche, guide...), sinon le logo réglé dans Apparence *}
{if isset($ogImage)}<meta property="og:image" content="{$ogImage}" />
{elseif $ogLogo}<meta property="og:image" content="{$ogLogo}" />
{/if}
<meta name="twitter:card" content="{if isset($ogImageLarge)}summary_large_image{else}summary{/if}" />
{* Barre du navigateur sur téléphone : couleur de fond du mode affiché (celui du thème, puis le choix du visiteur) *}
{if $appearance.appearanceMode != ""}{assign var="defaultMode" value=$appearance.appearanceMode}{elseif $themeInfo.mode}{assign var="defaultMode" value=$themeInfo.mode}{else}{assign var="defaultMode" value="light"}{/if}
<meta name="theme-color" content="{if $defaultMode == "dark"}{$paperColors.dark}{else}{$paperColors.light}{/if}" />
<meta name="color-scheme" content="light" />
{if $appearance.appearanceFavicon}<link rel="icon" href="{$appearance.appearanceFavicon}" type="image/png" />
<link rel="apple-touch-icon" href="{$appearance.appearanceFavicon}" />
{else}<link rel="icon" href="{'/templates/arfooo/images/favicon.svg'|resurl}" type="image/svg+xml" />
{/if}
<script>var arfoooDefaultMode = '{$defaultMode}', arfoooPaper = {literal}{{/literal}light: '{$paperColors.light}', dark: '{$paperColors.dark}'{literal}}{/literal};{literal}(function(){var t=null;try{t=localStorage.getItem('arfooo-theme');}catch(e){}var d=arfoooDefaultMode;var dark=t==='dark'||(t!=='light'&&(d==='dark'||(d==='auto'&&window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches)));if(dark){document.documentElement.setAttribute('data-theme','dark');var m=document.querySelector('meta[name="color-scheme"]');if(m)m.content='dark';}var c=document.querySelector('meta[name="theme-color"]');if(c)c.content=arfoooPaper[dark?'dark':'light'];}());{/literal}</script>
{if $parentTemplateName}<link href="{"/templates/$parentTemplateName/css/style.css"|resurl}" rel="stylesheet" type="text/css" />
{else}<link href="{"/templates/$templateName/css/style.css"|resurl}" rel="stylesheet" type="text/css" />
{/if}{if $themeInfo.hasThemeCss}<link href="{"/templates/$templateName/css/theme.css"|resurl}" rel="stylesheet" type="text/css" />
{/if}{if $appearanceCss}<style id="appearance">{$appearanceCss}</style>
{/if}
<script src="{'/javascript/main/theme.js'|resurl}"></script>
{* Recherche de l'en-tête : ses scripts ne sont chargés que sur les pages qui l'affichent *}
{if isset($includeSearchEngine)}
<script src="{'/javascript/config'|url}"></script>
<script src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.searchEnginePanel.js'|resurl}"></script>
<script src="{'/javascript/main/loadSearchEngine.js'|resurl}"></script>
{/if}
{if isset($headData)}{$headData}
{/if}
</head>
<body class="lang-{'includesHeader_language'|lang}{if isset($bodyClass)} {$bodyClass}{/if}">
<a class="skip-link" href="#contenu">{'includesHeader_skip'|lang}</a>
<div id="principal">
{if $appearance.masthead && $appearance.masthead.place == 'top' && ($appearance.masthead.scope == 'all' || isset($homeHero))}
{include file="includes/masthead.tpl"}
{/if}

<header id="top1" class="site-header">
<div class="wrap header-row">
  <a class="brand" href="{$setting.siteHomeUrl}" title="{'includesHeader_home_title'|lang}">
    {if $appearance.appearanceLogo}<img class="brand-logo" src="{$appearance.appearanceLogo}"{$appearance.appearanceLogoSize} alt="" />{else}<svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
      <g transform="translate(20 20)">
        <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/>
        <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/>
        <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/>
        <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/>
        <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/>
        <circle r="4.2" style="fill: var(--paper)"/>
      </g>
    </svg>{/if}
    <span class="brand-name">{if $appearance.appearanceBrandA || $appearance.appearanceBrandB}{$appearance.appearanceBrandA}<b>{$appearance.appearanceBrandB}</b>{else}{'includesHeader_brand_a'|lang}<b>{'includesHeader_brand_b'|lang}</b>{/if}</span>
  </a>
{include file="includes/headerExtra.tpl"}
  <div id="top2" class="header-nav">
{include file="menu/menuheader/menuheader.tpl"}
  </div>

{languageSwitcher}  <div class="header-tools">
    <button id="theme-toggle" class="theme-toggle-btn" type="button" aria-label="{'includesHeader_theme'|lang}" title="{'includesHeader_theme'|lang}">
      <svg id="theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      <svg id="theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.5v2.5M12 20v2.5M4.2 4.2l1.8 1.8M18 18l1.8 1.8M1.5 12H4M20 12h2.5M4.2 19.8 6 18M18 6l1.8-1.8"/></svg>
    </button>
    <button class="hamburger-btn" id="hamburgerBtn" type="button" aria-label="{'includesHeader_menu'|lang}" aria-expanded="false" aria-controls="menutop2">
      <span class="hamburger-bar"></span>
      <span class="hamburger-bar"></span>
      <span class="hamburger-bar"></span>
    </button>
  </div>
</div>
<div class="header-ad">{displayAd place="header"}</div>
</header>
<div class="drawer-overlay" id="drawerOverlay"></div>
{if $appearance.masthead && $appearance.masthead.place == 'under' && ($appearance.masthead.scope == 'all' || isset($homeHero))}
{include file="includes/masthead.tpl"}
{/if}

{* Accueil : le bandeau et la recherche sont dans la colonne centrale (plus bas), à côté de la colonne latérale *}
{if isset($includeSearchEngine) && !isset($homeHero)}
{include file="menu/menuheader/searchEngine.tpl"}
{/if}

<div id="main1">
<div id="main2">

{* Le contenu vient en premier dans le code : au clavier et au lecteur d'écran, on arrive sur la page avant sa
   colonne latérale, écrite après lui dans includes/footer.tpl. À l'écran rien ne bouge : la grille de #main2
   place chaque bloc par sa colonne et sa ligne, pas par son rang dans le code. *}
<main id="middle">
<div class="column" id="contenu">
{if isset($homeHero)}
{include file="main/hero.tpl"}
{if isset($includeSearchEngine)}
{include file="menu/menuheader/searchEngine.tpl"}
{/if}
{/if}
