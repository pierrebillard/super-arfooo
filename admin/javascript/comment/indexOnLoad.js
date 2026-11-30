/**
 * Super Arfooo - administration : page des avis (choix des avis validés ou en attente, actions sur chacun)
 * Réécrit en novembre 2026.
 */
$(function () {
    $("#commentSelect").on("change", function () {
        window.location.replace(AppRouter.getRewrittedUrl("/admin/comment/index/" + this.value));
    });
    CommentEditor();
});
