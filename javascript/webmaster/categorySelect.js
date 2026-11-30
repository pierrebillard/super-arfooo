window.categorySelectInit = function ($, apiUrl) {
    var $wrapper = $('#categorySelectsWrapper');
    var $hidden  = $('#categoryIdHidden');
    if (!$wrapper.length || !$hidden.length) return;

    var submissionCheckUrl = AppRouter.getRewrittedUrl('/category/isPossibleSubmission');
    var extraFieldUrl      = AppRouter.getRewrittedUrl('/extraField/getByCategoryId');
    var backLinkUrl = (setting && setting.backLinkCodeDataUrl) ? setting.backLinkCodeDataUrl : null;

    var noScroll = false;

    function onCategorySelected(categoryId) {
        $hidden.val(categoryId);
        var scroll = !noScroll;

        // Show/hide the form steps depending on whether submissions are allowed
        $.post(submissionCheckUrl, { categoryId: categoryId })
            .done(function (r) {
                var data = (typeof r === 'string') ? $.parseJSON(r) : r;
                if (data && data.status === 'ok') {
                    $('#newItemStepsDiv').show();
                    $('#selectOtherCategoryDiv').hide();
                    if (scroll) $('html, body').animate({ scrollTop: $('#newItemStepsDiv').offset().top - 20 }, 350);
                } else {
                    $('#newItemStepsDiv').hide();
                    $('#selectOtherCategoryDiv').show();
                }
            })
            .fail(function (jqXHR) {
                // Fallback: show the form anyway so the user is not blocked.
                // The server will validate possibleTender on actual submission.
                $('#newItemStepsDiv').show();
                $('#selectOtherCategoryDiv').hide();
                $('html, body').animate({ scrollTop: $('#newItemStepsDiv').offset().top - 20 }, 350);
                console.warn('[categorySelect] isPossibleSubmission failed (' + jqXHR.status + '). Showing form anyway.');
            });

        // Load per-category extra fields
        $.post(extraFieldUrl, { categoryId: categoryId })
            .done(function (html) {
                if (typeof html === 'string') {
                    $('#itemFormExtraFields').html(html);
                }
            });

        // Update backlink code if the field exists
        if (backLinkUrl && $('#itemForm')[0] && $('#itemForm')[0].backLinkCode2) {
            $.post(backLinkUrl, { categoryId: categoryId })
                .done(function (r) {
                    var data = (typeof r === 'string') ? $.parseJSON(r) : r;
                    $('#itemForm')[0].backLinkCode2.value = (data && data.categoryBackLinkCode) ? data.categoryBackLinkCode : '';
                });
        }
    }

    function loadChildren(parentId, depth) {
        // Remove all sub-selects deeper than the current level
        $wrapper.find('select').each(function (i) {
            if (i >= depth) { $(this).remove(); }
        });

        onCategorySelected(parentId);

        return $.post(apiUrl, { id: parentId })
            .done(function (r) {
                var data = (typeof r === 'string') ? $.parseJSON(r) : r;
                if (!data || !data.childs || !data.childs.length) return;

                var $sel = $('<select></select>')
                    .attr('size', '15')
                    .css('min-width', '210px')
                    .attr('name', 'categoryId' + (depth + 1))
                    .attr('id',   'categoryId' + (depth + 1));

                $.each(data.childs, function (_i, cat) {
                    $sel.append(new Option(cat.name, cat.id));
                });

                $sel.on('change click', function () {
                    var val = $(this).val();
                    if (val && val !== $sel.data('lastVal')) {
                        $sel.data('lastVal', val);
                        loadChildren(val, depth + 1);
                    }
                });

                $wrapper.find('#categoryIdHidden').before($sel);
            })
            .fail(function (jqXHR) {
                console.warn('[categorySelect] getChildsOptionList failed (' + jqXHR.status + ').');
            });
    }

    // Use both 'change' and 'click' for reliable listbox selection.
    $('#categoryId1').on('change click', function () {
        var val = $(this).val();
        if (!val || val === $(this).data('lastVal')) return;
        $(this).data('lastVal', val);
        loadChildren(val, 1);
    });

    // Sélectionne une catégorie d'après son chemin (identifiants de la racine à la catégorie), liste après liste.
    // options.noScroll : ne pas faire défiler la page jusqu'au formulaire.
    window.categorySelectPath = function (path, options) {
        if (!path || !path.length) return;
        noScroll = !!(options && options.noScroll);
        var depth = 0;
        function next() {
            var $sel = $wrapper.find('select').eq(depth);
            var id = String(path[depth]);
            if (!$sel.length || !$sel.find('option[value="' + id + '"]').length) { noScroll = false; return; }
            $sel.val(id).data('lastVal', id);
            var el = $sel.find('option:selected')[0];
            if (el && el.scrollIntoView && $sel[0].scrollTo) {
                $sel[0].scrollTop = el.offsetTop - $sel[0].clientHeight / 2;
            }
            depth++;
            var req = loadChildren(id, depth);
            if (depth < path.length && req) {
                req.always(next);
            } else {
                noScroll = false;
            }
        }
        next();
    };
};
