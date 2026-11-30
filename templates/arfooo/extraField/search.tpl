{* Recherche avancée : catégorie, pays et région, puis un bloc par champ supplémentaire de la catégorie.
   Le gabarit sert aussi à l'écran de l'administration qui range ces blocs ($edit) : il les montre alors tous,
   sans la catégorie ni le lieu. Place et taille de chaque bloc : $searchEngineSettings.fields[numéro du champ]. *}
{if empty($edit)}
<div class="search_cat_place">
<select name="categoryId" id="searchEngineCategoryId">
<option value="0">{'extraFieldSearch_all_categories'|lang}</option>
{foreach from=$searchCategories value=top}
<option class="selectCategory" value="{$top.categoryId}"{if $top.categoryId == $categoryId} selected="selected"{/if}>{$top.name}</option>
{foreach from=$top.subcategories value=sub}
<option class="selectSubcategory" value="{$sub.categoryId}"{if $sub.categoryId == $categoryId} selected="selected"{/if}>    &nbsp;&nbsp;&nbsp; {$sub.name}</option>
{/foreach}
{/foreach}
</select>
</div>
{/if}

{if !empty($geoCountries) && empty($edit)}
<div class="search_cat_place">
<select name="geoCountryId" id="searchGeoCountry" data-default-label="{'searchGeo_all_regions'|lang}">
<option value="">{'searchGeo_all_countries'|lang}</option>
{foreach from=$geoCountries value=country}
<option value="{$country.countryId}">{$country.name}</option>
{/foreach}
</select>
</div>
<div class="search_cat_place" id="searchGeoRegionWrap" style="display:none">
<select name="geoRegionId" id="searchGeoRegion">
<option value="">{'searchGeo_all_regions'|lang}</option>
</select>
</div>
<script>
{literal}
(function($){
  $(document).off('change.geoSearch').on('change.geoSearch', '#searchGeoCountry', function(){
    var countryId = $(this).val();
    var $wrap = $('#searchGeoRegionWrap');
    var $region = $('#searchGeoRegion');
    var defaultLabel = $(this).data('default-label');
    $region.html('<option value="">' + defaultLabel + '</option>');
    if (!countryId) { $wrap.hide(); return; }
    $.getJSON(AppRouter.getRewrittedUrl('/geo/apiRegions') + '?countryId=' + countryId, function(data){
      if (!data || !data.regions || !data.regions.length) return;
      var regions = [], departments = [];
      $.each(data.regions, function(i, r){ (r.type === 'region' ? regions : departments).push(r); });
      if (departments.length) {
        var regionNames = {};
        $.each(regions, function(i, r){ regionNames[r.id] = r.name; });
        var grouped = {};
        $.each(departments, function(i, d){ var p = d.parentRegionId || 'x'; if (!grouped[p]) grouped[p] = []; grouped[p].push(d); });
        $.each(grouped, function(parentId, depts){
          var $g = $('<optgroup>').attr('label', regionNames[parentId] || '');
          $.each(depts, function(i, d){ $g.append($('<option>').val(d.id).text(d.code + ' - ' + d.name)); });
          $region.append($g);
        });
      } else {
        $.each(regions, function(i, r){ $region.append($('<option>').val(r.id).text(r.name)); });
      }
      $wrap.show();
    });
  });
})(jQuery);
{/literal}
</script>
{/if}

{if !empty($extraFields)}
<style>{literal}
.searchModule { position: absolute; width: 200px; padding: 0 5px; line-height: 1.8; }
{/literal}</style>
{if empty($edit)}<div class="din_search_engine"><div style="position:relative">{/if}

{foreach from=$extraFields value=extraField}
{assign var="box" value=""}
{if !empty($searchEngineSettings.fields[$extraField.fieldId])}{assign var="box" value=$searchEngineSettings.fields[$extraField.fieldId]}{/if}
{if !empty($edit) || !empty($box.display)}
{assign var="fieldName" value="extraField[$extraField.fieldId]"}
{assign var="fieldType" value=$extraField.type}
<div class="searchModule" fieldId="{$extraField.fieldId}" style="{if $box}left: {$box.left}px; top: {$box.top}px; width: {$box.width}px; height: {$box.height}px;{/if}{if empty($box) || empty($box.display)}display:none;{/if}">
<span class="text_search">{$extraField.name}</span>
<div>
{if $fieldType == "text" || $fieldType == "textarea"}
<input type="text" name="{$fieldName}"/>
{elseif $fieldType == "select"}
<select name="{$fieldName}">
<option value="">{'extraFieldSearch_select_option'|lang}</option>
{foreach from=$extraField.options value=option}
<option value="{$option.value}">{$option.label}</option>
{/foreach}
</select>
{elseif $fieldType == "radio"}
{foreach from=$extraField.options value=option}
<input type="radio" name="{$fieldName}" value="{$option.value}"/> {$option.label}
{/foreach}
{elseif $fieldType == "checkbox"}
{foreach from=$extraField.options value=option}
<span style="width:100px;display:block;float:left"><input type="checkbox" name="{$fieldName}[]" value="{$option.value}"/> {$option.label}</span>
{/foreach}
{elseif $fieldType == "range"}
{'extraFieldSearch_from'|lang} <input type="text" name="{$fieldName}[from]" size="5"/> &nbsp;
{'extraFieldSearch_to'|lang} <input type="text" name="{$fieldName}[to]" size="5"/>
{/if}
</div>
<div style="clear:both"></div>
</div>
{/if}
{/foreach}
{if empty($edit)}</div></div>{/if}
{/if}
