<section class="home-hero" aria-labelledby="home-hero-title">
<div class="wrap home-hero-grid">
  <div class="home-hero-text">
    <h1 id="home-hero-title">{$directoryDescription.title}</h1>
    <p class="home-hero-lead">{'homeHero_lead'|lang}</p>
    <div class="home-hero-actions">
      <a class="btn btn-primary" href="{'/webmaster/submitWebsite'|url}">{'homeHero_cta_submit'|lang}</a>
      <a class="btn btn-ghost" href="#categories">{'homeHero_cta_browse'|lang}</a>
    </div>
    <ul class="home-hero-facts">
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{'homeHero_fact_moderation'|lang}</li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{'homeHero_fact_dofollow'|lang}</li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{'homeHero_fact_edit'|lang}</li>
    </ul>
  </div>

{if $appearance.appearanceHeroImage}
  <div class="home-hero-art"><img src="{$appearance.appearanceHeroImage}" alt="" /></div>
{elseif !empty($homeLadder)}
  <div class="ladder">
    <p class="ladder-title">{'homeLadder_title'|lang}</p>
    <p class="ladder-sub">{'homeLadder_sub'|lang}</p>
    <ol class="ladder-steps">
{foreach from=$homeLadder value=step}
      <li class="ladder-step">
        <span class="ladder-bar" aria-hidden="true"></span>
        <span>
          <span class="ladder-num">{$step.chars}</span>
          <span class="ladder-label">{'homeLadder_chars'|lang}<br />{if $step.links == 0}{'homeLadder_minimum'|lang}{elseif $step.links == 1}{'homeLadder_link_one'|lang}{else}{$step.links} {'homeLadder_link_many'|lang}{/if}</span>
        </span>
      </li>
{/foreach}
    </ol>
{if $homeLadderNote}
    <p class="ladder-note">{$homeLadderNote}</p>
{/if}
  </div>
{/if}
</div>
</section>
