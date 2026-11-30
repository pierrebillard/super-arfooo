/**
 * Super Arfooo - administration : actions sur les avis d'un tableau (enregistrer le texte corrigé, supprimer,
 * bannir l'adresse IP de l'auteur)
 *
 * Réécrit en novembre 2026. Chaque ligne <tr id="commentForm..."> porte ses champs et trois liens dont
 * l'attribut rel dit l'action (admin/templates/arfooo/comment/actions.tpl). Mise en service : CommentEditor().
 */
function CommentEditor() {
    $(document).on("click", "tr[id^=commentForm] a[rel]", function () {
        var $row = $(this).closest("tr");
        var value = function (name) {
            return $("[name=" + name + "]", $row).val();
        };
        var send = function (action, data, doneText) {
            $.post(AppRouter.getRewrittedUrl("/admin/comment/" + action), data, function () {
                $.alertDialog(_t(doneText));
            });
        };

        switch ($(this).attr("rel")) {
            case "save":
                send("save", { commentId: value("commentId"), pseudo: value("pseudo"), date: value("date"), text: value("text") },
                     "The comment was saved.");
                return false;

            case "delete":
                $.confirmDialog(_t("Do you really want to delete it?"), function () {
                    $row.hide();
                    send("delete", { commentId: value("commentId") }, "The comment was deleted.");
                });
                return false;

            case "banIp":
                send("banIp", { remoteIp: value("remoteIp") }, "The IP was banned.");
                return false;
        }
    });
}
