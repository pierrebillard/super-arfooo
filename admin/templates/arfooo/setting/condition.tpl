{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/tiny_mce/basic_config.js'|resurl}"></script>
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'description');</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/condition'|url}">{'menuLeftSettings_terms'|lang}</a>{/capture}
{capture assign="h1"}{'settingCondition_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingCondition_html_title'|lang}"}

{if $saved}<div class="column_in_good_version">{'settingCondition_saved'|lang}</div>{/if}
{if $termsEmpty}<div class="column_in_bad_version">{'settingCondition_empty'|lang}</div>{/if}
<div class="column_in">
<p>{'settingCondition_desc'|lang}</p>
<p>{'settingCondition_model_help'|lang} <button type="button" class="button" id="termsModelButton" data-confirm="{'settingCondition_model_confirm'|lang}">{'settingCondition_model_button'|lang}</button></p>
</div>
<script>
var arfoooTermsModel = {$termsModelJson|htmlspecialchars_decode};
{literal}
(function () {
    var b = document.getElementById('termsModelButton');
    if (!b) { return; }
    b.addEventListener('click', function () {
        if (!window.confirm(b.getAttribute('data-confirm'))) { return; }
        if (window.tinyMCE && tinyMCE.get('description')) {
            tinyMCE.get('description').setContent(arfoooTermsModel);
        } else {
            document.getElementById('description').value = arfoooTermsModel;
        }
    });
}());
{/literal}
</script>

{* Conditions d'utilisation : texte du message directoryCondition, modifié avec l'éditeur *}
<div class="column_in_table">
<form action="{'/admin/setting/saveEditMessage'|url}" method="post">
<input type="hidden" name="messageId" value="{$message.messageId}" >
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="description">{$message.description}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingCondition_terms"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
