/**
 * Super Arfooo - remplit les champs d'un formulaire d'après un objet « nom du champ => valeur »
 * (cases et boutons radio cochés, listes à choix multiple sélectionnées, autres champs renseignés)
 *
 * Réécrit en novembre 2026. Un champ absent de l'objet n'est pas touché, sauf une liste à choix multiple,
 * dont toutes les options sont alors désélectionnées (comportement d'origine, gardé).
 */
jQuery.fn.autoFill = function (data) {
    /** La valeur donnée (seule ou en tableau) contient-elle celle de l'élément ? */
    function matches(given, value) {
        return Array.isArray(given) ? given.indexOf(value) !== -1 : given == value;
    }

    return this.each(function () {
        jQuery.each(this.elements, function () {
            var given = data[this.name];
            switch (this.type) {
                case "radio":
                case "checkbox":
                    if (given != undefined) {
                        this.checked = matches(given, this.value);
                    }
                    break;

                case "select-multiple":
                    jQuery("option", this).each(function () {
                        this.selected = given != undefined && matches(given, this.value);
                    });
                    break;

                default:
                    if (given != undefined) {
                        this.value = given;
                    }
            }
        });
    });
};
