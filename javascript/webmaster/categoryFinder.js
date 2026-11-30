/**
 * Super Arfooo : trouve la catégorie à partir de l'adresse du site (étape 1 du formulaire d'inscription).
 * Lit la page d'accueil (titre, description, texte), sélectionne la catégorie la plus probable dans les listes
 * et propose les autres possibilités ; remplit aussi l'adresse, le titre et la description s'ils sont vides.
 */
window.categoryFinderInit = function ($) {
    var $box = $('#categoryFinder');
    if (!$box.length || !window.setting || !setting.metaDataUrl) return;
    var $url = $('#categoryFinderUrl');
    var $button = $('#categoryFinderButton');
    var $result = $('#categoryFinderResult');
    var t = $box.data();

    function fillIfEmpty(name, value) {
        var field = $('#itemForm [name="' + name + '"]');
        if (value && field.length && $.trim(field.val()) === '') {
            field.val(value).trigger('change').trigger('keyup');
        }
    }

    function choice(cat, selected) {
        var $b = $('<button type="button" class="category-finder-choice"></button>').text(cat.label);
        if (selected) $b.addClass('is-selected').attr('aria-pressed', 'true');
        $b.on('click', function () {
            $result.find('.category-finder-choice').removeClass('is-selected').attr('aria-pressed', 'false');
            $b.addClass('is-selected').attr('aria-pressed', 'true');
            window.categorySelectPath(cat.path, { noScroll: true });
        });
        return $b;
    }

    // Affiche les propositions ; la première est sélectionnée dans les listes
    window.categoryFinderShow = function (categories, intro) {
        $result.empty().removeClass('is-empty');
        if (!categories || !categories.length) {
            $result.addClass('is-empty').text(t.none);
            return;
        }
        var $list = $('<div class="category-finder-choices"></div>');
        $.each(categories, function (i, cat) { $list.append(choice(cat, i === 0)); });
        $result.append($('<p class="category-finder-intro"></p>').text(intro || (categories.length > 1 ? t.found : t.foundOne)), $list);
        window.categorySelectPath(categories[0].path, { noScroll: true });
    };

    function normalize(u) {
        u = $.trim(u);
        if (u && !/^https?:\/\//i.test(u)) u = 'https://' + u;
        return u;
    }

    function find() {
        var url = normalize($url.val());
        if (!url) { $url.focus(); return; }
        $url.val(url);
        $button.prop('disabled', true);
        $result.removeClass('is-empty').text(t.loading);
        $.post(setting.metaDataUrl, { url: url }, null, 'json')
            .done(function (r) {
                fillIfEmpty('url', url);
                if (r) {
                    fillIfEmpty('siteTitle', r.title);
                    fillIfEmpty('description', r.description);
                }
                if (r && !r.title && !r.description && (!r.categories || !r.categories.length)) {
                    $result.addClass('is-empty').text(t.unreachable);
                    return;
                }
                window.categoryFinderShow(r ? r.categories : []);
            })
            .fail(function () { $result.addClass('is-empty').text(t.unreachable); })
            .always(function () { $button.prop('disabled', false); });
    }

    $button.on('click', find);
    $url.on('keydown', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            // Entrée qui valide un caractère en japonais ou en chinois (saisie IME) : rien à chercher encore
            if (e.isComposing || e.keyCode === 229) { return; }
            find();
        }
    });
};
