{include file='includes/header.tpl' page="setting" title="{'geoCountries_title'|lang}"}

<div id="left">
{include file='menu/menuleft/menuleftSettings.tpl'}
</div>

<div id="right">
</div>

<div id="middle">
<div class="column">

<div id="show_arbo">
<a href="{'/admin/setting'|url}">{'menuMenuHeader_settings'|lang}</a> &gt; {'geoCountries_title'|lang}
</div>

<div class="title_h_1">
<h1>{'geoCountries_title'|lang}</h1>
</div>

{* Pays couverts par la navigation par localité (components/GeoPresets.php) : un pays non coché disparaît de la
   page « par localité », du formulaire d'inscription et du plan du site ; ses fiches restent dans l'annuaire. *}
{if $result == 'saved'}<div class="column_in_good_version"><strong>{'geoCountries_saved'|lang}</strong> <a href="{'/geo'|url}" target="_blank" rel="noopener">{'geoCountries_see'|lang}</a></div>
{elseif $result == 'none'}<div class="column_in_bad_version"><strong>{'geoCountries_none'|lang}</strong></div>
{elseif $result == 'token'}<div class="column_in_bad_version"><strong>{'dbUpdate_bad_token'|lang}</strong></div>{/if}

<div class="column_in">
<p>{'geoCountries_intro'|lang}</p>
<p><strong>{$activeCount}</strong> {'geoCountries_count'|lang}</p>
</div>

<div class="title_h_2">
<h2>{'geoCountries_presets'|lang}</h2>
</div>
<form action="{'/admin/setting/saveGeo'|url}" method="post" class="geo-presets">
<input type="hidden" name="token" value="{$token}" />
<button type="submit" class="button" name="preset" value="france">{'geoCountries_preset_france'|lang}</button>
<button type="submit" class="button" name="preset" value="europe_fr">{'geoCountries_preset_europe_fr'|lang}</button>
<button type="submit" class="button" name="preset" value="francophone">{'geoCountries_preset_francophone'|lang}</button>
<button type="submit" class="button" name="preset" value="anglophone">{'geoCountries_preset_anglophone'|lang}</button>
<button type="submit" class="button" name="preset" value="all">{'geoCountries_preset_all'|lang}</button>
<p><small>{'geoCountries_presets_help'|lang}</small></p>
</form>

<form action="{'/admin/setting/saveGeo'|url}" method="post">
<input type="hidden" name="token" value="{$token}" />

<div class="title_h_2">
<h2>{'geoCountries_pick'|lang}</h2>
</div>
{foreach from=$continents key=continent value=countries}
<fieldset class="geo-pick">
<legend>{if $continent == 'europe'}{'geoCountries_europe'|lang}{elseif $continent == 'america'}{'geoCountries_america'|lang}{elseif $continent == 'africa'}{'geoCountries_africa'|lang}{elseif $continent == 'asia'}{'geoCountries_asia'|lang}{elseif $continent == 'oceania'}{'geoCountries_oceania'|lang}{else}{$continent}{/if}</legend>
{foreach from=$countries value=c}
<label class="geo-pick-item"><input type="checkbox" name="countries[]" value="{$c.id}"{if $c.active} checked="checked"{/if} /> {$c.name}{if $c.sites} <small>({$c.sites} {'geoCountries_sites'|lang})</small>{/if}</label>
{/foreach}
</fieldset>
{/foreach}

{* Deux options l'une sous l'autre, l'aide sous la seconde, puis le bouton *}
<div class="geo-options">
  <label class="geo-option"><input type="checkbox" name="geoEnabled" value="1"{if $geoEnabled} checked="checked"{/if} /> <span>{'geoCountries_enabled'|lang}</span></label>
  {* Sites acceptés selon leur pays (components/CountryCheck.php) *}
  <label class="geo-option"><input type="checkbox" name="restrictCountries" value="1"{if $restrictCountries} checked="checked"{/if} /> <span>{'geoCountries_restrict'|lang}</span></label>
  <p class="geo-option-help"><small>{'geoCountries_restrict_help'|lang}</small></p>
  <div><input type="submit" class="button" value="{'button_save'|lang}" /></div>
</div>
</form>

{include file='includes/footer.tpl'}
