/**
 * Super Arfooo - administration : options d'un champ supplémentaire à liste (boutons radio, cases, liste
 * déroulante), sur le formulaire de création (page d'une catégorie) et de modification d'un champ
 *
 * Écrit en novembre 2026 : ce code était recopié dans les deux pages.
 * La page fournit (admin/templates/arfooo/extraField/fields.tpl) : le modèle d'une ligne dans
 * #extraFieldOptionTemplate ({1} : numéro de l'option, vide pour une nouvelle), le tableau #extraFieldTable,
 * le bouton #addNewFieldButton et l'ajout en lot (#batchModeLink, #batchModeDiv, #batchTextarea, #addBatchButton).
 *
 * extraFieldOptionRows(typeSelect, listTypes) : typeSelect, la liste « type du champ » ; listTypes, les types
 * qui ont des options. Rend { add(libellé, numéro), syncType() }.
 */
function extraFieldOptionRows(typeSelect, listTypes) {
    var template = String($("#extraFieldOptionTemplate").val() || "").trim();
    var rank = 1;

    /** Ajoute une ligne d'option ; son bouton « Supprimer » la vide et la masque */
    function add(label, value) {
        var $row = $(template.replace(/\{0\}/g, String(rank++)).replace(/\{1\}/g, value || ""));
        $("#extraFieldTable").append($row);
        var $input = $("input:first", $row).val(label || "");
        $("input:last", $row).on("click", function () {
            $input.val("");
            $row.hide();
        });
        return $row;
    }

    /** Selon le type choisi : ajout d'options proposé ou non, lignes propres au type (adresse, fichier) affichées */
    function syncType() {
        var type = $(typeSelect).val();
        $("#batchModeControlDiv").toggle($.inArray(type, listTypes) !== -1);
        $("tr[class^=extraField_row_]").hide();
        $("tr[class^=extraField_row_" + type + "]").show();
    }

    $(typeSelect).on("change", syncType);
    $("#addNewFieldButton").on("click", function () {
        add();
    });
    $("#batchModeLink").on("click", function () {
        $("#batchModeDiv").toggle();
        return false;
    });
    // Ajout en lot : une option par ligne du texte
    $("#addBatchButton").on("click", function () {
        $.each($("#batchTextarea").val().split(/\r?\n/), function (index, line) {
            if (line.trim() !== "") {
                add(line);
            }
        });
        $("#batchTextarea").val("");
    });

    return { add: add, syncType: syncType };
}
