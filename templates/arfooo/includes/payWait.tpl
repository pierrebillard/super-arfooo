{* Attente après l'envoi d'un formulaire de paiement (.pay-form) : le serveur prépare la page de Stripe ou de PayPal,
   ce qui prend quelques secondes. Le bouton passe en attente et un voile l'annonce ; un second clic est ignoré.
   Si le visiteur revient en arrière depuis la page de paiement, tout se remet en place. *}
<div class="pay-wait" id="payWait" role="status" aria-live="polite" hidden>
  <span class="pay-wait-ring" aria-hidden="true"></span>
  <span>{'payment_loading'|lang}</span>
</div>
{literal}
<script>
(function () {
  var wait = document.getElementById('payWait');
  document.querySelectorAll('form.pay-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (form.getAttribute('data-sent')) { event.preventDefault(); return; }
      form.setAttribute('data-sent', '1');
      var button = form.querySelector('.pay-submit');
      if (button) {
        button.setAttribute('data-label', button.textContent);
        button.textContent = button.getAttribute('data-loading') || button.textContent;
        button.classList.add('is-loading');
        button.setAttribute('aria-busy', 'true');
      }
      if (wait) { wait.hidden = false; }
    });
  });
  window.addEventListener('pageshow', function (event) {
    if (!event.persisted) { return; }
    if (wait) { wait.hidden = true; }
    document.querySelectorAll('form.pay-form[data-sent]').forEach(function (form) {
      form.removeAttribute('data-sent');
      var button = form.querySelector('.pay-submit');
      if (button) {
        button.textContent = button.getAttribute('data-label') || button.textContent;
        button.classList.remove('is-loading');
        button.removeAttribute('aria-busy');
      }
    });
  });
}());
</script>
{/literal}
