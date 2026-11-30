/**
 * Opening Hours Widget
 * Weekly schedule picker — Google My Business style.
 * Serializes to JSON stored in a hidden input name="openingHours".
 *
 * Usage (called from submitWebsite.tpl after page load):
 *   openingHoursInit(jQuery, days, labelClosed, labelCopyAll);
 *
 *   days        = [{key:'Mo',label:'Lundi'}, ...]
 *   labelClosed = 'Fermé'
 *   labelCopyAll = 'Copier sur tous les jours ouverts'
 */
window.openingHoursInit = function ($, days, labelClosed, labelCopyAll) {
    var $container = $('#oh-widget-container');
    if (!$container.length) return;

    // Build time options 00:00 → 23:30, every 30 min
    var times = [];
    for (var h = 0; h < 24; h++) {
        for (var m = 0; m < 60; m += 30) {
            times.push((h < 10 ? '0' : '') + h + ':' + (m === 0 ? '00' : '30'));
        }
    }

    function buildSelect(cls, val) {
        var $s = $('<select>').addClass(cls);
        $.each(times, function (_, t) {
            $s.append($('<option>').val(t).text(t).prop('selected', t === val));
        });
        return $s;
    }

    var $table = $('<table class="oh-table">');

    $.each(days, function (_, day) {
        var $chk     = $('<input type="checkbox">').addClass('oh-toggle');
        var $daySpan = $('<span>').addClass('oh-day-name').text(day.label);
        var $from    = buildSelect('oh-from', '09:00');
        var $sep     = $('<span class="oh-sep"> &mdash; </span>');
        var $to      = buildSelect('oh-to', '18:00');
        var $closed  = $('<span class="oh-closed-badge">').text(labelClosed);

        var $tr = $('<tr>').attr('data-day', day.key);
        $tr.append(
            $('<td class="oh-day-cell">').append($chk).append($daySpan),
            $('<td class="oh-times-cell">').append($from).append($sep).append($to).append($closed)
        );
        $table.append($tr);
    });

    var $copyBtn = $('<button type="button" class="oh-copy-btn">').text(labelCopyAll);
    var $hidden  = $('<input type="hidden" name="openingHours">');

    $container.append($table).append($copyBtn).append($hidden);

    /* ---- serialize all rows to JSON → hidden input ---- */
    function serialize() {
        var result = {};
        var anyOpen = false;
        $table.find('tr[data-day]').each(function () {
            var d = $(this).data('day');
            var open = $(this).find('.oh-toggle').prop('checked');
            if (open) anyOpen = true;
            result[d] = {
                open : open ? 1 : 0,
                from : $(this).find('.oh-from').val(),
                to   : $(this).find('.oh-to').val()
            };
        });
        // Aucun jour ouvert = pas d'horaires (activité en ligne) : on n'enregistre rien
        $hidden.val(anyOpen ? JSON.stringify(result) : '');
    }

    /* ---- update one row (open/closed visual state) ---- */
    function updateRow($tr) {
        var isOpen = $tr.find('.oh-toggle').prop('checked');
        $tr.find('.oh-from, .oh-to, .oh-sep').toggle(isOpen);
        $tr.find('.oh-closed-badge').toggle(!isOpen);
        $tr.toggleClass('oh-row-closed', !isOpen);
    }

    $table.on('change', '.oh-toggle', function () {
        updateRow($(this).closest('tr'));
        serialize();
    });
    $table.on('change', '.oh-from, .oh-to', serialize);

    /* ---- "copy first open day to all open days" button ---- */
    $copyBtn.on('click', function () {
        var $firstOpen = null;
        $table.find('tr[data-day]').each(function () {
            if (!$firstOpen && $(this).find('.oh-toggle').prop('checked')) {
                $firstOpen = $(this);
            }
        });
        if (!$firstOpen) return;
        var from = $firstOpen.find('.oh-from').val();
        var to   = $firstOpen.find('.oh-to').val();
        $table.find('tr[data-day]').each(function () {
            if ($(this).find('.oh-toggle').prop('checked')) {
                $(this).find('.oh-from').val(from);
                $(this).find('.oh-to').val(to);
            }
        });
        serialize();
    });

    /* ---- load existing data (edit mode) ---- */
    var existing = null;
    if (window.setting && setting.item && setting.item.openingHours) {
        try { existing = JSON.parse(setting.item.openingHours); } catch (e) {}
    }

    var weekdays = ['Mo', 'Tu', 'We', 'Th', 'Fr'];
    $table.find('tr[data-day]').each(function () {
        var day = $(this).data('day');
        if (existing && existing[day] !== undefined) {
            $(this).find('.oh-toggle').prop('checked', existing[day].open == 1);
            $(this).find('.oh-from').val(existing[day].from || '09:00');
            $(this).find('.oh-to').val(existing[day].to   || '18:00');
        } else {
            // Par défaut aucun jour coché : des horaires ne doivent être publiés que si
            // l'entreprise les a indiqués (sinon une activité en ligne afficherait 9h-18h).
            // Les heures restent préremplies à 09:00-18:00 pour aller vite en cochant.
            $(this).find('.oh-toggle').prop('checked', false);
        }
        updateRow($(this));
    });

    serialize();
};
