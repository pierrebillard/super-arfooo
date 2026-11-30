/**
 * Super Arfooo - administration : page des tags. Le lien « enregistrer » d'une ligne (attribut execute="save")
 * envoie son petit formulaire en arrière-plan
 * Réécrit en novembre 2026. Le message s'affiche une fois le tag enregistré (il partait avant la réponse).
 */
$(function () {
    $("tr[tagId]").on("click", "a[execute=save]", function () {
        var tagId = $(this).closest("tr").attr("tagId");
        $("#tagForm" + tagId).ajaxSubmit({
            success: function () {
                $.alertDialog(setting.lang['The tag was saved.']);
            }
        });
        return false;
    });
});
