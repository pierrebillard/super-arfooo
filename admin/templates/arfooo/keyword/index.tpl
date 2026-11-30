{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/config'|url}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/jquery/jquery.autoFill.js'|resurl}"></script>
<link href="{"/templates/$templateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" type="text/css" />
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery-ui.js /admin/javascript/ad/jquery.adEditor.js /javascript/jquery/jquery-validate/jquery.validate.js /javascript/jquery/jquery.form.js /javascript/jquery/jquery.adminFormTool.js /admin/javascript/keyword/indexOnLoad.js /javascript/tiny_mce/tiny_mce.js /javascript/tiny_mce/basic_config.js"}
<script type="text/javascript">
tinyMCE.execCommand('mceAddControl', false, 'keywordDescription');
</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/'|url}">{'menuMenuHeader_directory'|lang}</a> &gt; <a href="{'/admin/keyword'|url}">{'menuLeftIndex_manage_keywords'|lang}</a>{/capture}
{capture assign="h1"}{'keywordIndex_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="index" menu="index" title="{'keywordIndex_html_title'|lang}"}

{include file='keyword/letters.tpl'}
{include file='keyword/newForm.tpl'}

{include file='includes/footer.tpl'}
