/**
 * Super Arfooo - file des fiches en attente tenue à jour sans recharger la page : toutes les dix secondes, les
 * fiches traitées ailleurs disparaissent et les nouvelles s'ajoutent
 *
 * Réécrit en novembre 2026. Mise en service : $.waitingSitesUpdater().
 * Les nouvelles fiches sont ajoutées après les fiches présentes, sans toucher à celles-ci. L'ancien script
 * réécrivait toute la liste : le texte en cours de frappe (raison d'un refus, e-mail) était perdu, et la
 * pagination prenait la couleur d'une fiche.
 */
(function ($) {

    $.waitingSitesUpdater = function () {
        var $holder = $("#holderOfWaitingSites");
        var siteIds = $("#waitingSitesForm input[name='siteIds[]']").map(function () {
            return this.value;
        }).get();

        function items() {
            return $holder.children("div[id^=siteItem]");
        }

        /** Compteur de la page et couleurs alternées des fiches */
        function repaint() {
            $("#countOfWaitingSites").text(siteIds.length);
            items().each(function (index) {
                this.className = "column_in_waiting_site_" + (index % 2 ? "blue" : "grey");
            });
        }

        function refresh() {
            $.post(AppRouter.getRewrittedUrl('/moderation/site/compareWaitingSites'), { waitingSitesIds: siteIds.join(",") }, function (sites) {
                siteIds = sites.waiting;
                $.each(sites.toRemove, function (index, siteId) {
                    $("#siteItem" + siteId).remove();
                });
                if (!sites.toAdd.length) {
                    repaint();
                    return;
                }
                $.post(AppRouter.getRewrittedUrl('/moderation/site/getWaitingSitesHtml'), { siteIds: sites.toAdd.join(",") }, function (html) {
                    var $last = items().last();
                    if ($last.length) {
                        $last.after(html);
                    } else {
                        $holder.prepend(html);
                    }
                    repaint();
                });
            }, "json");
        }

        window.setInterval(refresh, 10000);
    };

})(jQuery);
