<?php
$is_sticky = '';
$sticky_sidebar = finderland_get_option('sticky_sidebar');
if( !empty($sticky_sidebar) && is_array($sticky_sidebar) ) { 
    if(in_array('property_listings', $sticky_sidebar)){
        $is_sticky = 'sidebar_sticky'; 
    }
}

$listing_view = finderland_get_option('taxonomy_posts_layout', 'list-view-v1');
$paginate = finderland_get_option('taxonomy_pagination');
$sidebar = finderland_get_option('taxonomy_sidebar', 1);

$wrap_class = $item_layout = $view_class = $cols_in_row = $view = $gridItem = '';
$content_classes = 'col-lg-9 col-md-12 bt-content-wrap';
$taxonomy_layout = 'sidebar_left';
$withSidebarClass = '';
$gridItem = 2;

if($listing_view == 'list-view-v1') {
    $wrap_class = 'listing-v1';
    $item_layout = 'v1';
    $view_class = 'ps-list';
    $view = 'list';

} elseif($listing_view == 'grid-view-col2') {
    $wrap_class = 'grid-view-col2';
    $item_layout = 'v1';
    $view_class = 'ps-grid';
    $content_classes = 'col-lg-12 col-md-12';
    $view = 'grid';
    $gridItem = 2;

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
    $content_classes = 'col-lg-12 col-md-12';
    $view = 'grid';
    $gridItem = 4;

} elseif($listing_view == 'grid-view-col5') {
    $wrap_class = 'grid-view-col5';
    $item_layout = 'v3';
    $view_class = 'ps-grid';
    $content_classes = 'col-lg-12 col-md-12';
    $view = 'grid';
    $gridItem = 5;
} else {
    $wrap_class = 'listing-v1';
    $item_layout = 'v1';
    $view_class = 'list';
    $view = 'list';
}

if($sidebar != 1){
    $taxonomy_layout = 'sidebar_none';
}else{
    if ( ! is_active_sidebar( 'sidebar-listing' ) ) {
        $taxonomy_layout = 'sidebar_none';
        $content_classes = 'col-lg-12 col-md-12';
    }
}

if($taxonomy_layout == 'sidebar_left'){
    $withSidebarClass = 'ps-projects--with-sidebar';
}

$pagination = finderland_pagination_style();
?>
<div class="ps-page--inner ps-page--projects <?php echo esc_attr($wrap_class);?>">

    <div class="ps-page__header">
        <div class="container">
            <?php get_template_part( 'template-parts/search/full' );?>
            <?php the_archive_title( '<h1 class="ps-page__heading">', '</h1>' );?>
            <?php finderland_breadcrumbs();?>
        </div>
    </div>


    <div class="ps-page__content">
        <div class="container">
            <div id="finderland-search-form-tax" data-posts="0"
                data-view="<?php echo esc_attr($view); ?>"
                class="ps-projects <?php echo esc_attr($withSidebarClass);?>">

                <?php if($taxonomy_layout == 'sidebar_left'):?>
                <div class="ps-projects__left">
                    <?php get_sidebar('properties');?>
                </div>
                <?php endif;?>

                <div class="ps-projects__right">

                    <div class="ps-projects__top">
                        <div class="ps-projects__top-left">
                            <p><strong v-text="found_posts"></strong>
                                <?php esc_html_e('Properties Found', 'finderland');?></p>
                        </div>
                        <div class="ps-projects__top-right">
                            <div class="ps-projects__sorting">
                                <div class="ps-form select"><i class="lnil lnil-chevron-down"></i>
                                    <select id="ajax_sort_properties" class="form-control" name="orderby"
                                        v-model="sortby">
                                        <option value=""><?php esc_html_e('Sort by Default', 'finderland');?></option>
                                        <option value="a_price">
                                            <?php esc_html_e('Sort by Price - Low to High', 'finderland');?></option>
                                        <option value="d_price">
                                            <?php esc_html_e('Sort by Price - High to Low', 'finderland');?></option>
                                        <option value="featured_first">
                                            <?php esc_html_e('Sort by Featured Listings First', 'finderland');?>
                                        </option>
                                        <option value="a_date">
                                            <?php esc_html_e('Sort by Date - Old to New', 'finderland');?></option>
                                        <option value="d_date">
                                            <?php esc_html_e('Sort by Date - New to Old', 'finderland');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="ps-projects__layout-switchers">
                                <a @click="changeView('list')"
                                    v-bind:class="(view === 'list') ? 'btn-list active' : 'btn-list'">
                                    <i class="lnil lnil-list-alt"></i>
                                </a>
                                <a @click="changeView('grid')"
                                    v-bind:class="(view === 'grid') ? 'btn-grid active' : 'btn-grid'">
                                    <i class="lnil lnil-thumbnail"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="page-content-wrap">
                        <div v-if="loading"><?php get_template_part( 'template-parts/listing/loader' );?></div>
                        <div v-if="!loading">
                            <div data-columns="<?php echo esc_attr($gridItem);?>"
                                v-bind:class="(view === 'list') ? 'ps-projects__items ps-list' : 'ps-projects__items ps-grid'">
                                <?php if (function_exists('finderland_get_template')) {finderland_get_template( 'template-parts/listing/item-vue');}?>
                            </div>
                            <div class="clearfix" v-if="parseInt(totalPages) > 1"></div>
                            <div class="pagination-wrap" v-if="parseInt(totalPages) > 1">

                                <?php if($pagination === 'infinite'):?>
                                    <div class="ps-projects__pagination infinite">
                                        <vue-eternal-loading :load="infiniteHandler">
                                            <?php get_template_part( 'template-parts/listing/infinite-slot' );?>
                                        </vue-eternal-loading>
                                    </div>
                                <?php endif;?>

                                <div class="ps-projects__pagination" v-if="pagination !== 'infinite'">
                                    <ul class="ps-pagination">
                                        <li v-bind:class="(isInFirstPage) ? 'page-item disabled' : 'page-item'"><a
                                                @click="onClickFirstPage" class="page-link"><i
                                                    class="lnil lnil-chevron-left"></i></a></li>
                                        <li v-for="page in pages" :key="page.name"
                                            v-bind:class="(page.isDisabled) ? 'page-item active' : 'page-item'">
                                            <a class="page-link" @click="onClickPage(page.name)" href="javascript:;"
                                                v-text="page.name"></a>
                                        </li>
                                        <li v-bind:class="(isInLastPage) ? 'page-item disabled' : 'page-item'"><a
                                                @click="onClickLastPage" class="page-link"><i
                                                    class="lnil lnil-chevron-right"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div v-if="propertyItems.length == 0 && pagination === 'number'">
                                <?php get_template_part( 'template-parts/listing/none' );?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>