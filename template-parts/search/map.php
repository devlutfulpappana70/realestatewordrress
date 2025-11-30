<div class="properties-map-wrap">
    <div class="map-arrows-actions">
        <button id="listing-mapzoomin" class="map-btn"><i class="lnil lnil-plus"></i></button>
        <button id="listing-mapzoomout" class="map-btn"><i class="lnil lnil-minus"></i></button>
    </div>
    <div class="map-next-prev-actions">
        <ul class="dropdown-menu" aria-labelledby="gmap-view">
            <li class="dropdown-item"><a href="#" class="dropdown-maptype" data-maptype="roadmap"><?php esc_html_e('Roadmap', 'finderland');?></a></li>
            <li class="dropdown-item"><a href="#" class="dropdown-maptype" data-maptype="satellite"><?php esc_html_e('Satelite', 'finderland');?></a></li>
            <li class="dropdown-item"><a href="#" class="dropdown-maptype" data-maptype="hybrid"><?php esc_html_e('Hybrid', 'finderland');?></a></li>
            <li class="dropdown-item"><a href="#" class="dropdown-maptype" data-maptype="terrain"><?php esc_html_e('Terrain', 'finderland');?></a></li>
        </ul>
        <button id="gmap-view" class="map-btn dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><i class="ln-earth mr-1"></i> <span><?php esc_html_e('View', 'finderland');?></span></button>
        <button id="gmap-prev" class="map-btn"><i class="lnil lnil-chevron-left mr-1"></i> <span><?php esc_html_e('Prev', 'finderland');?></span></button>
        <button id="gmap-next" class="map-btn"><span><?php esc_html_e('Next', 'finderland');?></span> <i class="lnil lnil-chevron-right ml-1"></i></button>
    </div>
    <div class="map-zoom-actions">
        <div id="gmap-full" class="map-btn">
            <i class="lnil lnil-arrow-expand-alt mr-1"></i> <span><?php esc_html_e('Fullscreen', 'finderland');?></span>
        </div>
    </div>
    <div id="properties-map"></div>
    <div id="map-loading" class="map-loading">
        <div class="mapPlaceholder">
            <div class="loader-ripple spinner">
                <div class="bounce1"></div>
                <div class="bounce2"></div>
                <div class="bounce3"></div>
            </div>
        </div>
    </div>
</div>