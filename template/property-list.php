<?php
/**
 * Template Name: Finderland - Property List View
 */
get_header();

if (function_exists('finderland_get_template')) { 
    
    $listing_view = finderland_get_option('template_map_layout', 'list-view-v1');
    $sidebar = finderland_get_option('search_results_sidebar', 1);
    $pagination = finderland_pagination_style();

    $wrap_class = $item_layout = $view_class = $cols_in_row = $view = $gridItem = '';
    $taxonomy_layout = 'sidebar_left';
    $withSidebarClass = '';
    $gridItem = 2;


    if($sidebar != 1){
        $taxonomy_layout = 'sidebar_none';
    }else{
        if ( ! is_active_sidebar( 'sidebar-listing' ) ) {
            $taxonomy_layout = 'sidebar_none';
        }
    }

    if($listing_view == 'list-view-v1') {
        $wrap_class = 'listing-v1';
        $item_layout = 'v1';
        $view_class = 'ps-list';
        $view = 'list';

    } elseif($listing_view == 'grid-view-col2') {
        $wrap_class = 'grid-view-col2';
        $item_layout = 'v1';
        $view_class = 'ps-grid';
        $view = 'grid';

    } elseif($listing_view == 'grid-view-col3') {
        $wrap_class = 'grid-view-col3';
        $item_layout = 'v2';
        $view_class = 'ps-grid';
        $view = 'grid';
        $gridItem = 3;

    } elseif($listing_view == 'grid-view-col4') {
        $wrap_class = 'grid-view-col4';
        $item_layout = 'v2';
        $view_class = 'ps-grid';
        $view = 'grid';
        $gridItem = 4;

    } elseif($listing_view == 'grid-view-col5') {
        $wrap_class = 'grid-view-col5';
        $item_layout = 'v3';
        $view_class = 'ps-grid';
        $view = 'grid';
        $gridItem = 5;
    } else {
        $wrap_class = 'listing-v1';
        $item_layout = 'v1';
        $view_class = 'list';
        $view = 'list';
    }

    if($taxonomy_layout == 'sidebar_left'){
        $withSidebarClass = 'ps-projects--with-sidebar';
    }

    if(isset($_GET['sidebar']) && !empty($_GET['sidebar'])){
        $sidebarFromRequest = sanitize_text_field($_GET['sidebar']);
        if($sidebarFromRequest === 'hide'){
            $taxonomy_layout = 'sidebar_none';
            $withSidebarClass = '';
        }elseif($sidebarFromRequest === 'show'){
            $taxonomy_layout = 'sidebar_left';
            $withSidebarClass = 'ps-projects--with-sidebar';
        }
    }

    if(isset($_GET['view_mode']) && !empty($_GET['view_mode'])){
        $viewFromRequest = sanitize_text_field($_GET['view_mode']);
        if($viewFromRequest === 'grid'){
            $view = 'grid';
            $view_class = 'ps-grid';
        } elseif($viewFromRequest === 'list'){
            $view_class = 'ps-list';
            $view = 'list';
        }

        if(isset($_GET['grid_item']) && !empty($_GET['grid_item'])){
            $gridItemFromRequest = intval($_GET['grid_item']);
            if($gridItemFromRequest > 1 && $gridItemFromRequest < 6){
                if($gridItemFromRequest === 5){
                    $gridItem = 5;
                } elseif($gridItemFromRequest === 4){
                    $gridItem = 4;
                } elseif($gridItemFromRequest === 3){
                    $gridItem = 3;
                }
            }
        }
    }else{
        if(function_exists('finderland_property_current_layout')){
            $currentView = finderland_property_current_layout(get_the_ID());
            if(!empty($currentView)){
                $view = $currentView;
            }
        }
    }
    
    $argsQuery = [
        'post_type'         => 'flre_property',
        'paged'             => (( get_query_var('paged') ) ? get_query_var('paged') : 1),
        'posts_per_page'    => finderland_get_option('search_num_posts', 8)
    ];

    finderland_get_template( 
        'template-parts/listing/content-page-template', 
        [
            'key'               => get_the_ID(),
            'view'              => $view,
            'gridItem'          => $gridItem,
            'argsQuery'         => $argsQuery,
            'wrap_class'        => $wrap_class,
            'view_class'        => $view_class,
            'pagination'        => $pagination,
            'item_layout'       => $item_layout,
            'listing_view'      => $listing_view,
            'taxonomy_layout'   => $taxonomy_layout,
            'withSidebarClass'  => $withSidebarClass
        ]
    );
}

get_footer();