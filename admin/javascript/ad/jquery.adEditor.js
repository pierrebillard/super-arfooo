/**
 * Super Arfooo - administration : publicités d'une page de l'annuaire. Chaque liste du formulaire porte le nom
 * d'un emplacement ; un changement est enregistré aussitôt
 *
 * Réécrit en novembre 2026. $(formulaire).adEditor("nom de la page") ; le formulaire, masqué au départ dans
 * certains gabarits, s'affiche une fois rempli avec les publicités enregistrées.
 */
(function ($) {

    $.fn.adEditor = function (page) {
        return this.each(function () {
            var form = this;
            var $form = $(form);

            $.post(AppRouter.getRewrittedUrl("/admin/ad/getAdsOnPage"), { page: page }, function (ads) {
                $form.autoFill(ads).css("visibility", "visible");
            }, "json");

            $form.on("change", ":input", function () {
                // Le réglage « prédéfini » entraîne le réglage général de la page
                if (this.name == "predefine") {
                    var chosen = this.value;
                    $(form.general).each(function () {
                        this.checked = this.value == chosen;
                    });
                }
                $.post(AppRouter.getRewrittedUrl("/admin/ad/update"), { page: page, place: this.name, adCriterionId: $(this).val() }, function () {
                    $.alertDialog(_t("Change was saved"));
                });
            });

            $form.on("click", "input[type=radio]", function () {
                this.blur();
            });
        });
    };

})(jQuery);
