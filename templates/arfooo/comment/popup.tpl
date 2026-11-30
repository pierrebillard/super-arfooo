<script type="text/javascript">
{literal}
(function ($) {

    /* ---- Étoiles SVG ---- */
    $(document).off('.arfstar')
        .on('mouseenter.arfstar', '.arf-star', function () {
            var v = parseInt($(this).attr('data-v'), 10);
            $(this).closest('.arf-stars').find('.arf-star')
                .each(function (i) { $(this).toggleClass('hover', i < v); });
        })
        .on('mouseleave.arfstar', '.arf-stars', function () {
            $(this).find('.arf-star').removeClass('hover');
        })
        .on('click.arfstar', '.arf-star', function () {
            var v = parseInt($(this).attr('data-v'), 10);
            $(this).closest('.arf-stars').find('.arf-star')
                .each(function (i) { $(this).toggleClass('selected', i < v).attr('aria-checked', i + 1 === v ? 'true' : 'false'); });
            $(this).closest('form').find('[name="rating"]').val(v);
        })
        /* Au clavier : les flèches passent d'une étoile à l'autre et la choisissent, comme des boutons radio */
        .on('keydown.arfstar', '.arf-star', function (event) {
            var step = (event.key === 'ArrowRight' || event.key === 'ArrowUp') ? 1
                     : (event.key === 'ArrowLeft' || event.key === 'ArrowDown') ? -1 : 0;
            if (!step) {
                return;
            }
            event.preventDefault();
            var $stars = $(this).closest('.arf-stars').find('.arf-star');
            var next = Math.min($stars.length - 1, Math.max(0, $stars.index(this) + step));
            $stars.eq(next).trigger('focus').trigger('click');
        });

    /* ---- Validation + soumission AJAX ---- */
    $('#commentPopupForm').validate({
        rules: {
            pseudo:      'required',
            text:        'required',
            rating:      'required'
        },
        messages: {
            pseudo:      { required: _t('Please enter your name') }
        },
        errorPlacement: function () {},
        submitHandler: function (form) {
            $(form).ajaxSubmit({
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'error') {
                        $.alertDialog(response.message);
                    }
                    if (response.status === 'ok') {
                        $.alertDialog(response.message, function () {
                            $('.arfooo-popup-overlay').remove();
                        });
                    }
                }
            });
            return false;
        }
    });

    /* ---- Bouton Annuler ---- */
    $('input.close').on('click', function () {
        $('.arfooo-popup-overlay').remove();
    });

}(jQuery));
{/literal}
</script>

{if $reviewState == 'form'}
<p class="review-intro">{'review_intro'|lang}</p>

<form action="{'/comment/saveComment'|url}" method="post" id="commentPopupForm">
<input type="hidden" name="itemId" value="{$item.siteId}">

<div class="popup-form-row">
  <label for="commentPseudo">{'review_name'|lang}<span class="popup-mandatory">*</span></label>
  <input type="text" name="pseudo" id="commentPseudo" autocomplete="given-name" maxlength="40" />
  <small class="popup-help">{'review_name_help'|lang}</small>
</div>

<div class="popup-form-row">
  <span class="popup-label" id="arfStarsLabel">{'commentPopup_rating'|lang}<span class="popup-mandatory">*</span></span>
  <div class="arf-stars" id="arfStars" role="radiogroup" aria-labelledby="arfStarsLabel" aria-required="true">
    <button type="button" class="arf-star" data-v="1" role="radio" aria-checked="false" aria-label="1/5"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg></button>
    <button type="button" class="arf-star" data-v="2" role="radio" aria-checked="false" aria-label="2/5"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg></button>
    <button type="button" class="arf-star" data-v="3" role="radio" aria-checked="false" aria-label="3/5"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg></button>
    <button type="button" class="arf-star" data-v="4" role="radio" aria-checked="false" aria-label="4/5"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg></button>
    <button type="button" class="arf-star" data-v="5" role="radio" aria-checked="false" aria-label="5/5"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg></button>
  </div>
  <input type="hidden" name="rating" id="arfRatingVal" value="" />
</div>

<div class="popup-form-row">
  <label for="commentText">{'review_text'|lang}<span class="popup-mandatory">*</span></label>
  <textarea name="text" id="commentText" rows="5" minlength="40" maxlength="2000"></textarea>
  <small class="popup-help">{'review_text_help'|lang}</small>
</div>

<div class="popup-form-actions">
  <input type="button" class="popup-btn-cancel close button" value="{'commentPopup_button_cancel'|lang}" />
  <input type="submit" class="popup-btn-primary button" value="{'commentPopup_button_send'|lang}" />
</div>

</form>

{elseif $reviewState == 'login'}

<div class="review-state">
  <p>{'review_login_needed'|lang}</p>
  <p class="review-state-actions">
    <a class="btn btn-primary" href="{'/webmaster/login'|url}">{'menuMenuheader_login'|lang}</a>
  </p>
  <p class="review-state-small">{'review_login_why'|lang}</p>
</div>

{elseif $reviewState == 'owner'}

<p class="review-state">{'review_error_owner'|lang}</p>

{else}

<p class="review-state">{'review_error_done'|lang}</p>

{/if}
