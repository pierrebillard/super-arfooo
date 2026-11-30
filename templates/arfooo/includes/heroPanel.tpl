{* Panneau en verre du bandeau d'accueil : chiffres de l'annuaire et lien « Gestion » vers l'espace de chacun.
   Le thème de base ne s'en sert pas (sa colonne de droite montre déjà ces blocs) ; un thème enfant le place dans
   son bandeau par {include file="includes/heroPanel.tpl"}. Le verre (flou, reflet, bord clair) suit les couleurs
   du thème : il va sur une photo comme sur un fond uni. *}
<aside class="hero-panel" aria-label="{'heroPanel_title'|lang}">
  <p class="hero-panel-title">{'heroPanel_title'|lang}</p>
{"menu/displayHeroStats"|action}
{if $setting.registrationOfWebmastersEnabled}
  <a class="hero-panel-manage" href="{if isset($session.role) && $session.role == "administrator"}{'/admin'|url}{elseif isset($session.role) && $session.role == "moderator"}{'/moderation'|url}{else}{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}{/if}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
    <span><span class="hero-panel-manage-sub">{'menuright_members_area'|lang}</span>{'menuright_management'|lang}</span>
  </a>
{/if}
</aside>
