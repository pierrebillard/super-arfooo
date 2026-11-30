{* Haut d'une fenêtre à formulaire, chargée dans la page par jquery.popup.js : scripts, titre, début du formulaire.
   Paramètres : popupKey (clé de langue du titre), popupScript (script de la fenêtre, sous /javascript),
   formId, formAction (adresse d'envoi). Facultatif : popupSpam=1 (formulaire protégé contre les robots).
   Le formulaire se termine par includes/popupBottom.tpl.
   Le contrôleur demande aux moteurs de recherche de ne pas indexer ce morceau de page (popupPage). *}
<script src="{'/javascript/jquery/jquery-validate/jquery.validate.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.form.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.formTool.js'|resurl}"></script>
{if !empty($popupSpam)}
<script src="{'/javascript/jquery/jquery.antiSpam.js'|resurl}"></script>
{/if}
<script src="{"/javascript/$popupScript"|resurl}"></script>

<div id="popup_principal">
<div id="popup_top">{$popupKey|t}</div>

<form action="{$formAction|url}" method="post" id="{$formId}">
<fieldset class="column_in_popup">
{assign var="formKind" value="_popup"}{assign var="popupSpam" value=""}
