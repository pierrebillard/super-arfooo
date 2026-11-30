{* Fin des colonnes ouvertes par header.tpl et par la page, pied de page, repli du menu de section sur téléphone *}
</div>
</div>
<div class="fixe">&nbsp;</div>
</div>
</div>
</div>

<div id="bottom">
<div id="column_bottom">
{* Même crédit que le pied des pages publiques ; les auteurs d'Arfooo sont cités dans LICENSE.md et le modèle des mentions légales *}
{'includesFooter_powered'|lang} <a href="https://super-webmaster.com/super-arfooo.php" target="_blank" class="link_footer">Super Arfooo</a> {'includesFooter_by'|lang} · <a href="https://super-webmaster.com/" target="_blank" class="link_footer">Super Webmaster</a> · {'includesFooter_free'|lang} <a href="{'includesFooter_license_url'|lang}" target="_blank" rel="license" class="link_footer">Creative Commons BY 4.0</a> · <a href="https://forum.super-webmaster.com/" target="_blank" class="link_footer">{'includesFooter_forum'|lang}</a>{display_time}
</div>
</div>

{literal}
<script>
/* Téléphone : le menu de la section se replie derrière un bouton, le contenu passe en premier */
(function () {
  var left = document.getElementById('left');
  if (!left || !left.querySelector('.menuleft')) { return; }
  var toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'section-menu-toggle';
  toggle.setAttribute('aria-expanded', 'false');
  toggle.textContent = document.documentElement.lang === 'en' ? 'Section menu' : 'Menu de la section';
  toggle.addEventListener('click', function () {
    toggle.setAttribute('aria-expanded', left.classList.toggle('is-open') ? 'true' : 'false');
  });
  left.insertBefore(toggle, left.firstChild);
  left.classList.add('has-toggle');
}());
</script>
{/literal}
</body>
</html>
