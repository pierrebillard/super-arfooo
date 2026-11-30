/**
 * Super Arfooo - administration : modification d'un champ supplémentaire
 * Réécrit en novembre 2026 (options de la liste : extraField/optionRows.js).
 */
$(function () {
    $("#editExtraFieldForm").autoFill(setting.extraField);

    var rows = extraFieldOptionRows("#editExtraFieldForm select[name=type]", ["radio", "select", "checkbox", "range"]);
    rows.syncType();
    $.each(setting.extraField.options || [], function () {
        rows.add(this.label, this.value);
    });

    // Les options se rangent en les faisant glisser
    $("#extraFieldTable").tableDnD({ onDragClass: "rowDrag" });
});
