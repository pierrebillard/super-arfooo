/**
 * Super Arfooo - formulaire d'une fiche (#itemForm) : inscription par un webmaster, modification par le
 * webmaster, l'administrateur ou un modérateur
 *
 * Réécrit en novembre 2026. $("#itemForm").itemEditor(options), options :
 *   mode : « newUser », « user » (webmaster), « admin » ou « moderator » ;
 *   item : la fiche à modifier (ses valeurs remplissent le formulaire) ; tempId : fiche en cours de création ;
 *   categoryId : catégorie de départ ;
 *   metaDataUrl : adresse qui lit le titre et la description d'un site.
 * Assemble : contrôle des champs et envoi en arrière-plan, champs supplémentaires de la catégorie
 * choisie dans la page, photos (jquery.fileUploader.js), mots-clés
 * (jquery.keywordSelector.js), compteur de caractères, drapeau de la langue, éditeur de texte.
 */
(function ($) {

    // Règle « minWords » : nombre minimal de mots, balises non comptées
    $.validator.addMethod('minWords', function (value, element, min) {
        var text = value.replace(/<[^>]+>/g, ' ').trim().replace(/\s+/g, ' ');
        var words = text.length ? text.split(' ').length : 0;
        return this.optional(element) || words >= min;
    }, '');

    $.fn.itemEditor = function (options) {
        var params = $.extend({ mode: "user" }, options);
        var $form = $("#itemForm");
        var form = $form[0];
        var item = params.item;
        var editor = typeof tinyMCE != 'undefined' ? tinyMCE : null;
        var byWebmaster = params.mode == 'user' || params.mode == 'newUser';

        /** Texte de l'éditeur recopié dans la zone de texte du formulaire */
        function saveEditor() {
            if (editor) {
                editor.triggerSave(true, true);
            }
        }

        /** Champs supplémentaires d'un type « fichier » déjà remplis : lien de téléchargement et de suppression */
        function showStoredFiles() {
            $('.extraField_file_manage_area input.extraField_file_fileSrc').each(function () {
                var fileSrc = $(this).val();
                if (!fileSrc) {
                    return;
                }
                var $area = $(this).parent();
                var fieldId = $area.find('.extraField_file_fieldId').val();
                $area.find('input[type=file]').hide();
                $area.find('.extraField_file_download_link').attr('href', setting.siteRootUrl + '/uploads/files/' + fileSrc).show();
                $area.find('.extraField_file_delete_link').on('click', function () {
                    $.post(AppRouter.getRewrittedUrl('/extraField/deleteExtraFieldValue/' + item.siteId + '/' + fieldId), function () {
                        $area.find('input[type=file]').show();
                        $area.find('.extraField_file_delete_link, .extraField_file_download_link').hide();
                    });
                    return false;
                }).show();
            });
        }

        /** Catégorie choisie : peut-on y inscrire un site, et quels sont ses champs supplémentaires ? */
        function loadCategory(categoryId) {
            $.post(AppRouter.getRewrittedUrl("/category/isPossibleSubmission"), { categoryId: categoryId }, function (response) {
                var open = response.status == "ok";
                $("#newItemStepsDiv").toggle(open);
                $("#selectOtherCategoryDiv").toggle(!open);
            }, "json");

            var area = { admin: "/admin", moderator: "/moderation" }[params.mode] || "";
            $.post(AppRouter.getRewrittedUrl(area + "/extraField/getByCategoryId"), { categoryId: categoryId }, function (html) {
                $("#itemFormExtraFields").html(html);
                if (item) {
                    item.categoryId = categoryId;
                    $form.autoFill(item);
                    showStoredFiles();
                }
            });
        }

        function onCategoryChange() {
            var categoryId = form.categoryId.value;
            loadCategory(categoryId);
            // Code du lien retour propre à la catégorie
            if (setting.backLinkCodeDataUrl && form.backLinkCode2) {
                if (categoryId) {
                    $.post(setting.backLinkCodeDataUrl, { categoryId: categoryId }, function (response) {
                        form.backLinkCode2.value = response.categoryBackLinkCode;
                    }, "json");
                } else {
                    form.backLinkCode2.value = "";
                }
            }
        }

        /** Drapeau de la langue choisie */
        function onCountryChange() {
            var code = form.countryCode.value;
            var $flag = $("#countryFlagImage");
            if (code) {
                $flag.attr("src", setting.siteRootUrl + "/templates/arfooo/images/flags/" + code + ".png").show();
            } else {
                $flag.hide();
            }
        }

        // ---- Contrôle des champs et envoi
        var minWords = parseInt(setting.minDescriptionWordCount, 10) || 0;
        var rules = {
            webmasterEmail: { required: true, email: true },
            categoryId: "required",
            siteTitle: "required"
        };
        if (byWebmaster) {
            rules.countryCode = "required";
            if (setting.siteDescriptionMinLength > 0 || minWords > 0) {
                rules.description = minWords > 0 ? { required: true, minWords: minWords } : { required: true };
            }
        }
        if (setting.backLinkMandatory) {
            rules.returnBond = "required";
        }
        if (setting.urlMandatory) {
            rules.url = { required: true, url: true };
        }

        function goTo(url) {
            if (url) {
                location.href = url;
            }
        }

        var validator = $form.validate({
            rules: rules,
            messages: {
                description: {
                    minWords: _t("Description must have at least") + " " + minWords + " " + _t("words to meet SEO/E-E-A-T quality standards.")
                },
                webmasterEmail: {
                    required: _t("Please enter your email"),
                    email: _t("Your email must be in format - name@domain.com"),
                    remote: _t("Email was used earlier")
                }
            },
            // Le premier champ en erreur est amené à l'écran
            invalidHandler: function (event, v) {
                if (v.errorList.length) {
                    $('html, body').animate({ scrollTop: $(v.errorList[0].element).offset().top - 80 }, 250);
                }
            },
            submitHandler: function () {
                saveEditor();
                $form.ajaxSubmit({
                    dataType: 'json',
                    success: function (response) {
                        if (response.status == "error") {
                            $.alertDialog(response.message);
                            if ($.fn.antiSpamReset) {
                                $form.antiSpamReset();
                            }
                        } else if (response.status == "ok") {
                            if (response.message) {
                                $.alertDialog(response.message, function () { goTo(response.redirectUrl); });
                            } else {
                                goTo(response.redirectUrl);
                            }
                        }
                    },
                    error: function () {
                        $.alertDialog(_t("Server error. Please try again."));
                    }
                });
                return false;
            }
        });

        // Champ en erreur à mettre sous le curseur : si c'est la zone de texte de l'éditeur, c'est l'éditeur
        validator.focusInvalid = function () {
            if (!this.settings.focusInvalid) {
                return;
            }
            try {
                var $target = $(this.findLastActive() || this.errorList.length && this.errorList[0].element || []);
                var rich = editor && $target.is("textarea") && editor.get($target.attr("id"));
                if (rich) {
                    $target.show().trigger("focus").hide();
                    rich.focus();
                } else {
                    $target.filter(":visible").trigger("focus");
                }
            } catch (e) {
                // un champ masqué ne peut pas toujours recevoir le curseur
            }
        };

        // ---- Fiche existante : ses valeurs dans le formulaire
        var photos = {
            saveUrl: AppRouter.getRewrittedUrl('/photo/save'),
            deleteUrl: AppRouter.getRewrittedUrl('/photo/delete'),
            filesMaxCount: setting.itemGalleryImagesMaxCount,
            $uploadButton: $('#uploadGalleryImageButton')
        };
        var categoryLoaded = false;
        if (item) {
            photos.data = { itemId: item.siteId };
            if (item.photos) {
                $.each(item.photos, function () {
                    this.uniqueId = this.photoId;
                });
                photos.files = item.photos;
            }
            $form.autoFill(item);
            if (form.countryCode) {
                onCountryChange();
            }
            if (form.backLinkCode2) {
                onCategoryChange();
                categoryLoaded = true;
            }
        } else if (params.tempId) {
            photos.data = { tempId: params.tempId };
        }
        if (params.categoryId) {
            loadCategory(params.categoryId);
        }
        if (item && item.categoryId && !categoryLoaded) {
            loadCategory(item.categoryId);
        }

        // ---- Photos, mots-clés, compteur de caractères
        $("#fileUploadPanel").fileUploader(photos);
        $form.keywordSelector({ keywordIds: item ? item.keywordIds : [] });
        if ($("#descriptionCharsLeftCounter").length) {
            $("#itemForm textarea[name=description]").charCounter(0, {
                container: "#descriptionCharsLeftCounter",
                format: "%1",
                ignoreHtmlTags: true
            });
        }

        // ---- Boutons et listes du formulaire
        // Bouton « Metas » : titre et description lus sur le site
        // L'adresse vient du champ de la fiche, ou à défaut de celle saisie dans « Trouver ma catégorie ». Le bouton
        // dit ce qu'il fait : avant, un site illisible laissait le formulaire vide sans un mot.
        $(form.metaTagButton).on("click", function () {
            var $b = $(this), $s = $("#metaTagStatus");
            var url = $.trim(form.url.value) || $.trim($("#categoryFinderUrl").val() || "");
            if (!url) { $(form.url).trigger("focus"); return; }
            if (!/^https?:\/\//i.test(url)) url = "https://" + url;
            form.url.value = url;
            $b.prop("disabled", true);
            $s.text($b.data("loading") || "");
            $.post(params.metaDataUrl || setting.metaDataUrl, { url: url }, null, "json")
                .done(function (meta) {
                    var found = meta && (meta.title || meta.description);
                    if (meta && meta.title) $(form.siteTitle).val(meta.title).trigger("keyup");
                    if (meta && meta.description) $(form.description).val(meta.description).trigger("keyup");
                    $s.text(found ? ($b.data("done") || "") : ($b.data("none") || ""));
                })
                .fail(function () { $s.text($b.data("none") || ""); })
                .always(function () { $b.prop("disabled", false); });
        });
        $(form.countryCode).on("change", onCountryChange);
        $(form.categoryId).on("change", onCategoryChange);

        // Description en texte simple ou avec l'éditeur
        $('input[name=descriptionDisplayMethod]', form).on("change", function () {
            if (editor) {
                editor.execCommand($(this).val() == 'text' ? 'mceRemoveControl' : 'mceAddControl', false, 'itemDescription');
            }
        });
        if (editor && item && item.descriptionDisplayMethod != 'text') {
            editor.execCommand('mceAddControl', false, 'itemDescription');
        }

        // Les compteurs suivent aussi ce qui est tapé dans l'éditeur
        window.setInterval(function () {
            saveEditor();
            $("#itemForm textarea[name=description]").trigger('paste');
        }, 200);

        return this;
    };

})(jQuery);
