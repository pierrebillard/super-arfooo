{* Maquette d'une page de l'annuaire : la bande colorée, coiffée de son étiquette, montre où s'affiche la publicité.
   $sketch : code de l'emplacement (home, category, site, categorySponsor). Les couleurs suivent le thème
   (classes sk-* de style.css), donc aussi le mode sombre. *}
<svg viewBox="0 0 320 190" role="img" aria-hidden="true" focusable="false">
  <rect class="sk-bg" x="0.5" y="0.5" width="319" height="189" rx="10" />
  <rect class="sk-page" x="40.5" y="14.5" width="239" height="190" rx="10" />
  <g transform="translate(50 22) scale(0.5)"><g transform="translate(20 20)">
    <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/>
    <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/><ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/>
    <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/><circle r="4.2" class="sk-page-fill"/>
  </g></g>
  <rect class="sk-m" x="78" y="28" width="118" height="8" rx="4" />
  <rect class="sk-i" x="228" y="24" width="38" height="16" rx="6" />
{if $sketch == 'home'}
  <rect class="sk-m2" x="54" y="56" width="150" height="9" rx="4.5" />
  <rect class="sk-m" x="54" y="74" width="66" height="24" rx="5" /><rect class="sk-m" x="127" y="74" width="66" height="24" rx="5" /><rect class="sk-m" x="200" y="74" width="66" height="24" rx="5" />
  <rect class="sk-m" x="54" y="104" width="66" height="24" rx="5" /><rect class="sk-m" x="127" y="104" width="66" height="24" rx="5" /><rect class="sk-m" x="200" y="104" width="66" height="24" rx="5" />
  <rect class="sk-a" x="54" y="142" width="212" height="30" rx="6" />
  <rect class="sk-i" x="212" y="136" width="46" height="12" rx="6" />
{elseif $sketch == 'site'}
  <rect class="sk-soft" x="54" y="54" width="212" height="46" rx="7" />
  <rect class="sk-m2" x="62" y="62" width="30" height="30" rx="6" />
  <rect class="sk-m2" x="102" y="66" width="96" height="8" rx="4" /><rect class="sk-m" x="102" y="81" width="150" height="7" rx="3.5" />
  <rect class="sk-m" x="54" y="108" width="212" height="8" rx="4" />
  <rect class="sk-a" x="54" y="130" width="212" height="30" rx="6" />
  <rect class="sk-i" x="212" y="124" width="46" height="12" rx="6" />
  <rect class="sk-m" x="54" y="170" width="130" height="8" rx="4" />
{else}
  <rect class="sk-m2" x="54" y="56" width="112" height="9" rx="4.5" />
{if $sketch == 'categorySponsor'}
  <rect class="sk-a" x="54" y="76" width="134" height="30" rx="6" />
  <rect class="sk-i" x="134" y="70" width="46" height="12" rx="6" />
  <path class="sk-on-a" d="M70 84.5l2 4.2 4.6.6-3.4 3.2.9 4.6-4.1-2.2-4.1 2.2.9-4.6-3.4-3.2 4.6-.6z" />
{else}
  <rect class="sk-a" x="54" y="76" width="212" height="30" rx="6" />
  <rect class="sk-i" x="212" y="70" width="46" height="12" rx="6" />
{/if}
  <rect class="sk-soft" x="54" y="114" width="212" height="32" rx="7" />
  <rect class="sk-m2" x="61" y="120" width="20" height="20" rx="5" /><rect class="sk-m2" x="90" y="122" width="84" height="7" rx="3.5" /><rect class="sk-m" x="90" y="134" width="150" height="6" rx="3" />
  <rect class="sk-soft" x="54" y="152" width="212" height="32" rx="7" />
  <rect class="sk-m2" x="61" y="158" width="20" height="20" rx="5" /><rect class="sk-m2" x="90" y="160" width="84" height="7" rx="3.5" /><rect class="sk-m" x="90" y="172" width="150" height="6" rx="3" />
{/if}
</svg>
