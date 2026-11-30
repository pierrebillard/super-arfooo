/**
 * Super Arfooo - fenêtre « Mot de passe oublié » de l'espace webmaster
 * Réécrit en novembre 2026 ($.popupForm : jquery.formTool.js).
 */
$.popupForm("#lostPasswordPopupForm", {
    rules: {
        email: { required: true, email: true }
    },
    messages: {
        email: {
            required: _t("Please enter your email"),
            email: _t("Your email must be in format - name@domain.com")
        }
    },
    okText: _t("New password was sent to your email")
});
