{* Champs d'une catégorie, communs à la création (category/index.tpl) et à la modification (category/edit.tpl).
   Paramètre catEdit : 1 en modification (nom en deux langues ; valeurs posées par editOnLoad.js ; le nom anglais passe dans le bloc « English » de edit.tpl quand l'anglais est actif) *}
{assign var="info" value="/templates/$templateName/images/icone_info.gif"|resurl}
{capture assign="rowLabel"}{'categoryEdit_category_name'|lang}{if $catEdit} ({$defaultLangCode}){/if}{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="name" value="" />{/capture}
{include file='includes/row.tpl'}
{* Adresse libre : envoyée avec le formulaire et gardée telle quelle tant qu'on ne la change pas (vide en création : tirée du nom) *}
{capture assign="rowLabel"}{'categoryEdit_url_name'|lang}{if $catEdit} ({$defaultLangCode}){/if} <span class="field-info aide" data-tooltip="{'categoryEdit_url_name_help'|lang}"></span>{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="urlName" value="{if $catEdit}{$category.urlName|escape}{/if}" spellcheck="false" />{/capture}
{include file='includes/row.tpl'}
{if $catEdit && !$nameEnInTabs}
{capture assign="rowLabel"}{'categoryEdit_category_name_en'|lang} (EN){/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="nameEn" value="" />{/capture}
{include file='includes/row.tpl'}
{/if}
{capture assign="rowLabel"}{'category_keywords'|lang} <span class="field-info aide" data-tooltip="{'category_keywords_help'|lang}"></span>{/capture}{capture assign="rowField"}<textarea name="keywords" rows="3" cols="60" class="input_text_large" spellcheck="false"></textarea>{/capture}
{include file='includes/row.tpl'}
{capture assign="rowLabel"}{'category_naf'|lang} <span class="field-info aide" data-tooltip="{'category_naf_help'|lang}"></span>{/capture}{capture assign="rowField"}<input type="text" class="input_text_large" name="nafCodes" value="" spellcheck="false" />{/capture}
{include file='includes/row.tpl'}
{capture assign="rowField"}<input type="text" class="input_text_large" name="title" value="" />{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_category_title"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="navigationName"/>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_nav"}
{capture assign="rowField"}<input type="text" class="input_text_large" name="headerDescription"/>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_tag_h1"}
{capture assign="rowField"}<textarea name="metaDescription" class="textarea_metas" ></textarea>{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_meta"}
{capture assign="rowField"}<input type="radio" name="possibleTender" value="1" checked="checked" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="possibleTender" value="0" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowKey="categoryEdit_possible_sub"}
{capture assign="rowLabel"}{'categoryEdit_forbidden'|lang} <img src="{$info}" alt="" class="aide" title="{'categoryEdit_forbidden_desc'|lang}" />{/capture}{capture assign="rowField"}<input type="radio" name="forbidden" value="1" /> {'On'|lang} &nbsp;&nbsp;<input type="radio" name="forbidden" value="0" checked="checked" /> {'Off'|lang}{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'categoryEdit_category_image'|lang} <img src="{$info}" alt="" class="aide" title="{'categoryEdit_category_image_desc'|lang}" />{/capture}{capture assign="rowField"}<input type="file" class="input_text_medium" style="width:247px;" name="categoryImage" />{/capture}
{include file='includes/row.tpl' rowNoColon=1}
{capture assign="rowLabel"}{'categoryEdit_text_description'|lang} <img src="{$info}" alt="" class="aide" title="{'categoryEdit_text_description_desc'|lang}" />{/capture}{capture assign="rowField"}<textarea class="textarea_extra_large" name="description" cols="50" rows="5" id="categoryDescription"></textarea>{/capture}
{include file='includes/row.tpl' rowNoColon=1}
