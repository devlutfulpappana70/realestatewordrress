<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Finderland
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function finderland_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'sidebar-blog';
	}

	return $classes;
}
add_filter( 'body_class', 'finderland_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function finderland_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'finderland_pingback_header' );

/**
 * Breadcrumbs
 */
function finderland_breadcrumbs() {

    $breadcrumb_enable = finderland_get_option('breadcrumb_enable', 1);
    if($breadcrumb_enable != 1){
        return '';
    }

    $separator              = '';
    $breadcrumbs_id         = 'finderland-breadcrumb';
    $breadcrumbs_class      = 'breadcrumb';
    $home_title             = esc_html__('Home', 'finderland');

    // Add here you custom post taxonomies
    $tsh_custom_taxonomy    = 'product_cat';

    global $post,$wp_query;
       
    // Hide from front page
    if ( !is_front_page() ) {
       
        echo '<ul id="' . esc_attr($breadcrumbs_id) . '" class="' . esc_attr($breadcrumbs_class) . '">';
           
        // Home
        echo '<li class="item-home"><a href="' . esc_url(get_home_url()) . '" title="' . esc_attr($home_title) . '">' . esc_html($home_title) . '</a></li>';
           
        if ( is_archive() && !is_tax() && !is_category() && !is_tag() ) {
              
            echo '<li class="item-current item-archive">' . esc_html(post_type_archive_title('', false)) . '</li>';
              
        } else if ( is_archive() && is_tax() && !is_category() && !is_tag() ) {
              
            // For Custom post type
            $post_type = get_post_type();
              
            // Custom post type name and link
            if($post_type != 'post') {
                $post_type_object = get_post_type_object($post_type);
                if($post_type_object){
                    if(is_tax(['flre_property_type', 'flre_property_status', 'flre_property_feature', 'flre_property_label', 'flre_property_state', 'flre_property_city', 'flre_property_neighborhood'])){
                        $propertyPageId = finderland_get_option('property_page_id');
                        echo '<li class="item-cat item-custom-post-type-' . esc_attr($post_type) . '"><a class="bread-cat bread-custom-post-type-' . esc_attr($post_type) . '" href="' . esc_url(get_permalink($propertyPageId)) . '" title="' . esc_attr($post_type_object->labels->name) . '">' . esc_html($post_type_object->labels->name) . '</a></li>';
                    }else{
                        $post_type_archive = get_post_type_archive_link($post_type);
                        echo '<li class="item-cat item-custom-post-type-' . esc_attr($post_type) . '"><a class="bread-cat bread-custom-post-type-' . esc_attr($post_type) . '" href="' . esc_url($post_type_archive) . '" title="' . esc_attr($post_type_object->labels->name) . '">' . esc_html($post_type_object->labels->name) . '</a></li>';
                    }
                }
            }
              
            $custom_tax_name = get_queried_object()->name;
            echo '<li class="item-current item-archive">' . esc_html($custom_tax_name) . '</li>';
              
        } else if ( is_single() ) {
              
            $post_type = get_post_type();

            if($post_type != 'post') {
                
                if( get_post_type() == 'flre_property' ){

                    $single_prop_breadcrumb = finderland_get_option('single_prop_breadcrumb', 'property_type');

                    if( $single_prop_breadcrumb == 'property_state_city') {
                        $terms = get_the_terms( get_the_ID(), 'flre_property_state' );
                        $terms_2 = get_the_terms( get_the_ID(), 'flre_property_city' );
                    } else if( $single_prop_breadcrumb == 'property_status_type') {
                        $terms = get_the_terms( get_the_ID(), 'flre_property_status' );
                        $terms_2 = get_the_terms( get_the_ID(), 'flre_property_type' );

                    } else {
                        $terms = get_the_terms( get_the_ID(), $single_prop_breadcrumb );
                    }

                    if( !empty($terms) ) {
                        foreach ($terms as $term) {
                            $term_link = get_term_link($term);
                            // If there was an error, continue to the next term.
                            if (is_wp_error($term_link)) {
                                continue;
                            }
                            echo '<li class="breadcrumb-item"><a href="' . esc_url($term_link) . '"> <span>' . esc_attr( $term->name ). '</span></a></li>';
                        }
                    }

                    if( !empty($terms_2) ) {
                        foreach ($terms_2 as $term) {
                            $term_link = get_term_link($term);
                            // If there was an error, continue to the next term.
                            if (is_wp_error($term_link)) {
                                continue;
                            }
                            echo '<li class="breadcrumb-item"><a href="' . esc_url($term_link) . '"> <span>' . esc_attr( $term->name ). '</span></a></li>';
                        }
                    }
                }else if( get_post_type() == 'flre_career' ){
                    $careerPage = finderland_get_option('career_page_id');
                    if(!empty($careerPage)){
                        $post_type_object = get_post_type_object($post_type);
                        $post_type_archive = get_post_type_archive_link($post_type);
                    
                        echo '<li class="item-cat item-custom-post-type-' . esc_attr($post_type) . '"><a class="bread-cat bread-custom-post-type-' . esc_attr($post_type) . '" href="' . esc_url(get_permalink($careerPage)) . '" title="' . esc_attr($post_type_object->labels->name) . '">' . esc_html($post_type_object->labels->name) . '</a></li>';
                    }
                }else{
                    $post_type_object = get_post_type_object($post_type);
                    $post_type_archive = get_post_type_archive_link($post_type);
                
                    echo '<li class="item-cat item-custom-post-type-' . esc_attr($post_type) . '"><a class="bread-cat bread-custom-post-type-' . esc_attr($post_type) . '" href="' . esc_url($post_type_archive) . '" title="' . esc_attr($post_type_object->labels->name) . '">' . esc_html($post_type_object->labels->name) . '</a></li>';
                }
              
            }
              
            // Get post category
            $category = get_the_category();
             
            if(!empty($category)) {
              
                // Last category post is in
                $last_category = $category[count($category) - 1];
                  
                // Parent any categories and create array
                $get_cat_parents = rtrim(get_category_parents($last_category->term_id, true, ','),',');
                $cat_parents = explode(',',$get_cat_parents);
                  
                // Loop through parent categories and store in variable $cat_display
                $cat_display = '';
                foreach($cat_parents as $parents) {
                    $cat_display .= '<li class="item-cat">'.finderland_esc($parents).'</li>';
                }
             
            }

            $taxonomy_exists = taxonomy_exists($tsh_custom_taxonomy);
            if(empty($last_category) && !empty($tsh_custom_taxonomy) && $taxonomy_exists) {
                   
                $taxonomy_terms = get_the_terms( $post->ID, $tsh_custom_taxonomy );
                if(!empty($taxonomy_terms)){
                    $cat_id         = $taxonomy_terms[0]->term_id;
                    $cat_nicename   = $taxonomy_terms[0]->slug;
                    $cat_link       = get_term_link($taxonomy_terms[0]->term_id, $tsh_custom_taxonomy);
                    $cat_name       = $taxonomy_terms[0]->name;
                }else{
                    $cat_id         = '';
                    $cat_nicename   = '';
                    $cat_link       = '';
                    $cat_name       = '';
                }
               
            }
              
            // If the post is in a category
            if(!empty($last_category)) {
                echo finderland_esc($cat_display);
                echo '<li class="item-current item-' . esc_attr($post->ID) . '">' . esc_html(get_the_title()) . '</li>';
                  
            // Post is in a custom taxonomy
            } else if(!empty($cat_id)) {
                  
                echo '<li class="item-cat item-cat-' . esc_attr($cat_id) . ' item-cat-' . esc_attr($cat_nicename) . '"><a class="bread-cat bread-cat-' . esc_attr($cat_id) . ' bread-cat-' . esc_attr($cat_nicename) . '" href="' . esc_url($cat_link) . '" title="' . esc_attr($cat_name) . '">' . esc_html($cat_name) . '</a></li>';
                echo '<li class="item-current item-' . esc_attr($post->ID) . '">' . esc_html(get_the_title()) . '</li>';
              
            } else {
                  
                echo '<li class="item-current item-' . esc_attr($post->ID) . '">' . esc_html(get_the_title()) . '</li>';
                  
            }
              
        } else if ( is_category() ) {
               
            // Category page
            echo '<li class="item-current item-cat">' . esc_html(single_cat_title('', false)) . '</li>';
               
        } else if ( is_page() ) {
               
            // Standard page
            if( $post->post_parent ){
                   
                // Get parents 
                $anc = get_post_ancestors( $post->ID );
                   
                // Get parents order
                $anc = array_reverse($anc);
                   
                // Parent pages
                if ( !isset( $parents ) ) $parents = null;
                foreach ( $anc as $ancestor ) {
                    $parents .= '<li class="item-parent item-parent-' . esc_attr($ancestor) . '"><a class="bread-parent bread-parent-' . esc_attr($ancestor) . '" href="' . esc_url(get_permalink($ancestor)) . '" title="' . esc_attr(get_the_title($ancestor)) . '">' . esc_html(get_the_title($ancestor)) . '</a></li>';
                }
                   
                // Render parent pages
                echo finderland_esc($parents);
                   
                // Active page
                echo '<li class="item-current item-' . esc_attr($post->ID) . '"> ' . esc_html(get_the_title()) . '</li>';
                   
            } else {
                   
                // Just display active page if not parents pages
                echo '<li class="item-current item-' . esc_attr($post->ID) . '"> ' . esc_html(get_the_title()) . '</li>';
                   
            }
               
        } else if ( is_tag() ) { // Tag page
               
            // Tag information
            $term_id        = get_query_var('tag_id');
            $taxonomy       = 'post_tag';
            $args           = 'include=' . $term_id;
            $terms          = get_terms( $taxonomy, $args );
            $get_term_id    = $terms[0]->term_id;
            $get_term_slug  = $terms[0]->slug;
            $get_term_name  = $terms[0]->name;
               
            // Return tag name
            echo '<li class="item-current item-tag-' . esc_attr($get_term_id) . ' item-tag-' . esc_attr($get_term_slug) . '">' . esc_html($get_term_name) . '</li>';
           
        } elseif ( is_day() ) { // Day archive page
               
            // Year link
            echo '<li class="item-year item-year-' . esc_attr(get_the_time('Y')) . '"><a class="bread-year bread-year-' . esc_attr(get_the_time('Y')) . '" href="' . esc_url(get_year_link( get_the_time('Y') )) . '" title="' . esc_attr(get_the_time('Y')) . '">' . esc_html(get_the_time('Y')) . ' '. esc_html('Archives', 'finderland') .'</a></li>';
               
            // Month link
            echo '<li class="item-month item-month-' . esc_attr(get_the_time('m')) . '"><a class="bread-month bread-month-' . esc_attr(get_the_time('m')) . '" href="' . esc_url(get_month_link( get_the_time('Y'), get_the_time('m') )) . '" title="' . esc_attr(get_the_time('M')) . '">' . esc_html(get_the_time('M')) . ' '. esc_html('Archives', 'finderland') .'</a></li>';
               
            // Day display
            echo '<li class="item-current item-' . esc_attr(get_the_time('j')) . '"> ' . esc_html(get_the_time('jS')) . ' ' . esc_html(get_the_time('M')) . ' '. esc_html('Archives', 'finderland') .'</li>';
               
        } else if ( is_month() ) { // Month Archive
               
            // Year link
            echo '<li class="item-year item-year-' . esc_attr(get_the_time('Y')) . '"><a class="bread-year bread-year-' . esc_attr(get_the_time('Y')) . '" href="' . esc_url(get_year_link( get_the_time('Y') )) . '" title="' . esc_attr(get_the_time('Y')) . '">' . esc_html(get_the_time('Y')) . ' '. esc_html('Archives', 'finderland') .'</a></li>';
               
            // Month display
            echo '<li class="item-month item-month-' . esc_attr(get_the_time('m')) . '">' . esc_html(get_the_time('M')) . ' '. esc_html('Archives', 'finderland') .'</li>';
               
        } else if ( is_year() ) { // Display year archive

            echo '<li class="item-current item-current-' . esc_attr(get_the_time('Y')) . '">' . esc_html(get_the_time('Y')) . ' '. esc_html('Archives', 'finderland') .'</li>';
               
        } else if ( is_author() ) { // Author archive
               
            // Get the author information
            global $author;
            $userdata = get_userdata( $author );
               
            // Display author name
            echo '<li class="item-current item-current-' . esc_attr($userdata->user_nicename) . '">' . ''.esc_html('Author:', 'finderland').' ' . esc_html($userdata->display_name) . '</li>';
           
        } else if ( get_query_var('paged') ) {
               
            // Paginated archives
            echo '<li class="item-current item-current-' . esc_attr(get_query_var('paged')) . '">'. esc_html('Page', 'finderland') . ' ' . esc_html(get_query_var('paged')) . '</li>';
               
        } else if ( is_search() ) {
           
            // Search results page
            echo '<li class="item-current item-current-' . esc_attr(get_search_query()) . '">'. esc_html('Search results for: ', 'finderland') .' ' . esc_html(get_search_query()) . '</li>';
           
        } elseif ( is_404() ) {
               
            // 404 page
            echo '<li>' . esc_html('Error 404', 'finderland') . '</li>';
        }

        echo '</ul>';  
    }
}

if( !function_exists('finderland_get_average_rating_by_post_id') ) {
    function finderland_get_average_rating_by_post_id( $post_id, $comments_number ) {
        global $wpdb;

        $count = $comments_number;

        if ( $count ) {
            $ratings = $wpdb->get_var(
                $wpdb->prepare(
                    "
                SELECT SUM(meta_value) FROM $wpdb->commentmeta
                LEFT JOIN $wpdb->comments ON $wpdb->commentmeta.comment_id = $wpdb->comments.comment_ID
                WHERE meta_key = 'rating'
                AND comment_post_ID = %d
                AND comment_approved = '1'
                AND meta_value > 0
                    ",
                $post_id
                )
            );
            $average = number_format( $ratings / $count, 2, '.', '' );
        } else {
            $average = 0;
        }

        return $average;
    }
}

if( !function_exists('finderland_is_listings_template') ) {
    function finderland_is_listings_template() {

        $files = apply_filters( 'finderland_is_listings_template_filter', array(
            'template/property-listings-map.php',
            'template/property-list.php',
        ) );

        if ( is_page_template( $files ) ) {
            return true;
        }
        return false;
    }
}

if( !function_exists('finderland_is_listings_map_template') ) {
    function finderland_is_listings_map_template() {

        $files = apply_filters( 'finderland_is_listings_map_template_filter', array(
            'template/property-listings-map.php',
        ) );

        if ( is_page_template( $files ) ) {
            return true;
        }
        return false;
    }
}

if( !function_exists('finderland_is_home_search') ) {
    function finderland_is_home_search() {

        $files = apply_filters( 'finderland_is_home_search_template_filter', array(
            'template/home-overlay-search-center.php',
            'template/home-overlay-search-left.php',
        ) );

        if ( is_page_template( $files ) ) {
            return true;
        }
        return false;
    }
}

/*-----------------------------------------------------------------------------------*/
/*  Properties sorting
/*-----------------------------------------------------------------------------------*/
if( !function_exists( 'finderland_prop_sort' ) ){

    function finderland_prop_sort( $query_args ) {
        $sort_by = '';

        if ( isset( $_GET['sortby'] ) ) {
            $sort_by = sanitize_text_field($_GET['sortby']);
        } else {

            if ( finderland_is_listings_template() ) {              
                $sort_by = finderland_get_option('search_default_order');
                
            } else if(is_singular('flre_agent')) {
                $sort_by = finderland_get_option('agent_listings_order');

            } else if(is_tax('flre_agency')) {
                $sort_by = finderland_get_option('agency_listings_order');
                
            } else if ( is_tax() ) {
                $sort_by = finderland_get_option('taxonomy_default_order');

            }
        }

        if ( $sort_by == 'a_price' ) {
            $query_args['orderby'] = 'meta_value_num';
            $query_args['meta_key'] = FINDERLAND_REAL_ESTATE_METABOX_PREFIX . 'property_price';
            $query_args['order'] = 'ASC';
        } else if ( $sort_by == 'd_price' ) {
            $query_args['orderby'] = 'meta_value_num';
            $query_args['meta_key'] = FINDERLAND_REAL_ESTATE_METABOX_PREFIX . 'property_price';
            $query_args['order'] = 'DESC';
        } else if ( $sort_by == 'featured' ) {
            $query_args['meta_key'] = FINDERLAND_REAL_ESTATE_METABOX_PREFIX . 'property_featured';
            $query_args['meta_value'] = '1';
            $query_args['orderby'] = 'meta_value date';
        } else if ( $sort_by == 'a_date' ) {
            $query_args['orderby'] = 'date';
            $query_args['order'] = 'ASC';
        } else if ( $sort_by == 'd_date' ) {
            $query_args['orderby'] = 'date';
            $query_args['order'] = 'DESC';
        } else if ( $sort_by == 'featured_first' ) {
            $query_args['orderby'] = 'meta_value date';
            $query_args['meta_key'] = FINDERLAND_REAL_ESTATE_METABOX_PREFIX . 'property_featured';
        } else if ( $sort_by == 'featured_top' ) {
            $query_args['orderby'] = 'meta_value date';
            $query_args['meta_key'] = FINDERLAND_REAL_ESTATE_METABOX_PREFIX . 'property_featured';
        }

        return apply_filters( 'finderland_sort_properties', $query_args );

    }
}

if (!function_exists('finderland_clean')) {
    function finderland_clean( $var ) {
        if ( is_array( $var ) ) {
            return array_map( 'finderland_clean', $var );
        } else {
            return is_scalar( $var ) ? sanitize_text_field( $var ) : $var;
        }
    }
}

/*-----------------------------------------------------------------------------------*/
// Get search page link
/*-----------------------------------------------------------------------------------*/
if( !function_exists('finderland_get_search_template_link') ) {
    function finderland_get_search_template_link() {
        $page_id = finderland_get_option('property_page_id');
        if( $page_id ) {
            return get_permalink( $page_id );
        } else {
            $args = array(
                'meta_key' => '_wp_page_template',
                'sort_order' => 'desc',
                'sort_column' => 'ID',
                'meta_value' => 'template/property-list.php'
            );
            $pages = get_pages($args);
            if( $pages ) {
                $add_link = get_permalink( $pages[0]->ID );
            } else {
                $add_link = home_url('/');
            }
            return $add_link;
        }
    }
}

add_action( 'pre_get_posts', 'finderland_pre_get_posts');
function finderland_pre_get_posts($query) {
    if ( !is_admin() && $query->is_main_query() && $query->is_tax() ) {
        if ( 
            $query->is_tax( 'flre_property_type' ) || 
            $query->is_tax( 'flre_property_status' ) || 
            $query->is_tax( 'flre_property_feature' ) || 
            $query->is_tax( 'flre_property_label' ) || 
            $query->is_tax( 'flre_property_state' ) || 
            $query->is_tax( 'flre_property_city' ) || 
            $query->is_tax( 'flre_property_neighborhood' )
        ) {
            $query->set( 'posts_per_page', finderland_get_option('taxonomy_num_posts', 8) );
        }
    }

    return $query;
}


if(!function_exists('finderland_generator_image')){
	function finderland_generator_image($src, $width = '', $height = '', $class = array()){
		$enable_lazy = finderland_get_option('blog_enable_lazy', 1);
        if(class_exists('WP_Smush')){
            $enable_lazy = 0;
        }

		if($enable_lazy == 1){
			$img = '<img src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" class="finderland-lazy '.esc_attr(join(' ', $class)).'" data-src="'.esc_attr( $src ).'" width="'.esc_attr( $width ).'" height="'.esc_attr( $height ).'" alt="'.esc_attr(get_the_title()).'"/>';
		}else{
			$img = '<img src="'.esc_attr($src).'" class="'.esc_attr(join(' ', $class)).'" alt="'.esc_attr(get_the_title()).'"/>';
		}

		return $img;
	}
}


/**
 * Get post thumbnail
 *
 * @package Bakery
 * @since 1.0
 * @author nouthemes [nouthemes@gmail.com]
 */
if(!function_exists('finderland_post_thumbnail')){
	function finderland_post_thumbnail( $post_id = -1, $size = 'thumbnail', $class = array() )
	{
		if($post_id == -1){ //if there is no ID
			$post_id = get_the_ID();
		}elseif( is_string($post_id) && !is_numeric($post_id) ){ //if it's only thumbnail size
			$size = $post_id;
			$post_id = get_the_ID();
		}

		$img = '';
		if( has_post_thumbnail( $post_id ) ){
			$post_thumbnail_id = get_post_thumbnail_id( $post_id );
			$image_attributes = wp_get_attachment_image_src( $post_thumbnail_id, $size );
			echo finderland_generator_image($image_attributes[0], $image_attributes[1], $image_attributes[2], $class);
        }
        
		echo wp_kses(
			$img, 
			array(
				'img' => array(
					'src' => array(),
					'class' => array(), 
					'data-src' => array(),
					'width' => array(),
					'height' => array(),
					'alt' => array(), 
					)));
	}
}

if(!function_exists('finderland_restyle_count')){
    function finderland_restyle_count( $input ) {

        $input = filter_var( $input, FILTER_SANITIZE_NUMBER_INT );
        $input = number_format( $input, 0, '.', ',' );

        $input_count = substr_count( $input, ',' );

        if ( $input_count != '0' ) {
            if ( $input_count == '1' ) {
                return substr( $input, 0, -4 ) . esc_html__('k', 'finderland');
            } elseif ( $input_count == '2' ) {
                return substr( $input, 0, -8 ) . esc_html__('m', 'finderland');
            } elseif ( $input_count == '3' ) {
                return substr( $input, 0, -12 ) . esc_html__('bn', 'finderland');
            } else {
                return;
            }
        } else {
            return $input;
        }
    }
}

if(!function_exists('finderland_get_count_viewed')){
	function finderland_get_count_viewed( $post_id = -1 )
	{
        if($post_id == -1){ //if there is no ID
			$post_id = get_the_ID();
		}elseif( is_string($post_id) && !is_numeric($post_id) ){
			$post_id = get_the_ID();
        }
        
        $count_key = '_finderland_post_views_count';
        $count = get_post_meta($post_id, $count_key, true);
        if($count == ''){
            delete_post_meta($post_id, $count_key);
            add_post_meta($post_id, $count_key, 0);
            return 0;
        }
        return finderland_restyle_count($count);
    }
}

if(!function_exists('finderland_set_count_viewed')){
	function finderland_set_count_viewed( $post_id = -1 )
	{
        if($post_id == -1){ //if there is no ID
			$post_id = get_the_ID();
		}elseif( is_string($post_id) && !is_numeric($post_id) ){
			$post_id = get_the_ID();
        }
        
        $count_key = '_finderland_post_views_count';
        $count = get_post_meta($post_id, $count_key, true);
        
        if($count == ''){
            $count = 0;
            delete_post_meta($post_id, $count_key);
            add_post_meta($post_id, $count_key, 0);
        }else{
            $count++;
            update_post_meta($post_id, $count_key, $count);
        }
    }
}

function finderland_sticky_post_icon(){
	$icon = finderland_get_option('sticky_icon', 'ln-pushpin');
	echo '<i class="'.esc_attr($icon).'" aria-hidden="true" title="'.esc_html__('Sticky post', 'finderland').'"></i>';
}

function finderland_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'finderland_excerpt_length');

/**
 * Change the excerpt more string
 */
function finderland_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'finderland_excerpt_more' );


if(!function_exists('finderland_footer_background')){
	function finderland_footer_background(){
        $bg = FINDERLAND_URL. '/assets/img/bg/footer-bg.jpg';
		$bgSetting = finderland_get_option('footer_background');
        if(isset($bgSetting['url']) && !empty($bgSetting['url'])){
            $bg = $bgSetting['url'];
        }
        return esc_url($bg);
	}
}

if ( ! function_exists( 'finderland_privacy_policy' ) ) :
	function finderland_privacy_policy() {
		$privacy_policy = sprintf(
			esc_html_x( 'By submitting this form, you accept the %s', 'Privacy Policy', 'finderland' ),
			'<a href="' . esc_url( get_permalink(finderland_get_option('policy_page_id')) ) . '" target="_blank">' . esc_html__('Privacy Policy', 'finderland') . '</a>'
		);
		echo finderland_esc($privacy_policy);
	}
endif;

if ( ! function_exists( 'finderland_slider_config' ) ) :
	function finderland_slider_config() {
        $autoplay = finderland_get_option('slider_autoplay', 1);
        $loop = finderland_get_option('slider_loop', 1);
        $mousedrag = finderland_get_option('slider_mousedrag', 0);
		return [
            'item' => finderland_get_option('slider_item', 4),
            'item_xs' => finderland_get_option('slider_item_xs', 1),
            'item_sm' => finderland_get_option('slider_item_sm', 2),
            'item_md' => finderland_get_option('slider_item_md', 2),
            'item_lg' => finderland_get_option('slider_item_lg', 3),
            'gap' => finderland_get_option('slider_gap', 30),
            'speed' => finderland_get_option('slider_speed', 7500),
            'duration' => finderland_get_option('slider_duration', 1000),
            'auto' => $autoplay == 1 ? 'true' : 'false',
            'loop' => $loop == 1 ? 'true' : 'false',
            'mousedrag' => $mousedrag == 1 ? 'true' : 'false',
        ];
	}
endif;
