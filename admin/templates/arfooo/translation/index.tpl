{* Traductions (1.7.0) : langue et partie, pourcentages, liste modifiable par pages de 50 lignes, ajout d'une langue,
   export et import d'un pack. Admin_TranslationController::indexAction ; toutes les valeurs arrivent échappées *}
{capture assign="crumbs"}<a href="{'/admin/translation'|url}">{'menuMenuHeader_translations'|lang}</a> &gt; {$langName} ({$lang}){/capture}
{capture assign="h1"}{'translation_title'|lang}{/capture}
{include file='includes/pageTop.tpl' page="translation" menu="translations" title="{'translation_title'|lang}"}

{if $notice == 'saved' || $notice == 'pack_imported'}
<div class="column_in_good_version"><strong>{"translation_notice_$notice"|t} {$noticeCount}</strong></div>
{elseif $notice == 'language_added' || $notice == 'language_renamed' || $notice == 'pack_ready' || $notice == 'pack_cancelled'}
<div class="column_in_good_version"><strong>{"translation_notice_$notice"|t}</strong></div>
{elseif $notice != ''}
<div class="column_in_bad_version"><strong>{"translation_notice_$notice"|t}</strong></div>
{/if}

<div class="column_in">
<p>{'translation_intro'|lang}</p>
<form action="{$formUrl}" method="get" class="translation-filter">
<label>{'translation_language'|lang}
<select name="lang">
{foreach from=$languages value=l}<option value="{$l.code}"{if $l.code == $lang} selected="selected"{/if}>{$l.name} ({$l.code}{if $l.default}, {'translation_lang_default'|lang}{elseif $l.active}, {'translation_lang_active'|lang}{else}, {'translation_lang_inactive'|lang}{/if})</option>{/foreach}
</select></label>
<label>{'translation_part'|lang}
<select name="part">
{foreach from=$stats key=p value=s}<option value="{$p}"{if $p == $part} selected="selected"{/if}>{$s.label}</option>{/foreach}
</select></label>
<label>{'translation_search'|lang} <input type="search" name="q" value="{$query}" class="input_text_medium" maxlength="100" /></label>
<label class="inline-check"><input type="checkbox" name="missing" value="1"{if $onlyMissing} checked="checked"{/if} /> {'translation_only_missing'|lang}</label>
<input type="submit" class="button" value="{'translation_show'|lang}" />
</form>
</div>

{if !$langIsActive}<div class="column_in_bad_version">{'translation_not_active'|lang} <a href="{$settingsUrl}">{'menuMenuHeader_settings'|lang}</a></div>{/if}
{if $langDeclared}<div class="column_in"><p><small>{'translation_fallback_note'|lang}</small></p></div>{/if}

{* Pourcentage traduit : ensemble, puis chaque partie (lien vers sa liste) *}
<div class="column_in translation-stats">
<p><strong>{'translation_overall'|lang}{'punct_colon'|lang}{$overall} %</strong></p>
<ul>
{foreach from=$stats key=p value=s}
<li{if $p == $part} class="is-current"{/if}><a href="{$s.url}">{$s.label}</a> <span class="translation-bar" aria-hidden="true"><span style="width:{$s.percent}%"></span></span> {$s.percent} % <small>({$s.done} / {$s.total})</small></li>
{/foreach}
</ul>
</div>

<div class="title_h_2">
<h2>{$partLabel}{'punct_colon'|lang}{$langName}</h2>
</div>

{if $contentPart && $langIsDefault}
<div class="column_in"><p>{'translation_default_content'|lang}</p></div>
{elseif $rows}
<div class="column_in"><p><small>{$rowCount} {'translation_rows'|lang}{if $part == 'category'}. {'translation_urlname_note'|lang}{/if}</small></p></div>
<form action="{'/admin/translation/save'|url}" method="post" class="translation-form">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="lang" value="{$lang}" />
<input type="hidden" name="part" value="{$part}" />
<input type="hidden" name="q" value="{$query}" />
<input type="hidden" name="missing" value="{if $onlyMissing}1{/if}" />
<input type="hidden" name="page" value="{$listPage}" />
<div class="column_in_table2">
<table class="table1 translation-table" cellspacing="1">
<thead><tr><th>{'translation_col_key'|lang}</th><th>{'translation_col_reference'|lang} ({$referenceLang})</th><th>{'translation_col_translation'|lang} ({$langName})</th><th>{'translation_col_status'|lang}</th></tr></thead>
<tbody>
{foreach from=$rows key=i value=row}
<tr class="line{cycle values='1,2'}">
	<td class="translation-key"><code>{$row.label}</code></td>
	<td class="translation-ref">{$row.reference}</td>
	<td class="translation-value">
		<input type="hidden" name="rows[{$i}][id]" value="{$row.id}" />
		<input type="hidden" name="rows[{$i}][h]" value="{$row.hash}" />
		{if $row.long}<textarea name="rows[{$i}][v]" rows="4" cols="50" aria-label="{$row.label}">{$row.value}</textarea>{else}<input type="text" name="rows[{$i}][v]" value="{$row.value}" aria-label="{$row.label}" />{/if}
	</td>
	<td><span class="translation-status translation-status--{$row.status}">{$row.statusLabel}</span></td>
</tr>
{/foreach}
</tbody>
</table>
</div>
<p class="translation-actions"><input type="submit" class="button" value="{'translation_save'|lang}" /></p>
</form>
{if $pageLinks}
<p class="translation-pages">{'translation_page'|lang}{'punct_colon'|lang}
{foreach from=$pageLinks value=pl}{if $pl.n == 0} ... {elseif $pl.current} <strong>{$pl.n}</strong>{else} <a href="{$pl.url}">{$pl.n}</a>{/if}{/foreach}
</p>
{/if}
{else}
<div class="column_in"><p><strong>{'translation_empty'|lang}</strong></p></div>
{/if}

{* Ajouter une langue : code ISO 639-1 et nom ; elle s'active ensuite dans Réglages *}
<div class="title_h_2">
<h2>{'translation_add_title'|lang}</h2>
</div>
<div class="column_in">
<p>{'translation_add_intro'|lang}</p>
<form action="{'/admin/translation/addLanguage'|url}" method="post" class="translation-add">
<input type="hidden" name="token" value="{$token}" />
<label>{'translation_add_code'|lang}
<select name="code">{foreach from=$addableLanguages key=code value=label}<option value="{$code}">{$label}</option>{/foreach}</select></label>
<label>{'translation_add_name'|lang} <input type="text" name="name" value="" maxlength="50" class="input_text_medium" /></label>
<input type="submit" class="button" value="{'translation_add_button'|lang}" />
<br /><small>{'translation_add_name_help'|lang}</small>
</form>
</div>

{* Pack de langue : export de la langue choisie, import en deux temps (aperçu, puis confirmation) *}
<div class="title_h_2">
<h2>{'translation_export_title'|lang}</h2>
</div>
<div class="column_in">
<p>{'translation_export_intro'|lang}</p>
<p><a class="button" href="{$exportUrl}">{'translation_export_button'|lang} ({$langName})</a></p>
</div>

<div class="title_h_2" id="import">
<h2>{'translation_import_title'|lang}</h2>
</div>
<div class="column_in">
{if $preview}
<p><strong>{'translation_preview_title'|lang}</strong>{'punct_colon'|lang}{'translation_preview_lang'|lang} {$previewName} ({$previewCode})</p>
<div class="column_in_table2">
<table class="table1" cellspacing="1">
<thead><tr><th>{'translation_preview_col_part'|lang}</th><th>{'translation_preview_col_entries'|lang}</th><th>{'translation_preview_col_new'|lang}</th><th>{'translation_preview_col_same'|lang}</th><th>{'translation_preview_col_conflicts'|lang}</th><th>{'translation_preview_col_unknown'|lang}</th></tr></thead>
<tbody>
{foreach from=$preview value=r}
<tr class="line{cycle values='1,2'}"><td>{$r.label}</td><td>{$r.entries}</td><td>{$r.new}</td><td>{$r.same}</td><td>{$r.conflicts}</td><td>{$r.unknown}</td></tr>
{/foreach}
</tbody>
</table>
</div>
<p><small>{'translation_preview_note'|lang}</small></p>
<form action="{'/admin/translation/import'|url}" method="post" class="translation-import">
<input type="hidden" name="token" value="{$token}" />
<label class="inline-check"><input type="checkbox" name="overwrite" value="1" /> {'translation_preview_overwrite'|lang}</label><br />
<button type="submit" name="step" value="apply" class="button">{'translation_preview_apply'|lang}</button>
<button type="submit" name="step" value="cancel" class="button">{'translation_preview_cancel'|lang}</button>
</form>
{else}
<p>{'translation_import_intro'|lang}</p>
<form action="{'/admin/translation/import'|url}" method="post" enctype="multipart/form-data" class="translation-import">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="step" value="upload" />
<label>{'translation_import_file'|lang} <input type="file" name="pack" accept="application/json,.json" required="required" /></label>
<input type="submit" class="button" value="{'translation_import_button'|lang}" />
</form>
{/if}
</div>

{include file='includes/footer.tpl'}
