/*
 * Super Arfooo - Protection anti-spam des formulaires (remplace jquery.captchaCode.js)
 *
 * $(".antiSpam", form).antiSpam() : ajoute au formulaire le champ piège, l'horodatage signé et, si l'administrateur a
 * saisi ses clés, le contrôle invisible de Cloudflare Turnstile (aucune case à cocher, aucun code à recopier).
 * $(form).antiSpamReset() : après un envoi refusé, demande un nouveau jeton Turnstile (un jeton ne sert qu'une fois).
 */
(function ($) {
    var turnstileLoading = null;

    function loadTurnstile() {
        if (window.turnstile) {
            return $.Deferred().resolve().promise();
        }
        if (!turnstileLoading) {
            var ready = $.Deferred();
            window.arfoooTurnstileReady = function () { ready.resolve(); };
            var script = document.createElement("script");
            script.src = "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=arfoooTurnstileReady";
            script.async = true;
            script.defer = true;
            script.onerror = function () { ready.reject(); };
            document.head.appendChild(script);
            turnstileLoading = ready.promise();
        }
        return turnstileLoading;
    }

    $.fn.antiSpam = function () {
        return this.each(function () {
            var $box = $(this);
            if ($box.data("antiSpamStarted")) {
                return;
            }
            $box.data("antiSpamStarted", true);

            $.ajax({
                url: AppRouter.getRewrittedUrl("/antispam/fields"),
                type: "POST",
                dataType: "json",
                cache: false
            }).done(function (r) {
                $box.empty();
                // Champ piège : hors de l'écran plutôt que masqué, certains robots sautent les champs masqués.
                $('<div aria-hidden="true"></div>')
                    .css({ position: "absolute", left: "-10000px", top: "auto", width: "1px", height: "1px", overflow: "hidden" })
                    .append($('<input type="text" value="" autocomplete="off" tabindex="-1" />').attr("name", r.honeypot))
                    .appendTo($box);
                $('<input type="hidden" name="form_time" />').val(r.time).appendTo($box);
                $('<input type="hidden" name="form_token" />').val(r.token).appendTo($box);

                if (r.siteKey) {
                    var $holder = $('<div class="antiSpam-turnstile"></div>').appendTo($box);
                    loadTurnstile().done(function () {
                        $box.data("widgetId", window.turnstile.render($holder[0], {
                            sitekey: r.siteKey,
                            language: r.language,
                            "refresh-expired": "auto",
                            // Erreur de Turnstile (clé publique refusée, réseau) : prise en charge ici, sans erreur dans la
                            // console. Le serveur répond alors que la vérification est encore en cours.
                            "error-callback": function () { return true; }
                        }));
                    });
                }
            });
        });
    };

    $.fn.antiSpamReset = function () {
        return this.each(function () {
            $(".antiSpam", this).addBack(".antiSpam").each(function () {
                var widgetId = $(this).data("widgetId");
                if (widgetId !== undefined && window.turnstile) {
                    window.turnstile.reset(widgetId);
                }
            });
        });
    };
})(jQuery);
