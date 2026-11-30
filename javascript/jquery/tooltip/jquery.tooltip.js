/**
 * Arfooo — Modern Tooltip (2026)
 * Mouse-following, auto-init, event delegation sur [data-tooltip].
 * API-compatible avec l'ancien plugin bassistance : $(sel).tooltip() = no-op.
 */
(function($) {
    'use strict';

    var $tip     = null;
    var $tipBody = null;
    var active   = false;
    var pinned   = null; // élément dont l'infobulle a été ouverte par un clic ou un toucher
    var mx = 0, my = 0;

    /** Sélecteur des éléments à infobulle : l'attribut maison, et les icônes d'aide qui gardent leur texte dans title */
    var SOURCES = '[data-tooltip], .aide[title]';

    /**
     * Icône d'aide dont le texte est encore dans « title » (administration, modération) : le navigateur ne l'affiche
     * qu'après une seconde d'immobilité. Le texte passe dans data-tooltip, et reste lisible par un lecteur d'écran.
     */
    function adopt(el) {
        var title = el.getAttribute('title');
        if (!title) return;
        if (!el.getAttribute('data-tooltip')) el.setAttribute('data-tooltip', title);
        if (!el.getAttribute('aria-label') && !el.getAttribute('alt')) el.setAttribute('aria-label', title);
        el.removeAttribute('title');
    }

    function bootstrap() {
        $tip = $(
            '<div id="arfooo-tooltip" role="tooltip" aria-hidden="true">' +
            '<div class="arftip-body"></div>' +
            '</div>'
        ).appendTo('body');
        $tipBody = $tip.find('.arftip-body');

        $(document)
            .on('mouseenter.arftip', SOURCES, function(e) {
                adopt(this);
                var text = $(this).attr('data-tooltip');
                if (!text) return;
                $tipBody.text(text);
                mx = e.clientX;
                my = e.clientY;
                $tip.removeClass('arftip-below arftip-visible')
                    .addClass('arftip-visible');
                positionTip();
                active = true;
            })
            .on('mousemove.arftip', '[data-tooltip]', function(e) {
                if (!active) return;
                mx = e.clientX;
                my = e.clientY;
                positionTip();
            })
            .on('mouseleave.arftip', '[data-tooltip]', function() {
                active = false;
                if (pinned) return;
                $tip.removeClass('arftip-visible arftip-below');
            })
            .on('focusin.arftip', SOURCES, function(e) {
                adopt(this);
                var text = $(this).attr('data-tooltip');
                if (!text) return;
                $tipBody.text(text);
                var r = this.getBoundingClientRect();
                mx = r.left + r.width / 2;
                my = r.top;
                $tip.removeClass('arftip-below arftip-visible')
                    .addClass('arftip-visible');
                positionTip();
                active = true;
            })
            .on('focusout.arftip', '[data-tooltip]', function() {
                active = false;
                $tip.removeClass('arftip-visible arftip-below');
            })
            // Au clic et au toucher : un écran tactile n'a pas de survol, l'infobulle n'y apparaissait jamais.
            // Elle s'affiche à côté de l'icône, et se referme au clic suivant, où qu'il tombe.
            .on('click.arftip', function(e) {
                var target = $(e.target).closest(SOURCES)[0];
                if (target) adopt(target);
                if (!target || pinned === target) {
                    if (pinned) {
                        pinned = null;
                        active = false;
                        $tip.removeClass('arftip-visible arftip-below');
                    }
                    return;
                }
                // Un lien, un bouton ou un champ garde son clic tel quel : seules les icônes et pastilles d'aide s'ouvrent
                if ($(e.target).closest('a[href], button, input, select, textarea, summary').length) return;
                var text = $(target).attr('data-tooltip');
                if (!text) return;
                // Icône d'aide posée dans un libellé : le clic ne doit ni cocher la case ni déplacer le curseur
                if ($(target).closest('label').length) e.preventDefault();
                $tipBody.text(text);
                var r = target.getBoundingClientRect();
                mx = r.right;
                my = r.top + r.height / 2;
                $tip.addClass('arftip-visible');
                positionTip();
                pinned = target;
                active = false; // affichée par un clic : elle ne suit pas la souris
            });
    }

    function positionTip() {
        // Écrans très larges : la page est agrandie (zoom CSS sur <html>, style.css). Les coordonnées de la souris sont
        // en pixels de l'écran, la position de l'infobulle en pixels agrandis : on ramène tout à la même échelle.
        var z = parseFloat(window.getComputedStyle(document.documentElement).zoom) || 1;
        var vw = window.innerWidth / z;
        var vh = window.innerHeight / z;
        var x = mx / z;
        var y = my / z;
        var tw = $tip[0].offsetWidth;
        var th = $tip[0].offsetHeight;
        var gap = 12;

        var left = x + gap;
        var top  = y - th / 2;

        // Si dépasse à droite, passer à gauche
        if (left + tw > vw - 6) left = x - tw - gap;
        if (left < 6) left = 6;

        // Garder dans la fenêtre verticalement
        if (top < 6) top = 6;
        if (top + th > vh - 6) top = vh - th - 6;

        $tip.css({ top: top, left: left });
    }

    window.arfoooTooltipInit = function() { if (!$tip) bootstrap(); };
    // Mise en service au chargement de la page (elle n'était appelée nulle part : les infobulles ne s'affichaient pas)
    $(window.arfoooTooltipInit);

    $.fn.tooltip = function() { return this; };
    $.tooltip = { blocked: false };

})(jQuery);
