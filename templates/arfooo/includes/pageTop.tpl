{* Haut commun des pages publiques : en-tête, fil d'Ariane, publicité, titre.
   Paramètres : title (balise title) ; facultatifs : searchEngine=1 (recherche de l'en-tête), adPlace (emplacement
   publicitaire au-dessus du titre).
   À préparer avec {capture} avant l'inclusion : h1 (titre affiché), crumbs (suite du fil d'Ariane après
   « Annuaire », avec ses « &gt; »), titleExtra (ce qui suit le titre : lien RSS...), headData (balises en plus) ;
   metaDescription se pose par {assign} ou {capture} (sinon l'en-tête reprend le titre).
   Sans h1, la page écrit son titre elle-même. bodyClass (page large) et metaRobots se posent par {assign}.
   Ce moteur garde les paramètres d'une inclusion pour les suivantes : les facultatifs sont vidés à la fin. *}
{if !empty($searchEngine)}{include file="includes/header.tpl" title=$title includeSearchEngine=true}{else}{include file="includes/header.tpl" title=$title}{/if}

<nav class="show_arbo" aria-label="{'includes_breadcrumb'|lang}">
<a href="{$setting.siteRootUrl}" class="link_showarbo">{'show_arbo_directory'|lang}</a>{if !empty($crumbs)} {$crumbs}{/if}
</nav>

{if !empty($adPlace)}{displayAd place=$adPlace}{/if}

{if !empty($h1)}
<div class="title_h_1">
<h1>{$h1}</h1>
{if !empty($titleExtra)}{$titleExtra}{/if}
</div>
{/if}
{assign var="searchEngine" value=""}{assign var="adPlace" value=""}
