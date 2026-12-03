
</div>
</main>

{* Colonne latérale, après le contenu dans le code (voir includes/header.tpl) *}
<div id="left">{include file="menu/menuleft/menuleft.tpl"}{displayAd place="leftMenu"}</div>

<aside id="right">
{include file="menu/menuright/menuright.tpl"}
{displayAd place="rightMenu"}
</aside>
<div class="fixe">&nbsp;</div>
</div>
</div>
</div>

<footer id="bottom">
<div id="column_bottom">
  <div class="footer-grid">
    <div class="footer-brand">
      <a class="brand" href="{$setting.siteRootUrl}" title="{'includesHeader_home_title'|lang}">
        {if $appearance.appearanceLogo}<img class="brand-logo" src="{$appearance.appearanceLogo}"{$appearance.appearanceLogoSize} alt="" />{else}<svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
          <g transform="translate(20 20)">
            <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#e23b2e"/>
            <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#f28c28" transform="rotate(72)"/>
            <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#3aa655" transform="rotate(144)"/>
            <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#2f6fdf" transform="rotate(216)"/>
            <ellipse rx="6.6" ry="10.5" cy="-8.5" fill="#8e44c9" transform="rotate(288)"/>
            <circle r="4.2" fill="#1c1917"/>
          </g>
        </svg>{/if}
        <span class="brand-name">{if $appearance.appearanceBrandA || $appearance.appearanceBrandB}{$appearance.appearanceBrandA}<b>{$appearance.appearanceBrandB}</b>{else}{'includesHeader_brand_a'|lang}<b>{'includesHeader_brand_b'|lang}</b>{/if}</span>
      </a>
      <p class="footer-pitch">{$footerPitch}</p>
{* Profils officiels (Réglages généraux > Profils officiels) : une icône par réseau *}
{if !empty($socialProfiles)}
      <ul class="footer-social" aria-label="{'includesFooter_follow'|lang}">
{foreach from=$socialProfiles value=p}
        <li><a href="{$p.url}" target="_blank" rel="me noopener" title="{$p.name}" aria-label="{$p.name}">{$p.icon}</a></li>
{/foreach}
      </ul>
{/if}
    </div>

    <nav aria-label="{'includesFooter_directory'|lang}">
      <p class="footer-title">{'includesFooter_directory'|lang}</p>
      <ul class="footer-links">
        <li><a href="{$setting.siteRootUrl}">{'menuMenuheader_directory'|lang}</a></li>
{if !empty($setting.newsEnabled)}
        <li><a href="{'/site/news'|url}">{'menuMenuheader_news'|lang}</a></li>
{/if}
{if !empty($setting.topRankEnabled)}
        <li><a href="{'/site/topRank'|url}">{'menuMenuheader_top_rank'|lang}</a></li>
{/if}
{if !empty($setting.allCategoriesPageEnabled)}
        <li><a href="{'/category/showAll'|url}">{'menuMenuheader_categories'|lang}</a></li>
{/if}
{if !empty($setting.geoEnabled)}
        <li><a href="{'/geo/index'|url}">{'menuMenuheader_geo'|lang}</a></li>
{/if}
{if !empty($hasGuides)}
        <li><a href="{'/guide'|url}">{'includesFooter_guides'|lang}</a></li>
{/if}
{if !empty($hasBlog)}
        <li><a href="{'/guide/blog'|url}">{'includesFooter_blog'|lang}</a></li>
{/if}
{if !empty($hasArticles)}
        <li><a href="{'/guide/articles'|url}">{'includesFooter_articles'|lang}</a></li>
{/if}
      </ul>
    </nav>

    <nav aria-label="{'includesFooter_webmasters'|lang}">
      <p class="footer-title">{'includesFooter_webmasters'|lang}</p>
      <ul class="footer-links">
        <li><a href="{submitSiteUrl}">{'menuMenuheader_submit_website'|lang}</a></li>
{if isset($session.role) && $session.role == "administrator"}
        <li><a href="{'/admin'|url}">{'menuMenuheader_admin'|lang}</a></li>
{elseif isset($session.role) && $session.role == "moderator"}
        <li><a href="{'/moderation'|url}">{'menuMenuheader_moderation'|lang}</a></li>
{else}
        <li><a href="{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}">{if isset($session.role) && $session.role == "webmaster"}{'menuMenuheader_account'|lang}{else}{'menuMenuheader_login'|lang}{/if}</a></li>
{/if}
{if !empty($hasAboutPage)}
        <li><a href="{'/info/about'|url}">{'includesFooter_about'|lang}</a></li>
{/if}
        <li><a href="{'/info/useCondition'|url}">{'includesFooter_terms'|lang}</a></li>
{if !empty($hasLegalNotice)}
        <li><a href="{'/info/legalNotice'|url}">{'includesFooter_legal'|lang}</a></li>
{/if}
{if !empty($hasPartners)}
        <li><a href="{'/partner'|url}">{'includesFooter_partners'|lang}</a></li>
{/if}
{if $setting.contactPageEnabled}
        <li><a href="{'/contact'|url}">{'includesFooter_contact'|lang}</a></li>
{/if}
{if $setting.newsletterEnabled}
        <li><a href="{'/newsletter'|url}">{'includesFooter_newsletter'|lang}</a></li>
{/if}
        {sponsored slot="footerLink"}
      </ul>
    </nav>
  </div>

  <div class="footer-copy">
    {* Même pied que l'installateur ; les auteurs d'Arfooo sont cités dans LICENSE.md et le modèle des mentions légales *}
    <span class="footer-credit">{if empty($setting.hideModernizedCredit)}{'includesFooter_powered'|lang} <a href="{'includesFooter_product_url'|lang}" title="{'includesFooter_product_title'|lang}">{'includesFooter_product_name'|lang}</a> {'includesFooter_by'|lang} · <a href="{'includesFooter_legacy_url'|lang}" title="{'includesFooter_legacy_title'|lang}">{'includesFooter_legacy_name'|lang}</a> · {'includesFooter_free'|lang} <a href="{'includesFooter_license_url'|lang}" rel="license">Creative Commons BY 4.0</a> · <a href="{'includesFooter_forum_url'|lang}">{'includesFooter_forum'|lang}</a> · <a href="https://github.com/pierrebillard/super-arfooo">GitHub</a>{else}{'includesFooter_credit'|lang}{/if}</span>
    <span>&copy; {$copyrightYears}{display_time}</span>
  </div>
</div>
</footer>

{literal}
<script>
(function() {
  var btn = document.getElementById('hamburgerBtn');
  var overlay = document.getElementById('drawerOverlay');
  var body = document.body;

  var drawer = document.getElementById('menutop2');

  /* Liens du menu ouvert, puis le bouton qui le referme : le parcours au clavier tourne entre eux */
  function drawerStops() {
    var stops = drawer ? Array.prototype.slice.call(drawer.querySelectorAll('a[href], button:not([disabled])')) : [];
    stops.push(btn);
    return stops;
  }

  function openDrawer() {
    body.classList.add('drawer-open');
    btn.setAttribute('aria-expanded', 'true');
    /* Le focus entre dans le menu : sans cela, la touche Tab partait dans la page restee derriere le voile */
    var stops = drawerStops();
    if (stops.length > 1) {
      window.setTimeout(function() { stops[0].focus(); }, 50);
    }
  }

  function closeDrawer() {
    var wasOpen = body.classList.contains('drawer-open');
    body.classList.remove('drawer-open');
    btn.setAttribute('aria-expanded', 'false');
    /* Le focus revient au bouton s'il etait dans le menu qui vient de se cacher */
    if (wasOpen && drawer && drawer.contains(document.activeElement)) {
      btn.focus();
    }
  }

  if (btn) btn.addEventListener('click', function() {
    if (body.classList.contains('drawer-open')) { closeDrawer(); } else { openDrawer(); }
  });
  if (overlay) overlay.addEventListener('click', closeDrawer);

  var links = document.querySelectorAll('#menutop2 a');
  for (var i = 0; i < links.length; i++) {
    links[i].addEventListener('click', closeDrawer);
  }

  document.addEventListener('keydown', function(e) {
    if (!body.classList.contains('drawer-open')) return;
    if (e.key === 'Escape') {
      closeDrawer();
      btn.focus();
      return;
    }
    if (e.key !== 'Tab') return;
    /* Menu ouvert : Tab et Maj+Tab restent dans le menu et sur son bouton */
    var stops = drawerStops();
    var at = stops.indexOf(document.activeElement);
    var next = e.shiftKey ? (at <= 0 ? stops.length - 1 : at - 1) : (at === -1 || at === stops.length - 1 ? 0 : at + 1);
    e.preventDefault();
    stops[next].focus();
  });
})();
</script>
{/literal}

</body>
</html>
