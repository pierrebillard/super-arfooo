{include file='includes/header.tpl' page="index" title="{'seo_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftIndex.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; {'seo_title'|lang}
</div>

<div class="title_h_1">
<h1>{'seo_title'|lang}</h1>
</div>

{if $rebuilt}<div class="column_in_good_version">{'seo_rebuilt'|lang}</div>{/if}

<div class="title_h_2">
<h2>{'seo_sitemap_h2'|lang}</h2>
</div>
<div class="column_in">
<p><a href="{$sitemapUrl}" target="_blank" rel="noopener" class="link_green"><strong>{$sitemapUrl}</strong></a></p>
<p>{'seo_sitemap_sites'|lang}{'punct_colon'|lang}<strong>{$sitesCount}</strong> &nbsp;|&nbsp; {'seo_sitemap_categories'|lang}{'punct_colon'|lang}<strong>{$categoriesListed}</strong> / {$categoriesTotal} &nbsp;|&nbsp; {'seo_sitemap_files'|lang}{'punct_colon'|lang}<strong>{$filesCount}</strong></p>
<p>{'seo_sitemap_help'|lang}</p>
<p><small>{'seo_sitemap_empty_help'|lang}</small></p>
<form action="{'/admin/sitemap'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />
<input type="submit" class="button" value="{'seo_rebuild_button'|lang}" />
</form>
</div>

<div class="title_h_2">
<h2>robots.txt</h2>
</div>
<div class="column_in">
<p><a href="{$robotsUrl}" target="_blank" rel="noopener" class="link_green">{$robotsUrl}</a></p>
<p>{'seo_robots_help'|lang}</p>
{if $inSubfolder}<p class="quality-alert">{'seo_robots_subfolder'|lang}</p>{/if}
</div>

<div class="title_h_2">
<h2>IndexNow</h2>
</div>
<div class="column_in">
{if $indexNowEnabled}
<p><strong>{'seo_indexnow_on'|lang}</strong></p>
{if $indexNowKeyUrl}<p>{'seo_indexnow_key'|lang}{'punct_colon'|lang}<a href="{$indexNowKeyUrl}" target="_blank" rel="noopener">{$indexNowKeyUrl}</a></p>{/if}
{if !$indexNowPublicHost}<p class="quality-alert">{'seo_indexnow_local'|lang}</p>{/if}
{else}
<p>{'seo_indexnow_off'|lang}</p>
{/if}
<p>{'seo_indexnow_help'|lang} <a href="{'/admin/setting'|url}#indexnow">{'seo_indexnow_settings_link'|lang}</a></p>
</div>

{include file='includes/footer.tpl'}
