/**
 * Super Arfooo - file des fiches en attente (modération et administration) : cases à cocher et compteur, décision
 * directe depuis une carte, description repliable, e-mail par défaut ou personnalisé, message type, variables
 *
 * Réécrit en novembre 2026, cartes en décembre 2026. Les gestes sont écoutés sur le formulaire entier : ils valent
 * aussi pour les fiches que le rafraîchissement ajoute (jquery.waitingSitesUpdater.js). Les messages types viennent
 * de la page (variable emailMessages). Le formulaire envoyé au serveur ne change pas : siteIds[], status, reason[]...
 */
$(function () {
    var $form = $("#waitingSitesForm");

    /** Numéro de la fiche, lu dans le nom d'un champ : « subject[19] » donne 19 */
    function siteIdOf(element) {
        return (element.name.match(/\[(\d+)\]/) || [])[1];
    }

    /** Nombre de fiches cochées, dans la barre du haut ; la case « Tout cocher » suit l'état de la liste */
    function countSelected() {
        var $boxes = $("input[name^=siteIds]", $form);
        var checked = $boxes.filter(":checked").length;
        $("#wqSelectedCount").text(checked);
        $("#selectAllButton").prop("checked", $boxes.length > 0 && checked === $boxes.length);
        $boxes.each(function () {
            $(this).closest(".wq-card").toggleClass("wq-card--selected", this.checked);
        });
    }
    window.arfoooWaitingCount = countSelected;

    $("#selectAllButton").on("change", function () {
        $("input[name^=siteIds]", $form).prop("checked", this.checked);
        countSelected();
    });
    $form.on("change", "input[name^=siteIds]", countSelected);

    /** Descriptions longues repliées : le bouton « Lire toute la description » n'apparaît que si le texte dépasse */
    function foldDescriptions(scope) {
        $("[data-wq-desc]", scope).each(function () {
            var $more = $(this).next("[data-wq-more]");
            if (this.scrollHeight > this.clientHeight + 4) {
                $more.prop("hidden", false);
            }
        });
    }
    window.arfoooWaitingFold = foldDescriptions;
    foldDescriptions($form);
    $form.on("click", "[data-wq-more]", function () {
        var $desc = $(this).prev("[data-wq-desc]").toggleClass("wq-desc--open");
        $(this).text($desc.hasClass("wq-desc--open") ? $(this).data("less") : $(this).data("more"));
    });

    // Décision directe depuis une carte : seule cette fiche est cochée, la décision est choisie, le formulaire part.
    // Correction et refus demandent une raison : sans elle, le volet s'ouvre et le champ reçoit le curseur.
    $form.on("click", "[data-wq-decide]", function () {
        var $card = $(this).closest(".wq-card");
        var status = $(this).data("wq-decide");
        var $reason = $card.find("textarea[name^=reason]");
        // « J'ai vérifié le badge » (1.8.4) ne demande pas de raison, comme « Valider »
        if (status !== "validated" && status !== "badge" && !$.trim($reason.val())) {
            $card.find("details.wq-reason").prop("open", true);
            $card.find("[data-wq-need]").prop("hidden", false);
            $reason.trigger("focus");
            return;
        }
        $("input[name^=siteIds]", $form).prop("checked", false);
        $card.find("input[name^=siteIds]").prop("checked", true);
        $("#wqStatus").val(status);
        // requestSubmit : envoi normal du navigateur (événement submit compris), comme un clic sur « Appliquer »
        if ($form[0].requestSubmit) {
            $form[0].requestSubmit();
        } else {
            $form.trigger("submit");
        }
    });
    $form.on("input", "textarea[name^=reason]", function () {
        if ($.trim(this.value)) {
            $(this).closest(".wq-card").find("[data-wq-need]").prop("hidden", true);
        }
    });

    // E-mail personnalisé : son formulaire s'affiche ; e-mail par défaut : il se masque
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

    countSelected();
    if (!setting.skipAutoRefresh) {
        $.waitingSitesUpdater();
    }
});
