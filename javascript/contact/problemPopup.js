/**
 * Super Arfooo - fenêtre « Signaler un problème » d'une fiche : le type de problème est obligatoire
 * Réécrit en novembre 2026 ($.popupForm : jquery.formTool.js).
 */
$.popupForm("#problemPopupForm", {
    rules: { type: "required" },
    okText: _t("Your message was saved")
});
