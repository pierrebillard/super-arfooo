{* Ligne d'un formulaire public : le libellé, puis le champ.
   À préparer avec {capture assign="rowField"} : le champ, ou le texte de la ligne.
   Facultatifs : rowKey (clé de langue du libellé) ou rowLabel (libellé déjà écrit, comme le nom d'un champ
   supplémentaire), rowFor (identifiant du champ que le libellé désigne),
   rowStar=1 (astérisque des champs obligatoires), rowBlank=1 (libellé vide, pour aligner un bouton),
   rowIntro (texte placé avant le libellé, à préparer avec {capture}), rowTip (clé de langue de l'infobulle
   placée après le libellé), rowClass (classe en plus sur la ligne).
   Sans rowKey, rowLabel, rowStar ni rowBlank, la ligne n'a pas de libellé.
   Dans une fenêtre, includes/popupTop.tpl pose formKind="_popup" (classes form_popup, title_popup, infos_popup).
   Ce moteur garde les paramètres d'une inclusion pour les suivantes : les facultatifs sont vidés en fin de ligne. *}
{if empty($formKind)}{assign var="formKind" value=""}{/if}
{if !empty($rowKey)}{assign var="rowLabel" value=$rowKey|t}{/if}
<div class="form{$formKind}{if !empty($rowClass)} {$rowClass}{/if}">
{if !empty($rowIntro)}{$rowIntro}{/if}
{if !empty($rowLabel) || !empty($rowStar)}
<label class="title{$formKind}"{if !empty($rowFor)} for="{$rowFor}"{/if}>{if !empty($rowLabel)}{$rowLabel}{if !empty($rowStar)} {/if}{/if}{if !empty($rowStar)}<span class="text_color_mandatory">*</span>{/if}{if !empty($rowTip)} <span class="field-info aide" data-tooltip="{$rowTip|t}"></span>{/if}</label>
{elseif !empty($rowBlank)}
<label class="title{$formKind}">&nbsp;</label>
{/if}
<div class="infos{$formKind}">{$rowField}</div>
</div>
{assign var="rowKey" value=""}{assign var="rowLabel" value=""}{assign var="rowFor" value=""}{assign var="rowStar" value=""}{assign var="rowBlank" value=""}{assign var="rowIntro" value=""}{assign var="rowTip" value=""}{assign var="rowClass" value=""}
