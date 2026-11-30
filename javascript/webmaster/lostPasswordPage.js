/**
 * Super Arfooo - page « Mot de passe oublié » ouverte directement (même envoi que la fenêtre de la page de
 * connexion, lostPasswordPopup.js)
 */
$(function () {
    $("#lostPasswordPageForm").jsonForm({
        rules: {
            email: { required: true, email: true }
        },
        messages: {
            email: {
                required: _t("Please enter your email"),
                email: _t("Your email must be in format - name@domain.com")
            }
        },
        okText: _t("New password was sent to your email"),
        done: function (response, form) {
            form.reset();
        }
    });
    $(".antiSpam").antiSpam();
});
