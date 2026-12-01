/**
 * Super Arfooo - page de connexion de l'espace webmaster : inscription (envoyée en arrière-plan),
 * connexion, lien « mot de passe oublié »
 * Réécrit en novembre 2026.
 */
$(function () {
    // Inscription : l'adresse est proposée au serveur, qui dit si elle peut servir
    $("#registerForm").jsonForm({
        rules: {
            email: {
                required: true,
                email: true,
                remote: { url: AppRouter.getRewrittedUrl("/webmaster/isEmailAcceptable"), type: "POST", global: false }
            },
            password: "required",
            passwordConfirmation: { required: true, equalTo: "#registerForm input[name=password]" }
        },
        messages: {
            email: {
                required: _t("Please enter your email"),
                email: _t("Your email must be in format - name@domain.com"),
                remote: _t("Email cannot be used")
            },
            password: _t("Please enter password"),
            passwordConfirmation: {
                required: _t("Please confirm your password"),
                equalTo: _t("Passwords aren't equal")
            }
        },
        // Compte créé et connecté : retour à la page voulue (inscription d'un site, paiement) ou à « Mon espace ».
        // Compte à confirmer par e-mail : le formulaire d'inscription se replie, la connexion prend le curseur.
        done: function (response) {
            if (response && response.redirectUrl) {
                window.location.href = response.redirectUrl;
                return;
            }
            $("#registerLayer").slideUp("slow");
            $("#webmasterLoginForm input[name=email]").trigger("focus");
        }
    });

    $("#webmasterLoginForm").validate({
        rules: { email: "required", password: "required" },
        messages: {
            email: _t("Please enter your email"),
            password: _t("Please enter password")
        }
    });

    $(".antiSpam").antiSpam();

    $("#lostPasswordLink").on("click", function () {
        $.popup.open(this.href, this.title);
        return false;
    });
});
