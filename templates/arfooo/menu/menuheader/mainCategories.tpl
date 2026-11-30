{* Catégories principales pour un menu d'en-tête (MenuController::displayMainCategoriesAction).
   Le lien vers toutes les catégories vient en premier : il reste visible quand la ligne est trop courte pour tout
   montrer. Le thème de base ne l'affiche pas ; un thème enfant peut l'appeler ou fournir sa propre version. *}
{if !empty($categories)}
<ul class="head-cats-list">
{if !empty($setting.allCategoriesPageEnabled)}<li class="head-cats-all"><a href="{'/category/showAll'|url}">{'homeCategories_all'|lang}</a></li>
{/if}
{foreach from=$categories value=category}
<li><a href="{$category|objurl:'category'}">{$category.name}</a></li>
{/foreach}
</ul>
{/if}
