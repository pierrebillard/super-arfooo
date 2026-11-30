{* Colonne de droite : espace des webmasters, statistiques, catégories, mots-clés, nuage de tags,
   chacun selon les réglages de l'annuaire *}
{if $setting.registrationOfWebmastersEnabled}
<div class="menuright">
<ul>
<li class="header">{'menuright_members_area'|lang}</li>
{* « Gestion » mène chacun à son espace : l'administrateur et le modérateur n'ont pas d'espace webmaster *}
<li><a href="{if isset($session.role) && $session.role == "administrator"}{'/admin'|url}{elseif isset($session.role) && $session.role == "moderator"}{'/moderation'|url}{else}{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}{/if}" title="{'Members area management'|lang}">{'menuright_management'|lang}</a></li>
{if isset($session.role) && $session.role == "webmaster"}
<li><a href="{'/webmaster/changePassword'|url}" title="{'Change password'|lang}">{'menuright_change_password'|lang}</a></li>
<li><a href="{'/webmaster/logoff'|url}" title="{'Members area management'|lang}">{'menuright_logout'|lang}</a></li>
{/if}
<li class="text_last"></li>
</ul>
</div>
{/if}

{if $setting.statisticsEnabled}{"menu/displayStatistics"|action}{/if}

{if $setting.categoriesInLeftMenuEnabled}{"menu/displayCategories"|action}{/if}
{if $setting.keywordsEnabled}{"menu/displayKeywords"|action}{/if}

{if $setting.tagCloudEnabled}{"menu/displayTagCloud"|action}{/if}
