document.addEventListener('DOMContentLoaded', function() {
  var btn = document.getElementById('theme-toggle');
  if (!btn) return;
  // La balise color-scheme (includes/header.tpl) suit le thème affiché : le navigateur peint ses contrôles en conséquence
  var meta = document.querySelector('meta[name="color-scheme"]');
  // La barre du navigateur (theme-color) prend la couleur de fond du mode choisi (arfoooPaper : includes/header.tpl)
  var bar = document.querySelector('meta[name="theme-color"]');
  var paper = window.arfoooPaper || null;
  btn.addEventListener('click', function() {
    var html = document.documentElement;
    if (html.getAttribute('data-theme') === 'dark') {
      html.removeAttribute('data-theme');
      if (meta) meta.content = 'light';
      if (bar && paper) bar.content = paper.light;
      try { localStorage.setItem('arfooo-theme', 'light'); } catch(e) {}
    } else {
      html.setAttribute('data-theme', 'dark');
      if (meta) meta.content = 'dark';
      if (bar && paper) bar.content = paper.dark;
      try { localStorage.setItem('arfooo-theme', 'dark'); } catch(e) {}
    }
  });
});

// Colonne latérale fixe au défilement : sa hauteur sert à caler une colonne plus haute que la fenêtre
// (règle #right de templates/arfooo/css/style.css).
document.addEventListener('DOMContentLoaded', function() {
  var side = document.getElementById('right');
  if (!side) return;
  function measure() {
    document.documentElement.style.setProperty('--side-h', side.offsetHeight + 'px');
  }
  measure();
  if (window.ResizeObserver) {
    new ResizeObserver(measure).observe(side);
  } else {
    window.addEventListener('load', measure);
  }
});

// Adresses e-mail cachées aux robots (components/EmailShield.php) : le bouton porte l'adresse retournée et codée
// en base64 ; au clic, il devient un lien mailto: avec l'adresse en clair, et le focus passe sur ce lien.
document.addEventListener('click', function(e) {
  var btn = e.target.closest ? e.target.closest('button.email-reveal[data-e]') : null;
  if (!btn) return;
  var email;
  try {
    email = decodeURIComponent(escape(atob(btn.getAttribute('data-e')))).split('').reverse().join('');
  } catch (err) { return; }
  var a = document.createElement('a');
  a.className = 'email-revealed';
  a.href = 'mailto:' + email;
  a.textContent = email;
  btn.parentNode.replaceChild(a, btn);
  a.focus();
});
