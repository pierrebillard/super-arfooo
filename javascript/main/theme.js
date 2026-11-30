document.addEventListener('DOMContentLoaded', function() {
  var btn = document.getElementById('theme-toggle');
  if (!btn) return;
  // La balise color-scheme (includes/header.tpl) suit le thème affiché : le navigateur peint ses contrôles en conséquence
  var meta = document.querySelector('meta[name="color-scheme"]');
  btn.addEventListener('click', function() {
    var html = document.documentElement;
    if (html.getAttribute('data-theme') === 'dark') {
      html.removeAttribute('data-theme');
      if (meta) meta.content = 'light';
      try { localStorage.setItem('arfooo-theme', 'light'); } catch(e) {}
    } else {
      html.setAttribute('data-theme', 'dark');
      if (meta) meta.content = 'dark';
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
