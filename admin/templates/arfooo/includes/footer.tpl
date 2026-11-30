{* Fin des colonnes ouvertes par header.tpl et par la page, pied de page, repli du menu de section sur téléphone *}
</div>
</div>
<div class="fixe">&nbsp;</div>
</div>
</div>
</div>

<div id="bottom">
<div id="column_bottom">
{'includesFooter_credit'|lang} | {'includesFooter_modernized'|lang} <a href="{'includesFooter_legacy_link'|lang}" target="_blank" class="link_footer">{'includesFooter_legacy'|lang}</a> &copy; {'includesFooter_date'|lang}{display_time}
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
