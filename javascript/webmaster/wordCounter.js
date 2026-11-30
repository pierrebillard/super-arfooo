/**
 * Arfooo V3 — Compteur de la description + barre de qualité
 * La barre suit la longueur du texte visible (sans balises), alignée sur
 * les règles de l'annuaire :
 *   moins de 800 caractères  : refusé (minimum)
 *   800 à 1299               : accepté
 *   1300 à 1999              : 1 ou 2 liens profonds débloqués
 *   2000 à 6000              : 3 liens profonds débloqués
 *   plus de 6000             : refusé (maximum)
 * Les limites viennent de setting.siteDescriptionMinLength / siteDescriptionMaxLength.
 * Appelé via window.wordCounterInit(jQuery) en bas de submitWebsite.tpl.
 */
window.wordCounterInit = function($) {
    var $desc  = $('#itemDescription');
    var $wc    = $('#descriptionWordsCounter');
    var $bar   = $('#descriptionQualityBar');
    var $fill  = $('#descriptionQualityFill');
    var $label = $('#descriptionQualityLabel');
    if (!$desc.length || !$wc.length) return;

    var cfg = window.setting || {};
    var MIN  = parseInt(cfg.siteDescriptionMinLength, 10) || 800;
    var MAX  = parseInt(cfg.siteDescriptionMaxLength, 10) || 6000;
    var TIER1 = 1300;   // premier lien profond
    var FULL  = 2000;   // trois liens profonds

    // Libellés injectés côté serveur (attributs data-l0 à data-l4)
    var labels = [
        $bar.attr('data-l0') || 'Trop court',
        $bar.attr('data-l1') || 'Accepté',
        $bar.attr('data-l2') || 'Liens profonds débloqués',
        $bar.attr('data-l3') || 'Complet ✓',
        $bar.attr('data-l4') || 'Trop long'
    ];

    var RED    = 'rgb(220,38,38)';
    var ORANGE = 'rgb(249,115,22)';
    var YELLOW = 'rgb(234,179,8)';
    var LIME   = 'rgb(132,204,22)';
    var GREEN  = 'rgb(34,197,94)';

    function visibleText() {
        var div = document.createElement('div');
        div.innerHTML = $desc.val() || '';
        return (div.textContent || div.innerText || '').replace(/^\s+|\s+$/g, '');
    }

    function state(chars) {
        if (chars === 0)     return { label: '',        color: RED };
        if (chars < MIN)     return { label: labels[0], color: chars < MIN / 2 ? RED : ORANGE };
        if (chars < TIER1)   return { label: labels[1], color: YELLOW };
        if (chars < FULL)    return { label: labels[2], color: LIME };
        if (chars <= MAX)    return { label: labels[3], color: GREEN };
        return { label: labels[4], color: RED };
    }

    function update() {
        var text  = visibleText();
        var chars = text.length;
        var s     = text.replace(/\s+/g, ' ');
        var words = s.length ? s.split(' ').length : 0;
        var st    = state(chars);
        var pct   = Math.min(100, Math.round(chars / FULL * 100));

        $wc.text(words).css('color', st.color);
        $fill.css({ width: pct + '%', 'background-color': st.color });
        $label.text(st.label).css('color', st.color);
    }

    $desc.on('input keyup paste', update);
    update();
};
