<div id="top3">
<div id="searchEnginePanel" class="wrap">
<form action="{'/site/search/'|url}" id="searchform" role="search">
<input type="hidden" name="isNewSearch" value="true" />
<div id="search">
  <div class="search-bar">
    <label class="search-field">
      <span class="search-field-label">{'menuSearchEngine_what'|lang}</span>
      <input class="search-field-input" type="search" name="phrase" value="" placeholder="{'menuSearchEngine_type_keyword'|lang}" autocomplete="off" />
    </label>
    <div class="search-sep"></div>
    <label class="search-field">
      <span class="search-field-label">{'menuSearchEngine_where'|lang}</span>
      <input class="search-field-input" type="text" name="where" value="" placeholder="{'menuSearchEngine_adress'|lang}" />
    </label>
    <button class="search-submit" type="submit" name="go">{'menuSearchEngine_search_button'|lang}</button>
  </div>
{if $setting.advancedSearchEnabled}
  <div class="search-advanced-toggle">
    <a href="#" id="advancedSearchLink">{'menuSearchEngine_advanced_search'|lang}</a>
  </div>
  <div id="searchEngineExtraFields"></div>
{/if}
</div>
</form>
</div>
</div>
