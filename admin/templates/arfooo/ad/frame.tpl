{* Maquette d'une page de l'annuaire avec ses emplacements publicitaires : bandeau, menu horizontal, menus de
   gauche et de droite, pied. Le milieu ($adsMiddle) est préparé par la page avec {capture} et les briques
   ad/slot.tpl, ad/positions.tpl, ad/siteSlots.tpl. Les listes sont remplies par jquery.adEditor.js. *}
<div id="ads_principal">

<div id="ads_top1">
<div id="ads_top_left">
{'HEADER - BANNER'|lang}
</div>
<div id="ads_top_right">
<select name="header">
{html_options options=$adCriterias}
</select>
</div>
</div>

<div id="ads_top2">
{'HORIZONTAL MENU'|lang}
</div>

<div id="ads_main1">
<div id="ads_main2">

<div id="ads_left">
<div class="ads_menuleft">
<ul>
<li class="text">{'Left menu'|lang}</li>
</ul>
</div>
<div class="ads_menu_ads">
<select name="leftMenu">
{html_options options=$adCriterias}
</select>
</div>
</div>

<div id="ads_right">
<div class="ads_menuright">
<ul>
<li class="text">{'Right menu'|lang}</li>
</ul>
</div>
<div class="ads_menu_ads">
<select name="rightMenu">
{html_options options=$adCriterias}
</select>
</div>
</div>

<div id="ads_middle">
<div class="ads_column">
{$adsMiddle}
</div>
</div>

<div class="fixe">&nbsp;
</div>

</div>
</div>

<div id="ads_bottom">
<div class="ads_column_bottom">
{'FOOTER'|lang}
</div>
</div>

</div>
