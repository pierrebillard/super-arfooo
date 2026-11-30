/**
 * Super Arfooo - outils des pages de l'administration et de la modération : fenêtres de message et de
 * confirmation (boîtes de dialogue de jQuery UI), liens à confirmer, présentation des erreurs de saisie
 *
 * Réécrit en novembre 2026.
 *   $.alertDialog(message, ensuite)   : message avec un bouton Ok ;
 *   $.confirmDialog(message, siOui)   : question avec Annuler et Oui ;
 *   $.confirmLinkClick(message, adresse) : pour un lien, onclick="return $.confirmLinkClick('...', this.href)".
 */
(function ($) {

    /** Ouvre une fenêtre ; retirée de la page quand elle se ferme */
    function open(message, options) {
        var $window = $('<div></div>').attr("title", _t('Validation message'))
            .append($('<p style="text-align:center;font-size:1.2em"><br/></p>').append($('<b></b>').html(message)));
        $window.dialog($.extend({
            autoOpen: true,
            modal: true,
            close: function () {
                $window.remove();
            }
        }, options));
    }

    /** Bouton qui ferme la fenêtre puis lance la suite, s'il y en a une */
    function button(next) {
        return function () {
            $(this).dialog("close");
            if (next) {
                next();
            }
        };
    }

    $.alertDialog = function (message, callback) {
        var buttons = {};
        buttons[_t("Ok")] = button(callback);
        open(message, { buttons: buttons });
    };

    $.confirmDialog = function (message, callback) {
        var buttons = {};
        buttons[_t("Cancel")] = button();
        buttons[_t("Yes")] = button(callback);
        open(message, { buttons: buttons, resizable: false, draggable: false });
    };

    $.confirmLinkClick = function (message, url) {
        $.confirmDialog(message, function () {
            location.href = url;
        });
        return false;
    };

    /**
     * Tableau dont les lignes se rangent en les faisant glisser (jquery.tablednd.js) : les couleurs alternées
     * suivent, et le nouvel ordre (numéro de la ligne => rang) part à saveUrl.
     */
    $.fn.sortableRows = function (saveUrl) {
        return this.tableDnD({
            onDragClass: "rowDrag",
            onChange: function (table) {
                $("tbody tr", table).each(function (index) {
                    $(this).toggleClass("line1", index % 2 === 0).toggleClass("line2", index % 2 === 1);
                });
            },
            onDrop: function () {
                $.post(saveUrl, { positions: $.tableDnD.getRowsPositions() });
            }
        });
    };

    // Champ en erreur : la ligne du tableau est marquée, le texte se place en tête de la cellule
    $(function () {
        if (!$.validator) {
            return;
        }
        $.validator.setDefaults({
            debug: false,
            errorElement: "label",
            errorClass: "text_error",
            highlight: function (element) {
                $(element).closest("tr").addClass("error");
            },
            unhighlight: function (element) {
                $(element).closest("tr").removeClass("error");
            },
            errorPlacement: function ($error, $element) {
                $error.prependTo($element.closest("td"));
            }
        });
    });

})(jQuery);
