/**
 * Super Arfooo - file des fiches en attente (modération et administration) : tout cocher, e-mail par défaut
 * ou personnalisé pour chaque fiche, message type, variables à insérer
 *
 * Réécrit en novembre 2026. Les gestes sont écoutés sur le formulaire entier : ils valent aussi pour les
 * fiches que le rafraîchissement ajoute (jquery.waitingSitesUpdater.js). Les messages types viennent de la
 * page (variable emailMessages).
 */
$(function () {
    var $form = $("#waitingSitesForm");

    /** Numéro de la fiche, lu dans le nom d'un champ : « subject[19] » donne 19 */
    function siteIdOf(element) {
        return (element.name.match(/\[(\d+)\]/) || [])[1];
    }

    $("#selectAllButton").on("click", function () {
        $("input[name^=siteIds]", $form).prop("checked", true);
    });

    // E-mail personnalisé : son formulaire s'affiche ; e-mail par défaut : il se masque
    // (l'ancien script l'affichait ou le masquait à chaque clic, quel que soit le bouton)
    $form.on("click", "input[name^=emailType]", function () {
        $(document.getElementById("messageTable[" + siteIdOf(this) + "]")).toggle(this.value == "custom");
    });

    // Message type choisi : son sujet et son texte remplissent l'e-mail de la fiche
    $form.on("change", "select[name^=messageId]", function () {
        var message = emailMessages[this.value];
        var siteId = siteIdOf(this);
        if (message) {
            $form[0]["subject[" + siteId + "]"].value = message.title;
            $form[0]["description[" + siteId + "]"].value = message.description;
        }
    });

    // Bouton de variable (« [site name] »...) : ajoutée à la fin du texte de l'e-mail
    $form.on("click", "input[type=button].autocode", function () {
        var $text = $(this).parent().find("textarea");
        $text.val($text.val() + this.value);
    });

    if (!setting.skipAutoRefresh) {
        $.waitingSitesUpdater();
    }
});
