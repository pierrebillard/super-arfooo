/* Super Arfooo - administration : messages types. Un bouton de variable (« [site name] »...) l'ajoute à la fin du texte voisin */
$(function () {
    $("input[type=button].autocode").on("click", function () {
        var $text = $(this).parent().find("textarea");
        $text.val($text.val() + this.value);
    });
});
