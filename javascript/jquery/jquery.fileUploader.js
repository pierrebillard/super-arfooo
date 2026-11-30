/**
 * Super Arfooo - photos d'une fiche : envoi par un bouton (jquery.ajaxUpload.js), vignettes des photos
 * envoyées avec suppression et modification, compteur « 2 sur 10 »
 *
 * Réécrit en novembre 2026. $(panneau).fileUploader(options), options :
 *   saveUrl, deleteUrl : adresses d'envoi et de suppression ;
 *   $uploadButton : bouton d'envoi ; filesMaxCount : nombre de photos permis (10 par défaut) ;
 *   data : envoyé avec chaque photo (itemId de la fiche, ou tempId d'une fiche en cours de création) ;
 *   files : photos déjà enregistrées ({uniqueId, thumbSrc}) ; afterSave(réponse) ;
 *   displayAvailableFileCount : false pour ne pas afficher le compteur.
 * L'objet de pilotage est rangé dans $(panneau).data('fileUploader') (méthodes addFile, clean, updateCounter).
 */
(function ($) {

    $.fn.fileUploader = function (options) {
        var settings = $.extend({ filesMaxCount: 10, $uploadButton: null, displayAvailableFileCount: true }, options);
        var tempId = settings.data && settings.data.tempId;

        return this.each(function () {
            var $panel = $(this);
            var $stats = $('<div class="fileUploader_uploadedFilesStats"></div>');
            var $message = $('<div class="fileUploader_responseMessage"></div>');
            var $list = $('<ul class="fileUploader_uploadedFiles"></ul>');
            $panel.append($stats, $message, $list);

            var that = {
                options: settings,

                /** Compteur, et bouton d'envoi masqué quand le nombre permis est atteint */
                updateCounter: function () {
                    var count = $list.children('li').length;
                    if (settings.displayAvailableFileCount) {
                        $stats.text(count + " " + _t("of") + " " + settings.filesMaxCount + " " + _t("available photos uploaded"));
                    }
                    if (settings.$uploadButton) {
                        settings.$uploadButton.css("visibility", count == settings.filesMaxCount ? "hidden" : "visible");
                    }
                },

                /** Ajoute la vignette d'une photo, avec ses boutons de suppression et de modification */
                addFile: function (file) {
                    var $thumb = $('<img class="uploaded" width="120" height="90" />').attr("src", file.thumbSrc);
                    var $delete = $('<div class="fileUploader_delete"></div>')
                        .attr({ id: file.uniqueId, title: _t('Delete') }).data("uniqueId", file.uniqueId);
                    var $edit = $('<div class="edit"></div>').attr({ id: file.uniqueId, title: _t('Edit') }).text(_t('Edit'))
                        .on('click', function () {
                            $.popup.open(AppRouter.getRewrittedUrl('/photo/edit/' + file.uniqueId + (tempId ? '/' + tempId : '')));
                        });
                    $list.append($('<li></li>').append($delete, $('<div class="fileUploader_fileInfo"></div>').append($thumb), $edit)
                        .hide().fadeIn(1000));
                    that.updateCounter();
                },

                clean: function () {
                    $message.html('');
                    $list.empty();
                    that.updateCounter();
                }
            };

            function showMessage(text, isError, delay) {
                $message.fadeOut(delay, function () {
                    $message.empty().append($("<span></span>").text(text).css("color", isError ? "#f00" : "")).fadeIn(1000);
                });
            }

            if (settings.$uploadButton) {
                new $.AjaxUpload(settings.$uploadButton, {
                    action: settings.saveUrl,
                    name: 'file',
                    data: settings.data,
                    responseType: 'json',
                    onSubmit: function () {
                        $message.text(_t("Uploading...")).addClass("waiting").show();
                    },
                    onComplete: function (fileName, response) {
                        $message.hide().removeClass('waiting');
                        // (sans réponse lisible, l'ancien code s'arrêtait sur une erreur au lieu de l'annoncer)
                        if (!response || typeof response !== 'object') {
                            showMessage("Can't connect to server", true, 1000);
                        } else if (response.status == "error") {
                            showMessage(response.message, true, 1000);
                        } else {
                            that.addFile(response.file);
                            showMessage(_t("New file has been uploaded sucessfully"), false, 100);
                            if (settings.afterSave) {
                                settings.afterSave(response);
                            }
                        }
                    }
                });
            }

            $panel.on('click', '.fileUploader_delete', function () {
                var $delete = $(this);
                var data = { uniqueId: $delete.data("uniqueId") };
                if (tempId) {
                    data.tempId = tempId;
                }
                $.post(settings.deleteUrl, data, function () {
                    $delete.parents('li').fadeOut(300, function () {
                        $(this).remove();
                        that.updateCounter();
                    });
                });
            });

            that.updateCounter();
            $.each(settings.files || [], function (index, file) {
                that.addFile(file);
            });
            $panel.data('fileUploader', that);
        });
    };

})(jQuery);
