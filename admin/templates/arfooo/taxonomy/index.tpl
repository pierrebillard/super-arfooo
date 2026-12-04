{include file='includes/header.tpl' page="index" title="{'taxonomy_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftIndex.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/category'|url}">{'menuLeftIndex_site_cat'|lang}</a> &gt; {'taxonomy_title'|lang}
</div>

<div class="title_h_1">
<h1>{'taxonomy_title'|lang}</h1>
</div>

{if $error}<div class="column_in_bad_version">{'taxonomy_error'|lang} {$error}</div>{/if}
{if $report}<div class="column_in_good_version">{'taxonomy_done'|lang} {'taxonomy_created'|lang}{'punct_colon'|lang}<strong>{$report.created}</strong> &nbsp;|&nbsp; {'taxonomy_linked'|lang}{'punct_colon'|lang}<strong>{$report.linked}</strong> &nbsp;|&nbsp; {'taxonomy_moved'|lang}{'punct_colon'|lang}<strong>{$report.moved}</strong> &nbsp;|&nbsp; {'taxonomy_completed'|lang}{'punct_colon'|lang}<strong>{$report.completed}</strong></div>{/if}
{if $saved}<div class="column_in_good_version">{'taxonomy_saved'|lang}</div>{/if}

<div class="title_h_2">
<h2>{'taxonomy_tree_h2'|lang}</h2>
</div>
<div class="column_in">
<p>{'taxonomy_file'|lang} <strong>{$fileTotal}</strong> {'taxonomy_categories'|lang}{'punct_colon'|lang}{$fileFamilies} {'taxonomy_families'|lang}, {$fileSubs} {'taxonomy_subs'|lang}, {$fileActivities} {'taxonomy_activities'|lang}.</p>
<p>{'taxonomy_db'|lang} <strong>{$dbTotal}</strong> {'taxonomy_categories'|lang}, {'taxonomy_db_linked'|lang} <strong>{$dbLinked}</strong>, {'taxonomy_db_keywords'|lang} <strong>{$dbWithKeywords}</strong>.</p>
<p>{'taxonomy_import_help'|lang}</p>
<p><small>{'taxonomy_empty_help'|lang}</small></p>
<form action="{'/admin/taxonomy'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="do" value="import" />
<p><label><input type="checkbox" name="matchByName" value="1" checked="checked" /> {'taxonomy_match_by_name'|lang}</label></p>
<input type="submit" class="button" value="{'taxonomy_import_button'|lang}" />
</form>
</div>

<div class="title_h_2">
<h2>{'taxonomy_detection_h2'|lang}</h2>
</div>
<div class="column_in">
<p>{'taxonomy_detection_help'|lang}</p>
<form action="{'/admin/taxonomy'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="do" value="settings" />
<p><label><input type="checkbox" name="categoryDetectionEnabled" value="1" {if $detectionEnabled}checked="checked"{/if} /> {'taxonomy_detection_enabled'|lang}</label></p>
<input type="submit" class="button" value="{'button_save'|lang}" />
</form>
</div>

<div class="title_h_2">
<h2>{'taxonomy_test_h2'|lang}</h2>
</div>
<div class="column_in">
<form action="{'/admin/taxonomy'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="do" value="test" />
<p><input type="text" class="input_text_large" name="url" value="{$testUrl}" placeholder="https://www.example.com" /> <input type="submit" class="button" value="{'taxonomy_test_button'|lang}" /></p>
</form>
{if $test}
  {if !$test.read}
  <p class="quality-alert">{'taxonomy_test_unreadable'|lang}</p>
  {else}
  <p><strong>{$test.title}</strong>{if $test.description}<br /><small>{$test.description}</small>{/if}</p>
  {if $test.categories}
  <ol class="taxonomy-test-list">
  {foreach from=$test.categories item=cat}
  <li>{$cat.label}{if $cat.source == 'naf'} <small>(NAF)</small>{/if}</li>
  {/foreach}
  </ol>
  {else}
  <p>{'taxonomy_test_none'|lang}</p>
  {/if}
  {/if}
{/if}
</div>

{include file='includes/footer.tpl'}
