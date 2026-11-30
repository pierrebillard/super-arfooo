{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'packageDescription');</script>
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/package'|url}">{'menuLeftSettings_manage_criteria'|lang}</a>{/capture}
{capture assign="h1"}{'settingPackage_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingPackage_html_title'|lang}"}
{if $packageKept == 'used'}<div class="column_in_bad_version">{'settingPackage_kept_used'|lang}</div>{/if}
{if $packageKept == 'builtin'}<div class="column_in_bad_version">{'settingPackage_kept_builtin'|lang}</div>{/if}

<div class="column_in">
<p>{'settingPackage_desc1'|lang}</p>
<p>{'settingPackage_desc2'|lang} <a href="{'/admin/setting/paymentProcessor'|url}" class="link_orange">{'menuLeftSettings_pay_proc'|lang}</a>.</p>
</div>

<div class="title_h_2">
<h2>{'settingPackage_h2'|lang}</h2>
</div>
<div class="column_in_table2">
{include file='includes/listTop.tpl' listHeads="settingPackage_th_name Management"}
{foreach from=$packages value=item}
{assign var="editLink" value="/admin/setting/editPackage/$item.packageId"|url}
<tr class="line{cycle values='1,2'}">
	<td><a href="{$editLink}">{$item.name}</a></td>
	<td><a href="{$editLink}" class="link_green">{'link_edit'|lang}</a>{if !$item.code} |
		<a onclick="return $.confirmLinkClick('{'Do you really want to delete it?'|lang}', this.href)" href="{"/admin/setting/deletePackage/$item.packageId"|url}" class="link_red">{'link_delete'|lang}</a>{/if}</td>
</tr>
{/foreach}
{include file='includes/listBottom.tpl'}
</div>


{include file='includes/footer.tpl'}
