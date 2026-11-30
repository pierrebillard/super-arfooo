/**
 * Super Arfooo - fenêtre « Contacter le webmaster » d'une fiche
 * Réécrit en novembre 2026 ($.popupForm : jquery.formTool.js).
 */
$.popupForm("#contactPopupForm", {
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
    okText: _t("Your message was sent")
});
