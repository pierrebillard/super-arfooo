/**
 * Super Arfooo - badge facultatif du formulaire d'inscription gratuite (1.4.3) : copie du code du badge, et
 * vérification de sa présence sur l'accueil du site (WebmasterController::checkHomeBadgeAction).
 */
window.homeBadgeInit = function ($) {
    var $box = $('#sfBadge');
    if (!$box.length || !window.setting || !setting.homeBadgeCheckUrl) return;
    var t = $box.data();
    var $result = $('#sfBadgeResult');

    // Copier le code : presse-papiers si le navigateur le permet, sinon le texte reste sélectionné
    $box.on('click', '.sf-badge-copy', function () {
        var $b = $(this);
        var area = document.getElementById($b.data('target'));
        if (!area) return;
        area.focus();
        area.select();
        var done = function () {
            var label = $b.text();
            $b.text(t.copied);
            window.setTimeout(function () { $b.text(label); }, 1800);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(area.value).then(done, function () {});
        } else {
            try { if (document.execCommand('copy')) done(); } catch (e) { /* le texte reste sélectionné */ }
        }
    });

    // Vérifier : l'adresse vient du champ de la fiche, ou de « Trouver ma catégorie »
    $('#sfBadgeCheck').on('click', function () {
        var $b = $(this);
        var url = $.trim($('#itemForm [name=url]').val() || '') || $.trim($('#categoryFinderUrl').val() || '');
        if (!url) { $result.text(t.noUrl); return; }
        if (!/^https?:\/\//i.test(url)) url = 'https://' + url;
        $b.prop('disabled', true);
        $result.removeClass('is-found is-missing').text(t.checking);
        $.post(setting.homeBadgeCheckUrl, { url: url }, null, 'json')
            .done(function (r) {
                var ok = r && r.found;
                // Accueil refusé au robot par l'hébergeur du site (1.8.4) : le modérateur vérifiera lui-même
                if (!ok && r && r.blocked && t.blocked) { $result.addClass('is-missing').text(t.blocked); return; }
                $result.addClass(ok ? 'is-found' : 'is-missing').text(ok ? t.found : t.missing);
            })
            .fail(function () { $result.addClass('is-missing').text(t.missing); })
            .always(function () { $b.prop('disabled', false); });
    });
};
