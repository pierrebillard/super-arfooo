/**
 * Super Arfooo - outils des formulaires des pages publiques : fenêtre de message, présentation des erreurs
 * de saisie, formulaire envoyé en arrière-plan, voile d'attente pendant les appels au serveur
 *
 * Réécrit en novembre 2026. Dépend de jQuery, de jquery.validate et de jquery.form.
 * Chargé par la page, et de nouveau par chaque fenêtre ouverte dessus : rien n'est posé deux fois.
 */
(function ($) {

    var messageCount = 0;

    /** Le pointeur est-il hors du cadre de la fenêtre ? Le voile (::backdrop) appartient au même élément, d'où ce calcul */
    function outsideBox(event, dialog) {
        var r = dialog.getBoundingClientRect();
        return event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom;
    }

    /**
     * Fenêtre de message avec un bouton OK : élément <dialog> du navigateur, ouvert par showModal().
     * Le navigateur annonce la fenêtre aux lecteurs d'écran, garde le clavier dedans, la ferme par Échap
     * et rend le focus à l'élément d'origine. Entrée valide le bouton OK, qui a le focus.
     * Clic à côté : attribut closedby="any" ; les navigateurs qui ne le connaissent pas (Safari) passent par outsideBox.
     */
    function messageBox(message, afterClose) {
        var dialog = document.createElement('dialog');
        var id = 'arfoooModalMsg' + (++messageCount);

        if (typeof dialog.showModal !== 'function') {
            window.alert($('<div>').html(message).text());
            if (afterClose) {
                afterClose();
            }
            return;
        }

        dialog.className = 'arfooo-modal';
        dialog.setAttribute('aria-labelledby', id);
        dialog.setAttribute('closedby', 'any');
        $(dialog)
            .append($('<p class="arfooo-modal-msg"></p>').attr('id', id).html(message))
            .append('<form method="dialog" class="arfooo-modal-actions"><button class="arfooo-modal-btn" autofocus>OK</button></form>');

        dialog.addEventListener('close', function () {
            dialog.remove();
            if (afterClose) {
                afterClose();
            }
        });

        if (!('closedBy' in HTMLDialogElement.prototype)) {
            var pressedOutside = false;
            dialog.addEventListener('pointerdown', function (event) { pressedOutside = outsideBox(event, dialog); });
            dialog.addEventListener('pointerup', function (event) {
                if (pressedOutside && outsideBox(event, dialog)) {
                    dialog.close();
                }
            });
        }

        document.body.appendChild(dialog);
        dialog.showModal();
    }

    $.alertDialog = function (message, callback) {
        messageBox(message, callback);
    };

    $.confirmDialog = function (message, callback) {
        messageBox(message, callback);
        return false;
    };

    /**
     * Formulaire contrôlé dans la page puis envoyé en arrière-plan ; le serveur répond en JSON
     * (status « ok » ou « error », message, parfois redirectUrl). Options :
     *   rules, messages : règles et textes de jquery.validate ;
     *   quiet : true pour marquer les champs en erreur sans écrire de texte (fenêtres) ;
     *   okText : texte affiché en cas de succès, à la place du message du serveur ;
     *   done(response, form) : appelé quand le visiteur ferme le message de succès.
     * Après un refus, le contrôle anti-robot du formulaire est relancé (jquery.antiSpam.js).
     */
    $.fn.jsonForm = function (options) {
        options = options || {};
        var validation = {
            rules: options.rules || {},
            messages: options.messages || {},
            submitHandler: function (form) {
                $(form).ajaxSubmit({
                    dataType: 'json',
                    success: function (response) {
                        if (response.status === 'error') {
                            $.alertDialog(response.message);
                            if ($.fn.antiSpamReset) {
                                $(form).antiSpamReset();
                            }
                        } else if (response.status === 'ok') {
                            $.alertDialog(options.okText || response.message, function () {
                                if (options.done) {
                                    options.done(response, form);
                                }
                            });
                        }
                    }
                });
                return false;
            }
        };
        if (options.quiet) {
            validation.errorPlacement = function () {};
        }
        return this.each(function () {
            $(this).validate(validation);
        });
    };

    /**
     * Formulaire d'une fenêtre ouverte par $.popup.open (jquery.popup.js) : contrôle anti-robot s'il y en a
     * un, champs contrôlés sans texte d'erreur, envoi en arrière-plan (options de jsonForm). La fenêtre se
     * referme après le message de succès, et par son bouton « Annuler » (input.close).
     */
    $.popupForm = function (selector, options) {
        $(document).data('popupStart', function ($window) {
            function close() {
                $window.dialog('close');
            }
            if ($.fn.antiSpam) {
                $('.antiSpam', $window).antiSpam();
            }
            $(selector, $window).jsonForm($.extend({ quiet: true, done: close }, options));
            $('input.close', $window).on('click', close);
        });
    };

    if ($.arfoooFormToolReady) {
        return;
    }
    $.arfoooFormToolReady = true;

    $(function () {
        // Champ en erreur : la ligne du formulaire (div « form... » ou cellule) est marquée, le texte se place en tête
        var rowSelector = "div[class^=form], td";
        $.validator.setDefaults({
            errorElement: "div",
            errorClass: "text_error",
            highlight: function (element) {
                $(element).closest(rowSelector).addClass("error");
            },
            unhighlight: function (element) {
                $(element).closest(rowSelector).removeClass("error");
            },
            errorPlacement: function ($error, $element) {
                $error.prependTo($element.closest(rowSelector));
            }
        });
        $.extend($.validator.messages, { required: setting.lang["This field is required"] });

        // Voile d'attente : affiché au premier appel au serveur, retiré quand tous ont répondu
        var $waiting = $('<div id="ajax-loading-overlay">'
            + '<svg class="ajax-spinner" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">'
            + '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.18"/>'
            + '<path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>'
            + '</svg><span></span></div>');
        $waiting.find('span').text(setting.lang["Loading..."]);
        $waiting.appendTo('body');
        $(document).on('ajaxSend', function () {
            $waiting.css('display', 'flex');
        }).on('ajaxStop', function () {
            $waiting.css('display', 'none');
        });
    });
})(jQuery);
