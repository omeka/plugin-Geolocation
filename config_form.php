<?php $view = get_view(); ?>
<fieldset>
<legend><h2><?php echo __('General Settings'); ?></h2></legend>

<div class="field">
    <div class="two columns alpha">
        <label for="default_latitude"><?php echo __('Default Latitude'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __("Latitude of the map's initial center point, in degrees. Must be between -90 and 90."); ?></p>
        <?php echo $view->formText('default_latitude', get_option('geolocation_default_latitude')); ?>
    </div>
</div>

<div class="field">
    <div class="two columns alpha">
        <label for="default_longitude"><?php echo __('Default Longitude'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __("Longitude of the map's initial center point, in degrees. Must be between -180 and 180.");?></p>
        <?php echo $view->formText('default_longitude', get_option('geolocation_default_longitude')); ?>
    </div>
</div>

<div class="field">
    <div class="two columns alpha">
        <label for="default_zoom_level"><?php echo __('Default Zoom Level'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('An integer greater than or equal to 0, where 0 represents the most zoomed out scale.'); ?></p>
        <?php echo $view->formText('default_zoom_level', get_option('geolocation_default_zoom_level')); ?>
    </div>
</div>

<div class="field">
    <div class="two columns alpha">
        <label for="geocoder"><?php echo __('Geocoder'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Service to use for looking up coordinates from addresses.'); ?></p>
        <?php
        echo $view->formSelect('geocoder', get_option('geolocation_geocoder'), [], [
            'nominatim' => __('OpenStreetMap Nominatim'),
            'photon' => __('Photon'),
        ]);
        ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="cluster"><?php echo __('Enable location clustering'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Show close or overlapping locations as clusters.'); ?></p>
        <?php echo $view->formCheckbox('cluster', true, ['checked' => (bool) get_option('geolocation_cluster')]); ?>
    </div>
</div>
</fieldset>

<fieldset id="basemap-settings">
<legend><?php echo __('Basemap Settings'); ?></legend>
<div class="field">
    <div class="two columns alpha">
        <label for="basemap"><?php echo __('Basemap'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation">
        <?php
        echo __('The type of map to display.') . ' ';
        echo __('"OpenStreetMap Standard" is the default.') . ' ';
        echo __('Busy sites are encouraged to choose a provider that requires its own credentials, rather than rely on the shared OpenStreetMap tiles.') . ' ';
        echo __('To help visitors with low vision, consider "Esri National Geographic World Map" or "OpenTopoMap", which have higher contrast between map features.');
        ?>
        </p>
        <?php
        echo $view->formSelect('basemap', get_option('geolocation_basemap'), [], [
            __('OpenStreetMap') => [
                'OpenStreetMap' => __('OpenStreetMap Standard'),
                'OpenStreetMap.HOT' => __('OpenStreetMap Humanitarian'),
            ],
            __('OpenTopoMap') => [
                'OpenTopoMap' => __('OpenTopoMap'),
            ],
            __('Stamen (requires a Stadia account)') => [
                'Stadia.StamenToner' => __('Stamen Toner'),
                'Stadia.StamenTonerBackground' => __('Stamen Toner (background)'),
                'Stadia.StamenTonerLite' => __('Stamen Toner (lite)'),
                'Stadia.StamenWatercolor' => __('Stamen Watercolor'),
                'Stadia.StamenTerrain' => __('Stamen Terrain'),
                'Stadia.StamenTerrainBackground' => __('Stamen Terrain (background)'),
            ],
            __('Esri') => [
                'Esri.WorldStreetMap' => __('Esri World Street Map'),
                'Esri.WorldTopoMap' => __('Esri World Topographic Map'),
                'Esri.WorldImagery' => __('Esri World Imagery'),
                'Esri.WorldTerrain' => __('Esri World Terrain'),
                'Esri.WorldShadedRelief' => __('Esri World Shaded Relief'),
                'Esri.WorldPhysical' => __('Esri World Physical Map'),
                'Esri.OceanBasemap' => __('Esri Ocean Basemap'),
                'Esri.NatGeoWorldMap' => __('Esri National Geographic World Map'),
                'Esri.WorldGrayCanvas' => __('Esri Light Gray Canvas'),
            ],
            __('CARTO (requires an API key)') => [
                'CartoDB.Voyager' => __('CARTO Voyager'),
                'CartoDB.VoyagerNoLabels' => __('CARTO Voyager (no labels)'),
                'CartoDB.Positron' => __('CARTO Positron'),
                'CartoDB.PositronNoLabels' => __('CARTO Positron (no labels)'),
                'CartoDB.DarkMatter' => __('CARTO Dark Matter'),
                'CartoDB.DarkMatterNoLabels' => __('CARTO Dark Matter (no labels)'),
            ],
            __('Mapbox (requires an access token)') => [
                'MapBox' => __('Mapbox'),
            ],
        ]);
        ?>
    </div>
</div>

<div class="field stadia-settings">
    <div class="two columns alpha">
        <span class="label"><?php echo __('Stadia Maps Account'); ?></span>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation">
        <?php
        echo __('Stamen basemaps are hosted by Stadia Maps, and Geolocation authorizes them by registered domain rather than by API key. Register this site\'s domain with a Stadia account at %s.',
            '<a target="_blank" href="https://client.stadiamaps.com/signup/">Stadia Maps signup <span class="sr-only">(external link)</span></a>'
        );
        ?>
        </p>
    </div>
</div>
<div class="field carto-settings">
    <div class="two columns alpha">
        <label for="carto_api_key"><?php echo __('CARTO API Key'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation">
        <?php
        echo __('CARTO requires an API key for its basemaps. Without one the tiles are watermarked, so Geolocation displays the default basemap instead. Request a key at %s.',
            '<a target="_blank" href="https://carto.com/basemaps/apikey/">Carto\'s key request form <span class="sr-only">(external link)</span></a>'
        );
        ?>
        </p>
        <?php echo $view->formText('carto_api_key', get_option('geolocation_carto_api_key')); ?>
    </div>
</div>
<div class="field mapbox-settings">
    <div class="two columns alpha">
        <label for="mapbox_access_token"><?php echo __('Mapbox Access Token'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation">
        <?php
        echo __('Mapbox access token. A token is required when Mapbox is selected as the basemap. Get your token at %s.',
            '<a target="_blank" href="https://www.mapbox.com/account/access-tokens/">Mapbox <span class="sr-only">(external link)</span></a>'
        );
        ?>
        </p>
        <?php echo $view->formText('mapbox_access_token', get_option('geolocation_mapbox_access_token')); ?>
    </div>
</div>
<div class="field mapbox-settings">
    <div class="two columns alpha">
        <label for="mapbox_map_id"><?php echo __('Mapbox Map ID'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Mapbox Map ID for the map to display as the basemap. The default street map will be used if nothing is entered here.'); ?></p>
        <?php echo $view->formText('mapbox_map_id', get_option('geolocation_mapbox_map_id')); ?>
    </div>
</div>
</fieldset>


<fieldset id="custom-map-settings">
<legend><?php echo __('Custom Map Overlay'); ?></legend>
<div class="field custom-map-always">
    <div class="field-meta">
        <label for="custom_map-type"><?php echo __('Map Type'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('Type of custom map to overlay.'); ?></p>
        <?php
        echo $view->formSelect('custom_map[type]', $customMap['type'], [], [
            'none' => __('None'),
            'tiled' => __('Tiled web map'),
            'wms' => __('WMS'),
        ]);
        ?>
    </div>
</div>
<div class="field custom-map-tiled">
    <div class="field-meta">
        <label for="custom_map-tile_url"><?php echo __('Tile URL Template'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('URL template for map tiles. Should contain {x}, {y}, and {z}'); ?></p>
        <?php echo $view->formText('custom_map[tile_url]', $customMap['tile_url']); ?>
    </div>
</div>
<div class="field custom-map-wms">
    <div class="field-meta">
        <label for="custom_map-wms_url"><?php echo __('WMS Base URL'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('Base URL for the WMS layer.'); ?></p>
        <?php echo $view->formText('custom_map[wms_url]', $customMap['wms_url']); ?>
    </div>
</div>
<div class="field custom-map-wms">
    <div class="field-meta">
        <label for="custom_map-layers"><?php echo __('WMS Layers'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('WMS layers to display (separate by comma for multiple)'); ?></p>
        <?php echo $view->formText('custom_map[layers]', $customMap['layers']); ?>
    </div>
</div>
<div class="field custom-map-wms">
    <div class="field-meta">
        <label for="custom_map-styles"><?php echo __('WMS Styles'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('WMS styles (optional, separate by comma for multiple)'); ?></p>
        <?php echo $view->formText('custom_map[styles]', $customMap['styles']); ?>
    </div>
</div>
<div class="field custom-map-wms">
    <div class="field-meta">
        <label for="custom_map-transparent"><?php echo __('Transparent'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('Request transparent tiles from the WMS server'); ?></p>
        <?php echo $view->formCheckbox('custom_map[transparent]', true, ['checked' => $customMap['transparent']]); ?>
    </div>
</div>
<div class="field custom-map-wms custom-map-tiled">
    <div class="field-meta">
        <label id="zoom-group-id"><?php echo __('Zoom Range'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation">
        <?php echo __('Zoom levels valid for the custom map. Leave blank if the tiles are available at all zoom levels. 0 is the most zoomed out and 18 is the most zoomed in.'); ?>
        </p>
        <div class="zoom-group" role="group" aria-labelledby="zoom-group-id">
            <label><?php echo __('Min Zoom'); ?><?php echo $view->formText('custom_map[minNativeZoom]', $customMap['minNativeZoom'], ['size' => 2, 'inputmode' => 'numeric']); ?></label>
            <label><?php echo __('Max Zoom'); ?><?php echo $view->formText('custom_map[maxNativeZoom]', $customMap['maxNativeZoom'], ['size' => 2, 'inputmode' => 'numeric']); ?></label>
        </div>
    </div>
</div>
<div class="field custom-map-wms custom-map-tiled">
    <div class="field-meta">
        <label for="custom_map-attribution"><?php echo __('Attribution'); ?></label>
    </div>
    <div class="inputs">
        <p class="explanation"><?php echo __('Attribution text for the custom map.'); ?></p>
        <?php echo $view->formText('custom_map[attribution]', $customMap['attribution']); ?>
    </div>
</div>
</fieldset>

<fieldset>
<legend><?php echo __('Browse Map Settings'); ?></legend>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_link_to_nav"><?php echo __('Add Link to Map on Items/Browse Navigation'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation">
        <?php
        $browseMapUrl = public_url('items/map');
        echo __('Add a link to the items map on all the items/browse pages.') . ' ';
        echo __('The map is also part of the main navigation, as "Map", and can be shown, hidden, or moved under Appearance > Navigation. To link to it from anywhere else, use %s.',
            '<a href="' . html_escape($browseMapUrl) . '">' . html_escape($browseMapUrl) . '</a>'
        );
        ?>
        </p>
        <?php echo $view->formCheckbox('geolocation_link_to_nav', true, ['checked' => (bool) get_option('geolocation_link_to_nav')]); ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="per_page"><?php echo __('Number of Items Per Page'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('The number of items displayed per page on the browse map.'); ?></p>
        <?php echo $view->formText('per_page', get_option('geolocation_per_page')); ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="auto_fit_browse"><?php echo __('Auto-fit to Locations'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation">
        <?php
        echo __('If checked, the default location and zoom settings '
            . 'will be ignored on the browse map. Instead, the map will '
            . 'automatically pan and zoom to fit the locations displayed '
            . 'on each page.');
        ?>
        </p>
        <?php echo $view->formCheckbox('auto_fit_browse', true, ['checked' => (bool) get_option('geolocation_auto_fit_browse')]); ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_show_browse_list"><?php echo __('Show item list on browse map'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Show a list of items beside the browse map. When off, the map fills the width.'); ?></p>
        <?php echo $view->formCheckbox('geolocation_show_browse_list', true, ['checked' => (bool) get_option('geolocation_show_browse_list')]); ?>
    </div>
</div>
</fieldset>

<fieldset>
<legend><?php echo __('Item Map Settings'); ?></legend>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_item_map_enable"><?php echo __('Enable Item Map'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Display map on the items/show page.'); ?></p>
        <?php echo $view->formCheckbox('geolocation_item_map_enable', true, ['checked' => (bool) get_option('geolocation_item_map_enable')]); ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="item_map_width"><?php echo __('Width for Item Map'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('The width of the map displayed on your items/show page. If left blank, the default width of 100% will be used.'); ?></p>
        <?php echo $view->formText('item_map_width', get_option('geolocation_item_map_width')); ?>
    </div>
</div>

<div class="field">
    <div class="two columns alpha">
        <label for="item_map_height"><?php echo __('Height for Item Map'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('The height of the map displayed on your items/show page. If left blank, the default height of 300px will be used.'); ?></p>
        <?php echo $view->formText('item_map_height', get_option('geolocation_item_map_height')); ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_show_item_list"><?php echo __('Show location list on item pages'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Show a keyboard-accessible list of the item\'s locations below its map. Recommended for accessibility.'); ?></p>
        <?php echo $view->formCheckbox('geolocation_show_item_list', true, ['checked' => (bool) get_option('geolocation_show_item_list')]); ?>
    </div>
</div>
</fieldset>

<fieldset>
<legend><?php echo __('Search Settings'); ?></legend>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_default_radius"><?php echo __('Default Radius'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('The size of the default radius to use on the items advanced search page. See below for whether to measure in miles or kilometers.'); ?></p>
        <?php echo $view->formText('geolocation_default_radius', get_option('geolocation_default_radius')); ?>
    </div>
</div>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_use_metric_distances"><?php echo __('Use metric distances'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Use metric distances in proximity search.'); ?></p>
        <?php echo $view->formCheckbox('geolocation_use_metric_distances', true, ['checked' => (bool) get_option('geolocation_use_metric_distances')]); ?>
    </div>
</div>
</fieldset>

<fieldset>
<legend><?php echo __('Map Integration'); ?></legend>
<div class="field">
    <div class="two columns alpha">
        <label for="geolocation_add_map_to_contribution_form"><?php echo __('Add Map To Contribution Form'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('If the Contribution plugin is installed and activated, Geolocation  will add a geolocation map field to the contribution form to associate a location to a contributed item.'); ?></p>
        <?php echo get_view()->formCheckbox('geolocation_add_map_to_contribution_form', true, ['checked' => (bool) get_option('geolocation_add_map_to_contribution_form')]); ?>
    </div>
</div>
</fieldset>
<script type="text/javascript">
function toggleBasemapKeySettings() {
    var basemap = jQuery('#basemap').val();
    var provider = basemap.indexOf('.') === -1 ? basemap : basemap.split('.')[0];
    jQuery('.mapbox-settings').toggle(provider === 'MapBox');
    jQuery('.carto-settings').toggle(provider === 'CartoDB');
    jQuery('.stadia-settings').toggle(provider === 'Stadia');
}
function toggleCustomMapSettings() {
    var mapType = jQuery('#custom_map-type').val();
    jQuery('#custom-map-settings .field:not(.custom-map-always)').hide();
    if (mapType === 'tiled') {
        jQuery('#custom-map-settings .field.custom-map-tiled').show();
    } else if (mapType === 'wms') {
        jQuery('#custom-map-settings .field.custom-map-wms').show();
    }
}
jQuery(document).ready(function () {
    toggleBasemapKeySettings();
    toggleCustomMapSettings();
    jQuery('#basemap').on('change', toggleBasemapKeySettings);
    jQuery('#custom_map-type').on('change', toggleCustomMapSettings);
});
</script>
<style>
.zoom-group {
    display: flex;
    gap: 1em;
}
.zoom-group label {
    display: flex;
    align-items: center;
}
.zoom-group input[type="text"] {
    width: auto;
    flex-grow: 1;
}
</style>
