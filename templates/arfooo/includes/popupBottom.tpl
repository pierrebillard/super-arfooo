{* Bas d'une fenêtre à formulaire : bouton d'envoi, bouton qui referme la fenêtre (input.close), fin du formulaire.
   Paramètres : sendKey et cancelKey (clés de langue des deux boutons). *}
{capture assign="rowField"}<input type="submit" class="button" value="{$sendKey|t}" /> &nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="button close" value="{$cancelKey|t}" />{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>

<div class="fixe">&nbsp;</div>
</div>
