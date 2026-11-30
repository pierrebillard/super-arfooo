/* Super Arfooo - administration : pages de publicité à un ou deux formulaires d'emplacements (réécrit en novembre 2026) */
$(function () {
    $("#editAdsForm").adEditor(setting.adPage);
    if (setting.adPage2) {
        $("#editAdsForm2").adEditor(setting.adPage2);
    }
});
