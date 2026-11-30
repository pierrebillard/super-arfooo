/**
 * Super Arfooo - page « Contact » : message à l'administrateur de l'annuaire
 * Réécrit en novembre 2026. L'adresse du visiteur est maintenant contrôlée dans la page (seule sa présence
 * l'était, alors que le texte d'erreur sur son format existait déjà).
 */
$(function () {
    $("#contactForm").jsonForm({
        rules: {
            yourEmail: { required: true, email: true },
            title: "required",
            description: "required"
        },
        messages: {
            yourEmail: {
                required: _t("Please enter your email"),
                email: _t("Your email must be in format - name@domain.com")
            }
        },
        okText: _t("Your message was sent"),
        done: function (response, form) {
            form.reset();
        }
    });
    $(".antiSpam").antiSpam();
});
