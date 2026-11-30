/**
 * Super Arfooo : brouillon du formulaire d'inscription d'un site (templates/arfooo/webmaster/submitWebsite.tpl).
 * Ce que le webmaster a saisi est gardé dans son navigateur au fil de la frappe : s'il recharge la page, la
 * ferme par erreur ou revient le lendemain, il retrouve sa catégorie et ses champs. Rien ne part vers l'annuaire
 * avant l'envoi. Le brouillon s'efface quand la fiche est envoyée, quand le webmaster le demande, ou au bout de
 * sept jours. Les fichiers (logo, photos) ne peuvent pas être gardés par un navigateur : ils sont à remettre.
 * Nouvelle inscription seulement : une fiche à modifier se remplit depuis l'annuaire.
 */
window.submitDraftInit = function ($) {
    var $form = $('#itemForm.submit-form');
    if (!$form.length || (window.setting && setting.edit)) return;
    var form = $form[0];
    var key = 'superArfoooDraft:' + location.pathname;
    var MAX_AGE = 7 * 24 * 3600 * 1000;
    var store;
    try {
        store = window.localStorage;
        store.getItem(key);
    } catch (e) {
        return; // navigation privée ou stockage refusé : pas de brouillon, le formulaire marche comme avant
    }
    var ready = false;   // rien n'est enregistré tant que l'ancien brouillon n'a pas été remis
    var stopped = false; // fiche envoyée ou brouillon effacé : on n'enregistre plus

    /** Champ dont la valeur fait partie du brouillon ? */
    function kept(field) {
        var type = (field.type || '').toLowerCase();
        var name = field.name || '';
        if (!name || name === 'categoryId' || /^categoryId\d+$/.test(name)) return false;
        if (type === 'file' || type === 'password' || type === 'submit' || type === 'button') return false;
        if (type === 'hidden' && name !== 'openingHours') return false; // numéros techniques, jetons, protection anti-robot
        if ($(field).hasClass('textarea_return') || $(field).closest('.antiSpam').length) return false;
        return true;
    }

    function collect() {
        var data = { t: Date.now(), fields: {}, checked: {}, path: [], finderUrl: $.trim($('#categoryFinderUrl').val() || '') };
        $.each(form.elements, function () {
            if (!kept(this)) return;
            var type = (this.type || '').toLowerCase();
            if (type === 'checkbox' || type === 'radio') {
                data.checked[this.name] = data.checked[this.name] || [];
                if (this.checked) data.checked[this.name].push(this.value);
            } else if (/\[\]$/.test(this.name)) {
                (data.fields[this.name] = data.fields[this.name] || []).push(this.value);
            } else {
                data.fields[this.name] = this.value;
            }
        });
        $('#categorySelectsWrapper select').each(function () {
            var value = $(this).val();
            if (value) data.path.push(String(value));
        });
        return data;
    }

    /** Brouillon sans rien dedans : inutile de le garder */
    function isEmpty(data) {
        if (data.path.length || data.finderUrl) return false;
        var some = false;
        $.each(data.fields, function (name, value) {
            if ($.isArray(value) ? $.grep(value, function (v) { return v !== ''; }).length : $.trim(value) !== '') some = true;
        });
        $.each(data.checked, function (name, values) { if (values.length) some = true; });
        return !some;
    }

    function save() {
        if (!ready || stopped) return;
        try {
            var data = collect();
            if (isEmpty(data)) {
                store.removeItem(key);
            } else {
                store.setItem(key, JSON.stringify(data));
            }
        } catch (e) {
            // stockage plein : le brouillon n'est pas gardé, la saisie continue
        }
    }

    var timer = null;
    function saveSoon() {
        window.clearTimeout(timer);
        timer = window.setTimeout(save, 400);
    }

    /** Remet les valeurs dans les champs présents ; chaque champ n'est remis qu'une fois */
    function apply(data) {
        $.each(form.elements, function () {
            if (!kept(this) || this.draftDone) return;
            var type = (this.type || '').toLowerCase();
            var name = this.name;
            if (type === 'checkbox' || type === 'radio') {
                if (data.checked[name] === undefined) return;
                this.checked = $.inArray(this.value, data.checked[name]) !== -1;
                this.draftDone = true;
                $(this).trigger('change');
            } else if (/\[\]$/.test(name) || name === 'openingHours') {
                return; // listes à répétition et horaires : remis à part
            } else if (data.fields[name] !== undefined) {
                this.draftDone = true;
                if (this.value !== data.fields[name]) {
                    this.value = data.fields[name];
                    $(this).trigger('change').trigger('keyup');
                }
            }
        });
        // Description : si l'éditeur de texte est en place, c'est lui qui porte le texte
        var rich = window.tinyMCE && tinyMCE.get && tinyMCE.get('itemDescription');
        if (rich && data.fields.description && !form.draftRichDone) {
            rich.setContent(data.fields.description);
            form.draftRichDone = true;
        }
    }

    function applyHours(json) {
        var hours;
        try { hours = JSON.parse(json || ''); } catch (e) { return; }
        if (!hours) return;
        $('#oh-widget-container tr[data-day]').each(function () {
            var day = hours[$(this).data('day')];
            if (!day) return;
            $(this).find('.oh-from').val(day.from || '09:00');
            $(this).find('.oh-to').val(day.to || '18:00');
            $(this).find('.oh-toggle').prop('checked', day.open == 1).trigger('change');
        });
    }

    function applyKeywords(ids) {
        $.each(ids || [], function (i, id) {
            if (id === '') return;
            var $last = $form.find("[name='keywords[]']").last();
            if ($last.length && $last.find('option[value="' + id + '"]').length) $last.val(id).trigger('change');
        });
    }

    function notice(data) {
        var text = $form.attr('data-draft-restored') || '';
        if (!text) return;
        var when = new Date(data.t).toLocaleString(document.documentElement.lang || undefined, { day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit' });
        var $box = $('<div class="sf-draft" role="status"></div>');
        $box.append($('<span></span>').text(text.replace('%s', when)));
        $box.append($('<button type="button" class="button-link"></button>').text($form.attr('data-draft-clear') || '').on('click', function () {
            stopped = true;
            try { store.removeItem(key); } catch (e) {}
            location.reload();
        }));
        var $lead = $form.find('.sf-lead').first();
        if ($lead.length) { $lead.after($box); } else { $form.prepend($box); }
    }

    function restore() {
        var data = null;
        try { data = JSON.parse(store.getItem(key) || 'null'); } catch (e) { data = null; }
        if (!data || !data.t || Date.now() - data.t > MAX_AGE || !data.fields) {
            try { store.removeItem(key); } catch (e) {}
            ready = true;
            return;
        }
        data.checked = data.checked || {};
        data.path = data.path || [];
        if (data.finderUrl) $('#categoryFinderUrl').val(data.finderUrl);
        apply(data);
        applyHours(data.fields.openingHours);
        applyKeywords(data.fields['keywords[]']);
        if (data.path.length && window.categorySelectPath) {
            window.categorySelectPath(data.path, { noScroll: true });
        }
        notice(data);
        // Les champs propres à la catégorie et l'éditeur de texte arrivent après coup : on repasse quelques fois
        var passes = 0;
        var later = window.setInterval(function () {
            apply(data);
            if (++passes >= 10) {
                window.clearInterval(later);
                ready = true;
            }
        }, 400);
    }

    $form.on('input change keyup', 'input, textarea, select', saveSoon);
    $(window).on('pagehide beforeunload', save);
    document.addEventListener('visibilitychange', function () { if (document.hidden) save(); });

    // Fiche acceptée par l'annuaire : le brouillon a fait son temps
    $(document).on('ajaxSuccess', function (event, xhr, options, response) {
        if (!options || String(options.url).indexOf('saveNewWebsite') === -1) return;
        if (!response || typeof response !== 'object') {
            try { response = JSON.parse(xhr.responseText); } catch (e) { response = null; }
        }
        if (response && response.status === 'ok') {
            stopped = true;
            try { store.removeItem(key); } catch (e) {}
        }
    });

    // Après les scripts de la page (listes de catégories, éditeur de la fiche)
    $(function () { window.setTimeout(restore, 60); });
};
