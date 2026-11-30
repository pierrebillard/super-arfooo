{* Chiffres du panneau du bandeau d'accueil : $heroStats ne contient que les chiffres à montrer (réglages des
   statistiques), déjà mis en forme. *}
{if $setting.statisticsEnabled && !empty($heroStats)}
<ul class="hero-panel-stats">
{if isset($heroStats.validatedSitesCount)}  <li><span class="hero-panel-num">{$heroStats.validatedSitesCount}</span><span class="hero-panel-label">{'menuleftStatistics_approved_links'|lang}</span></li>
{/if}
{if isset($heroStats.waitingSitesCount)}  <li><span class="hero-panel-num">{$heroStats.waitingSitesCount}</span><span class="hero-panel-label">{'menuleftStatistics_pending_links'|lang}</span></li>
{/if}
{if isset($heroStats.allCategoriesCount)}  <li><span class="hero-panel-num">{$heroStats.allCategoriesCount}</span><span class="hero-panel-label">{'menuleftStatistics_categories'|lang}</span></li>
{/if}
</ul>
{/if}
