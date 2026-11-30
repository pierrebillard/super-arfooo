/**
 * Super Arfooo - choix des mots-clés d'une fiche : une liste déroulante par mot-clé, une liste vide de plus
 * tant que le nombre permis n'est pas atteint, et pas deux fois le même mot-clé
 *
 * Réécrit en novembre 2026. $(formulaire).keywordSelector({ keywordIds: [numéros déjà choisis] })
 * La page fournit le modèle d'une ligne dans <textarea id="keywordRowTemplate"> ({0} : rang de la ligne)
 * et le tableau #keywordsSelectTable qui reçoit les lignes.
 */
(function ($) {

    $.fn.keywordSelector = function (params) {
        var template = $("#keywordRowTemplate").val();
        if (template === undefined) {
            return this;
        }
        var max = setting.maxKeywordsCountPerSite;

        return this.each(function () {
            var form = this;
            var rows = 0;

            function addRow(keywordId) {
                var $row = $(template.replace(/\{0\}/g, String(++rows)));
                $("#keywordsSelectTable").append($row);
                $("[name='keywords[]']", $row).val(keywordId);
            }

            $(form).on("change", "[name='keywords[]']", function () {
                var chosen = $(this).val();
                var $lists = $("[name='keywords[]']", form);
                var same = 0;
                var empty = 0;
                $lists.each(function () {
                    var value = $(this).val();
                    same += value == chosen ? 1 : 0;
                    empty += value == "" ? 1 : 0;
                });
                if (chosen != "" && same > 1) {
                    $.alertDialog(setting.lang['You have already added this keyword. Select another one.']);
                    $(this).val("");
                    return;
                }
                // Plus aucune liste vide : on en propose une, dans la limite permise
                if (!empty && $lists.length < max) {
                    addRow("");
                }
            });

            var keywordIds = params.keywordIds ? params.keywordIds.slice() : [];
            if (params.keywordIds && keywordIds.length < max) {
                keywordIds.push("");
            }
            $.each(keywordIds, function (index, keywordId) {
                addRow(keywordId);
            });
        });
    };

})(jQuery);
