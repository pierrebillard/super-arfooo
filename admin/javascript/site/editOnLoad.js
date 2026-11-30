/**
 * Super Arfooo - administration : page « Modifier le site » (formulaire de la fiche, image de la fiche,
 * avis, publicités de sa page)
 * Réécrit en novembre 2026.
 */
$(function () {
    $("#itemForm").itemEditor({ mode: "admin", item: setting.item });
    $("#editAdsForm").adEditor(setting.adPage);

    // Image propre à la fiche : envoyée dès qu'elle est choisie, affichée à la place de la précédente
    new $.AjaxUpload('uploadThumbButton', {
        action: AppRouter.getRewrittedUrl('/admin/site/uploadSiteImage/' + setting.item.siteId),
        name: 'siteImage',
        responseType: 'json',
        onComplete: function (fileName, response) {
            $("#siteThumb").attr('src', response.imageSrc);
            $("#removeImageLink").show();
        }
    });

    // Liens qui ouvrent leur page dans une fenêtre (contacter le webmaster)
    $("a.dialog").on("click", function () {
        $.popup.open(this.href, $(this).attr("title"));
        return false;
    });

    CommentEditor();
});
