{* Carte de France cliquable : $franceMap vient de components/FranceMap.php (régions, ou départements d'une région).
   Chaque zone est un vrai lien : la carte marche sans JavaScript, le script n'affiche que le nom survolé. *}
<div class="france-map france-map--{$franceMap.level}">
  <div class="france-map-figure">
    <p class="france-map-caption" aria-hidden="true" data-hint="{'franceMap_hint'|lang}" data-sep="{'punct_colon'|lang}">{'franceMap_hint'|lang}</p>
    <svg class="france-map-svg" viewBox="{$franceMap.viewBox}" role="group" aria-label="{'franceMap_label'|lang}">
{foreach from=$franceMap.insets item=box}
      <rect class="france-map-inset" x="{$box.x}" y="{$box.y}" width="{$box.w}" height="{$box.h}" rx="8" />
      <text class="france-map-inset-label" x="{$box.labelX}" y="{$box.labelY}" text-anchor="middle">{$box.label}</text>
{/foreach}
      <g class="france-map-zones">
{foreach from=$franceMap.areas item=area}
      <a href="{$area.path|url}" class="france-map-area{if $area.count == 0} is-empty{/if}" data-name="{$area.name}" data-count="{$area.countText}">
        <title>{$area.name}{'punct_colon'|lang}{$area.countText}</title>
        <path d="{$area.d}" />
      </a>
{/foreach}
      </g>
{foreach from=$franceMap.areas item=area}
{if $area.showLabel}
      <text class="france-map-label" x="{$area.cx}" y="{$area.cy}" font-size="{$franceMap.labelSize}" text-anchor="middle" dominant-baseline="central">{$area.label}</text>
{/if}
{/foreach}
    </svg>
  </div>
{if empty($franceMapNoList)}
  <ul class="france-map-list">
{foreach from=$franceMap.areas item=area}
    <li><a href="{$area.path|url}">{if $area.label}<span class="france-map-code">{$area.label}</span> {/if}{$area.name} <span class="france-map-count">{$area.count}</span></a></li>
{/foreach}
  </ul>
{/if}
</div>
{literal}
<script>
(function () {
  document.querySelectorAll('.france-map').forEach(function (map) {
    var caption = map.querySelector('.france-map-caption');
    if (!caption || map.getAttribute('data-ready')) { return; }
    map.setAttribute('data-ready', '1');
    function show(area) {
      caption.textContent = area.getAttribute('data-name') + (caption.getAttribute('data-sep') || ' : ') + area.getAttribute('data-count');
      caption.classList.add('is-active');
    }
    function hide() {
      caption.textContent = caption.getAttribute('data-hint');
      caption.classList.remove('is-active');
    }
    map.querySelectorAll('.france-map-area').forEach(function (area) {
      area.addEventListener('mouseenter', function () { show(area); });
      area.addEventListener('focus', function () { show(area); });
      area.addEventListener('mouseleave', hide);
      area.addEventListener('blur', hide);
    });
  });
}());
</script>
{/literal}
