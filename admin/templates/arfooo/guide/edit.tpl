{* Ajout et modification d'un guide, d'un billet du blog ou d'un article invité ($guideId 0 : nouveau ; $kind : sorte).
   Admin_GuideController::addAction, editAction, saveNewAction, saveEditAction ; $labels : textes de la sorte *}
{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/tiny_mce/guide_config.js'|resurl}"></script>
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'guideContent');</script>
{/capture}
{if $guideId}{capture assign="h1"}{$labels.edit_h1}{/capture}{else}{capture assign="h1"}{$labels.add_h1}{/capture}{/if}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{$listUrl}">{$labels.menu}</a> &gt; {if $guideId}{$form.title}{else}{$labels.add_h1}{/if}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title=$h1}

{if $notice == 'added' || $notice == 'saved'}
<div class="column_in_good_version"><strong>{"guide_notice_$notice"|t}</strong>{if $guideUrl && $form.active} <a href="{$guideUrl}" target="_blank">{$labels.view_published}</a>{elseif $guideId} {'guide_notice_draft'|lang}{/if}</div>
{elseif $notice != ''}
<div class="column_in_bad_version"><strong>{"guide_error_$notice"|t}</strong></div>
{/if}

<div class="column_in_table">
{if $guideId}{capture assign="formAction"}{"/admin/guide/saveEdit/$guideId"|url}{/capture}{else}{capture assign="formAction"}{'/admin/guide/saveNew'|url}{/capture}{/if}
<form action="{$formAction}" method="post" id="guideForm" enctype="multipart/form-data">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="kind" value="{$kind}" />
<table class="table2 guide-form" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="text" class="input_text_large" name="title" id="guideTitle" value="{$form.title}" maxlength="160" required="required" /><br /><small>{'guide_title_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_title"}
{capture assign="rowField"}<span class="guide-slug"><span class="guide-slug-part">{$slugPrefix}</span><input type="text" class="input_text_medium" name="slug" id="guideSlug" value="{$form.slug}" maxlength="70" pattern="[a-z0-9]+(-[a-z0-9]+)*" data-auto="{if $form.slug == ''}1{else}0{/if}" /><span class="guide-slug-part">{$slugSuffix}</span></span><br /><small>{if $guideId}{'guide_slug_help_edit'|lang}{else}{'guide_slug_help'|lang}{/if}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_slug"}
{if $showLanguages}
{capture assign="rowField"}<select name="language">{foreach from=$guideLanguages key=code value=name}<option value="{$code}"{if $form.language == $code} selected="selected"{/if}>{$name} ({$code})</option>{/foreach}</select><br /><small>{'guide_language_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_language"}
{capture assign="rowField"}<select name="translationOf"><option value="0">{'guide_translation_of_none'|lang}</option>{foreach from=$translationChoices key=id value=label}<option value="{$id}"{if $form.translationOf == $id} selected="selected"{/if}>{$label}</option>{/foreach}</select><br /><small>{'guide_translation_of_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_translation_of"}
{/if}
{capture assign="rowField"}<textarea class="textarea_large" name="intro" rows="4" cols="50" maxlength="600">{$form.intro}</textarea><br /><small>{'guide_intro_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_intro"}
{capture assign="rowField"}<textarea class="textarea_extra_large" name="content" id="guideContent" cols="50" rows="20">{$form.content}</textarea><br /><small>{'guide_content_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_content"}
{capture assign="rowField"}{foreach from=$contentImages value=n}<label class="image-upload">{'guide_content_image_label'|lang} {$n} <input type="file" name="contentImage{$n}" accept="image/png,image/jpeg,image/gif,image/webp" /></label><br />{/foreach}<small>{'guide_content_images_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_content_images"}
{if $kind == 'article'}
{capture assign="rowField"}<input type="text" class="input_text_large" name="partnerName" value="{$form.partnerName}" maxlength="100" required="required" /><br /><small>{'guide_partner_name_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_partner_name"}
{capture assign="rowField"}<input type="text" inputmode="url" class="input_text_large" name="partnerUrl" value="{$form.partnerUrl}" maxlength="255" placeholder="https://" required="required" /><br /><small>{'guide_partner_url_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_partner_url"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="internalNote" value="{$form.internalNote}" maxlength="255" /><br /><small>{'guide_internal_note_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_internal_note"}
{/if}
{capture assign="rowField"}<textarea class="textarea_large" name="metaDescription" rows="3" cols="50" maxlength="300">{$form.metaDescription}</textarea><br /><small>{'guide_meta_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_meta"}
{capture assign="rowField"}<input type="text" inputmode="url" class="input_text_large" name="imageSrc" value="{$form.imageSrc}" maxlength="255" placeholder="https://" /><br /><label class="image-upload">{'image_upload_label'|lang} <input type="file" name="imageFile" accept="image/png,image/jpeg,image/gif,image/webp" /></label>{if $form.imageSrc}<br /><img class="image-upload-preview" src="{$form.imageSrc}" alt="" />{/if}<br /><small>{'guide_image_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_image"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="authorName" value="{$form.authorName}" maxlength="100" /><br /><small>{'guide_author_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_author"}
{capture assign="rowField"}<label class="inline-check"><input type="checkbox" name="active" value="1"{if $form.active} checked="checked"{/if} /> {$labels.active_label}</label><br /><small>{'guide_active_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_active"}
{capture assign="rowField"}<input type="date" class="input_text_medium" name="publishDay" value="{$form.publishDay}" /><br /><small>{'guide_date_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_date"}
{capture assign="rowField"}<input type="number" class="input_text_small" name="position" value="{$form.position}" min="0" max="65535" step="1" /> <small>{'guide_position_help'|lang}</small>{/capture}
{include file='includes/row.tpl' rowKey="guide_position"}
{capture assign="rowField"}<input type="submit" class="button" value="{if $guideId}{'button_save'|lang}{else}{$labels.button_add}{/if}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>
<div class="column_in"><p><a href="{$listUrl}">{$labels.back}</a></p></div>

{* Adresse proposée d'après le titre tant qu'elle n'a pas été tapée à la main (nouveau guide seulement) :
   minuscules sans accents, chiffres et tirets, comme NameTool::strToAscii côté serveur *}
<script>
{literal}
(function () {
    var title = document.getElementById('guideTitle'), slug = document.getElementById('guideSlug');
    if (!title || !slug) { return; }
    function toSlug(s) {
        s = s.replace(/[œŒ]/g, 'oe').replace(/[æÆ]/g, 'ae').replace(/ß/g, 'ss');
        if (s.normalize) { s = s.normalize('NFD').replace(/[̀-ͯ]/g, ''); }
        s = s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        // 70 caractères au plus, sans couper un mot quand c'est possible
        if (s.length > 70) { s = s.slice(0, 71); s = s.lastIndexOf('-') > 30 ? s.slice(0, s.lastIndexOf('-')) : s.slice(0, 70); }
        return s.replace(/-+$/, '');
    }
    title.addEventListener('input', function () {
        if (slug.getAttribute('data-auto') === '1') { slug.value = toSlug(title.value); }
    });
    slug.addEventListener('input', function () { slug.setAttribute('data-auto', slug.value === '' ? '1' : '0'); });
    slug.addEventListener('change', function () { slug.value = toSlug(slug.value); });
}());
{/literal}
</script>

{include file='includes/footer.tpl'}
