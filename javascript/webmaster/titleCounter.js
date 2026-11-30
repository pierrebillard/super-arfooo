/**
 * Arfooo V3 — Title SEO pixel counter + quality bar
 * Uses canvas.measureText() with Arial 20px to approximate Google's rendering.
 * Thresholds: <200px red | 200-380 orange | 380-580 green (optimal) | 580-600 orange | >600 red (truncated)
 * Called via window.titleCounterInit(jQuery) from bottom of submitWebsite.tpl.
 */
window.titleCounterInit = function($) {
    var $title = $('#itemTitle');
    var $cc    = $('#titleCharsCounter');
    var $px    = $('#titlePxCounter');
    var $bar   = $('#titleQualityBar');
    var $fill  = $('#titleQualityFill');
    var $label = $('#titleQualityLabel');
    if (!$title.length) return;

    // Labels from server-side data attributes
    var yr = new Date().getFullYear();
    var labels = [
        $bar.attr('data-l0') || 'Titre trop court',
        $bar.attr('data-l1') || 'Titre court',
        $bar.attr('data-l2') || ('Optimal SEO ' + yr + ' \u2713'),
        $bar.attr('data-l3') || 'Limite Google',
        $bar.attr('data-l4') || 'Tronqu\u00e9 par Google'
    ];

    // Canvas for pixel measurement — Arial 20px ≈ Google SERP title rendering
    var _cvs = null;
    function measurePx(text) {
        if (!_cvs) _cvs = document.createElement('canvas');
        var ctx = _cvs.getContext('2d');
        ctx.font = '20px Arial, sans-serif';
        return Math.round(ctx.measureText(text).width);
    }

    // Color stops — px-based
    var fwd = [
        { p: 0,   r: 220, g: 38,  b: 38 },   // red
        { p: 200, r: 249, g: 115, b: 22 },   // orange
        { p: 380, r: 34,  g: 197, b: 94 }    // green
    ];
    var trunc = [
        { p: 580, r: 34,  g: 197, b: 94 },   // green → starts warning
        { p: 700, r: 220, g: 38,  b: 38 }    // red
    ];

    function lerp(a, b, t) { return Math.round(a + t * (b - a)); }
    function toRgb(c)       { return 'rgb(' + c.r + ',' + c.g + ',' + c.b + ')'; }
    function lerpStops(stops, val) {
        for (var i = 0; i < stops.length - 1; i++) {
            if (val >= stops[i].p && val < stops[i + 1].p) {
                var t = (val - stops[i].p) / (stops[i + 1].p - stops[i].p);
                return toRgb({
                    r: lerp(stops[i].r, stops[i + 1].r, t),
                    g: lerp(stops[i].g, stops[i + 1].g, t),
                    b: lerp(stops[i].b, stops[i + 1].b, t)
                });
            }
        }
        return toRgb(stops[stops.length - 1]);
    }

    function getColor(px) {
        if (px >= 700) return toRgb(trunc[1]);
        if (px >= 580) return lerpStops(trunc, px);
        if (px >= 380) return toRgb(fwd[fwd.length - 1]);
        if (px <= 0)   return toRgb(fwd[0]);
        return lerpStops(fwd, px);
    }

    function getBarPct(px) {
        if (px <= 0)   return 0;
        if (px >= 600) return 100;
        return Math.round(px / 600 * 100);
    }

    function getLabel(px) {
        if (px === 0)  return '';
        if (px < 200)  return labels[0];
        if (px < 380)  return labels[1];
        if (px < 580)  return labels[2];
        if (px < 600)  return labels[3];
        return labels[4];
    }

    function update() {
        var text  = $title.val();
        var chars = text.length;
        var px    = chars > 0 ? measurePx(text) : 0;
        var color = getColor(px);

        $cc.text(chars);
        $px.text(px).css('color', color);
        $fill.css({ width: getBarPct(px) + '%', 'background-color': color });
        $label.text(getLabel(px)).css('color', color);
    }

    $title.on('input keyup paste', update);
    update();
};
