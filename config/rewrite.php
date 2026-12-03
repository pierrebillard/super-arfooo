<?php
/**
 * Super Arfooo - adresses lisibles de l'annuaire (core/Router.php, quand la réécriture d'adresses est activée)
 *
 * $rewrites : motif de l'adresse lisible => adresse interne (/contrôleur/action/paramètres).
 * $reverseRewrites : le sens inverse, pour écrire les liens des pages.
 * Dans les deux tableaux, la première règle qui s'applique l'emporte : l'ordre compte.
 *
 * Réécrit en novembre 2026. Les motifs ne changent pas : toute adresse déjà en ligne reste valable.
 */

$rewrites = array(
    // Moteurs de recherche : plan du site, robots.txt, clé IndexNow
    '#^/sitemap\.xml$#' => '/seo/sitemap',
    '#^/sitemap-(pages|categories|geo)\.xml$#' => '/seo/sitemapPart/\1',
    '#^/sitemap-(sites)-([0-9]+)\.xml$#' => '/seo/sitemapPart/\1/\2',
    '#^/robots\.txt$#' => '/seo/robots',
    '#^/llms\.txt$#' => '/seo/llms',
    '#^/([a-f0-9]{32})\.txt$#' => '/seo/indexNowKey/\1',

    // Classements
    '#^/top-notes.html$#' => '/site/topNotes',
    '#^/top-hits.html$#' => '/site/topHits',
    '#^/top-referrers.html$#' => '/site/topReferrers',
    '#^/top-rank.html$#' => '/site/topRank',
    '#^/top-rank-([0-9]+).html$#' => '/site/topRank/\1',

    // Espace webmaster
    '#^/webmaster-submit-website.html$#' => '/webmaster/submitWebsite',
    '#^/webmaster-login.html$#' => '/webmaster/login',
    // Connexion avec Google ou Facebook (1.5.0) : adresse de retour déclarée chez le fournisseur
    '#^/webmaster-login-(google|facebook)\.html$#' => '/webmaster/socialLogin/\1',
    '#^/webmaster-lost-password.html$#' => '/webmaster/lostPassword',
    '#^/webmaster-change-password.html$#' => '/webmaster/changePassword',
    '#^/webmaster-management.html$#' => '/webmaster/manage',
    '#^/webmaster-logoff.html$#' => '/webmaster/logoff',
    '#^/webmaster-delete-site-([0-9]+).html$#' => '/webmaster/deleteSite/\1',
    '#^/webmaster-edit-site-([0-9]+).html$#' => '/webmaster/editSite/\1',

    // Guides : liste et article (avant la fiche d'un site, dont le motif « -s12.html » attraperait un guide)
    '#^/guides\.html$#' => '/guide',
    '#^/guides/([a-z0-9-]+)\.html$#' => '/guide/show/\1',
    // Blog et articles invités (1.6.0) : liste, puis une page ; la barre finale est facultative à l'arrivée
    '#^/blog/?$#' => '/guide/blog',
    '#^/blog/([a-z0-9-]+)/?$#' => '/guide/blogShow/\1',
    '#^/articles/?$#' => '/guide/articles',
    '#^/articles/([a-z0-9-]+)/?$#' => '/guide/articleShow/\1',

    // Fiche d'un site
    '#^/(.*)-s([0-9]+).html$#' => '/site/details/\2/\1',

    // Accueil, contact, nouveautés, toutes les catégories
    '#^/index.html$#' => '/index.php',
    '#^/contact.html$#' => '/contact',
    '#^/publicite.html$#' => '/advertise',
    '#^/nouveautes.html$#' => '/site/news',
    '#^/partenaires.html$#' => '/partner',
    '#^/allcategories.html$#' => '/category/showAll',

    // Flux RSS : nouveautés, catégorie, fiche
    '#^/rss-nouveautes.xml$#' => '/rss/news',
    '#^/rss-c([0-9]+).xml$#' => '/rss/category/\1',
    '#^/rss-s([0-9]+).xml$#' => '/rss/site/\1',

    // Fenêtres d'une fiche : avis, signalement (la règle vote_sN.html, sans contrôleur derrière, est retirée)
    '#^/comment_s([0-9]+).html$#' => '/comment/popup/\1',
    '#^/problem_reporting_s([0-9]+).html$#' => '/contact/problemPopup/\1',

    // Mots-clés : par initiale, puis fiches d'un mot-clé
    '#^/mots-([A-Z0-9]).html$#' => '/keyword/show/\1',
    '#^/mots-(.*)-m([0-9]+)-p([0-9]+).html$#' => '/site/keyword/\2/\1/\3',

    // Inscription fermée, tags, offres et paiement, badge, statistiques
    '#^/webmaster-submit-off.html$#' => '/webmaster/submitDisabled',
    '#^/tag-(.*)-t([0-9]+)-p([0-9]+).html$#' => '/site/tag/\2/\1/\3',
    '#^/webmaster-choose-method.html$#' => '/webmaster/chooseSiteType',
    '#^/payment-select-payment-options.html$#' => '/payment/selectPaymentOptions',
    '#^/webmaster-submit-website-free.html$#' => '/webmaster/submitWebsite/basic',
    '#^/webmaster-submit-website-privileged.html$#' => '/webmaster/submitWebsite/premium',
    '#^/webmaster-loading.html$#' => '/webmaster/loading',
    '#^/badge-([0-9]+)\.svg$#' => '/site/badge/\1',
    // Badge de l'annuaire, à poser avant même la validation d'une fiche (1.4.3)
    '#^/badge\.svg$#' => '/site/directoryBadge',
    '#^/badge-support\.svg$#' => '/site/directoryBadge/support',
    '#^/webmaster-stats-([0-9]+)\.html$#' => '/webmaster/stats/\1',
    '#^/offres\.html$#' => '/webmaster/chooseSiteType',

    // Catégorie (adresses classiques ; les adresses libres passent par AppRouter::defaultHandler)
    '#^/(.*)-c([0-9]+)-p([0-9]+).html$#' => '/site/category/\2/\1/\3',

    // Pages par pays, région et ville
    '#^/geo/?$#' => '/geo/index',
    '#^/geo/country/([a-z]{2})/?$#' => '/geo/country/\1',
    '#^/geo/country/([a-z]{2})/p([0-9]+)/?$#' => '/geo/country/\1/\2',
    '#^/geo/region/([0-9]+)/([^/]+)/?$#' => '/geo/region/\1/\2',
    '#^/geo/region/([0-9]+)/([^/]+)/p([0-9]+)/?$#' => '/geo/region/\1/\2/\3',
    '#^/geo/city/([0-9]+)/([^/]+)/?$#' => '/geo/city/\1/\2',
    '#^/geo/city/([0-9]+)/([^/]+)/p([0-9]+)/?$#' => '/geo/city/\1/\2/\3',
);

$reverseRewrites = array(
    '#^/seo/sitemap$#' => '/sitemap.xml',
    '#^/seo/robots$#' => '/robots.txt',
    '#^/seo/llms$#' => '/llms.txt',
    '#^/category/showAll$#' => '/allcategories.html',
    '#^/comment/popup/(.*)$#' => '/comment_s\1.html',
    '#^/contact$#' => '/contact.html',
    '#^/advertise$#' => '/publicite.html',
    '#^/partner$#' => '/partenaires.html',
    '#^/guide$#' => '/guides.html',
    '#^/guide/show/(.*)$#' => '/guides/\1.html',
    '#^/guide/blog$#' => '/blog/',
    '#^/guide/blogShow/(.*)$#' => '/blog/\1/',
    '#^/guide/articles$#' => '/articles/',
    '#^/guide/articleShow/(.*)$#' => '/articles/\1/',
    '#^/index.php$#' => '/index.html',
    '#^/keyword/show/(.*)$#' => '/mots-\1.html',
    '#^/rss/category/(.*)$#' => '/rss-c\1.xml',
    '#^/rss/site/(.*)$#' => '/rss-s\1.xml',
    '#^/rss/news$#' => '/rss-nouveautes.xml',
    '#^/site/details/(.*?)/(.*)$#' => '/\2-s\1.html',
    '#^/site/keyword/(.*?)/(.*?)/(.*)$#' => '/mots-\2-m\1-p\3.html',
    '#^/site/news$#' => '/nouveautes.html',
    '#^/contact/problemPopup/(.*)$#' => '/problem_reporting_s\1.html',
    '#^/site/topHits$#' => '/top-hits.html',
    '#^/site/topNotes$#' => '/top-notes.html',
    '#^/site/topRank$#' => '/top-rank.html',
    '#^/site/topRank/(.*)$#' => '/top-rank-\1.html',
    '#^/site/topReferrers$#' => '/top-referrers.html',
    '#^/webmaster/deleteSite/(.*)$#' => '/webmaster-delete-site-\1.html',
    '#^/webmaster/editSite/(.*)$#' => '/webmaster-edit-site-\1.html',
    '#^/webmaster/login$#' => '/webmaster-login.html',
    '#^/webmaster/socialLogin/(google|facebook)$#' => '/webmaster-login-\1.html',
    '#^/webmaster/logoff$#' => '/webmaster-logoff.html',
    '#^/webmaster/lostPassword$#' => '/webmaster-lost-password.html',
    '#^/webmaster/changePassword$#' => '/webmaster-change-password.html',
    '#^/webmaster/manage$#' => '/webmaster-management.html',
    '#^/webmaster/submitWebsite$#' => '/webmaster-submit-website.html',
    '#^/webmaster/submitDisabled$#' => '/webmaster-submit-off.html',
    '#^/site/tag/(.*?)/(.*?)/(.*)$#' => '/tag-\2-t\1-p\3.html',
    '#^/webmaster/chooseSiteType$#' => '/offres.html',
    '#^/webmaster/submitWebsite/basic$#' => '/webmaster-submit-website-free.html',
    '#^/webmaster/submitWebsite/premium$#' => '/webmaster-submit-website-privileged.html',
    '#^/webmaster/loading$#' => '/webmaster-loading.html',
    '#^/site/directoryBadge$#' => '/badge.svg',
    '#^/site/directoryBadge/support$#' => '/badge-support.svg',
    '#^/site/badge/(.*)$#' => '/badge-\1.svg',
    '#^/webmaster/stats/(.*)$#' => '/webmaster-stats-\1.html',
    '#^/payment/selectPaymentOptions$#' => '/payment-select-payment-options.html',
    '#^/geo/index$#' => '/geo/',
    '#^/geo/country/(.*)$#' => '/geo/country/\1',
    '#^/geo/region/(.*)$#' => '/geo/region/\1',
    '#^/geo/city/(.*)$#' => '/geo/city/\1',
);

// Catégories : adresses libres (« /informatique/logiciels/ », page 2 en « -p2/ ») ou classiques (« nom-c12-p1.html »)
if (Config::get("advancedUrlRewritingEnabled")) {
    $reverseRewrites += array(
        '#^/site/category/(.*?)/(.*?)/1$#' => '/\2/',
        '#^/site/category/(.*?)/(.*?)/(.*)$#' => '/\2-p\3/',
    );
} else {
    $reverseRewrites += array('#^/site/category/(.*)/(.*)/(.*)$#' => '/\2-c\1-p\3.html');
}
