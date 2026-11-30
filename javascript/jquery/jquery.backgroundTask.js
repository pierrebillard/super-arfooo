/**
 * Super Arfooo - pilotage d'une tâche de fond de l'administration (lettre d'information, vignettes, liens
 * retour, réponse des sites) : boutons Démarrer, Pause, Reprendre et Arrêter, avancement relu chaque seconde
 *
 * Réécrit en novembre 2026. $.backgroundTask("nom de la tâche") ; la page fournit le formulaire
 * #backgroundTaskControlForm (boutons nommés start, pause, resume, stop) et le bloc d'avancement
 * (admin/templates/arfooo/includes/taskProgress.tpl). Côté serveur : admin/controllers/TaskController.php.
 */
(function ($) {

    $.backgroundTask = function (taskId) {
        var form = $("#backgroundTaskControlForm")[0];
        var started = false;        // la tâche a été lancée depuis cette page : on la recharge à la fin
        var buttonsSet = false;

        /** Affiche les boutons nommés, masque les autres */
        function show(names) {
            $.each(["start", "pause", "resume", "stop"], function (index, name) {
                $(form[name]).toggle($.inArray(name, names) !== -1);
            });
        }

        function send(action) {
            $.post(AppRouter.getRewrittedUrl('/admin/task/' + action), { taskId: taskId });
        }

        function refresh() {
            $.post(AppRouter.getRewrittedUrl('/admin/task/getStatus'), { taskId: taskId }, display, "json");
        }

        /** Avancement renvoyé par le serveur : état, éléments traités, total */
        function display(task) {
            var status = task.status;
            if (status == "active" || status == "pause" || status == "finish") {
                // Tâche déjà en cours à l'ouverture de la page : les boutons suivent son état
                if (!buttonsSet) {
                    buttonsSet = true;
                    if (status == "active") {
                        show(["pause", "stop"]);
                    } else if (status == "pause") {
                        show(["resume", "stop"]);
                    }
                }
                var percentage = task.totalItems > 0 ? Math.floor(task.parsedItems * 100 / task.totalItems) + "%" : "100%";
                $("#taskParsedItems").text(task.parsedItems);
                // État dans la langue de l'administration (textes posés par includes/taskProgress.tpl)
                $("#taskStatus").text($("#taskStatus").attr("data-" + status) || status);
                $("#taskPercentage").text(percentage);
                $("#progressBar").css("width", percentage);
                $("#progressBarOutline").show();
                $("#progressInformation").show();
            }

            if (!status || status == "finish") {
                show(["start"]);
                $("#progressBarOutline").hide();
                if (started) {
                    window.location.reload();
                }
            } else {
                window.setTimeout(refresh, 1000);
            }
        }

        /** Réponse à la préparation de la tâche : le serveur dit s'il a pu la lancer */
        function afterInit(response) {
            if (response && response.started === false) {
                started = false;
                show(["start"]);
                $.alertDialog(_t("The task could not be started."));
                return;
            }
            $("#progressBar").css("width", "0%");
            refresh();
        }

        $(form.start).on("click", function () {
            started = true;
            show(["pause", "stop"]);
            if (typeof tinyMCE != 'undefined') {
                tinyMCE.triggerSave(true, true);
            }
            var refused = function () {
                afterInit({ started: false });
            };
            if ($(form).attr('action')) {
                // Le formulaire porte ses propres champs et son adresse (lettre d'information)
                $(form).ajaxSubmit({ dataType: "json", success: afterInit, error: refused });
            } else {
                $.post(AppRouter.getRewrittedUrl('/admin/task/init'), $(form).formSerialize() + "&taskId=" + taskId, afterInit, "json")
                    .fail(refused);
            }
        });
        $(form.pause).on("click", function () {
            show(["resume", "stop"]);
            send("pause");
        });
        $(form.resume).on("click", function () {
            show(["pause", "stop"]);
            send("resume");
        });
        $(form.stop).on("click", function () {
            show(["start"]);
            send("stop");
        });

        // À l'ouverture : une tâche tourne-t-elle déjà ?
        $("#progressBar").css("width", "0%");
        refresh();
    };

})(jQuery);
