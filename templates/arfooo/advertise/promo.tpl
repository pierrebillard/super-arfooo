{* Bandeau de la promotion en cours sur les emplacements publicitaires, avec son compte à rebours.
   $promo vient de AdvertiseController::setPricing (pourcentage, secondes restantes, date de fin).
   Le décompte part du temps restant calculé par le serveur : l'horloge du visiteur ne le fausse pas.
   À zéro, la page se recharge et les prix normaux reviennent. Sans JavaScript, la date de fin reste écrite. *}
{if $promo}
<div class="booking-promo" data-remaining="{$promo.remaining}" data-in="{'advertise_promo_ends_in'|lang}" data-units="{'advertise_promo_units'|lang}">
  <strong>{'advertise_promo_label'|lang} -{$promo.percent} %</strong>
  <span class="booking-promo-end">{'advertise_promo_ends_on'|lang} {$promo.endText}</span>
</div>
{literal}
<script>
(function () {
  var box = document.querySelector('.booking-promo');
  if (!box || box.getAttribute('data-ready')) { return; }
  box.setAttribute('data-ready', '1');
  var end = Date.now() + parseInt(box.getAttribute('data-remaining'), 10) * 1000;
  var units = box.getAttribute('data-units').split(',');
  var label = box.querySelector('.booking-promo-end');
  function two(n) { return (n < 10 ? '0' : '') + n; }
  function tick() {
    var left = Math.round((end - Date.now()) / 1000);
    if (left <= 0) { window.location.reload(); return; }
    var d = Math.floor(left / 86400), h = Math.floor(left % 86400 / 3600);
    var m = Math.floor(left % 3600 / 60), s = left % 60;
    label.textContent = box.getAttribute('data-in') + ' ' + (d ? d + ' ' + units[0] + ' ' : '')
      + two(h) + ' ' + units[1] + ' ' + two(m) + ' ' + units[2] + ' ' + two(s) + ' ' + units[3];
    window.setTimeout(tick, 1000);
  }
  tick();
}());
</script>
{/literal}
{/if}
