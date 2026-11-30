/**
 * Arfooo V3 — Backlink real-time checker
 * Checks whether the declared returnBond page actually contains a link to the directory.
 * Called via window.backlinkCheckerInit(jQuery, checkUrl) from submitWebsite.tpl.
 * Compatible jQuery 1.4.3 (.bind, .attr, no .prop/.on).
 */
window.backlinkCheckerInit = function($, checkUrl) {
    var $input  = $('input[name="returnBond"]');
    var $btn    = $('#backlinkCheckBtn');
    var $result = $('#backlinkCheckResult');
    if (!$btn.length || !$input.length) return;

    // Labels from data attributes (set via template language keys)
    var lbl = {
        check:   $btn.attr('data-lbl-check')   || 'Vérifier le lien',
        loading: $btn.attr('data-lbl-loading')  || 'Vérification…',
        found:   $btn.attr('data-lbl-found')    || 'Lien détecté ✓',
        missing: $btn.attr('data-lbl-missing')  || 'Lien non détecté ✗',
        invalid: $btn.attr('data-lbl-invalid')  || 'Entrez une URL valide (http://…)',
        error:   $btn.attr('data-lbl-error')    || 'Erreur de connexion'
    };

    function setResult(msg, type) {
        // type: 'ok' | 'fail' | 'info'
        $result
            .text(msg)
            .removeClass('blcheck-ok blcheck-fail blcheck-info')
            .addClass('blcheck-' + type);
    }

    $btn.on('click', function() {
        var url = $input.val().trim();

        if (!url || !url.match(/^https?:\/\/.+/)) {
            setResult(lbl.invalid, 'fail');
            return;
        }

        $btn.attr('disabled', 'disabled').text(lbl.loading);
        $result.text('').removeClass('blcheck-ok blcheck-fail blcheck-info');

        $.ajax({
            type: 'POST',
            url:  checkUrl,
            data: { url: url },
            dataType: 'json',
            success: function(resp) {
                $btn.removeAttr('disabled').text(lbl.check);
                if (resp && resp.found) {
                    setResult(lbl.found, 'ok');
                } else {
                    setResult(lbl.missing, 'fail');
                }
            },
            error: function() {
                $btn.removeAttr('disabled').text(lbl.check);
                setResult(lbl.error, 'fail');
            }
        });
    });

    // Auto-check on blur if URL is non-empty and looks valid
    $input.on('blur', function() {
        var url = $(this).val().trim();
        if (url && url.match(/^https?:\/\/.+/)) {
            $btn.trigger('click');
        }
    });
};
