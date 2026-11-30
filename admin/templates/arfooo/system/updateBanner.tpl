{* Annonce d'une nouvelle version publiée : numéro, date, notes et lien ($latestUpdate vient d'UpdateChecker::latest()) *}
<div class="column_in_bad_version">
<strong>{'update_banner'|lang} {$latestUpdate.version}</strong>{if $latestUpdate.date} ({$latestUpdate.date}){/if}
{if $latestUpdate.notes}<br />{$latestUpdate.notes}{/if}
{if empty($onSystemPage)}<br /><a href="{'/admin/system'|url}#maj" class="button update-banner-button">{'update_banner_button'|lang}</a>{/if}
{if $latestUpdate.url}<br /><a href="{$latestUpdate.url}" target="_blank" rel="noopener" class="link_green">{'update_banner_link'|lang}</a>{/if}
</div>
