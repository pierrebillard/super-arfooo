{* Bannière du haut de page, réglée dans Configurations > Apparence (Appearance::masthead).
   Une image aux couleurs de l'annuaire, qui mène à l'accueil. Elle s'adapte à l'écran : deux largeurs du même
   fichier (srcset), une version pour téléphone si l'annuairiste en a envoyé une (picture), et sa place est
   réservée avant le chargement (width et height) pour que la page ne saute pas.
   Les noms évitent le mot anglais que visent les bloqueurs de publicité. *}
<div class="masthead masthead--{$appearance.masthead.fit} masthead--{$appearance.masthead.place}" style="{$appearance.masthead.style}">
  <a class="masthead-link" href="{$setting.siteHomeUrl}" title="{'includesHeader_home_title'|lang}">
    <picture>
{if $appearance.masthead.small}
      <source media="(max-width: 640px)" srcset="{$appearance.masthead.small.src}" width="{$appearance.masthead.small.w}" height="{$appearance.masthead.small.h}" />
{/if}
      <img class="masthead-image" src="{$appearance.masthead.src}"{if $appearance.masthead.srcset} srcset="{$appearance.masthead.srcset}" sizes="{$appearance.masthead.sizes}"{/if} width="{$appearance.masthead.w}" height="{$appearance.masthead.h}" alt="{$setting.siteTitle}" decoding="async" fetchpriority="high" />
    </picture>
  </a>
</div>
