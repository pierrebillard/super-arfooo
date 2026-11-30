/**
 * Super Arfooo - Geo Cascading Selects
 * 
 * Handles the cascading Country → Region → City dropdowns
 * in the site submission form.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        initGeoCascading();
    });

    function initGeoCascading() {
    var countrySelect = document.getElementById('geoCountrySelect');
    var regionSelect = document.getElementById('geoRegionSelect');
    var citySelect = document.getElementById('geoCitySelect');

    if (!countrySelect || !regionSelect || !citySelect) return;

    var siteRoot = window.siteRootUrl || '';

    /**
     * Fetch JSON from the geo API
     */
    function fetchJson(url, callback) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    callback(data);
                } catch(e) {
                    callback(null);
                }
            }
        };
        xhr.send();
    }

    /**
     * Populate a select element with options
     */
    function populateSelect(select, items, valueKey, labelFn, defaultLabel) {
        var currentVal = select.getAttribute('data-selected') || '';
        select.replaceChildren();
        
        var defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = defaultLabel;
        select.appendChild(defaultOpt);
        
        if (items && items.length > 0) {
            for (var i = 0; i < items.length; i++) {
                var opt = document.createElement('option');
                opt.value = items[i][valueKey];
                opt.textContent = labelFn(items[i]);
                if (String(items[i][valueKey]) === String(currentVal)) {
                    opt.selected = true;
                }
                select.appendChild(opt);
            }
        }
    }

    /**
     * Load regions for a country
     */
    function loadRegions(countryId, keepSelection) {
        if (!countryId) {
            populateSelect(regionSelect, [], 'id', function(r) { return r.name; }, '-- Région / Département --');
            populateSelect(citySelect, [], 'id', function(c) { return c.name; }, '-- Ville --');
            return;
        }

        fetchJson(siteRoot + '/geo/apiRegions?countryId=' + countryId, function(data) {
            if (!data || !data.regions) {
                populateSelect(regionSelect, [], 'id', function(r) { return r.name; }, '-- Région / Département --');
                return;
            }

            // Group by type: regions first, then departments
            var regions = [];
            var departments = [];
            for (var i = 0; i < data.regions.length; i++) {
                var r = data.regions[i];
                if (r.type === 'region') {
                    regions.push(r);
                } else {
                    departments.push(r);
                }
            }

            // Build combined options
            regionSelect.replaceChildren();
            
            var defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = '-- Région / Département --';
            regionSelect.appendChild(defaultOpt);

            var currentVal = regionSelect.getAttribute('data-selected') || '';

            if (departments.length > 0) {
                // Show departments (more specific), grouped by parent region
                var grouped = {};
                var regionNames = {};
                for (var i = 0; i < regions.length; i++) {
                    regionNames[regions[i].id] = regions[i].name;
                }
                for (var i = 0; i < departments.length; i++) {
                    var parentId = departments[i].parentRegionId || 'none';
                    if (!grouped[parentId]) grouped[parentId] = [];
                    grouped[parentId].push(departments[i]);
                }

                for (var parentId in grouped) {
                    if (grouped.hasOwnProperty(parentId)) {
                        var groupLabel = regionNames[parentId] || 'Autres';
                        var optgroup = document.createElement('optgroup');
                        optgroup.label = groupLabel;
                        
                        for (var j = 0; j < grouped[parentId].length; j++) {
                            var dept = grouped[parentId][j];
                            var opt = document.createElement('option');
                            opt.value = dept.id;
                            opt.textContent = dept.code + ' - ' + dept.name;
                            if (String(dept.id) === String(currentVal)) {
                                opt.selected = true;
                            }
                            optgroup.appendChild(opt);
                        }
                        regionSelect.appendChild(optgroup);
                    }
                }
            } else if (regions.length > 0) {
                // No departments, show regions directly
                for (var i = 0; i < regions.length; i++) {
                    var opt = document.createElement('option');
                    opt.value = regions[i].id;
                    opt.textContent = regions[i].name;
                    if (String(regions[i].id) === String(currentVal)) {
                        opt.selected = true;
                    }
                    regionSelect.appendChild(opt);
                }
            }

            if (!keepSelection) {
                populateSelect(citySelect, [], 'id', function(c) { return c.name; }, '-- Ville --');
            }
        });
    }

    /**
     * Load cities for a region
     */
    function loadCities(regionId) {
        if (!regionId) {
            populateSelect(citySelect, [], 'id', function(c) { return c.name; }, '-- Ville --');
            return;
        }

        fetchJson(siteRoot + '/geo/apiCities?regionId=' + regionId, function(data) {
            if (!data || !data.cities) {
                populateSelect(citySelect, [], 'id', function(c) { return c.name; }, '-- Ville --');
                return;
            }

            populateSelect(citySelect, data.cities, 'id', function(c) {
                return c.name + (c.zipCode ? ' (' + c.zipCode + ')' : '');
            }, '-- Ville (facultatif) --');
        });
    }

    // Event listeners
    countrySelect.addEventListener('change', function() {
        loadRegions(this.value, false);
    });

    regionSelect.addEventListener('change', function() {
        loadCities(this.value);
    });

    // Initial load if editing (country already selected)
    if (countrySelect.value) {
        regionSelect.setAttribute('data-selected', regionSelect.value);
        citySelect.setAttribute('data-selected', citySelect.value);
        loadRegions(countrySelect.value, true);
        if (regionSelect.value) {
            loadCities(regionSelect.value);
        }
    }
    } // end initGeoCascading
})();
