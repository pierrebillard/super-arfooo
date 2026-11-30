/**
 * Super Arfooo - formulaire d'inscription ou de modification d'une fiche par son webmaster
 * Réécrit en novembre 2026. Les réglages viennent de la page (variable setting, posée par le gabarit).
 */
$(function () {
    $("#itemForm").itemEditor({
        mode: setting.newUser ? "newUser" : "user",
        item: setting.item,
        tempId: setting.tempId,
        metaDataUrl: setting.metaDataUrl
    });
    $(".antiSpam").antiSpam();
});
