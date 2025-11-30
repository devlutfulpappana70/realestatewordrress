<?php
/**
 * Finderland functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Finderland
 */

if ( ! defined( '_FINDERLAND_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_FINDERLAND_VERSION', '1.0.1' );
}

if (!defined('FINDERLAND_HELPERS_OPTIONS_NAME')) {
    define('FINDERLAND_HELPERS_OPTIONS_NAME', '_finderland_options');
}

if (!defined('FINDERLAND_URL')) {
    define('FINDERLAND_URL', get_template_directory_uri());
}

if ( ! function_exists( 'finderland_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function finderland_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Finderland, use a find and replace
		 * to change 'finderland' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'finderland', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );
		add_image_size('finderland_1540x700', 1540, 700, true);
		add_image_size('finderland_1540x700', 1540, 700, true);
		add_image_size('finderland_627x408', 627, 408, true);
		add_image_size('finderland_120x90', 120, 90, true);
		add_image_size('finderland_90x80', 90, 80, true);
		add_image_size('finderland_150x150', 150, 150, true);
		add_image_size('finderland_353x230', 353, 230, true);
		add_image_size('finderland_284x183', 284, 183, true);
		add_image_size('finderland_728x474', 728, 474, true);
		add_image_size('finderland_355x355', 355, 355, true);
		add_image_size('finderland_282x250', 282, 250, true);
		add_image_size('finderland_284x284', 284, 284, true);
		add_image_size('finderland_483x315', 483, 315, true);
		add_image_size('finderland_740x482', 740, 482, true);

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'menu-header' => esc_html__( 'Primary', 'finderland' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'finderland_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'finderland_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function finderland_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'finderland_content_width', 640 );
}
add_action( 'after_setup_theme', 'finderland_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function finderland_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar - blog', 'finderland' ),
			'id'            => 'sidebar-blog',
			'description'   => esc_html__( 'Add widgets here.', 'finderland' ),
			'before_widget' => '<div id="%1$s" class="ps-widget ps-widget--blog %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="ps-widget__heading">',
			'after_title'   => '</h4>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar - Listing', 'finderland' ),
			'id'            => 'sidebar-listing',
			'description'   => esc_html__( 'Add widgets here.', 'finderland' ),
			'before_widget' => '<div id="%1$s" class="ps-widget ps-widget--project %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="ps-widget__heading">',
			'after_title'   => '</h4>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer - Column #1', 'finderland' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here.', 'finderland' ),
			'before_widget' => '<div id="%1$s" class="ps-widget__content %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="ps-widget__heading">',
			'after_title'   => '</h4>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer - Column #2', 'finderland' ),
			'id'            => 'footer-2',
			'description'   => esc_html__( 'Add widgets here.', 'finderland' ),
			'before_widget' => '<div id="%1$s" class="ps-widget__content %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="ps-widget__heading">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'finderland_widgets_init' );

if(!function_exists('finderland_esc')){
	function finderland_esc($content){
		return $content;
	}
}

/**
 * Enqueue scripts and styles.
 */
if (!function_exists('finderland_fonts_url')) {
	function finderland_fonts_url()
	{
		$protocol 				= is_ssl() ? 'https' : 'http';
		$fonts_url 				= '';
		$fonts 					= array('Jost:wght@300;400;500;600;700');
		
		if ( !empty($fonts) ) {
			$fonts_url = add_query_arg( array(
				'family' => implode( '|', $fonts ),
				'display' => 'swap'
			), "{$protocol}://fonts.googleapis.com/css2" );
		}
		
		return esc_url_raw( $fonts_url );
	}
}

function finderland_map_url()
{
	$protocol = is_ssl() ? 'https' : 'http';
	$api_key  = finderland_get_option('googlemap_api_key');
	$map_url  = '';

	if ( !empty($api_key) ) {
		return add_query_arg( array(
				'key' => $api_key,
				'libraries' => 'places'
			), 
			"{$protocol}://maps.google.com/maps/api/js" 
		);
	}

	return esc_url_raw( $map_url );
}

function finderland_custom_css()
{
	$css = '';

	// Property label color
    if( taxonomy_exists('flre_property_label') ) {
        $taxonomy_label = get_terms( 'flre_property_label' );
        if( $taxonomy_label ) {
            foreach( $taxonomy_label as $term ) {
                $term_id = $term->term_id;
                $color = get_term_meta( $term_id, 'property_label_color', true );
                if (!empty($color)) {
                    $css .= ".label-color-{$term_id} {background-color: {$color};}";
                }
            }
        }
	}

	// Property status color
    if( taxonomy_exists('flre_property_status') ) {
        $taxonomy_label = get_terms( 'flre_property_status' );
        if( $taxonomy_label ) {
            foreach( $taxonomy_label as $term ) {
                $term_id = $term->term_id;
                $color = get_term_meta( $term_id, 'property_status_color', true );
                if (!empty($color)) {
                    $css .= ".status-color-{$term_id} {background-color: {$color};}";
                }
            }
        }
	}
	
	return $css;
}

function finderland_css_var() {
	return '
	:root {
		--font-primary: "Jost", sans-serif;
		--color-1st: '. finderland_get_option('color_link', "#0064c2") .';
		--color-1st-h: 209;
		--color-1st-s: 100%;
		--color-1st-l: 38%;
		--color-2nd: #faa700;
		--color-2nd-h: 40;
		--color-2nd-s: 100%;
		--color-2nd-l: 49%;
		--color-success: '. finderland_get_option('color_success', "#669900") .';
		--color-success-h: 80;
		--color-success-s: 100%;
		--color-success-l: 30%;
		--color-info: '. finderland_get_option('color_info', "#d9d9d9") .';
		--color-info-h: 0;
		--color-info-s: 0%;
		--color-info-l: 85%;
		--color-warning: '. finderland_get_option('color_warning', "#fd8e26") .';
		--color-warning-h: 29;
		--color-warning-s: 98%;
		--color-warning-l: 57%;
		--color-danger: '. finderland_get_option('color_danger', "#e53734") .';
		--color-danger-h: 1;
		--color-danger-s: 77%;
		--color-danger-l: 55%;
		--color-border: '. finderland_get_option('color_border', "#cdd1d5") .';
		--color-border-h: 214;
		--color-border-s: 8%;
		--color-border-l: 82%;
		--color-border-active: '. finderland_get_option('color_border', "#787f91") .';
		--color-border-active-h: 223;
		--color-border-active-s: 10%;
		--color-border-active-l: 52%;
		--color-text: '. finderland_get_option('color_text', "#666666") .';
		--color-text-h: 0;
		--color-text-s: 0%;
		--color-text-l: 40%;
		--color-text-2: '. finderland_get_option('color_form_label', "#999999") .';
		--color-text-2-h: 0;
		--color-text-2-s: 0%;
		--color-text-2-l: 60%;
		--color-heading: '. finderland_get_option('color_heading', "#000000") .';
		--color-heading-h: 0;
		--color-heading-s: 0%;
		--color-heading-l: 0%;
		--color-gray: #cccccc;
		--color-gray-h: 0;
		--color-gray-s: 0%;
		--color-gray-l: 80%;
		--color-bg-primary: #83a5b9;
		--color-bg-primary-h: 202;
		--color-bg-primary-s: 28%;
		--color-bg-primary-l: 62%;
		--color-bg-gray: #f4f5f6;
		--color-bg-gray-h: 210;
		--color-bg-gray-s: 10%;
		--color-bg-gray-l: 96%;
		--color-text-footer: '. finderland_get_option('color_footer', "#ffffff") .';
		--border-radius-large: '. finderland_get_option('border_radius_large', "8") .'px;
		--border-radius-medium: '. finderland_get_option('border_radius_medium', "5") .'px;
		--border-radius-small: '. finderland_get_option('border_radius_small', "3") .'px;
		--border-radius-tiny: '. finderland_get_option('border_radius_tiny', "1") .'px;
		--section-padding-top: 65px;
		--section-padding-bottom: 35px;
		--section-header-padding-bottom: 32px;
		--font-size-default: '. finderland_get_option('body_font_size', "16") .'px;
		--input-height: 48px;
		--section-padding: 80px;
	}';
}

function finderland_scripts() {
	
	global $post;

	wp_enqueue_style( 'finderland-fonts', finderland_fonts_url(), array(), _FINDERLAND_VERSION, 'all' );
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/plugins/font-awesome/css/font-awesome.min.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'bootstrap4', get_template_directory_uri() . '/assets/plugins/bootstrap4/css/bootstrap.min.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'owl-carousel', get_template_directory_uri() . '/assets/plugins/owl-carousel/assets/owl.carousel.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'slick', get_template_directory_uri() . '/assets/plugins/slick/slick/slick.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'select2', get_template_directory_uri() . '/assets/plugins/select2/dist/css/select2.min.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'lightGallery', get_template_directory_uri() . '/assets/plugins/lightGallery-master/dist/css/lightgallery.min.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'Linearicons', get_template_directory_uri() . '/assets/fonts/line-pro-light/font-css/LinIconsPro-Light.css', array(), _FINDERLAND_VERSION );
	
	if(is_singular( 'flre_property' )){
		wp_enqueue_style( 'bootstrap-datepicker', get_template_directory_uri() . '/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css', array(), _FINDERLAND_VERSION );
	}

	wp_enqueue_style( 'finderland-main-style', get_template_directory_uri() . '/assets/css/style.css', array(), _FINDERLAND_VERSION );
	wp_enqueue_style( 'finderland-style', get_stylesheet_uri(), array(), _FINDERLAND_VERSION );
	wp_add_inline_style( 'finderland-style', finderland_custom_css() );

	wp_enqueue_script( 'owl-carousel', get_template_directory_uri() . '/assets/plugins/owl-carousel/owl.carousel.min.js', array('jquery'), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'popper', get_template_directory_uri() . '/assets/plugins/bootstrap4/js/popper.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'bootstrap4', get_template_directory_uri() . '/assets/plugins/bootstrap4/js/bootstrap.min.js', array(), _FINDERLAND_VERSION, true );
	
	if(is_singular( 'flre_property' )){
		wp_enqueue_script( 'bootstrap-datepicker', get_template_directory_uri() . '/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js', array(), _FINDERLAND_VERSION, true );
		wp_enqueue_script( 'apexcharts', get_template_directory_uri() . '/assets/plugins/apexcharts-bundle/dist/apexcharts.min.js', array(), _FINDERLAND_VERSION, true );
		wp_enqueue_script( 'ResizeSensor', get_template_directory_uri() . '/assets/plugins/theia-sticky-sidebar/dist/ResizeSensor.min.js', array(), _FINDERLAND_VERSION, true );
	}

	wp_enqueue_script( 'jquery.barrating', get_template_directory_uri() . '/assets/plugins/jquery-bar-rating/dist/jquery.barrating.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'theia-sticky-sidebar', get_template_directory_uri() . '/assets/plugins/theia-sticky-sidebar/dist/theia-sticky-sidebar.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'jquery-ui-slider' );

	wp_enqueue_script( 'matchHeight', get_template_directory_uri() . '/assets/plugins/jquery.matchHeight-min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'slick', get_template_directory_uri() . '/assets/plugins/slick/slick/slick.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'select2', get_template_directory_uri() . '/assets/plugins/select2/dist/js/select2.full.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'lightGallery', get_template_directory_uri() . '/assets/plugins/lightGallery-master/dist/js/lightgallery-all.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'lozad', get_template_directory_uri() . '/assets/js/lozad.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'google-map-api', finderland_map_url(), array(), _FINDERLAND_VERSION, true );

	$custom_css = '';
	$custom_css .= wp_strip_all_tags(finderland_css_var());

	$custom_css_field = finderland_get_option('custom_css');
	if(!empty($custom_css_field)){
		$custom_css .= $custom_css_field;
	}

	if(is_user_logged_in()){
		$custom_css .= '@media (max-width: 782px){.logged-in.admin-bar #wpadminbar{top: -46px;}}';
	}

	wp_add_inline_style( 'finderland-fonts', $custom_css );
	
	$map_layout = finderland_get_option('template_map_layout', 'list-view-v1');
	if($map_layout == 'list-view-v1'){
		$map_layout = 'list';
	}else{
		$map_layout = 'grid';
	}
	
	if(function_exists('finderland_property_current_layout')){
        $currentView = finderland_property_current_layout();
        if(!empty($currentView)){
            $map_layout = $currentView;
        }
    }

	if(finderland_is_listings_map_template()){

		if(isset($_GET['view_mode']) && !empty($_GET['view_mode'])){
			$viewFromRequest = sanitize_text_field($_GET['view_mode']);
			if($viewFromRequest === 'grid'){
				$map_layout = 'grid';
			} elseif($viewFromRequest === 'list'){
				$map_layout = 'list';
			}
		}

		wp_enqueue_script( 'markerclusterer', get_template_directory_uri() . '/assets/plugins/markerclusterer/markerclusterer.min.js', array(), _FINDERLAND_VERSION, true );
	}

	wp_enqueue_script( 'Vue', get_template_directory_uri() . '/assets/js/vue.min.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'vue-infinite-loading', get_template_directory_uri() . '/assets/js/vue-infinite-loading.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'finderland-main', get_template_directory_uri() . '/assets/js/main.js', array(), _FINDERLAND_VERSION, true );
	wp_enqueue_script( 'finderland-custom', get_template_directory_uri() . '/assets/js/custom.js', array(), _FINDERLAND_VERSION, true );

	$custom_js = finderland_get_option('custom_js');
	if(!empty($custom_js)){
		wp_add_inline_script( 'finderland-custom', $custom_js );
	}

	$googlemap_coordinate_default = finderland_get_option('googlemap_coordinate_default', '40.735601,-74.165918');
	if(!empty($googlemap_coordinate_default)){
		$coordinate = explode(',', $googlemap_coordinate_default);
	}else{
		$coordinate = explode(',', '40.735601,-74.165918');
	}

	if ( is_page_template( 'template/contact-us.php' ) ) {
		$address = finderland_get_option('address');
		if(!empty($address['location'])){
			$coordinate = explode(',', $address['location']);
		}
	}
	
	$agent_form_message = '';

	$maker = '';
	$makerOption = finderland_get_option('marker_icon');
	if(!empty($makerOption['url'])){
		$maker = $makerOption['url'];
	}

	$cluster_icon = '';
	$clusterOption = finderland_get_option('cluster_icon');
	if(!empty($clusterOption['url'])){
		$cluster_icon = $clusterOption['url'];
	}

	$mapOptions = [
		'marker_spiderfier' => 0,
		'markerPricePins' => 'no',
		'map_type' => 'roadmap',
		'closeIcon' => get_template_directory_uri() . '/assets/images/close.png',
		'infoWindowPlac' => get_template_directory_uri() . '/assets/images/pixel.gif',
		'icon' => $maker,
		'zoom' => finderland_get_option('googlemap_zoom_level'),
		'cluster_icon' => $cluster_icon,
		'pin_cluster' => finderland_get_option('googlemap_pin_cluster'),
		'style' => finderland_get_option('googlemap_style'),
		'country_default' => finderland_get_option('default_country', 'US'),
		'coordinate_default' => $googlemap_coordinate_default,
		'map_pin_type' => finderland_get_option('googlemap_pin_cluster', '1'),
		'lat' => $coordinate[0],
		'lng' => $coordinate[1],
		'single' => []
	];

	if(is_singular( 'flre_property' )){
		$property = finderland_get_property($post);
		$img_id = $property->get_image_id();
		$img_url = wp_get_attachment_image_src( $img_id, 'finderland_284x183' );
		$type = '';

		if(function_exists('finderland_taxonomy_terms')){
			$type = finderland_taxonomy_terms($post->ID, 'flre_property_type', 'flre_property');
		}

		$mapOptions['single']['title'] = esc_html($property->get_title());
		$mapOptions['single']['address'] = esc_html($property->get_address());
		$mapOptions['single']['thumbnail'] = !empty($img_url) ? esc_url($img_url[0]) : '';
		$mapOptions['single']['price'] = esc_html($property->get_price());
		$mapOptions['single']['property_type'] = $type;

		$agent_form_message = sprintf('Hello, I am interested in [%s]', esc_html($property->get_title()));
	}

	$posts_per_page = get_option('posts_per_page');
	$pagination = finderland_pagination_style();

	if ( 
		is_tax( 'flre_property_type' ) || 
		is_tax( 'flre_property_status' ) || 
		is_tax( 'flre_property_feature' ) || 
		is_tax( 'flre_property_label' ) || 
		is_tax( 'flre_property_state' ) || 
		is_tax( 'flre_property_city' ) || 
		is_tax( 'flre_property_neighborhood' )
	) {
		$posts_per_page = finderland_get_option('taxonomy_num_posts', 8);
	} elseif (finderland_is_listings_template()) {
		$posts_per_page = finderland_get_option('search_num_posts', 8);
	}

	$request_features = isset($_GET['feature']) ? finderland_clean(wp_unslash($_GET['feature'])) : [];
	if(!is_array($request_features)){
		$request_features = [];
	}

	wp_localize_script( 'finderland-main', 'finderland_theme_params', array(
		'is_helper_active' 		=> class_exists('Finderland_Helpers') ? true : false,
		'is_real_estate_active' => class_exists('Finderland_Real_Estate') ? true : false,
		'home_url' 				=> esc_url( home_url('/') ),
		'assets_url' 			=> esc_url( get_template_directory_uri() . '/assets' ),
		'ajax_url' 				=> esc_url( admin_url( 'admin-ajax.php' ) ),
		'ajax_nonce' 			=> wp_create_nonce( 'finderland-nonce' ),
		'google_map' 			=> $mapOptions,
		'decimal_point_separator' => finderland_get_option('decimal_separator', '.'),
		'thousands_separator' => finderland_get_option('thousand_separator', ','),
		'currency_symbol' => finderland_get_option('currency_sign'),
		'currency_position' => finderland_get_option('currency_position'),
		'schedule_form_error' 	=> [
			'type' 				=> esc_html__('Please, select type tour.', 'finderland'),
			'date' 				=> esc_html__('Please, select date.', 'finderland'),
			'time' 				=> esc_html__('Please, select time.', 'finderland'),
			'name' 				=> esc_html__('Please, enter your name.', 'finderland'),
			'phone' 			=> esc_html__('Please, enter your phone number.', 'finderland'),
			'email' 			=> esc_html__('Please, enter your email.', 'finderland'),
			'email_invalid' 	=> esc_html__('Invalid Email Address', 'finderland'),
			'message' 			=> esc_html__('Please, enter your message.', 'finderland'),
			'privacy_policy' 	=> esc_html__('Please, read and accept Terms of Use.', 'finderland'),
		],
		'agent_form_message' 	=> $agent_form_message,
		'print_window_title' 	=> esc_html__('Print Me', 'finderland'),
		'search_min_price_range' => finderland_get_option('property_price_slider_min'),
		'search_max_price_range' => finderland_get_option('property_price_slider_max'),
		'map_layout' 			 => $map_layout,
		'posts_per_page' 		 => $posts_per_page,
		'pagination' 		 	=> $pagination,
		'load_more_text' 		=> [
			'loading' => esc_html__('Loading...', 'finderland'),
			'no_more' => esc_html__('No more data.', 'finderland'),
			'no_results' => esc_html__('No results.', 'finderland'),
		],
		'init_search_form' => [
			'keyword' => isset($_GET['keyword']) ? finderland_clean(wp_unslash($_GET['keyword'])) : '',
			'bathrooms' => isset($_GET['bathrooms']) ? finderland_clean(wp_unslash($_GET['bathrooms'])) : '',
			'bedrooms' => isset($_GET['bedrooms']) ? finderland_clean(wp_unslash($_GET['bedrooms'])) : '',
			'city' => isset($_GET['city']) ? finderland_clean(wp_unslash($_GET['city'])) : '',
			'feature' => $request_features,
			'garage' => isset($_GET['garage']) ? finderland_clean(wp_unslash($_GET['garage'])) : '',
			'identity' => isset($_GET['identity']) ? finderland_clean(wp_unslash($_GET['identity'])) : '',
			'label' => isset($_GET['label']) ? finderland_clean(wp_unslash($_GET['label'])) : '',
			'neighborhood' => isset($_GET['neighborhood']) ? finderland_clean(wp_unslash($_GET['neighborhood'])) : '',
			'pool' => isset($_GET['pool']) ? finderland_clean(wp_unslash($_GET['pool'])) : '',
			'min-price' => isset($_GET['min-price']) ? finderland_clean(wp_unslash($_GET['min-price'])) : '',
			'max-price' => isset($_GET['max-price']) ? finderland_clean(wp_unslash($_GET['max-price'])) : '',
			'min-size' => isset($_GET['min-size']) ? finderland_clean(wp_unslash($_GET['min-size'])) : '',
			'max-size' => isset($_GET['max-size']) ? finderland_clean(wp_unslash($_GET['max-size'])) : '',
			'state' => isset($_GET['state']) ? finderland_clean(wp_unslash($_GET['state'])) : '',
			'status' => isset($_GET['status']) ? finderland_clean(wp_unslash($_GET['status'])) : '',
			'type' => isset($_GET['type']) ? finderland_clean(wp_unslash($_GET['type'])) : '',
		]
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'finderland_scripts', 10000 );

add_filter('wp_lazy_loading_enabled', '__return_false');

/**
 * Get Option
 */
if (!function_exists('finderland_get_option')) {
    function finderland_get_option($key, $default = '')
    {
        $option = get_option(FINDERLAND_HELPERS_OPTIONS_NAME);
        return (isset($option[$key])) ? $option[$key] : $default;
    }
}

/**
 * TGM Plugin Activation
 */
require_once get_template_directory() . '/inc/tgm/plugins.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';