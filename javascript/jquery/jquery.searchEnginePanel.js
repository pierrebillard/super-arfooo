/**
 * Super Arfooo - panneau de recherche avancée de l'en-tête : le lien « Recherche avancée » l'ouvre et le
 * referme ; son contenu (catégorie et champs supplémentaires de cette catégorie) vient du serveur
 *
 * Réécrit en novembre 2026. Mise en service : $.searchEnginePanel() (main/loadSearchEngine.js).
 */
(function ($) {

    $.searchEnginePanel = function () {
        var $panel = $("#searchEngineExtraFields");
        var $card = $("#search");

        /** Charge les champs de recherche d'une catégorie, puis déplie le panneau */
        function load(categoryId) {
            $.ajax({
                type: "POST",
                url: AppRouter.getRewrittedUrl("/extraField/getByCategoryId"),
                data: { categoryId: categoryId, mode: "search" },
                global: false
            }).done(function (html) {
                // Les champs sont placés en position absolue : le panneau prend la hauteur du plus bas
                var lowest = 0;
                $panel.empty().append(html).find(".searchModule").each(function () {
                    var $module = $(this);
                    lowest = Math.max(lowest, parseInt($module.css("height"), 10) + parseInt($module.css("top"), 10));
                });
                $panel.css("height", lowest ? lowest + 10 : "auto");

                // Recherche en cours dans cette catégorie : ses valeurs sont remises dans les champs
                if (setting.searchValues && setting.searchValues.categoryId == categoryId) {
                    $("#searchPanelForm").autoFill(setting.searchValues);
                }
                $card.addClass("search-expanded");
                $panel.addClass("is-open");
            });
        }

        // Changement de catégorie dans le panneau : ses champs remplacent les précédents
        $panel.on("change", "#searchEngineCategoryId", function () {
            load($(this).val());
        });

        $("#advancedSearchLink").on("click", function () {
            var $link = $(this);
            if ($panel.hasClass("is-open")) {
                $link.removeClass("is-open");
                $panel.addClass("is-closing");
                window.setTimeout(function () {
                    $panel.removeClass("is-open is-closing");
                    $card.removeClass("search-expanded");
                }, 220);
            } else {
                $link.addClass("is-open");
                load(setting.categoryId || 0);
            }
            return false;
        });
    };

})(jQuery);
