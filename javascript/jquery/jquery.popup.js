/**
 * Super Arfooo - fenêtre ouverte par-dessus la page, dont le contenu vient d'une adresse de l'annuaire
 * (contact, signalement, avis, photo, mot de passe oublié)
 *
 * Écrit en 2026 à la place de la boîte de dialogue de jQuery UI.
 *   $.popup.open(adresse, titre) : ouvre la fenêtre et y charge la page.
 * Le script de la page chargée dépose sa fonction de départ, appelée avec la fenêtre :
 * $(document).data("popupStart", function (fenêtre) {...}) ; fenêtre.dialog("close") la referme.
 * Pour un formulaire, $.popupForm (jquery.formTool.js) s'en charge.
 */
(function ($) {

    $.popup = {};

    $.popup.open = function (url, title) {
        // Une seule fenêtre à la fois
        $('.arfooo-popup-overlay').remove();
        $(document).off('keydown.arfooo-popup');

        // Ce qui avait le focus avant l'ouverture (le lien « Laisser un avis ») : il le retrouve à la fermeture
        var opener = document.activeElement;
        var closeLabel = document.documentElement.lang === 'en' ? 'Close' : 'Fermer';
        var $veil = $('<div class="arfooo-popup-overlay"></div>');
        var $box = $('<div class="arfooo-popup-box" role="dialog" aria-modal="true" aria-labelledby="arfooo-popup-title" tabindex="-1">'
            + '<div class="arfooo-popup-header"><span class="arfooo-popup-title" id="arfooo-popup-title"></span>'
            + '<button type="button" class="arfooo-popup-close" aria-label="' + closeLabel + '">&times;</button></div>'
            + '<div class="arfooo-popup-body"></div></div>');
        var $body = $box.find('.arfooo-popup-body');
        if (title) {
            $box.find('.arfooo-popup-title').text(title);
        } else {
            $box.removeAttr('aria-labelledby').attr('aria-label', closeLabel === 'Close' ? 'Window' : 'Fenêtre');
        }
        $veil.append($box).appendTo('body');
        // Le focus entre tout de suite dans la fenêtre : sans cela, Tab continuait dans la page restée derrière
        $box.trigger('focus');

        /** Ce que la touche Tab peut atteindre dans la fenêtre, dans l'ordre */
        function stops() {
            return $box.find('a[href], button, input, select, textarea, [tabindex]').filter(function () {
                return !this.disabled && this.type !== 'hidden' && this.tabIndex >= 0 && $(this).is(':visible');
            });
        }

        function close() {
            $(document).off('keydown.arfooo-popup');
            $veil.addClass('arfooo-popup-closing');
            window.setTimeout(function () { $veil.remove(); }, 220);
            if (opener && document.contains(opener) && typeof opener.focus === 'function') {
                opener.focus();
            }
        }
        // Les scripts des pages chargées referment la fenêtre par fenêtre.dialog("close")
        $body.dialog = function (command) {
            if (command === 'close') {
                close();
            }
            return $body;
        };

        $veil.on('click', function (event) {
            if (event.target === $veil[0]) {
                close();
            }
        });
        $box.find('.arfooo-popup-close').on('click', close);
        $(document).on('keydown.arfooo-popup', function (event) {
            if (event.key === 'Escape') {
                close();
                return;
            }
            if (event.key !== 'Tab') {
                return;
            }
            // Tab et Maj+Tab tournent dans la fenêtre, du dernier élément au premier et inversement
            var $stops = stops();
            if (!$stops.length) {
                event.preventDefault();
                $box.trigger('focus');
                return;
            }
            var first = $stops[0];
            var last = $stops[$stops.length - 1];
            var inside = $box[0].contains(document.activeElement);
            if (event.shiftKey && (!inside || document.activeElement === first || document.activeElement === $box[0])) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && (!inside || document.activeElement === last)) {
                event.preventDefault();
                first.focus();
            }
        });

        $body.html('<div class="arfooo-popup-loading">&#8987;</div>');
        $.get(url, function (html) {
            // Le HTML est posé avec ses scripts ; celui de la page dépose sa fonction de départ
            $body.html(html);
            start($body, 0);
            // Le premier champ du formulaire chargé prend le focus (sinon la fenêtre le garde)
            var $field = $body.find('input, select, textarea').filter(function () {
                return !this.disabled && this.type !== 'hidden' && this.type !== 'submit' && this.type !== 'button' && $(this).is(':visible');
            }).first();
            if ($field.length && $box[0].contains(document.activeElement)) {
                $field.trigger('focus');
            }
        });
    };

    /** Lance la fonction de départ de la page chargée, dès que son script est arrivé (une seconde au plus) */
    function start($body, attempts) {
        var run = $(document).data('popupStart');
        if (run) {
            $(document).data('popupStart', null);
            run($body);
        } else if (attempts < 20) {
            window.setTimeout(function () { start($body, attempts + 1); }, 50);
        }
    }

})(jQuery);
