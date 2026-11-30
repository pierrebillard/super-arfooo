{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /javascript/jquery/jquery.adminFormTool.js /javascript/jquery/jquery.autoFill.js /admin/javascript/setting/editPackageOnLoad.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'packageDescription');</script>
<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>
<script type="text/javascript">
setting.packageJSON = {$packageJSON|htmlspecialchars_decode};
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/package'|url}">{'menuLeftSettings_manage_criteria'|lang}</a>{/capture}
{capture assign="h1"}{'settingEditPackage_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingEditPackage_html_title'|lang}"}

<div class="column_in_table2">
<form action="{"/admin/setting/savePackage/$package.packageId"|url}" method="post" enctype="multipart/form-data" id="packageEditForm">
{include file='setting/packageForm.tpl' edit=1}
</form>
</div>

{include file='includes/footer.tpl'}
