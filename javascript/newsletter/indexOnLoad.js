/**
 * Super Arfooo - page de la lettre d'information : inscription ou désinscription envoyée en arrière-plan,
 * puis la page indiquée par le serveur
 * Réécrit en novembre 2026.
 */
$(function () {
    $("#newsletterForm").jsonForm({
        done: function (response) {
            location.href = response.redirectUrl;
        }
    });
    $(".antiSpam", "#newsletterForm").antiSpam();
});
