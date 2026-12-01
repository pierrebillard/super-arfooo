{if !empty($categoriesList)}
{if !empty($subcategoriesHeading)}<h2 class="cat-directory-title">{$subcategoriesHeading}</h2>{/if}
<div class="cat-directory">
{foreach from=$categoriesList value=category}
  <section class="cat-block">
    <h3 class="cat-block-title">
{if $setting.categoriesImages && $category.imageSrc && $category.imageSrc != 'defaultCategoryImage.svg' && $category.imageSrc != 'defaultCategoryImage.gif'}
      <img src="{"/uploads/images_categories/$category.imageSrc"|resurl}" alt="" class="category_image"/>
{/if}
      <a href="{$category|objurl:'category'}">{$category.name}</a>
{if $category.validatedSitesCount > 0}
      <span class="cat-count">{$category.validatedSitesCount}</span>
{/if}
    </h3>
{if !empty($category.subcategories)}
    <ul class="cat-subs">
{foreach from=$category.subcategories value=subcategory}
      <li><a href="{$subcategory|objurl:'category'}">{$subcategory.name}</a></li>
{/foreach}
    </ul>
{/if}
  </section>
{/foreach}
</div>
{/if}
