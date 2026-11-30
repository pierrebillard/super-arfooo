{* Scripts d'une page publique dont le formulaire part en arrière-plan (jquery.formTool.js).
   Paramètre : formScript (script de la page, sous /javascript).
   Facultatif : formPopup=1 quand la page ouvre une fenêtre (jquery.popup.js).
   Les fenêtres de message sont celles de jquery.formTool.js : jQuery UI n'est plus chargé sur ces pages. *}
<script src="{'/javascript/config'|url}"></script>
<script src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery-validate/jquery.validate.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.form.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.formTool.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.antiSpam.js'|resurl}"></script>
{if !empty($formPopup)}
<script src="{'/javascript/jquery/jquery.popup.js'|resurl}"></script>
{/if}
<script src="{"/javascript/$formScript"|resurl}"></script>
{assign var="formPopup" value=""}
