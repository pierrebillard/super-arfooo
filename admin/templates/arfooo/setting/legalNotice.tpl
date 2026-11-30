{capture assign="headData"}
<script type="text/javascript" src="{'/javascript/tiny_mce/tiny_mce.js'|resurl}"></script>
<script type="text/javascript" src="{'/javascript/tiny_mce/basic_config.js'|resurl}"></script>
<script type="text/javascript">tinyMCE.execCommand('mceAddControl', false, 'description');</script>
{/capture}
{capture assign="crumbs"}<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting/legalNotice'|url}">{'menuLeftSettings_legal'|lang}</a>{/capture}
{capture assign="h1"}{'settingLegalNotice_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="setting" menu="settings" title="{'settingLegalNotice_html_title'|lang}"}

{if $saved}<div class="column_in_good_version">{'settingLegalNotice_saved'|lang}{if !$legalEmpty} <a href="{'/info/legalNotice'|url}" target="_blank">{'settingLegalNotice_view'|lang}</a>{/if}</div>{/if}
{if $legalEmpty}<div class="column_in_bad_version">{'settingLegalNotice_empty'|lang}</div>{elseif $legalBrackets}<div class="column_in_bad_version">{'settingLegalNotice_brackets'|lang}</div>{/if}
<div class="column_in">
<p>{'settingLegalNotice_desc'|lang}</p>
<p>{'settingLegalNotice_model_help'|lang} <button type="button" class="button" id="legalModelButton" data-confirm="{'settingLegalNotice_model_confirm'|lang}">{'settingLegalNotice_model_button'|lang}</button></p>
</div>
<script>
var arfoooLegalModel = {$legalModelJson|htmlspecialchars_decode};
{literal}
(function () {
    var b = document.getElementById('legalModelButton');
    if (!b) { return; }
    b.addEventListener('click', function () {
        if (!window.confirm(b.getAttribute('data-confirm'))) { return; }
        if (window.tinyMCE && tinyMCE.get('description')) {
            tinyMCE.get('description').setContent(arfoooLegalModel);
        } else {
            document.getElementById('description').value = arfoooLegalModel;
        }
    });
}());
{/literal}
</script>

{* Mentions légales : texte du message legalNotice, modifié avec l'éditeur ; vide = pas de page publique *}
<div class="column_in_table">
<form action="{'/admin/setting/saveEditMessage'|url}" method="post">
<input type="hidden" name="messageId" value="legalNotice" >
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="description">{$message.description}</textarea>{/capture}
{include file='includes/row.tpl' rowKey="settingLegalNotice_text"}
{capture assign="rowField"}<input type="submit" class="button" value="{'button_save'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
