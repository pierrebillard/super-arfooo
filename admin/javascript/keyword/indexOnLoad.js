/**
 * Super Arfooo - administration : page des mots-clés (publicités de la page, ajout d'un mot-clé)
 * Réécrit en novembre 2026. Le serveur dit si le mot-clé tapé existe déjà.
 */
$(function () {
    $("#editAdsForm").adEditor(setting.adPage);

    $("#newKeywordForm").validate({
        rules: {
            keyword: {
                remote: { url: AppRouter.getRewrittedUrl("/admin/keyword/checkIsBusy"), type: "POST" }
            }
        },
        messages: {
            keyword: {
                required: _t("Please enter keyword"),
                remote: _t("already present")
            }
        }
    });
});
