{* Bloc « Nos partenaires » en bas de l'accueil (réglage partnersDisplay : accueil, ou accueil et page dédiée).
   Compact : la bannière quand il y en a une, sinon le texte du lien ; la présentation reste sur la page dédiée.
   Chaque partie est facultative : sans adresse, ni lien ni rel (PartnerModel::forDisplay). *}
{if !empty($homePartners)}
<section class="home-section home-partners" aria-labelledby="partners-title">
  <div class="section-head">
    <h2 id="partners-title">{'homePartners_title'|lang}</h2>
{if !empty($hasPartners)}
    <a class="section-link" href="{'/partner'|url}">{'homePartners_all'|lang}</a>
{/if}
  </div>
  <ul class="home-partner-list">
{foreach from=$homePartners value=p}
    <li class="home-partner">{if $p.imageSrc}{if $p.url}<a href="{$p.url}"{if $p.nofollow} rel="nofollow"{/if} class="home-partner-banner"><img src="{$p.imageSrc}" alt="{$p.imageAlt}" loading="lazy" /></a>{else}<span class="home-partner-banner"><img src="{$p.imageSrc}" alt="{$p.imageAlt}" loading="lazy" /></span>{/if}{elseif $p.url}<a href="{$p.url}"{if $p.nofollow} rel="nofollow"{/if} class="home-partner-name">{$p.name}</a>{else}<span class="home-partner-name">{$p.name}</span>{/if}</li>
{/foreach}
  </ul>
</section>
{/if}
