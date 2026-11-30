/**
 * Super Arfooo - administration : page « Sites et catégories » (sous-catégories à ranger, ajout d'un site
 * dans la catégorie affichée, publicités de la catégorie)
 * Réécrit en novembre 2026.
 */
$(function () {
    // Liste « Aller à la catégorie »
    $("#categoriesSelect").on("change", function () {
        window.location.href = AppRouter.getRewrittedUrl('/admin/category/index/' + $(this).val());
    });

    // Les sous-catégories se rangent en les faisant glisser
    $("#categoriesTable").sortableRows(AppRouter.getRewrittedUrl("/admin/category/savePositions"));

    if (setting.categoryId) {
        $("#itemForm").itemEditor({ mode: "admin", categoryId: setting.categoryId, tempId: setting.tempId });
        $("#editAdsForm").adEditor(setting.adPage);
        $("#editAdsForm2").adEditor(setting.adPage2);
    }
});
