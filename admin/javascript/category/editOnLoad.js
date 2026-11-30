/**
 * Super Arfooo - administration : modification d'une catégorie (description, champs supplémentaires, mise
 * en page de ces champs dans la recherche avancée)
 * Réécrit en novembre 2026.
 */
$(function () {
    var category = setting.category;
    $("#editCategoryForm").autoFill(category);
    tinyMCE.execCommand('mceAddControl', false, 'categoryDescription');

    // ---- Recherche avancée : chaque champ est un cadre à déplacer et à redimensionner ; la case « dans le
    // moteur de recherche » du tableau des champs l'affiche ou le masque
    // (le nom de la case, qui contient des crochets, n'était pas entre guillemets : le script s'arrêtait là)
    $.post(AppRouter.getRewrittedUrl("/extraField/getByCategoryId"), { categoryId: category.categoryId, mode: "searchEdit" }, function (html) {
        $("#searchEngineExtraFields").append(html).find(".searchModule")
            .draggable({ containment: 'parent' })
            .resizable({ containment: 'parent' })
            .css({ backgroundColor: "#fff", cursor: "move", border: "1px solid #ccc" })
            .each(function () {
                var $module = $(this);
                var $box = $('#extraFieldsTable input[name="inSearchEngine[' + $module.attr("fieldId") + ']"]');
                if ($module.is(":visible")) {
                    $box.prop("checked", true);
                }
                $box.on("change", function () {
                    $module.toggle(this.checked);
                });
            });
    });

    // Enregistrement de la mise en page : position et taille de chaque cadre, affiché ou non
    $("#searchEngineExtraFieldsForm").on("submit", function () {
        var fields = {};
        $("#searchEngineExtraFields .searchModule").each(function () {
            var $module = $(this);
            var visible = $module.is(":visible");
            $module.show();   // un cadre masqué n'a ni position ni taille
            var position = $module.position();
            fields[$module.attr("fieldId")] = {
                left: position.left,
                top: position.top,
                width: $module.width(),
                height: $module.height(),
                display: visible ? 1 : 0
            };
            $module.toggle(visible);
        });
        $.post(AppRouter.getRewrittedUrl("/admin/category/saveSearchEngineExtraFieldSettings"),
               { categoryId: category.categoryId, fields: fields }, function () {
            $.alertDialog(_t("Changes were saved"));
        }, "json");
        return false;
    });

    // ---- Champs supplémentaires de la catégorie : ordre par glisser, et formulaire d'un nouveau champ
    $("#extraFieldsTable").sortableRows(AppRouter.getRewrittedUrl("/admin/extraField/savePositions"));
    extraFieldOptionRows("#newExtraFieldForm select[name=type]", ["radio", "select", "checkbox"]);
});
