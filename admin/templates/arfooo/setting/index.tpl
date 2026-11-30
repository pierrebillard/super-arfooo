{capture assign="headData"}
{include file='includes/headScripts.tpl' scripts="/javascript/jquery/jquery.js /javascript/jquery/jquery.autoFill.js /admin/javascript/setting/indexOnLoad.js"}

<link href="{"/templates/$templateName/jquery/tooltip/jquery.tooltip.css"|resurl}" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="{'/javascript/jquery/tooltip/jquery.tooltip.js'|resurl}"></script>

<script type="text/javascript">
var setting = new Array();
setting.settingJSON = {$settingJSON|htmlspecialchars_decode};
</script>
{/capture}
{include file='includes/header.tpl' page="setting" title="{'settingIndex_html_title'|lang}" metaDescription="{'settingIndex_meta_description'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftSettings.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; <a href="{'/admin/setting'|url}">{'menuLeftSettings_main_settings'|lang}</a>
</div>

<div class="title_h_1">
<h1>{'settingIndex_h1'|lang}</h1>
</div>

{* Réglages décrits dans components/SettingsForm.php ; valeurs remplies par indexOnLoad.js.
   Une section par onglet (un seul formulaire, un seul bouton) ; l'ancre de l'adresse (#detail, #images...) choisit l'onglet. *}
{capture assign="generalTab"}{'settingIndex_tab_general'|lang}{/capture}
<nav class="settings-tabs" aria-label="{'settingIndex_h1'|lang}">
{foreach from=$settingsSections value=section}
<a href="#{if $section.anchor}{$section.anchor}{else}general{/if}" class="settings-tab" data-pane="{if $section.anchor}{$section.anchor}{else}general{/if}">{if $section.title}{$section.title}{else}{$generalTab}{/if}</a>
{/foreach}
</nav>
{if $welcome}
<div class="settings-welcome" role="status">
<strong>{'settingIndex_welcome_title'|lang}</strong>
<p>{'settingIndex_welcome_text'|lang} <a href="{'/admin/main/index'|url}">{'settingIndex_welcome_link'|lang}</a></p>
</div>
{/if}
{if $saved}<div class="column_in_good_version settings-saved" role="status"><strong>{'settingIndex_saved'|lang}</strong></div>{/if}
<form action="{'/admin/setting/save'|url}" method="post" enctype="multipart/form-data" id="settingEditForm">
<input type="hidden" name="settingsTab" value="" id="settingsTab" />
{foreach from=$settingsSections value=section}
<section class="settings-pane" id="{if $section.anchor}{$section.anchor}{else}general{/if}">
<div class="title_h_2">
<h2>{if $section.title}{$section.title}{else}{$generalTab}{/if}</h2>
</div>
<div class="column_in_table2">
<table class="table1" cellspacing="1">
<col class="col1-1" /><col class="col2-2" />
<thead>
</thead>
<tbody>
{foreach from=$section.rows value=row}
<tr class="line{cycle values='1,2'}">
<td>{$row.label|regex_replace:"/\s*:\s*$/":""}{if $row.tip} <span class="field-info aide" data-tooltip="{$row.tip}"></span>{elseif $row.help}<br /><small>{$row.help}</small>{elseif $row.label2}<br /><small>{$row.label2}</small>{/if}</td>
<td>{$row.fields|htmlspecialchars_decode}</td>
</tr>
{/foreach}
</tbody>
</table>
</div>
</section>
{/foreach}
<div class="settings-save">
<input type="submit" class="button" value="{'button_save'|lang}" />
<span class="settings-save-note">{'settingIndex_save_all'|lang}</span>
</div>
</form>
<script>
{literal}
(function () {
    var tabs = document.querySelectorAll('.settings-tab');
    var panes = document.querySelectorAll('.settings-pane');
    if (!tabs.length || !panes.length) { return; }
    function show(id, focus) {
        var found = false;
        for (var i = 0; i < panes.length; i++) {
            var on = panes[i].id === id;
            panes[i].hidden = !on;
            found = found || on;
        }
        if (!found) { return show(panes[0].id, focus); }
        // Onglet en cours : l'enregistrement y ramène (SettingController::saveAction)
        var field = document.getElementById('settingsTab');
        if (field) { field.value = id; }
        for (var j = 0; j < tabs.length; j++) {
            var active = tabs[j].getAttribute('data-pane') === id;
            tabs[j].classList.toggle('is-active', active);
            if (active) { tabs[j].setAttribute('aria-current', 'page'); } else { tabs[j].removeAttribute('aria-current'); }
        }
    }
    // Arrivée par une ancre (#images, lien du menu de gauche) : le navigateur saute à la section et cache les onglets ;
    // on remonte juste au-dessus de la barre d'onglets
    function fromHash() {
        show((location.hash || '#' + panes[0].id).slice(1));
        if (location.hash) {
            var bar = document.querySelector('.settings-tabs');
            window.scrollTo(0, Math.max(0, bar.getBoundingClientRect().top + window.pageYOffset - 16));
        }
    }
    for (var k = 0; k < tabs.length; k++) {
        tabs[k].addEventListener('click', function (e) {
            e.preventDefault();
            var id = this.getAttribute('data-pane');
            if (history.replaceState) { history.replaceState(null, '', '#' + id); } else { location.hash = id; }
            show(id);
        });
    }
    window.addEventListener('hashchange', fromHash);
    fromHash();
}());
{/literal}
</script>

</div>

{include file='includes/footer.tpl'}
