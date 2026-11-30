/**
 * Super Arfooo : formulaire d'inscription d'un site (templates/arfooo/webmaster/submitWebsite.tpl).
 * Tient à jour ce que le webmaster voit sans avoir à chercher :
 *  - sur chaque rubrique facultative repliée, le nombre de champs déjà remplis ;
 *  - à côté du bouton d'envoi, ce qu'il reste à remplir parmi les champs obligatoires ;
 *  - la rubrique d'un champ en erreur s'ouvre, comme les listes de catégories quand l'adresse du site
 *    n'a pas suffi à en trouver une.
 * Aucun champ n'est créé ni modifié ici : le contrôle et l'envoi restent à jquery.itemEditor.js.
 */
window.submitSectionsInit = function ($) {
    var $form = $('#itemForm.submit-form');
    if (!$form.length) return;
    var $sections = $form.find('details.sf-more');
    var $missing = $('#sfMissing');
    var words = { one: $form.attr('data-filled-one') || '', many: $form.attr('data-filled-many') || '' };

    /** Champ rempli par le webmaster ? (les codes à copier et les champs techniques ne comptent pas) */
    function isFilled(field) {
        var type = (field.type || '').toLowerCase();
        if (type === 'hidden' || type === 'button' || type === 'submit' || field.readOnly || field.disabled) return false;
        if ($(field).hasClass('textarea_return')) return false;
        // Horaires : seuls les jours cochés comptent, pas les heures proposées d'avance
        if (type !== 'checkbox' && $(field).closest('#oh-widget-container').length) return false;
        if (type === 'checkbox' || type === 'radio') return field.checked;
        if (type === 'file') return !!(field.files && field.files.length);
        return $.trim(field.value || '') !== '';
    }

    function updateCounts() {
        $sections.each(function () {
            var count = 0;
            $(this).find('input, textarea, select').each(function () {
                if (isFilled(this)) count++;
            });
            // Photos déjà envoyées : une ligne par photo dans le panneau
            count += $(this).find('#fileUploadPanel .fileUploaderFile, #fileUploadPanel li').length;
            var $count = $(this).find('.sf-more-count');
            var text = count ? count + ' ' + (count > 1 ? words.many : words.one) : '';
            if ($count.text() !== text) $count.text(text).toggleClass('has-items', count > 0);
        });
    }

    /** Champs obligatoires encore vides : ceux dont la ligne porte l'astérisque, et la catégorie */
    function updateMissing() {
        if (!$missing.length) return;
        var labels = [];
        $form.find('#newItemStepsDiv .form').each(function () {
            var $row = $(this);
            if (!$row.find('label .text_color_mandatory').length || !$row.is(':visible')) return;
            var field = $row.find('input, textarea, select').filter(function () {
                return this.name && this.type !== 'hidden' && this.type !== 'button';
            })[0];
            if (field && !isFilled(field)) {
                labels.push($.trim($row.find('label.title').first().clone().children().remove().end().text()));
            }
        });
        var ready = labels.length === 0;
        var text = ready ? $missing.attr('data-ready') : $missing.attr('data-missing') + ' ' + labels.join(', ');
        if ($missing.text() !== text) $missing.text(text).toggleClass('is-ready', ready);
    }

    function update() {
        updateCounts();
        updateMissing();
    }

    $form.on('input change keyup', 'input, textarea, select', update);
    // Les champs se remplissent aussi sans frappe : lecture du site, registre des entreprises, fiche à modifier,
    // éditeur de texte. Un passage régulier, léger, suffit à suivre.
    window.setInterval(update, 1200);
    update();
    // Fiche à modifier : ses valeurs arrivent après le chargement, les compteurs du titre et du résumé les lisent alors
    window.setTimeout(function () { $('#itemTitle, #shortDescInput').trigger('keyup'); }, 800);

    // Champ refusé par le navigateur lui-même (une adresse mal écrite, une année hors bornes) dans une rubrique
    // repliée : le navigateur ne peut pas y poser son message, et l'envoi restait bloqué sans rien montrer.
    // La rubrique s'ouvre avant qu'il ne cherche le champ.
    $form[0].addEventListener('invalid', function (event) {
        var details = $(event.target).closest('details')[0];
        if (details && !details.open) details.open = true;
    }, true);

    // Champ refusé au moment de l'envoi : sa rubrique s'ouvre pour qu'on le voie
    $form.on('invalid-form.validate', function (event, validator) {
        $.each(validator.errorList || [], function () {
            var details = $(this.element).closest('details')[0];
            if (details) details.open = true;
        });
    });

    // L'adresse du site n'a rien donné : les listes de catégories s'ouvrent d'elles-mêmes
    var manual = document.getElementById('sfManualCategory');
    var result = document.getElementById('categoryFinderResult');
    if (manual && result && window.MutationObserver) {
        new MutationObserver(function () {
            if ($(result).hasClass('is-empty')) manual.open = true;
        }).observe(result, { attributes: true, attributeFilter: ['class'], childList: true });
    }
};
