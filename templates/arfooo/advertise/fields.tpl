{* Contenu d'une publicité (encart texte ou bannière) et son aperçu : partagé par la commande (order.tpl) et la
   correction (edit.tpl). Le formulaire parent porte id="bookingForm".
   Variables : $draft (format, title, text, url), $titleMax, $textMax, et $currentImage quand une bannière est
   déjà enregistrée (correction) : elle est gardée si l'annonceur n'en envoie pas d'autre. *}
<fieldset class="pay-step">
  <legend>{'advertise_step_ad'|lang}</legend>
  <div class="booking-format">
    <label><input type="radio" name="format" value="text"{if $draft.format != 'image'} checked{/if}> {'advertise_format_text'|lang}</label>
    <label><input type="radio" name="format" value="image"{if $draft.format == 'image'} checked{/if}> {'advertise_format_image'|lang}</label>
  </div>
  <div class="booking-fields">
    <label class="booking-field"><span>{'advertise_field_title'|lang}</span>
      <input type="text" name="title" id="bookingTitle" maxlength="{$titleMax}" value="{$draft.title}" required></label>
    <label class="booking-field" data-format="text"><span>{'advertise_field_text'|lang}</span>
      <input type="text" name="text" id="bookingText" maxlength="{$textMax}" value="{$draft.text}"></label>
    <label class="booking-field" data-format="image"><span>{'advertise_field_image'|lang}</span>
      <input type="file" name="bookingImage" id="bookingImage" accept="image/png,image/jpeg,image/webp">
      <small>{'advertise_field_image_help'|lang}{if !empty($currentImage)} {'advertise_field_image_keep'|lang}{/if}</small></label>
    <label class="booking-field"><span>{'advertise_field_url'|lang}</span>
      <input type="url" name="url" id="bookingUrl" maxlength="255" value="{$draft.url}" placeholder="https://" required></label>
  </div>
  <p class="booking-preview-title">{'advertise_preview'|lang}</p>
  <div class="booking-preview" id="bookingPreview" data-current="{if !empty($currentImage)}{$currentImage}{/if}">
    <aside class="spot spot--text" id="bookingPreviewText">
      <span class="spot-tag">{'sponsored_tag'|lang}</span>
      <span class="spot-link"><strong class="spot-title" data-empty="{'advertise_field_title'|lang}"></strong><span class="spot-text"></span><span class="spot-host"></span></span>
    </aside>
    <aside class="spot spot--image" id="bookingPreviewImage" hidden>
      <span class="spot-tag">{'sponsored_tag'|lang}</span>
      <span class="spot-link"><img alt="" /></span>
    </aside>
  </div>
</fieldset>
{literal}
<script>
(function () {
  var form = document.getElementById('bookingForm');
  if (!form) { return; }
  var title = document.getElementById('bookingTitle'), text = document.getElementById('bookingText');
  var url = document.getElementById('bookingUrl'), image = document.getElementById('bookingImage');
  var boxText = document.getElementById('bookingPreviewText'), boxImage = document.getElementById('bookingPreviewImage');
  var current = document.getElementById('bookingPreview').getAttribute('data-current') || '';

  function format() {
    var checked = form.querySelector('input[name="format"]:checked');
    return checked ? checked.value : 'text';
  }
  function refresh() {
    var kind = format();
    form.querySelectorAll('[data-format]').forEach(function (field) {
      field.hidden = field.getAttribute('data-format') !== kind;
    });
    image.required = kind === 'image' && !current;
    var strong = boxText.querySelector('.spot-title');
    strong.textContent = title.value || strong.getAttribute('data-empty');
    boxText.querySelector('.spot-text').textContent = text.value;
    var host = '';
    try { host = new URL(url.value).hostname.replace(/^www\./, ''); } catch (e) {}
    boxText.querySelector('.spot-host').textContent = host;
    var picked = image.files && image.files[0];
    var source = kind !== 'image' ? '' : (picked ? URL.createObjectURL(picked) : current);
    boxText.hidden = source !== '';
    boxImage.hidden = source === '';
    if (source !== '' && boxImage.querySelector('img').getAttribute('data-shown') !== (picked ? picked.name + picked.size : current)) {
      boxImage.querySelector('img').src = source;
      boxImage.querySelector('img').setAttribute('data-shown', picked ? picked.name + picked.size : current);
    }
  }
  form.addEventListener('input', refresh);
  form.addEventListener('change', refresh);
  refresh();
}());
</script>
{/literal}
