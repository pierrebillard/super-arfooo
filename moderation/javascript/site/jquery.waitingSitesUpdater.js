/**
 * Super Arfooo - file des fiches en attente tenue à jour sans recharger la page : toutes les dix secondes, les
 * fiches traitées ailleurs disparaissent et les nouvelles s'ajoutent
 *
 * Réécrit en novembre 2026, cartes en décembre 2026. Mise en service : $.waitingSitesUpdater().
 * Les nouvelles fiches sont ajoutées après les fiches présentes, sans toucher à celles-ci : le texte en cours de
 * frappe (raison d'un refus, e-mail) n'est jamais perdu. Les cartes gardent leurs classes (l'ancien script les
 * remplaçait par les couleurs alternées de l'ancienne liste, ce qui défaisait la mise en page).
 */
(function ($) {

    $.waitingSitesUpdater = function () {
        var $holder = $("#holderOfWaitingSites");
        var siteIds = $("#waitingSitesForm input[name='siteIds[]']").map(function () {
            return this.value;
        }).get();

        function items() {
            return $holder.children("[id^=siteItem]");
        }

        /** Compteur du titre, message « aucune fiche », fiches cochées */
        function repaint() {
            $("#countOfWaitingSites").text(siteIds.length);
            $("#wqEmpty").prop("hidden", items().length > 0);
            if (window.arfoooWaitingCount) {
                window.arfoooWaitingCount();
            }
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
                    var $html = $($.parseHTML(html));
                    $holder.append($html);
                    if (window.arfoooWaitingFold) {
                        window.arfoooWaitingFold($holder);
                    }
                    repaint();
                });
            }, "json");
        }

        window.setInterval(refresh, 10000);
    };

})(jQuery);
